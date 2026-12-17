<?php

use App\Slides\Deck;
use App\Slides\PdfPrinter;
use App\Slides\SlidePdfExporter;

it('renders audience export html for every slide without notes or an end card', function () {
    $html = app(SlidePdfExporter::class)->html();

    expect($html)->toContain('class="deck is-export"')
        ->and($html)->toContain('size: 13.333in 7.5in')
        ->and($html)->toContain('slide.scrollHeight')
        ->and($html)->toContain("transformOrigin = 'top center'")
        ->and($html)->toContain("transform = 'scale('")
        ->and(substr_count($html, 'class="export-page"'))->toBe(34)
        ->and($html)->toContain('Thank You')
        ->and($html)->not->toContain('Space Invaders spec (1/6)')
        ->and($html)->not->toContain('The FRD, built live')
        ->and($html)->not->toContain('After today')
        ->and($html)->not->toContain('What you leave with')
        ->and($html)->toContain(Deck::REPO_URL)
        ->and($html)->not->toContain('The presentation PDF is in the repo.')
        ->and($html)->toContain('id="QRcode"')
        ->and($html)->not->toContain('0:00-0:02 | Title')
        ->and($html)->not->toContain('Dr. Pree and Dr. Chartchai')
        ->and($html)->not->toContain('Last slide.')
        ->and($html)->not->toContain('Speaker notes')
        ->and($html)->not->toContain('alternative focus topics')
        ->and($html)->not->toContain('class="presenter-notes"')
        ->and($html)->not->toContain('class="notes-body"');
});

it('exports a pdf through the artisan command', function () {
    $path = storage_path('app/testing-camt-presentation.pdf');

    $this->app->instance(PdfPrinter::class, new class implements PdfPrinter
    {
        public function print(string $htmlPath, string $pdfPath): void
        {
            expect(is_file($htmlPath))->toBeTrue()
                ->and(file_get_contents($htmlPath))->toContain('class="deck is-export"');

            file_put_contents($pdfPath, "%PDF-1.4\n% test\n");
        }
    });

    $this->artisan('slides:pdf', ['path' => $path])
        ->assertSuccessful()
        ->expectsOutputToContain($path);

    expect(is_file($path))->toBeTrue()
        ->and(file_get_contents($path))->toStartWith('%PDF-');

    unlink($path);
});

it('sizes export pages to 16:9 and scales slides to fit instead of cropping', function () {
    $css = file_get_contents(resource_path('css/app.css'));
    $js = file_get_contents(app_path('Slides/ChromePdfPrinter.php'));

    expect($css)->toContain('body.deck.is-export .export-page')
        ->and($css)->toContain('max-height: 7.5in')
        ->and($css)->toContain('body.deck.is-export .slide')
        ->and($css)->toContain('body.deck.is-export .prompt-body')
        ->and($js)->toContain('--window-size=1280,720')
        ->and($js)->toContain('--no-pdf-header-footer');

    $export = substr($css, (int) strpos($css, 'body.deck.is-export {'));
    $export = substr($export, 0, (int) strpos($export, '@media print'));

    expect($export)->toContain('align-items: flex-start')
        ->and($export)->not->toContain('place-items: center')
        ->and($export)->toContain('body.deck.is-export .slide')
        ->and($export)->toMatch('/body\.deck\.is-export \.slide \{[^}]*overflow: visible/s')
        ->and($export)->toMatch('/body\.deck\.is-export \.prompt-body \{[^}]*overflow: visible/s')
        ->and($css)->toContain('body.deck.is-export .slide.layout-title .lede')
        ->and($css)->toMatch('/body\.deck\.is-export \.slide\.layout-title \.lede \{[^}]*white-space: nowrap/s')
        ->and($css)->toContain('body.deck.is-export .slide.layout-why-now h2.why-now-sub')
        ->and($css)->toMatch('/body\.deck\.is-export \.slide\.layout-why-now h2\.why-now-sub \{[^}]*white-space: nowrap/s');
});
