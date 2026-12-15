@extends('layouts.deck')

@section('body')
    @include('slides.partials.progress')
    <div class="deck-frame">
        <article id="slide" class="slide layout-{{ $slide->layout }}" aria-label="Slide {{ $slide->number }} of {{ $deck->count() }}">
            @include('slides.partials.content')
        </article>
    </div>
    @include('slides.partials.chrome')
@endsection
