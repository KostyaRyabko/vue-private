@extends('layouts.live-tv', ['oofNavBar' => $oofNavBar])

@section('content')
  <style>
    .statistic-container-grid {
      grid-template-columns: 1fr 1fr 1fr;
      grid-template-rows: auto;
      grid-template-areas:
        "income ordered delivered"
        "income packed delivered"
        "orders orders orders"
        "last_orders last_orders last_orders"
        "DaR DaR DaR";
      grid-gap: 0.25em;
    }
  </style>
  <script id="shippingGroupColorMapScript" type="application/json">@json($shippingGroupColorMap)</script>
  <div class="statistic-wrapper">
    <div class="statistic-container mb-0" style="max-width: 100vw !important;">

      <div>
        <input type="hidden" value="{{ route(locale(). '.stats.stockIncome') }}" data-stock-income-route disabled>
        <input type="hidden" value="{{ route(locale(). '.stats.stockPacked') }}" data-stock-packed-route disabled>
        <input type="hidden" value="{{ route(locale(). '.stats.createdOrders') }}" data-stock-created-orders-route
               disabled>
        <input type="hidden" value="{{ route(locale(). '.stats.deliveredOrders') }}" data-stock-delivered-orders-route
               disabled>
        <input type="hidden" value="{{ route(locale(). '.stats.ordersChart') }}" data-stock-orders-chart-route disabled>
        <input type="hidden" value="{{ route(locale(). '.stats.deliveriesChart') }}" data-stock-deliveries-chart-route
               disabled>
      </div>

      <div
        class="statistic-container-grid"
        style="max-width: 100vw !important;"
        data-pc="{{ __('statistic.pc') }}"
        data-hyra="{{ __('statistic.hyra') }}"
        data-material="{{ __('statistic.material') }}"
      >

        <div class="statistic-col income">
          <div
            id='income_box'
            class="statistic-box income-block-fix d-flex flex-column justify-content-between"
            data-revenue="{{ __('statistic.Revenue') }}"
            data-hyra-income-day="{{ __('statistic.hyra_income_day') }}"
            data-hyra-income-week="{{ __('statistic.hyra_income_week') }}"
            data-hyra-income-month="{{ __('statistic.hyra_income_month') }}"
            data-rented-units="{{ __('statistic.rented_units') }}"
            data-material-income="{{ __('statistic.material_income') }}"
            data-today="{{ __('statistic.today') }}"
            data-week-2="{{ __('statistic.week_2') }}"
            data-month="{{ __('statistic.month') }}"
          ></div>
        </div>

        <div
          id='ordered_box'
          class="statistic-box pb-5 ordered"
          data-incomplete-orders="{{ __('statistic.incomplete_orders') }}"
          data-orders="{{ __('statistic.Orders') }}"
          data-order-by-admin="{{ __('statistic.order_by_admin') }}"
          data-order-by-client="{{ __('statistic.order_by_client') }}"
        ></div>

        <div
          id='packed_box'
          class="statistic-box pb-2 packed"
          data-packed="{{ __('statistic.Packed') }}"
          data-packed-earlier="{{ __('statistic.packed_earlier') }}"
          data-today="{{ __('statistic.today') }}"
          data-week-2="{{ __('statistic.week_2') }}"
          data-month="{{ __('statistic.month') }}"
        ></div>


        <div id='orders_box' class="statistic-box orders" style="display: none;">
          <h2 class='statistic-box-title'>{{ __('statistic.orders_block_title') }}</h2>
          <div id="orders_chart" class="graphic-chart"></div>
          <div id="orders_table">
            <div class="orders-table-row ordered-row" data-table-ordered="{{ __('statistic.table_ordered') }}">
              <div class="orders-table-cell orders-table-title is-ordered">Ordered, kr</div>
            </div>
            <div class="orders-table-row delivered-row" data-table-delivered="{{ __('statistic.table_delivered') }}">
              <div class="orders-table-cell orders-table-title is-delivered">Delivered, kr</div>
            </div>
          </div>
        </div>


        <div class="statistic-row DaR">
          <div class="statistic-box delivery-box">
            <div class="d-md-flex justify-content-between">
              <h2
                id="DaR-title"
                class='statistic-box-title mb-2'
                data-main-part="{{ __('statistic.DaR') }}"
                data-week="{{ __('statistic.week') }}"
                data-month="{{ __('statistic.month') }}"
              >
                {{ __('statistic.DaR') }} {{ __('statistic.week') }}
              </h2>
              <div class="d-flex justify-content-center">
                <div class="statistic-info-row-title mr-1">Total:</div>
                <div id="DaR-total-price" class="">0 $</div>
              </div>
            </div>
            <div class="graphic-container">
              <div id="develivery_chart" class="graphic-chart pr-3"></div>
              <div class="d-flex flex-column">
                <ul class="graphic-list pl-4">
                  @foreach ($shippingGroupColorMap as $shippingGroup)
                    <li class="mt-2">
                      <span class="graphic-list-color" style="background: {{ $shippingGroup['background'] }}"></span> {{ $shippingGroup['name'] }}
                    </li>
                  @endforeach
                </ul>
              </div>
            </div>
          </div>
        </div>


        <div class="statistic-row last_orders">
          <div class="statistic-box delivery-box" style="padding-top: 10px">

            <div class="d-flex flex-column">
              <div id="app"></div>
            </div>

          </div>
        </div>
        <div
          id='delivered_box'
          class="statistic-box delivered d-flex flex-column justify-content-between"
          data-deliveries="{{ __('statistic.Deliveries') }}"
          data-return="{{ __('statistic.return_amount') }}"
          data-cleaned="{{ __('statistic.cleaned') }}"
          data-min="{{ __('statistic.min') }}"
          data-hyra-return="{{ __('statistic.hyra_return') }}"
          data-today="{{ __('statistic.today') }}"
          data-week-2="{{ __('statistic.week_2') }}"
          data-month="{{ __('statistic.month') }}"
        ></div>
      </div>

    </div>
  </div>
@endsection

@section('scripts')
  <script src="https://cdn.jsdelivr.net/npm/vue/dist/vue.js"></script>

  <script type="text/x-template" id="orders-template">
    <div>
      <div class="row">
        <div class="col-3 mb-1" v-for="order in orders">
          <div class="row p-1">
            <div class="col-12 p-2" style="height: 150px;" :style="{'background-color': getColor(order), 'color': getTextColor(order)}">
              <div class="row">
                <div class="col-8 nopadding" style=" overflow: hidden;"><span style="font-size: 18px;font-weight: bold;">@{{order.customer}}</span></div>
                <div class="col-4 text-right" style="white-space: nowrap;  overflow: hidden;  text-overflow: ellipsis;"><span style="font-size: 18px;">@{{ order.object }}</span></div>
              </div>

              <div class="row">
                <div class="col-12 nopadding" style="margin: 20px 0; font-size: 18px;">@{{order.shipping_name}}</div>
              </div>
              <div class="row">
                <div class="col-12"></div>
              </div>
              <div class="row">
                <div class="col-12" style="  overflow: hidden;  text-overflow: ellipsis;">
                  <span style="font-size: 18px;">@{{order.address}}, @{{order.zip}} @{{order.city}}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </script>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      let footer = document.getElementsByClassName('main-footer');

      if (footer.length > 0) {
        footer[0].style.display = 'none';
      }
    });

    var app = new Vue({
      el: '#app',
      template: '#orders-template',
      data: function () {
        return {
          orders: [],
          shippingColorMap: @json($shippingColorMap),
          defaultBGColor: '#666',
        }
      },

      methods: {
        getLastOrders: function () {
          $.get('{{ route(locale(). '.stats.stockLastOrders') }}').done((data) => {
            try {
              if (data && data[0].id) {
                this.orders = data;
              }
            } catch (e) {

            }
            setTimeout(()=>{
              this.getLastOrders()
            }, 15000);

          });
        },
        getColor(order) {
          let shippingId = order.shipping_id;

          if (shippingId && this.shippingColorMap[shippingId] !== undefined) {
            return this.shippingColorMap[shippingId].background;
          }

          return this.defaultBGColor;
        },
        getTextColor(order) {
          let shippingId = order.shipping_id;

          if (shippingId && this.shippingColorMap[shippingId] !== undefined) {
            return this.shippingColorMap[shippingId].textColor;
          }

          return this.whiteTextColor;
        },
      },
      created: function () {
        this.getLastOrders();
      },
    })


  </script>
@endsection


