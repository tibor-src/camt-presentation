<footer class="chrome">
    <p class="chrome-meta">
        @if (! $slide->inSlideshow)
            <span class="badge">Appendix</span>
        @endif
        <span>{{ $slide->number }} / {{ $deck->count() }}</span>
    </p>
    <nav class="chrome-nav" aria-label="Slide navigation">
        @if ($prevUrl !== '')
            <a href="{{ $prevUrl }}" rel="prev">Previous</a>
        @endif
        @if ($nextUrl !== '')
            <a href="{{ $nextUrl }}" rel="next">Next</a>
        @endif
        <a href="{{ $firstUrl }}">Home</a>
        <a href="{{ $lastUrl }}">End</a>
        <button type="button" class="overview-open" data-overview-toggle>Overview</button>
        <button type="button" class="theme-switch" data-theme-toggle aria-label="Color mode">
            <span class="when-dark">Dark</span>
            <span class="when-light">Light</span>
        </button>
    </nav>
    <p class="chrome-keys">
        Arrows / Space · Home / End · O overview · F fullscreen
    </p>
</footer>
