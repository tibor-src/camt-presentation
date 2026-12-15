@extends('layouts.deck')

@section('body')
    @include('slides.partials.progress')
    <div class="presenter{{ $next ? '' : ' is-last' }}">
        <section class="presenter-current" aria-label="Current slide">
            <p class="presenter-label">Now</p>
            <article id="slide" class="slide is-preview layout-{{ $slide->layout }}">
                @include('slides.partials.content')
            </article>
        </section>
        @if ($next)
            <section class="presenter-upcoming" aria-label="Next slide">
                <p class="presenter-label">Next</p>
                <article class="slide is-preview layout-{{ $next->layout }}">
                    @include('slides.partials.content', ['slide' => $next])
                </article>
            </section>
        @endif
        <section class="presenter-notes" aria-label="Speaker notes">
            <p class="presenter-label">Notes</p>
            <div class="notes-body">{!! nl2br(e($slide->notes !== '' ? $slide->notes : 'No speaker notes.')) !!}</div>
        </section>
    </div>
    @include('slides.partials.chrome')
@endsection
