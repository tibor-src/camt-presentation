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
            ->not->toContain('Point out:')
            ->not->toContain('Demo cue:')
            ->not->toContain('Live steps:')
            ->not->toContain('Adapt:')
            ->not->toContain('Pause after each line')
            ->not->toContain('During the break:')
            ->not->toContain('Listen for:')
            ->not->toContain('Keep walking the prompt')
            ->not->toContain('Notes only:')
            ->not->toContain('Tibor adds')
            ->not->toContain('Reset the demo repo')
            ->not->toContain('Walk left to right')
            ->not->toContain('Walk the example')
            ->not->toContain('Walk the six cards')
            ->not->toContain('Keep it to five minutes')
            ->not->toContain('Keep it short')
            ->not->toContain("Keep the word 'often'")
            ->not->toContain('NLP link:')
            ->not->toContain('Short talk-through')
            ->not->toContain('talking points doc')
            ->not->toContain('[MY STORY]')
            ->not->toContain('Back to the slides')
            ->not->toContain('Point at lives');
    }

    expect($deck->find(44)?->notes)
        ->toContain('Say: Thank you, Dr. Pree, and thank you to the department.')
        ->toContain('Say: The slides and the presentation PDF are at github.com/tibor-src/camt-presentation.');
});

it('keeps screenshot placeholders on case slide bodies, not in notes', function () {
    $source = file_get_contents(base_path('docs/source-deck.md'));
    $deck = app(Deck::class);

    foreach ([11, 17, 21, 23, 33] as $number) {
        $chunk = str($source)->after("## Slide {$number}\n")->before('## Slide '.($number + 1))->toString();
        $body = str($chunk)->before('Speaker notes:')->toString();

        expect($body)->toContain('[SCREENSHOT:')
            ->and($deck->find($number)?->notes)->not->toContain('[SCREENSHOT:')
            ->and($deck->find($number)?->notes)->not->toContain('Tibor adds');
    }
});
