<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ config('app.name', 'Laravel') }}</title>
  <meta name="theme-color" content="#4a6671">
  <meta name="apple-mobile-web-app-status-bar-style" content="#4a6671">

  <link rel="apple-touch-icon" sizes="192x192" href="{{ asset('assets/images/favicon/icon192x192.png') }}">
  <link rel="icon" type="image/png" sizes="25x25" href="{{ asset('assets/images/favicon/icon25x25.png') }}">
  <link rel="icon" type="image/png" sizes="37x37" href="{{ asset('assets/images/favicon/icon37x37.png') }}">
  <link rel="shortcut icon" href="{{ asset('assets/images/favicon/icon.ico') }}">

  {{-- Main font --}}
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=mulish:400,500,600" rel="stylesheet" />

  {{-- Font Awesome --}}
  <link rel="preload" href="{{ asset('assets/webfonts/FontAwesome/fa-light-300.woff2') }}" as="font" crossorigin="anonymous" />
  <link rel="preload" href="{{ asset('assets/webfonts/FontAwesome/fa-regular-400.woff2') }}" as="font" crossorigin="anonymous" />

  <link rel="stylesheet" href="{{ mix('assets/css/main.dist.css') }}">

  <meta name="description" content="Vi på COT Sverige sätter oss in i er verksamhet och skräddarsyr vår uthyrning och försäljning av förbrukningsmaterial utefter era specifika behov.">
  <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
  <link rel="canonical" href="https://cotsverige.se/">
  <meta property="og:locale" content="sv_SE">
  <meta property="og:type" content="website">
  <meta property="og:title" content="COT Sverige">
  <meta property="og:description" content="Vi på COT Sverige sätter oss in i er verksamhet och skräddarsyr vår uthyrning och försäljning av förbrukningsmaterial utefter era specifika behov.">
  <meta property="og:url" content="https://cotsverige.se/">
  <meta property="og:site_name" content="COT Sverige">
  <meta property="og:image" content="@yield('ogImage', asset('assets/images/favicon/icon_2560x1975_2.jpg'))">
  @if (str_contains(Request::path(), 'stats/sellers') || str_contains(Request::path(), 'stats/stock'))
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
  @endif

@if (strpos($_SERVER['SERVER_NAME'], 'cotsverige') !== false)
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
          new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
        j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
        'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
      })(window,document,'script','dataLayer','GTM-T854CK2');</script>
    <!-- End Google Tag Manager -->
@endif
{{--  <script src="https://js.pusher.com/7.0/pusher.min.js"></script>--}}
{{--  <script>--}}
{{--    var pusher = new Pusher('58eca4dc5f3005b4cb02', {cluster: 'eu'});--}}
{{--  </script>--}}
  @if(env('APP_ENV') == 'prod')
    <script src="//d2wy8f7a9ursnm.cloudfront.net/v7/bugsnag.min.js"></script>
    <script>Bugsnag.start({ apiKey: '5a0801d8d4cbe51afe8966b391ab38c0' })</script>
  @endif
</head>
