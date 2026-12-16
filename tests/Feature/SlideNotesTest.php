<?php

use App\Slides\Deck;

it('writes presenter notes as spoken lines rather than action cues', function () {
    $deck = app(Deck::class);
    $demoSlides = [11, 17, 20, 23, 27];

    foreach ($deck->slides as $slide) {
        expect($slide->notes)
            ->not->toContain('Say: ')
            ->not->toContain('Thank Dr. Pree and the department.')
            ->not->toContain('Open the floor.')
            ->not->toContain('Ask, one at a time')
            ->not->toContain('Read the six verbs')
            ->not->toContain('Point out:')
            ->not->toContain('Adapt:')
            ->not->toContain('Pause after each line')
            ->not->toContain('During the break:')
            ->not->toContain('Listen for:')
            ->not->toContain('Keep walking the prompt')
            ->not->toContain('Notes only:')
            ->not->toContain('Reset the demo repo')
            ->not->toContain('Walk left to right')
            ->not->toContain('Walk the example')
            ->not->toContain('Walk the six cards')
            ->not->toContain('Keep it short')
            ->not->toContain("Keep the word 'often'")
            ->not->toContain('NLP link:')
            ->not->toContain('Short talk-through')
            ->not->toContain('talking points doc')
            ->not->toContain('[MY STORY]')
            ->not->toContain('Point at lives');

        if (! in_array($slide->number, $demoSlides, true)) {
            expect($slide->notes)
                ->not->toContain('Live steps:')
                ->not->toContain('Demo cue:')
                ->not->toContain('Tibor adds');
        }
    }

    expect($deck->find(38)?->notes)
        ->toContain('Thank you, Dr. Pree, and thank you to the department.')
        ->toContain('The slides are at github.com/tibor-src/camt-presentation.')
        ->not->toContain('presentation PDF');
});

it('does not start speaker notes with a timing marker or a repeated title', function () {
    $deck = app(Deck::class);

    foreach ($deck->slides as $slide) {
        $first = str($slide->notes)->trim()->before("\n")->toString();

        expect($first)
            ->not->toMatch('/^\d{1,2}:\d{2}(?:-\d{1,2}:\d{2})?\s*\|/')
            ->not->toBe($slide->title);
    }

    expect($deck->find(3)?->notes)
        ->toStartWith('Six blocks.')
        ->not->toContain('Seven blocks.')
        ->not->toContain('Cost of AI agents')
        ->not->toContain('0:04-0:06 | Agenda')
        ->and($deck->find(1)?->notes)->toStartWith('Hello everyone.')
        ->and($deck->find(31)?->notes)->toContain('1:29-1:31 Open prompts/SPEC.md');
});

it('keeps screenshot placeholders on case slide bodies', function () {
    $source = file_get_contents(base_path('docs/source-deck.md'));
    $deck = app(Deck::class);

    foreach ([11, 17, 20, 23, 27] as $number) {
        $chunk = str($source)->after("## Slide {$number}\n")->before('## Slide '.($number + 1))->toString();
        $body = str($chunk)->before('Speaker notes:')->toString();

        expect($body)->toContain('[SCREENSHOT:')
            ->and($deck->find($number)?->notes)->toContain('Live steps:');
    }
});
