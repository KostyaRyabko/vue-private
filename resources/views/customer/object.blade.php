@extends('layouts.app')

@section('content')
  <div class="wrapper">
    <div class="box">
      <div class="row">
        @error('failed')
        <div class="col-12">
          <div class="message is-critic">{{ __('message.failed.'.$message) }}</div>
        </div>
        @enderror
        @if(isset($objectInfo['object']))
          <div class="col-12">
            <div class="d-flex justify-content-between">
              <div>
                <h1 class="mb-0" style="font-size:1.625rem;">{{ $objectInfo['object']['name'] ?? '-' }}</h1>
                <p>{{ $objectInfo['object']['city'] ?? '' . ' ' . $objectInfo['object']['address'] ?? '' }}</p>
              </div>
              <a href="{{ route(
                  locale() . '.customer-export-object',
                  array_merge(Request::query(), ['id' => $objectInfo['object']['id']])
                ) }}"
                class="button is-faint-weak is-icon-small header-controls-item ml-1 d-md-inline-block"
              >
                <i class="far fa-download fz-14"></i>
              </a>
            </div>
          </div>
        @endif
        <div class="col-12 d-md-flex justify-content-between font">
          <form method="get" class="d-lg-flex align-items-center">
            <div class="form-field mb-lg-0 mr-md-4" data-icon="&#xf073">
              <input
                type="text"
                class="form-input  datepicker"
                data-format="Y-m-d"
                name="date_from"
                value="{{ $dateFrom }}"
                aria-label="{{ __('customer.from') }}"
                placeholder="{{ __('customer.from') }}"
              >
            </div>
            <div class="form-field mb-lg-0 mr-md-4" data-icon="&#xf073">
              <input
                type="text"
                class="form-input datepicker"
                data-format="Y-m-d"
                name="date_to"
                value="{{ $dateTo }}"
                aria-label="{{ __('customer.to') }}"
                placeholder="{{ __('customer.to') }}"
              >
            </div>
            <button class="button is-secondary" style="min-width: 180px;">{{ __('customer.search') }}</button>
          </form>

          <div class="mt-3 mt-lg-0">
            @if(isset($closedDate) && !empty($closedDate))
              <a href="{{ route(locale() . '.customer-object-unarchive', $objectInfo['object']['id']) }}"
                 class="button unarchive-object-button is-accent"
                 style="min-width: 180px;"
                 data-url="{{ route(locale() . '.customer-object-unarchive', $objectInfo['object']['id']) }}"
              >
                {{ __('customer.objects.table-col.tooltip_unarchive') }}
              </a>
            @else
              <a href="{{ route(locale() . '.object-move-tools', $objectInfo['object']['id']) }}"
                 class="button is-primary"
                 style="min-width: 180px;"
              >
                {{ __('customer.move.tool_move') }}
              </a>
            @endif

          </div>
        </div>

        <div class="col-12 d-flex justify-content-md-end justify-content-sm-start mt-4 mr-4" style="font-size: 16px; width: 100%;"> {{__('order.amount_orders')}} : {{ $orders->countOrders ?? 0 }}</div>
        <div class="col-12 d-flex justify-content-md-end justify-content-sm-start mt-3 mr-4" style="font-size: 16px; width: 100%;"> {{__('order.ordered_for_selected_period')}} : {{ count($orders->orders ?? []) }}</div>

        @if($countHyra > 0)
          <div class="col-12 d-flex justify-content-md-end justify-content-sm-start mt-3 mr-4" style="font-size: 16px; width: 100%;">
            {{ __('order.amount_rents') }} : {{  array_reduce($objectInfo['formatted']->toArray(), function ($acc, $item) {
            if ($item['type'] != 'material') {
              $acc += (int)($item['saldo'] ?? 1);
            }
            return $acc;
          }) }}
          </div>

          <div class="col-12 d-flex justify-content-md-end justify-content-sm-start mt-3 mr-4" style="font-size: 16px; width: 100%;">
                      <div class="d-flex align-items-center mr-2" style="font-size: 16px">
              {{ __('order.amount_rents_period') }} : {{ $countHyra }}
            </div>
          </div>
          <div class="col-12">
            <div class="mt-md-2 mt-sm-3 mb-0">
              <h3>{{ __('customer.rent') }}</h3>
            </div>
          </div>
          <div class="col-12 d-none d-lg-block">
            <table class="tablesorter" data-sortlist="[[0,0]]">
              <thead>
              <tr>
                <th style="width: 30%;">{{ __('customer.product') }}</th>
                <th style="width: 10%;">{{ __('customer.your_price') }}</th>
                <th style="width: 10%;">{{ __('customer.days') }}</th>
                <th style="width: 10%;">{{ __('customer.amount') }}</th>
                {{-- <th style="width: 10%;" data-sorter="false">{{ __('customer.period') }}</th> --}}
                <th style="width: 20%;" >{{ __('customer.start_date') }}</th>
                <th style="width: 10%;" >{{ __('customer.end_date') }}</th>
                <th style="width: 10%" data-sorter="false">{{ __('order.info.fast_buy') }}</th>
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
                  <td>
                    @if(isset($invoice['presense']))
                      <button class="show-product-popup button is-accent-weak is-icon-very-small" data-product-primary-id="{{ $invoice['id'] }}">
                        +
                      </button>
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
          </div>
          <div class="col-12 mt-4 d-lg-none">
            @foreach($objectInfo['formatted'] as $invoice)
              @continue($invoice['type'] == 'material')
              <div class="record-item">
                <div class="row">
                  <div class="col-12 col-md-6">
                    <div class="record-title">{{ __('customer.product') }}:</div>
                    <div>
                      {{ $invoice['product'] }}
                      @if($invoice['free_text'])
                        <br><small><i>{!! nl2br(e($invoice['free_text'])) !!}</i></small>
                      @endif
                    </div>
                  </div>
                  <div class="col-12 col-md-6">
                    <div class="record-title">{{ __('customer.your_price') }}:</div>
                    <div>@money($invoice['priceADay']) kr</div>
                  </div>
                  <div class="col-12 col-md-6">
                    <div class="record-title">{{ __('customer.days') }}:</div>
                    <div>{{ $invoice['days'] ? $invoice['days'] : '-' }}</div>
                  </div>
                  <div class="col-12 col-md-6">
                    <div class="record-title">{{ __('customer.amount') }}:</div>
                    <div>{{ (int)($invoice['saldo'] ?? 1) }}</div>
                  </div>
                  <div class="col-12 col-md-6">
                    <div class="record-title">{{ __('customer.period') }}:</div>
                    <div>
                      @if(isset($invoice['start']) && isset($invoice['end']))
                        {{ $invoice['start'] }} - {{ $invoice['end'] }}
                      @endif
                    </div>
                  </div>
                  <div class="col-12 col-md-6">
                    <div class="record-title"></div>
                    <div>
                      @if(isset($invoice['presense']))
                        <button class="show-product-popup show-product-popup-mobile button is-accent-weak is-icon-very-small" data-product-primary-id="{{ $invoice['id'] }}">
                          +
                        </button>@endif
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
          <div class="col-12 mt-4">
            <div class="fz-extra-large fw-medium text-right">
              {{ __('customer.rent_amount') }}:
              <span class="pl-3">@money($sumHyra) <small>kr</small></span>
            </div>
          </div>
        @endif

        @if($countMaterial > 0)
          <div class="col-12 mt-4 d-flex justify-content-between">
            <div>
              <h3>{{ __('customer.material') }}</h3>
            </div>
            <div class="d-flex align-items-center mr-2" style="font-size: 16px">
              {{ __('customer.amount') }} : {{  array_reduce($objectInfo['formatted']->toArray(), function ($acc, $item) {
                   if ($item['type'] == 'material') {
                       $acc += (int)($item['saldo'] ?? 1);
                   }
                   return $acc;
               }) }}
            </div>
          </div>

          <div class="col-12 d-none d-lg-block">
            <table class="tablesorter" data-sortlist="[[0,0]]">
              <thead>
              <tr>
                <th style="width: 35%;">{{ __('customer.product') }}</th>
                <th style="width: 20%;">{{ __('customer.your_price') }}</th>
                <th style="width: 10%;">{{ __('customer.amount') }}</th>
                <th style="width: 15%;" data-sorter="false">{{ __('customer.period') }}</th>
                <th style="width: 10%" data-sorter="false">{{ __('order.info.fast_buy') }}</th>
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
                  <td>
                    @if(isset($invoice['presense']))
                      <button class="show-product-popup button is-accent-weak is-icon-very-small" data-product-primary-id="{{ $invoice['id'] }}">
                        +
                      </button>
                    @endif
                  </td>
                </tr>
              @endforeach
              </tbody>
            </table>
          </div>
          <div class="col-12 mt-4 d-lg-none">
            @foreach($objectInfo['formatted'] as $invoice)
              @continue($invoice['type'] != 'material')
              <div class="record-item">
                <div class="row">
                  <div class="col-12 col-md-6">
                    <div class="record-title">{{ __('customer.product') }}:</div>
                    <div>
                      {{ $invoice['product'] }}
                      @if($invoice['free_text'])
                        <br><small><i>{!! nl2br(e($invoice['free_text'])) !!}</i></small>
                      @endif
                    </div>
                  </div>
                  <div class="col-12 col-md-6">
                    <div class="record-title">{{ __('customer.your_price') }}:</div>
                    @money($invoice['priceADay']) kr
                  </div>
                  <div class="col-12 col-md-6">
                    <div class="record-title">{{ __('customer.amount') }}:</div>
                    <div>{{ (int)($invoice['saldo'] ?? 1) }}</div>
                  </div>1
                  <div class="col-12 col-md-6">
                    <div class="record-title">{{ __('customer.period') }}:</div>
                    {{$invoice['data']['created']}}
                  </div>
                  <div class="col-12 col-md-6">
                    <div class="record-title"></div>
                    <div>
                      @if(isset($invoice['presense']))
                        <button class="show-product-popup show-product-popup-mobile button is-accent-weak is-icon-very-small" data-product-primary-id="{{ $invoice['id'] }}">
                          +
                        </button>
                      @endif
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
          <div class="col-12 mt-4">
            <div class="fz-extra-large fw-medium text-right">
              {{ __('customer.material_amount') }}:
              <span class="pl-3" style="white-space: nowrap;">@money($sumMaterial) <small>kr</small></span>
            </div>
          </div>
        @endif
        <div class="col-12 mt-4">
          <h4 class="fw-medium text-right">
            {{ __('customer.total_amount') }}:
            <span class="pl-3" style="white-space: nowrap;">@money($objectInfo['totalSum']) <small>kr</small></span>
          </h4>
        </div>
        @if(!empty($orders->orders))
          <div class="col-12 mt-4">
            <h3>{{ __('customer.object.order_header') }}</h3>
            @include('order.order-list', ['orders' => $orders->orders])
          </div>
        @endif
        @include('customer._return-form', ['possibleReturn' => $objectInfo['possibleReturn'], 'objectId' => $objectInfo['object']['id']])
      </div><!-- </row> -->
    </div><!-- </box> -->
    @include('components.popup-product')
  </div>
@endsection
@push('scripts')
  <script>
    $(function () {
      $('.unarchive-object-button').on('click', function (e) {
        e.preventDefault();
        let url = $(this).data('url');
        let token = $("meta[name=csrf-token]").attr("content");
        $('<form action="' + url + '" method="post"><input type="hidden" name="_token" value="' + token
          + '"></form>').appendTo('body').submit().remove();
      });
    })
  </script>
@endpush
