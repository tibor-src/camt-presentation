<?php

namespace App\Slides;

final class SlideSync
{
    public const STORAGE_KEY = 'camt-presentation:slide';

    public const CHANNEL = 'camt-presentation:sync';

    public const CACHE_KEY = 'camt-presentation:cursor';

    public const POLL_MS = 400;

    public static function audiencePath(int $number): string
    {
        return '/slides/'.$number;
    }

    public static function presenterPath(int $number): string
    {
        return '/presenter/'.$number;
    }

    public static function pathFor(string $mode, int $number): string
    {
        return $mode === 'presenter'
            ? self::presenterPath($number)
            : self::audiencePath($number);
    }

    /**
     * Audience windows follow stored state on load (late-join projector).
     * Presenter windows keep their URL and publish it, so they stay the control surface.
     */
    public static function followOnLoad(string $mode, int $current, ?int $stored): ?int
    {
        if ($stored === null || $stored < 1 || $stored === $current) {
            return null;
        }

        if ($mode === 'audience') {
            return $stored;
        }

        return null;
    }
}
