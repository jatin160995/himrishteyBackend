<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use App\Models\UserActivityLog;
use Illuminate\Support\Facades\Log;

class LogUserActivity
{
    public function handle(Login $event): void
    {
        try {
            UserActivityLog::create([
                'username' => $event->user->display_name, // Ensure 'username' exists in User model
                'activity_type' => 'login',
                'activity_time' => now(),
            ]);
            Log::info('User login activity logged: ' . now());
        } catch (\Exception $e) {
            Log::error('Error logging user login: ' . $e->getMessage());
        }
    }
}

