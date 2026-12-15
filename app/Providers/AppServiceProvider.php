<?php

namespace App\Providers;

use App\Slides\Deck;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(Deck::class, fn (): Deck => Deck::fromPath(base_path('docs/source-deck.md')));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
