@php
    $lines = $slide->lines;
    $title = $slide->title;
@endphp

@switch ($slide->layout)
    @case('title')
        <p class="eyebrow">{{ $lines[2] ?? '' }}</p>
        <h1 class="display">
            <span>{{ $title }}</span>
            <span>{{ $lines[0] ?? '' }}</span>
        </h1>
        <p class="lede">{{ $lines[1] ?? '' }}</p>
        <p class="meta-line">{{ $lines[3] ?? '' }}</p>
        <p class="meta-line">{{ $lines[4] ?? '' }}</p>
        @break

    @case('close')
        @php
            $closeLeft = [];
            $closeUrl = null;
            $closePdf = null;

            foreach ($lines as $line) {
                if (str_starts_with($line, 'http')) {
                    $closeUrl = $line;
                } elseif (str_contains($line, 'presentation PDF')) {
                    $closePdf = $line;
                } else {
                    $closeLeft[] = $line;
                }
            }
        @endphp
        <p class="eyebrow">CMU CAMT · Guest seminar</p>
        <h1 class="display">{{ $title }}</h1>
        <div class="close-body">
            <div class="close-copy">
                @foreach ($closeLeft as $line)
                    <p class="lede">{{ $line }}</p>
                @endforeach
            </div>
            <div class="close-repo">
                <figure class="close-qr">
                    {!! file_get_contents(resource_path('svg/repo-qr.svg')) !!}
                    <figcaption>SCAN FOR THE REPO</figcaption>
                </figure>
                @if ($closeUrl)
                    <p class="close-url"><a href="{{ $closeUrl }}">{{ $closeUrl }}</a></p>
                @endif
                @if ($closePdf)
                    <p class="lede">{{ $closePdf }}</p>
                @endif
            </div>
        </div>
        @break

    @case('section')
        <p class="eyebrow">{{ $slide->inSlideshow ? 'Section' : 'Appendix' }}</p>
        <h1 class="display">{{ $title }}</h1>
        @foreach ($lines as $line)
            <p class="lede">{{ $line }}</p>
        @endforeach
        @break

    @case('why-now')
        <h1 class="display">{{ $title }}</h1>
        @if (($lines[0] ?? '') !== '')
            <h2 class="why-now-sub">{{ $lines[0] }}</h2>
        @endif
        @foreach (array_slice($lines, 1) as $line)
            <p class="lede">{{ $line }}</p>
        @endforeach
        @break

    @case('statement')
        <h1 class="display statement">
            @foreach ([$title, ...$lines] as $line)
                <span>{{ $line }}</span>
            @endforeach
        </h1>
        @break

    @case('about')
        @php($about = $slide->aboutBlocks())
        <h1>{{ $title }}</h1>
        <ul class="stat-grid">
            @foreach ($about['stats'] as $pair)
                <li>
                    <strong>{{ $pair['term'] }}</strong>
                    @if ($pair['text'] !== '')
                        <span>{{ $pair['text'] }}</span>
                    @endif
                </li>
            @endforeach
        </ul>
        @foreach ($about['footers'] as $footer)
            <p class="stat-footer">{{ $footer }}</p>
        @endforeach
        @break

    @case('agenda')
        <h1>{{ $title }}</h1>
        <ol class="agenda">
            @foreach ($slide->pairs() as $pair)
                @if ($pair['term'] !== '')
                    <li>
                        <time>{{ $pair['term'] }}</time>
                        <span>{{ $pair['text'] }}</span>
                    </li>
                @else
                    <li class="agenda-note">{{ $pair['text'] }}</li>
                @endif
            @endforeach
        </ol>
        @break

    @case('cost')
        <h1>{{ $title }}</h1>
        <ul class="cards cost-grid">
            @foreach ($slide->costSections() as $section)
                <li class="card">
                    <h2>{{ $section['heading'] }}</h2>
                    <table class="cost-table{{ $section['highlight'] ? ' cost-highlight' : '' }}">
                        @if ($section['columns'] !== [])
                            <thead>
                                <tr>
                                    @foreach ($section['columns'] as $column)
                                        <th>{{ $column }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                        @endif
                        <tbody>
                            @foreach ($section['rows'] as $row)
                                <tr>
                                    @foreach ($row as $cell)
                                        <td>{{ $cell }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </li>
            @endforeach
        </ul>
        @break

    @case('poll')
        <h1>{{ $title }}</h1>
        <ul class="cards">
            @foreach ($slide->pairs() as $pair)
                @if ($pair['term'] !== '')
                    <li class="card">
                        <h2>{{ $pair['term'] }}</h2>
                        <p>{{ $pair['text'] }}</p>
                    </li>
                @else
                    <li class="kicker-item">{{ $pair['text'] }}</li>
                @endif
            @endforeach
        </ul>
        @break

    @case('numbered')
        <h1>
            {{ $title }}
            @foreach ($slide->numberedIntro() as $line)
                <span class="title-rest">{{ $line }}</span>
            @endforeach
        </h1>
        <ol class="numbered">
            @foreach ($slide->numberedItems() as $item)
                <li>
                    <span class="num">{{ $item['term'] }}</span>
                    <span>{{ $item['text'] }}</span>
                </li>
            @endforeach
        </ol>
        @break

    @case('case-tour')
    @case('verbs')
        <h1>{{ $title }}</h1>
        <ul class="cards cards-3">
            @foreach ($slide->pairs() as $pair)
                <li class="card">
                    <h2>{{ $pair['term'] !== '' ? $pair['term'] : $pair['text'] }}</h2>
                    @if ($pair['term'] !== '')
                        <p>{{ $pair['text'] }}</p>
                    @endif
                </li>
            @endforeach
        </ul>
        @break

    @case('timeline')
        <h1>{{ $title }}</h1>
        <ol class="timeline">
            @foreach ($slide->pairs() as $pair)
                @if ($pair['term'] !== '')
                    <li>
                        <strong>{{ $pair['term'] }}</strong>
                        <span>{{ $pair['text'] }}</span>
                    </li>
                @else
                    <li class="timeline-kicker">{{ $pair['text'] }}</li>
                @endif
            @endforeach
        </ol>
        @break

    @case('pipeline-coding')
    @case('pipeline')
        <h1 @class(['title-one-line' => $title === 'Spec → plan → agents → review → ship'])>{{ $title }}</h1>
        <ol class="pipeline">
            @foreach ($slide->pipelineStages() as $index => $stage)
                @if ($index > 0)
                    <li class="pipeline-arrow" aria-hidden="true">→</li>
                @endif
                <li>
                    <h2>{{ $stage['term'] }}</h2>
                    <p>{{ $stage['text'] }}</p>
                </li>
            @endforeach
        </ol>
        @break

    @case('case')
        @php($case = $slide->caseBlocks())
        <h1>{{ $title }}</h1>
        <ul class="cards cards-3">
            @foreach ($case['fields'] as $field)
                <li class="card">
                    <h2>{{ $field['term'] }}</h2>
                    <p>{{ $field['text'] }}</p>
                </li>
            @endforeach
        </ul>
        @if ($case['pointsHeading'])
            <h2 class="subhead">{{ $case['pointsHeading'] }}</h2>
            <ul class="plain-list">
                @foreach ($case['points'] as $point)
                    <li>{{ $point }}</li>
                @endforeach
            </ul>
        @endif
        @break

    @case('spec')
        @php($spec = $slide->specBlocks())
        <h1>{{ $title }}</h1>
        <ul class="cards cards-3">
            @foreach ($spec['pairs'] as $pair)
                <li class="card">
                    <h2>{{ $pair['term'] !== '' ? $pair['term'] : $pair['text'] }}</h2>
                    @if ($pair['term'] !== '')
                        <p>{{ $pair['text'] }}</p>
                    @endif
                </li>
            @endforeach
        </ul>
        @if ($spec['exampleHeading'])
            <div class="example">
                <h2>{{ $spec['exampleHeading'] }}</h2>
                @foreach ($spec['exampleLines'] as $line)
                    <p>{{ $line }}</p>
                @endforeach
            </div>
        @endif
        @break

    @case('steps')
        @php($steps = $slide->stepItems())
        <h1>{{ $title }}</h1>
        @foreach ($slide->stepIntro() as $line)
            <p class="lede">{{ $line }}</p>
        @endforeach
        <ol class="steps">
            @foreach ($steps['items'] as $item)
                <li>
                    <span class="num">{{ $item['term'] }}</span>
                    <span>{{ $item['text'] }}</span>
                </li>
            @endforeach
        </ol>
        @if ($steps['kicker'])
            <p class="kicker">{{ $steps['kicker'] }}</p>
        @endif
        @break

    @case('prompt')
        @php($prompt = $slide->promptBlocks())
        <h1>{{ $title }}</h1>
        @foreach ($prompt['credit'] as $line)
            <p class="prompt-credit">{{ $line }}</p>
        @endforeach
        <pre class="prompt-body">{{ $prompt['body'] }}</pre>
        @break

    @case('sdlc')
    @case('hours')
    @case('concepts')
        @php($blocks = $slide->conceptBlocks())
        <h1>{{ $title }}</h1>
        <ul class="cards">
            @foreach ($blocks['pairs'] as $pair)
                @if ($pair['term'] !== '')
                    <li class="card">
                        <h2>{{ $pair['term'] }}</h2>
                        <p>{{ $pair['text'] }}</p>
                    </li>
                @else
                    <li class="kicker-item">{{ $pair['text'] }}</li>
                @endif
            @endforeach
        </ul>
        @if ($blocks['kicker'])
            <p class="kicker">{{ $blocks['kicker'] }}</p>
        @endif
        @break

    @default
        <h1>{{ $title }}</h1>
        @foreach ($lines as $line)
            <p>{{ $line }}</p>
        @endforeach
@endswitch
