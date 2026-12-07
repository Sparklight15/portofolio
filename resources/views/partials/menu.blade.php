<div class="menuWrap">
    <div class="hint"><span data-i18n="ui.hint">{{ $ui['hint'] }}</span><svg width="34" height="26"
            viewBox="0 0 34 26" fill="none" style="stroke:var(--accent)" stroke-width="1.6" stroke-linecap="round">
            <path d="M2 20C6 4 22 0 30 12" />
            <path d="M24 12l6 1 1-7" />
        </svg></div>
    <button class="menuBtn" id="menuBtn" aria-expanded="false">☰ {{ $ui['menu'] }}</button>
    <div class="menu" id="menu">
        <div class="mh">
            <div class="dots" id="dots"><i></i><i></i><i></i></div><button class="back" id="menuBack" hidden
                aria-label="{{ $ui['back'] }}" data-i18n-aria="ui.back">‹</button><span id="mtitle"></span>
        </div>
        <div class="sheet" id="vMain">
            <button class="item" data-go="projects"><svg viewBox="0 0 24 24">
                    <path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                </svg><span data-i18n="ui.project">{{ $ui['project'] }}</span></button>
            <button class="item" data-go="about"><svg viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="4" />
                    <path d="M4 21c0-4 3.5-7 8-7s8 3 8 7" />
                </svg><span data-i18n="ui.about">{{ $ui['about'] }}</span></button>
            <button class="item" id="toContact"><svg viewBox="0 0 24 24">
                    <path d="M21 3 3 10l7 3 3 7z" />
                    <path d="m10 13 11-10" />
                </svg><span data-i18n="ui.contact">{{ $ui['contact'] }}</span></button>
            <div class="trow"><span data-i18n="ui.theme">{{ $ui['theme'] }}</span>
                <div class="seg" id="theme"><button data-t="light" aria-label="Light mode">☀</button><button
                        data-t="dark" aria-label="Dark mode">☾</button></div>
            </div>
            <div class="trow"><span data-i18n="ui.language">{{ $ui['language'] }}</span>
                <div class="seg" id="lang"><a href="{{ route('lang', 'en') }}"
                        class="{{ $locale === 'en' ? 'on' : '' }}" hreflang="en" aria-label="English">EN</a><a
                        href="{{ route('lang', 'id') }}" class="{{ $locale === 'id' ? 'on' : '' }}" hreflang="id"
                        aria-label="Bahasa Indonesia">ID</a></div>
            </div>
        </div>
        <div class="sheet" id="vContact" hidden style="background:none;padding:0">
            <div class="grid" id="cgrid">
                @foreach ($contacts as $idx => $c)
                    <a class="tile" href="{{ $c['url'] ?? asset($profile['cv']) }}" target="_blank" rel="noopener">
                        <div class="mono">{{ $c['mono'] }}</div><span
                            data-i18n="contacts.{{ $idx }}.label">{{ $c['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
