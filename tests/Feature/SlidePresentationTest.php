<?php

use App\Slides\Deck;
use App\Slides\SlideSync;

it('redirects home to the first slide', function () {
    $this->get('/')
        ->assertRedirect(route('slides.show', 1));
});

it('returns 200 for every slide and presenter route', function () {
    $deck = app(Deck::class);

    expect($deck->count())->toBe(39);

    foreach ($deck->slides as $slide) {
        $this->get(route('slides.show', $slide->number))->assertOk();
        $this->get(route('slides.presenter', $slide->number))->assertOk();
    }
});

it('returns 404 outside navigation bounds', function () {
    $this->get('/slides/0')->assertNotFound();
    $this->get('/slides/40')->assertNotFound();
    $this->get('/presenter/0')->assertNotFound();
    $this->get('/presenter/40')->assertNotFound();
});

it('presents a two-hour agenda with one break', function () {
    $this->get(route('slides.show', 3))
        ->assertOk()
        ->assertSee('Today, in 2 hours', false)
        ->assertSee('break at 0:45', false)
        ->assertDontSee('Today, in 3 hours', false)
        ->assertDontSee('breaks at 0:57 and 1:55', false);

    $this->get(route('slides.presenter', 1))
        ->assertOk()
        ->assertSee('Two hours, one break', false)
        ->assertDontSee('Three hours, two breaks', false)
        ->assertDontSee('credits', false);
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

it('shows slide 26 with the hours line in the audience view', function () {
    $this->get(route('slides.show', 26))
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
        ->assertSee("Hi, I'm Tibor");
});

it('does not invent a next slide after the last slide', function () {
    $this->get(route('slides.presenter', 39))
        ->assertOk()
        ->assertSee('Last slide.', false)
        ->assertDontSee('data-next="http', false);
});

it('exposes empty prev/next urls at navigation bounds', function () {
    $first = $this->get(route('slides.show', 1))->assertOk();
    expect($first->getContent())->toContain('data-prev=""')
        ->and($first->getContent())->toContain('data-next="');

    $last = $this->get(route('slides.show', 39))->assertOk();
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
    $audience = $this->get(route('slides.show', 26))->assertOk();
    $presenter = $this->get(route('slides.presenter', 26))->assertOk();

    foreach ([$audience, $presenter] as $response) {
        expect($response->getContent())
            ->toContain('data-slide="26"')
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

    expect(substr_count($audience, 'data-overview-slide="'))->toBe(39);
});

it('marks the appendix slide as appendix', function () {
    $this->get(route('slides.show', 39))
        ->assertOk()
        ->assertSee('Appendix', false)
        ->assertSee('Other focus options', false);
});
