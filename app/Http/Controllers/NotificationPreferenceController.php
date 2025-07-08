<?php
namespace App\Http\Controllers;

use App\Models\UserNotificationPreference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationPreferenceController extends Controller
{
    public function setPreferences()
    {
        $user = Auth::user();
        $role = $user->role;

        $types = collect(config('notifications.types'))
            ->filter(fn($item) => in_array($role, $item['roles']))
            ->mapWithKeys(fn($item, $key) => [$key => $item]);

        foreach ($types as $type => $info) {
            UserNotificationPreference::firstOrCreate([
                'user_id' => $user->id,
                'type' => $type,
            ], [
                'enabled' => true,
                'in_app' => true,
                'email' => false,
                'frequency' => 'immediate',
            ]);
        }

        $preferences = UserNotificationPreference::where('user_id', $user->id)->get()->keyBy('type');

        return view('preferences', compact('types', 'preferences'));
    }

    public function store(Request $request)
    {
        // return $request;
        $user = Auth::user();

        foreach ($request->input('preferences', []) as $type => $data) {
            UserNotificationPreference::updateOrCreate(
                ['user_id' => $user->id, 'type' => $type],
                [
                    'enabled' => isset($data['enabled']),
                    'in_app' => isset($data['in_app']),
                    'email' => isset($data['email']),
                    'frequency' => $data['frequency'] ?? 'immediate',
                ]
            );
        }

        return redirect()->back()->with('success', 'Preferences updated successfully.');
    }
}
