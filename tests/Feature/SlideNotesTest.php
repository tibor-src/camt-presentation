<?php

use App\Slides\Deck;

it('writes presenter notes as spoken lines rather than action cues', function () {
    $deck = app(Deck::class);

    foreach ($deck->slides as $slide) {
        expect($slide->notes)
            ->not->toMatch('/^(Thank|Mention) /m')
            ->not->toContain('Thank Dr. Pree and the department.')
            ->not->toContain('Open the floor.')
            ->not->toContain('Ask, one at a time')
            ->not->toContain('Read the six verbs')
            ->not->toContain('Point out:');
    }

    expect($deck->find(44)?->notes)
        ->toContain('Say: Thank you, Dr. Pree, and thank you to the department.')
        ->toContain('Say: The slides and the presentation PDF are at github.com/tibor-src/camt-presentation.');
});
