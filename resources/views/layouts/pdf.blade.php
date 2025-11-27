<!DOCTYPE html>
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <!--       background: #ecf0f1;  -->
  <link rel="preload" href="{{ public_path('/assets/webfonts/AvenirNextLTPro/AvenirNextLTPro-Medium.woff') }}" as="font" crossorigin="anonymous">
  <link rel="preload" href="{{ public_path('/assets/webfonts/AvenirNextLTPro/AvenirNextLTPro-Demi.woff') }}" as="font" crossorigin="anonymous">
  <link rel="stylesheet" href="{{ public_path('/assets/css/pdf.css') }}" type="text/css">

  <title>Bojler - Boilerplate With Hero</title>
</head>
<body>

<!-- IMAGE TABLE START -->
<table class='w-100 header-table'>
  <tr>
    <td class="header-left">
      <img src="{{ public_path('/assets/images/logo.svg') }}" alt=""
           style="vertical-align: top; outline: 0; text-decoration: none; -ms-interpolation-mode: bicubic;"/>
    </td>
    <td class="header-right">
      @hasSection('title')
        <span class="title">@yield('title')</span>
      @endif
      @hasSection('subtitle')
        <span class="subtitle">@yield('subtitle')</span>
      @endif
    </td>
  </tr>
</table>
<!-- IMAGE TABLE END -->

@yield('content')

</body>
</html>
