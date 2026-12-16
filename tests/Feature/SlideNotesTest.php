<?php

use App\Slides\Deck;

it('writes presenter notes as spoken lines rather than action cues', function () {
    $deck = app(Deck::class);
    $demoSlides = [];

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

    expect($deck->find(36)?->notes)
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
        ->toContain('Then Q&A.')
        ->not->toContain('Then how to study in the AI age, and Q&A.')
        ->not->toContain('we implement Space Invaders live from the FRD')
        ->not->toContain('Seven blocks.')
        ->not->toContain('Cost of AI agents')
        ->not->toContain('0:04-0:06 | Agenda')
        ->and($deck->find(1)?->notes)->toStartWith('Hello everyone.')
        ->and($deck->find(32)?->notes)->toStartWith('Last topic before Q&A.')
        ->and($deck->find(34)?->notes)->toStartWith('Learn it deeply:');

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
        ->toContain("Plan Mode: the agent's questioning phase before any code. I point at that on the slide. Then I switch to Grok Build and show you Plan Mode (https://docs.grok.com/build/agents-window/agent/plan-mode).")
        ->toContain('Questions: what the agent asks before building. I point at that on the slide. Then I switch to Grok Build and walk through the questions the agent asks.')
        ->toContain('Build: the code and tests produced from the approved plan, with evidence per acceptance criterion. I point at that on the slide. Then I switch to Grok Build and show you the build and the evidence.')
        ->toContain('SDLC: specs, coding, testing.')
        ->toContain('We restart with verification.')
        ->not->toContain('three-lives')
        ->not->toContain('[SCREENSHOT')
        ->not->toContain('Tibor')
        ->not->toContain('Live steps:')
        ->not->toContain('Say: ');

    expect($deck->find(19)?->notes)
        ->toContain('Transition: First, the limits of AI: what models invent, omit, or overstate.')
        ->not->toContain('By supervising, not spectating');

    expect($deck->find(20)?->notes)
        ->toStartWith('Models invent, omit, and overstate.')
        ->toContain('I have seen a HUD that says four lives while the ship still has three.')
        ->toContain("That is why verification is the engineer's job, not the model's.")
        ->toContain('Foundations still apply: four years of SE, at a new speed.')
        ->not->toContain('Say: ')
        ->not->toContain('Tibor');

    expect($deck->find(21)?->notes)
        ->toStartWith('Practices still apply: specs, tests, code review, traceability, process.')
        ->toContain('Judgment is mine: what done means, whether to merge, when the agent is wrong.')
        ->toContain('Agents change the speed, not the discipline.')
        ->toContain('Next, verification and validation.')
        ->not->toContain('did we build it right, and did we build the right thing?')
        ->not->toContain('Say: ')
        ->not->toContain('Tibor');

    expect($deck->find(24)?->notes)
        ->toStartWith('If a real failure happened in case 1 or 2, I use it. If not, the four-lives spec is the backup failure scenario.')
        ->toContain('The failing run: the red test or wrong HUD in Grok Build. I point at that on the slide. Then I switch to Grok Build and show you the failing run.')
        ->toContain('The logs: runtime evidence before any fix. I point at that on the slide. Then I switch to Grok Build and show you the logs (https://anyblockers.com/posts/runtime-context).')
        ->toContain('The check: a new test that blocks the mistake, re-running only the failing part. I point at that on the slide. Then I switch to Grok Build and show you the check, then re-run only the failing part.')
        ->toContain('So what does a software engineer need now?')
        ->not->toContain('three-lives')
        ->not->toContain('[SCREENSHOT')
        ->not->toContain('Tibor')
        ->not->toContain('Live steps:')
        ->not->toContain('Say: ')
        ->not->toContain('SDLC:');

    expect($deck->find(26)?->notes)
        ->toStartWith('This is a Grok Build project.')
        ->toContain('The spec file: SPEC.md in the prompts folder, a Space Invaders requirements doc the agent implements straight from, no clarifying questions, no Plan Mode. I point at that on the slide. Then I switch to Grok Build and show you the spec file.')
        ->toContain('Parallel agents: each running in its own worktree or cloud VM on scoped subtasks. I point at that on the slide. Then I switch to Grok Build and show you the parallel agents (https://docs.grok.com/build/agents-window/configuration/worktrees, https://docs.grok.com/build/agents-window/cloud-agent).')
        ->toContain("The merged result: each agent's output reviewed on its own before a human merges, with the human merge as the ship gate. I point at that on the slide. Then I switch to Grok Build and show you the merged result.")
        ->toContain('None of this is brand new.')
        ->not->toContain('[SCREENSHOT')
        ->not->toContain('Tibor')
        ->not->toContain('Live steps:')
        ->not->toContain('Demo cue:')
        ->not->toContain('Say: ')
        ->not->toContain('SDLC:');
});

it('keeps screenshot placeholders on case slide bodies', function () {
    $source = file_get_contents(base_path('docs/source-deck.md'));
    $deck = app(Deck::class);

    expect($source)
        ->not->toContain('Case 5: coding from Grok Bot')
        ->not->toContain('[SCREENSHOT');

    $case1 = str($source)->after("## Slide 12\n")->before('## Slide 13')->toString();
    $case2 = str($source)->after("## Slide 18\n")->before('## Slide 19')->toString();

    expect($case1)
        ->not->toContain('[SCREENSHOT')
        ->and($deck->find(12)?->notes)->not->toContain('[SCREENSHOT');

    expect($case2)
        ->not->toContain('[SCREENSHOT')
        ->and($deck->find(18)?->notes)->not->toContain('[SCREENSHOT')
        ->and($deck->find(18)?->notes)->not->toContain('three-lives');

    $case3 = str($source)->after("## Slide 24\n")->before('## Slide 25')->toString();

    expect($case3)
        ->not->toContain('[SCREENSHOT')
        ->not->toContain('SDLC stage')
        ->not->toContain('Point out in the UI')
        ->and($deck->find(24)?->notes)->not->toContain('[SCREENSHOT')
        ->and($deck->find(24)?->notes)->not->toContain('three-lives');

    $case4 = str($source)->after("## Slide 26\n")->before('## Slide 27')->toString();

    expect($case4)
        ->not->toContain('[SCREENSHOT')
        ->not->toContain('SDLC stage')
        ->not->toContain('Point out in the UI')
        ->and($deck->find(26)?->notes)->not->toContain('[SCREENSHOT')
        ->and($deck->find(26)?->notes)->not->toContain('Live steps:');
});

it('points leftover notes at the slides that still follow', function () {
    $deck = app(Deck::class);

    expect($deck->find(29)?->notes)
        ->toContain('Transition: Tokens are a project cost.')
        ->not->toContain('Let me show you Grok Bot')
        ->not->toContain('Coding does not only happen in the editor.');

    expect($deck->find(31)?->notes)
        ->toContain('Transition: Studying in the AI age.')
        ->not->toContain('Space Invaders, live from the FRD');

    expect($deck->find(28)?->notes)
        ->toContain('Grok Build or from Grok Bot. Case 2.')
        ->not->toContain('case 5 next');

    expect($deck->find(1)?->notes)
        ->toContain('Two hours. Things may break. That is part of the lesson.')
        ->not->toContain('We build Space Invaders live from a written FRD.');

    expect($deck->find(30)?->notes)
        ->toContain('Transition: Act responsibly.');

    expect($deck->find(34)?->notes)
        ->toContain('Transition: Questions?');
});
