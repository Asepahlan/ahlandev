<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Illuminate\Support\Facades\View;
use App\Models\Message;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['layouts.admin', 'admin.partials.sidebar'], function ($view) {
            // Check if table exists to prevent errors during migration
            try {
                $count = Message::where('is_read', false)->count();
                $view->with('unreadMessagesCount', $count);
            } catch (\Exception $e) {
                $view->with('unreadMessagesCount', 0);
            }
        });
    }
}
