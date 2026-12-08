<!DOCTYPE html>
<html lang="fa" dir="rtl" data-bs-theme="dark" data-theme="dark">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        (() => {
            const savedTheme = localStorage.getItem('theme');
            const theme = savedTheme === 'light' ? 'light' : 'dark';

            document.documentElement.setAttribute('data-bs-theme', theme);
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>

    <title>@yield('title', 'AdminLTE v4 | Starter')</title>

    {{-- script bootstrap bundles --}}
    <!-- OverlayScrollbars -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css"
        crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        crossorigin="anonymous">
    <!-- AdminLTE RTL CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta3/dist/css/adminlte.rtl.min.css"
        crossorigin="anonymous">


    @vite(['resources/css/app.css'])

    @stack('styles')



    <style>
        html,
        body {
            width: 100%;
            margin: 0;
        }

        .app-wrapper {
            width: 100%;
            max-width: none;
            margin: 0;
        }
    </style>


</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

    <div class="app-wrapper">
        @include('layouts.admin.partials.header')

        @include('layouts.admin.partials.sidebar')

        <main class="app-main">
            <div class="app-content">
                @yield('content')
            </div>
        </main>


        @include('layouts.admin.partials.footer')
    </div>
    <!-- 1. Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
    </script>

    <script>
        (() => {
            const root = document.documentElement;
            const themeButtons = document.querySelectorAll('[data-bs-theme-value]');
            const themeIcons = document.querySelectorAll('[data-lte-theme-icon]');

            function applyTheme(theme) {
                root.setAttribute('data-bs-theme', theme);
                root.setAttribute('data-theme', theme);
                localStorage.setItem('theme', theme);

                themeButtons.forEach((button) => {
                    const isActive = button.dataset.bsThemeValue === theme;

                    button.classList.toggle('active', isActive);
                    button.setAttribute('aria-pressed', String(isActive));

                    const checkIcon = button.querySelector('.bi-check-lg');
                    checkIcon?.classList.toggle('d-none', !isActive);
                });

                themeIcons.forEach((icon) => {
                    icon.classList.toggle('d-none', icon.dataset.lteThemeIcon !== theme);
                });
            }

            themeButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    applyTheme(button.dataset.bsThemeValue);
                });
            });

            applyTheme(root.getAttribute('data-bs-theme') || 'dark');
        })();
    </script>

    <!-- 2. OverlayScrollbars JS -->
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js"
        crossorigin="anonymous"></script>

    <!-- 3. AdminLTE v4 JS -->
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta3/dist/js/adminlte.min.js" crossorigin="anonymous">
    </script>

    {{-- 4. Sweet Alert2 CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @vite(['resources/js/app.js'])

    @stack('scripts')
</body>

</html>
