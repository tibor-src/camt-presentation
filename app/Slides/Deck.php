<?php

namespace App\Slides;

use RuntimeException;

final class Deck
{
    public const REPO_URL = 'https://github.com/tibor-src/camt-presentation';

    /**
     * @param  list<Slide>  $slides
     */
    public function __construct(
        public readonly array $slides,
        public readonly string $name,
        public readonly string $sourceUrl,
    ) {}

    public static function fromPath(string $path): self
    {
        if (! is_readable($path)) {
            throw new RuntimeException("Slide source not readable: {$path}");
        }

        return self::fromMarkdown((string) file_get_contents($path));
    }

    public static function fromMarkdown(string $markdown): self
    {
        $markdown = str_replace("\r\n", "\n", $markdown);
        $header = '';
        $rest = $markdown;

        if (preg_match('/\A(.*?)\n## Slide /s', $markdown, $headerMatch) === 1) {
            $header = trim($headerMatch[1]);
            $rest = substr($markdown, strlen($headerMatch[1]));
        }

        $name = 'CMU CAMT Guest Seminar';
        $sourceUrl = '';

        if (preg_match('/^#\s+(.+)$/m', $header, $nameMatch) === 1) {
            $name = $nameMatch[1];
        }

        if (preg_match('/https:\/\/docs\.google\.com\/presentation\/[^\s)]+/', $header, $urlMatch) === 1) {
            $sourceUrl = $urlMatch[0];
        }

        $chunks = preg_split('/^## Slide /m', $rest) ?: [];
        $slides = [];

        foreach ($chunks as $chunk) {
            $chunk = trim($chunk);

            if ($chunk === '') {
                continue;
            }

            $slides[] = self::parseSlide($chunk);
        }

        usort($slides, fn (Slide $a, Slide $b): int => $a->number <=> $b->number);

        return new self(array_values($slides), $name, $sourceUrl);
    }

    public function count(): int
    {
        return count($this->slides);
    }

    public function find(int $number): ?Slide
    {
        foreach ($this->slides as $slide) {
            if ($slide->number === $number) {
                return $slide;
            }
        }

        return null;
    }

    public function first(): Slide
    {
        return $this->slides[0];
    }

    public function last(): Slide
    {
        return $this->slides[array_key_last($this->slides)];
    }

    public function previous(Slide $slide): ?Slide
    {
        return $this->find($slide->number - 1);
    }

    public function next(Slide $slide): ?Slide
    {
        return $this->find($slide->number + 1);
    }

    private static function parseSlide(string $chunk): Slide
    {
        $lines = explode("\n", $chunk);
        $heading = array_shift($lines) ?? '';
        $inSlideshow = ! str_contains($heading, 'skipped in slideshow');

        if (preg_match('/^(\d+)/', $heading, $numberMatch) !== 1) {
            throw new RuntimeException("Slide heading missing number: {$heading}");
        }

        $number = (int) $numberMatch[1];
        $body = implode("\n", $lines);
        $notes = '';

        if (preg_match('/\nSpeaker notes:\n(.*)\z/s', $body, $notesMatch) === 1) {
            $notes = trim($notesMatch[1]);
            $body = substr($body, 0, -strlen($notesMatch[0]));
        }

        $rawLines = [];
        $keepWhitespace = false;

        foreach (explode("\n", trim($body)) as $line) {
            $trimmed = trim($line);

            if ($rawLines === [] && $trimmed !== '' && str_starts_with($trimmed, 'Try this prompt')) {
                $keepWhitespace = true;
            }

            if ($keepWhitespace) {
                $rawLines[] = rtrim($line);

                continue;
            }

            if ($trimmed === '') {
                continue;
            }

            $rawLines[] = $trimmed;
        }

        $visible = array_values(array_filter(
            $rawLines,
            fn (string $line): bool => ! Slide::isMediaPlaceholder($line),
        ));

        $title = ltrim($visible[0] ?? "Slide {$number}");
        $contentLines = array_slice($visible, 1);

        return new Slide(
            number: $number,
            inSlideshow: $inSlideshow,
            title: $title,
            lines: $contentLines,
            notes: $notes,
            layout: self::layoutFor($number, $title),
        );
    }

    private static function layoutFor(int $number, string $title): string
    {
        if (strcasecmp($title, 'Why now') === 0) {
            return 'why-now';
        }

        if (strcasecmp($title, 'Cost of AI agents') === 0) {
            return 'cost';
        }

        if (strcasecmp($title, 'How a coding agent works') === 0) {
            return 'pipeline-coding';
        }

        if (strcasecmp($title, 'Case 1: a tour of Grok Build') === 0
            || strcasecmp($title, 'Case 2: spec to code and tests') === 0
            || strcasecmp($title, 'Case 3: failure and recovery') === 0
            || strcasecmp($title, 'Case 4: several agents, one task') === 0) {
            return 'case-tour';
        }

        if (in_array($title, [
            'How an AI agent works',
            'Spec → plan → agents → review → ship',
        ], true)) {
            return 'pipeline';
        }

        if (in_array($title, [
            'What SE',
            'In the',
        ], true)) {
            return 'numbered';
        }

        if (in_array($title, [
            'Limits of AI',
            'Foundations still apply',
        ], true)) {
            return 'concepts';
        }

        return match ($number) {
            1 => 'title',
            2 => 'about',
            3 => 'agenda',
            4 => 'verbs',
            7 => 'poll',
            8, 14, 33, 35, 40 => 'section',
            9 => 'timeline',
            30 => 'case',
            16 => 'spec',
            17, 34 => 'steps',
            28 => 'sdlc',
            29 => 'hours',
            41 => 'close',
            default => 'concepts',
        };
    }
}
