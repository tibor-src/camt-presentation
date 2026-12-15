<?php

namespace App\Http\Controllers;

use App\Slides\Deck;
use App\Slides\Slide;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SlideController extends Controller
{
    public function home(Deck $deck): RedirectResponse
    {
        return redirect()->route('slides.show', $deck->first()->number);
    }

    public function show(Deck $deck, int $slide): View
    {
        return $this->page($deck, $slide, presenter: false);
    }

    public function presenter(Deck $deck, int $slide): View
    {
        return $this->page($deck, $slide, presenter: true);
    }

    private function page(Deck $deck, int $number, bool $presenter): View
    {
        $current = $deck->find($number);

        if ($current === null) {
            abort(404);
        }

        $previous = $deck->previous($current);
        $next = $deck->next($current);
        $view = $presenter ? 'slides.presenter' : 'slides.show';

        return view($view, [
            'deck' => $deck,
            'slide' => $current,
            'previous' => $previous,
            'next' => $next,
            'presenter' => $presenter,
            'prevUrl' => $previous instanceof Slide ? $this->urlFor($previous, $presenter) : '',
            'nextUrl' => $next instanceof Slide ? $this->urlFor($next, $presenter) : '',
            'firstUrl' => $this->urlFor($deck->first(), $presenter),
            'lastUrl' => $this->urlFor($deck->last(), $presenter),
            'toggleUrl' => $this->urlFor($current, ! $presenter),
        ]);
    }

    private function urlFor(Slide $slide, bool $presenter): string
    {
        return $presenter
            ? route('slides.presenter', $slide->number)
            : route('slides.show', $slide->number);
    }
}
