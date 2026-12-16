<?php

use App\Slides\SlideSync;
use Illuminate\Support\Facades\Cache;

beforeEach(function () {
    Cache::flush();
});

it('starts with no shared cursor', function () {
    $this->getJson(route('slides.sync.show'))
        ->assertOk()
        ->assertExactJson(['n' => null]);
});

it('stores the current slide so another browser can follow', function () {
    $this->postJson(route('slides.sync.update'), ['n' => 26])
        ->assertOk()
        ->assertExactJson(['n' => 26]);

    $this->getJson(route('slides.sync.show'))
        ->assertOk()
        ->assertExactJson(['n' => 26]);
});

it('rejects a slide outside the deck', function () {
    $this->postJson(route('slides.sync.update'), ['n' => 41])
        ->assertUnprocessable();

    $this->getJson(route('slides.sync.show'))
        ->assertOk()
        ->assertExactJson(['n' => null]);
});

it('lets a later post overwrite the cursor', function () {
    $this->postJson(route('slides.sync.update'), ['n' => 1])->assertOk();
    $this->postJson(route('slides.sync.update'), ['n' => 3])->assertOk();

    $this->getJson(route('slides.sync.show'))
        ->assertOk()
        ->assertExactJson(['n' => 3]);

    expect(Cache::get(SlideSync::CACHE_KEY))->toBe(3);
});
