@extends('layouts.app')

@section('content')
  <div class="wrapper">
    <div class="box">
      <div class="row">
        <div class="col-12 d-md-flex justify-content-md-between align-items-md-start">
          <h1 class="m-0">
            {{ $orderInfo->type == 1 ? __('order.info.header', ['id' => !empty($orderInfo->fake_id) ? $orderInfo->fake_id : $orderInfo->id]) : __('order.info.header_return', ['id' => $orderInfo->id]) }}
          </h1>
          <div class="mb-3">
            {{-- {{ $_SERVER['HTTP_REFERER'] }} --}}
            {{-- {{ route(locale() . '.checkout.index') }}
            {{ route(locale() . '.checkout.return-order') }} --}}
            @if(in_array($orderInfo->_status, [\App\Models\OrderStatistic::STATUS_APPROVED, \App\Models\OrderStatistic::STATUS_CLOTHES_NEW, \App\Models\OrderStatistic::STATUS_TRANSFERS_NEW, \App\Models\OrderStatistic::STATUS_ORDER_NOT_ENOUGH], ) && ((isset($orderInfo->created_by_contact) && $orderInfo->created_by_contact == $user->id) || \App\Helpers\Helper::isShopAdmin()))
              <a
                href="{{ route(locale() . '.order.cancel', $id) }}"
                class="button is-critic is-small"
                onclick="return confirm('{{ __("order.info.cancel_confirm") }}')"
              >
                {{ __('order.info.cancel_order') }}
              </a>
            @else
              <span class="label is-large is-{{ $orderInfo->status ?? '-' }}">
                {{ __('order.status.'.$orderInfo->status) }}
              </span>
            @endif
          </div>
        </div>
        <div class="col-12">
          <div class="row">
            <!-- first column -->
            <div class="col-lg-3 col-md-6 col-12 mt-3">
              <div class="mt-3 text-break">
                <div class="text-color-faint-strong">{{ __('order.info.object_name') }}:</div>
                <div>{{ $orderInfo->object_name ? $orderInfo->object_name : '-' }}</div>
              </div>
              <div class="mt-3">
                <div class="text-color-faint-strong">{{ __('order.info.address') }}:</div>
                <div>{{ $orderInfo->address ? $orderInfo->address : '-' }}</div>
              </div>
              <div class="mt-3">
                <div class="text-color-faint-strong">{{ __('order.info.zip') }}:</div>
                <div>{{ $orderInfo->zip ? $orderInfo->zip : '-' }}</div>
              </div>
              <div class="mt-3">
                <div class="text-color-faint-strong">{{ __('order.info.city') }}:</div>
                <div>{{ $orderInfo->city ?? '-' }}</div>
              </div>
            </div>

            <div class="col-lg-3 col-md-6 col-12 mt-3">
              <div class="mt-3">
                <div class="text-color-faint-strong text-overflowed">{{ __('order.info.contact_name') }}:</div>
                <div>{{ $orderInfo->contact_name ? $orderInfo->contact_name : '-' }}</div>
              </div>
              <div class="mt-3">
                <div class="text-color-faint-strong text-overflowed">{{ __('order.info.contact_email') }}:</div>
                <div>{{ $orderInfo->contact_email ? $orderInfo->contact_email : '-' }}</div>
              </div>
              <div class="mt-3">
                <div class="text-color-faint-strong text-overflowed">{{ __('order.info.contact_phone') }}:</div>
                <div>{{ $orderInfo->contact_phone ? $orderInfo->contact_phone : '-' }}</div>
              </div>
              <div class="mt-3">
                <div class="text-color-faint-strong text-overflowed">{{ __('order.info.secondary_phone') }}:</div>
                <div>{{ $orderInfo->secondary_phone ? $orderInfo->secondary_phone : '-' }}</div>
              </div>
            </div>

            <div class="col-lg-3 col-md-6 col-12 mt-3">
              <div class="mt-3">
                <div class="text-color-faint-strong text-overflowed">{{__('order.info.shipping_name')}}:</div>
                <div>{{ $orderInfo->shipping_name ? $orderInfo->shipping_name : '-' }}</div>
              </div>
              <div class="mt-3">
                <div class="text-color-faint-strong text-overflowed">{{ __('order.info.delivery_date') }}:</div>
                <div>{{ $orderInfo->delivery_date ? $orderInfo->delivery_date : '-' }} {{ !empty($orderInfo->shipping_time) ? $orderInfo->shipping_time : '' }}</div>
              </div>
              <div class="mt-3">
                <div class="text-color-faint-strong text-overflowed">{{ __('order.info.customer_message') }}:</div>
                <div>{{ $orderInfo->customer_message ? $orderInfo->customer_message : '-' }}</div>
              </div>
              <div class="mt-3">
                <div class="text-color-faint-strong text-overflowed">{{ __('order.info.secondary_name') }}:</div>
                <div>{{ $orderInfo->secondary_name ?  $orderInfo->secondary_name : '-' }}</div>
              </div>
            </div>

            <div class="col-lg-3 col-md-6 col-12 mt-3">
              <div class="mt-3">
                <div class="text-color-faint-strong ">{{ __('order.info.status') }}:</div>
                <div>{{ $orderInfo->status ? $orderInfo->status : '-' }}</div>
              </div>
              <div class="mt-3">
                <div class="text-color-faint-strong">{{ __('order.info.created_at') }}:</div>
                <div>{{ $orderInfo->created_at ? $orderInfo->created_at : '-' }}</div>
              </div>
              <div class="mt-3">
                <div class="text-color-faint-strong">{{ __('order.info.sent_at') }}:</div>
                <div>{{ $orderInfo->sent_at ? $orderInfo->sent_at : '-' }}</div>
              </div>
              @if (\App\Helpers\Helper::isSeller())
                @if ($orderInfo->note)
                  <div class="mt-3">
                    <div class="text-color-faint-strong text-overflowed">{{ __('checkout.note') }}:</div>
                    <div>{{ $orderInfo->note ? $orderInfo->note : '-' }}</div>
                  </div>
                @endif
              @endif
            </div>
          </div>
        </div>
        <div class="col-12">
          <h3 class="mt-4">{{ __('order.info.items') }}</h3>
        </div>
        <div class="col-12 d-none d-lg-block">
          <table class="tablesorter">
            <thead>
            <tr>
              <th style="width: 50%;">{{ __('order.info.name') }}</th>
              <th style="width: 40%;">{{ __('order.info.amount') }}</th>
              <th style="width: 10%">{{ __('order.info.fast_buy') }}</th>
            </tr>
            </thead>
            <tbody>
            @foreach($orderInfo->items as $element)
              <tr>
                <td>
                  {{ $element->name ?? '-' }} <br>
                  @if (isset($element->contact_id) && $element->contact_id != 0)
                    <span style="color: #b5c2d2;" class="d-block pl-2">- {{ $element->contact_name }}</span>
                  @endif
                </td>
                <td>{{ $element->amount ?? '-' }}</td>
                <td>@if(isset($element->presense))
                    <button class="show-product-popup button is-accent-weak is-icon-very-small"
                            data-product-primary-id="{{ $element->id }}" @if(isset($element->contact_id)) data-cid="{{ $element->contact_id }}" @endif @if(isset($element->contact_name)) data-cname="{{ $element->contact_name }}" @endif>+
                    </button>@endif</td>
              </tr>
            @endforeach
            </tbody>
          </table>
        </div>
        <div class="col-12 d-lg-none">
          @foreach($orderInfo->items as $element)
            <div class="record-item">
              <div class="row">
                <div class="col-12">
                  <div class="record-title">{{ __('order.info.name') }}:</div>
                  {{ $element->name ?? '-' }}
                </div>
                <div class="col-12">
                  <div class="record-title">{{ __('order.info.amount') }}:</div>
                  {{ $element->amount ?? '-' }}
                </div>
                @if(isset($element->presense))
                <div class="col-12">
                  <button class="show-product-popup show-product-popup-mobile button is-accent-weak is-icon-very-small"
                          data-product-primary-id="{{ $element->id }}" data-order-id="{{ $orderInfo->id }}">+
                  </button>
                </div>
                @endif
              </div>
            </div>
          @endforeach
        </div>
        <div class="col-12">
          @if (\App\Helpers\Helper::isSeller())
            @if(isset($orderInfo->price) && isset($orderInfo->cost_price))
              <div class="d-flex justify-content-end fz-extra-large fw-medium mt-4">
                <div class="mr-2 text-right">
                  <div>{{ __('checkout.table.totalPrice') }}:</div>
                </div>
                <div>
                  <div id="total-price-all">@money( $orderInfo->price ?? '-' )kr</div>
                </div>
              </div>

              <div class="d-flex justify-content-end fz-extra-large fw-medium">
                <div id="show-tb-tg" class="statistic-info-row-title pt-3" style="font-size: 1rem; cursor: pointer;" data-show-more="{{__('checkout.show-tb-tg')}}" data-hide="{{__('checkout.hide-tb-tg')}}">
                  {{__('checkout.show-tb-tg')}} <img src="/assets/images/heroicons/outline/caret-down.svg" class="heroicon" alt="">
                </div>
              </div>

              <div id="tb-tg" class="d-flex justify-content-end fz-extra-large fw-medium show-hide-block-with-animation">
                <div class="mr-2 text-right">
                  <div>TB:</div>
                  <div>TG:</div>
                </div>
                <div>
                  <div>@money( $orderInfo->price - $orderInfo->cost_price ) kr</div>
                  @if($orderInfo->price == 0)
                    <div>@money( 0 )%</div>
                  @else
                    <div>@money( ($orderInfo->price - $orderInfo->cost_price)/($orderInfo->price == 0 ?1:$orderInfo->price)*100 )%</div>
                  @endif
                </div>
              </div>
            @endif
          @endif
        </div>
      </div>
    </div>
    <div id="vue-main-app"></div>
    @include('components.popup-product')
  </div>
@endsection

@if($orderInfo->status === 'new')
  @push('scripts')
  <script>

    let prefix = null,
      key = null

    @if (isset($_SERVER['HTTP_REFERER']) && $_SERVER['HTTP_REFERER'] == route(locale() . '.checkout.return-order'))
    prefix = 'r',
    key = 'return_info'
    @elseif (isset($_SERVER['HTTP_REFERER']) && $_SERVER['HTTP_REFERER'] == route(locale() . '.checkout.index'))
    prefix = 'c',
    key = 'checkout_info'
    @endif

    const defaultState = {
      contact_name: '',
      contact_email: '',
      contact_phone: '',
      object_address: '',
      object_city: '',
      object_zip: '',
      object_name: '',
      contact: '',
      object: '',
      secondary_contact: '',
      secondary_contact_name: '',
      secondary_phone: '',
    }

    const localStorageController = {
      saveToStorage(key, value) {
        return localStorage.setItem(key, JSON.stringify(value));
      },
      clearCheckoutData() {
        localStorage.setItem(`${prefix}_shipping_kod`,'')
        localStorage.setItem(`${prefix}_delivery_date`,'')
        localStorage.setItem(`${prefix}_message`,'')
        localStorage.setItem(`${prefix}_note`,'')
      }
    }

    window.onload = () => {
      if ($('.message.is-success').length > 0 && key !== null) {
        localStorageController.saveToStorage(key, defaultState)
        localStorageController.clearCheckoutData()
      }
    }
  </script>
  @endpush
@endif

@push('scripts')
  <script src="{{ mix('assets/js/vue-main.js') }}"></script>
@endpush