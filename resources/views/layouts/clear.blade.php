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
<main class="main">
  @yield('content')

  @stack('modals')
  @include('components.scripts')
</main>
</body>
