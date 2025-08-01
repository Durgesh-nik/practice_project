<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Log;

class BroadcastServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application broadcast services.
     */
    public function boot()
    {
        // Broadcasting routes are now handled in routes/api.php
        // Only load the channels file
        require base_path('routes/channels.php');
    }
}
