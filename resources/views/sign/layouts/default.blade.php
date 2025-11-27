<!doctype html>
<html lang="{{ App::getLocale() }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title') - {{ config('app.name', 'Laravel') }}</title>
  <meta name="theme-color" content="#4a6671">
  <meta name="apple-mobile-web-app-status-bar-style" content="#4a6671">
  <link rel="apple-touch-icon" sizes="192x192" href="{{ asset('assets/images/favicon/icon192x192.png') }}">
  <link rel="icon" type="image/png" sizes="25x25" href="{{ asset('assets/images/favicon/icon25x25.png') }}">
  <link rel="icon" type="image/png" sizes="37x37" href="{{ asset('assets/images/favicon/icon37x37.png') }}">
  <link rel="shortcut icon" href="{{ asset('assets/images/favicon/icon.ico') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Mulish:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ mix('assets/css/sign.css') }}">
  <meta name="description" content="">
  <meta name="robots" content="noindex">
  @stack('head')
</head>
<body class="overflow-hidden">
<div id="preloader" class="preloader">
  <span class="loader"></span>
</div>
<main class="main">
  <div class="container-xl py-4">
    <div class="row justify-content-center">
      <div class="col-md-{{ $columns ?? '12' }}">
        <div class="mb-3 mb-xl-4 text-center">
          <div class="d-none d-xl-block logo">
            @include('sign.includes._cot-logo')
          </div>
        </div>
        @if ($message = Session::get('success'))
          <div class="alert alert-success">{{ $message }}</div>
        @endif
        @if ($message = Session::get('failed'))
          <div class="alert alert-danger">{{ $message }}</div>
        @endif
        @yield('content')
      </div>
    </div>
  </div>
</main>
<script src="{{ mix('assets/js/sign.js') }}"></script>
@stack('scripts')
<script>window.Alpine.start();</script>
</body>
</html>
