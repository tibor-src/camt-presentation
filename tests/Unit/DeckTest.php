<?php

use App\Slides\Deck;

it('loads 44 slides in deck order from the source record', function () {
    $deck = Deck::fromPath(base_path('docs/source-deck.md'));

    expect($deck->count())->toBe(44)
        ->and($deck->first()->number)->toBe(1)
        ->and($deck->last()->number)->toBe(44)
        ->and($deck->last()->title)->toBe('Thank You')
        ->and($deck->last()->inSlideshow)->toBeTrue()
        ->and($deck->find(32)?->title)->toBe('8h of work, often 2h with agents');
});

it('has no appendix slide', function () {
    $deck = Deck::fromPath(base_path('docs/source-deck.md'));
    $main = array_filter($deck->slides, fn ($slide) => $slide->inSlideshow);

    expect($main)->toHaveCount(44)
        ->and($deck->find(45))->toBeNull();

    foreach ($deck->slides as $slide) {
        expect($slide->layout)->not->toBe('appendix')
            ->and($slide->title)->not->toContain('alternative focus topics');
    }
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
