<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\User;
class SidebarServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void 
     */
    public function boot()
    {
        view()->composer('*', function ($view) {
            $users =User::where('user_type', '!=', 1)
            ->where('user_type', '!=', 5)
            ->get();

            $view->with([ 'myusers' => $users ]);
        });
    } 
}
