<div
    id="overview"
    class="overview"
    hidden
    role="dialog"
    aria-modal="true"
    aria-labelledby="overview-title"
>
    <div class="overview-panel">
        <div class="overview-head">
            <h2 id="overview-title">Overview</h2>
            <button type="button" class="overview-close" data-overview-close>Close</button>
        </div>
        <ol class="overview-grid">
            @foreach ($deck->slides as $item)
                <li>
                    <a
                        class="overview-tile{{ $item->number === $slide->number ? ' is-current' : '' }}"
                        href="{{ $presenter ? route('slides.presenter', $item->number) : route('slides.show', $item->number) }}"
                        data-overview-slide="{{ $item->number }}"
                        @if ($item->number === $slide->number) aria-current="page" @endif
                    >
                        <span class="overview-num">{{ $item->number }}</span>
                        <span class="overview-title">{{ $item->title }}</span>
                        @if (! $item->inSlideshow)
                            <span class="badge">Appendix</span>
                        @endif
                    </a>
                </li>
            @endforeach
        </ol>
    </div>
</div>
