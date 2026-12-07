@extends('layouts.app')

@section('content')
    @php
        // Cari file aset berdasarkan nama dasar, mencoba beberapa ekstensi sesuai urutan $exts.
        // Mengembalikan path relatif (mis. 'assets/home/home-1.jpg') atau null kalau tidak ada.
        $findAsset = function (?string $path, array $exts = ['png', 'jpg', 'jpeg', 'webp', 'svg']): ?string {
            if (!$path) {
                return null;
            }
            $base = preg_replace('/\.[^.]+$/', '', $path);
            foreach ($exts as $ext) {
                if (file_exists(public_path($base . '.' . $ext))) {
                    return $base . '.' . $ext;
                }
            }
            return null;
        };
    @endphp

    <div class="splash" aria-hidden="true"></div>
    <div class="splash-star" aria-hidden="true">@include('partials.star')</div>

    <div class="vl l"></div>
    <div class="vl r"></div>

    <main id="home">
        @include('partials.menu')

        <h1 class="headline"><em>Lifelong</em> <span class="st">@include('partials.star')</span> <span
                class="g">Learner.</span></h1>
        <p class="sub" data-i18n="profile.intro">{{ $profile['intro'] }}</p>

        <div class="stackWrap">
            <div class="stack open">
                @foreach ([1, 2, 3, 4] as $n)
                    @php $homeImg = $findAsset('assets/home/home-' . $n, ['jpg', 'jpeg', 'png', 'webp']); @endphp
                    <div class="ph">
                        @if ($homeImg)
                            <img src="{{ asset($homeImg) }}?v={{ filemtime(public_path($homeImg)) }}" alt=""
                                loading="lazy">
                        @endif
                    </div>
                @endforeach
                <div class="fsh"></div>
                <div class="front" role="button" tabindex="0" aria-label="Open projects"></div><svg class="fo"
                    width="240" height="210" viewBox="0 0 240 210" aria-hidden="true">
                    <path
                        d="M14,0 H96 Q110,0 110,14 Q110,18 126,18 H214 Q240,18 240,44 V184 Q240,210 214,210 H26 Q0,210 0,184 V14 Q0,0 14,0 Z" />
                </svg>
            </div>
        </div>

        <div class="lab" data-i18n="ui.worked_with">{{ $ui['worked_with'] }}</div>
        <div class="marq">
            <div class="track" id="track">
                {{-- Daftar brand diulang 4x supaya marquee berjalan tanpa putus. Salinan ke-2 dst disembunyikan dari screen reader. --}}
                @for ($copy = 0; $copy < 4; $copy++)
                    <div class="grp" @if ($copy > 0) aria-hidden="true" @endif>
                        @foreach ($brands as $i => $b)
                            @php
                                $brandName = is_array($b) ? $b['name'] : $b;
                                $brandAbbr = is_array($b)
                                    ? $b['abbr'] ?? mb_substr($brandName, 0, 2)
                                    : mb_substr($brandName, 0, 2);
                                $brandUrl = is_array($b) ? $b['url'] ?? null : null;

                                $lightLogo = is_array($b) ? $findAsset($b['logo'] ?? null) : null;
                                $darkLogo = is_array($b) ? $findAsset($b['logo_dark'] ?? null) : null;
                                $tag = $brandUrl ? 'a' : 'div';
                            @endphp
                            <{{ $tag }} class="brand-item" title="{{ $brandName }}"
                                @if ($brandUrl) href="{{ $brandUrl }}" target="_blank" rel="noopener" aria-label="{{ $brandName }}" @if ($copy > 0) tabindex="-1" @endif
                                @endif>
                                <span class="brand-logo" aria-hidden="true">
                                    @if ($lightLogo || $darkLogo)
                                        @if ($lightLogo)
                                            <img class="logo-light"
                                                src="{{ asset($lightLogo) }}?v={{ filemtime(public_path($lightLogo)) }}"
                                                alt="{{ $brandName }}">
                                        @endif
                                        @if ($darkLogo)
                                            <img class="logo-dark"
                                                src="{{ asset($darkLogo) }}?v={{ filemtime(public_path($darkLogo)) }}"
                                                alt="{{ $brandName }}">
                                        @elseif ($lightLogo)
                                            <img class="logo-dark"
                                                src="{{ asset($lightLogo) }}?v={{ filemtime(public_path($lightLogo)) }}"
                                                alt="{{ $brandName }}">
                                        @endif
                                    @else
                                        {{ $brandAbbr }}
                                    @endif
                                </span>
                                </{{ $tag }}>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>

        <div class="loc"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8">
                <path d="M12 21s7-6.2 7-11a7 7 0 0 0-14 0c0 4.8 7 11 7 11z" />
                <circle cx="12" cy="10" r="2.5" />
            </svg><b>{{ $profile['city'] }}</b><span>/ {{ $profile['country'] }}</span></div>
    </main>

    @include('partials.projects')
    @include('partials.about')
@endsection
