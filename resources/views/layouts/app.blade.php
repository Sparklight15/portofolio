<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', $profile['title'])</title>
    <meta name="description" content="{{ $profile['intro'] }}">
    <script>
        (function() {
            var t = null;
            try {
                t = localStorage.getItem('theme')
            } catch (e) {}
            if (!t) t = matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            document.documentElement.dataset.theme = t;
        })()
    </script>
    <script>
        /*
         * Splash tampil sekali per sesi tab, hanya saat masuk ke halaman utama.
         * - Kalau URL berisi hash halaman dalam (#projects, #about, #project-N), splash dilewati
         *   dan transisi dimatikan sementara supaya halaman langsung muncul di posisi terakhir.
         * - Tambahkan ?splash di URL untuk memaksa splash tampil (berguna saat develop).
         */
        (function() {
            try {
                var root = document.documentElement;
                var deep = /^#(projects|about|project-\d+)$/.test(location.hash);
                if (deep) root.classList.add('no-anim');

                var reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
                var seen = null;
                try {
                    seen = sessionStorage.getItem('splashSeen');
                } catch (e) {}
                var force = location.search.indexOf('splash') > -1;

                if (!reduce && !deep && (force || !seen)) root.classList.add('splash-on');
            } catch (e) {}
        })()
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;1,500;1,600&family=Caveat:wght@600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
</head>

<body>
    @yield('content')
    @isset($i18n)
        <script id="i18n-data" type="application/json">@json($i18n)</script>
    @endisset
    @isset($projects)
        <script id="projects-data" type="application/json">@json($projects)</script>
    @endisset
    <script src="{{ asset('js/main.js') }}?v={{ filemtime(public_path('js/main.js')) }}"></script>
</body>

</html>
