<?php

namespace App\Slides;

final readonly class Slide
{
    /**
     * @param  list<string>  $lines
     */
    public function __construct(
        public int $number,
        public bool $inSlideshow,
        public string $title,
        public array $lines,
        public string $notes,
        public string $layout,
    ) {}

    /**
     * Body lines with deck image/screenshot placeholders removed.
     *
     * @return list<string>
     */
    public function visibleLines(): array
    {
        return array_values(array_filter(
            $this->lines,
            fn (string $line): bool => ! self::isMediaPlaceholder($line),
        ));
    }

    public static function isMediaPlaceholder(string $line): bool
    {
        return (bool) preg_match('/^\[(?:image|SCREENSHOT)(?::[^\]]*)?\]\s*$/', $line);
    }

    /**
     * @return list<array{term: string, text: string}>
     */
    public function pairs(): array
    {
        return self::pairLines($this->visibleLines());
    }

    /**
     * @return list<array{heading: string, columns: list<string>, rows: list<list<string>>, highlight: bool}>
     */
    public function costSections(): array
    {
        $headings = ['Model cost', 'Plan cost', 'Engineer cost'];
        $sections = [];
        $current = null;
        $buffer = [];

        $flush = function () use (&$sections, &$current, &$buffer): void {
            if ($current === null) {
                return;
            }

            if ($current === 'Engineer cost') {
                $sections[] = [
                    'heading' => $current,
                    'columns' => [],
                    'rows' => array_map(fn (string $line): array => [$line], $buffer),
                    'highlight' => true,
                ];
            } else {
                $columns = array_slice($buffer, 0, 2);
                $rest = array_slice($buffer, 2);
                $rows = [];

                for ($i = 0, $count = count($rest); $i < $count; $i += 2) {
                    $rows[] = [$rest[$i], $rest[$i + 1] ?? ''];
                }

                $sections[] = [
                    'heading' => $current,
                    'columns' => $columns,
                    'rows' => $rows,
                    'highlight' => false,
                ];
            }

            $buffer = [];
        };

        foreach ($this->visibleLines() as $line) {
            if (in_array($line, $headings, true)) {
                $flush();
                $current = $line;

                continue;
            }

            $buffer[] = $line;
        }

        $flush();

        return $sections;
    }

    /**
     * @return array{stats: list<array{term: string, text: string}>, footers: list<string>}
     */
    public function aboutBlocks(): array
    {
        $stats = [];
        $footers = [];

        foreach ($this->pairs() as $pair) {
            if ($pair['term'] !== '') {
                $stats[] = $pair;

                continue;
            }

            if (self::isShortLabel($pair['text'])) {
                $stats[] = ['term' => $pair['text'], 'text' => ''];

                continue;
            }

            $footers[] = $pair['text'];
        }

        return [
            'stats' => $stats,
            'footers' => $footers,
        ];
    }

    /**
     * @return list<string>
     */
    public function numberedIntro(): array
    {
        $intro = [];

        foreach ($this->visibleLines() as $line) {
            if (preg_match('/^\d{2}$/', $line) === 1) {
                break;
            }

            $intro[] = $line;
        }

        return $intro;
    }

    /**
     * @return list<array{term: string, text: string}>
     */
    public function numberedItems(): array
    {
        $items = [];
        $lines = $this->visibleLines();
        $count = count($lines);

        for ($i = 0; $i < $count; $i++) {
            if (preg_match('/^\d{2}$/', $lines[$i]) === 1 && isset($lines[$i + 1])) {
                $items[] = ['term' => $lines[$i], 'text' => $lines[$i + 1]];
                $i++;
            }
        }

        return $items;
    }

    /**
     * @return list<array{term: string, text: string}>
     */
    public function pipelineStages(): array
    {
        $stages = [];
        $chunk = [];

        foreach ($this->visibleLines() as $line) {
            if ($line === '→') {
                if ($chunk !== []) {
                    $stages[] = self::chunkToPair($chunk);
                    $chunk = [];
                }

                continue;
            }

            $chunk[] = $line;
        }

        if ($chunk !== []) {
            $stages[] = self::chunkToPair($chunk);
        }

        return $stages;
    }

    /**
     * @return array{fields: list<array{term: string, text: string}>, pointsHeading: ?string, points: list<string>}
     */
    public function caseBlocks(): array
    {
        $lines = $this->visibleLines();
        $fields = [];
        $pointsHeading = null;
        $points = [];
        $i = 0;
        $count = count($lines);
        $known = ['The case', 'What I show', 'SDLC stage'];

        while ($i < $count) {
            if (in_array($lines[$i], $known, true) && isset($lines[$i + 1])) {
                $fields[] = ['term' => $lines[$i], 'text' => $lines[$i + 1]];
                $i += 2;

                continue;
            }

            if ($pointsHeading === null) {
                $pointsHeading = $lines[$i];
                $i++;

                continue;
            }

            $points[] = $lines[$i];
            $i++;
        }

        return [
            'fields' => $fields,
            'pointsHeading' => $pointsHeading,
            'points' => $points,
        ];
    }

    /**
     * @return array{pairs: list<array{term: string, text: string}>, exampleHeading: ?string, exampleLines: list<string>}
     */
    public function specBlocks(): array
    {
        $lines = $this->visibleLines();
        $exampleAt = array_search('Example', $lines, true);

        if ($exampleAt === false) {
            return [
                'pairs' => self::pairLines($lines),
                'exampleHeading' => null,
                'exampleLines' => [],
            ];
        }

        return [
            'pairs' => self::pairLines(array_slice($lines, 0, $exampleAt)),
            'exampleHeading' => 'Example',
            'exampleLines' => array_values(array_slice($lines, $exampleAt + 1)),
        ];
    }

    /**
     * @return list<string>
     */
    public function stepIntro(): array
    {
        $intro = [];

        foreach ($this->visibleLines() as $line) {
            if (preg_match('/^\d+$/', $line) === 1) {
                break;
            }

            $intro[] = $line;
        }

        return $intro;
    }

    /**
     * @return array{items: list<array{term: string, text: string}>, kicker: ?string}
     */
    public function stepItems(): array
    {
        $lines = $this->visibleLines();
        $items = [];
        $kicker = null;
        $started = false;
        $count = count($lines);

        for ($i = 0; $i < $count; $i++) {
            if (preg_match('/^\d+$/', $lines[$i]) === 1 && isset($lines[$i + 1])) {
                $items[] = ['term' => $lines[$i], 'text' => $lines[$i + 1]];
                $started = true;
                $i++;

                continue;
            }

            if ($started) {
                $kicker = $lines[$i];
            }
        }

        return ['items' => $items, 'kicker' => $kicker];
    }

    /**
     * @return array{credit: list<string>, body: string}
     */
    public function promptBlocks(): array
    {
        $credit = [];
        $body = [];
        $inBody = false;

        foreach ($this->lines as $line) {
            if (! $inBody && str_starts_with($line, 'Eric Zakariasson')) {
                $credit[] = $line;

                continue;
            }

            $inBody = true;
            $body[] = $line;
        }

        while ($body !== [] && $body[0] === '') {
            array_shift($body);
        }

        while ($body !== [] && $body[array_key_last($body)] === '') {
            array_pop($body);
        }

        return [
            'credit' => $credit,
            'body' => implode("\n", $body),
        ];
    }

    /**
     * @return array{pairs: list<array{term: string, text: string}>, kicker: ?string}
     */
    public function conceptBlocks(): array
    {
        $lines = $this->visibleLines();
        $kicker = null;

        if ($lines !== [] && ! self::isTermLine($lines[count($lines) - 1], null)) {
            $last = $lines[count($lines) - 1];
            $withoutLast = array_slice($lines, 0, -1);
            $paired = self::pairLines($withoutLast);

            if ($withoutLast === [] || self::allPaired($withoutLast)) {
                $kicker = $last;
                $lines = $withoutLast;
            }
        }

        return [
            'pairs' => self::pairLines($lines),
            'kicker' => $kicker,
        ];
    }

    /**
     * @param  list<string>  $lines
     * @return list<array{term: string, text: string}>
     */
    public static function pairLines(array $lines): array
    {
        $pairs = [];
        $count = count($lines);

        for ($i = 0; $i < $count; $i++) {
            $next = $lines[$i + 1] ?? null;

            if (self::isTermLine($lines[$i], $next) && $next !== null) {
                $pairs[] = ['term' => $lines[$i], 'text' => $next];
                $i++;

                continue;
            }

            $pairs[] = ['term' => '', 'text' => $lines[$i]];
        }

        return $pairs;
    }

    /**
     * @param  list<string>  $chunk
     * @return array{term: string, text: string}
     */
    private static function chunkToPair(array $chunk): array
    {
        $term = array_shift($chunk) ?? '';

        return [
            'term' => $term,
            'text' => implode("\n", $chunk),
        ];
    }

    /**
     * @param  list<string>  $lines
     */
    private static function allPaired(array $lines): bool
    {
        return count($lines) % 2 === 0;
    }

    private static function isTermLine(string $line, ?string $next): bool
    {
        if ($next === null) {
            return false;
        }

        if (str_starts_with($line, '"') || str_starts_with($line, '“')) {
            return false;
        }

        if (mb_strlen($line) > 56 || str_word_count($line) > 8) {
            return false;
        }

        return mb_strlen($line) <= mb_strlen($next);
    }

    private static function isShortLabel(string $line): bool
    {
        return mb_strlen($line) <= 56 && str_word_count($line) <= 8;
    }
}
