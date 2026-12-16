<?php

use App\Slides\Deck;

it('loads 36 talk slides ending on Thank You', function () {
    $deck = Deck::fromPath(base_path('docs/source-deck.md'));
    $appendix = array_filter($deck->slides, fn ($slide) => ! $slide->inSlideshow);

    expect($deck->count())->toBe(36)
        ->and($deck->first()->number)->toBe(1)
        ->and($deck->find(36)?->title)->toBe('Thank You')
        ->and($deck->find(36)?->layout)->toBe('close')
        ->and($deck->find(36)?->inSlideshow)->toBeTrue()
        ->and($deck->last()->number)->toBe(36)
        ->and($deck->last()->title)->toBe('Thank You')
        ->and($deck->find(37))->toBeNull()
        ->and($appendix)->toBeEmpty()
        ->and($deck->find(4)?->title)->toBe('By the end, you can')
        ->and($deck->find(4)?->layout)->toBe('verbs')
        ->and($deck->find(5)?->title)->toBe('Why now')
        ->and($deck->find(5)?->layout)->toBe('why-now')
        ->and($deck->find(5)?->lines)->toBe([
            'Generation is cheap. Judgment is scarce.',
            'And so is your token budget.',
        ])
        ->and($deck->find(6)?->title)->toBe('Cost of AI agents')
        ->and($deck->find(6)?->layout)->toBe('cost')
        ->and($deck->find(6)?->lines)->toBe([
            'Model cost',
            'Model',
            'Price per million tokens',
            'Grok 4.7',
            '$2 (≈68 THB) in / $6 (≈204 THB) out',
            'Claude Sonnet 5.5',
            '$2 (≈68 THB) in / $10 (≈340 THB) out',
            'GPT-6.2 Sol',
            '$2 (≈68 THB) in / $10 (≈340 THB) out',
            'Plan cost',
            'Plan',
            'Monthly price',
            'Grok Premium',
            '$30 (≈1,019 THB)',
            'Grok Super',
            '$100 (≈3,396 THB)',
            'Grok Ultra',
            '$200 (≈6,793 THB)',
            'Grok Plus',
            '$8 (≈272 THB)',
            'ChatGPT Plus',
            '$20 (≈679 THB)',
            'Claude Pro',
            '$20 (≈679 THB)',
            'Copilot Pro',
            '$10 (≈340 THB)',
            'Engineer cost',
            '25,000 to 100,000+ baht per month',
        ])
        ->and($deck->find(3)?->title)->toBe('Today, in 2 hours')
        ->and($deck->find(3)?->layout)->toBe('agenda')
        ->and($deck->find(7)?->title)->toBe('Quick poll: hands up')
        ->and($deck->find(8)?->title)->toBe('Language in, code out')
        ->and($deck->find(8)?->layout)->toBe('section')
        ->and($deck->find(14)?->title)->toBe('The loop')
        ->and($deck->find(14)?->layout)->toBe('section')
        ->and($deck->find(16)?->title)->toBe('A task spec is a requirement')
        ->and($deck->find(16)?->layout)->toBe('spec')
        ->and($deck->find(17)?->title)->toBe('Your input: vague to verifiable')
        ->and($deck->find(17)?->layout)->toBe('steps')
        ->and($deck->find(10)?->title)->toBe('How an AI agent works')
        ->and($deck->find(10)?->layout)->toBe('pipeline')
        ->and($deck->find(11)?->title)->toBe('How a coding agent works')
        ->and($deck->find(11)?->layout)->toBe('pipeline-coding')
        ->and($deck->find(11)?->layout)->not->toBe('case')
        ->and($deck->find(11)?->layout)->not->toBe('pipeline')
        ->and($deck->find(12)?->title)->toBe('Case 1: a tour of Grok Build')
        ->and($deck->find(12)?->layout)->toBe('case-tour')
        ->and($deck->find(12)?->layout)->not->toBe('case')
        ->and($deck->find(12)?->layout)->not->toBe('numbered')
        ->and($deck->find(12)?->pairs())->toBe([
            ['term' => 'Chat', 'text' => 'the conversation with the agent'],
            ['term' => 'Agent sidebar', 'text' => 'the list of chats'],
            ['term' => 'Artifacts', 'text' => 'browser, Git, files'],
        ])
        ->and($deck->find(13)?->title)->toBe('Your prompt is natural language programming')
        ->and($deck->find(15)?->title)->toBe('Spec → plan → agents → review → ship')
        ->and($deck->find(15)?->layout)->toBe('pipeline')
        ->and($deck->find(18)?->title)->toBe('Case 2: spec to code and tests')
        ->and($deck->find(18)?->layout)->toBe('case-tour')
        ->and($deck->find(18)?->layout)->not->toBe('case')
        ->and($deck->find(18)?->pairs())->toBe([
            ['term' => 'Plan Mode', 'text' => "the agent's questioning phase before any code"],
            ['term' => 'Questions', 'text' => 'what the agent asks before building'],
            ['term' => 'Build', 'text' => 'the code and tests produced from the approved plan, with evidence per acceptance criterion'],
        ])
        ->and($deck->find(12)?->pairs())->toHaveCount(3)
        ->and($deck->find(19)?->title)->toBe('What SE')
        ->and($deck->find(19)?->layout)->toBe('numbered')
        ->and($deck->find(20)?->title)->toBe('Limits of AI')
        ->and($deck->find(20)?->layout)->toBe('concepts')
        ->and($deck->find(20)?->conceptBlocks()['kicker'])->toBe('Models invent, omit, and overstate.')
        ->and($deck->find(21)?->title)->toBe('Foundations still apply')
        ->and($deck->find(21)?->layout)->toBe('concepts')
        ->and($deck->find(21)?->conceptBlocks()['kicker'])->toBe('Agents change the speed, not the discipline.')
        ->and($deck->find(21)?->conceptBlocks()['pairs'])->toBe([
            ['term' => 'Practices', 'text' => 'specs, tests, code review, traceability, process'],
            ['term' => 'Judgment', 'text' => 'what done means, whether to merge, when the agent is wrong'],
        ])
        ->and($deck->find(22)?->title)->toBe('Verification and validation')
        ->and($deck->find(23)?->title)->toBe('Where it breaks')
        ->and($deck->find(24)?->title)->toBe('Case 3: failure and recovery')
        ->and($deck->find(24)?->layout)->toBe('case-tour')
        ->and($deck->find(24)?->layout)->not->toBe('case')
        ->and($deck->find(24)?->pairs())->toBe([
            ['term' => 'The failing run', 'text' => 'the red test or wrong HUD in Grok Build'],
            ['term' => 'The logs', 'text' => 'runtime evidence before any fix'],
            ['term' => 'The check', 'text' => 'a new test that blocks the mistake, re-running only the failing part'],
        ])
        ->and($deck->find(25)?->title)->toBe('In the')
        ->and($deck->find(25)?->layout)->toBe('numbered')
        ->and($deck->find(26)?->title)->toBe('Case 4: several agents, one task')
        ->and($deck->find(26)?->layout)->toBe('case-tour')
        ->and($deck->find(26)?->layout)->not->toBe('case')
        ->and($deck->find(26)?->pairs())->toBe([
            ['term' => 'The spec file', 'text' => 'SPEC.md in the prompts folder, a Space Invaders requirements doc the agent implements straight from, no clarifying questions, no Plan Mode'],
            ['term' => 'Parallel agents', 'text' => 'each running in its own worktree or cloud VM on scoped subtasks'],
            ['term' => 'The merged result', 'text' => "each agent's output reviewed on its own before a human merges, with the human merge as the ship gate"],
        ])
        ->and($deck->find(28)?->title)->toBe('What agents can do across the SDLC')
        ->and($deck->find(28)?->layout)->toBe('sdlc')
        ->and($deck->find(29)?->title)->toBe('8h of work, often 2h with agents')
        ->and($deck->find(29)?->layout)->toBe('hours')
        ->and($deck->find(30)?->title)->toBe('Tokens are a project cost')
        ->and($deck->find(31)?->title)->toBe('Act responsibly')
        ->and($deck->find(32)?->title)->toBe('Studying in the AI age')
        ->and($deck->find(32)?->layout)->toBe('section')
        ->and($deck->find(33)?->title)->toBe('Why study more now, not less')
        ->and($deck->find(33)?->layout)->toBe('concepts')
        ->and($deck->find(34)?->title)->toBe('How to study now')
        ->and($deck->find(34)?->layout)->toBe('concepts')
        ->and($deck->find(35)?->title)->toBe('Questions?')
        ->and($deck->find(35)?->layout)->toBe('section')
        ->and($deck->last()->title)->toBe('Thank You')
        ->and($deck->last()->layout)->toBe('close');
});

it('keys close, agenda, section, spec, steps, sdlc, and hours by 6e7a098 titles', function () {
    $deck = Deck::fromPath(base_path('docs/source-deck.md'));
    $layouts = [];

    foreach ($deck->slides as $slide) {
        $layouts[$slide->title] = $slide->layout;
    }

    expect($layouts['Thank You'])->toBe('close')
        ->and($layouts['Today, in 2 hours'])->toBe('agenda')
        ->and($layouts['Language in, code out'])->toBe('section')
        ->and($layouts['The loop'])->toBe('section')
        ->and($layouts['Studying in the AI age'])->toBe('section')
        ->and($layouts['Questions?'])->toBe('section')
        ->and($layouts['A task spec is a requirement'])->toBe('spec')
        ->and($layouts['Your input: vague to verifiable'])->toBe('steps')
        ->and($layouts['What agents can do across the SDLC'])->toBe('sdlc')
        ->and($layouts['8h of work, often 2h with agents'])->toBe('hours')
        ->and($deck->last()->layout)->toBe('close')
        ->and($deck->last()->title)->toBe('Thank You');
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

it('parses the cost slide into three table sections', function () {
    $slide = Deck::fromPath(base_path('docs/source-deck.md'))->find(6);
    $sections = $slide?->costSections();

    expect($slide)->not->toBeNull()
        ->and($sections)->toHaveCount(3)
        ->and($sections[0]['heading'])->toBe('Model cost')
        ->and($sections[0]['columns'])->toBe(['Model', 'Price per million tokens'])
        ->and($sections[0]['rows'])->toBe([
            ['Grok 4.7', '$2 (≈68 THB) in / $6 (≈204 THB) out'],
            ['Claude Sonnet 5.5', '$2 (≈68 THB) in / $10 (≈340 THB) out'],
            ['GPT-6.2 Sol', '$2 (≈68 THB) in / $10 (≈340 THB) out'],
        ])
        ->and($sections[1]['heading'])->toBe('Plan cost')
        ->and($sections[1]['columns'])->toBe(['Plan', 'Monthly price'])
        ->and($sections[1]['rows'])->toHaveCount(7)
        ->and($sections[1]['rows'][0])->toBe(['Grok Premium', '$30 (≈1,019 THB)'])
        ->and($sections[1]['rows'][3])->toBe(['Grok Plus', '$8 (≈272 THB)'])
        ->and($sections[1]['rows'][6])->toBe(['Copilot Pro', '$10 (≈340 THB)'])
        ->and($sections[2]['heading'])->toBe('Engineer cost')
        ->and($sections[2]['highlight'])->toBeTrue()
        ->and($sections[2]['rows'])->toBe([
            ['25,000 to 100,000+ baht per month'],
        ]);
});

it('keeps the Space Invaders FRD in prompts/SPEC.md, not on slides', function () {
    $source = file_get_contents(base_path('docs/source-deck.md'));
    $spec = file_get_contents(base_path('prompts/SPEC.md'));

    expect($source)
        ->not->toContain('Space Invaders spec (1/6)')
        ->not->toContain('## Slide 46')
        ->not->toContain('## Slide 42')
        ->not->toContain('skipped in slideshow')
        ->not->toContain('Try this prompt')
        ->and($spec)->toContain('# Space Invaders — Functional Requirements Document')
        ->and($spec)->toContain('Do not ask clarifying questions')
        ->and($spec)->toContain('Do not enter Plan Mode')
        ->and($spec)->toContain('A new run starts with **4 lives**.')
        ->and($spec)->toContain('remaining lives **0**, **1**, **3**, and **4**')
        ->and($spec)->toContain('Tests for remaining lives **0**, **1**, **3**, and **4**')
        ->and($spec)->toContain('5 rows × 8 columns')
        ->and($spec)->toContain('Top row (row 0): **30**. Next two rows (rows 1–2): **20**. Bottom two rows (rows 3–4): **10**.')
        ->and($spec)->toContain('including a **0-score** case')
        ->and($spec)->toContain('Traceability to the requirement ID')
        ->and($spec)->toContain('A human merge is the gate')
        ->and($spec)->toContain('Split the work into scoped subtasks for parallel agents. Those sub-agents are Composer 2.5.')
        ->and($spec)->not->toContain('A new run starts with **3 lives**.');
});

it('does not keep the Eric Zakariasson SDLC prompt on slides', function () {
    $deck = Deck::fromPath(base_path('docs/source-deck.md'));
    $source = file_get_contents(base_path('docs/source-deck.md'));

    expect($source)
        ->not->toContain('Try this prompt (1/6)')
        ->not->toContain('## Slide 43')
        ->and($deck->find(30)?->title)->toBe('Tokens are a project cost')
        ->and($source)->not->toContain('Case 5: coding from Grok Bot')
        ->and($source)->not->toContain("\nAfter today\n")
        ->and($source)->not->toContain("\nWhat you leave with\n")
        ->and($deck->find(34)?->title)->toBe('How to study now')
        ->and($deck->find(34)?->notes)->not->toContain('Eric Zakariasson');
});
