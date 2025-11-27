<!doctype html>
<html lang="{{ App::getLocale() }}">
@include('components.head')
<body>
  {{-- <!-- @yield('content') --> --}}
  <div class="IE-error-page">
    <div>
      <div>Microsoft stödjer inte Internet Explorer.</div>
      <div>Använd istället Edge, Chrome, Firefox, Safari, Opera eller annan webbläsare.</div>
    </div>
  </div>
    
  <style>
    .IE-error-page {
      background: #f7fafc;
      color: rgba(160, 174, 192, 1);
      display: flex;
      height: 100vh;
      justify-content: center;
      align-items: center;
    }
  </style>
</html>
