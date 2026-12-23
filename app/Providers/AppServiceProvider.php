<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        View::composer('components.site-navbar', static function ($view): void {
            $view->with('navCategories', Category::query()->orderBy('name')->get(['slug', 'name']));
        });

        View::composer('layout', static function ($view): void {
            $view->with('siteSettings', SiteSetting::query()->whereIn('name', [
                'general_site_name',
                'general_contact_email',
                'footer_tagline',
                'footer_facebook',
                'footer_instagram',
                'footer_x',
                'footer_youtube',
                'footer_tiktok',
                'footer_linkedin',
            ])->pluck('value', 'name'));
        });
    }
}
