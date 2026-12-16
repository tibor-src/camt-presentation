<?php

use App\Slides\Deck;

it('writes presenter notes as spoken lines rather than action cues', function () {
    $deck = app(Deck::class);
    $demoSlides = [21, 24, 28];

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

    expect($deck->find(39)?->notes)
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
        ->and($deck->find(32)?->notes)->toContain('1:29-1:31 Open prompts/SPEC.md');

    expect($deck->find(12)?->notes)
        ->toStartWith('Grok Build main window.')
        ->toContain('Then I switch to Grok Build and show you the main window live.')
        ->toContain('Chat: the conversation with the agent. I point at that on the slide. Then I switch to Grok Build and show you the chat.')
        ->toContain('Agent sidebar: the list of chats. I point at that on the slide. Then I switch to Grok Build and show you the agent sidebar.')
        ->toContain('Artifacts: browser, Git, files. I point at that on the slide. Then I switch to Grok Build and show you the artifacts.')
        ->not->toContain('[SCREENSHOT')
        ->not->toContain('Tibor')
        ->not->toContain('Live steps:')
        ->not->toContain('Say: ')
        ->toContain('Your prompt is natural language programming, with all the problems you study in this course.');

    expect($deck->find(18)?->notes)
        ->toStartWith('The spec is the one the room just wrote, or the four-lives spec as backup.')
        ->toContain('Paste the spec: and switch to Plan Mode. I point at that on the slide. Then I switch to Grok Build and paste the spec and switch to Plan Mode (https://docs.grok.com/build/agents-window/agent/plan-mode).')
        ->toContain('Walk through the questions: and the plan it drafts, live with the room. I point at that on the slide. Then I switch to Grok Build and walk through the questions and the plan live with the room.')
        ->toContain('Build after sign-off: only after the plan is reviewed. I point at that on the slide. Then I switch to Grok Build and we build only after the plan is reviewed and signed off.')
        ->toContain('SDLC: specs, coding, testing.')
        ->toContain('We restart with verification.')
        ->not->toContain('three-lives')
        ->not->toContain('[SCREENSHOT')
        ->not->toContain('Tibor')
        ->not->toContain('Live steps:')
        ->not->toContain('Say: ');
});

it('keeps screenshot placeholders on case slide bodies', function () {
    $source = file_get_contents(base_path('docs/source-deck.md'));
    $deck = app(Deck::class);

    foreach ([21, 24, 28] as $number) {
        $chunk = str($source)->after("## Slide {$number}\n")->before('## Slide '.($number + 1))->toString();
        $body = str($chunk)->before('Speaker notes:')->toString();

        expect($body)->toContain('[SCREENSHOT:')
            ->and($deck->find($number)?->notes)->toContain('Live steps:');
    }

    $case1 = str($source)->after("## Slide 12\n")->before('## Slide 13')->toString();
    $case2 = str($source)->after("## Slide 18\n")->before('## Slide 19')->toString();

    expect($case1)
        ->not->toContain('[SCREENSHOT')
        ->and($deck->find(12)?->notes)->not->toContain('[SCREENSHOT');

    expect($case2)
        ->not->toContain('[SCREENSHOT')
        ->and($deck->find(18)?->notes)->not->toContain('[SCREENSHOT')
        ->and($deck->find(18)?->notes)->not->toContain('three-lives');
});
