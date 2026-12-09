<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'WorkNest — Akun')</title>
    <script>
        try {
            if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                if (sessionStorage.getItem('wn_iris_pending')) {
                    document.documentElement.classList.add('wn-iris-entering', 'wn-curtain-active');
                    window.setTimeout(function () {
                        document.documentElement.classList.remove('wn-iris-entering', 'wn-curtain-active');
                    }, 1800);
                } else if (sessionStorage.getItem('wn_wipe_pending')) {
                    document.documentElement.classList.add('wn-wipe-entering', 'wn-curtain-active');
                    window.setTimeout(function () {
                        document.documentElement.classList.remove('wn-wipe-entering', 'wn-curtain-active');
                    }, 1800);
                }
            }
        } catch (e) {}
    </script>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    data-disable-lenis="true"
    class="min-h-dvh lg:h-dvh lg:overflow-hidden flex items-center justify-center p-4 sm:p-6 text-[#1E293B] selection:bg-[#0284C7]/15 selection:text-[#0284C7]"
>
    <x-page-curtains />
    <x-toast />

    <main class="wn-page-stage w-full max-w-5xl flex items-center justify-center min-h-0">
        @yield('content')
    </main>
</body>
</html>
