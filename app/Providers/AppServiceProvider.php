<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\BusinessSetting;
use Illuminate\Support\Facades\Schema;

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
        $business = Schema::hasTable('business_settings') ? BusinessSetting::first():null;

        View::share('business', $business ?? (object)[
            'name' => '',
            'address' => '',
            'phone' => '',
            'whatsapp' => '',
            'google_maps_url' => '#',
            'social_media' => []
        ]);
    }
}
