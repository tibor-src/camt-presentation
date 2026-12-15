@extends('layouts.deck')

@section('body')
    @include('slides.partials.progress')
    <div class="presenter">
        <section class="presenter-current" aria-label="Current slide">
            <p class="presenter-label">Now</p>
            <article id="slide" class="slide is-preview layout-{{ $slide->layout }}">
                @include('slides.partials.content')
            </article>
        </section>
        <section class="presenter-upcoming" aria-label="Next slide">
            <p class="presenter-label">{{ $next ? 'Next' : 'End' }}</p>
            @if ($next)
                <article class="slide is-preview layout-{{ $next->layout }}">
                    @include('slides.partials.content', ['slide' => $next])
                </article>
            @else
                <p class="presenter-end">Last slide.</p>
            @endif
        </section>
        <section class="presenter-notes" aria-label="Speaker notes">
            <p class="presenter-label">Notes</p>
            <div class="notes-body">{!! nl2br(e($slide->notes !== '' ? $slide->notes : 'No speaker notes.')) !!}</div>
        </section>
    </div>
    @include('slides.partials.chrome')
@endsection
