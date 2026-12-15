<?php

use App\Slides\Deck;
use App\Slides\PdfPrinter;
use App\Slides\SlidePdfExporter;

it('renders audience export html for every slide without notes or an end card', function () {
    $html = app(SlidePdfExporter::class)->html();

    expect($html)->toContain('class="deck is-export"')
        ->and($html)->toContain('size: 13.333in 7.5in')
        ->and(substr_count($html, 'class="export-page"'))->toBe(44)
        ->and($html)->toContain('Thank You')
        ->and($html)->toContain(Deck::REPO_URL)
        ->and($html)->toContain('The presentation PDF is in the repo.')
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
