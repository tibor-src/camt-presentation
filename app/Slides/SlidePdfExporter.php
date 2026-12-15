<?php

namespace App\Slides;

use Illuminate\Support\Facades\File;

final class SlidePdfExporter
{
    public function __construct(
        private readonly Deck $deck,
        private readonly PdfPrinter $printer,
    ) {}

    public function html(): string
    {
        return view('slides.export', [
            'deck' => $this->deck,
            'stylesheet' => $this->stylesheet(),
        ])->render();
    }

    public function export(string $path): string
    {
        $htmlPath = storage_path('app/'.uniqid('slides-export-', true).'.html');
        File::put($htmlPath, $this->html());

        try {
            $this->printer->print($htmlPath, $path);
        } finally {
            File::delete($htmlPath);
        }

        return $path;
    }

    private function stylesheet(): string
    {
        $manifestPath = public_path('build/manifest.json');

        if (! is_readable($manifestPath)) {
            return '';
        }

        /** @var array<string, mixed> $manifest */
        $manifest = json_decode((string) file_get_contents($manifestPath), true) ?? [];
        $css = $manifest['resources/css/app.css']['file'] ?? null;

        if (! is_string($css)) {
            return '';
        }

        $cssPath = public_path('build/'.$css);

        return is_readable($cssPath) ? (string) file_get_contents($cssPath) : '';
    }
}
