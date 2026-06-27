<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Logout;
use App\Models\UserActivityLog;
use Illuminate\Support\Facades\Log;

class LogUserLogout
{
    public function handle(Logout $event): void
    {
        try {
            UserActivityLog::create([
                'username' => $event->user->display_name,
                'activity_type' => 'logout',
                'activity_time' => now(),
            ]);
            Log::info('User logout activity logged: ' . $event->user->username);
        } catch (\Exception $e) {
            Log::error('Error logging user logout: ' . $e->getMessage());
        }
    }
}

