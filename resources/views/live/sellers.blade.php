@extends('layouts.stats', ['oofNavBar' => $oofNavBar])

@section('content')
  <div class="statistic-wrapper">
    <div class='statistic-container'>

      <div class="row">
        <input type="hidden" value="{{ route(locale(). '.stats.getSellerStats') }}" data-sellers-stats-route disabled>
        <input type="hidden" value="{{ route(locale(). '.stats.getSellerReport') }}" data-sellers-chart-route disabled>
      </div>
      {{-- day week month | hyra material --}}
      <div class="d-flex justify-content-between align-items-center">
        <div class="statistic-tabs mb-1">
          <input type="radio" id="day" name="interval" value="day" checked>
          <label class='statistic-tab' for="day">{{ __('statistic.day') }}</label>
          <input type="radio" id="week" name="interval" value="week">
          <label class='statistic-tab' for="week">{{ __('statistic.week') }}</label>
          <input type="radio" id="month" name="interval" value="month">
          <label class='statistic-tab' for="month">{{ __('statistic.month') }}</label>

        </div>
        <div class="d-flex justify-content-start">
          <div
            id="show-more"
            class="statistic-info-row-title ml-3 mt-3"
            data-show-more="{{ __('seller.show_more') }}"
            data-hide="{{ __('seller.hide') }}"
            style="cursor: pointer;"
          >
            {{ __('seller.show_more') }} <img src="/assets/images/heroicons/outline/caret-down.svg" class="heroicon" alt="">
          </div>
        </div>
        <div class="mt-4">
          <div class="d-flex justify-content-end statistic-checkboxes">
            <input class="statistic-check" id='material' name='material' type="checkbox" style="display: none;" value="material" checked>
            <label class="checkbox-label d-flex align-items-center" for="material">
              <div class="checkbox-box mr-2">
                <svg width="10" height="8" viewBox="0 0 10 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M8.49222 0.329254C8.18642 0.329254 7.89902 0.448404 7.68272 0.664754L3.44677 4.9076L2.31777 3.7787C2.10162 3.5625 1.81422 3.4434 1.50852 3.4434C1.20276 3.4434 0.915365 3.5625 0.699164 3.77865C0.483014 3.9948 0.364014 4.2822 0.364014 4.5879C0.364014 4.8936 0.483014 5.181 0.699164 5.3971L2.63767 7.33561C2.85382 7.55181 3.14122 7.67091 3.44697 7.67091C3.75257 7.67091 4.04007 7.55175 4.25647 7.3354L9.30152 2.2831C9.74767 1.8368 9.74763 1.1107 9.30152 0.664404C9.08537 0.448304 8.79792 0.329254 8.49222 0.329254Z" fill="#208BC8" />
                </svg>
              </div>
              {{ __('statistic.material') }}
            </label>
            <input class="statistic-check" id='hyra' name='hyra' type="checkbox" style="display: none;" value="hyra" checked>
            <label class="checkbox-label ml-3 d-flex align-items-center" for="hyra">
              <div class="checkbox-box mr-2">
                <svg width="10" height="8" viewBox="0 0 10 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M8.49222 0.329254C8.18642 0.329254 7.89902 0.448404 7.68272 0.664754L3.44677 4.9076L2.31777 3.7787C2.10162 3.5625 1.81422 3.4434 1.50852 3.4434C1.20276 3.4434 0.915365 3.5625 0.699164 3.77865C0.483014 3.9948 0.364014 4.2822 0.364014 4.5879C0.364014 4.8936 0.483014 5.181 0.699164 5.3971L2.63767 7.33561C2.85382 7.55181 3.14122 7.67091 3.44697 7.67091C3.75257 7.67091 4.04007 7.55175 4.25647 7.3354L9.30152 2.2831C9.74767 1.8368 9.74763 1.1107 9.30152 0.664404C9.08537 0.448304 8.79792 0.329254 8.49222 0.329254Z" fill="#208BC8" />
                </svg>
              </div>
              {{ __('seller.hyra') }}
            </label>

            <!--
          <a href="{{route(locale().'.stats.advanced')}}" style="margin-left: 20px;">
            {{ __('seller.advanced_stats') }}
            </a>

-->

          </div>

          <input class="switch-button-checkbox" type="checkbox" name="delivered" id="swich" checked>
          <label class="switch-button-label" for="swich">
            <div class="col-6 text-center">{{ __('seller.created') }}</div>
            <div class="col-6 text-center">{{ __('seller.delivered') }}</div>
          </label>
        </div>
      </div>

      <div class="statistic-tabs mt-0" >


        <div id="custom-timeinterval" class="show-hide-block-with-animation">
          <div class="d-flex">
            <div class="form-field mt-3 col-6 text-center" style="padding-left: 0px">
              <label for="seller_date_c1">{{ __('seller.start_date') }}</label>
              <div class="d-flex">
                <input id="seller_date_c1" data-format="Y-m-d" class="form-input datepicker-seller-stats-day @error('delivery_date') border-danger @enderror d-block" name="day-interval" placeholder="____-__-__">
              </div>
            </div>

            <div class="form-field mt-3 col-6 text-center" style="padding-right: 0px">
              <label for="seller_date_c2">{{ __('seller.end_date') }}</label>
              <div class="d-flex">
                <input id="seller_date_c2" data-format="Y-m-d" class="form-input datepicker-seller-stats-day @error('delivery_date') border-danger @enderror d-block" name="day-interval" placeholder="____-__-__">
              </div>
            </div>

          </div>
          <div class="d-flex justify-content-center" style="position: relative">
            <input type="radio" id="date-day" name="interval" value="custom">
            <label style="width: 100%" class='statistic-tab date-interval-button' for="date-day">{{ __('seller.date_interval') }}</label>
          </div>
        </div>

        <div id="date-timeinterval" class="show-hide-block-with-animation d-none">
          <div class="d-flex">
            <div class="form-field mt-3 col-6 text-center" style="padding-left: 0px">
              <label for="seller_date1">{{ __('seller.start_date') }}</label>
              <div class="d-flex">
                <div id="minus_1" class="d-flex align-items-center m-2" style="cursor: pointer;">
                  <img src="/assets/images/heroicons/outline/minus.svg" class="heroicon" alt="">
                </div>
                <input id="seller_date1" data-format="Y-m-d" class="form-input datepicker-seller-stats @error('delivery_date') border-danger @enderror d-block" name="month-interval" placeholder="____-__">
                <div id="plus_1" class="d-flex align-items-center m-2" style="cursor: pointer;">
                  <img src="/assets/images/heroicons/outline/plus.svg" class="heroicon" alt="">
                </div>
              </div>
            </div>

            <div class="form-field mt-3 col-6 text-center" style="padding-right: 0px">
              <label for="seller_date2">{{ __('seller.end_date') }}</label>
              <div class="d-flex">
                <div id="minus_2" class="d-flex align-items-center m-2" style="cursor: pointer;">
                  <img src="/assets/images/heroicons/outline/minus.svg" class="heroicon" alt="">
                </div>
                <input id="seller_date2" data-format="Y-m-d" class="form-input datepicker-seller-stats @error('delivery_date') border-danger @enderror d-block" name="month-interval" placeholder="____-__">
                <div id="plus_2" class="d-flex align-items-center m-2" style="cursor: pointer;">
                  <img src="/assets/images/heroicons/outline/plus.svg" class="heroicon" alt="">
                </div>
              </div>
            </div>

          </div>
          <div class="d-flex justify-content-center" style="position: relative">
            <input type="radio" id="date" name="interval" value="date">
            <label style="width: 100%" class='statistic-tab date-interval-button' for="date">{{ __('seller.date_interval') }}</label>
          </div>
        </div>

        <div id="week-timeinterval" class="show-hide-block-with-animation d-none">
          <div class="d-flex">
            <div class="form-field mt-3 col-6 text-center" style="padding-left: 0px">
              <label for="seller_week1">{{ __('seller.start_date') }} </label>
              <div class="d-flex">
                <div id="week_minus_1" class="d-flex align-items-center m-2" style="cursor: pointer;">
                  <img src="/assets/images/heroicons/outline/minus.svg" class="heroicon" alt="">
                </div>
                <input id="seller_week1" data-format="Y-m-d" class="form-input datepicker-seller-stats-week @error('delivery_date') border-danger @enderror d-block" name="week-interval" placeholder="____-__-__">
                <div id="week_plus_1" class="d-flex align-items-center m-2" style="cursor: pointer;">
                  <img src="/assets/images/heroicons/outline/plus.svg" class="heroicon" alt="">
                </div>
              </div>
            </div>

            <div class="form-field mt-3 col-6 text-center" style="padding-right: 0px">
              <label for="seller_week2">{{ __('seller.end_date') }}</label>
              <div class="d-flex">
                <div id="week_minus_2" class="d-flex align-items-center m-2" style="cursor: pointer;">
                  <img src="/assets/images/heroicons/outline/minus.svg" class="heroicon" alt="">
                </div>
                <input id="seller_week2" data-format="Y-m-d" class="form-input datepicker-seller-stats-week @error('delivery_date') border-danger @enderror d-block" name="week-interval" placeholder="____-__-__">
                <div id="week_plus_2" class="d-flex align-items-center m-2" style="cursor: pointer;">
                  <img src="/assets/images/heroicons/outline/plus.svg" class="heroicon" alt="">
                </div>
              </div>
            </div>
          </div>
          <div class="d-flex justify-content-center" style="position: relative">
            <input type="radio" id="weeks" name="interval" value="weeks">
            <label style="width: 100%" class='statistic-tab date-interval-button' for="weeks">{{ __('seller.date_interval') }}</label>
          </div>
        </div>


      </div>

      <div class="row no-gutters" id="seller-stats-template">
        {{-- template for ajax --}}

        <div class="seller-stats-template" style="opacity: 0;" style="min-height: 300px;">
          <div class="d-flex">
            <div class="statistic-table-title d-flex" style="width: 23.5%" data-sorting="off" data-name="">
              {{ __('seller.name') }}
              <div style="display: flex; flex-direction: column; margin-left: 5px" data-sort-icon="">
                <img src="/assets/images/heroicons/outline/caret-up.svg" class="heroicon" alt="" style="height: 10px">
                <img src="/assets/images/heroicons/outline/caret-down.svg" class="heroicon" alt="" style="height: 10px">
              </div>
            </div>
            <div class="statistic-table-title d-flex" style="width: 15.5%" data-sorting="off" data-price="">
              {{ __('seller.revenue') }}
              <div style="display: flex; flex-direction: column; margin-left: 5px" data-sort-icon="">
                <img src="/assets/images/heroicons/outline/caret-up.svg" class="heroicon" alt="" style="height: 10px">
                <img src="/assets/images/heroicons/outline/caret-down.svg" class="heroicon" alt="" style="height: 10px">
              </div>
            </div>
            <div class="statistic-table-title d-flex" style="width: 11.5%" data-sorting="off" data-tb="">
              {{ __('seller.tb') }}
              <div style="display: flex; flex-direction: column; margin-left: 5px" data-sort-icon="">
                <img src="/assets/images/heroicons/outline/caret-up.svg" class="heroicon" alt="" style="height: 10px">
                <img src="/assets/images/heroicons/outline/caret-down.svg" class="heroicon" alt="" style="height: 10px">
              </div>
            </div>
            <div class="statistic-table-title d-flex" style="width: 11.5%" data-sorting="off" data-tg="">
              {{ __('seller.tg') }}
              <div style="display: flex; flex-direction: column; margin-left: 5px" data-sort-icon="">
                <img src="/assets/images/heroicons/outline/caret-up.svg" class="heroicon" alt="" style="height: 10px">
                <img src="/assets/images/heroicons/outline/caret-down.svg" class="heroicon" alt="" style="height: 10px">
              </div>
            </div>
            <div class="statistic-table-title d-flex" style="width: 10.5%" data-sorting="off" data-orders="">
              {{ __('seller.orders') }}
              <div style="display: flex; flex-direction: column; margin-left: 5px" data-sort-icon="">
                <img src="/assets/images/heroicons/outline/caret-up.svg" class="heroicon" alt="" style="height: 10px">
                <img src="/assets/images/heroicons/outline/caret-down.svg" class="heroicon" alt="" style="height: 10px">
              </div>
            </div>
            <div class="statistic-table-title d-flex" style="width: 12.5%" data-sorting="off" data-customers="">
              {{ __('seller.total_customers_top_part') }} <br/> {{ __('seller.total_customers_bottom_part') }}
              <div style="display: flex; flex-direction: column; margin-left: 5px" data-sort-icon="">
                <img src="/assets/images/heroicons/outline/caret-up.svg" class="heroicon" alt="" style="height: 10px">
                <img src="/assets/images/heroicons/outline/caret-down.svg" class="heroicon" alt="" style="height: 10px">
              </div>
            </div>
            <div class="statistic-table-title d-flex" style="width: 12.5%" data-sorting="off" data-active-customers="">
              {{ __('seller.active_customers_top_part') }} <br/> {{ __('seller.total_customers_bottom_part') }}
              <div style="display: flex; flex-direction: column; margin-left: 5px" data-sort-icon="">
                <img src="/assets/images/heroicons/outline/caret-up.svg" class="heroicon" alt="" style="height: 10px">
                <img src="/assets/images/heroicons/outline/caret-down.svg" class="heroicon" alt="" style="height: 10px">
              </div>
            </div>
            <div class="statistic-table-title d-flex" style="width: 3.5%"></div>
          </div>
          <!-- need to reverse array to apply proper colors -->
          {% set i = 0 %}
          {% for row in data %}
          {% set i = i + 1 %}
          <div data-row="">
            <div class="seller-block statistic-table-row d-flex data-row" style="cursor: pointer;">
              <div class="statistic-table-text" data-name="" style="width: 23.5%"><label class="colored-name" style="cursor: pointer; color: @{{ row.color }};" for="@{{ row.name }}"><span>@{{ row.name }}</span><input id="@{{ row.name }}" type="hidden" value="@{{ row.name }}"></label></div>
              <div class="statistic-table-text" data-price="" style="width: 15.5%" ><span> @{{ row.price }} </span>
                <div class="statistic-table-text-modal">
                  {{ __('statistic.material') }}: @{{row.materialPrice}}
                  <br>
                  {{ __('seller.hyra') }}: @{{row.toolPrice}}
                </div>
              </div>
              <div class="statistic-table-text" data-tb="" style="width: 11.5%">@{{ row.tb }}</div>
              <div class="statistic-table-text" data-tg="" style="width: 11.5%">@{{ row.tg }}</div>
              <div class="statistic-table-text" data-orders="" style="width: 10.5%">@{{ row.orders }}</div>
              <div class="statistic-table-text" data-customers="" style="width: 12.5%">@{{ row.customers }}</div>
              <div class="statistic-table-text" data-active-customers="" style="width: 12.5%">@{{ row.activeCustomers }}</div>
              <div class="statistic-table-text text-right" style="width: 3.5%;cursor:pointer">
                <svg width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M0 0.749985L7.00003 8.25002L14 0.749985H0Z" fill="#9A9A9A" />
                </svg>
              </div>
            </div>

            <div class="hide-block d-none">
              <div class="statistic-table-row">
                {% for day, r in row.days %}
                <div class="d-flex">
                  <div style="width: 23.5%;color: #00afea;" class="statistic-table-text" data-week="{{ __('statistic.week') }}">@{{ day }}</div>
                  <div style="width: 15.5%"; class="statistic-table-text">@{{ r.price }}</div>
                  <!-- <div style="width: 11.5%" class="statistic-table-text">@{{ r.kostnad }}</div> -->
                  <div style="width: 11.5%" class="statistic-table-text">@{{ r.tb }}</div>
                  <div style="width: 12.5%" class="statistic-table-text">@{{ r.tg }}</div>
                  <div style="width: 10.5%" class="statistic-table-text">@{{ r.orders }}</div>
                  <div style="width: 12.5%" class="statistic-table-text">@{{ r.customers }}</div>
                  <div style="width: 12.5%" class="statistic-table-text">@{{ r.activeCustomers }}</div>
                  <div style="width: 3.5%;"></div>
                </div>

                {% endfor %}
              </div>
            </div>

          </div>
          {% endfor %}
          {{-- тут должны быть общие цыфры --}}
          <div id="total-amount" class="seller-block statistic-table-row d-flex data-row">
            <div class="statistic-table-text" style="width: 23.5%"><label class="colored-name" style="cursor: pointer;" for="@{{ i }}">{{ __('seller.total_title') }}<input id="@{{ i }}" type="hidden" value="@{{ row.name }}"></label></div>
            <div class="statistic-table-text" data-price="" style="width: 15.5%" >0</div>
            <div class="statistic-table-text" data-tb="" style="width: 11.5%">0</div>
            <div class="statistic-table-text" data-tg="" style="width: 11.5%">0</div>
            <div class="statistic-table-text" data-orders="" style="width: 10.5%">0</div>
            <div class="statistic-table-text" data-customers="" style="width: 12.5%">0</div>
            <div class="statistic-table-text" data-active-customers="" style="width: 12.5%">0</div>
            <div class="statistic-table-text" style="width: 3.5%;">
              {{-- <svg width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 0.749985L7.00003 8.25002L14 0.749985H0Z" fill="#9A9A9A" />
              </svg> --}}
            </div>
          </div>

        </div>

        <div class="seller-stats-template" style="opacity: 0;" style="min-height: 300px;">
          {% set i = 0 %}
          {% for row in data %}
          {% set i = i + 1 %}
          {{-- тут должно быть описание карточки mobile --}}
          <div class="record-item">
            <div class="d-flex flex-wrap">
              <div class="col-12 m-3">
                <div class="record-title">{{ __('seller.name') }}</div>
                <div>
                  <label for="@{{ i }}">@{{ row.name }}</label>
                </div>
              </div>
              <div class="col-4 m-3">
                <div class="record-title">{{ __('seller.revenue') }}</div>
                <div>@{{ row.price }}</div>
              </div>
              <div class="col-4 m-3">
                <div class="record-title">{{ __('seller.tb') }}</div>
                <div>@{{ row.tb }}</div>
              </div>
              <div class="col-4 m-3">
                <div class="record-title">{{ __('seller.tg') }}</div>
                <div>@{{ row.tg }}</div>
              </div>
              <div class="col-4 m-3">
                <div class="record-title">{{ __('seller.orders') }}</div>
                <div>@{{ row.orders }}</div>
              </div>
              <div class="col-4 m-3">
                <div class="record-title">{{ __('seller.total_customers_top_part') }} <br/> {{ __('seller.total_customers_bottom_part') }}</div>
                <div>@{{ row.customers }}</div>
              </div>
              <div class="col-4 m-3">
                <div class="record-title">{{ __('seller.active_customers_top_part') }} <br/> {{ __('seller.total_customers_bottom_part') }}</div>
                <div>@{{ row.activeCustomers }}</div>
              </div>
            </div>

            <div class="hide-block d-none" style="border-top: 1px solid rgba(196, 196, 196, 0.5)">
              {% for day, r in row.days %}
              <div style="border-top: 1px solid rgba(196, 196, 196, 0.5)">

                <h6 class="ml-4 mt-2">@{{ day }}</h6>
                {{-- <div class="col-3 m-3">
                  <div class="record-title">Date</div>
                  <div></div>
                </div> --}}
                <div class="d-flex flex-wrap">
                  <div class="col-3 m-3">
                    <div class="record-title">{{ __('seller.revenue') }}</div>
                    <div>@{{ r.price }}</div>
                  </div>
                  <div class="col-3 m-3">
                    <div class="record-title">{{ __('seller.tb') }}</div>
                    <div>@{{ r.tb }}</div>
                  </div>
                  <div class="col-3 m-3">
                    <div class="record-title">{{ __('seller.tg') }}</div>
                    <div>@{{ r.tg }}</div>
                  </div>
                  <div class="col-3 m-3">
                    <div class="record-title">{{ __('seller.orders') }}</div>
                    <div>@{{ r.orders }}</div>
                  </div>
                  <div class="col-3 m-3">
                    <div class="record-title">{{ __('seller.total_customers_top_part') }} <br/> {{ __('seller.total_customers_bottom_part') }}</div>
                    <div>@{{ r.customers }}</div>
                  </div>
                  <div class="col-3 m-3">
                    <div class="record-title">{{ __('seller.active_customers_top_part') }} <br/> {{ __('seller.total_customers_bottom_part') }}</div>
                    <div>@{{ r.activeCustomers }}</div>
                  </div>
                </div>
              </div>
              {% endfor %}
            </div>

          </div>
          {% endfor %}

          <div class="record-item">
            <h3>{{ __('seller.total_title') }}</h3>
            <div class="d-flex flex-wrap">
              <div class="col-3 m-3">
                <div class="record-title">{{ __('seller.revenue') }}</div>
                <div data-price="">0</div>
              </div>
              <div class="col-3 m-3">
                <div class="record-title">{{ __('seller.tb') }}</div>
                <div data-tb="">0</div>
              </div>
              <div class="col-3 m-3">
                <div class="record-title">{{ __('seller.tg') }}</div>
                <div data-tg="">0</div>
              </div>
              <div class="col-3 m-3">
                <div class="record-title">{{ __('seller.orders') }}</div>
                <div data-orders="">0</div>
              </div>
              <div class="col-3 m-3">
                <div class="record-title">{{ __('seller.total_customers_top_part') }} <br/> {{ __('seller.total_customers_bottom_part') }}</div>
                <div data-customers="">0</div>
              </div>
              <div class="col-3 m-3">
                <div class="record-title">{{ __('seller.active_customers_top_part') }} <br/> {{ __('seller.total_customers_bottom_part') }}</div>
                <div data-active-customers="">0</div>
              </div>
            </div>
          </div>
        </div>

        {{-- / template for ajax --}}
      </div>

      {{-- sellers --}}
      <div class='statistic-table mb-4' data-device="pc" id="seller-stats-pc"></div>
      <div class="seller-mobile statistic-table" data-device="mobile" id="seller-stats-mobile"></div>
      {{-- <div id="stats-by-days"></div> --}}

      {{-- два нижних блока --}}
      <div id="inconme-chart-and-oders-lines" class="statistic-row seller-revenue-order align-items-start mt-4">

        {{-- revenue --}}
        <div class="statistic-box flex-3 box-fix">
          <div class='d-flex justify-content-between align-items-center mb-4 flex-wrap'>
            <h2 class='statistic-box-title'>{{ __('seller.revenue') }}</h2>
            <ul class="statistic-box-users-list m-0 flex-wrap statistic" id="statisticBox">
            </ul>
          </div>
          <div class="statistic-box-content">
            <div id="stats-chart"></div>
          </div>
          <div class="d-flex ml-3">
            <div class="statistic-info-row-title">Total</div>:
            <div id="chart-total">100500</div>
          </div>
        </div>

        {{-- order --}}
        <div class="statistic-box order flex-2 box-fix">
          <div class='d-flex justify-content-between align-items-center mb-4'>
            <h2 class='statistic-box-title'>{{ __('statistic.orders_block_title') }}</h2>
          </div>

          <div id='order_lines' class="statistic-box-content"></div>

          <div class="d-flex mt-5">
            <div class="statistic-info-row-title">{{__('seller.total-orders')}}: </div> <div id="order_total"></div>
          </div>

        </div>
      </div>
    </div>
  </div>
@endsection
