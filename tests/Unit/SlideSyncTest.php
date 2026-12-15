<?php

use App\Slides\SlideSync;

it('builds audience and presenter paths for the same slide number', function () {
    expect(SlideSync::audiencePath(26))->toBe('/slides/26')
        ->and(SlideSync::presenterPath(26))->toBe('/presenter/26')
        ->and(SlideSync::pathFor('audience', 1))->toBe('/slides/1')
        ->and(SlideSync::pathFor('presenter', 1))->toBe('/presenter/1');
});

it('sends a late-joining audience window to the stored slide', function () {
    expect(SlideSync::followOnLoad('audience', 1, 26))->toBe(26)
        ->and(SlideSync::followOnLoad('audience', 26, 26))->toBeNull()
        ->and(SlideSync::followOnLoad('audience', 1, null))->toBeNull();
});

it('keeps the presenter url as the control surface on load', function () {
    expect(SlideSync::followOnLoad('presenter', 1, 26))->toBeNull()
        ->and(SlideSync::followOnLoad('presenter', 26, 1))->toBeNull();
});
