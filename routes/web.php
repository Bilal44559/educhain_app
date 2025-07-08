<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\NotificationManualController;
use App\Http\Controllers\NotificationPreferenceController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     $role = 'student';

// $types = collect(config('notifications.types'))
//     ->filter(fn($item) => in_array($role, $item['roles']))
//     ->keys()
//     ->toArray();

//     $roles = config('notifications.types.draft_approval_required.roles');


//     return view('welcome');
// });

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/preferences', [NotificationPreferenceController::class, 'setPreferences'])
        ->middleware('role:student,publisher_admin')->name('preferences');
    Route::post('/preferences', [NotificationPreferenceController::class, 'store'])
        ->middleware('role:student,publisher_admin')->name('preferences.save');


    Route::get('/notifications/send', [NotificationManualController::class, 'index'])
        ->middleware('role:publisher_admin')->name('notifications.send');

    Route::post('/notifications/send', [NotificationManualController::class, 'send'])
        ->middleware('role:publisher_admin')->name('notifications.send.submit');

    Route::get('/notifications', [NotificationManualController::class, 'page'])->name('notifications.index');


});
