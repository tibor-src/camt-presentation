<?php

namespace App\Slides;

use Illuminate\Support\Facades\File;
use RuntimeException;
use Symfony\Component\Process\Process;

final class ChromePdfPrinter implements PdfPrinter
{
    /**
     * @param  list<string>  $binaries
     */
    public function __construct(
        private readonly array $binaries = [
            '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
            '/usr/bin/google-chrome',
            '/usr/bin/google-chrome-stable',
            '/usr/bin/chromium',
            '/usr/bin/chromium-browser',
        ],
    ) {}

    public function print(string $htmlPath, string $pdfPath): void
    {
        $chrome = $this->binary();
        $absoluteHtml = realpath($htmlPath);

        if ($absoluteHtml === false) {
            throw new RuntimeException("HTML export is not readable: {$htmlPath}");
        }

        File::ensureDirectoryExists(dirname($pdfPath));

        $process = new Process([
            $chrome,
            '--headless=new',
            '--disable-gpu',
            '--hide-scrollbars',
            '--no-pdf-header-footer',
            '--window-size=1280,720',
            '--force-device-scale-factor=1',
            '--virtual-time-budget=10000',
            '--print-to-pdf='.$pdfPath,
            'file://'.$absoluteHtml,
        ]);
        $process->setTimeout(120);
        $process->run();

        if (! $process->isSuccessful() || ! is_file($pdfPath) || filesize($pdfPath) < 100) {
            throw new RuntimeException(
                'Chrome could not write the PDF.'.($process->getErrorOutput() !== '' ? ' '.$process->getErrorOutput() : ''),
            );
        }
    }

    private function binary(): string
    {
        foreach ($this->binaries as $binary) {
            if (is_executable($binary)) {
                return $binary;
            }
        }

        throw new RuntimeException('Google Chrome or Chromium is required to export the PDF.');
    }
}
