<?php

namespace App\Console\Commands;

use App\Slides\SlidePdfExporter;
use Illuminate\Console\Command;

class ExportSlidesPdfCommand extends Command
{
    protected $signature = 'slides:pdf {path? : Output PDF path}';

    protected $description = 'Export audience slides to a landscape 16:9 PDF with no speaker notes.';

    public function handle(SlidePdfExporter $exporter): int
    {
        $path = $this->argument('path') ?? storage_path('app/camt-presentation.pdf');

        $exporter->export($path);

        $this->info('Wrote '.$path);

        return self::SUCCESS;
    }
}
