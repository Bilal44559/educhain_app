<?php

namespace App\Http\Controllers;

use App\Jobs\SendScheduledNotification;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserNotificationPreference;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Mail;

class NotificationManualController extends Controller
{

    function page()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->latest()->get();

        return view('notifications.index', compact('notifications'));
    }

    public function index()
    {
        $types = collect(config('notifications.types'))
            ->filter(fn($item) => in_array('student', $item['roles']))
            ->mapWithKeys(fn($value, $key) => [$key => $value['title']]);

        return view('notifications.send', compact('types'));
    }

    public function send(Request $request)
    {
        $request->validate([
            'type' => 'required',
            'target' => 'required|in:all,selected',
            'user_ids' => 'nullable|array',
            'mode' => 'required|in:instant,schedule',
            'schedule_time' => 'nullable|date|after:now',
        ]);

        $users = $request->target === 'all'
            ? User::where('role', 'student')->pluck('id')->toArray()
            : $request->user_ids;

        foreach (User::whereIn('id', $users)->get() as $user) {
            $pref = UserNotificationPreference::where([
                'user_id' => $user->id,
                'type' => $request->type,
            ])->first();

            if (!$pref || !$pref->enabled)
                continue;

            if ($request->mode === 'schedule') {
                $delay = \Carbon\Carbon::parse($request->schedule_time);

                SendScheduledNotification::dispatch($request->type, $users)
                    ->delay($delay);

                return back()->with('success', 'Notification scheduled successfully.');
            }


            App::setLocale($user->language ?? 'en');


            $subject = __("emails.{$request->type}_subject");
            $body = __("emails.{$request->type}_body", ['name' => $user->name]);

            if ($pref->email) {
                Mail::raw($body, function ($message) use ($user, $subject) {
                    $message->to($user->email)->subject($subject);
                });
            }

            if ($pref->in_app) {
                Notification::create([
                    'user_id' => $user->id,
                    'type' => $request->type,
                    'title' => $subject,
                    'body' => $body,
                ]);
            }
        }

        return back()->with('success', 'Notification(s) sent successfully.');
    }
}
