<?php

namespace App\Slides;

interface PdfPrinter
{
    public function print(string $htmlPath, string $pdfPath): void;
}
