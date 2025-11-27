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
  @if (strpos($_SERVER['SERVER_NAME'], 'cotsverige') !== false)
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-T854CK2"
                      height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
  @endif
  <main class="main">
    @include('components.header')
    <div class="main-content flex-column">
      @if ($message = Session::get('success'))
      <div class="wrapper">
        <div class="row">
          <div class="col-12">
            <div class="message is-success">{{ __($message) }}</div>
          </div>
        </div>
      </div>
      @endif
      @yield('content')
    </div>
    @include('components.footer')
  </main>
  @stack('modals')

  @include('components.scripts')

  <script>
    // TODO for testing, it needs to set in shipping-logic.js file
    var currentDate = moment('{{ (string) now() }}');
  </script>

</body>

</html>
