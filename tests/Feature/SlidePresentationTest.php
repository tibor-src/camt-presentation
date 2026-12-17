<?php

use App\Slides\Deck;
use App\Slides\SlidePdfExporter;
use App\Slides\SlideSync;

it('redirects home to the first slide', function () {
    $this->get('/')
        ->assertRedirect(route('slides.show', 1));
});

it('redirects /slides to the first audience slide', function () {
    $this->get('/slides')
        ->assertRedirect(route('slides.show', 1));
});

it('switches dark and light on audience and presenter views', function () {
    $audience = $this->get(route('slides.show', 1))->assertOk()->getContent();
    $presenter = $this->get(route('slides.presenter', 1))->assertOk()->getContent();
    $js = file_get_contents(resource_path('js/app.js'));
    $css = file_get_contents(resource_path('css/app.css'));

    foreach ([$audience, $presenter] as $html) {
        expect($html)
            ->toContain('data-theme-toggle')
            ->toContain('class="theme-switch"')
            ->toContain('camt-presentation:theme')
            ->toContain('localStorage.getItem(key)')
            ->toContain('document.documentElement.dataset.theme = theme')
            ->toContain('<span class="when-dark">Dark</span>')
            ->toContain('<span class="when-light">Light</span>')
            ->and($html)->not->toContain('data-toggle=');
    }

    expect($js)
        ->toContain("const THEME_KEY = 'camt-presentation:theme'")
        ->toContain('localStorage.getItem(THEME_KEY)')
        ->toContain('localStorage.setItem(THEME_KEY, theme)')
        ->toContain("target?.closest('[data-theme-toggle]')")
        ->and($css)->toContain('html[data-theme="dark"]')
        ->and($css)->toContain('html[data-theme="light"]')
        ->and($css)->toContain('--color-bg: #141614')
        ->and($css)->toContain('--color-bg: #f6f4ef');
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

    expect($deck->count())->toBe(36);

    foreach ($deck->slides as $slide) {
        $this->get(route('slides.show', $slide->number))->assertOk();
        $this->get(route('slides.presenter', $slide->number))->assertOk();
    }
});

it('returns 404 outside navigation bounds', function () {
    $this->get('/slides/0')->assertNotFound();
    $this->get('/slides/42')->assertNotFound();
    $this->get('/presenter/0')->assertNotFound();
    $this->get('/presenter/42')->assertNotFound();
});

it('presents a two-hour agenda without a break', function () {
    $this->get(route('slides.show', 3))
        ->assertOk()
        ->assertSee('Today, in 2 hours', false)
        ->assertSee('Live demos throughout', false)
        ->assertSee('Q&A')
        ->assertDontSee('Study + Q&A', false)
        ->assertDontSee('FRD live, study', false)
        ->assertSee('>01</time>', false)
        ->assertSee('>Why now</span>', false)
        ->assertDontSee('break at 0:45', false)
        ->assertDontSee('>0:09</time>', false)
        ->assertDontSee('Ideas, study', false)
        ->assertDontSee('Today, in 3 hours', false)
        ->assertDontSee('breaks at 0:57 and 1:55', false);

    $this->get(route('slides.presenter', 1))
        ->assertOk()
        ->assertSee('Two hours.', false)
        ->assertSee('Things may break. That is part of the lesson.', false)
        ->assertDontSee('We build Space Invaders live from a written FRD', false)
        ->assertDontSee('Two hours, one break', false)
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
        ->assertSee('and I have coded exclusively with AI for the last 3.', false)
        ->assertDontSee('and I have coded with AI for the last 3.', false)
        ->assertSee('In 2005 I taught programming in Austria. Over the last two years I have done 25 talks, presentations and Q&amp;As sessions.', false)
        ->assertDontSee('as a trainer in Austria', false)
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
    $this->get(route('slides.show', 29))
        ->assertOk()
        ->assertSee('8h of work, often 2h with agents', false)
        ->assertDontSee('Speaker notes', false);
});

it('keeps the title-slide subtitle on one line', function () {
    $source = file_get_contents(base_path('docs/source-deck.md'));
    $title = str($source)->after('## Slide 1')->before('Speaker notes:')->toString();
    $css = file_get_contents(resource_path('css/app.css'));
    $html = $this->get(route('slides.show', 1))->assertOk()->getContent();
    $export = app(SlidePdfExporter::class)->html();

    expect($title)->toContain("Specs, verification and judgment\n")
        ->and($html)
        ->toContain('class="lede">Specs, verification and judgment</p>')
        ->and($export)
        ->toContain('class="lede">Specs, verification and judgment</p>')
        ->and($css)
        ->toContain('.slide.layout-title .lede')
        ->toContain('white-space: nowrap');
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
        ->assertDontSee('0:00-0:02 | Title', false)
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
        ->and($css)->toMatch('/\.presenter-notes \{[^}]*padding-top: 0\.45rem/s')
        ->and($css)->toMatch('/\.presenter-notes \.notes-body \{[^}]*font-size: 1\.3rem/s')
        ->and($css)->toMatch('/\.presenter-notes \.notes-body \{[^}]*line-height: 1\.35/s')
        ->and($css)->not->toMatch('/\.presenter-notes \{[^}]*padding-top: 0\.85rem/s')
        ->and($css)->not->toMatch('/\.presenter-notes \.notes-body \{[^}]*font-size: 1\.1rem/s')
        ->and($css)->not->toMatch('/\.presenter-notes \.notes-body \{[^}]*font-size: 0\.88rem/s')
        ->and($css)->not->toMatch('/\.presenter-notes \.notes-body \{[^}]*font-size: 1\.02rem/s')
        ->and($css)->not->toMatch('/\.presenter-notes \.notes-body \{[^}]*line-height: 1\.55/s')
        ->and($css)->not->toContain('max-width: 58rem')
        ->and($css)->not->toContain('column-fill: auto');
});

it('splits presenter view 60 percent preview and 40 percent notes', function () {
    $css = file_get_contents(resource_path('css/app.css'));
    $start = strpos($css, "    .presenter {\n");
    $end = strpos($css, '    .overview {');
    $presenter = substr($css, $start, $end - $start);

    expect($presenter)
        ->toMatch('/\.presenter \{[^}]*grid-template-rows: 60% 40%/s')
        ->toMatch('/\.presenter-notes \{[^}]*padding-top: 0\.45rem/s')
        ->toMatch('/\.presenter-notes \.notes-body \{[^}]*font-size: 1\.3rem/s')
        ->toMatch('/\.presenter-notes \.notes-body \{[^}]*line-height: 1\.35/s')
        ->toMatch('/\.presenter \.slide \{[^}]*aspect-ratio: 16 \/ 9/s')
        ->toMatch('/\.presenter \.slide \{[^}]*max-height: 100%/s')
        ->not->toContain('grid-template-rows: minmax(0, 1fr) auto')
        ->not->toContain('grid-template-rows: 50% 50%')
        ->not->toContain('grid-template-rows: 40% 60%')
        ->not->toMatch('/\.presenter-notes \{[^}]*max-height: 28vh/s');
});

it('exposes first and last slide urls for Home and End', function () {
    $presenter = $this->get(route('slides.presenter', 2))->assertOk()->getContent();
    $audience = $this->get(route('slides.show', 2))->assertOk()->getContent();

    expect($presenter)->toContain('data-first="'.route('slides.presenter', 1).'"')
        ->and($presenter)->toContain('data-last="'.route('slides.presenter', 36).'"')
        ->and($presenter)->toContain('href="'.route('slides.presenter', 36).'"')
        ->and($audience)->toContain('data-first="'.route('slides.show', 1).'"')
        ->and($audience)->toContain('data-last="'.route('slides.show', 36).'"')
        ->and($audience)->toContain('href="'.route('slides.show', 36).'"');

    $js = file_get_contents(resource_path('js/app.js'));

    expect($js)->toContain("event.key === 'End'")
        ->and($js)->toContain("event.code === 'End'")
        ->and($js)->toContain('event.keyCode === 35')
        ->and($js)->toContain('event.which === 35')
        ->and($js)->toContain("getAttribute('data-last')")
        ->and($js)->toContain('go(isHome ? first : last)')
        ->and($js)->toContain("|| (event.key === '1' && event.code === 'Digit1' && !event.metaKey)")
        ->and($js)->not->toContain('Numpad1')
        ->and($js)->toContain("if (link.textContent.trim() === 'End') console.log('[end-click]', new Date().toISOString(), {current: CURRENT, target: n, view: MODE});")
        ->and($js)->not->toContain("|| (event.keyCode === 91 && event.code === 'MetaLeft')")
        ->and($js)->not->toContain("console.log('[key]', e.key, e.keyCode, MODE);")
        ->and($js)->not->toContain('navigator.sendBeacon(');

    $css = file_get_contents(resource_path('css/app.css'));

    expect($css)
        ->toMatch('/\.presenter \.slide\.layout-numbered h1 \{[^}]*white-space: nowrap/s')
        ->toMatch('/\.presenter \.slide\.layout-numbered \.title-rest \{[^}]*display: inline/s')
        ->toMatch('/\.presenter \.slide\.layout-pipeline h1\.title-one-line \{[^}]*white-space: nowrap/s')
        ->toMatch('/\.slide\.layout-numbered h1 \{[^}]*white-space: nowrap/s')
        ->toMatch('/\.slide\.layout-numbered \.title-rest \{[^}]*display: inline/s')
        ->toMatch('/\.slide\.layout-pipeline h1\.title-one-line \{[^}]*white-space: nowrap/s');
});

it('does not invent a next slide after the last slide', function () {
    $this->get(route('slides.presenter', 36))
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

    $last = $this->get(route('slides.show', 36))->assertOk();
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
    $audience = $this->get(route('slides.show', 29))->assertOk();
    $presenter = $this->get(route('slides.presenter', 29))->assertOk();

    foreach ([$audience, $presenter] as $response) {
        expect($response->getContent())
            ->toContain('data-slide="29"')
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

    expect(substr_count($audience, 'data-overview-slide="'))->toBe(36);
});

it('keeps Thank You as the last slide with a repo QR', function () {
    $deck = app(Deck::class);
    $last = $deck->last();

    expect($last->title)->toBe('Thank You')
        ->and($last->layout)->toBe('close');

    $html = $this->get(route('slides.show', $last->number))->assertOk()->getContent();

    expect($html)->toContain('class="slide layout-close"')
        ->and($html)->toContain('class="close-repo"')
        ->and($html)->toContain('<figure class="close-qr">')
        ->and($html)->toMatch('/class="close-repo".*close-qr.*SCAN FOR THE REPO.*github\.com\/tibor-src\/camt-presentation/s')
        ->and($html)->toContain('id="QRcode"')
        ->and($html)->toContain('<svg')
        ->and($html)->toContain('SCAN FOR THE REPO')
        ->and($html)->not->toContain('The presentation PDF is in the repo.')
        ->and($html)->not->toContain('Other focus options')
        ->and($html)->not->toContain('Last slide.')
        ->and($html)->not->toContain('Space Invaders spec');

    expect(file_get_contents(resource_path('views/slides/partials/content.blade.php')))
        ->toContain('svg/repo-qr.svg');
    expect(is_file(resource_path('svg/repo-qr.svg')))->toBeTrue();
    expect(file_get_contents(resource_path('css/app.css')))->toContain('clamp(16rem, 32vw, 24rem)');

    $this->get(route('slides.presenter', $last->number))
        ->assertOk()
        ->assertSee('Thank you, Dr. Pree, and thank you to the department.', false)
        ->assertSee('The Space Invaders FRD is in the repo as prompts/SPEC.md.', false)
        ->assertDontSee('Say: ', false)
        ->assertDontSee('presentation PDF', false)
        ->assertDontSee('an appendix FRD you can photograph', false)
        ->assertDontSee('Thank Dr. Pree and the department.', false)
        ->assertDontSee('Last slide.', false);
});

it('applies the 15 Dec improvement list on the changed slides', function () {
    $this->get(route('slides.show', 19))
        ->assertOk()
        ->assertSee('A mistake becomes a check', false)
        ->assertSee('Lint, types, tests, CI', false)
        ->assertDontSee('An AI software factory', false);

    $this->get(route('slides.presenter', 19))
        ->assertOk()
        ->assertSee('Your agents should never make the same error twice.', false)
        ->assertSee('meaningless weasel word', false);

    $this->get(route('slides.show', 10))
        ->assertOk()
        ->assertSee('How an AI agent works', false)
        ->assertSee('class="slide layout-pipeline"', false)
        ->assertSee('>Prompt</h2>', false)
        ->assertSee('your request, in language', false)
        ->assertSee('>Server</h2>', false)
        ->assertSee('>GPU</h2>', false)
        ->assertSee('>LLM</h2>', false)
        ->assertSee('>Result</h2>', false)
        ->assertDontSee('class="slide layout-case"', false);

    $this->get(route('slides.show', 11))
        ->assertOk()
        ->assertSee('How a coding agent works', false)
        ->assertSee('class="slide layout-pipeline-coding"', false)
        ->assertSee('files, plan, AGENTS.md', false)
        ->assertSee('Agents copy whatever patterns are already in the codebase.', false)
        ->assertDontSee('class="slide layout-case"', false)
        ->assertDontSee('class="slide layout-pipeline"', false);

    $this->get(route('slides.show', 12))
        ->assertOk()
        ->assertSee('Case 1: a tour of Grok Build', false)
        ->assertSee('class="slide layout-case-tour"', false)
        ->assertSee('class="cards cards-3"', false)
        ->assertSee('>Chat</h2>', false)
        ->assertSee('the conversation with the agent', false)
        ->assertSee('>Agent sidebar</h2>', false)
        ->assertSee('the list of chats', false)
        ->assertSee('>Artifacts</h2>', false)
        ->assertSee('browser, Git, files', false)
        ->assertDontSee('The case', false)
        ->assertDontSee('[SCREENSHOT', false)
        ->assertDontSee('class="slide layout-case"', false)
        ->assertDontSee('class="slide layout-numbered"', false)
        ->assertDontSee('>01</span>', false);

    $this->get(route('slides.presenter', 12))
        ->assertOk()
        ->assertSee('class="slide is-preview layout-case-tour"', false)
        ->assertSee('class="cards cards-3"', false)
        ->assertSee('>Chat</h2>', false)
        ->assertSee('>Agent sidebar</h2>', false)
        ->assertSee('>Artifacts</h2>', false)
        ->assertSee('Grok Build main window.', false)
        ->assertDontSee('[SCREENSHOT', false);

    expect(app(SlidePdfExporter::class)->html())
        ->toContain('class="slide layout-case-tour"')
        ->toContain('class="cards cards-3"')
        ->toContain('>Chat</h2>')
        ->toContain('>Agent sidebar</h2>')
        ->toContain('>Artifacts</h2>')
        ->not->toContain('[SCREENSHOT');

    $css = file_get_contents(resource_path('css/app.css'));
    expect($css)
        ->toContain('.slide.layout-case-tour .card')
        ->toMatch('/\.slide\.layout-case-tour \.card \{[^}]*border-radius: 0\.9rem/s')
        ->not->toContain('border-radius: 1.7rem 0.45rem 1.25rem 0.7rem')
        ->not->toContain('border-radius: 0.55rem 1.65rem 0.5rem 1.4rem')
        ->not->toContain('border-radius: 1.35rem 0.6rem 1.7rem 0.4rem')
        ->toContain('border-radius: 80% 20% 80% 20% / 60% 40% 60% 40%')
        ->toMatch('/\.slide\.layout-case-tour \.card h2 \{[^}]*font-size: clamp\(1\.35rem, 2\.5vw, 1\.9rem\)/s')
        ->toMatch('/\.slide\.layout-case-tour \.card::before \{[^}]*background: var\(--color-accent\)/s');

    $this->get(route('slides.show', 13))
        ->assertOk()
        ->assertSee('Your prompt is natural language programming', false)
        ->assertDontSee('>Your prompt is natural language</h1>', false);

    expect($css)
        ->toMatch('/\.pipeline > li:not\(\.pipeline-arrow\) \{[^}]*border-radius: 0\.9rem/s')
        ->toMatch('/\.slide\.layout-pipeline-coding \.pipeline > li:not\(\.pipeline-arrow\) \{[^}]*border-radius: 0\.9rem/s')
        ->not->toMatch('/\.pipeline > li:not\(\.pipeline-arrow\) \{[^}]*border-radius: 0\.35rem/s')
        ->not->toMatch('/\.slide\.layout-pipeline-coding \.pipeline > li:not\(\.pipeline-arrow\) \{[^}]*border-radius: 0\.35rem/s');

    $this->get(route('slides.show', 15))
        ->assertOk()
        ->assertSee('Spec → plan → agents → review → ship', false)
        ->assertSee('Plan Mode: questions, then an editable plan', false);

    $this->get(route('slides.show', 16))
        ->assertOk()
        ->assertSee('a check the agent can run and score', false)
        ->assertSee('tests cover 0, 1, 3 and 4 lives', false)
        ->assertSee('a QA screenshot shows the HUD matching remaining lives', false);

    $this->get(route('slides.show', 18))
        ->assertOk()
        ->assertSee('Case 2: spec to code and tests', false)
        ->assertSee('class="slide layout-case-tour"', false)
        ->assertSee('class="cards cards-3"', false)
        ->assertSee('>Plan Mode</h2>', false)
        ->assertSee("the agent's questioning phase before any code")
        ->assertSee('>Questions</h2>', false)
        ->assertSee('what the agent asks before building', false)
        ->assertSee('>Build</h2>', false)
        ->assertSee('the code and tests produced from the approved plan, with evidence per acceptance criterion', false)
        ->assertDontSee('>Paste the spec</h2>', false)
        ->assertDontSee('>The drafted plan</h2>', false)
        ->assertDontSee('>Evidence</h2>', false)
        ->assertDontSee('The case', false)
        ->assertDontSee('[SCREENSHOT', false)
        ->assertDontSee('class="slide layout-case"', false);

    $this->get(route('slides.presenter', 18))
        ->assertOk()
        ->assertSee('class="slide is-preview layout-case-tour"', false)
        ->assertSee('class="cards cards-3"', false)
        ->assertSee('>Plan Mode</h2>', false)
        ->assertSee('>Questions</h2>', false)
        ->assertSee('>Build</h2>', false)
        ->assertSee('four-lives spec as backup', false)
        ->assertSee('We restart with verification.', false)
        ->assertDontSee('[SCREENSHOT', false)
        ->assertDontSee('three-lives', false);

    expect(app(SlidePdfExporter::class)->html())
        ->toContain('>Plan Mode</h2>')
        ->toContain('the agent&#039;s questioning phase before any code')
        ->toContain('>Questions</h2>')
        ->toContain('what the agent asks before building')
        ->toContain('>Build</h2>')
        ->toContain('the code and tests produced from the approved plan, with evidence per acceptance criterion');

    $this->get(route('slides.show', 20))
        ->assertOk()
        ->assertSee('Limits of AI', false)
        ->assertSee('Models invent, omit, and overstate.', false)
        ->assertSee('>Invent</h2>', false)
        ->assertSee('a four-lives HUD while the ship still has three', false)
        ->assertSee('>Omit</h2>', false)
        ->assertSee('the test that remaining lives must be four', false)
        ->assertSee('>Overstate</h2>', false)
        ->assertSee('fluent language that sounds like evidence', false);

    $this->get(route('slides.presenter', 20))
        ->assertOk()
        ->assertSee("That is why verification is the engineer's job, not the model's.")
        ->assertSee('Foundations still apply: four years of SE, at a new speed.', false)
        ->assertDontSee('Say: ', false);

    $this->get(route('slides.show', 21))
        ->assertOk()
        ->assertSee('Foundations still apply', false)
        ->assertSee('>Practices</h2>', false)
        ->assertSee('specs, tests, code review, traceability, process', false)
        ->assertSee('>Judgment</h2>', false)
        ->assertSee('what done means, whether to merge, when the agent is wrong', false)
        ->assertSee('Agents change the speed, not the discipline.', false)
        ->assertDontSee('>Requirements</h2>', false)
        ->assertDontSee('>Code review and traceability</h2>', false)
        ->assertDontSee('>Process</h2>', false)
        ->assertDontSee('>V&amp;V and testing</h2>', false)
        ->assertDontSee('did we build it right, and the right thing', false)
        ->assertDontSee('>Speed</h2>', false);

    $this->get(route('slides.presenter', 21))
        ->assertOk()
        ->assertSee('Agents change the speed, not the discipline.', false)
        ->assertSee('Next, verification and validation.', false)
        ->assertDontSee('did we build it right, and did we build the right thing?', false)
        ->assertDontSee('Say: ', false);

    $this->get(route('slides.show', 22))
        ->assertOk()
        ->assertSee('Review evidence, not every diff line: videos, screenshots, test output.', false);

    $this->get(route('slides.presenter', 22))
        ->assertOk()
        ->assertSee('our code review process has now really shrunk into looking at verification artifacts instead.', false);

    $this->get(route('slides.show', 23))
        ->assertOk()
        ->assertSee('Guessing a fix', false)
        ->assertSee('A band-aid copied later', false);

    $this->get(route('slides.presenter', 23))
        ->assertOk()
        ->assertSee('what seems like a harmless bandaid may lead to that pattern being copied by the next agent.', false);

    $this->get(route('slides.show', 24))
        ->assertOk()
        ->assertSee('Case 3: failure and recovery', false)
        ->assertSee('class="slide layout-case-tour"', false)
        ->assertSee('class="cards cards-3"', false)
        ->assertSee('>The failing run</h2>', false)
        ->assertSee('the red test or wrong HUD in Grok Build', false)
        ->assertSee('>The logs</h2>', false)
        ->assertSee('runtime evidence before any fix', false)
        ->assertSee('>The check</h2>', false)
        ->assertSee('a new test that blocks the mistake, re-running only the failing part', false)
        ->assertDontSee('The case', false)
        ->assertDontSee('SDLC stage', false)
        ->assertDontSee('Point out in the UI', false)
        ->assertDontSee('reproduce, logs, then a check', false)
        ->assertDontSee('[SCREENSHOT', false)
        ->assertDontSee('class="slide layout-case"', false);

    $this->get(route('slides.presenter', 24))
        ->assertOk()
        ->assertSee('class="slide is-preview layout-case-tour"', false)
        ->assertSee('>The failing run</h2>', false)
        ->assertSee('>The logs</h2>', false)
        ->assertSee('>The check</h2>', false)
        ->assertSee('four-lives spec is the backup failure scenario', false)
        ->assertDontSee('[SCREENSHOT', false)
        ->assertDontSee('three-lives', false)
        ->assertDontSee('Tibor adds', false);

    expect(app(SlidePdfExporter::class)->html())
        ->toContain('>The failing run</h2>')
        ->toContain('the red test or wrong HUD in Grok Build')
        ->toContain('>The logs</h2>')
        ->toContain('>The check</h2>')
        ->toContain('a new test that blocks the mistake, re-running only the failing part');

    $this->get(route('slides.show', 25))
        ->assertOk()
        ->assertSee('Mechanical gates: hooks, permissions, CI', false)
        ->assertSee('First-pass: Agent Review or Bugbot', false);

    $this->get(route('slides.show', 26))
        ->assertOk()
        ->assertSee('Case 4: several agents, one task', false)
        ->assertSee('class="slide layout-case-tour"', false)
        ->assertSee('class="cards cards-3"', false)
        ->assertSee('>The spec file</h2>', false)
        ->assertSee('SPEC.md in the prompts folder, a Space Invaders requirements doc the agent implements straight from, no clarifying questions, no Plan Mode', false)
        ->assertSee('>Parallel agents</h2>', false)
        ->assertSee('each running in its own worktree or cloud VM on scoped subtasks', false)
        ->assertSee('>The merged result</h2>', false)
        ->assertSee("each agent's output reviewed on its own before a human merges, with the human merge as the ship gate")
        ->assertDontSee('The case', false)
        ->assertDontSee('SDLC stage', false)
        ->assertDontSee('Point out in the UI', false)
        ->assertDontSee('Separate worktrees (or cloud VMs)', false)
        ->assertDontSee('A strong model on the plan, cheaper models on subtasks', false)
        ->assertDontSee('[SCREENSHOT', false)
        ->assertDontSee('class="slide layout-case"', false);

    $this->get(route('slides.presenter', 26))
        ->assertOk()
        ->assertSee('class="slide is-preview layout-case-tour"', false)
        ->assertSee('>The spec file</h2>', false)
        ->assertSee('>Parallel agents</h2>', false)
        ->assertSee('>The merged result</h2>', false)
        ->assertSee('This is a Grok Build project.', false)
        ->assertDontSee('[SCREENSHOT', false)
        ->assertDontSee('Tibor adds', false)
        ->assertDontSee('Say: ', false);

    expect(app(SlidePdfExporter::class)->html())
        ->toContain('>The spec file</h2>')
        ->toContain('>Parallel agents</h2>')
        ->toContain('>The merged result</h2>')
        ->toContain('each running in its own worktree or cloud VM on scoped subtasks');

    $this->get(route('slides.show', 27))
        ->assertOk()
        ->assertSee('Lauren Tan: agents made these old SE ideas cheap again.', false);

    $this->get(route('slides.show', 28))
        ->assertOk()
        ->assertSee('Agent Review, Bugbot, then a human decides', false)
        ->assertSee('automations and Grok Bot as the outer loop', false);

    $this->get(route('slides.show', 29))
        ->assertOk()
        ->assertSee('8h of work, often 2h with agents', false)
        ->assertDontSee('the time you gain depends on how much verification you still do', false);

    $this->get(route('slides.presenter', 29))
        ->assertOk()
        ->assertSee('the time you gain depends on how much verification you still do', false);

    $this->get(route('slides.show', 30))
        ->assertOk()
        ->assertSee('cost tokens on every run; lint and types are cheaper', false)
        ->assertSee('$260 in tokens', false);

    $this->get(route('slides.presenter', 30))
        ->assertOk()
        ->assertSee('I had estimated it would take 1-2 weeks, but was able to finish the migration in three days with $260 in tokens and hundreds of agents.', false);

    $this->get(route('slides.show', 32))
        ->assertOk()
        ->assertSee('Studying in the AI age', false)
        ->assertDontSee('Space Invaders, live', false)
        ->assertDontSee('The FRD, built live', false)
        ->assertDontSee('Bring one idea', false)
        ->assertDontSee('After today', false)
        ->assertDontSee('What you leave with', false);

    $this->get(route('slides.show', 33))
        ->assertOk()
        ->assertSee('The agent asks clarifying questions. You still have to know enough.', false)
        ->assertSee('Generation is cheap. Judgment takes study.', false)
        ->assertDontSee('Open prompts/SPEC.md', false)
        ->assertDontSee('The agent asks clarifying questions; we shape the spec', false)
        ->assertDontSee('The room picks one or two', false);

    $this->get(route('slides.show', 34))
        ->assertOk()
        ->assertSee('How to study now', false)
        ->assertSee('Build something you are excited about; learn the fundamental when you hit a roadblock', false);

    $this->get(route('slides.presenter', 34))
        ->assertOk()
        ->assertSee('first help them build something they are excited about', false);
});

it('uses Space Invaders examples instead of a CSV export or student search', function () {
    $source = file_get_contents(base_path('docs/source-deck.md'));

    expect($source)
        ->not->toContain('CSV')
        ->not->toContain('grades report')
        ->not->toContain('student app')
        ->not->toContain('Add a search feature')
        ->not->toContain('Sort the students');

    $this->get(route('slides.show', 13))
        ->assertOk()
        ->assertSee('Make the aliens faster.', false)
        ->assertDontSee('Sort the students.', false);

    $this->get(route('slides.presenter', 13))
        ->assertOk()
        ->assertSee('Make the aliens faster.', false);

    $this->get(route('slides.show', 16))
        ->assertOk()
        ->assertSee('Space Invaders should have a total of four lives', false)
        ->assertSee('tests cover 0, 1, 3 and 4 lives', false)
        ->assertDontSee('CSV export', false);

    $this->get(route('slides.show', 17))
        ->assertOk()
        ->assertSee('Add a score to Space Invaders.', false)
        ->assertSee('Whole room', false)
        ->assertDontSee('10 minutes', false)
        ->assertDontSee('no AI tools needed on your side', false)
        ->assertDontSee('student app', false);

    $this->get(route('slides.presenter', 17))
        ->assertOk()
        ->assertSee('score for what? per alien type?', false);

    $this->get(route('slides.presenter', 18))
        ->assertOk()
        ->assertSee('four-lives spec as backup', false)
        ->assertDontSee('three-lives spec as backup', false)
        ->assertDontSee('CSV export spec', false);

    $this->get(route('slides.presenter', 22))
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
        ->not->toContain('## Slide 46')
        ->not->toContain('The FRD, built live')
        ->not->toContain("\nSpace Invaders, live\n")
        ->not->toContain("\nAfter today\n")
        ->not->toContain("\nWhat you leave with\n");

    $this->get(route('slides.show', 37))->assertNotFound();
});

it('does not keep the Eric Zakariasson SDLC prompt on the deck', function () {
    $this->get(route('slides.show', 28))
        ->assertOk()
        ->assertSee('What agents can do across the SDLC', false)
        ->assertDontSee('Try this prompt', false);

    $this->get(route('slides.show', 30))
        ->assertOk()
        ->assertSee('Tokens are a project cost', false)
        ->assertDontSee('Case 5: coding from Grok Bot', false)
        ->assertDontSee('Try this prompt (1/6)', false)
        ->assertDontSee('Eric Zakariasson · 14 Dec 2026', false);
});

it('drops the three-minute walk cue from the AI history notes', function () {
    $this->get(route('slides.presenter', 9))
        ->assertOk()
        ->assertDontSee('0:13-0:16 | A brief history of AI', false)
        ->assertSee('1956: the Dartmouth workshop', false)
        ->assertSee('1966: ELIZA', false)
        ->assertSee('2022: ChatGPT', false)
        ->assertSee('2025: agentic engineering', false)
        ->assertSee('Key line: from rules, to learning from data, to language models that act.', false)
        ->assertDontSee('Walk left to right, one sentence each. Keep it to three minutes.', false);
});

it('keeps the Why now subheading on one line', function () {
    $source = file_get_contents(base_path('docs/source-deck.md'));
    $slide = str($source)->after('## Slide 5')->before('Speaker notes:')->toString();
    $css = file_get_contents(resource_path('css/app.css'));
    $html = $this->get(route('slides.show', 5))->assertOk()->getContent();
    $export = app(SlidePdfExporter::class)->html();

    expect($slide)->toContain("Generation is cheap. Judgment is scarce.\n")
        ->and($html)
        ->toContain('class="why-now-sub">Generation is cheap. Judgment is scarce.</h2>')
        ->and($export)
        ->toContain('class="why-now-sub">Generation is cheap. Judgment is scarce.</h2>')
        ->and($css)
        ->toContain('.slide.layout-why-now h2.why-now-sub')
        ->toMatch('/\.slide\.layout-why-now h2\.why-now-sub \{[^}]*white-space: nowrap/s')
        ->toMatch('/\.slide\.layout-why-now h2\.why-now-sub \{[^}]*max-width: none/s');
});

it('renders Why now as a three-level heading on slide 5', function () {
    $html = $this->get(route('slides.show', 5))->assertOk()->getContent();

    expect($html)
        ->toContain('>Why now</h1>')
        ->toContain('class="why-now-sub"')
        ->toContain('>Generation is cheap. Judgment is scarce.</h2>')
        ->toContain('>And so is your token budget.</p>')
        ->not->toContain('class="eyebrow">Why now')
        ->not->toContain('class="display statement"');
});

it('numbers agenda items without clock times', function () {
    $this->get(route('slides.show', 3))
        ->assertOk()
        ->assertSee('>01</time>', false)
        ->assertSee('>Why now</span>', false)
        ->assertSee('>02</time>', false)
        ->assertSee('>Language in, code out</span>', false)
        ->assertSee('>03</time>', false)
        ->assertSee('>The loop + your input</span>', false)
        ->assertSee('>04</time>', false)
        ->assertSee('>Verify + supervise</span>', false)
        ->assertSee('>05</time>', false)
        ->assertSee('>SDLC + cost</span>', false)
        ->assertSee('>06</time>', false)
        ->assertSee('>Q&amp;A</span>', false)
        ->assertDontSee('>Study + Q&amp;A</span>', false)
        ->assertDontSee('>FRD live, study + Q&amp;A</span>', false)
        ->assertDontSee('<span>Cost of AI agents</span>', false)
        ->assertDontSee('>07</time>', false)
        ->assertDontSee('>0:09</time>', false)
        ->assertDontSee('>0:00</time>', false);
});

it('keeps agenda, goals, Why now, cost, and the poll in opening order', function () {
    $this->get(route('slides.presenter', 2))
        ->assertOk()
        ->assertSee('Transition: Here is the plan for today.', false);

    $this->get(route('slides.presenter', 3))
        ->assertOk()
        ->assertDontSee('0:04-0:06 | Agenda', false)
        ->assertSee('Six blocks.', false)
        ->assertSee('Then Q&A.')
        ->assertDontSee('Then how to study in the AI age, and Q&A.', false)
        ->assertDontSee('we implement Space Invaders live from the FRD', false)
        ->assertDontSee('Seven blocks.', false)
        ->assertDontSee('Cost of AI agents.', false)
        ->assertSee('Transition: By the end of today, you should be able to do six things.', false)
        ->assertDontSee('0:07-0:09 | Agenda', false);

    $this->get(route('slides.presenter', 4))
        ->assertOk()
        ->assertSee('By the end, you can', false)
        ->assertSee('Transition: Why now?', false)
        ->assertDontSee('Transition: Here is the plan for today.', false);

    $this->get(route('slides.presenter', 5))
        ->assertOk()
        ->assertSee('Transition: Here is what that cheap generation costs.', false);

    $this->get(route('slides.presenter', 6))
        ->assertOk()
        ->assertSee('Transition: Now I want to know who is in the room.', false);

    $this->get(route('slides.presenter', 7))
        ->assertOk()
        ->assertDontSee('0:06-0:09 | Quick poll: hands up', false)
        ->assertSee('Transition: Let us start with the part that connects to this course: language.', false);
});

it('renders cost of AI agents as three card tables', function () {
    $html = $this->get(route('slides.show', 6))->assertOk()->getContent();
    $presenter = $this->get(route('slides.presenter', 6))->assertOk()->getContent();
    $export = app(SlidePdfExporter::class)->html();

    $css = file_get_contents(resource_path('css/app.css'));

    expect($html)->toContain('class="slide layout-cost"')
        ->and($presenter)->toContain('class="slide is-preview layout-cost"')
        ->and($export)->toContain('class="slide layout-cost"')
        ->and($css)->toContain('.slide.layout-cost .cost-grid')
        ->and($css)->toContain('grid-template-columns: minmax(0, 1fr) minmax(0, 1fr)')
        ->and($css)->toContain('.slide.layout-cost .cost-grid .card:last-child')
        ->and($css)->toContain('font-size: clamp(0.9rem, 1.45vw, 1.2rem)')
        ->and($css)->toContain('.presenter .slide.layout-cost .cost-table')
        ->and($css)->toMatch('/\.presenter \.slide\.layout-cost \.cost-table \{[^}]*font-size: 0\.8rem/s')
        ->and($css)->toMatch('/body\.deck\.is-export \.slide\.layout-cost \.cost-table \{\s*font-size: 1rem/s')
        ->and($css)->toContain('font-size: clamp(1.31rem, 2.25vw, 1.75rem)')
        ->and($css)->toMatch('/\.presenter \.slide\.layout-cost \.cost-highlight td \{[^}]*font-size: 1\.19rem/s')
        ->and($css)->not->toContain('font-size: clamp(0.7rem, 1.12vw, 0.92rem)')
        ->and($css)->not->toMatch('/\.presenter \.slide\.layout-cost \.cost-table \{[^}]*font-size: 0\.62rem/s')
        ->and($css)->not->toMatch('/body\.deck\.is-export \.slide\.layout-cost \.cost-table \{\s*font-size: 0\.78rem/s');

    foreach ([$html, $presenter, $export] as $page) {
        expect($page)
            ->toContain('>Cost of AI agents</h1>')
            ->toContain('class="cards cost-grid"')
            ->toContain('>Model cost</h2>')
            ->toContain('>Price per million tokens</th>')
            ->toContain('>Grok 4.7</td>')
            ->toContain('$2 (≈68 THB) in / $6 (≈204 THB) out')
            ->toContain('>Claude Sonnet 5.5</td>')
            ->toContain('>GPT-6.2 Sol</td>')
            ->toContain('$2 (≈68 THB) in / $10 (≈340 THB) out')
            ->toContain('>Plan cost</h2>')
            ->toContain('>Monthly price</th>')
            ->toContain('>Grok Premium</td>')
            ->toContain('>$30 (≈1,019 THB)</td>')
            ->toContain('>Grok Super</td>')
            ->toContain('>$100 (≈3,396 THB)</td>')
            ->toContain('>Grok Ultra</td>')
            ->toContain('>$200 (≈6,793 THB)</td>')
            ->toContain('>Grok Plus</td>')
            ->toContain('>$8 (≈272 THB)</td>')
            ->toContain('>ChatGPT Plus</td>')
            ->toContain('>$20 (≈679 THB)</td>')
            ->toContain('>Claude Pro</td>')
            ->toContain('>Copilot Pro</td>')
            ->toContain('>$10 (≈340 THB)</td>')
            ->toContain('>Engineer cost</h2>')
            ->toContain('>25,000 to 100,000+ baht per month</td>')
            ->toContain('class="cost-table cost-highlight"')
            ->not->toContain('Grok Build is included')
            ->not->toContain('Grok Build included')
            ->not->toContain('TBD (Tibor)');
    }

    expect(substr_count($html, '<table class="cost-table'))->toBe(3)
        ->and(substr_count($html, 'class="card"'))->toBe(3)
        ->and($presenter)
        ->toContain('docs.grok.com/docs/pricing')
        ->toContain('claude.com/pricing')
        ->toContain('developers.openai.com/api/docs/pricing')
        ->toContain('grok.com/pricing')
        ->toContain('chatgpt.com/pricing')
        ->toContain('github.com/features/copilot/plans')
        ->toContain('open.er-api.com')
        ->toContain('USD/THB 33.96')
        ->toContain('my own estimate, not a web source')
        ->not->toContain('Grok Build is included')
        ->not->toContain('Say: ');
});

it('rounds every box and card to 0.9rem and leaves pills as 999px', function () {
    $css = file_get_contents(resource_path('css/app.css'));

    expect($css)
        ->toMatch('/\.close-qr svg \{[^}]*border-radius: 0\.9rem/s')
        ->toMatch('/\.slide\.layout-case-tour \.card \{[^}]*border-radius: 0\.9rem/s')
        ->toMatch('/\.pipeline > li:not\(\.pipeline-arrow\) \{[^}]*border-radius: 0\.9rem/s')
        ->toMatch('/\.slide\.layout-pipeline-coding \.pipeline > li:not\(\.pipeline-arrow\) \{[^}]*border-radius: 0\.9rem/s')
        ->toMatch('/\.presenter-current,\s*\n\s*\.presenter-upcoming \{[^}]*border-radius: 0\.9rem/s')
        ->toMatch('/\.overview-tile \{[^}]*border-radius: 0\.9rem/s')
        ->toMatch('/\.badge \{[^}]*border-radius: 999px/s')
        ->toMatch('/\.plain-list li::before \{[^}]*border-radius: 999px/s')
        ->toMatch('/\.slide\.layout-case-tour \.card::after \{[^}]*border-radius: 999px/s')
        ->not->toContain('border-radius: 0.3rem')
        ->not->toContain('border-radius: 0.35rem')
        ->not->toContain('border-radius: 0.4rem')
        ->not->toContain('border-radius: 1.7rem 0.45rem 1.25rem 0.7rem');

    $this->get(route('slides.show', 10))
        ->assertOk()
        ->assertSee('class="slide layout-pipeline"', false);
    $this->get(route('slides.presenter', 10))
        ->assertOk()
        ->assertSee('class="presenter-current"', false)
        ->assertSee('class="slide is-preview layout-pipeline"', false);
    $this->get(route('slides.show', 11))
        ->assertOk()
        ->assertSee('class="slide layout-pipeline-coding"', false);
    $this->get(route('slides.show', 12))
        ->assertOk()
        ->assertSee('class="slide layout-case-tour"', false);
    $this->get(route('slides.show', 15))
        ->assertOk()
        ->assertSee('class="slide layout-pipeline"', false)
        ->assertSee('class="title-one-line"', false);
    $this->get(route('slides.presenter', 10))
        ->assertOk()
        ->assertDontSee('title-one-line', false);
    $this->get(route('slides.show', 36))
        ->assertOk()
        ->assertSee('class="slide layout-close"', false)
        ->assertSee('class="close-qr"', false);

    expect(app(SlidePdfExporter::class)->html())
        ->toContain('class="slide layout-pipeline"')
        ->toContain('class="slide layout-pipeline-coding"')
        ->toContain('class="slide layout-case-tour"')
        ->toContain('class="slide layout-close"');
});
