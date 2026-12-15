<?php

use App\Slides\Deck;

it('loads 39 slides in deck order from the source record', function () {
    $deck = Deck::fromPath(base_path('docs/source-deck.md'));

    expect($deck->count())->toBe(39)
        ->and($deck->first()->number)->toBe(1)
        ->and($deck->last()->number)->toBe(39)
        ->and($deck->last()->inSlideshow)->toBeFalse()
        ->and($deck->find(26)?->title)->toBe('8h of work, often 2h with agents');
});

it('keeps slide 39 out of the main slideshow flag', function () {
    $deck = Deck::fromPath(base_path('docs/source-deck.md'));
    $main = array_filter($deck->slides, fn ($slide) => $slide->inSlideshow);

    expect($main)->toHaveCount(38)
        ->and($deck->find(39)?->layout)->toBe('appendix');
});
