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
    @include('components.header', ['oofNavBar' => $oofNavBar])
    <div class="main-content flex-column statistic">
      @yield('content')
    </div>
    @include('components.footer')
  </main>
  <script src="{{ mix('assets/js/vendors.js') }}"></script>
  <script src="{{ mix('assets/js/main.dist.js') }}"></script>
  <script>
    function toggleNavDisplay() {
      const nav = document.querySelector('.nav');

      if (!nav) return;

      if (window.innerWidth <= 768) {
        nav.style.display = '';
      } else {
        nav.style.display = 'none';
      }
    }

    toggleNavDisplay();

    window.addEventListener('resize', toggleNavDisplay);
  </script>

  @yield('scripts')
</body>

</html>
