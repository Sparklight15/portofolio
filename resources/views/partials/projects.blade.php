@php
    $cards = $cards ?? [];
    $gradients = $gradients ?? config('portfolio.gradients', []);
    $tools = $tools ?? config('portfolio.tools', []);
    $ui = $ui ?? [];
@endphp

<section class="ov" id="projects" aria-label="Projects">
    <div class="filters" id="filters">
        <button class="on" data-f="all" data-i18n="ui.all">{{ $ui['all'] ?? 'All' }}</button><button data-f="web"
            data-i18n="ui.website">{{ $ui['website'] ?? 'Website' }}</button><button data-f="uiux"
            data-i18n="ui.uiux">{{ $ui['uiux'] ?? 'UI/UX' }}</button><button data-f="tool"
            data-i18n="ui.tools">{{ $ui['tools'] ?? 'Tools' }}</button><button class="x" data-close
            aria-label="{{ $ui['back'] ?? 'Back' }}" data-i18n-aria="ui.back">‹ <span
                data-i18n="ui.back">{{ $ui['back'] ?? 'Back' }}</span></button>
    </div>

    <div class="masonry" id="masonry">
        @foreach ($cards as $idx => $c)
            @if ($c['type'] === 'tool')
                @php
                    $hasToolImg = !empty($c['image']);
                    $toolStyle = 'aspect-ratio:' . $c['ratio'];
                    if ($hasToolImg) {
                        $toolStyle .= ';background:url(' . asset($c['image']) . ') center/cover;color:#fff';
                    }
                @endphp
                <div class="pc tool {{ $hasToolImg ? 'has-img' : '' }}" data-c="tool" style="{{ $toolStyle }}"
                    hidden></div>
            @else
                @php
                    $isVideo = $c['image'] && preg_match('/\.(mp4|webm|ogg)$/i', $c['image']);
                    $hasMedia = (bool) $c['image'];
                    $bg =
                        !$isVideo && $c['image']
                            ? 'url(' . asset($c['image']) . ') center/cover'
                            : $gradients[$c['grad']] ?? 'linear-gradient(160deg,#FBD6E6,#F7A6CB)';
                    $dark = in_array($c['grad'], [0, 4]) && !$hasMedia;
                    $style =
                        'aspect-ratio:' . $c['ratio'] . ';background:' . $bg . ';color:' . ($dark ? '#2A1450' : '#fff');

                    // Label ukuran poster: rasio kartu + ukuran piksel yang disarankan (lebar dasar 1200 px, aman untuk layar retina)
                    [$ratioW, $ratioH] = array_map('intval', explode('/', $c['ratio']));
                    $posterW = 1200;
                    $posterH = (int) round(($posterW * $ratioH) / $ratioW);
                @endphp
                <div class="pc {{ $isVideo ? 'has-video' : '' }}" data-c="{{ $c['cat'] }}"
                    data-open-project="{{ $c['index'] }}" role="button" tabindex="0" style="{{ $style }}">
                    @if ($isVideo)
                        {{-- Tanpa autoplay: main.js yang memutar saat Projects dibuka dan mereset ke detik 0 saat ditutup --}}
                        <video class="pc-vid" src="{{ asset($c['image']) }}" loop muted playsinline
                            preload="metadata"></video>
                    @endif
                    <span class="tg">{{ $c['tag'] }}</span>
                    @if (config('portfolio.show_size'))
                        {{-- Label sementara: matikan lewat 'show_size' => false di config/portfolio.php --}}
                        <span class="sz"
                            style="position:absolute;left:12px;bottom:12px;z-index:3;background:rgba(0,0,0,.72);color:#fff;font:600 11px/1.3 Inter,system-ui,sans-serif;padding:5px 10px;border-radius:8px;pointer-events:none;white-space:nowrap">{{ $ratioW }}:{{ $ratioH }}
                            · {{ $posterW }}×{{ $posterH }} px</span>
                    @endif
                </div>
            @endif
        @endforeach
    </div>

    {{-- Grid kotak-kotak kecil khusus saat filter Tools aktif --}}
    <div class="tools-stage" id="toolsStage" hidden>
        <div class="tools-board" id="toolsBoard" aria-label="{{ $ui['tools'] ?? 'Tools' }}"
            data-fallback-tools='@json($tools)'></div>
    </div>
</section>

<!-- Glass Bento Project Detail Modal -->
<div class="pd-backdrop" id="projectModal" aria-hidden="true">
    <div class="pd-bg-mesh" aria-hidden="true"></div>
    <div class="pd-shade" aria-hidden="true"></div>

    {{-- Navbar mengambang di bawah layar (fixed), tidak ikut scroll. Sengaja di luar .pd-popup karena popup memakai backdrop-filter. --}}
    {{-- Urutan: ‹ Buka project › | ‹ Kembali --}}
    <nav class="pd-nav" aria-label="Project actions">
        <div class="pd-group">
            <button type="button" class="pd-step" id="pdProjPrev" aria-label="Previous project">
                <svg width="16" height="16" viewBox="0 0 20 20" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12.5 4l-6 6 6 6" />
                </svg>
            </button>
            <a class="pd-pill pd-primary" id="pdOpenLink" href="#" target="_blank" rel="noopener">Open project</a>
            <button type="button" class="pd-step" id="pdProjNext" aria-label="Next project">
                <svg width="16" height="16" viewBox="0 0 20 20" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M7.5 4l6 6-6 6" />
                </svg>
            </button>
        </div>

        <button class="pd-pill pd-close" id="pdClose" type="button">
            <svg width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M9 2L4 7l5 5" />
            </svg>
            <span id="pdBackLabel">Back</span>
        </button>
    </nav>

    <div class="pd-stage">
        <main class="pd-popup" role="dialog" aria-modal="true" aria-labelledby="pdTitle">
            <section class="pd-info">
                <div class="pd-top">
                    <h1 class="pd-title" id="pdTitle"></h1>
                </div>

                <div class="pd-bottom" id="pdBottom" data-tools-label="{{ $ui['tools_label'] ?? 'tools:' }}"></div>
            </section>

            <section class="pd-gallery" aria-label="Project gallery">
                <div class="pd-scroll">
                    <div class="pd-bento" id="pdBento"></div>
                </div>
                <div class="pd-bar">
                    <span id="pdCount"></span>
                </div>
            </section>
        </main>
    </div>
</div>
