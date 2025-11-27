<!doctype html>
<html lang="{{ App::getLocale() }}">
@include('components.head')

<body class="is-loading">
<div class="preloader">
    <div class="loader" style="opacity: 0.9">
        <div></div>
        <div></div>
    </div>
</div>
<main class="main vue-main">
    <div class="menu-toggle-button">
        <a href="#" class="menu-toggle button is-faint-weak is-head-button ml-1 header-controls-item d-inline-block"><img src="/assets/images/heroicons/outline/bars-3.svg" class="heroicon-align-vertical" alt=""></a>
    </div>

    @include('components.navbar', ['isMobileView' => true])

    @yield('content')

    @stack('modals')
    @include('components.scripts')
</main>
</body>
