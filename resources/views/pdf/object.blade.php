@extends('layouts.pdf')

@section('title', $objectInfo['object']['name'])
@section('subtitle', ($objectInfo['object']['city'] ?? null) . ' ' . ($objectInfo['object']['address'] ?? null))

@section('content')
  @if ($countHyra > 0)
    <div style="margin-bottom: 24px">
      <table class="w-100">
        <tr>
          <td style="width: 25%">
            <h2>{{ __('customer.rent') }}</h2>
          </td>
          <td style="width: 75%" class="text-right">
            {{ __('order.amount_rents') }} : {{  array_reduce($objectInfo['formatted']->toArray(), function ($acc, $item) {
                        if ($item['type'] != 'material') {
                            $acc += (int)($item['saldo'] ?? 1);
                        }
                        return $acc;
                    }) }}
          </td>
        </tr>
      </table>

      <table class="w-100 table">
        <thead>
        <tr>
          <th>{{ __('customer.product') }}</th>
          <th>{{ __('customer.your_price') }}</th>
          <th>{{ __('customer.days') }}</th>
          <th>{{ __('customer.amount') }}</th>
          <th>{{ __('customer.start_date') }}</th>
          <th>{{ __('customer.end_date') }}</th>
        </tr>
        </thead>
        <tbody>
        @foreach($objectInfo['formatted'] as $invoice)
          @continue($invoice['type'] == 'material')
          <tr>
            <td>
              {{ $invoice['product'] }}
              @if($invoice['free_text'])
                <br><small><i>{!! nl2br(e($invoice['free_text'])) !!}</i></small>
              @endif
            </td>
            <td data-sort-value="{{ $invoice['priceADay'] }}">
              @money($invoice['priceADay']) kr
            </td>
            <td>{{ $invoice['days'] ? $invoice['days'] : '-' }}</td>
            <td>{{ (int)($invoice['saldo'] ?? 1) }}</td>
            <td>
              @if(isset($invoice['start']))
                {{ $invoice['start'] }}
              @endif
            </td>
            <td>
              @if(isset($invoice['end']))
                {{ $invoice['end'] }}
              @endif
            </td>
          </tr>
        @endforeach
        @if(isset($objectInfo['insurance']) && !empty($objectInfo['insurance']) && intval($objectInfo['insurance']['price']) > 0)
          <tr>
            <td>{{ $objectInfo['insurance']['product'] }}</td>
            <td>@money($objectInfo['insurance']['priceADay']) <small>kr</small></td>
            <td>1</td>
            <td></td>
          </tr>
        @endif
        </tbody>
      </table>

      <div style="margin-top: 16px" class="text-right">
        {{ __('customer.rent_amount') }}:
        <strong>@money($sumHyra) <small>kr</small></strong>
      </div>
    </div>
  @endif

  @if($countMaterial > 0)
    <div style="margin-bottom: 24px">
      <table class="w-100">
        <tr>
          <td style="width: 25%">
            <h2>{{ __('customer.material') }}</h2>
          </td>
          <td style="width: 75%" class="text-right">
            {{ __('customer.amount') }} : {{  array_reduce($objectInfo['formatted']->toArray(), function ($acc, $item) {
                     if ($item['type'] == 'material') {
                         $acc += (int)($item['saldo'] ?? 1);
                     }
                     return $acc;
                 }) }}
          </td>
        </tr>
      </table>

      <table class="table w-100">
        <thead>
        <tr>
          <th>{{ __('customer.product') }}</th>
          <th>{{ __('customer.your_price') }}</th>
          <th>{{ __('customer.amount') }}</th>
          <th>{{ __('customer.period') }}</th>
        </tr>
        </thead>
        <tbody>
        @foreach($objectInfo['formatted'] as $invoice)
          @continue($invoice['type'] != 'material')
          <tr>
            <td>
              {{ $invoice['product'] }}
              @if($invoice['free_text'])
                <br><small><i>{!! nl2br(e($invoice['free_text'])) !!}</i></small>
              @endif
            </td>
            <td data-sort-value="{{ $invoice['priceADay'] }}">@money($invoice['priceADay']) kr</td>
            <td>{{ (int)$invoice['saldo'] }}</td>
            <td>
              {{$invoice['data']['created']}}
            </td>
          </tr>
        @endforeach
        </tbody>
      </table>

      <div style="margin-top: 16px" class="text-right">
        {{ __('customer.material_amount') }}:
        <strong>@money($sumMaterial) <small>kr</small></strong>
      </div>

      @if ($countMaterial > 0 && $countHyra > 0)
        <div style="margin-top: 16px; font-size: 18px" class="text-right">
          {{ __('customer.total_amount') }}:
          <span class="pl-3" style="white-space: nowrap;font-size: 18px"><strong>@money($sumMaterial+$sumHyra) </strong><small>kr</small></span>
        </div>
      @endif
    </div>
  @endif
@endsection
