<!DOCTYPE html>
<html lang="fa" dir="rtl" data-bs-theme="dark">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AdminLTE v4 | Starter')</title>

    <!-- OverlayScrollbars -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css"
        crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        crossorigin="anonymous">
    <!-- AdminLTE RTL CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta3/dist/css/adminlte.rtl.min.css"
        crossorigin="anonymous">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body
    class="{{ request()->routeIs('login', 'password.*') ? 'login-page bg-body-secondary' : 'layout-fixed sidebar-expand-lg bg-body-tertiary' }}">

    @if (request()->routeIs('login', 'password.*'))
        {{-- login page with dashboard parts --}}
        @yield('content')
    @else
        {{-- ساختار کامل داشبورد با Wrapper اصلی --}}
        <div class="app-wrapper">

            {{-- 1. هدر --}}
            @include('partials.header')

            {{-- 2. سایدبار --}}
            @include('partials.sidebar')

            {{-- 3. محتوای اصلی --}}
            <main class="app-main">
                @yield('content')
            </main>

            {{-- 4. فوتر --}}
            @include('partials.footer')

        </div>
    @endif

    <!-- اسکریپت‌ها -->
    <!-- ۱. اسکریپت OverlayScrollbars -->
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js"
        crossorigin="anonymous"></script>

    <!-- ۲. اسکریپت Popper و Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>

    <!-- ۳. اسکریپت اصلی AdminLTE که دکمه‌ها و سایدبار رو کنترل میکنه -->
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta3/dist/js/adminlte.min.js" crossorigin="anonymous">
    </script>

</body>

</html>
