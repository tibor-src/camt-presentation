<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $slide->title }} · {{ $deck->name }}</title>
    <meta name="description" content="Agentic Engineering: Specs, verification, and coding agents — CMU CAMT guest seminar, 17 December 2026.">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700|fraunces:500,600" rel="stylesheet">
    <script>
        (function () {
            var key = 'camt-presentation:theme';
            var stored = null;

            try {
                stored = localStorage.getItem(key);
            } catch (error) {
                stored = null;
            }

            var theme = stored === 'light' || stored === 'dark'
                ? stored
                : (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');

            document.documentElement.dataset.theme = theme;
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="deck {{ $presenter ? 'is-presenter' : 'is-audience' }}"
    data-slide="{{ $slide->number }}"
    data-sync-storage="{{ \App\Slides\SlideSync::STORAGE_KEY }}"
    data-sync-channel="{{ \App\Slides\SlideSync::CHANNEL }}"
    data-sync-url="{{ route('slides.sync.show') }}"
    data-sync-poll="{{ \App\Slides\SlideSync::POLL_MS }}"
    data-prev="{{ $prevUrl }}"
    data-next="{{ $nextUrl }}"
    data-first="{{ $firstUrl }}"
    data-last="{{ $lastUrl }}"
>
    <a class="skip-link" href="#slide">Skip to slide</a>
    @yield('body')
    @include('slides.partials.overview')
</body>
</html>
