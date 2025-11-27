<!doctype html>
<html lang="{{ App::getLocale() }}">
@include('components.head')

<body class="is-loading">
  <div class="preloader">
    <div class="loader"  style="opacity: 0.9">
      <div></div>
      <div></div>
    </div>
  </div>
  <main class="main">
    <div style="display: none;">
    @include('components.header', ['oofNavBar' => $oofNavBar])
    </div>
    <div class="main-content flex-column statistic">
      @yield('content')
    </div>
    @include('components.footer')
  </main>
  <script src="{{ mix('assets/js/vendors.js') }}"></script>
  <script src="{{ mix('assets/js/main.dist.js') }}"></script>
  <script>
    document.querySelector('.nav').style.display = 'none';
  </script>

  @yield('scripts')
</body>

</html>
