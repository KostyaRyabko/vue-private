<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional //EN"
  "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html
  xmlns="http://www.w3.org/1999/xhtml"
  xmlns:o="urn:schemas-microsoft-com:office:office"
  xmlns:v="urn:schemas-microsoft-com:vml"
  style="
        -webkit-text-size-adjust: 100%;
        -ms-text-size-adjust: 100%;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        width: 100%;
        height: 100%;
        margin: 0;
        padding: 0;
        
    "
>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
  <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Bojler - Boilerplate With Hero</title>

  <link rel="preload" href="https://cotsverige.se/assets/webfonts/AvenirNextLTPro/AvenirNextLTPro-Medium.woff" as="font" crossorigin="anonymous">
  <link rel="preload" href="https://cotsverige.se/assets/webfonts/AvenirNextLTPro/AvenirNextLTPro-Demi.woff" as="font" crossorigin="anonymous">

  <style>

@font-face {
  font-family: 'AvenirNext LT Pro';
  src: url('../webfonts/AvenirNextLTPro/AvenirNextLTPro-Medium.woff') format('woff'),
    url('../webfonts/AvenirNextLTPro/AvenirNextLTPro-Medium.ttf') format('truetype');
  font-style: normal;
  font-weight: 400;
}

@font-face {
  font-family: 'AvenirNext LT Pro';
  src: url('../webfonts/AvenirNextLTPro/AvenirNextLTPro-Demi.woff') format('woff'),
    url('../webfonts/AvenirNextLTPro/AvenirNextLTPro-Demi.ttf') format('truetype');
  font-style: normal;
  font-weight: 500;
}

@font-face {
  font-family: 'AvenirNext LT Pro';
  src: url('../webfonts/AvenirNextLTPro/AvenirNextLTPro-Bold.woff') format('woff'),
    url('../webfonts/AvenirNextLTPro/AvenirNextLTPro-Bold.ttf') format('truetype');
  font-style: normal;
  font-weight: 600;
}

body {
  font-family: 'AvenirNext LT Pro', sans-serif;
}

    .title {
      font-size: 22px;
    }

    .text-left {
      text-align: left;
    }

    .text-right {
      text-align: right;
    }

    .text-center {
      text-align: center;
    }

    .border-bottom {
      position: relative;
    }

    .head-with-border {
      height: 50px;
    }

    .border-bottom:before {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      height: 2px;
      width: 100%;
      background: #212121;
    }

    .mt-5 {
      padding-top: 20px;
    }

    .mb-5 {
      padding-bottom: 20px;
    }

    .p10-vert {
      padding: 0 10px;
    }

    .p10-horiz {
      padding: 10px 0px;
    }

    .divider {
      width: 100%;
      padding: 20px 0;
    }

    .table-title {
      width: 170px;
      font-weight: 700;
    }

    .w-100 {
      width: 100%;
    }

    .w-50 {
      width: 50%;
    }

    .w-25 {
      width: 25%;
    }

    .f-20 {
      font-size: 20px;
    }

    .f-14 {
      font-size: 14px;
    }

    .f-12 {
      font-size: 12px;
    }

    .text-normal {
      font-weight: 400;
    }

    .footer {
      position: absolute;
      bottom: 0;
    }

    .title-space b {
      width: 100px;
    }
  </style>

</head>
<body
  style="
    -webkit-text-size-adjust: 100%;
    -ms-text-size-adjust: 100%;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
    width: 100%;
    height: 100%;
    margin: 0;
    padding: 0 20px;
    font-family: 'AvenirNext LT Pro', sans-serif;
"
>
<!-- IMAGE TABLE START -->
<table class='w-100'>
  <tr>
    <td
      class=" text-left"
      style="
                   font-size: 16px;
                   line-height: 23px;
                   border-collapse: collapse;
                   padding-right: 20px;
                   font-family: 'AvenirNext LT Pro', sans-serif;
                   text-align: left;

                 "
    >
      <img src="{{ asset('assets/images/logo.svg') }}" alt=""
           style="vertical-align: top; outline: 0; text-decoration: none; -ms-interpolation-mode: bicubic;"/>
    </td>
    <td
      style="
              font-size: 16px;
              line-height: 23px;
              border-collapse: collapse;
              width: auto;
              padding-left: 20px;
              font-family: 'AvenirNext LT Pro', sans-serif;
              text-align: center;
              padding-top: 20px;
              padding-bottom: 20px;
              width: 335px;
          "
      align="center"
    >
      <h3 class='text-left' style="margin-bottom: 10px;">RETURSEDEL ORDERERKÄNNANDE</h3>
      <table style="width: 100%; border-bottom: 1px solid; padding-bottom: 10px;">
        <tr>
          <th class='text-left w-25'>Order nr</th>
          <th class='text-left w-25'>Kund nr</th>
          <th class='text-left w-25'>Datum</th>
        </tr>
        <tr>
          <th class='text-left w-25 text-normal'>{{ $orderId }}</th>
          <th class='text-left w-25 text-normal'>{{ $customer->id }}</th>
          <th class='text-left w-25 text-normal'>{{ now()->format('Y-m-d') }}</th>
        </tr>
      </table>
    </td>
  </tr>
</table>
<!-- IMAGE TABLE END -->

<!-- DATE TABLE START -->
<table class='w-100'>
  <tr>
    <td
      class='w-50'
      style="
              font-size: 16px;
              line-height: 23px;
              border-collapse: collapse;
              text-align: left;
              padding-right: 20px;
              font-family: 'AvenirNext LT Pro', sans-serif;
          "
      align="left"
    >

      <b>Leveransadress</b> <br/>
      {{ $orderDTO->getAddress() }}<br/>
      {{ $orderDTO->getZip() }}<br/>
      {{ $orderDTO->getCity() }}

    </td>
    <td
      class='w-50'
      style="
                font-size: 16px;
                line-height: 23px;
                border-collapse: collapse;
                text-align: left;
                padding-left: 40px;
                font-family: 'AvenirNext LT Pro', sans-serif;
            "
      align="left"
    >
      <b>Fakturaadress</b> <br>
      {{ $customer->address ?? ''}}<br/>
      {{ $customer->zip ?? ''}}<br/>
      {{ $customer->city ?? '' }}
    </td>
  </tr>
</table>

<!-- DATE TABLE END -->

<!-- REFERENCE TABLE START -->
<table class='w-100 mt-5'>
  <tr>

    <td
      class='w-50'
      style="
          font-size: 16px;
          line-height: 23px;
          border-collapse: collapse;
          text-align: left;
          padding-right: 20px;
          font-family: 'AvenirNext LT Pro', sans-serif;
      "
      align="left"
    >

      <span> <b class='table-title'>Er referens: </b>  {{ $orderDTO->getContactName() }}</span>
      <br>
      <span> <b class='table-title'>Ert ordernr: </b> {{ $orderDTO->getObjectName() }}</span>

    </td>

    <td
      class='w-50'
      style="
            font-size: 16px;
            line-height: 23px;
            border-collapse: collapse;
            text-align: left;
            padding-left: 40px;
            font-family: 'AvenirNext LT Pro', sans-serif;
        "
      align="left"
    >
      <span> <b class='table-title'>Vår referens: </b>  {{ $customer->primary_contact }}</span>
      <br>
      <span> <b class='table-title'>Vårt ordernr: </b>  {{ $orderId }}</span>

    </td>
  </tr>
</table>

<table class='w-100'>
  <tr>
    <td
      class='w-50'
      style="
          font-size: 16px;
          line-height: 23px;
          border-collapse: collapse;
          text-align: left;
          padding-right: 20px;
          font-family: 'AvenirNext LT Pro', sans-serif;
      "
      align="left"
    >
      <span> <b class='table-title'>Leveransdatum: </b>  {{ $orderDTO->getDeliveryDate() }}</span>
      <br>
      <span> <b class='table-title'>Leveransvillkor: </b> {{ $orderDTO->getShippingName() }}</span>
      @if(!empty($orderDTO->getShippingTime()))
        <br>
        <span> <b class='table-title'>Tid: </b> {{ $orderDTO->getShippingTime() }}</span>
      @endif
    </td>
    <td
      class='w-50'
      style="
          font-size: 16px;
          line-height: 23px;
          border-collapse: collapse;
          text-align: left;
          padding-left: 40px;
          font-family: 'AvenirNext LT Pro', sans-serif;
      "
      align="left"
    >
      <span> <b class='table-title'>Sekundär kontakt namn: </b><span style="font-family: DejaVu Sans;"> {{ $orderDTO->getSecondaryName() }}</span></span>
      <br>
      <span> <b class='table-title'>Sekundär kontakt telefon: </b><span style="font-family: DejaVu Sans;">{{ $orderDTO->getSecondaryPhone() }}</span></span>
    </td>
  </tr>
</table>


<!-- GOODS TABLE START -->
<table border="0"
       cellpadding="0"
       cellspacing="0"
       width="100%"
       style="margin-top: 50px;"
>
  <tr>
    <th class='text-left' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0;">Kod</th>
    <th class='text-left' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0;">Namn</th>
    <th class='text-left' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0;">Antal</th>
  </tr>
  @if(isset($cart->first()->options->products['tools']))
    @foreach($cart->first()->options->products['tools'] as $item)
      <tr>
        <td style='padding-top: 10px'>{{ $item['code'] }}</td>
        <td style='padding-top: 10px'>{{ $item['name'] }}</td>
        <td style='padding-top: 10px'>1</td>
      </tr>
    @endforeach
  @endif
  @if(isset($cart->first()->options->products['loan']))
    @foreach($cart->first()->options->products['loan'] as $item)
      <tr>
        <td style='padding-top: 10px'>{{ $item['code'] }}</td>
        <td style='padding-top: 10px'>{{ $item['name'] }}</td>
        <td style='padding-top: 10px'>{{ $item['amount'] }}</td>
      </tr>
    @endforeach
  @endif
</table>

<!-- GOODS TABLE END -->

<!-- FOOTER  -->

<div class="footer">
  <table class='w-100' style='margin-top: 80px' border="0" cellpadding="0" cellspacing="0">
    <tbody>
    <tr>
      <td style="width:20%;">
        <table>
          <tbody>
          <tr height="20">
            <td style="font-weight: bold">COT Sverige AB</td>
          </tr>
          <tr height="20">
            <td>Galgbacksvägen 2B</td>
          </tr>
          <tr height="20">
            <td>18630 Vallentuna</td>
          </tr>
          <tr height="20">
            <td><b>Innehar F-skatt</b></td>
          </tr>
          </tbody>
        </table>
      </td>
      <td style="width:40%;">
        <table>
          <tbody>
          <tr height="20" class='f-12'>
            <td><b>Org. nummer:</b></td>
            <td>559137-7030</td>
          </tr>
          <tr height="20" class='f-12'>
            <td><b>Momsregistreringsnr:</b></td>
            <td>SE559137703001</td>
          </tr>
          <tr height="20" class='f-12'>
            <td><b>E-post:</b></td>
            <td>info@cotsverige.se</td>
          </tr>
          </tbody>
        </table>

      </td>
      <td style="width:40%;">

        <table>

          <tbody>
          <tr height="20" class='f-12'>
            <td><b>Bank:</b></td>
            <td>SEB</td>
          </tr>

          <tr height="20" class='f-12'>
            <td><b style="font-size: 12px">BankGiro:</b></td>
            <td><b style="font-size: 12px">103-6219</b></td>
          </tr>

          <tr height="20" class='f-12'>
            <td><b>IBAN:</b></td>
            <td>SE1250000000053981095340</td>
          </tr>
          </tbody>
        </table>

      </td>
    </tr>
    </tbody>
  </table>

</div>

</table>
</td>
</tr>
</table>
</body>
</html>
