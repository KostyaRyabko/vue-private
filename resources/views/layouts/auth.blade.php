<!doctype html>
<html lang="{{ App::getLocale() }}">
@include('components.head')
<body>
<div class="auth-screen">
    @yield('content')
</div>
<script src="{{ mix('assets/js/vendors.js') }}"></script>
<script src="{{ mix('assets/js/main.dist.js') }}"></script>
<script src="{{ mix('assets/js/vue-main.js') }}"></script>
<script>
  $(function() {
    $('form').on('submit', (e) => {
      e.preventDefault();
      localStorage.removeItem('currentUser');
      e.target.submit();
    })
  })
</script>
</body>
</html>
