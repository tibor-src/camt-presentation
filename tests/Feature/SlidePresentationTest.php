<?php

use App\Slides\Deck;
use App\Slides\SlideSync;

it('redirects home to the first slide', function () {
    $this->get('/')
        ->assertRedirect(route('slides.show', 1));
});

it('redirects /slides to the first audience slide', function () {
    $this->get('/slides')
        ->assertRedirect(route('slides.show', 1));
});

it('does not expose a presenter audience switch on the public chrome', function () {
    $audience = $this->get(route('slides.show', 1))->assertOk()->getContent();
    $presenter = $this->get(route('slides.presenter', 1))->assertOk()->getContent();
    $js = file_get_contents(resource_path('js/app.js'));

    foreach ([$audience, $presenter] as $html) {
        expect($html)->not->toContain('>Presenter</a>')
            ->and($html)->not->toContain('>Audience</a>')
            ->and($html)->not->toContain('data-toggle=')
            ->and($html)->not->toContain('P presenter')
            ->and($html)->toContain('>Home</a>')
            ->and($html)->toContain('>End</a>');
    }

    expect($js)->not->toContain("case 'p'")
        ->and($js)->not->toContain("case 'P'")
        ->and($js)->not->toContain('dataset.toggle')
        ->and($js)->not->toContain('data-toggle');
});

it('returns 200 for every slide and presenter route', function () {
    $deck = app(Deck::class);

    expect($deck->count())->toBe(44);

    foreach ($deck->slides as $slide) {
        $this->get(route('slides.show', $slide->number))->assertOk();
        $this->get(route('slides.presenter', $slide->number))->assertOk();
    }
});

it('returns 404 outside navigation bounds', function () {
    $this->get('/slides/0')->assertNotFound();
    $this->get('/slides/45')->assertNotFound();
    $this->get('/presenter/0')->assertNotFound();
    $this->get('/presenter/45')->assertNotFound();
});

it('presents a two-hour agenda with one break', function () {
    $this->get(route('slides.show', 3))
        ->assertOk()
        ->assertSee('Today, in 2 hours', false)
        ->assertSee('Live demos throughout', false)
        ->assertSee('FRD live, study', false)
        ->assertDontSee('break at 0:45', false)
        ->assertDontSee('Ideas, study', false)
        ->assertDontSee('Today, in 3 hours', false)
        ->assertDontSee('breaks at 0:57 and 1:55', false);

    $this->get(route('slides.presenter', 1))
        ->assertOk()
        ->assertSee('Two hours, one break', false)
        ->assertSee('We build Space Invaders live from a written FRD', false)
        ->assertDontSee('You bring ideas and requirements', false)
        ->assertDontSee('Three hours, two breaks', false)
        ->assertDontSee('credits', false);
});

it('renders the agenda note as one line without a break', function () {
    $source = file_get_contents(base_path('docs/source-deck.md'));
    $agenda = str($source)->after('## Slide 3')->before('## Slide 4')->toString();
    $audience = $this->get(route('slides.show', 3))->assertOk()->getContent();
    $presenter = $this->get(route('slides.presenter', 3))->assertOk()->getContent();
    $css = file_get_contents(resource_path('css/app.css'));

    expect($agenda)
        ->toContain('Live demos throughout')
        ->not->toContain('break');

    foreach ([$audience, $presenter] as $html) {
        expect($html)
            ->toContain('class="agenda-note"')
            ->toContain('>Live demos throughout</li>')
            ->not->toContain('break at 0:45');
    }

    expect($css)
        ->toContain(".agenda li.agenda-note {\n        display: block;")
        ->not->toContain('.agenda-note,');
});

it('says 25 talks on slide 2', function () {
    $this->get(route('slides.show', 2))
        ->assertOk()
        ->assertSee('25 talks,....', false);

    $this->get(route('slides.presenter', 2))
        ->assertOk()
        ->assertSee('25 talks,....', false)
        ->assertSee('Since then I have done 25 talks,....', false)
        ->assertDontSee('Keep it short.', false);
});

it('composes slide 2 as a stats grid with a small footer', function () {
    $audience = $this->get(route('slides.show', 2))->assertOk()->getContent();
    $presenter = $this->get(route('slides.presenter', 2))->assertOk()->getContent();
    $css = file_get_contents(resource_path('css/app.css'));

    foreach ([$audience, $presenter] as $html) {
        expect($html)
            ->toContain('class="stat-grid"')
            ->toContain('<strong>25 talks,....</strong>')
            ->toContain('class="stat-footer"')
            ->toContain('Based in Chiang Mai  ·  Bot ambassador in the SpaceXSI community  ·  Web/X/LinkedIn: tibor.io')
            ->not->toContain('class="stat-kicker"')
            ->not->toContain('class="stat-kickers"')
            ->not->toContain('<strong>Based in Chiang Mai');
    }

    expect($css)
        ->toContain('.stat-footer {')
        ->not->toContain('.stat-kicker')
        ->not->toContain('.stat-kickers');
});

it('shows the hours line in the audience view', function () {
    $this->get(route('slides.show', 32))
        ->assertOk()
        ->assertSee('8h of work, often 2h with agents', false)
        ->assertDontSee('Speaker notes', false);
});

it('keeps speaker notes out of the audience view', function () {
    $this->get(route('slides.show', 1))
        ->assertOk()
        ->assertDontSee('Dr. Pree', false)
        ->assertDontSee('Dr. Chartchai', false)
        ->assertDontSee('0:00-0:02 | Title', false);
});

it('thanks Dr. Pree and Dr. Chartchai on slide 1 notes without mentioning credits', function () {
    $this->get(route('slides.show', 1))
        ->assertOk()
        ->assertDontSee('credits', false);

    $this->get(route('slides.presenter', 1))
        ->assertOk()
        ->assertSee('Dr. Pree and Dr. Chartchai', false)
        ->assertDontSee('credits', false);

    $this->get(route('slides.presenter', 2))
        ->assertOk()
        ->assertDontSee('Thank you, Dr. Pree and Dr. Chartchai', false);
});

it('shows speaker notes and the next slide in presenter view', function () {
    $this->get(route('slides.presenter', 1))
        ->assertOk()
        ->assertSee('Dr. Pree and Dr. Chartchai', false)
        ->assertSee('0:00-0:02 | Title', false)
        ->assertSee('Now', false)
        ->assertSee('Next', false)
        ->assertSee("Hi, I'm Tibor")
        ->assertSee('class="presenter-notes"', false)
        ->assertSee('class="notes-body"', false);
});

it('lays out presenter notes in two full-width columns', function () {
    $css = file_get_contents(resource_path('css/app.css'));

    expect($css)->toContain('.presenter-notes .notes-body')
        ->and($css)->toContain('column-count: 2')
        ->and($css)->toContain('column-fill: balance')
        ->and($css)->toContain('grid-column: 1 / -1')
        ->and($css)->not->toContain('max-width: 58rem')
        ->and($css)->not->toContain('column-fill: auto');
});

it('exposes first and last slide urls for Home and End', function () {
    $presenter = $this->get(route('slides.presenter', 2))->assertOk()->getContent();
    $audience = $this->get(route('slides.show', 2))->assertOk()->getContent();

    expect($presenter)->toContain('data-first="'.route('slides.presenter', 1).'"')
        ->and($presenter)->toContain('data-last="'.route('slides.presenter', 44).'"')
        ->and($presenter)->toContain('href="'.route('slides.presenter', 44).'"')
        ->and($audience)->toContain('data-first="'.route('slides.show', 1).'"')
        ->and($audience)->toContain('data-last="'.route('slides.show', 44).'"')
        ->and($audience)->toContain('href="'.route('slides.show', 44).'"');

    $js = file_get_contents(resource_path('js/app.js'));

    expect($js)->toContain("event.key === 'End'")
        ->and($js)->toContain("event.code === 'End'")
        ->and($js)->toContain('event.keyCode === 35')
        ->and($js)->toContain('event.which === 35')
        ->and($js)->toContain("getAttribute('data-last')")
        ->and($js)->toContain('go(isHome ? first : last)');
});

it('does not invent a next slide after the last slide', function () {
    $this->get(route('slides.presenter', 44))
        ->assertOk()
        ->assertSee('Thank You', false)
        ->assertDontSee('Last slide.', false)
        ->assertDontSee('presenter-upcoming', false)
        ->assertDontSee('data-next="http', false);
});

it('exposes empty prev/next urls at navigation bounds', function () {
    $first = $this->get(route('slides.show', 1))->assertOk();
    expect($first->getContent())->toContain('data-prev=""')
        ->and($first->getContent())->toContain('data-next="');

    $last = $this->get(route('slides.show', 44))->assertOk();
    expect($last->getContent())->toContain('data-next=""')
        ->and($last->getContent())->toContain('data-prev="');
});

it('renders every visible line from the source deck on the matching slide', function () {
    $deck = app(Deck::class);

    foreach ($deck->slides as $slide) {
        $html = $this->get(route('slides.show', $slide->number))->assertOk()->getContent();

        expect($html)->toContain(e($slide->title));

        foreach ($slide->visibleLines() as $line) {
            expect($html)->toContain(e($line));
        }
    }
});

it('exposes the same slide-sync contract on audience and presenter views', function () {
    $audience = $this->get(route('slides.show', 32))->assertOk();
    $presenter = $this->get(route('slides.presenter', 32))->assertOk();

    foreach ([$audience, $presenter] as $response) {
        expect($response->getContent())
            ->toContain('data-slide="32"')
            ->toContain('data-sync-storage="'.SlideSync::STORAGE_KEY.'"')
            ->toContain('data-sync-channel="'.SlideSync::CHANNEL.'"')
            ->toContain('data-sync-url="'.route('slides.sync.show').'"')
            ->toContain('data-sync-poll="'.SlideSync::POLL_MS.'"');
    }
});

it('renders an overview grid of every slide on audience and presenter views', function () {
    $deck = app(Deck::class);
    $audience = $this->get(route('slides.show', 1))->assertOk()->getContent();
    $presenter = $this->get(route('slides.presenter', 1))->assertOk()->getContent();

    foreach ([$audience, $presenter] as $html) {
        expect($html)->toContain('id="overview"')
            ->toContain('data-overview-toggle')
            ->toContain('O overview');
    }

    foreach ($deck->slides as $slide) {
        expect($audience)->toContain('data-overview-slide="'.$slide->number.'"')
            ->toContain(e($slide->title))
            ->toContain('href="'.route('slides.show', $slide->number).'"');

        expect($presenter)->toContain('data-overview-slide="'.$slide->number.'"')
            ->toContain('href="'.route('slides.presenter', $slide->number).'"');
    }

    expect(substr_count($audience, 'data-overview-slide="'))->toBe(44);
});

it('keeps Thank You as the last slide with a repo QR', function () {
    $deck = app(Deck::class);

    expect($deck->find(44)?->title)->toBe('Thank You')
        ->and($deck->find(44)?->layout)->toBe('close')
        ->and($deck->last()->number)->toBe(44)
        ->and($deck->last()->title)->toBe('Thank You');

    $html = $this->get(route('slides.show', 44))->assertOk()->getContent();

    expect($html)->toContain('class="close-repo"')
        ->and($html)->toMatch('/class="close-repo".*close-qr.*SCAN FOR THE REPO.*github\.com\/tibor-src\/camt-presentation.*The presentation PDF is in the repo\./s')
        ->and($html)->toContain('id="QRcode"')
        ->and($html)->toContain('SCAN FOR THE REPO')
        ->and($html)->not->toContain('Other focus options')
        ->and($html)->not->toContain('Last slide.')
        ->and($html)->not->toContain('Space Invaders spec');

    expect(file_get_contents(resource_path('css/app.css')))->toContain('clamp(16rem, 32vw, 24rem)');

    $this->get(route('slides.presenter', 44))
        ->assertOk()
        ->assertSee('Say: Thank you, Dr. Pree, and thank you to the department.', false)
        ->assertSee('Say: The Space Invaders FRD is in the repo as prompts/SPEC.md.', false)
        ->assertDontSee('an appendix FRD you can photograph', false)
        ->assertDontSee('Thank Dr. Pree and the department.', false)
        ->assertDontSee('Last slide.', false);
});

it('applies the 15 Dec improvement list on the changed slides', function () {
    $this->get(route('slides.show', 6))
        ->assertOk()
        ->assertSee('A mistake becomes a check', false)
        ->assertSee('Lint, types, tests, CI', false)
        ->assertDontSee('An AI software factory', false);

    $this->get(route('slides.presenter', 6))
        ->assertOk()
        ->assertSee('Your agents should never make the same error twice.', false)
        ->assertSee('meaningless weasel word', false);

    $this->get(route('slides.show', 10))
        ->assertOk()
        ->assertSee('files, plan, AGENTS.md', false)
        ->assertSee('Agents copy whatever patterns are already in the codebase.', false);

    $this->get(route('slides.show', 14))
        ->assertOk()
        ->assertSee('Spec → plan → agents → review → ship', false)
        ->assertSee('Plan Mode: questions, then an editable plan', false);

    $this->get(route('slides.show', 15))
        ->assertOk()
        ->assertSee('a check the agent can run and score', false)
        ->assertSee('a QA screenshot shows the HUD matching remaining lives', false);

    $this->get(route('slides.show', 17))
        ->assertOk()
        ->assertSee('Plan Mode questions, then the editable plan', false)
        ->assertSee('Evidence per acceptance criterion', false);

    $this->get(route('slides.show', 19))
        ->assertOk()
        ->assertSee('Review evidence, not every diff line: videos, screenshots, test output.', false);

    $this->get(route('slides.presenter', 19))
        ->assertOk()
        ->assertSee('our code review process has now really shrunk into looking at verification artifacts instead.', false);

    $this->get(route('slides.show', 20))
        ->assertOk()
        ->assertSee('Guessing a fix', false)
        ->assertSee('A band-aid copied later', false);

    $this->get(route('slides.presenter', 20))
        ->assertOk()
        ->assertSee('what seems like a harmless bandaid may lead to that pattern being copied by the next agent.', false);

    $this->get(route('slides.show', 21))
        ->assertOk()
        ->assertSee('reproduce, logs, then a check', false);

    $this->get(route('slides.show', 22))
        ->assertOk()
        ->assertSee('Mechanical gates: hooks, permissions, CI', false)
        ->assertSee('First-pass: Agent Review or Bugbot', false);

    $this->get(route('slides.show', 23))
        ->assertOk()
        ->assertSee('Separate worktrees (or cloud VMs)', false)
        ->assertSee('A strong model on the plan, cheaper models on subtasks', false);

    $this->get(route('slides.show', 24))
        ->assertOk()
        ->assertSee('Lauren Tan: agents made these old SE ideas cheap again.', false);

    $this->get(route('slides.show', 25))
        ->assertOk()
        ->assertSee('Agent Review, Bugbot, then a human decides', false)
        ->assertSee('automations and Grok Bot as the outer loop', false);

    $this->get(route('slides.show', 32))
        ->assertOk()
        ->assertSee('8h of work, often 2h with agents', false)
        ->assertDontSee('the time you gain depends on how much verification you still do', false);

    $this->get(route('slides.presenter', 32))
        ->assertOk()
        ->assertSee('the time you gain depends on how much verification you still do', false);

    $this->get(route('slides.show', 34))
        ->assertOk()
        ->assertSee('cost tokens on every run; lint and types are cheaper', false)
        ->assertSee('$260 in tokens', false);

    $this->get(route('slides.presenter', 34))
        ->assertOk()
        ->assertSee('I had estimated it would take 1-2 weeks, but was able to finish the migration in three days with $260 in tokens and hundreds of agents.', false);

    $this->get(route('slides.show', 36))
        ->assertOk()
        ->assertSee('Space Invaders, live', false)
        ->assertDontSee('Bring one idea', false);

    $this->get(route('slides.show', 37))
        ->assertOk()
        ->assertSee('The FRD, built live', false)
        ->assertSee('Open prompts/SPEC.md', false)
        ->assertSee('Paste it into Grok Build', false)
        ->assertSee('Do not use Plan Mode', false)
        ->assertDontSee('The agent asks clarifying questions; we shape the spec', false)
        ->assertDontSee('The room picks one or two', false);

    $this->get(route('slides.show', 39))
        ->assertOk()
        ->assertSee('The agent asks clarifying questions. You still have to know enough.', false)
        ->assertSee('Generation is cheap. Judgment takes study.', false);

    $this->get(route('slides.show', 40))
        ->assertOk()
        ->assertSee('Build something you are excited about; learn the fundamental when you hit a roadblock', false);

    $this->get(route('slides.presenter', 40))
        ->assertOk()
        ->assertSee('first help them build something they are excited about', false);

    $this->get(route('slides.show', 41))
        ->assertOk()
        ->assertSee('Spec template', false)
        ->assertSee('Review checklist', false)
        ->assertSee('Human gate', false)
        ->assertDontSee('Research ideas', false)
        ->assertDontSee('Co-op and first job', false);

    $this->get(route('slides.show', 42))
        ->assertOk()
        ->assertSee('one page, plus a definition-of-done column', false)
        ->assertSee('A correction becomes a check', false)
        ->assertDontSee('Demo recording', false)
        ->assertDontSee('if the department approves', false);
});

it('uses Space Invaders examples instead of a CSV export or student search', function () {
    $source = file_get_contents(base_path('docs/source-deck.md'));

    expect($source)
        ->not->toContain('CSV')
        ->not->toContain('grades report')
        ->not->toContain('student app')
        ->not->toContain('Add a search feature')
        ->not->toContain('Sort the students');

    $this->get(route('slides.show', 12))
        ->assertOk()
        ->assertSee('Make the aliens faster.', false)
        ->assertDontSee('Sort the students.', false);

    $this->get(route('slides.presenter', 12))
        ->assertOk()
        ->assertSee('Make the aliens faster.', false);

    $this->get(route('slides.show', 15))
        ->assertOk()
        ->assertSee('add three lives to Space Invaders', false)
        ->assertDontSee('CSV export', false);

    $this->get(route('slides.show', 16))
        ->assertOk()
        ->assertSee('Add a score to Space Invaders.', false)
        ->assertDontSee('student app', false);

    $this->get(route('slides.presenter', 16))
        ->assertOk()
        ->assertSee('score for what? per alien type?', false);

    $this->get(route('slides.presenter', 17))
        ->assertOk()
        ->assertSee('three-lives spec as backup', false)
        ->assertDontSee('CSV export spec', false);

    $this->get(route('slides.presenter', 19))
        ->assertOk()
        ->assertSee('a test that only asserts the HUD element exists', false)
        ->assertDontSee('CSV file exists', false);

    expect($source)
        ->not->toContain('Bring one idea')
        ->not->toContain('Your idea, built live')
        ->not->toContain('Research ideas')
        ->not->toContain('Demo recording')
        ->not->toContain('Co-op and first job')
        ->not->toContain('Space Invaders spec (1/6)')
        ->not->toContain('## Slide 45');

    $this->get(route('slides.show', 37))
        ->assertOk()
        ->assertSee('Open prompts/SPEC.md', false)
        ->assertSee('Paste it into Grok Build', false);

    $this->get(route('slides.show', 45))->assertNotFound();
});

it('shows Eric Zakariasson SDLC prompt in full after the SDLC slide', function () {
    $this->get(route('slides.show', 26))
        ->assertOk()
        ->assertSee('Try this prompt (1/6)', false)
        ->assertSee('Eric Zakariasson · 14 Dec 2026', false)
        ->assertSee('without requiring a human to babysit every attempt.', false)
        ->assertSee('(`AGENTS.md`, `.cursor/rules`, `CLAUDE.md`, etc.)', false);

    $this->get(route('slides.presenter', 26))
        ->assertOk()
        ->assertSee('https://x.com/ericzakariasson/status/2132605256504955043', false)
        ->assertSee('https://x.com/build/status/2132587857533690062', false);

    $this->get(route('slides.show', 31))
        ->assertOk()
        ->assertSee('Try this prompt (6/6)', false)
        ->assertSee('Present a concise, file-referenced report covering sections 1 to 5, ending with a prioritized shortlist of the top 3 to 5 concrete tasks to execute first (ordered by leverage vs. effort), and ask which slice to start on unless my mode above says to proceed.', false);

    $this->get(route('slides.show', 30))
        ->assertOk()
        ->assertSee('  - A triage-to-evidence loop that ingests bug or feedback reports, has an agent reproduce them via the verification harness, proposes a fix with reviewable evidence, and checks post-release signals.', false);
});

it('drops the three-minute walk cue from the AI history notes', function () {
    $this->get(route('slides.presenter', 9))
        ->assertOk()
        ->assertSee('0:13-0:16 | A brief history of AI', false)
        ->assertSee('1956: the Dartmouth workshop', false)
        ->assertSee('1966: ELIZA', false)
        ->assertSee('2022: ChatGPT', false)
        ->assertSee('2025: agentic engineering', false)
        ->assertSee('Key line: from rules, to learning from data, to language models that act.', false)
        ->assertDontSee('Walk left to right, one sentence each. Keep it to three minutes.', false);
});

it('frames the cheap-generation slide with a Why now lead-in', function () {
    $html = $this->get(route('slides.show', 5))->assertOk()->getContent();

    expect($html)
        ->toContain('class="eyebrow"')
        ->toContain('>Why now</p>')
        ->toContain('>Generation is cheap.</span>')
        ->toContain('>Judgment is scarce.</span>')
        ->toContain('>And so is your token budget.</span>');

    expect($html)->not->toMatch('/<h1 class="display statement">\s*<span>Why now<\/span>/');
});

it('points the agenda Why now bullet at 0:09', function () {
    $this->get(route('slides.show', 3))
        ->assertOk()
        ->assertSee('>0:09</time>', false)
        ->assertSee('>Why now</span>', false)
        ->assertDontSee('>0:00</time>', false);
});

it('keeps agenda on slide 3 and the poll on slide 4', function () {
    $this->get(route('slides.presenter', 2))
        ->assertOk()
        ->assertSee('Transition: Here is the plan for today.', false);

    $this->get(route('slides.presenter', 3))
        ->assertOk()
        ->assertSee('0:04-0:06 | Agenda', false)
        ->assertSee('Transition: Now I want to know who is in the room.', false)
        ->assertDontSee('0:07-0:09 | Agenda', false);

    $this->get(route('slides.presenter', 4))
        ->assertOk()
        ->assertSee('0:06-0:09 | Quick poll: hands up', false)
        ->assertSee('Transition: Why now?', false)
        ->assertDontSee('Transition: Here is the plan for today.', false);
});
