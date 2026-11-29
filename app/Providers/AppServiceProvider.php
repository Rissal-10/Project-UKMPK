<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Pagination\Paginator;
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
        Paginator::useTailwind();

        $allowed = array_keys(config('portal.animation_options', []));
        $style = config('portal.animation', 'subtle');
        if (config('app.debug') && request()->has('anim')) {
            $preview = request()->query('anim');
            if (is_string($preview) && in_array($preview, $allowed, true)) {
                $style = $preview;
            }
        }
        if (! in_array($style, $allowed, true)) {
            $style = 'subtle';
        }
        View::share('portalAnimation', $style);
        View::share('portalAnimationOptions', config('portal.animation_options', []));

        View::composer('layouts.app', function ($view) {
            $view->with('categories', Category::withCount(['articles' => function ($q) {
                $q->where('status', 'published');
            }])->orderBy('name')->get());
        });
    }
}
