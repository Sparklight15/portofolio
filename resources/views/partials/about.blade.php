<section class="ov" id="about" aria-label="About me">
    <div class="vl l"></div>
    <div class="vl r"></div>
    <nav class="filters" aria-label="About navigation">
        <a class="on" href="{{ asset($profile['cv']) }}" target="_blank" rel="noopener"
            data-i18n="ui.download_cv">{{ $ui['download_cv'] }}</a>
        <button class="x" data-close>‹ <span data-i18n="ui.back">{{ $ui['back'] }}</span></button>
    </nav>
    <div class="wrap">
        <div class="story">
            @foreach ($story as $idx => $p)
                <p data-i18n-html="story.{{ $idx }}">{!! $p !!}</p>
            @endforeach
        </div>

        @foreach ($sections as $sIdx => $section)
            @php
                $headingText = strtolower(
                    is_array($section['heading'])
                        ? ($section['heading']['en'] ?? '') . ' ' . ($section['heading']['id'] ?? '')
                        : (string) $section['heading'],
                );
                $isCertSection =
                    str_contains($headingText, 'certification') || str_contains($headingText, 'sertifikasi');
                $isAchSection = str_contains($headingText, 'achievement') || str_contains($headingText, 'pencapaian');
            @endphp
            <div class="sec">
                <h3 data-i18n="sections.{{ $sIdx }}.heading">{{ $section['heading'] }}</h3>
                @foreach ($section['entries'] as $eIdx => $e)
                    @php
                        $rawTitle = strtolower(
                            is_array($e['title'])
                                ? ($e['title']['en'] ?? '') . ' ' . ($e['title']['id'] ?? '')
                                : (string) $e['title'],
                        );
                        $isExpBangkit = str_contains($rawTitle, 'bangkit') && !$isAchSection;
                        $isAchBangkit = str_contains($rawTitle, 'bangkit') && $isAchSection;
                        $isKetua = str_contains($rawTitle, 'president') || str_contains($rawTitle, 'ketua umum');
                        $isSekretaris = str_contains($rawTitle, 'secretary') || str_contains($rawTitle, 'sekretaris');
                        $isUtb = str_contains($rawTitle, 'universitas teknologi bandung');
                        $isSman = str_contains($rawTitle, 'sman 1 ciawi');
                        $ratioAttr = $isExpBangkit
                            ? '16/9'
                            : ($isAchBangkit
                                ? 'bangkit-ach'
                                : ($isSman
                                    ? 'sman'
                                    : ($isKetua || $isCertSection || $isUtb
                                        ? 'natural'
                                        : ($isSekretaris
                                            ? 'sekretaris'
                                            : null))));
                        $hasCertWide =
                            !empty($e['photos']) &&
                            collect($e['photos'])->contains(
                                fn($p) => str_contains(strtolower($p), 'certificate-wisudawan-terbaik'),
                            );
                    @endphp
                    <div class="row" @if ($ratioAttr) data-ratio="{{ $ratioAttr }}" @endif
                        @if ($hasCertWide) data-cert-wide="1" @endif
                        @if (!empty($e['photos'])) data-photos="{{ collect($e['photos'])->map(fn($p) => asset($p))->implode(',') }}" @endif>
                        <time
                            data-i18n="sections.{{ $sIdx }}.entries.{{ $eIdx }}.time">{{ $e['time'] }}</time>
                        <div><b
                                data-i18n="sections.{{ $sIdx }}.entries.{{ $eIdx }}.title">{{ $e['title'] }}</b><em
                                data-i18n="sections.{{ $sIdx }}.entries.{{ $eIdx }}.desc">{{ $e['desc'] }}</em>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach

    </div>
</section>
