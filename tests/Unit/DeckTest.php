<?php

use App\Slides\Deck;

it('loads 44 talk slides ending on Thank You', function () {
    $deck = Deck::fromPath(base_path('docs/source-deck.md'));
    $appendix = array_filter($deck->slides, fn ($slide) => ! $slide->inSlideshow);

    expect($deck->count())->toBe(44)
        ->and($deck->first()->number)->toBe(1)
        ->and($deck->find(44)?->title)->toBe('Thank You')
        ->and($deck->find(44)?->layout)->toBe('close')
        ->and($deck->find(44)?->inSlideshow)->toBeTrue()
        ->and($deck->last()->number)->toBe(44)
        ->and($deck->last()->title)->toBe('Thank You')
        ->and($deck->find(45))->toBeNull()
        ->and($appendix)->toBeEmpty()
        ->and($deck->find(32)?->title)->toBe('8h of work, often 2h with agents')
        ->and($deck->find(36)?->title)->toBe('Space Invaders, live')
        ->and($deck->find(36)?->layout)->toBe('section')
        ->and($deck->find(37)?->title)->toBe('The FRD, built live')
        ->and($deck->find(37)?->layout)->toBe('steps')
        ->and($deck->find(41)?->title)->toBe('After today')
        ->and($deck->find(42)?->title)->toBe('What you leave with')
        ->and($deck->find(5)?->title)->toBe('Generation is cheap.')
        ->and($deck->find(5)?->layout)->toBe('statement')
        ->and($deck->find(5)?->lines)->toBe([
            'Why now',
            'Judgment is scarce.',
            'And so is your token budget.',
        ]);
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
        ->not->toContain('skipped in slideshow')
        ->and($spec)->toContain('# Space Invaders — Functional Requirements Document')
        ->and($spec)->toContain('Do not ask clarifying questions');
});

it('keeps Eric Zakariasson SDLC prompt verbatim across slides 26 to 31', function () {
    $deck = Deck::fromPath(base_path('docs/source-deck.md'));
    $bodies = [];

    foreach (range(26, 31) as $number) {
        $slide = $deck->find($number);

        expect($slide)->not->toBeNull()
            ->and($slide->layout)->toBe('prompt')
            ->and($slide->title)->toStartWith('Try this prompt (');

        $bodies[] = $slide->promptBlocks()['body'];
    }

    $joined = implode("\n\n", $bodies);
    $source = file_get_contents(base_path('docs/source-deck.md'));

    expect($joined)->toContain('### Optional Context (leave blank to infer from the repo)')
        ->and($joined)->toContain('(`AGENTS.md`, `.cursor/rules`, `CLAUDE.md`, etc.)')
        ->and($joined)->toContain('  - A narrow autonomous lane on one low-risk internal tool or bounded subsystem where agents carry work end-to-end through release.')
        ->and($joined)->toContain('Present a concise, file-referenced report covering sections 1 to 5, ending with a prioritized shortlist of the top 3 to 5 concrete tasks to execute first (ordered by leverage vs. effort), and ask which slice to start on unless my mode above says to proceed.')
        ->and($source)->toContain('## Slide 42')
        ->and($deck->find(42)?->title)->toBe('What you leave with')
        ->and($deck->find(42)?->notes)->not->toContain('Eric Zakariasson');
});
