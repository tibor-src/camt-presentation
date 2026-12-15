<?php

it('requires php 8.5 in composer and the platform pin', function () {
    $composer = json_decode((string) file_get_contents(base_path('composer.json')), true, 512, JSON_THROW_ON_ERROR);

    expect($composer['require']['php'])->toBe('^8.5')
        ->and($composer['config']['platform']['php'])->toBe('8.5.0');
});

it('runs CI on php 8.5', function () {
    $ci = file_get_contents(base_path('.github/workflows/ci.yml'));

    expect($ci)->toContain("php-version: '8.5'")
        ->and($ci)->not->toContain("php-version: '8.4'")
        ->and($ci)->not->toContain("php-version: '8.3'");
});

it('executes the suite on php 8.5 or newer', function () {
    expect(PHP_VERSION_ID)->toBeGreaterThanOrEqual(80500);
});
