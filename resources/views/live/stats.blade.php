@extends('layouts.stats', ['oofNavBar' => $oofNavBar])

@section('content')
  <input type="hidden" id="inputFromLiveStatistics">
  <div style="display:none" id="orders_chart" class="graphic-chart">

  </div>
  <div  id="develivery_chart" style="display: none"></div>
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
  <input type="hidden"
         data-pc="{{ __('statistic.pc') }}"
         data-hyra="{{ __('statistic.hyra') }}"
         data-material="{{ __('statistic.material') }}"
  >
  <input type="hidden"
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
  >
  <input type="hidden"
         id='ordered_box'
         data-incomplete-orders="{{ __('statistic.incomplete_orders') }}"
         data-orders="{{ __('statistic.Orders') }}"
         data-order-by-admin="{{ __('statistic.order_by_admin') }}"
         data-order-by-client="{{ __('statistic.order_by_client') }}"
  >
  <input type="hidden"
         id='packed_box'
         data-packed="{{ __('statistic.Packed') }}"
         data-packed-earlier="{{ __('statistic.packed_earlier') }}"
         data-today="{{ __('statistic.today') }}"
         data-week-2="{{ __('statistic.week_2') }}"
         data-month="{{ __('statistic.month') }}"
  >
  <input type="hidden"
         id='delivered_box'
         data-deliveries="{{ __('statistic.Deliveries') }}"
         data-return="{{ __('statistic.return_amount') }}"
         data-cleaned="{{ __('statistic.cleaned') }}"
         data-min="{{ __('statistic.min') }}"
         data-hyra-return="{{ __('statistic.hyra_return') }}"
         data-today="{{ __('statistic.today') }}"
         data-week-2="{{ __('statistic.week_2') }}"
         data-month="{{ __('statistic.month') }}"
  >
  <input type="hidden"
         class="ordered-row"
         data-table-ordered="{{ __('statistic.table_ordered') }}"
  >
  <input type="hidden"
         class="delivered-row"
         data-table-delivered="{{ __('statistic.table_delivered') }}"
  >
  <div id="app"></div>
@endsection

@section('scripts')
  <script src="https://cdn.jsdelivr.net/npm/vue/dist/vue.js"></script>
  <script type="text/x-template" id="orders-template">
    <div class="statistic-wrapper">
      <div class="statistic-container">
        <div class="d-flex flex-row justify-content-between align-items-center">
          <div class="statistic-tabs" :class="{'disabledbutton' : intervalTabsDisabled}">
            <input type="radio" id="day" name="interval" value="day" checked v-model="interval">
            <label class='statistic-tab' for="day">{{ __('statistic.day') }}</label>
            <input type="radio" id="week" name="interval" value="week" v-model="interval">
            <label class='statistic-tab' for="week">{{ __('statistic.week') }}</label>
            <input type="radio" id="month" name="interval" value="month" v-model="interval">
            <label class='statistic-tab' for="month">{{ __('statistic.month') }}</label>
          </div>
          <a class="button is-secondary" href="{{route(locale() . '.stats.stockLive')}}">{{ __('statistic.tv_view') }}</a>
        </div>
        <div class="statistic-container-grid">
          <div class="statistic-col income"
               :class="{'is-loading': loadingIncome, add: loadingIncome }"
          >
            <div v-if="!loadingIncome" class="statistic-box income-block-fix d-flex flex-column justify-content-between">
              <h2 class='statistic-box-title'>
                {{ __('statistic.Revenue') }}
              </h2>
              <div class="d-flex justify-content-between align-items-center">
                <h4 class="statistic-main-title m-0">
                  @{{ formatNumber(Math.trunc(state.incomeData.materialPrice + state.incomeData.rentPrice)) }} kr
                </h4>
              </div>

              <hr class="divider">

              <div class="d-flex justify-content-between align-items-start" style="position:relative;">
                <div class="">
                  <div class="statistic-info-row-title" style="width: auto">
                    @{{ incomeLocales.hyraImromeTitle[interval] }}:
                  </div>
                  <span class="statistic-title">
                    @{{ formatNumber(Math.trunc(state.incomeData.rentPrice)) }} kr
                  </span>
                </div>
              </div>

              <hr class="divider">

              <div class="d-flex justify-content-between align-items-start" style="position:relative;">
                <div class="">
                  <div class="statistic-info-row-title" style="width: auto">
                    {{ __('statistic.material_income') }}:
                  </div>
                  <span class="statistic-title">
                    @{{  formatNumber(Math.trunc(state.incomeData.materialPrice)) }} kr
                  </span>
                </div>
              </div>
              <div class="mt-2">
                <h2 class='statistic-box-title'>
                  {{ __('statistic.rented_units') }}
                  @{{ incomeLocales[interval] }}
                </h2>
                <div class="stats-line-container m-0">
                  <div class="d-flex justify-content-between align-items-end">
                    <h3 class="statistic-main-title m-0">
                      @{{ formatNumber(Math.floor(totalSumOnRent)) }}
                      {{ __('statistic.pc') }}
                    </h3>
                    <p class="statistic-blue-text m-0">
                      @{{ percentDiff }}%
                    </p>
                  </div>
                  <div class="stats-line r-8">
                    <div class="stats-line-bg r-8"
                         :style = "{'width': percentDiff, 'background' : '#208BC8' }">
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div v-else class="statistic-box income-block-fix h-full d-flex flex-column justify-content-between"></div>
          </div>
          <div class="statistic-box pb-5 ordered"
               :class="{'is-loading': loadingOrdered, add: loadingOrdered }"
          >
            <div v-if="!loadingOrdered">
              <h2 class='statistic-box-title'>
                {{ __('statistic.Orders') }}
              </h2>
              <div class="statistic-row d-flex">
                <div class="statistic-col flex-1">
                  <h5 class="text-center m-0 statistic-main-title">
                    @{{ formatNumber(Math.trunc(state.createdOrders.amount)) }}
                  </h5>
                  <hr class='divider statistic-green-bg mt-0'></hr>
                  <p class='statistic-green-text font-weight-bold text-center'></p>
                </div>
                <div class="statistic-col flex-2 ml-4" style="margin-top: 10px">
                  <div class="stats-line r-8">
                    <div class="stats-line-bg r-8" style="width: 100%;background:#208BC8"></div>
                  </div>
                  <div class="d-flex justify-content-between align-items-start mt-3">
                    <div class="statistic-info-row d-flex flex-column">
                      <div class="statistic-info-row-title hyra">
                        {{ __('statistic.hyra') }}:
                      </div>
                      <span class="statistic-title">
                    @{{ formatNumber(Math.trunc(state.createdOrders.rentAmount)) }}
                    {{ __('statistic.pc') }}
                  </span>
                    </div>
                  </div>
                  <div class="d-flex justify-content-between align-items-start mt-2">
                    <div class="statistic-info-row d-flex flex-column">
                      <div class="statistic-info-row-title material">
                        {{ __('statistic.material') }}:
                      </div>
                      <span class="statistic-title">
                    @{{ formatNumber(Math.trunc(state.createdOrders.materialPrice)) }} kr
                  </span>
                    </div>
                  </div>
                  <div class="d-flex justify-content-between align-items-start mt-2">
                    <div class="statistic-info-row d-flex flex-column">
                      <div class="statistic-info-row-title material">
                        {{ __('statistic.order_by_admin') }}:
                      </div>
                      <span class="statistic-title">
                    @{{ administratorOrders }} st
                  </span>
                    </div>
                  </div>
                  <div class="d-flex justify-content-between align-items-start mt-2">
                    <div class="statistic-info-row d-flex flex-column">
                      <div class="statistic-info-row-title material">
                        {{ __('statistic.order_by_client') }}:
                      </div>
                      <span class="statistic-title">
                    @{{ clientOrders }} st
                  </span>
                    </div>
                  </div>
                </div>
              </div>
              <div v-if="interval === 'day'">
                <p classname="m-0 mt-2" style="color:#245571">
                  {{ __('statistic.incomplete_orders') }}:
                  <span classname="statistic-title">
                  @{{ state.createdOrders.unclosedOrders.amount }} st
                </span>
                </p>
              </div>
            </div>
            <div v-else></div>
          </div>
          <div
            :class="{'is-loading': loadingPacked, add: loadingPacked }"
            class="statistic-box pb-2 packed" >
            <div v-if="!loadingPacked">
              <h2 class='statistic-box-title'>
                {{ __('statistic.Packed') }}
                @{{ packedLocales[interval] }}
              </h2>
              <div class="statistic-row d-flex">
                <div class="statistic-col flex-1">
                  <h5 class="text-center m-0 statistic-main-title">
                    @{{ formatNumber(Math.trunc(state.packedData.amount)) }}
                  </h5>
                  <hr class='divider statistic-red-bg mt-0'></hr>
                  <p class='statistic-red-text text-center font-weight-bold'></p>
                </div>
                <div class="statistic-col flex-2 ml-4" style="margin-top: 10px">
                  <div class="stats-line r-8">
                    <div class="stats-line-bg r-8" style="width: 100%;background:#208BC8"></div>
                  </div>
                  <div class="d-flex justify-content-between align-items-start mt-3">
                    <div class="statistic-info-row d-flex flex-column">
                      <div class="statistic-info-row-title">
                        {{ __('statistic.hyra') }}:
                      </div>
                      <span class="statistic-title" data-hyra>
                    @{{  formatNumber(Math.trunc(state.packedData.rentAmount))}}
                    {{ __('statistic.pc') }}
                  </span>
                    </div>
                  </div>
                  <div class="d-flex justify-content-between align-items-start mt-2">
                    <div class="statistic-info-row d-flex flex-column">
                      <div class="statistic-info-row-title material">
                        {{ __('statistic.material') }}:
                      </div>
                      <span class="statistic-title" data-material>
                    @{{ formatNumber(Math.trunc(state.packedData.materialPrice))}} kr
                  </span>
                    </div>
                  </div>
                </div>
              </div>
              <p className="m-0 mt-2"
                 style="color:#245571"
                 v-if="interval === 'week'">
                {{ __('statistic.Packed') }}:
                <span
                  className="statistic-title">
              @{{ formatNumber(Math.trunc(packedLocales.packedEarlier)) }}
              {{ __('statistic.pc') }}
            </span>
              </p>
            </div>
            <div v-else></div>
          </div>

          <div id='orders_box'
               :class="{'is-loading': loadingOrderedHtml, add: loadingOrderedHtml }"
               class="statistic-box orders">
            <div v-if="!loadingOrderedHtml">
              <h2 class='statistic-box-title'>{{ __('statistic.orders_block_title') }}</h2>
              <div id="orders_chart" class="graphic-chart">
                <GChart id="chart" type="ColumnChart" v-bind:data="cartOptions.data" v-bind:options="cartOptions.options"></GChart>
              </div>
              <div id="orders_table">
                <div class="orders-table-row">
                  <div class="orders-table-cell orders-table-title is-ordered">@{{ orderedHtml }}</div>
                  <div class="orders-table-cell" v-for="ordered in state.tableOrdered">@{{ formatNumber(Math.trunc(ordered)) }}</div>
                </div>
                <div class="orders-table-row ">
                  <div class="orders-table-cell orders-table-title is-delivered">@{{ deliveredHtml }}</div>
                  <div class="orders-table-cell" v-for="delivered in state.tableDelivered">@{{ formatNumber(Math.trunc(delivered)) }}</div>

                </div>
              </div>
            </div>
            <div v-else></div>
          </div>


          <div class="statistic-row DaR"
               :class="{'is-loading': loadingDeliveredHtml, add: loadingDeliveredHtml }"
          >
            <div v-if="!loadingDeliveredHtml" class="statistic-box delivery-box">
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
                  <div id="DaR-total-price" class="">@{{ state.deliveriesChartTotal }}</div>
                </div>
              </div>
              <div class="graphic-container">
                <div class="graphic-chart pr-3">
                  <GChart id="chart1" type="ColumnChart" v-bind:data="state.deliveriesChartData" v-bind:options="state.deliveriesChartOptions"></GChart>
                </div>
                <div class="d-flex flex-column">
                  <ul class="graphic-list pl-4 pb-2">
                    @foreach ($shippingGroupColorMap as $shippingGroup)
                      <li class="mt-2">
                        <span class="graphic-list-color" style="background: {{ $shippingGroup['background'] }}"></span> {{ $shippingGroup['name'] }}
                      </li>
                    @endforeach
                  </ul>
                </div>
              </div>
            </div>
            <div v-else class="statistic-box delivery-box"></div>
          </div>
          <div class="statistic-row last_orders">
            <div class="statistic-box delivery-box">
              <div class="d-flex flex-column">
                <div>
                  <div class="row">
                    <div class="col-3 mb-1" v-for="order in orders">
                      <div class="row p-2">
                        <div class="col-12 p-2" style="color:#fff" :style="{'background-color': getColor(order), 'color': getTextColor(order)}">
                          <div class="row">
                            <div class="col-8"
                                 style="white-space: nowrap;  overflow: hidden;  text-overflow: ellipsis;"><small>@{{order.customer}}</small>
                            </div>
                            <div class="col-4 text-right"
                                 style="white-space: nowrap;  overflow: hidden;  text-overflow: ellipsis;"><small>@{{
                                order.object }}</small></div>
                          </div>

                          <div class="row">
                            <div class="col-12">@{{order.shipping_name}}</div>
                          </div>
                          <div class="row">
                            <div class="col-12"></div>
                          </div>
                          <div class="row">
                            <div class="col-12"
                                 style="white-space: nowrap;  overflow: hidden;  text-overflow: ellipsis;">
                              <small>@{{order.address}}, @{{order.zip}} @{{order.city}}</small>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div
            :class="{'is-loading': loadingDelivered, add: loadingDelivered }"
            class="statistic-box delivered d-flex flex-column justify-content-between">
            <div v-if="!loadingDelivered">
              <div>
                <div class="d-flex justify-content-between flex-wrap">
                  <h2 class='statistic-box-title mr-2'>
                    {{ __('statistic.Deliveries') }}
                    @{{ deliveredLocales[interval] }}
                  </h2>
                  <div v-if="interval === 'week'">
                    <span class="statistic-info-row-title" style="font-size: 20px;"> Denna vecka: </span>
                    <span class="statistic-title">
                    @{{ state.deliveredData.amountOfWeek }}
                  </span>
                  </div>
                </div>
                <div class="statistic-row d-flex">
                  <div class="statistic-col flex-1">
                    <h5 class="text-center m-0 statistic-main-title">
                      @{{ formatNumber(Math.trunc(state.deliveredData.amount)) }}
                    </h5>
                    <hr class='divider statistic-red-bg mt-0'></hr>
                    <p class='statistic-red-text text-center font-weight-bold'></p>
                  </div>

                  <div id="delivered_col_info" class="statistic-col flex-2 ml-4" style="margin-top: 10px">
                    <div class="stats-line r-8">
                      <div class="stats-line-bg r-8" style="width: 100%;background:#208BC8"></div>
                    </div>
                    <div class="d-flex justify-content-between align-items-start mt-3">
                      <div class="statistic-info-row d-flex flex-column">
                        <div class="statistic-info-row-title">
                          {{ __('statistic.hyra') }}:
                        </div>
                        <span class="statistic-title">
                        @{{ formatNumber(Math.trunc(state.deliveredData.rentAmount)) }}
                        {{ __('statistic.pc') }}
                      </span>
                      </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-start mt-2">
                      <div class="statistic-info-row d-flex flex-column">
                        <div class="statistic-info-row-title">
                          {{ __('statistic.material') }}:
                        </div>
                        <span class="statistic-title">
                        @{{ formatNumber(Math.trunc(state.deliveredData.materialPrice)) }}
                      </span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <hr class="divider mt">
              <div class="d-flex justify-content-between align-items-center mt-3 mb-3">
                <div class="">
                  <div class="statistic-info-row-title" style="width: auto">
                    {{ __('statistic.return_amount') }}:
                  </div>
                  <span class="statistic-title">
                  @{{ formatNumber(Math.trunc(state.deliveredData.return.amount)) }}
                  {{ __('statistic.pc') }}
                </span>
                </div>

                <div class="text-right">
                  <div class="statistic-info-row-title">
                    {{ __('statistic.hyra_return') }}:
                  </div>
                  <span class="statistic-title">
                  @{{ formatNumber(Math.trunc(state.deliveredData.return.rentAmount)) }}
                </span>
                </div>
              </div>
              <hr class="divider mt">
              <div>
                <div class="statistic-row">
                  <h2 class='statistic-box-title'>
                    {{ __('statistic.cleaned') }}
                  </h2>
                  <div class="d-flex mt-3">
                    <h5 class="text-center m-0 statistic-main-title">
                      @{{ formatNumber(Math.trunc(state.deliveredData.cleaned.amount)) }}
                    </h5>
                    <div class="statistic-col flex-2 ml-4" style="margin-top: 10px">
                      <div class="stats-line r-8">
                        <div class="stats-line-bg r-8" style="width: 100%;background:#208BC8"></div>
                      </div>
                      <p class="statistic-blue-text m-0 mt-3">
                        0 {{ __('statistic.min') }}
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div v-else></div>
          </div>
        </div>
      </div>
    </div>
  </script>
  <script src="https://cdn.jsdelivr.net/npm/vue-google-charts@0.3.2/dist/vue-google-charts.browser.js"></script>
  <script type="module">
    const shippingColorMap = @json($shippingColorMap),
      shippingGroupColorMap = @json($shippingGroupColorMap);

    Vue.component("gchart", VueGoogleCharts.GChart);
    var app = new Vue({
      components: {
      },
      el: '#app',
      template: '#orders-template',
      data: function () {
        return {
          intervalTabsDisabled: true,
          loadingIncome: true,
          loadingDelivered: true,
          loadingPacked: true,
          loadingOrdered: true,
          loadingOrderedHtml: true,
          loadingDeliveredHtml: true,
          cartOptions: {
            data: [],
            columnData:{
              legend: 'none',
              colors: ['#f87f02', '#245571'],
              chartArea:{left: 40, top: 20, width: "100%",}
            }
          },
          routes: {
            stockIncomeRoute: document.querySelector('[data-stock-income-route]').value,
            stockPackedRoute: document.querySelector('[data-stock-packed-route]').value,
            stockCreatedOrderRoute: document.querySelector('[data-stock-created-orders-route]').value,
            stockDeliveredOrderRoute: document.querySelector('[data-stock-delivered-orders-route]').value,
            stockOrdersChartRoute: document.querySelector('[data-stock-orders-chart-route]').value,
            stockDeliveriesChartRoute: document.querySelector('[data-stock-deliveries-chart-route]').value
          },
          week: document.getElementById('week'),
          orders_chart: document.getElementById('orders_chart'),
          orderedHtml: document.querySelector(".ordered-row").dataset.tableOrdered,
          deliveredHtml: document.querySelector(".delivered-row").dataset.tableDelivered,
          incomeBox: document.getElementById('income_box'),
          packedBox: document.getElementById('packed_box'),
          createdOrderBox: document.getElementById('ordered_box'),
          deliveredBox: document.getElementById('delivered_box'),
          develiveryChart: document.getElementById('develivery_chart'),
          interval: 'day',
          state: {
            incomeData: [],
            packedData: [],
            createdOrders: [],
            ordersChart: [],
            deliveredData: [],
            deliveriesChart: [],
            deliveriesChartData: [],
            deliveriesChartOptions: {},
            deliveriesChartTotal: '0 kr',
            tableOrdered: [],
            tableDelivered: [],
          },
          orders: [],
          shippingColorMap: shippingColorMap,
          defaultBGColor: '#666',
        }
      },

      methods: {
        getLastOrders: function () {
          $.get('{{ route(locale(). '.stats.stockLastOrders') }}').done((data) => {
            try {
              if (data && data[0].id) {
                this.orders = data;
                this.loadingDeliveredHtml = false
              }
            } catch (e) {

            }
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

          return this.defaultBGColor;
        },
        async getIncomeData() {
          await $.get(this.routes.stockIncomeRoute + '?interval=' + this.interval).done((data) => {
            this.state.incomeData = data
            this.loadingIncome = false
          })
        },
        async getPackedData() {
          await $.get(this.routes.stockPackedRoute + '?interval=' +  this.interval).done((data) => {
            this.state.packedData = data
            this.loadingPacked = false

          })
        },
        async getCreatedOrders() {
          await $.get(this.routes.stockCreatedOrderRoute + '?interval=' +  this.interval).done((data) => {
            this.state.createdOrders = data
            this.loadingOrdered = false
          })
        },
        async getDeliveredData() {
          await $.get(this.routes.stockDeliveredOrderRoute + '?interval=' +  this.interval).done((data) => {
            this.state.deliveredData = data
            this.loadingDelivered = false

          })
        },
        async getOrdersCart() {
          await $.get(this.routes.stockOrdersChartRoute + '?interval=' +  this.interval).done((data) => {
            this.state.ordersChart = data
            this.loadingOrderedHtml = false
            this.creatOrdersCart()
            this.intervalTabsDisabled = false
          })
        },
        async getDeliveriesCart() {
          await $.get(this.routes.stockDeliveriesChartRoute + '?interval=' + this.interval).done((data) => {
            this.state.deliveriesChart = data
            this.loadingDeliveredHtml = false
            this.creatDeliveriesCart()
          })
        },
        creatOrdersCart() {
          const entries = Object.entries(this.state.ordersChart);
          const countOfDays = entries.length
          let dataAsWeeks = null
          if (this.interval === 'month') {
            dataAsWeeks = this.weeksDateFormat(entries)
          } else {
            this.fromWeekendOnMonday(entries)
          }
          this.state.tableOrdered = []
          this.state.tableDelivered = []
          const _columnsData = dataAsWeeks ? dataAsWeeks.map((dataArr, i) => {
            const values = dataArr
              .map(([_, obj]) => Object.values(obj).map((val) => Math.floor(val.price)))
              .reduce((acc, prevState) => {
                const arr = [];

                arr[0] = acc[0] + prevState[0];
                arr[1] = acc[1] + prevState[1];

                return arr;
              });
            this.state.tableOrdered.push(Math.floor(values[0]));
            this.state.tableDelivered.push(Math.floor(values[1]));

            return [this.weekTitle(dataArr), ...values];
          }):entries.map((chartData) => {
            const key = chartData[0];
            const values = chartData[1];
            const _count = Object.values(values).map((val) => Math.floor(val.count));

            this.state.tableOrdered.push(Math.floor(values.created.price));
            this.state.tableDelivered.push(Math.floor(values.delivered.price));

            return [this.dateFormat(this.orders_chart, key, countOfDays), ..._count];
          })

          this.cartOptions.columnData.hAxis = (this.interval !== 'month') && (this.orders_chart.offsetWidth < (45 * countOfDays)) ? {direction: 1, slantedText: true, slantedTextAngle: 45} : {},
            this.cartOptions.columnData.vAxis = {format: 'short'}
          this.cartOptions.data = [
            ['date', 'Ordered', 'Delivered'],
            ..._columnsData,
          ]
        },
        formatNumber(value) {
          if (isNaN(value)) {
            return 0
          }
          return new Intl.NumberFormat('sv', {currency: 'SEK'}).format(Number(value));
        },
        countOfDaysBetweenDates(date1, date2) {
          let Date1 = new Date (date1);
          let Date2 = new Date (date2);
          let oneDay = 1000*60*60*24
          return  Math.ceil((Date2.getTime() - Date1.getTime())/oneDay);
        },
        weeksDateFormat (arr) {
          let weeksDay = []
          const date = `${moment().format('YYYY')}-${arr[0][0]}`
          let countOfDays = this.countOfDaysBetweenDates(date, this.nextDayOfWeek(date, 5)) + 1
          weeksDay.push(arr.slice(0, countOfDays))

          while (countOfDays < arr.length) {
            if (countOfDays + 7 <= arr.length) {
              weeksDay.push(arr.slice(countOfDays, countOfDays + 7))
              countOfDays += 7
            } else {
              for (let i = 6; i > 0; --i) {
                if (countOfDays + i <= arr.length) {
                  weeksDay.push(arr.slice(countOfDays, countOfDays + i))
                  countOfDays += i
                }
              }
            }
          }
          return weeksDay
        },
        nextDayOfWeek(curDate, day) {
          let date = new Date(curDate),
            delta = day - date.getDay()
          delta = (delta >= 0) ? delta : 7 + delta
          return moment(curDate).add(delta, 'days').format('YYYY-MM-DD')
        },
        fromWeekendOnMonday(arr) {
          for(let i = 0; i < 2; ++i) {
            this.dataTransfer(arr[2][1], arr[i][1])
          }
          arr.splice(5, 2)
        },
        dataTransfer(to, from) {
          to.created.count += from.created.count
          to.created.price += from.created.price

          to.delivered.count += from.delivered.count
          to.delivered.price += from.delivered.price
        },
        weekTitle(arr) {
          const lang = $('html').attr('lang')
          moment.locale(lang)
          const firstDay = `${moment().format('YYYY')}-${arr[0][0]}`
          const monday = !this.isWeekend(firstDay) ?
            moment(firstDay, 'YYYY-MM-DD').format('D') :
            moment(this.nextDayOfWeek(firstDay, 1)).format('D')
          let lastDay = moment(arr[arr.length-1][0], 'MM-DD').weekday(5).format('LL')
          lastDay = lastDay.split(' ')
          lastDay = lang === 'en' ? `${lastDay[1]} ${lastDay[0]}`.replaceAll(',', '') : `${lastDay[0]} ${lastDay[1]}`
          const week = moment(`${moment().format('YYYY')}-${arr[arr.length-1][0]}`, 'YYYY-MM-DD').week()

          let weekLocale = null
          switch (lang) {
            case 'sv':
              weekLocale = 'Vecka'
              break
            case 'en':
              weekLocale = 'Week'
              break
            case 'pl':
              weekLocale = 'Tydzień'
              break
            case 'ru':
              weekLocale = 'Неделя'
              break
          }

          return `${weekLocale} ${week} \n${monday}-${lastDay}`
        },
        isWeekend(date) {
          return ([0,6].indexOf(new Date(date).getDay()) != -1)
        },

        dateFormat(container, inputDate, countOfDates, format = 'dddd DD MMMM') {
          moment.locale(document.getElementsByTagName('html')[0].getAttribute('lang'))
          inputDate = `${inputDate}-${moment().format('YYYY')}`
          let mobileFormat = moment(inputDate, 'MM-DD-YYYY').format('DD/MM')
          let monentDate = moment(inputDate, 'MM-DD-YYYY').format(format)
          monentDate = monentDate.split(' ')
          let day = monentDate[0].split('')
          day[0] = day[0].toUpperCase()
          monentDate[0] = day.join('')
          monentDate[1] = Number(monentDate[1])
          monentDate = `${monentDate[1]} ${monentDate[2]} \n ${monentDate[0]}`

          const totalLabelsWidth = Number(countOfDates) * this.widthOfDate()
          const width = window.innerWidth
          return width / 2 < totalLabelsWidth ? mobileFormat : monentDate
        },
        widthOfDate() {
          let width = 50
          switch(document.getElementsByTagName('html')[0].getAttribute('lang')) {
            case 'sv':
              width = 65
              break;
            case 'en':
              width = 90
              break;
            case 'pl':
              width = 95
              break;
            case 'ru':
              width = 100
              break;
          }
          return width;
        },
        creatDeliveriesCart() {
          const dataArr = Object.values(this.state.deliveriesChart);

          let totalPrice = 0;
          if (
            typeof dataArr[1]?.delivery?.price === 'number' &&
            typeof dataArr[1]?.return?.price === 'number'
          ) {
            totalPrice = dataArr[1].delivery.price + dataArr[1].return.price;
          }

          this.state.deliveriesChartTotal = `${this.formatNumber(totalPrice)} kr`

          const entries = Object.entries(this.state.deliveriesChart.data);
          const countOfDays = entries.length

          let dataAsWeeks = this.interval == 'month' ? this.weeksDateFormat(entries): null
          const pc = document.querySelector('[data-pc]').dataset.pc
          const _columnsData =
            this.interval !== 'month'
              ? entries.map((chartData) => {
                const key = chartData[0];
                const values = chartData[1];
                const { count, price } = this.prepareDateForDeliveryAndReturnChart(values)

                let countOfDeliveriesPerDay = this.arraySum(count);
                let totalPriceOfDeliveriesPerDay = this.arraySum(price);

                let countPriceArray = [];
                Object.keys(shippingGroupColorMap).forEach(function(groupKey, key) {
                  countPriceArray.push(count[key]);
                  countPriceArray.push(`Count: ${count[key]} \n Price: ${price[key]} kr`);
                });

                return [`${this.dateFormat(this.develiveryChart, key, countOfDays)}\n${countOfDeliveriesPerDay} ${pc}\n${totalPriceOfDeliveriesPerDay} kr`,
                  ...countPriceArray
                ];
              })
              : dataAsWeeks.map((dataArr) => {
                const emptyGroupsArray = Object.values(shippingGroupColorMap).map(g => 0); // [0, 0, 0, 0, ...., 0]
                const count = emptyGroupsArray,
                  price = emptyGroupsArray;

                dataArr.forEach(day => {
                  const { count: countByDay, price: priceByDay } = this.prepareDateForDeliveryAndReturnChart(day[1])
                  for (let i = 0; i < count.length; i++) {
                    count[i] += countByDay[i]
                    price[i] += priceByDay[i]
                  }
                })

                let countOfDeliveriesPerDay = this.arraySum(count);
                let totalPriceOfDeliveriesPerDay = this.arraySum(price);

                let countPriceArray = [];
                Object.keys(shippingGroupColorMap).forEach(function(groupKey, key) {
                  countPriceArray.push(count[key]);
                  countPriceArray.push(`Count: ${count[key]} \n Price: ${price[key]} kr`);
                });

                return [`${this.weekTitle(dataArr)}\n${countOfDeliveriesPerDay} ${pc}\n${totalPriceOfDeliveriesPerDay} kr`,
                  ...countPriceArray
                ];
              });
          this.state.deliveriesChartOptions = {
            legend: 'none',
            // set chart group colors - 8 groups
            colors: Object.values(shippingGroupColorMap).map(g => g.background),
            chartArea:{left: 40, top: 20, width: "100%",},
            // hAxis:  (this.interval !== 'month') && (this.develiveryChart.offsetWidth < (45 * countOfDays)) ? {direction: 1, slantedText: true, slantedTextAngle: 45}: {},
            hAxis: {},
          };

          let groupChartDataArray = ['date'];
          Object.keys(shippingGroupColorMap).forEach(function() { // For each group `'', {type: 'string', role: 'tooltip'},`
            groupChartDataArray.push('');
            groupChartDataArray.push({type: 'string', role: 'tooltip'});
          });

          this.state.deliveriesChartData = [groupChartDataArray,
            ..._columnsData,
          ];
        },
        prepareDateForDeliveryAndReturnChart(values) {
          const deliveries = { price: [], count: [] },
            that = this;

          Object.keys(shippingGroupColorMap).forEach(function(groupKey) {
            that.groupDeliveries(deliveries, values, shippingGroupColorMap[groupKey].ids, groupKey === 'planning_shipping');
          });

          return deliveries
        },
        groupDeliveries(deliveries, requestData, arrayOfDeliveries, isFree=false) {
          const price = arrayOfDeliveries.reduce( (acc, cur) => {
            return acc + (isFree?0:(requestData[cur]?requestData[cur].price:0))
          }, 0)

          const count = arrayOfDeliveries.reduce( (acc, cur) => {
            return acc + (requestData[cur]?requestData[cur].count:0)
          }, 0)

          deliveries.price.push(price)
          deliveries.count.push(count)
        },
        arraySum(arr) {
          let sumOfArray = 0
          for (let i = 0; i < arr.length; i++) {
            sumOfArray += arr[i];
          }
          return sumOfArray
        },
        updateData() {
          this.getLastOrders();
          this.getIncomeData();
          this.getPackedData();
          this.getCreatedOrders();
          this.getDeliveredData();
          this.getOrdersCart();
          this.getDeliveriesCart();
        },
      },
      mounted: function () {
        this.loadingIncome = true
        this.loadingDelivered = true
        this.loadingPacked = true
        this.loadingOrdered = true
        this.loadingOrderedHtml = true
        this.loadingDeliveredHtml = true
        this.updateData()
        setInterval(() => {
          this.updateData()
        }, 30000)
        this.intervalTabsDisabled = false
      },
      computed: {
        administratorOrders() {
          return this.state.createdOrders.umountOrders.admin
        },
        clientOrders() {
          return this.state.createdOrders.umountOrders.client
        },
        percentDiff() {
          if (!this.totalSumAll) {
            return 0
          }
          var diff = this.totalSumAll / this.totalSumOnRent;
          return Number(Math.floor(diff * 100));
        },
        totalSumAll() {
          return (
            this.state.incomeData.units && this.state.incomeData.units.tool && this.state.incomeData.units.loan
              ?
              this.state.incomeData.units.loan.all + this.state.incomeData.units.tool.all : 0
          )
        },
        totalSumOnRent() {
          return (
            this.state.incomeData.units.loan && this.state.incomeData.units.tool
              ?
              this.state.incomeData.units.loan.onRent + this.state.incomeData.units.tool.onRent : 0
          )
        },
        incomeLocales() {
          return {
            hyraImromeTitle: {
              day: this.incomeBox.dataset.hyraIncomeDay,
              week: this.incomeBox.dataset.hyraIncomeWeek,
              month: this.incomeBox.dataset.hyraIncomeMonth
            },
            day: this.incomeBox.dataset.today,
            week: this.incomeBox.dataset['week-2'],
            month: this.incomeBox.dataset.month
          }
        },
        packedLocales() {
          return {
            packedEarlier: this.packedBox.dataset.packedEarlier,
            day: this.incomeBox.dataset.today,
            week: this.incomeBox.dataset['week-2'],
            month: this.incomeBox.dataset.month
          }
        },
        deliveredLocales() {
          return {
            day: this.deliveredBox.dataset.today,
            week: this.deliveredBox.dataset['week-2'],
            month: this.deliveredBox.dataset.month,
          }
        }
      },
      watch: {
        interval() {
          this.intervalTabsDisabled = true
          this.loadingIncome = true
          this.loadingDelivered = true
          this.loadingPacked = true
          this.loadingOrdered = true
          this.loadingOrderedHtml = true
          this.loadingDeliveredHtml = true
          this.updateData()
        }
      }
    })
  </script>
@endsection


