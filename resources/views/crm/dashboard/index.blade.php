@extends('layouts.app')

@section('content')
<div class="wrapper">

  <h2 class="ml-3">{{__('crm.welcome')}} {{ $sellerName }}</h2>

  <div class="crm-start-page-grid">

    <div id="todos" class="crm-box todos">
      <div class="d-flex justify-content-between">
        <div id="todos-tabs">
{{--          tabs--}}
        </div>

        <div>
          <a
            class="crm-company-info-tab"
            href="{{ route(locale().'.todo-index')}}"
            id="on-calendar-link"
          >
            <img src="/assets/images/heroicons/solid/calendar-days.svg" class="heroicon-align-vertical" alt="">
          </a>
        </div>

      </div>


      <div id="todo-tabs-body">
{{--        tabs body--}}
      </div>
    </div>

    <div class="crm-box user-info">

      <h4>{{ __('crm.sales')  }}</h4>

      @php
      $price = $stats->price ?? 0;
      $tb = $stats->tb ?? 0;
      $tg = $price == 0 ? 0 : (($tb / $price) * 100);
      @endphp

      <div class="d-flex justify-content-between">

        <div class="crm-square-box flex-2" style="color: #649e30;">
          <div class="font-size-13" style="opacity: 0.6;">{{ __('seller.revenue') }}</div>
          <div>{{ number_format(round($price), 0, '.', ' ') }} kr</div>
        </div>

        <div class="crm-square-box flex-2 ml-2 mr-2" style="color: #f2555c">
          <div class="font-size-13" style="opacity: 0.6;">TB</div>
          <div>{{ number_format(round($tb), 0, '.', ' ') }} kr</div>
        </div>

        <div class="crm-square-box flex-2" style="color: #4c6771;">
          <div class="font-size-13" style="opacity: 0.6;">TG</div>
          <div>{{ round($tg, 1) }} %</div>
        </div>


      </div>

{{--      <div>--}}
{{--        {{ __('seller.revenue') }}: {{ round($price) }} kr--}}
{{--      </div>--}}

{{--      <div>--}}
{{--        TB: {{ round($tb) }} kr--}}
{{--      </div>--}}

{{--      <div>--}}
{{--        TG: {{ round( ($tb / ($price != 0 ?: 1)) * 100) }} %--}}
{{--      </div>--}}
    </div>

    <div class="crm-box clients">
      <div id="companies">
        <h4>{{__('crm.your_clients')}}</h4>
      </div>
    </div>



    <div id="coo" class="crm-box coo">

      <h4>{{__('crm.top_listor')}}</h4>

      <div class="d-flex">
        <button class="crm-company-info-tab mr-2" data-tab-btn="companies"> {{__('crm.companies')}} </button>
        <button class="crm-company-info-tab mr-2" data-tab-btn="objects"> {{__('crm.objects')}} </button>
        <button class="crm-company-info-tab mr-2" data-tab-btn="orders"> {{__('crm.orders')}} </button>
      </div>

      <div class="" data-tab-block="companies">
        <div id="top-customers" class="mt-4">
          {{--          <h4>Top Companies</h4>--}}
          <table class="crm-table d-none d-sm-table">
            <thead>
            <th>{{__('crm.companies')}}</th>
            <th>{{__('crm.seller')}}</th>
            <th>{{ __('seller.revenue') }}</th>
            </thead>
            <tbody class="company-table"></tbody>
          </table>

          <div class="d-sm-none"></div>

        </div>
      </div>

      <div class="d-none" data-tab-block="objects">
        <div id="top-objects" class="mt-4">
{{--          <h4>Top Objects</h4>--}}

          <table class="crm-table d-none d-sm-table">
            <thead>
            <th>{{__('crm.objects')}}</th>
            <th>{{__('crm.customer')}}</th>
            <th>{{__('crm.seller')}}</th>
            <th>{{ __('seller.revenue') }}</th>
            </thead>
            <tbody class="company-table"></tbody>
          </table>

          <div class="d-sm-none"></div>

        </div>
      </div>

      <div class="d-none" data-tab-block="orders">
        <div id="top-orders" class="mt-4">
{{--          <h4>Top Orders</h4>--}}
          <table class="crm-table d-none d-sm-table">
            <thead>
            <th>№</th>
            <th>{{__('crm.customer')}}</th>
            <th>{{__('crm.seller')}}</th>
            <th>{{ __('seller.revenue') }}</th>
            </thead>
            <tbody class="company-table"></tbody>
          </table>

          <div class="d-sm-none"></div>

        </div>
      </div>
    </div>

    <div class="crm-box top-sellers">

      <div class="ml-2">
        <h4>{{__('crm.top_sellers')}}</h4>

        <div class="d-flex mb-2">
          <div class="mr-3">
            <input id="c_totalt" type="checkbox" class="checkbox-as-button" checked>
            <label for="c_totalt" style="background: #6999b5;">{{__('crm.totalt')}}</label>
          </div>

          <div class="mr-3">
            <input id="c_material" type="checkbox" class="checkbox-as-button" checked>
            <label for="c_material" style="background: #f2555c;">{{__('crm.material')}}</label>
          </div>

          <div>
            <input id="c_hyra" type="checkbox" class="checkbox-as-button" checked>
            <label for="c_hyra" style="background: #649e30;">{{__('crm.hyra')}}</label>
          </div>
        </div>

        <div id="top-sellers">

        </div>

      </div>
    </div>

  </div>

  <div class="modal micromodal-slide" id="modal-active-clients" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-active-clients">
        <header class="modal__header">
          <h2 class="crm-modal-title" id="modal-active-clients-title">
            {{__('crm.active')}}
          </h2>
          <button class="modal__close modal__close_one" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <main class="modal__content">
          <div style="max-height: 400px; overflow: auto">
            <table id="modal-active-clients-content" class="crm-table">
              <thead>
                <th>{{__('crm.seller_name')}}</th>
              </thead>
              <tbody class="company-table"></tbody>
            </table>
          </div>
        </main>
        <footer class="modal__footer">
          <button class="modal__btn modal__close_one" data-micromodal-close aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
        </footer>
      </div>
    </div>
  </div>

  <div class="modal micromodal-slide" id="modal-inactive-clients" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-inactive-clients">
        <header class="modal__header">
          <h2 class="crm-modal-title" id="modal-inactive-clients-title">
            {{__('crm.inactive')}}
          </h2>
          <button class="modal__close modal__close_one" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <main class="modal__content">
          <div style="max-height: 400px; overflow: auto">
            <table id="modal-inactive-clients-content" class="crm-table">
              <thead>
                <th>{{__('crm.seller_name')}}</th>
              </thead>
              <tbody class="company-table"></tbody>
            </table>
          </div>
        </main>
        <footer class="modal__footer">
          <button class="modal__btn modal__close_one" data-micromodal-close aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
        </footer>
      </div>
    </div>
  </div>

</div>
@endsection
@push('scripts')
      <script>
        // $(function() {
        const getTop = () => {
          $.ajax({
            type: 'get',
            url: "{{ route(locale().'.crm-dashboard-top')}}",
            success: function (data) {

              renderCooBlock(data)
            }
          });
        }
        getTop();

        const getSellersInfo = () => {
          $.ajax({
            type: 'get',
            url: "{{ route(locale().'.crm-dashboard-top-sellers')}}",
            success: function (data) {

              renderTopSellersBlock(data.sellers)
            }
          });
        }
        getSellersInfo();

        const getCompanies = () => {
          $.ajax({
            type: 'get',
            url: "{{ route(locale().'.crm-dashboard-companies')}}",
            success: function (data) {

              let sellers = `
                <div class="d-flex justify-content-between">

                  <div
                    class="crm-square-box flex-2 mr-2"
                    style="color: #649e30; cursor: pointer;"
                    data-micromodal-trigger="modal-active-clients"
                  >
                    <div class="font-size-13 text-center" style="opacity: 0.6;">{{__('crm.active')}}</div>
                    <div class="text-center">${data.active.count}</div>
                  </div>

                  <div
                    class="crm-square-box flex-2"
                    style="color: #f2555c; cursor: pointer;"
                    data-micromodal-trigger="modal-inactive-clients"
                  >
                    <div class="font-size-13 text-center" style="opacity: 0.6;">{{__('crm.inactive')}}</div>
                    <div class="text-center">${data.inactive.count}</div>
                  </div>


                    {{--<div style="cursor: pointer;" data-micromodal-trigger="modal-active-clients">{{__('crm.active')}}: ${data.active.count}</div>--}}
                    {{--<div style="cursor: pointer;" data-micromodal-trigger="modal-inactive-clients">{{__('crm.inactive')}}: ${data.inactive.count}</div>--}}
                </div>`

              let activeSellers = ''
              Object.values(data.active.companies).forEach((seller) => {
                activeSellers += `<tr><td>${seller.name}</td></tr>`
              })

              let inactiveSellers = ''
              Object.values(data.inactive.companies).forEach(seller => {
                inactiveSellers += `
                    <tr>
                        <td>
                            <a href="${seller.url}">${seller.name}</a>
                        </td>
                    </tr>`
                  });

              $('#companies').append(sellers);

              $('#modal-active-clients-content tbody')
                .append(activeSellers)

              $('#modal-inactive-clients-content tbody')
                .append(inactiveSellers)

              MicroModal.init({
                disableScroll: true,
                disableFocus: false,
                awaitOpenAnimation: false,
                awaitCloseAnimation: false,
              })

            }
          });
        }
        getCompanies();

        const getTodoList = () => {
          $.ajax({
            type: 'get',
            url: "{{ route(locale().'.crm-dashboard-todos')}}",
            success: function (data) {
              renderTodosBlock(data)
            }
          });
        }
        getTodoList();

        const tabsShowHide = (ID_Of_HTML_Element) => {
          const element = document.getElementById(ID_Of_HTML_Element),
            btns = element.querySelectorAll('[data-tab-btn]')

            btns.forEach(btn => {
            btn.addEventListener('click', e => {
              btns.forEach(item => {
                if (item == e.target) {
                  item.classList.add('active')
                } else {
                  item.classList.remove('active')
                }
              })

              element.querySelectorAll('[data-tab-block]').forEach(tabBlock => {
                if (tabBlock.dataset.tabBlock != btn.dataset.tabBtn) {
                  tabBlock.classList.add('d-none')
                } else {
                  tabBlock.classList.remove('d-none')
                }
              })
            })
          })

          btns[0].classList.add('active')
        }

        tabsShowHide('coo')

        const checkDateRepeatedEveryWeek = (dateStr) => {
          if(moment(dateStr).format('e') == moment().format('e')) {
            return true
          }
          return false
        }

        const checkDateRepeatedEveryMonth = (dateStr) => {
          if(moment(dateStr).format('DD') == moment().format('DD')) {
            return true
          }
          return false
        }

        const checkDateRepeatedEveryYear = (dateStr) => {
          if(
            moment(dateStr).format('MM') == moment().format('MM') &&
            moment(dateStr).format('DD') == moment().format('DD')
            ) {
            return true
          }
          return false
        }

        const sortFunction = (a,b) => {
          var dateA = moment({hour :a.sortItemHour, minute :a.sortItemMinute}).unix();
          var dateB = moment({hour :b.sortItemHour, minute :b.sortItemMinute}).unix();
          return dateA > dateB ? 1 : -1;
        };

        const renderTodosBlock = (todosArr) => {

          const tabs = document.getElementById('todos-tabs'),
            tabsBody = document.getElementById('todo-tabs-body')

          todosArr.forEach((item, ii) => {

            const tab = `<button class="crm-company-info-tab mb-1 mr-2" data-tab-btn="${item.type.id}"> ${item.type.name} </button>`

            let todosHTMLAppearance = `<div class="mt-3" style="border-top: 2px solid ${item.type.color};">`

            item.todos.forEach((todo, i) => {

              if (todo.repeated_every_day == 1) {
                if(item.type.id == 0){
                  item.todos[i]['isView'] = true

                  let isView = (moment().unix()<=moment(todo.repeat_to_date).unix())? true : false;

                  if(isView) {
                    item.todos[i]['isViewMainPage'] = isView;
                  }
                } else {
                  let isView = (moment().unix()<=moment(todo.repeat_to_date).unix())? true : false;
                  if(isView) {
                    let checkTime = moment(todo.task_date_start).format('HH:mm')
                    let timeNow = moment().format('HH:mm')
                    item.todos[i]['isView'] = checkTime > timeNow;
                  }
                }
              } else if (todo.repeated_every_week == 1) {
                if(item.type.id == 0){
                  let isView = (moment().unix()<=moment(todo.repeat_to_date).unix())? true : false;

                  if(isView) {
                    let getWeekDay = moment(todo.task_date_start).weekday()
                    let getWeekDayToday = moment().weekday()

                    if(getWeekDay == getWeekDayToday) {
                      item.todos[i]['isViewMainPage'] = isView;
                    }
                  }
                } else {
                  let isView = (moment().unix()<=moment(todo.repeat_to_date).unix()) ? true : false;

                  if(isView) {
                    let getWeekDay = moment(todo.task_date_start).weekday()
                    let getWeekDayToday = moment().weekday()

                    if(getWeekDay == getWeekDayToday) {
                      let checkTime = moment(todo.task_date_start).format('HH:mm')
                      let timeNow = moment().format('HH:mm')
                      item.todos[i]['isView'] = checkTime > timeNow;
                    }
                  }
                }
              } else if (todo.repeated_every_month == 1) {
                if(item.type.id == 0){
                  let isView = (moment().unix()<=moment(todo.repeat_to_date).unix()) ? true : false;
                  if(isView) {
                    let lastDayOfMonthTodo = moment(todo.task_date_start).endOf('month').format('D')
                    let lastDayOfCurrentMonth = moment().endOf('month').format('D')
                    let day = moment(todo.task_date_start).format('D');
                    let toDay = moment().format('D')

                    if(day == toDay) {
                      item.todos[i]['isViewMainPage'] = isView;
                    }

                    if(lastDayOfMonthTodo !=lastDayOfCurrentMonth) {
                      if(toDay > day) {
                        item.todos[i]['isViewMainPage'] = isView;
                      }
                    }
                  }
                } else {
                  let isView = (moment().unix()<=moment(todo.repeat_to_date).unix()) ? true : false;

                  if(isView) {
                    let lastDayOfMonthTodo = moment(todo.task_date_start).endOf('month').format('D')
                    let lastDayOfCurrentMonth = moment().endOf('month').format('D')
                    let day = moment(todo.task_date_start).format('D');
                    let toDay = moment().format('D')

                    if(day == toDay) {
                      let checkTime = moment(todo.task_date_start).format('HH:mm')
                      let timeNow = moment().format('HH:mm')
                      item.todos[i]['isView'] = checkTime > timeNow;
                    }

                    if(lastDayOfMonthTodo !=lastDayOfCurrentMonth) {
                      if(toDay > day) {
                        let checkTime = moment(todo.task_date_start).format('HH:mm')
                        let timeNow = moment().format('HH:mm')
                        item.todos[i]['isView'] = checkTime > timeNow;
                      }
                    }
                  }
                }
              } else if (todo.repeated_every_year == 1) {
                if(item.type.id == 0){
                  let isView = (moment().unix()<=moment(todo.repeat_to_date).unix()) ? true : false;

                  if(isView) {
                      let dayStart =  moment(todo.task_date_start).endOf('month').format('D')
                      let monthStart =  moment(todo.task_date_start).endOf('month').format('M')
                      let toDay = moment().format('D')
                      let toMonth = moment().format('M')
                      if(dayStart == toDay && monthStart == toMonth) {
                        tem.todos[i]['isViewMainPage'] = isView;
                      }
                  }
                } else {
                  let isView = (moment().unix()<=moment(todo.repeat_to_date).unix()) ? true : false;

                  if(isView) {
                    let dayStart =  moment(todo.task_date_start).endOf('month').format('D')
                    let monthStart =  moment(todo.task_date_start).endOf('month').format('M')
                    let toDay = moment().format('D')
                    let toMonth = moment().format('M')

                    if(dayStart == toDay && monthStart == toMonth) {
                      let checkTime = moment(todo.task_date_start).format('HH:mm')
                      let timeNow = moment().format('HH:mm')
                      item.todos[i]['isView'] = checkTime > timeNow;
                    }
                  }
                }
              } else {
                if(item.type.id == 0){
                  item.todos[i]['isView'] = true
                } else {
                  item.todos[i]['isView'] = (moment().unix()<=moment(todo.task_date_start).unix())? true : false;
                }
              }
              item.todos[i]['sortItemHour'] = moment(todo.task_date_start).format('HH');
              item.todos[i]['sortItemMinute'] = moment(todo.task_date_start).format('mm');
            })
            console.log(item)
            item.todos.sort(sortFunction)

            item.todos.forEach((todo, i) => {
              let timeToday = moment().unix()
              let repeatToDate = moment(todo.repeat_to_date).unix()
              let dateInterval = moment(todo.task_date_start).format('YYYY-MM-DD')
              let dateIntervalToday = moment().format('YYYY-MM-DD')
              let timeIntervalStart = moment(todo.task_date_start).format('HH:mm')
              let timeIntervalEnd = moment(todo.task_date_end).format('HH:mm')
              let tempTimeV = moment(todo.task_date_end).unix()
              let timeEnd = moment(todo.task_date_end)
              let repeatToDateEndToday = moment({
                hour :timeEnd.hour(),
                minute :timeEnd.minute(),
                second :timeEnd.second()
              }).unix()

              if (item.type.id == 0) {
                if(todo.isViewMainPage) {
                  todosHTMLAppearance += `
                  <div class="d-flex justify-content-between mt-2 pt-2 pl-2">
                      <div>${todo.header}</div>
                      <div class="d-flex">
                    `
                  if(ii === 0){
                    todosHTMLAppearance += `
                        <div class="mr-3">${todo.type_name}</div>
                  `
                  }

                  todosHTMLAppearance += `
                        <div class="mr-3">${dateIntervalToday}</div>
                        <div class="mr-3">${timeIntervalStart}</div>
                      </div>
                  </div>`
                }
              } else if ( todo.isView ) {
                todosHTMLAppearance += `
                  <div class="d-flex justify-content-between mt-2 pt-2 pl-2">
                      <div>${todo.header}</div>
                      <div class="d-flex">
                    `
                if(ii === 0){
                  todosHTMLAppearance += `
                        <div class="mr-3">${todo.type_name}</div>
                  `
                }

                todosHTMLAppearance += `
                        <div class="mr-3">${dateIntervalToday}</div>
                        <div class="mr-3">${timeIntervalStart}</div>
                      </div>
                  </div>`
              }
            })

            todosHTMLAppearance += '</div>'

            const tabsBodyItem =
              `<div class="${ii == 0 ? '' : 'd-none'}" data-tab-block="${item.type.id}">
                ${todosHTMLAppearance}
               </div>`

            tabs.insertAdjacentHTML('beforeend', tab)
            tabsBody.insertAdjacentHTML('beforeend', tabsBodyItem)
          })

          tabsShowHide('todos')

        }
        var chboxTotalt = document.getElementById('c_totalt');
        var chboxMaterial = document.getElementById('c_material');
        var chboxHyra = document.getElementById('c_hyra');

        const typeButtonHandler = () => {
          const checkboxes = document.getElementById('top-sellers')
            .previousElementSibling
            .querySelectorAll('input[type="checkbox"]')

          checkboxes.forEach(cb => {
            cb.addEventListener('input', e => {
              let typeOnShow = ''

              if (e.target == checkboxes[0]) {
                chboxMaterial.checked = true
                chboxHyra.checked = true
              }
              else if (e.target == checkboxes[1]) {
                chboxTotalt.checked = true
                chboxHyra.checked = true
              } else {
                chboxTotalt.checked = true
                chboxMaterial.checked = true
              }

              if (!chboxTotalt.checked) {
                typeOnShow = 'all'
              } else if (!chboxMaterial.checked) {
                typeOnShow = 'material'
              } else if (!chboxHyra.checked) {
                typeOnShow = 'hyra'
              }

              document.querySelectorAll('[data-type]')
                .forEach(type => {
                  if (type.dataset.type == typeOnShow) {
                    type.classList.remove('d-none')
                  } else {
                    type.classList.add('d-none')
                  }
                })
            })
          })
        }

        const  renderTopSellersBlock = (sellers) => {

          let hyraSellersHTML = '<div class="d-none" data-type="hyra">',
            materialSellersHTML = '<div class="d-none" data-type="material">',
            hyraAndMaterialSellersHTML = '<div data-type="all">'

          sellers.forEach(seller => {
            hyraSellersHTML += `<div class="d-flex justify-content-between"> <span style="color: #4b6671;"> ${seller.name} </span>  <span style="color: #95a6ad;"> ${seller.toolPrice} kr </span> </div>`
            materialSellersHTML += `<div class="d-flex justify-content-between"> <span style="color: #4b6671;"> ${seller.name} </span>  <span style="color: #95a6ad;"> ${seller.materialPrice} kr </span> </div>`
            hyraAndMaterialSellersHTML += `<div class="d-flex justify-content-between"> <span style="color: #4b6671;"> ${seller.name} </span>  <span style="color: #95a6ad;"> ${seller.price} kr </span> </div>`
          })

          hyraSellersHTML += '</div>'
          materialSellersHTML += '</div>'
          hyraAndMaterialSellersHTML += '</div>'

          $('#top-sellers').append(hyraSellersHTML);
          $('#top-sellers').append(materialSellersHTML);
          $('#top-sellers').append(hyraAndMaterialSellersHTML);

          typeButtonHandler()
        }

        const renderCooBlock = (data) => {

          renderCompanies(data.topCompanies)
          renderObjects(data.topObjects)
          renderOrders(data.topOrders.topOrders)
        }

        const renderObjects = (objects) => {
          const topObj = $('#top-objects')

          let desktop = '',
            mobile = ''
          objects.forEach(object => {
            desktop += `
                <tr style="cursor: auto;">
                    <td>
                        <a target="_blank" href="${object.url}">${object.object_name}</a>
                    </td>
                  <td>${object.customer_name}</td>
                  <td>${object.seller_name}</td>
                  <td>${Math.trunc(object.price)} kr</td>
                </tr>`

            mobile += `
               <div class="record-item">
                  <div class="col mt-2 mb-2">
                      <div class="record-title">{{__('crm.companies')}}</div>
                      <div class="crm-table-mobile-record-text">
                          <a target="_blank" href="${object.url}">${object.object_name}</a>
                      </div>
                  </div>
                  <div class="col mt-2 mb-2">
                      <div class="record-title">{{__('crm.seller')}}</div>
                      <div class="crm-table-mobile-record-text">${object.seller_name}</div>
                  </div>
                  <div class="col mt-2 mb-2">
                      <div class="record-title">{{__('seller.revenue')}}</div>
                      <div class="crm-table-mobile-record-text">${Math.trunc(object.price)} kr</div>
                  </div>
                </div>`
          })

          topObj.find('tbody').append(desktop);
          topObj.find('div.d-sm-none').append(mobile);
        }

        const renderCompanies = (companies) => {
          const topCustomers = $('#top-customers')

          let desktop = '',
            mobile = ''
          companies.forEach(company => {
            desktop += `
                <tr style="cursor: auto;">
                    <td>
                        <a target="_blank" href="${company.url}">${company.customer_name}</a>
                    </td>
                    <td>${company.seller_name}</td>
                    <td>${Math.trunc(company.price)} kr</td>
                </tr>`

            mobile += `
              <div class="record-item">
                <div class="col mt-2 mb-2">
                    <div class="record-title">{{__('crm.companies')}}</div>
                    <div class="crm-table-mobile-record-text">
                        <a target="_blank" href="${company.url}">${company.customer_name}</a>
                    </div>
                </div>
                <div class="col mt-2 mb-2">
                    <div class="record-title">{{__('crm.seller')}}</div>
                    <div class="crm-table-mobile-record-text">${company.seller_name}</div>
                </div>
                <div class="col mt-2 mb-2">
                    <div class="record-title">{{__('seller.revenue')}}</div>
                    <div class="crm-table-mobile-record-text">${Math.trunc(company.price)} kr</div>
                </div>
              </div>
            `
          })

          topCustomers.find('tbody').append(desktop);
          topCustomers.find('div.d-sm-none').append(mobile);
        }

        const renderOrders = (orders) => {
          const topOrders = $('#top-orders')

          let desktop = '',
            mobile = ''

          orders.forEach(order => {
            desktop += `
                <tr style="cursor: auto;">
                    <td>
                        ${order.order_id}
                    </td>
                    <td>
                        ${order.customer_name}
                    </td>
                    <td>
                        ${order.seller_name}
                    </td>
                    <td>
                        ${Math.trunc(order.price)} kr
                    </td>
                </tr>`

            mobile += `
                <div class="record-item">
                  <div class="col mt-2 mb-2">
                      <div class="record-title">№</div>
                      <div class="crm-table-mobile-record-text">${order.order_id}</div>
                  </div>
                  <div class="col mt-2 mb-2">
                      <div class="record-title">{{__('crm.companies')}}</div>
                      <div class="crm-table-mobile-record-text">${order.customer_name}</div>
                  </div>
                  <div class="col mt-2 mb-2">
                      <div class="record-title">{{__('crm.seller')}}</div>
                      <div class="crm-table-mobile-record-text">${order.seller_name}</div>
                  </div>
                  <div class="col mt-2 mb-2">
                      <div class="record-title">{{__('seller.revenue')}}</div>
                      <div class="crm-table-mobile-record-text">${Math.trunc(order.price)} kr</div>
                  </div>
                </div>
            `
          })

          topOrders.find('tbody').append(desktop);
          topOrders.find('div.d-sm-none').append(mobile);
        }

        document.getElementById('on-calendar-link').addEventListener('click', e => {
          e.target.disabled = true
          e.target.classList.add('disabled-block')
        })

      </script>
  @endpush
