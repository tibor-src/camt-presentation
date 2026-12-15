<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $deck->name }} · PDF</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700|fraunces:500,600" rel="stylesheet">
    <style>
        @page { size: 13.333in 7.5in; margin: 0; }
    </style>
    @if ($stylesheet !== '')
        <style>{!! $stylesheet !!}</style>
    @endif
</head>
<body class="deck is-export">
    @foreach ($deck->slides as $slide)
        <section class="export-page" aria-label="Slide {{ $slide->number }}">
            <article class="slide layout-{{ $slide->layout }}">
                @include('slides.partials.content')
            </article>
        </section>
    @endforeach
    <script>
        document.querySelectorAll('.export-page').forEach((page) => {
            const slide = page.querySelector('.slide');

            if (!(slide instanceof HTMLElement)) {
                return;
            }

            const next = () => {
                const availableHeight = page.clientHeight;
                const availableWidth = page.clientWidth;
                const scale = Math.min(
                    1,
                    availableHeight / Math.max(slide.scrollHeight, 1),
                    availableWidth / Math.max(slide.scrollWidth, 1),
                );

                if (scale < 0.999) {
                    slide.style.transformOrigin = 'top center';
                    slide.style.transform = 'scale(' + scale + ')';
                }
            };

            if (document.fonts && document.fonts.ready) {
                document.fonts.ready.then(next);
            } else {
                next();
            }
        });
    </script>
</body>
</html>
