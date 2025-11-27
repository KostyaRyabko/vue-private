<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional //EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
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

        font-family: 'AvenirNext LT Pro', sans-serif;
    "
>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <!--       background: #ecf0f1;  -->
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
          content:'';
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
        width: 800px;
        margin-top: 20px;
        height: 10px;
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

  <title>Bojler - Boilerplate With Hero</title>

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
    padding-right: 60px;
    font-family: 'AvenirNext LT Pro', sans-serif;
"
>

<!-- IMAGE TABLE START -->
<table class='w-100' style="max-width: 800px;">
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
            <img src="{{ asset('assets/images/logo.svg') }}" alt="" style="vertical-align: top; outline: 0; text-decoration: none; -ms-interpolation-mode: bicubic;" />
          </td>
          <td
            style="
              font-size: 16px;
              line-height: 23px;
              border-collapse: collapse;
              width: auto;
              padding-left: 0px;
              font-family: 'AvenirNext LT Pro', sans-serif;
              text-align: center;
              padding-top: 20px;
              padding-bottom: 20px;
              width: 355px;
          "
            align="center"
          >

            <h3 class='text-left' style="margin-bottom: 10px;">ORDERERKÄNNANDE</h3>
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

<table class='w-100' style="max-width: 800px;">
    <tr>
      <td
      class='w-50'
            style="
              font-size: 15px;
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
                font-size: 14px;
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
<table class='w-100 mt-5' style="max-width: 800px;">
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

<table class='w-100'  style="max-width: 800px;width: 800px;">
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
      <span> <b class='table-title'>Sekundär kontakt namn: </b><span style="font-family: DejaVu Sans;">{{ $orderDTO->getSecondaryName() }}</span></span>
      <br>
      <span> <b class='table-title'>Sekundär kontakt telefon: </b><span style="font-family: DejaVu Sans;">{{ $orderDTO->getSecondaryPhone() }}</span></span>
    </td>
  </tr>
</table>

<div class="divider"></div>

<!-- FOR COUPLE MATERIALS TABLES START -->
  @php
    $priceItem = 0;
  @endphp

  @if($countHyra && !$countClothes && !$countTransfers)
    <b style='font-size: 20px;'>Hyra:</b>

    <table border="0"
       cellpadding="0"
       cellspacing="0"
       style="margin-top: 15px;max-width: 800px;width: 800px;"
      >
        <tr>
          <th class='text-left p-horiz' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0; width: 20%">Art.nr</th>
          <th class='text-left p-horiz' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0; width: 20%">{{ __('checkout.table.name') }}</th>
          <th class='text-left p-horiz' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0; width: 10%">{{ __('checkout.table.quantity') }}</th>
          <th class='text-left p-horiz' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0; width: 10%">{{ __('checkout.table.unit') }}</th>
          <th class='text-left p-horiz' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0; width: 10%">Rabatt %</th>
          <th class='text-left p-horiz' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0; width: 10%">{{ __('checkout.table.price') }}</th>
          <th class='text-left p-horiz' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0; width: 10%">{{ __('checkout.table.totalPrice') }}</th>
        </tr>
        @php
          $localPrice = 0;
        @endphp
        @foreach($cart as $cartItem)
        @if($cartItem->options->type !== \App\Models\Product::MATERIAL_TYPE)
  {{--      Table--}}
          @php
            $singlePrice = $cartItem->price * (1 - ($cartItem->discountRate / 100));
            $subtotal = $cartItem->subtotal;
            $priceItem += $subtotal;
            $localPrice += $subtotal;
          @endphp
          <tr>
            <td style='padding-top: 10px'>{{ $cartItem->options['article_number'] }}</td>
            <td style='padding-top: 10px'>{{ $cartItem->name }}</td>
            <td style='padding-top: 10px'>{{ $cartItem->qty }}</td>
            <td style='padding-top: 10px'>{{ $cartItem->options['unit'] }}</td>
            <<td style='padding-top: 10px'>{{ $cartItem->discountRate }}</td>
            <td style='padding-top: 10px'>@money($singlePrice)</td>
            <td style='padding-top: 10px'>@money($subtotal)</td>
          </tr>
          @endif
    @endforeach
    </table>
    <div style="font-size: 18px;margin-top: 25px;text-align:right;font-weight: 700; max-width: 800px;width: 800px;padding-right: 140px;margin-right: 40px;"><div style="margin-right: 100px;">{{ __('customer.rent_amount') }}: @money($localPrice)</div>        </div>
  @endif

<div class="divider"></div>

  @if($countMaterial && !$countClothes && !$countTransfers)
    <b style='font-size: 20px;'>Material:</b>
    <table border="0"
           cellpadding="0"
           cellspacing="0"
           style="margin-top: 15px;max-width: 800px;width: 800px;padding-right: 40px;margin-right: 40px;"
    >
      <tr>
        <th class='text-left p-horiz' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0; width: 20%">Art.nr</th>
        <th class='text-left p-horiz' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0; width: 20%">{{ __('checkout.table.name') }}</th>
        <th class='text-left p-horiz' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0; width: 10%">{{ __('checkout.table.quantity') }}</th>
        <th class='text-left p-horiz' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0; width: 10%">{{ __('checkout.table.unit') }}</th>
        <th class='text-left p-horiz' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0; width: 10%">Rabatt %</th>
        <th class='text-left p-horiz' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0; width: 10%">{{ __('checkout.table.price') }}</th>
        <th class='text-left p-horiz' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0; width: 10%">{{ __('checkout.table.totalPrice') }}</th>
      </tr>
      @php
        $localPrice = 0;
      @endphp
      @foreach($cart as $cartItem)
        @if($cartItem->options->type === \App\Models\Product::MATERIAL_TYPE)
          {{--      Table--}}
          @php
            $singlePrice = $cartItem->price * (1 - ($cartItem->discountRate / 100));
            $subtotal = $cartItem->subtotal;
            $priceItem += $subtotal;
            $localPrice += $subtotal;

          @endphp
          <tr>
            <td style='padding-top: 10px; width: 20%'>{{ $cartItem->options['article_number'] }}</td>
            <td style='padding-top: 10px; width: 20%'>{{ $cartItem->name }}</td>
            <td style='padding-top: 10px; width: 10%'>{{ $cartItem->qty }}</td>
            <td style='padding-top: 10px; width: 10%'>{{ $cartItem->options['unit'] }}</td>
            <td style='padding-top: 10px'>{{ $cartItem->discountRate }}</td>
            <td style='padding-top: 10px'>@money($singlePrice)</td>
            <td style='padding-top: 10px'>@money($subtotal)</td>
          </tr>
          @endif
    @endforeach
    </table>
    <div style="font-size: 18px;margin-top: 25px;text-align:right;font-weight: 700; max-width: 800px;width: 800px;padding-right: 140px;margin-right: 40px;"><div style="margin-right: 100px;">{{ __('customer.material_amount')  }}: @money($localPrice)</div>        </div>
  @endif

@if($countClothes)
  <div class="divider"></div>
  <b style='font-size: 20px;'>Kläder:</b>
  <table border="0"
         cellpadding="0"
         cellspacing="0"
         style="margin-top: 15px;max-width: 800px;width: 800px;padding-right: 40px;margin-right: 40px;"
  >
    <tr>
      <th class='text-left p-horiz' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0; width: 20%">Art.nr</th>
      <th class='text-left p-horiz' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0; width: 20%">{{ __('checkout.table.name') }}</th>
      <th class='text-left p-horiz' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0; width: 10%">{{ __('checkout.table.quantity') }}</th>
      <th class='text-left p-horiz' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0; width: 10%">{{ __('checkout.table.unit') }}</th>
      <th class='text-left p-horiz' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0; width: 10%">Rabatt %</th>
      <th class='text-left p-horiz' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0; width: 10%">{{ __('checkout.table.price') }}</th>
      <th class='text-left p-horiz' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0; width: 10%">{{ __('checkout.table.totalPrice') }}</th>
    </tr>
    @php
      $localPrice = 0;
    @endphp
    @foreach($cart as $cartItem)
      @if($cartItem->options->type === \App\Models\Product::CLOTHES_TYPE)
        {{--      Table--}}
        @php
//          $singlePrice = isset($convertedDto[$cartItem->id]['price']) ? $convertedDto[$cartItem->id]['price'] : $cartItem->subtotal;
          $singlePrice = $cartItem->price * (1 - ($cartItem->discountRate / 100));
          $subtotal = $cartItem->subtotal;
          $priceItem += $subtotal;
          $localPrice += $subtotal;
          $customer = '';
          $customer = $cartItem->options->contact_name ?? '';
        @endphp
        <tr>
          <td style='padding-top: 10px; width: 20%'>{{ $cartItem->options['article_number'] }}</td>
          <td style='padding-top: 10px; width: 20%'>
            {{ $cartItem->name }}
            {!! !empty($customer) ? '<br><span style="font-size: 12px; color: #b5d2c2;">' . $customer . '</span>' : '' !!}
            </pre>
          </td>
          <td style='padding-top: 10px; width: 10%'>{{ $cartItem->qty }}</td>
          <td style='padding-top: 10px; width: 10%'>{{ $cartItem->options['unit'] }}</td>
          <td style='padding-top: 10px'>{{ $cartItem->discountRate }}</td>
          <td style='padding-top: 10px'>@money($singlePrice)</td>
          <td style='padding-top: 10px'>@money($subtotal)</td>
        </tr>
      @endif
    @endforeach
  </table>
  <div style="font-size: 18px;margin-top: 25px;text-align:right;font-weight: 700; max-width: 800px;width: 800px;padding-right: 140px;margin-right: 40px;"><div style="margin-right: 100px;">{{ __('customer.clothes_amount')  }}: @money($localPrice)</div>        </div>
@endif

@if($countTransfers)
  <div class="divider"></div>
  <b style='font-size: 20px;'>Transfers:</b>
  <table border="0"
         cellpadding="0"
         cellspacing="0"
         style="margin-top: 15px;max-width: 800px;width: 800px;padding-right: 40px;margin-right: 40px;"
  >
    <tr>
      <th class='text-left p-horiz' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0; width: 20%">Art.nr</th>
      <th class='text-left p-horiz' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0; width: 20%">{{ __('checkout.table.name') }}</th>
      <th class='text-left p-horiz' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0; width: 10%">{{ __('checkout.table.quantity') }}</th>
      <th class='text-left p-horiz' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0; width: 10%">{{ __('checkout.table.unit') }}</th>
      <th class='text-left p-horiz' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0; width: 10%">Rabatt %</th>
      <th class='text-left p-horiz' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0; width: 10%">{{ __('checkout.table.price') }}</th>
      <th class='text-left p-horiz' style="border-bottom: 1px solid; border-top: 1px solid;padding: 20px 0; width: 10%">{{ __('checkout.table.totalPrice') }}</th>
    </tr>
    @php
      $localPrice = 0;
    @endphp
    @foreach($cart as $cartItem)
      @if($cartItem->options->type === \App\Models\Product::TRANSFERS_TYPE)
        {{--      Table--}}
        @php
          $singlePrice = $cartItem->price * (1 - ($cartItem->discountRate / 100));
          $subtotal = $cartItem->subtotal;
          $priceItem += $subtotal;
          $localPrice += $subtotal;

        @endphp
        <tr>
          <td style='padding-top: 10px; width: 20%'>{{ $cartItem->options['article_number'] }}</td>
          <td style='padding-top: 10px; width: 20%'>{{ $cartItem->name }}</td>
          <td style='padding-top: 10px; width: 10%'>{{ $cartItem->qty }}</td>
          <td style='padding-top: 10px; width: 10%'>{{ $cartItem->options['unit'] }}</td>
          <td style='padding-top: 10px'>{{ $cartItem->discountRate }}</td>
          <td style='padding-top: 10px'>@money($singlePrice)</td>
          <td style='padding-top: 10px'>@money($subtotal)</td>
        </tr>
      @endif
    @endforeach
  </table>
  <div style="font-size: 18px;margin-top: 25px;text-align:right;font-weight: 700; max-width: 800px;width: 800px;padding-right: 140px;margin-right: 40px;"><div style="margin-right: 100px;">{{ __('customer.transfers_amount')  }}: @money($localPrice)</div>        </div>
@endif

<div class="divider"></div>

<!-- FOOTER  -->

<table border="0"
            cellpadding="0"
            cellspacing="0"
           style="margin-top: 15px;max-width: 800px;width: 800px;padding-bottom: 150px"
            >
              <tr>
                <td style="
                      border-top: 1px solid;
                      border-bottom: 1px solid;
                      border-right: 1px solid;
                      padding: 20px 0;
                    "
                    width="45%"
                >
                Glöm inte bort att alla gränser är osynliga, förutom för den som har målat upp dem.<br></td>
                <td colspan="3"
                    style="
                      border-top: 1px solid;
                      border-bottom: 1px solid;
                      padding-top: 20px;
                      padding-bottom: 20px;
                      text-align: center;
                      font-size: 18px;
                    width: 350px;
                    padding-left: 10px;
                    padding-right: 10px;
                    "
                >
                  <b>Summa netto SEK:</b> @money($priceItem)
                </td>
              </tr>
            </table>


<div class="footer">
  <table class='w-100' border="0" cellpadding="0" cellspacing="0" style="margin-top: 15px;max-width: 800px;width: 800px;">
            <tbody><tr>
              <td style="width:20%;">
                <table>
                  <tbody><tr height="20">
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
                  </tbody></table>
              </td>
              <td style="width:40%;">
                <table>
                    <tbody><tr height="20"  class='f-12'>
                      <td><b>Org. nummer:</b> </td>
                      <td>559137-7030</td>
                    </tr>
                    <tr height="20"  class='f-12'>
                      <td><b>Momsregistreringsnr:</b> </td>
                      <td>SE559137703001</td>
                    </tr>
                      <tr height="20"  class='f-12'>
                        <td><b>E-post:</b> </td>
                        <td>info@cotsverige.se</td>
                      </tr>
                      </tbody></table>

                  </td>
                  <td style="width:40%;">

                    <table>

                      <tbody><tr height="20" class='f-12'>
                        <td> <b>Bank:</b> </td>
                        <td>SEB</td>
                      </tr>

                      <tr height="20"  class='f-12'>
                        <td><b style="font-size: 12px">BankGiro:</b></td>
                        <td><b style="font-size: 12px">103-6219</b></td>
                      </tr>

                  <tr height="20"  class='f-12'>
                    <td><b>IBAN:</b></td>
                    <td>SE1250000000053981095340</td>
                  </tr>
                </tbody></table>
            </td>
          </tr>
          </tbody></table>

</div>

</body>
</html>
