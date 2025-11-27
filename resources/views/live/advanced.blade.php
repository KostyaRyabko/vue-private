@extends('layouts.stats', ['oofNavBar' => $oofNavBar])

@section('content')
  <div class="statistic-wrapper">
    <div id="app"></div>
  </div>
@endsection

@section('scripts')
  <script src="https://cdn.jsdelivr.net/npm/vue/dist/vue.js"></script>

  <script type="text/x-template" id="advanced-template">
    <div class="statistic-container">
      <div class="d-flex justify-content-between align-items-center">
        <div class="statistic-tabs">
          <input type="radio" id="sellers" value="sellers" v-model="selected">
          <label class='statistic-tab' for="sellers">Säljare</label>

          <input type="radio" id="customers" value="customers" v-model="selected">
          <label class='statistic-tab' for="customers">Kunder</label>
        </div>

        <div class="d-flex justify-content-start">
          <label style="padding-top:14px; margin-right: 10px">Från</label>
          <select v-model="from_year" class="form-select">
            <option v-for="year in years" :value="year">@{{ year}}</option>
          </select>

          <select v-model="from_month" class="form-select">
            <option v-for="month in months" :value="month.id">@{{ month.name }}</option>
          </select>
          <label style="padding-top:14px; margin-right: 10px; margin-left: 10px">till</label>
          <select v-model="to_month" class="form-select">
            <option v-for="month in months" :value="month.id">@{{ month.name }}</option>
          </select>
          <select v-model="to_year" class="form-select">
            <option v-for="year in years" :value="year">@{{ year}}</option>
          </select>
        </div>
      </div>


      <div class="statistic-row ">
        <div class="statistic-box delivery-box" style="overflow-x:scroll">
          <div class="d-flex flex-column">

            <template v-if="selected == 'sellers'">

              <div v-if="sellers.length">

                <button type="button" class="button is-primary" @click="getSellerReports()">Hämta statistik</button>
                <div style="overflow-x:scroll" v-for="seller in sellers">
                  <table class="table" :style="{width:!sellers_data?'100%':(200+getColumns.length*120)+'px'}">
                    <tr>
                      <th style="width: 200px">Säljare</th>
                      <template v-if="sellers_data">
                        <th v-for="column in getColumns" style="width: 120px;">
                          @{{ column.name }}
                        </th>
                      </template>
                    </tr>
                    <tr>
                      <td>
                        <input type="checkbox" :value="seller.id" v-model="sellers_selected"/> @{{ seller.name }}
                      </td>
                    </tr>
                    <template v-if="sellers_data && sellers_data[seller.id]">
                      <tr>
                        <td class="text-right">Antal fakturor</td>
                        <td v-for="column in getColumns" style="width: 120px;">
                          @{{ getByColumn(sellers_data[seller.id].invoices, column, 'amount') }}
                        </td>
                      </tr>
                      <tr>
                        <td class="text-right">Försäljning</td>
                        <td v-for="column in getColumns" style="width: 120px;">
                          @{{ formatSek(getByColumn(sellers_data[seller.id].invoices, column, 'sum')) }}
                        </td>
                      </tr>
                      <tr>
                        <td class="text-right">Kredit</td>
                        <td v-for="column in getColumns" style="width: 120px;">
                          <span style="color:red">
                          @{{ formatSek(getByColumn(sellers_data[seller.id].credits, column, 'sum')) }}
                            </span>
                        </td>
                      </tr>
                      <tr>
                        <td class="text-right">Bonus</td>
                        <td v-for="column in getColumns" style="width: 120px;">
                          <span style="color:orange">
                          @{{ formatSek(getByColumn(sellers_data[seller.id].bonuses, column, 'sum')) }}
                            </span>
                        </td>
                      </tr>
                      <tr>
                        <td class="text-right"><b>Summa</b></td>
                        <td v-for="column in getColumns" style="width: 120px;">
                          <b>
                            @{{ formatSek(
                            getByColumn(sellers_data[seller.id].invoices, column, 'sum') +
                            getByColumn(sellers_data[seller.id].credits, column, 'sum') +
                            getByColumn(sellers_data[seller.id].bonuses, column, 'sum')
                            ) }}
                          </b>
                        </td>
                      </tr>
                      <tr>
                        <td class="text-right">Ordrar</td>
                        <td v-for="column in getColumns" style="width: 120px;">
                          @{{ getOrdersAmount(sellers_data[seller.id].orders, column) }}
                        </td>
                      </tr>
                      <tr>
                        <td class="text-right">Dagar utan order</td>
                        <td v-for="column in getColumns" style="width: 120px;">
                          @{{ getDaysWithNoOrders(sellers_data[seller.id].orders, column) }}
                        </td>
                      </tr>
                    </template>

                  </table>
                </div>
              </div>
              <div v-else>
                Hämtar säljare...
              </div>
            </template>


            <template v-if="selected=='customers'">
              <button type="button" class="button is-primary" @click="getCustomerReports()">Hämta statistik</button>

              <div v-if="customers_data">
                <table class="table" :style="{width:!customers_data?'100%':(200+getColumns.length*120)+'px'}">
                  <tr>
                    <th>&nbsp;</th>
                    <th v-for="column in getColumns" style="width: 120px;">
                      @{{ column.name }}
                    </th>
                  </tr>
                  <tr>
                    <th>Antal nya kunder</th>
                    <td v-for="column in getColumns" style="width: 120px;">
                      @{{ getByColumn(customers_data.customers, column, 'amount') }}
                    </td>
                  </tr>
                  <tr>
                    <th>Antal aktiva kunder</th>
                    <td v-for="column in getColumns" style="width: 120px;">
                      @{{ getActiveCustomer(customers_data.orders, column) }}
                    </td>
                  </tr>
                  <tr>
                    <th>Antal skickade ordrar</th>
                    <td v-for="column in getColumns" style="width: 120px;">
                      @{{ getOrdersAmount(customers_data.orders, column) }}
                    </td>
                  </tr>
                </table>
              </div>

            </template>

          </div>

        </div>
      </div>

    </div>
  </script>


  <script>


    var app = new Vue({
      el: '#app',
      template: '#advanced-template',
      data: function () {
        return {
          selected: 'sellers',
          sellers: [],
          sellers_selected: [],
          from_month: 1,
          from_year: 2021,
          to_month: moment().month(),
          sellers_data: null,
          customers_data: null,
          to_year: 2022,
          years: [
            2020,
            2021,
            2022
          ],
          months: [
            {id: 1, name: 'Januari'},
            {id: 2, name: 'Februari'},
            {id: 3, name: 'Mars'},
            {id: 4, name: 'April'},
            {id: 5, name: 'Maj'},
            {id: 6, name: 'Juni'},
            {id: 7, name: 'Juli'},
            {id: 8, name: 'Augusti'},
            {id: 9, name: 'September'},
            {id: 10, name: 'Oktober'},
            {id: 11, name: 'November'},
            {id: 12, name: 'December'},
          ]
        }
      },
      created: function () {
        $.ajaxSetup({
          headers: {
            'X-CSRF-TOKEN': '{{csrf_token()}}'
          }
        });
        this.getSellers();
      },
      computed: {
        getColumns() {
          let columns = [];
          let start_month = this.from_month;
          let end_month = 12;
          for (let y = this.from_year; y <= this.to_year; y++) {
            if (y === this.to_year) {
              end_month = this.to_month;
            }
            if (y !== this.from_year) {
              start_month = 1;
            }
            for (let m = start_month; m <= end_month; m++) {
              columns.push({
                year: y,
                month: m,
                days: moment(y + "-" + m, "YYYY-M").daysInMonth(),
                name: y + '-' + m
              });
            }

          }
          return columns;
        },
      },

      methods: {

        getSellerReports: function () {
          let ids = this.sellers_selected.join(',');

          $.post('{{ route(locale(). '.stats.passThrough') }}', {
            comp: 'AdvancedStatistics/getSellerStatsByIds',
            encoded: JSON.stringify({
              ids: ids,
              from: this.from_year + '-' + this.from_month + '-01',
              to: this.to_year + '-' + this.to_month + '-01',
            })
          }).done((data) => {
            this.sellers_data = {};
            for (let seller_id in data) {
              Vue.set(this.sellers_data, seller_id, data[seller_id]);
            }
          });

        },

        getByColumn: function (data, column, key) {
          console.log(data);
          let my = data.filter(x => x.year == column.year && x.month == column.month);
          if (my && my[0]) {
            return my[0][key] ? Math.floor(my[0][key]) : 0;
          } else {
            return 0;
          }
        },

        getOrdersAmount: function (orders, column) {
          let my = orders.filter(x => x.year == column.year && x.month == column.month);
          let sum = 0;
          if (!my || !my[0]) return 0;
          my.forEach(o => {
            sum += +o.amount;
          });
          return sum;
        },

        getDaysWithNoOrders: function (orders, column) {
          let my = orders.filter(x => x.year == column.year && x.month == column.month);
          let sum = 0;
          if (!my || !my[0]) return column.days;
          return column.days - my.length;
        },

        formatSek: function (number) {
          return new Intl.NumberFormat('sv', {currency: 'SEK'}).format(Math.round(number));
        },

        getSellers: function () {
          $.post('{{ route(locale(). '.stats.passThrough') }}', {
            comp: 'AdvancedStatistics/listSellers'
          }).done((data) => {
            if (data) {
              this.sellers = data;
              console.log(this.sellers);
            }
          });
        },

        // CUSTOMERS

        getCustomerReports: function () {
          $.post('{{ route(locale(). '.stats.passThrough') }}', {
            comp: 'AdvancedStatistics/getCustomerStats',
            encoded: JSON.stringify({
              from: this.from_year + '-' + this.from_month + '-01',
              to: this.to_year + '-' + this.to_month + '-01',
            })
          }).done((data) => {
            this.customers_data = data;
          });
        },

        getActiveCustomer: function (orders, column) {
          let my = orders.filter(x => x.year == column.year && x.month == column.month);
          let sum = 0;
          if (!my || !my[0]) return 0;
          my.forEach(o => { sum++;});
          return sum;
        },


      }
    })


  </script>
@endsection


