<?php

namespace App\Providers;

use App\Slides\ChromePdfPrinter;
use App\Slides\Deck;
use App\Slides\PdfPrinter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(Deck::class, fn (): Deck => Deck::fromPath(base_path('docs/source-deck.md')));
        $this->app->singleton(PdfPrinter::class, ChromePdfPrinter::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
