<?php

use App\Slides\Deck;

it('loads 37 talk slides ending on Thank You', function () {
    $deck = Deck::fromPath(base_path('docs/source-deck.md'));
    $appendix = array_filter($deck->slides, fn ($slide) => ! $slide->inSlideshow);

    expect($deck->count())->toBe(37)
        ->and($deck->first()->number)->toBe(1)
        ->and($deck->find(37)?->title)->toBe('Thank You')
        ->and($deck->find(37)?->layout)->toBe('close')
        ->and($deck->find(37)?->inSlideshow)->toBeTrue()
        ->and($deck->last()->number)->toBe(37)
        ->and($deck->last()->title)->toBe('Thank You')
        ->and($deck->find(38))->toBeNull()
        ->and($appendix)->toBeEmpty()
        ->and($deck->find(4)?->title)->toBe('By the end, you can')
        ->and($deck->find(4)?->layout)->toBe('verbs')
        ->and($deck->find(5)?->title)->toBe('Why now')
        ->and($deck->find(5)?->layout)->toBe('why-now')
        ->and($deck->find(5)?->lines)->toBe([
            'Generation is cheap. Judgment is scarce.',
            'And so is your token budget.',
        ])
        ->and($deck->find(6)?->title)->toBe('Quick poll: hands up')
        ->and($deck->find(7)?->title)->toBe('Language in, code out')
        ->and($deck->find(19)?->title)->toBe('Case 3: failure and recovery')
        ->and($deck->find(20)?->title)->toBe('What SE')
        ->and($deck->find(20)?->layout)->toBe('numbered')
        ->and($deck->find(21)?->title)->toBe('In the')
        ->and($deck->find(25)?->title)->toBe('8h of work, often 2h with agents')
        ->and($deck->find(29)?->title)->toBe('Space Invaders, live')
        ->and($deck->find(29)?->layout)->toBe('section')
        ->and($deck->find(30)?->title)->toBe('The FRD, built live')
        ->and($deck->find(30)?->layout)->toBe('steps')
        ->and($deck->find(34)?->title)->toBe('After today')
        ->and($deck->find(35)?->title)->toBe('What you leave with');
});

it('composes the about slide into six stats and a location footer', function () {
    $slide = Deck::fromPath(base_path('docs/source-deck.md'))->find(2);
    $about = $slide?->aboutBlocks();

    expect($slide)->not->toBeNull()
        ->and($slide->layout)->toBe('about')
        ->and($about['stats'])->toHaveCount(6)
        ->and($about['stats'])->toContain(['term' => '25 talks,....', 'text' => ''])
        ->and($about['stats'])->toContain(['term' => 'Research', 'text' => 'human–agent communication'])
        ->and($about['footers'])->toBe([
            'Based in Chiang Mai  ·  Bot ambassador in the SpaceXSI community  ·  Web/X/LinkedIn: tibor.io',
        ]);
});

it('keeps the Space Invaders FRD in prompts/SPEC.md, not on slides', function () {
    $source = file_get_contents(base_path('docs/source-deck.md'));
    $spec = file_get_contents(base_path('prompts/SPEC.md'));

    expect($source)
        ->not->toContain('Space Invaders spec (1/6)')
        ->not->toContain('## Slide 45')
        ->not->toContain('## Slide 38')
        ->not->toContain('skipped in slideshow')
        ->not->toContain('Try this prompt')
        ->and($spec)->toContain('# Space Invaders — Functional Requirements Document')
        ->and($spec)->toContain('Do not ask clarifying questions');
});

it('does not keep the Eric Zakariasson SDLC prompt on slides', function () {
    $deck = Deck::fromPath(base_path('docs/source-deck.md'));
    $source = file_get_contents(base_path('docs/source-deck.md'));

    expect($source)
        ->not->toContain('Try this prompt (1/6)')
        ->not->toContain('## Slide 42')
        ->and($deck->find(26)?->title)->toBe('Case 5: coding from Grok Bot')
        ->and($deck->find(35)?->title)->toBe('What you leave with')
        ->and($deck->find(35)?->notes)->not->toContain('Eric Zakariasson');
});
