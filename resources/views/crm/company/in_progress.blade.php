@extends('layouts.app')

@section('content')
  <div class="wrapper">
    <div class="crm-container" data-page="in_progress">
      <div class="left-part crm-box">

        <div id="filter-toggle" class="d-lg-none mb-3" style="color: #fff;">
          {{ __("crm.show_more_filter_settings") }} <img src="/assets/images/heroicons/outline/chevron-down.svg" class="heroicon" alt="">
        </div>

        <div id="filter">
          <div id="filter-header" class="crm-box-top-part" style="align-items: center;">
            <div id="arrow-back" class="crm-step-back d-none">
              <svg width="16" height="12" viewBox="0 0 16 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M16 5L3.83 5L7.41 1.41L6 0L0 6L6 12L7.41 10.59L3.83 7L16 7V5Z" fill="#2984D9"/>
              </svg>
            </div>
            <button class="crm-btn btn-show-all info-company d-none" id="show-all-info-company"
               data-href="{{route(locale() . '.get-company-id')}}">{{__('crm.show_all_info_company')}}</button>
          </div>

          <div class="static-content">
            <div class="list-item-row-body">
              <button class="crm-btn filter btn-assigned-to-me" data-filter="me">{{__('crm.assigned_to_me_customers')}}</button>
              <button class="crm-btn filter btn-all" data-filter="all">{{__('crm.all')}}</button>
            </div>

            <hr class="crm-filter-divider mt-4">

            <div id="show-more-filter-settings-toggle" class="mt-3 list-title" style="cursor: pointer;">
              {{__('crm.show_more_filter_settings')}} <img src="/assets/images/heroicons/outline/chevron-down.svg" class="heroicon" alt="">
            </div>

            <div id="more-filter-settings" class="filters mt-4 mb-4 d-none">
              <form id="filterCompany"  action="{{route(locale() . '.change-company-status')}}" method="POST">
                @csrf

                <div class="d-flex flex-column mt-2">
                  <label for="org-number" class="list-title">{{__('crm.org_number')}}</label>
                  <input type="text" id="org-number" class="org-number-js filters-input crm-filter-input" name="org_number">
                </div>

                <div class="d-flex flex-column mt-2">
                  <label for="company-name" class="list-title">{{__('crm.company_name')}}</label>
                  <input type="text" id="company-name" class="org-number-js filters-input crm-filter-input" name="name">
                </div>

                <div class="d-flex flex-column mt-2">
                  <label for="reg-date" class="list-title">{{__('crm.reg_date')}}</label>
                  <input
                    type="date"
                    id="reg-date"
                    class="reg-date-js filters-input crm-filter-datepicker crm-filter-input"
                    name="date_register"
                    placeholder="____-__-__"
                  >
                </div>

                <div class="d-flex flex-column mt-2">
                  <label for="address" class="list-title">Besöksadress</label>
                  <input type="text" id="address" class="besoksadress-js filters-input crm-filter-input" name="besoksadress">
                </div>

                <div class="d-flex flex-column mt-2">
                  <label for="" class="list-title">Bes.postnr</label>
                  <input type="text" class="bes-postnr-js filters-input crm-filter-input" name="bes_postnr">
                </div>

                <div class="d-flex flex-column mt-2">
                  <label for="" class="list-title">Bes.postort</label>
                  <input type="text" class="bes-postnr-js filters-input crm-filter-input" name="bes_postort">
                </div>

                <div class="d-flex flex-column mt-2">
                  <label for="" class="list-title">{{__('crm.phone')}}</label>
                  <input type="text" class="phone-js filters-input crm-filter-input" name="phone">
                </div>

                <div class="mt-2">
                  <label for="" class="list-title">Antal anställda</label>
                </div>

                <div class="row">
                  <div class="col-6 d-flex flex-column">
                    <input type="text" class="antal-anstallda-js filters-input crm-filter-input" name="min_antal_anstallda" placeholder="Från">
                  </div>
                  <div class="col-6 d-flex flex-column">
                    <input type="text" class="antal-anstallda-js filters-input crm-filter-input" name="max_antal_anstallda" placeholder="Till">
                  </div>
                </div>

                <div class="mt-2">
                  <label for="" class="list-title">Omsättning</label>
                </div>

                <div class="row">
                  <div class="col-6 d-flex flex-column">
                    <input type="text" class="omsattning-js filters-input crm-filter-input" name="min_revenue" placeholder="Från">
                  </div>
                  <div class="col-6 d-flex flex-column">
                    <input type="text" class="omsattning-js filters-input crm-filter-input" name="max_revenue" placeholder="Till">
                  </div>
                </div>

                <div class="mt-2">
                  <label for="" class="list-title">Resultat före skatt</label>
                </div>

                <div class="row">
                  <div class="col-6 d-flex flex-column">
                    <input type="text" class="resultat-fore-skatt-js filters-input crm-filter-input" name="min_profit_before_tax" placeholder="Från">
                  </div>
                  <div class="col-6 d-flex flex-column">
                    <input type="text" class="resultat-fore-skatt-js filters-input crm-filter-input" name="max_profit_before_tax" placeholder="Till">
                  </div>
                </div>


              </form>
              <div class="mt-2">
                {{-- crm-btn filter btn-assigned-to-me --}}
                {{-- <input type="submit" form="filterCompany" class="filtered-js crm-btn btn-assign ml-0 mt-2 mr-2" value="Send"> --}}
                <button form="filterCompany" class="filtered-js crm-btn btn-assign ml-0 mt-2 mr-2">{{__('crm.send')}}</button>
                <button id="crm-reset-filters" class=" crm-btn btn-assigned-to-me ml-0 mt-2">{{__('crm.reset_filters')}}</button>
              </div>
            </div>

            <hr class="crm-filter-divider mt-3">

          </div>

          <div class="ajax-content"></div>

          <div id="left-part-loader" style="text-align: center" class=" d-none">
            <div class="lds-ellipsis"><div></div><div></div><div></div><div></div></div>
          </div>
        </div>

      </div>

      <div class="main-part crm-box">
        <div class="d-flex" style="flex-direction: row; justify-content: flex-end;">
          <a class="crm-btn btn-assign mb-3 ml-3" id="add_new_company"  href="#">{{__('crm.add_new_company')}}</a>

          <div class="form-field mb-2 ml-1 mr-1 " data-icon="&#xf002">
            <input
              id="company_search"
              type="text"
              name="name"
              style="padding: 4px 3px 4px 2.3rem; border: none; box-shadow: 0 2px 4px rgba(0, 0, 0, .1); background: #F4F8FF;"
              class="form-input filters-input-live-search" aria-label="{{ __('navbar.search') }}" autocomplete="off"
            >
            <input type="hidden" class="filters-input-live-search" name="page" value="in_progress">
          </div>
        </div>
        @include('crm.call_list.pagination_data')
        <div id="company-table-loader" class="mt-4 justify-content-center d-none">
          <div class="lds-ring"><div></div><div></div><div></div><div></div></div>
        </div>

      </div>
    </div>

    <div class="modal micromodal-slide" id="modal-change-status" aria-hidden="true">
      <div class="modal__overlay" tabindex="-1">
        <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-change-status-title">
          <header class="modal__header">
            <h2 class="modal__title" id="modal-change-status-title">
              {{__('crm.change_status')}}
            </h2>
            <button class="modal__close modal__close_one" aria-label="Close modal" data-micromodal-close></button>
          </header>
          <main class="modal__content" id="modal-change-status-content">
            <div>

              <div id="change-status-modal-company-name">
                {{__('crm.company_name')}}
              </div>

              <div>	Ansvarig säljare: <span id="change-status-modal-company-primary-saller-name"></span></div>

              <form id="change-status-form" action="{{route(locale() . '.change-company-status')}}" method="POST">
                @csrf
                <input type="hidden" id="company_id" name="company_id">

                <div class="mt-4 d-none">
                  <label for="crm-choose-company-status">{{__('crm.status')}}</label>
                  <div>
                    <select id="crm-choose-company-status" class="form-input status-list d-none" aria-label="Customer" name="status">
                      @foreach($statusList as $status)
                        <option value="{{$status->id}}">{{$status->name}}</option>
                      @endforeach
                    </select>
                  </div>
                </div>

                <div class="mt-4" id="wrap-crm-choose-company-status">
                  <label for="crm-choose-company-status">{{__('crm.status')}}</label>
                  <div class="text-right mt-2">
                    <button class="modal__btn ml-2" id="btn_back_to_call_list" onclick="backToCallList(event)" style="background: #e6e6e6; color: #2e2e2e;">{{__('crm.move_back_to_call_list')}}</button>
                    <button class="modal__btn ml-2" id="btn_move_to_in_progress" onclick="moveToInProgress(event)" style="background: #6ed46e; color: #fff;">{{__('crm.move_to_in_progress')}}</button>
                    <button class="modal__btn ml-2" id="btn_move_to_in_customer" onclick="moveToInCustomer(event)" style="background: #6ed46e; color: #fff;">{{__('crm.move_to_in_customer')}}</button>
                  </div>
                </div>

                <div class="mt-4">
                  <div class="d-flex justify-content-between mb-2">
                    <div>{{__('crm.three_recent_status_changes')}}</div>
                  </div>
                  <div class="recent-status-changes">

                    <div id="last-set-statuses-loader" class="text-center">
                      <div class="lds-ellipsis">
                        <div style="background: #4ec4ff;"></div>
                        <div style="background: #4ec4ff;"></div>
                        <div style="background: #4ec4ff;"></div>
                        <div style="background: #4ec4ff;"></div>
                      </div>
                    </div>

                    <div id="last-set-statuses-block"></div>

                  </div>
                </div>

                <div class="mt-4">
                  <label for="comment_status">{{__('crm.comment')}}</label>
                  <div class="form-field">
                    <textarea id="comment_status" name="comment_status" class="form-input comment_status" rows="3"></textarea>
                  </div>
                </div>
              </form>

            </div>
          </main>
          <footer class="modal__footer">
            <button class="modal__btn mr-2" type="submit" change-status-form onclick="statusCompany(event)" style="background: #2984D9; color: #fff;">{{__('crm.save')}}</button>
            <button class="modal__btn modal__close_one mr-2" data-micromodal-close aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
          </footer>
        </div>
      </div>
    </div>

    <div
      class="modal micromodal-slide"
      id="modal-contact-to-do"
      name="modal-contact-to-do"
      aria-hidden="true"
      data-modal-contact-to-do_customer_id=""
      data-get-all-coment-url="{{ route(locale() . '.last-contact-comment') }}"
    >
      <div class="modal__overlay" tabindex="-1">
        <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-contact-to-do">
          <header class="modal__header">
            <h2 class="crm-modal-title">
              {{__('crm.comment')}}
            </h2>
            <button class="modal__close modal__close_one" aria-label="Close modal" data-micromodal-close></button>
          </header>
          <main class="modal__content">
            <div class="crm-modal-tabs">
              <div class="crm-modal-tabs-body">
                <div class="mt-4">
                  <div class="mt-2" style="margin-right: 20px">
                    @include('comment.form-create-comment_new', ['quickCreation' => true])
                  </div>
                  <div class="recent-status-changes">
                    <div id="contact-to-do-loader" class="text-center">
                      <div class="lds-ellipsis">
                        <div style="background: #4ec4ff;"></div>
                        <div style="background: #4ec4ff;"></div>
                        <div style="background: #4ec4ff;"></div>
                        <div style="background: #4ec4ff;"></div>
                      </div>
                    </div>
                    <div id="contact-to-do-block"></div>
                  </div>
                </div>
                <div id="show-hidden-todo" class="mt-2">
                  <a href="#" style="outline: #0000 auto 1px !important;">
                    <span>{{ __('crm.contact_todo_tab_2') }}</span>
                  </a>
                </div>
                <div class="hidden-todo" style="display: none;">
                  @include('crm.todo.create_form', ['setHiddenInputs' => true])
                </div>
              </div>
            </div>
          </main>
          <footer class="modal__footer">
            <button class="modal__btn mr-2" form="create-or-update-todo" type="submit" style="background: #2984D9; color: #fff;">{{__('crm.save')}}</button>
            <button class="modal__btn modal__close_one" data-micromodal-close aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
          </footer>
        </div>
      </div>
    </div>

  </div>
  @push('scripts')
    <script>

      $

      $.ajaxSetup({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
      });

      function setModalDisabledOnSubmit(modalId, isMakeDisabled = true) {
        const modal = document.getElementById(modalId)
        console.log(modal, 'modal')

        const modalMainBlock = modal.querySelector('main'),
          modalFooterBlock = modal.querySelector('footer')

        if (isMakeDisabled) {
          modalMainBlock.classList.add('disabled-block')
          modalFooterBlock.classList.add('disabled-block')
        } else {
          modalMainBlock.classList.remove('disabled-block')
          modalFooterBlock.classList.remove('disabled-block')
        }

      }

      var timer = null;
      $('#company_search').on('keyup', function(e){
        if (e.target.disabled) {
          return
        }

        clearTimeout(timer);
        timer = setTimeout(function () {
          var map = {};
          $(".filters-input-live-search").each(function() {
            map[$(this).attr("name")] = $(this).val();
          });

          e.target.disabled = true

          const companyTable = document.querySelector('.company-table')
          while (companyTable.firstChild) {
            companyTable.removeChild(companyTable.firstChild)
          }

          const mobileTable = document.getElementById('crm-mobile-table')
          while (mobileTable.firstChild) {
            mobileTable.removeChild(mobileTable.firstChild)
          }

          showTableLoader()
          e.preventDefault()

          $.ajax({
            url: '{{ route(locale() . '.filter-company')}}',
            data: {
              _token: "{{ csrf_token() }}",
              filter: map,
            },
            success: function (data) {
              view(data)
              saveFilterState()
              localStorage.removeItem('paginate_page')
              e.target.disabled = false
            }
          });
        }, 1000)
      });
      let assignment = 'all'

      function statusCompany(e, isMovedToCustomer = false) {
        e.preventDefault();
        setModalDisabledOnSubmit('modal-change-status')
        var selectedOption = $('#modal-change-status-content .status-list').val();
        var idRowCompany = $('#company_id').val();
        var commentStatus = $('.comment_status').val();
        $.ajax({
          type: 'POST',
          url: "{{ route(locale().'.change-company-status')}}",
          data: {
            _token: "{{ csrf_token() }}",
            status_id: selectedOption,
            id: idRowCompany,
            comment_status: commentStatus
          },
          success: function (data) {
            if (isMovedToCustomer) {
              return
            }

            const statusColor = hexToRGBA(data.status_color ? data.status_color : '#efefef', 1)
            const statusName = data.status_name

            const id = $('#company_id').val()
            const appearenceList = document.querySelectorAll(`[data-company-id='${id}']`)

            const desktop = appearenceList[0].querySelector('[data-micromodal-toggle="modal-change-status"]')
            const mobile = appearenceList[1].querySelector('[data-micromodal-toggle="modal-change-status"]')

            desktop.innerText = statusName
            desktop.style.background = statusColor

            mobile.innerText = statusName
            mobile.style.background = statusColor

            setModalDisabledOnSubmit('modal-change-status', false)
            MicroModal.close('modal-change-status')
          }
        })
      }

      $('.filtered').on('click', function (e) {
        e.preventDefault();
        var map = {};
        $(".filters-input, .filters-input-live-search").each(function() {
          map[$(this).attr("name")] = $(this).val();
        });
        $.ajax({
          type: 'POST',
          url: '{{ route(locale() . '.filter-company')}}',
          data: {
            _token: "{{ csrf_token() }}",
            filter: map
          },
          success: function (data) {
            console.log(data)
          }
        });
      });

      function moveToInCustomer(e) {
        e.preventDefault();
        setModalDisabledOnSubmit('modal-change-status')
        $('#modal-change-status-content .status-list').val()
        $.ajax({
          type: 'POST',
          url: "{{ route(locale().'.change-company-status')}}",
          data: {
            _token: "{{ csrf_token() }}",
            id: $('#company_id').val(),
            changeStatusToKund: true,
          },
          success: function (data) {

            if('redirect' in data){
              window.location.href = data.redirect;
              return;
            } else {
              const companyAppearence = document.querySelectorAll(`[data-company-id="${$('#company_id').val()}"]`)
              companyAppearence.forEach(item => {
                item.querySelector('button[data-in-progress]').dataset.inProgress = 0
                item.querySelector('button[data-in-customer]').dataset.inCustomer = 1
              })

              $(`[data-company-id="${$('#company_id').val()}"]`).remove()
              setModalDisabledOnSubmit('modal-change-status', false)
              document.getElementById('comment_status').value = ''
              MicroModal.close('modal-change-status')

            }
          }
        })
      }

      function backToCallList(e) {
        e.preventDefault();
        // statusCompany(e, true)
        setModalDisabledOnSubmit('modal-change-status')

        $.ajax({
          type: 'POST',
          url: "{{ route(locale().'.back-to-call-list')}}",
          data: {
            _token: "{{ csrf_token() }}",
            id: $('#company_id').val(),
          },
          success: function (data) {

            $(`[data-company-id="${$('#company_id').val()}"]`).remove()

            setModalDisabledOnSubmit('modal-change-status', false)
            document.getElementById('comment_status').value = ''
            MicroModal.close('modal-change-status')
          }
        })
      }

      const getIdOfNeededOption = (str) => {
        const selectStatus = document.getElementById('crm-choose-company-status')
        const options = selectStatus.querySelectorAll('option')

        for (let i = 0; i < options.length; i++) {
          if (options[i].innerText === str) {
            return options[i].value
          }
        }
      }

      const btnStatusHandler = () => {
        const btns = document.querySelectorAll('[data-micromodal-toggle="modal-change-status"]')

        btns.forEach(btn => {
          btn.addEventListener('click', e => {
            e = e.target

            MicroModal.show('modal-change-status', {
              onShow: modal => {
                const companyName = modal.querySelector('#change-status-modal-company-name')
                const companyId = modal.querySelector('#company_id')
                const lastSetStatusesLoader =  document.getElementById('last-set-statuses-loader')
                const lastSetStatusesBlock =  document.getElementById('last-set-statuses-block')
                const btnMoveToInProgress =  document.getElementById('btn_move_to_in_progress')
                const btnBackToCallList =  document.getElementById('btn_back_to_call_list')
                const btnMoveToInCustomer =  document.getElementById('btn_move_to_in_customer')

                if (e.dataset.inCustomer == 1) {
                  btnMoveToInProgress.classList.remove('d-none')
                  btnBackToCallList.classList.add('d-none')
                  btnMoveToInCustomer.classList.add('d-none')
                } else {
                  if (e.dataset.inProgress == 1) {
                    btnMoveToInProgress.classList.add('d-none')
                    btnBackToCallList.classList.remove('d-none')
                    btnMoveToInCustomer.classList.remove('d-none')
                  } else {
                    btnMoveToInProgress.classList.remove('d-none')
                    btnBackToCallList.classList.add('d-none')
                    btnMoveToInCustomer.classList.add('d-none')
                  }
                }

                const companyCurrentStatus = e.innerText

                const idOfOption = getIdOfNeededOption(companyCurrentStatus)

                $("#crm-choose-company-status").val(idOfOption);
                $("#crm-choose-company-status").trigger('change');

                if (e.dataset.device === 'desktop') {
                  const cells = e.closest('tr').querySelectorAll('td')
                  companyName.innerHTML = cells[1].innerHTML
                  companyId.value = cells[0].querySelector('input.form-selector').value
                } else {
                  companyName.innerHTML = e.closest('div.d-flex.flex-wrap')
                    .querySelectorAll('div.col-sm-5.mt-2.mb-2')[1]
                    .querySelector('.crm-table-mobile-record-text')
                    .innerHTML
                  companyId.value = e.closest('div.d-flex.flex-wrap').dataset.id
                }


                lastSetStatusesLoader.classList.remove('d-none')
                lastSetStatusesBlock.classList.add('d-none')

                $.ajax({
                  type: 'POST',
                  url: "{{ route(locale().'.get-primary-contact') }}",
                  data: {
                    _token: "{{ csrf_token() }}",
                    company_id: companyId.value
                  },
                  success: function (data) {
                    console.log(data, 'get-primary-contact');

                    for (let i = 0; i < data.sellers.length; i++) {

                      if (data.sellers[i].pivot.is_primary === 1) {
                        document.getElementById('change-status-modal-company-primary-saller-name')
                        .innerText = data.sellers[i].name
                        return
                      }
                    }

                    document.getElementById('change-status-modal-company-primary-saller-name')
                        .innerText = '-'
                  }
                })

                $.ajax({
                  type: 'POST',
                  url: "{{ route(locale().'.last-set-statuses') }}",
                  data: {
                    _token: "{{ csrf_token() }}",
                    company_id: companyId.value
                  },
                  success: function (data) {
                    data = Object.values(data)
                    console.log(data)

                    let statusesAndCommentsInnerHtml = ''

                    let i = data.length
                    data.forEach(item => {
                      statusesAndCommentsInnerHtml +=
                        `<div class="pt-2">
                          <div class="row">
                              <div class="col-sm-1">${i}.</div>
                              <div class="col-sm-6">${item.status_name || '-'} </div>
                              <div class="col-sm-5">${item.comment || '-'}</div>
                          </div>
                          <div class="row">
                            <div class="col-sm-1"></div>
                            <div class="col-sm-6">${item.user_name || '-'}</div>
                            <div class="col-sm-5">${moment(item.updated_at).format('DD-MM-YY') || '-'}</div>
                          </div>
                        </div>`
                      --i
                    })

                    lastSetStatusesLoader.classList.add('d-none')
                    lastSetStatusesBlock.innerHTML = statusesAndCommentsInnerHtml
                    lastSetStatusesBlock.classList.remove('d-none')
                  }
                });
              },
              onClose: modal => {
                if (modal.id === 'modal-change-status') {
                  document.getElementById('comment_status').value = ''
                  $("#crm-choose-company-status").select2("val", "1");
                  document.getElementById('change-status-modal-company-primary-saller-name')
                        .innerText = ''
                }
              }
            })
          })
        })
      }

      btnStatusHandler()

      $('#form_add_new_comment').on('submit', function (e) {
        e.preventDefault();
        // e.stopPropagation();

        setModalDisabledOnSubmit('modal-contact-comment')

        $.ajax({
          type: 'POST',
          url: '{{ route(locale() . '.add-new-comment')}}',
          data: {
            _token: "{{ csrf_token() }}",
            contact_id: $('.crm-modal-tabs-block input[name=contact_id]').val(),
            comment: $('.crm-modal-tabs-block #comment').val(),
            entity: 'contact',
          },
          success: function (data) {
            console.log(data)
            setModalDisabledOnSubmit('modal-contact-comment', false)
            MicroModal.close('modal-contact-comment')
          }
        });
      });

      const modalHendler = () => {
        const modalCustomSelector = 'data-micromodal-toggle';
        document.querySelectorAll(`[${modalCustomSelector}]`).forEach( (element) => {
          element.addEventListener('click', (event) => {
            event.preventDefault();
            const modalCustomId = event.target.closest('[' + modalCustomSelector + ']').getAttribute(modalCustomSelector);

            if (modalCustomId === 'modal-contact-comment') {
              const modal = document.getElementById(modalCustomId)
              $(modal).find('[name="contact_id"]').val(event.target.closest('[data-contact-id]').dataset.contactId)
              window.location.hash = 'contact_comment_tab_1'

              document.getElementById('contact_comment_tab_2_btn').classList.add('d-none')

              const tabs = modal.querySelectorAll('.crm-modal-tabs-item')
              const modalBatton = modal.querySelector("#contact_comment_tab_2_btn")

              const lastSetStatusesLoader =  document.getElementById('contact-comment-last-set-statuses-loader')
              const lastSetStatusesBlock =  document.getElementById('contact-comment-last-set-statuses-block')

              lastSetStatusesLoader.classList.remove('d-none')
              lastSetStatusesBlock.classList.add('d-none')

              for (let i = 0; i < tabs.length; i++) {
                tabs[i].addEventListener('click', (e) => {
                  const curTab = tabs[i].dataset.id

                  if (curTab == '2') {
                    modalBatton.classList.remove('d-none')
                  } else {
                    modalBatton.classList.add('d-none')
                  }
                })
              }

              $.ajax({
                type: 'POST',
                url: "{{route(locale() . '.last-contact-comment')}}",
                data: {
                  _token: "{{ csrf_token() }}",
                  contact_id: $('.crm-modal-tabs-block input[name=contact_id]').val()
                },
                error: function (jqXHR) {

                },
                success: function (data) {
                  document.getElementById('last-set-statuses-loader').classList.add('d-none')
                  console.log(data)

                  let statusesAndCommentsInnerHtml = ''

                  let i = data.length
                  data.forEach(item => {
                    let commentBlock = ''
                    if (item.comment && item.comment.length > 30) {
                      commentBlock = `<div>
                          <div class="comment-block-ellipsis">${item.comment}</div>
                          <div class="step-active" data-show-comment-block-ellipsis="" style="cursor: pointer;">Visa mer</div>
                        </div>`
                    } else {
                      commentBlock = item.comment || '-'
                    }
                    let names = item.user_name.split(' ');
                    let firstInicials = names[0][0] + names[0][1];
                    let secondInicials = typeof names[1] != 'undefined' ?   names[1][0] + names[1][1]+ '.' : '';
                    let inicials = firstInicials +'. ' +  secondInicials;

                    let contactId=$('[name="contact_id"]').val()

                    let contactIdFromForms = $('#modal-contact-to-do').data('modal-contact-to-do_customer_id');
                    let contact = contactId == 0 ? contactIdFromForms : contactId
                    let data = JSON.stringify({
                      contact_id:contact,
                      comment_id:item.id,
                    });
                    //contacts comments
                    statusesAndCommentsInnerHtml +=
                      `<div class="pt-2" data-comment-id-deleted = "${item.id}">`
                    if ($('#modal-contact-to-do').data('is-super-admin') == 1) {
                      statusesAndCommentsInnerHtml += `
                  <div class="row">
                    <div class="col-sm-5 editor" data-type="text" data-attribute='` + data + `' data-url="{{ route(locale().'.live-edit-comment')}}">${commentBlock}</div>
                    <div class="col-sm-5">${inicials} ${moment(item.updated_at).format('DD-MM-YY') || '-'}</div>
                    <img class="delete-comment" data-comment-id = "${item.id}" src="/assets/images/delete_icon.svg" alt="delete">
                  </div>
                `
                    } else if ($('#modal-contact-to-do').data('current-user') == item.user_name) {
                      statusesAndCommentsInnerHtml += `
                  <div class="row">
                    <div class="col-sm-5 editor" data-type="text" data-attribute='` + data + `' data-url="{{ route(locale().'.live-edit-comment')}}">${commentBlock}</div>
                    <div class="col-sm-5">${inicials} ${moment(item.updated_at).format('DD-MM-YY') || '-'}</div>
                    <img class="delete-comment" data-comment-id = "${item.id}" src="/assets/images/delete_icon.svg" alt="delete">
                  </div>
              `
                    } else {
                      statusesAndCommentsInnerHtml += `
                  <div class="row">
                    <div class="col-sm-5">${commentBlock}</div>
                    <div class="col-sm-5">${inicials} ${moment(item.updated_at).format('DD-MM-YY') || '-'}</div>
                    <img class="delete-comment" data-comment-id = "${item.id}" src="/assets/images/delete_icon.svg" alt="delete">
                  </div>`
                    }
                    statusesAndCommentsInnerHtml += `<div class="row">
                            <div class="col-sm-1"></div>
                            <div class="col-sm-6"></div>
                            <div class="col-sm-5"></div>
                          </div>
                        </div>`
                    --i
                  })
                  document.getElementById('contact-comment-last-set-statuses-block').innerHTML = statusesAndCommentsInnerHtml

                  lastSetStatusesLoader.classList.add('d-none')
                  lastSetStatusesBlock.classList.remove('d-none')

                  $('[data-show-comment-block-ellipsis]').on('click', e => {
                    const textblock = e.target.previousElementSibling
                    if (textblock.classList.contains('comment-block-ellipsis')) {
                      textblock.classList.remove('comment-block-ellipsis')
                      e.target.innerText = 'Dölj'
                    } else {
                      textblock.classList.add('comment-block-ellipsis')
                      e.target.innerText = 'Visa mer'
                    }
                  })
                }
              })
            }

            if (modalCustomId === 'modal-contact-to-do') {
              $('.hidden-todo').css('display', 'none')
              const contactId = Number(event.target.closest('span[data-contact-id]').dataset.contactId)
              document.getElementById('modal-contact-to-do').setAttribute('data-modal-contact-to-do_customer_id', contactId)
              const companyId = Number(event.target.closest('span[data-company-id]').dataset.companyId)
              document.getElementById('contact-to-do-loader').classList.remove('d-none')
              document.getElementById('contact-to-do-block').classList.add('d-none')

              setContactIdToData(contactId)
              setCompanyIdToData(companyId)
              // тут нужно плучть id текущего контакта
              fetchContactCommentsCrm({
                _token: "{{ csrf_token() }}",
                contact_id: contactId
              });
            }

            MicroModal.show(modalCustomId, {
              disableScroll: true,
              awaitCloseAnimation: true,
              onClose: () => {
                if (modalCustomId === 'modal-contact-comment') {
                  document.getElementById('form_add_new_comment').reset()
                }
              }
            });
          });
        });
      }

      function getCompanyData(idRowCompany, selector) {
        const arrowBack = document.querySelector('#arrow-back')
        arrowBack.classList.remove('d-none')

        const ajaxContent = document.querySelector('.ajax-content')
        ajaxContent.classList.add('d-none')

        const staticContent = document.querySelector('.static-content')
        staticContent.classList.add('d-none')

        const leftPartLoader = document.getElementById('left-part-loader')
        leftPartLoader.classList.remove('d-none')

        $('#show-all-info-company').removeClass('d-none')

        $.ajax({
          type: 'POST',
          url: "{{ route(locale().'.get-company')}}",
          data: {
            _token: "{{ csrf_token() }}",
            id: idRowCompany
          },
          success: function (data) {
            console.log(data, 'data');
            $('#show-all-info-company').on('click', e => {
              location.href = e.target.dataset.href + '/' + data.id
            })

            ajaxContent.classList.remove('d-none')
            leftPartLoader.classList.add('d-none')

            arrowBack.addEventListener('click', () => {
              arrowBack.classList.add('d-none')
              staticContent.classList.remove('d-none')
              const ajaxContent = document.querySelector('.ajax-content')
              while (ajaxContent.firstChild) {
                ajaxContent.removeChild(ajaxContent.firstChild)
              }
              $('#show-all-info-company').addClass('d-none')
              removeSelection()
            })

            let contactsHTML = '<div>'
            data.contacts.forEach((item, i) => {
              if (i < 3) {
                contactsHTML += `<div class="d-flex justify-content-between mt-1"><a href="/crm/get-contact/${item.id}" class="list-text">${i+1}. ${item.name}</a>
                <span class="mr-3" style="cursor: pointer; color: #fff;"
                        data-contact-id="${item.id}"
                        data-company-id="${data.id}"
                        data-micromodal-toggle="modal-contact-to-do">
                        <img src="/assets/images/heroicons/solid/chat-bubble-left-right.svg" class="heroicon" alt="">
                </span>
            </div>`
              }
            })
            if (data.contacts.length == 0) {
              contactsHTML += '<div class="list-text text-left">{{__('crm.no_contacts')}}</div>'
            }
            contactsHTML += '</div>'

            let filesHTML = '<div>'
            data.files.forEach((item, i) => {
              if (i < 3) {
                filesHTML += `
                  <div class="d-flex mt-1">
                    <span class="list-text">${i+1}.</span> &nbsp;
                    <a download href="/download/${item.token}" class="list-text" style="text-align: left;"> ${item.file_name} </a>
                  </div>`
              }
            })
            if (data.files.length == 0) {
              filesHTML += '<div class="list-text text-left">{{__('crm.no_file')}}</div>'
            }
            filesHTML += '</div>'

            let sellerHTML = '<div>'
            data.sellers.forEach((item, i) => {
              sellerHTML += `<div><span class="list-text">${i+1}. ${item.name}`
              if(item.pivot.is_primary == 1) {
                sellerHTML += ` <span style="float:right">{{__('crm.is_primary')}}</span> </span></div>`;
              }else {
                sellerHTML += ` </span></div>`;
              }
            })

            let income = ''
            if (data.max_revenue > 999) {
              income += `${(data.min_revenue / 1000).toFixed(1)}-${(data.max_revenue / 1000).toFixed(1)} mnkr`
            } else {
              income += `${(data.min_revenue)}-${(data.max_revenue)} tkr`
            }

            let companyInfo =
            `
            <div class="crm-company-info">
              <div class="list-title mb-2">${data.name}</div>

              <div class="d-flex justify-content-between mb-2">
                <div class="list-text">{{__('crm.org_number')}}</div>
                <div class="list-text">${data.org_number}</div>
              </div>

              <div class="d-flex justify-content-between mb-2">
                <div class="list-text">{{__('crm.phone')}}</div>
                <div class="list-text">${data.phone}</div>
              </div>

              <div class="d-flex justify-content-between mb-2">
                <div class="list-text">Utd.adress</div>
                <div class="list-text">${data.utd_adress}</div>
              </div>

              <div class="d-flex justify-content-between mb-2">
                <div class="list-text">Besöksadress</div>
                <div class="list-text">${data.besoksadress}</div>
              </div>

              <div class="d-flex justify-content-between mb-2">
                <div class="list-text">Bes.postort</div>
                <div class="list-text">${data.bes_postort}</div>
              </div>

              <div class="d-flex justify-content-between mb-2">
                <div class="list-text">Antal anställda</div>
                <div class="list-text">${data.min_amount_of_workers} - ${data.max_amount_of_workers}</div>
              </div>

              <div class="d-flex justify-content-between mb-2">
                <div class="list-text">Omsättning</div>
                <div class="list-text">${income}</div>
              </div>

              <hr class="mt-3">
                <div class='d-flex justify-content-between'>
                  <div class="list-title mb-2">{{__('crm.access_rights')}}</div>
                  <a href="/crm/get-company/${data.id}#access_rights" style="color: #fff;">{{__('crm.see_all')}}</a>
                </div>
                ${sellerHTML}

              <hr class="mt-3">
                <div class='d-flex justify-content-between'>
                  <div class="list-title mb-2">{{__('crm.contact')}}</div>
                  <a href="/crm/get-company/${data.id}#contacts" style="color: #fff;">{{__('crm.see_all')}}</a>
                </div>
                ${contactsHTML}
              <hr class="mt-3">
                <div class='d-flex justify-content-between'>
                  <div class="list-title mb-2">{{__('crm.files')}}</div>
                  <a href="/crm/get-company/${data.id}#files" style="color: #fff;">{{__('crm.see_all')}}</a>
                </div>
                ${filesHTML}
            </div>
            `
            $('.' + selector).html(companyInfo);
            modalHendler()
          }
        })
      }

      const removeSelection = () => {
        const trs = document.querySelectorAll('tr.active')
        trs.forEach(tr => {
          tr.classList.remove('active')
        })
      }

      const getCompanyDataWrapper = (idRowCompany, selector) => {
        if (event.target.matches('button.crm-table-status') ||
          event.target.matches('button.crm-table-mobile-record-text.crm-table-status') ||
          event.target.matches('a')
        ) {
          return
        }

        removeSelection()
        event.target.closest('tr').classList.add('active')

        getCompanyData(idRowCompany, selector)
      }

      const showTableLoader = () => {
        document.getElementById('company-table-loader').classList.remove('d-none');
        document.getElementById('company-table-loader').classList.add('d-flex');
        document.getElementById('pagination').classList.add('d-none');
        document.getElementById('pagination').classList.remove('d-flex');
      };

      const hideTableLoader = () => {
        document.getElementById('company-table-loader').classList.add('d-none');
        document.getElementById('company-table-loader').classList.remove('d-flex');
        document.getElementById('pagination').classList.add('d-flex');
        document.getElementById('pagination').classList.remove('d-none');
      };

      function hexToRGBA(hex, alpha) {
        let r = parseInt(hex.slice(1, 3), 16),
          g = parseInt(hex.slice(3, 5), 16),
          b = parseInt(hex.slice(5, 7), 16);

        if (alpha) {
            return "rgba(" + r + ", " + g + ", " + b + ", " + alpha + ")";
        } else {
            return "rgb(" + r + ", " + g + ", " + b + ")";
        }
      }

      function view(data) {
        $('#pagination').html(data['pagination']);
        hideTableLoader();
        if (data.length == 0) {
          $('.company-row').remove();
          return
        }

        for (var index_companies in data.companies.data) {
          let statusColor = '#efefef'
          if (data.companies.data[index_companies].status_name != "{{\App\Http\Controllers\CRM\CallListController::STATUS_NEW}}" &&  data.companies.data[index_companies].status.color) {
            statusColor = data.companies.data[index_companies].status.color
          }
          const color = hexToRGBA(statusColor, 1)

          const phone = data.companies.data[index_companies].phone !== null ? data.companies.data[index_companies].phone : '-'

          var options = 'onclick="getCompanyDataWrapper(' + data.companies.data[index_companies].id + ', \'ajax-content\' )" data-company-id= ' + data.companies.data[index_companies].id + '';
          var html = '<tr ' + options + '>'
          html +=
            `<td>
                  <div class="form-field mb-0 mr-2">
                    <input class="form-selector checked-company" data-device="desktop" id="d${data.companies.data[index_companies].id}" type="checkbox" name=""
                          value="${data.companies.data[index_companies].id}">
                    <label class="form-label pl-3" for="d${data.companies.data[index_companies].id}"> </label>
                  </div>
                </td>`
          html += '<td>' + data.companies.data[index_companies].name + '</td>'
          html += `<td><a href="tel:${phone}"> ${phone} </a></td>`
          // html += '<td>' + data.companies.data[index_companies].besoksadress + '</td>'
          // html += '<td>' + data.companies.data[index_companies].bes_postort + '</td>'
          html += '<td class="d-none d-xl-table-cell">' + data.companies.data[index_companies].min_amount_of_workers + ' - '+ data.companies.data[index_companies].max_amount_of_workers + '</td>'
          html += '<td class="d-none d-xl-table-cell">'
            + data.companies.data[index_companies].min_revenue + ' - '+ data.companies.data[index_companies].max_revenue + ' tkr</td>'
          html +=  `
                <td class="status">
                  <button
                    class="crm-table-status"
                    data-device="desktop"
                    data-micromodal-toggle="modal-change-status"
                    data-in-progress="${data.companies.data[index_companies].in_progress}"
                    data-in-customer="${data.companies.data[index_companies].in_customer}"
                    style="background: ${ color };
                      width: 100%; white-space: nowrap;"
                    onclick="event.stopPropagation()"
                    >${data.companies.data[index_companies].status_name}</button>
                </td>`

          html += data.companies.data[index_companies].users_initials ?
            '<td>' + data.companies.data[index_companies].users_initials+ '</td>' :
            '<td>' + '-' + '</td>'
          html +=  data.companies.data[index_companies].updated_at_status ?
            '<td>' + data.companies.data[index_companies].updated_at_status + '</td>' :
            '<td>' + '-' + '</td>'
          html += '</tr>'
          $('.company-table').append(html);

          $('#crm-mobile-table').append(
                `<div class="record-item" style="cursor: pointer" ${options}>
                  <div class="d-flex flex-wrap" data-id="${data.companies.data[index_companies].id}">

                    <div class="col-sm-5 mt-2 mb-2">
                      <div class="record-title"></div>
                      <div class="crm-table-mobile-record-text">
                        <div class="form-field mb-0 mr-2">
                          <input class="form-selector checked-company" data-device="mobile" id="m${data.companies.data[index_companies].id}" type="checkbox" name=""
                                value="${data.companies.data[index_companies].id}">
                          <label class="form-label pl-3" for="m${data.companies.data[index_companies].id}"> </label>
                        </div>
                      </div>
                    </div>

                    <div class="col-sm-5 mt-2 mb-2">
                      <div class="record-title">{{__('crm.company_name')}}</div>
                      <div class="crm-table-mobile-record-text">
                        <a href="{{route(locale() . '.get-company-id')}}/${data.companies.data[index_companies].id}">
                        ${data.companies.data[index_companies].name}
                      </div>
                    </div>

                    <div class="col-sm-5 mt-2 mb-2">
                      <div class="record-title">{{__('crm.phone')}}</div>
                      <div class="crm-table-mobile-record-text"><a href="tel:${phone}">${phone}</a></div>
                    </div>

                    <div class="col-sm-5 mt-2 mb-2">
                      <div class="record-title">Besöksadress</div>
                      <div class="crm-table-mobile-record-text"> ${data.companies.data[index_companies].besoksadress} </div>
                    </div>

                    <div class="col-sm-5 mt-2 mb-2">
                      <div class="record-title">Bes.postort</div>
                      <div class="crm-table-mobile-record-text"> ${data.companies.data[index_companies].bes_postort} </div>
                    </div>

                    <div class="col-sm-5 mt-2 mb-2">
                      <div class="record-title">Antal anställda</div>
                      <div class="crm-table-mobile-record-text"> ${data.companies.data[index_companies].min_amount_of_workers} - ${data.companies.data[index_companies].max_amount_of_workers} </div>
                    </div>

                    <div class="col-sm-5 mt-2 mb-2">
                      <div class="record-title">Omsättning</div>
                      <div class="crm-table-mobile-record-text"> ${data.companies.data[index_companies].min_revenue} - ${data.companies.data[index_companies].max_revenue} tkr </div>
                    </div>

                    <div class="col-sm-5 mt-2 mb-2">
                      <div class="record-title">{{__('crm.user')}}</div>
                      <div class="crm-table-mobile-record-text"> ${data.companies.data[index_companies].users_initials || '-'} </div>
                    </div>

                    <div class="col-sm-5 mt-2 mb-2">
                      <div class="record-title">{{__('crm.status_update')}}</div>
                      <div class="crm-table-mobile-record-text"> ${data.companies.data[index_companies].updated_at_status || '-'} </div>
                    </div>

                    <div class="col-sm-5 mt-2 mb-2">
                      <div class="record-title">{{__('crm.status')}}</div>
                      <button
                        class="crm-table-mobile-record-text crm-table-status"
                        data-device="mobile"
                        data-micromodal-toggle="modal-change-status"
                        data-in-progress="${data.companies.data[index_companies].in_progress}"
                        data-in-customer="${data.companies.data[index_companies].in_customer}"
                        style="background: ${color}; width: 100%; white-space: nowrap;"
                        onclick="event.stopPropagation()"
                      >
                      ${data.companies.data[index_companies].status_name}
                      </button>
                    </div>
                  </div>
                </div>`)
        }

        btnStatusHandler()
      }

      $('.filtered-js').on('click', function (e){

        if (e.target.disabled) {
          return
        }

        e.target.disabled = true

        const companyTable = document.querySelector('.company-table')
        while (companyTable.firstChild) {
          companyTable.removeChild(companyTable.firstChild)
        }

        const mobileTable = document.getElementById('crm-mobile-table')
        while (mobileTable.firstChild) {
          mobileTable.removeChild(mobileTable.firstChild)
        }

        showTableLoader()
        e.preventDefault()
        var map = {assignment, page: 'in_progress'};
        $(".filters-input").each(function() {
          map[$(this).attr("name")] = $(this).val();
        });

        var searchIDs = $("[data-left-part].checked-call-list:checked").map(function () {
          return $(this).val();
        }).get();

        $.ajax({
          url: '{{ route(locale() . '.filter-company')}}',
          data: {
            _token: "{{ csrf_token() }}",
            filter: map,
            ids: searchIDs
          },
          success: function (data) {
            view(data)
            saveFilterState()
            localStorage.removeItem('paginate_page')
            e.target.disabled = false
          }
        });
      });

      $('#crm-reset-filters').on('click', e => {
        document.getElementById('filterCompany').reset()
        $('.filtered-js').trigger('click')
      })

      $(document).on('click', '.pagination a', function (e) {
        e.preventDefault();
        fetchData($(this).attr('href'));
      });

      function fetchData(page) {
        const companyTable = document.querySelector('.company-table')
        while (companyTable.firstChild) {
          companyTable.removeChild(companyTable.firstChild)
        }

        const mobileTable = document.getElementById('crm-mobile-table')
        while (mobileTable.firstChild) {
          mobileTable.removeChild(mobileTable.firstChild)
        }

        showTableLoader()
        var map = {};
        $(".filters-input").each(function() {
          map[$(this).attr("name")] = $(this).val();
        });
        var searchIDs = $("[data-left-part].checked-call-list:checked").map(function () {
          return $(this).val();
        }).get();
        $.ajax({
          url: page,
          data:{
            ids:searchIDs ?? [],
            filter: map ?? [],
          },
          success: function (data) {
            view(data)
            localStorage.setItem('paginate_page', page)
          }
        });
      }

      const saveFilterState = () => {
        const filterInputs = Array.from(document.getElementById('filterCompany').querySelectorAll('input'))
        filterInputs.shift()

        const filterState = {}
        filterInputs.forEach(item => {
          filterState[item.getAttribute('name')] = item.value
        })

        localStorage.setItem('filterState', JSON.stringify(filterState))
      }


      (function() {
        if (document.referrer.includes('crm/get-company/') && localStorage.getItem('isBackFromCompanyPage')) {
          const filterCompany = document.getElementById('filterCompany')
          const filterState = JSON.parse(localStorage.getItem('filterState'))

          for(let key in filterState) {
            const filterInput = filterCompany.querySelector(`[name="${key}"]`)
            filterInput.value = filterState[key]
          }

          $('#show-more-filter-settings-toggle').trigger('click')

          if (localStorage.getItem('paginate_page')) {
            fetchData(localStorage.getItem('paginate_page'));
          } else {
            $('.filtered-js').trigger('click')
          }

          localStorage.removeItem('isBackFromCompanyPage')
        } else {
          localStorage.removeItem('filterState')
          localStorage.removeItem('paginate_page')
          localStorage.removeItem('isBackFromCompanyPage')
        }
      }())

      $('.crm-btn.filter').on('click', function () {
        assignment = $(this).data('filter')
        $('.filtered-js').trigger('click')
      });

      $('#show-all-info-company').on('click', e => {
        localStorage.setItem('came_from_the_page', 'in_progress')
      })

      const prepareContactTodoModal = () => {
        const modal = document.getElementById('modal-contact-to-do')
        const tabs = modal.querySelectorAll('.crm-modal-tabs-item')

        for (let i = 0; i < tabs.length; i++) {
          tabs[i].addEventListener('click', (e) => {
            const curTab = tabs[i].dataset.id

            for (let j = 0; j < tabs.length; j++) {
              if (curTab == 1) {
                modal.querySelector('[form="create-or-update-todo"]').classList.add('d-none')
              } else {
                modal.querySelector('[form="create-or-update-todo"]').classList.remove('d-none')
              }
            }
          })
        }
      }
      const setContactIdToData = (contactId) => {
        $('.todo-contact-id-js').data('contact-id', contactId)
        $('[name="hidden_contact_id"]').val(contactId)
      }

      const setCompanyIdToData = (companyId) => {
        $('[name="hidden_company_id"]').val(companyId)
      }

      const isShowTodoToCurrentUser = (currentUser, todo) => {

        const isAuthor = currentUser.id === todo.author_task_id

        let isAssignOnCurrentUser = false
        for (let i = 0; !isAssignOnCurrentUser && i < todo.sellers.length; ++i) {

          isAssignOnCurrentUser = todo.sellers[i].id === currentUser.id
        }

        return isAssignOnCurrentUser || isAuthor
      }

      prepareContactTodoModal()

      const fetchContactCommentsCrm = (data) => {
        $('.comment-block').remove()
        const lastSetStatusesLoader =  $('#contact-to-do-loader');
        const lastSetStatusesBlock =  $('#contact-to-do-block');
        lastSetStatusesLoader.removeClass('d-none')
        lastSetStatusesBlock.addClass('d-none')
        let currentContactId = false
        if (typeof data.primary_contact_id !== "undefined") {
          currentContactId = data.primary_contact_id
        } else {
          currentContactId = data.contact_id
        }
        document.querySelector('input[name="create_comment"]').value = ''
        document.querySelector('div[name="modal-contact-to-do"]').setAttribute('data-modal-contact-to-do_customer_id', currentContactId)
        if(data !== null) {
          // $('.comment-block').removeClass('d-none')
          $.ajax({
            type: 'POST',
            url: "{{route(locale() . '.last-contact-comment')}}",
            data: data,
            error: function (jqXHR) {

            },
            success: function (data) {
              let statusesAndCommentsInnerHtml = '';
              let i = 1
              data.forEach(item => {
                let commentBlock = ''
                if (item.comment && item.comment.length > 30) {

                  commentBlock = `<div>
                          <div class="comment-block-ellipsis">${item.comment}</div>
                          <div class="step-active" data-show-comment-block-ellipsis="" style="cursor: pointer;">Visa mer</div>
                        </div>`
                } else {
                  commentBlock = item.comment || '-'
                }
                let names = item.user_name.split(' ');
                let firstInicials = names[0][0] + names[0][1];
                let secondInicials = typeof names[1] != 'undefined' ?   names[1][0] + names[1][1]+ '.' : '';
                let inicials = firstInicials +'. ' +  secondInicials;
                //contacts comments
                let contactId=$('[name="contact_id"]').val()

                let contactIdFromForms = $('#modal-contact-to-do').data('modal-contact-to-do_customer_id');
                let contact = contactId == 0 ? contactIdFromForms : contactId
                let data = JSON.stringify({
                  contact_id:contact,
                  comment_id:item.id,
                });

                statusesAndCommentsInnerHtml +=
                  `<div class="pt-2" data-comment-id-deleted = "${item.id}">
                          <div class="row">
                              <div class="col-sm-5 editor" data-type="text" data-attribute='` + data + `' data-url="{{ route(locale().'.live-edit-comment')}}">${commentBlock}</div>
                              <div class="col-sm-5">${inicials} ${moment(item.updated_at).format('DD-MM-YY') || '-'}</div>
                              <img class="delete-comment" data-comment-id = "${item.id}" src="/assets/images/delete_icon.svg" alt="delete">
                          </div>
                          <div class="row">
                            <div class="col-sm-1"></div>
                            <div class="col-sm-6"></div>
                            <div class="col-sm-5"></div>
                          </div>
                        </div>`
                ++i
              })
              lastSetStatusesBlock.html(statusesAndCommentsInnerHtml);
              toggleBlock()
              lastSetStatusesLoader.addClass('d-none');
              lastSetStatusesBlock.removeClass('d-none');

              console.log(data)

              if(data.length == 0) {
                $('.hidden-todo').slideToggle("slow");
              }

              $('#contact-to-do-block').find(".editor").jinplace({
                submitFunction: function(opts, value) {
                  $.ajax(opts.url, {
                    type: "post",
                    data: {
                      item: opts.attribute,
                      value: value
                    },
                    dataType: 'text',
                  });

                  return value;
                }
              })

              $('#contact-to-do-block').find('.delete-comment').on('click', function(){
                let commentId = $(this).data('comment-id');
                $.ajax({
                  type: 'POST',
                  url: "{{ route(locale().'.remove-comment')}}",
                  data: {
                    _token: "{{ csrf_token() }}",
                    contact_id: currentContactId,
                    comment_id: commentId,
                  },
                  success: function (data) {
                    $(`[data-comment-id-deleted="${commentId}"]`).remove()
                  }
                })
              })
            }
          })
        } else {
          setTimeout(function (){
            $('.comment-block').addClass('d-none')
          }, 100)
        }
      }

      $('#show-hidden-todo').on('click', function() {
        $('.hidden-todo').slideToggle("slow");
        // Alternative animation for example
      });

      document.getElementById('add_new_company').addEventListener('click', e => {
        toastrModal.error("This function is temporarily disabled, create a new client through the Admin portal")
      })

    </script>
  @endpush
@endsection
