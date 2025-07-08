<?php
namespace App\Jobs;

use App\Models\User;
use App\Models\UserNotificationPreference;
use App\Models\Notification;
use Illuminate\Bus\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendScheduledNotification implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels, Dispatchable;

    public function __construct(
        public string $type,
        public array $user_ids
    ) {}

    public function handle()
    {
        foreach (User::whereIn('id', $this->user_ids)->get() as $user) {
            $pref = UserNotificationPreference::where([
                'user_id' => $user->id,
                'type' => $this->type,
            ])->first();

            if (!$pref || !$pref->enabled) continue;

            App::setLocale($user->language ?? 'en');

            $subject = __("emails.{$this->type}_subject");
            $body = __("emails.{$this->type}_body", ['name' => $user->name]);

            if ($pref->email) {
                Mail::raw($body, fn($msg) => $msg->to($user->email)->subject($subject));
            }

            if ($pref->in_app) {
                Notification::create([
                    'user_id' => $user->id,
                    'type' => $this->type,
                    'title' => $subject,
                    'body' => $body,
                ]);
            }
        }
    }
}
