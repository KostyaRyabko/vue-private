<?php
/**
 * @deprecated
 */
?>
<form
  id="create-or-update-todo"
  action="{{route(locale() . '.todo-store')}}"
  data-create="{{route(locale() . '.todo-store')}}"
  data-update="{{route(locale() . '.todo-update', ['id'=> 0])}}"
  data-update-comment = "{{ route(locale().'.live-edit-comment')}}"
  data-get-contacts="{{ route(locale().'.todo-get-contacts')}}"
  data-delete-comment="{{ route(locale().'.remove-comment')}}"
  data-current-user="{{ CurrentSeller::user()->name }}"
  data-is-super-admin="{{ \App\Helpers\Helper::isSuperAdmin() }}"
  data-modal-id="{{ $modalId ?? 'modal-contact-to-do'}}"
  method="POST"
>
  @csrf
  <input class="form-input  mt-3" type="hidden" name="author_task_id" value="{{CurrentSeller::user()->id}}">
  <input class="form-input  mt-3" type="hidden" name="id" value="">
  <input class="form-input  mt-3" type="hidden" name="exception_date" value="">
  @if($setHiddenInputs)
    <input type="hidden" name="hidden_company_id" @if(isset($companyId)) value="{{ $companyId }}" @endif>
    <input type="hidden" name="hidden_contact_id">
  @endif

{{--  <input class="form-input" type="text" name="header" value="" placeholder="{{__('crm.header')}}">--}}

  <div id="remove-d-none" class="d-none">
    <div class="mt-2 todo-company-ids-validate">
      <div class="field-name mt-2 mb-2">{{__('crm.select_company')}}</div>
      <select id="todo-company-ids" name="company_id" class="form-input-new mt-2 company-select d-none">
        {{--      <option value="0" selected>{{__('crm.select_company')}}</option>--}}
        <option value="0" selected> {{__('crm.select_company')}} </option>
        @if(isset($companies))
          @foreach($companies as $companie)
            <option value="{{$companie->id}}">{{$companie->name}}</option>
          @endforeach
        @endif
      </select>
    </div>
    <div>
      <div class="field-name mt-2">{{__('crm.select_contact')}}</div>
      <select name="contact_id" class="form-input-new mt-2 contact-select d-none required" data-placeholder="{{__('crm.select_contact')}}">
        <option value="0" selected>{{__('crm.select_contact')}}</option>
      </select>
    </div>
  </div>
  <div>
    <div class="field-name mt-2">{{__('crm.header')}}</div>
    <input class="form-input-new mt-2" type="text" name="header" value="">
  </div>

  <div>
    <div class="field-name mt-2">{{__('crm.type')}}</div>
    <select name="type_id" class="form-input-new mt-2 required">
      <option value="0" selected>{{__('crm.select_type')}}</option>
      @foreach($types as $type)
        <option value="{{$type->id}}">{{$type->name}}</option>
      @endforeach
    </select>
  </div>

  <div class="d-flex hover-grey" id="date-time">
    <div class="mt-2"><img src="/assets/images/heroicons/outline/clock.svg" class="heroicon" alt=""></div>
    <div class="mt-2">
      <span id="date-range" class="ml-2"> 01.12.2021 </span>
      <span id="time-range" class="ml-3"> 11:00 - 12:00 </span>
      <span id="repetition_period" class="ml-3"> 11:00 - 12:00 </span>
    </div>
  </div>

  <div id="date-time-block" class="slide-fade"> {{-- h: 174px --}}

    <div class="field-name mt-2">{{__('crm.from')}}</div>
    <div class="d-flex">
      <input class="form-input-new mt-2 mr-2" type="date" name="task_date_start">
      <input class="form-input-new mt-2 timepicker" type="text" name="task_date_start_time">
    </div>

    <div class="field-name mt-2">{{__('crm.to')}}</div>
    <div class="d-flex">
      <input class="form-input-new mt-2 mr-2" type="date" name="task_date_end">
      <input class="form-input-new mt-2 timepicker" type="text" name="task_date_end_time">
    </div>

    <div class="field-name mt-2"></div>
    <select name="repetition_period" class="form-input-new mt-2" disabled>
      <option value="never" data-locale="{{__('crm.todo.never')}}">{{__('crm.do_not_repeat')}}</option>
      <option value="repeated_every_day" data-locale="{{__('crm.calendar.day')}}">{{__('crm.repeated_every_day')}}</option>
      <option value="repeated_every_week" data-locale="{{__('crm.calendar.week')}}">{{__('crm.repeated_every_week')}}</option>
      <option value="repeated_every_month" data-locale="{{__('crm.calendar.month')}}">{{__('crm.repeated_every_month')}}</option>
      <option value="repeated_every_year" data-locale="{{__('crm.todo.year')}}">{{__('crm.repeated_every_year')}}</option>
    </select>

    <input type="date" class="form-input mt-2 repeat_to_date d-none" min="" name="repeat_to_date" />
  </div>

  <div id="date-time-block-hide-text" class="text-center hover-grey mt-2 d-none" >
      {{__('crm.hide')}} <img src="/assets/images/heroicons/outline/chevron-up.svg" class="heroicon" alt="">
  </div>

{{--  <textarea class="form-input mt-2" name="description" placeholder="{{__('crm.description_todo')}}"></textarea>--}}
  <div>
    <div class="field-name mt-2">{{__('crm.description_todo')}}</div>
    <textarea class="form-input-new mt-2" name="description" placeholder=""></textarea>
  </div>

  {{--            <div class="mt-xl-0 customer-select-wrapper header-cart" style="z-index: 1">--}}
  {{--              <div id='crm-assign-seller-search-icon' data-icon="&#xf002"></div>--}}
  {{--              <select id="todo-sellers-ids" name="sellers_id[]" class="form-input mt-2" placeholder="Select sellers" multiple>--}}
  {{--                <option value="0" selected>Select seller</option>--}}
  {{--                @foreach($sellers as $seller)--}}
  {{--                  <option value="{{$seller->id}}">{{$seller->name}}</option>--}}
  {{--                @endforeach--}}
  {{--              </select>--}}
  {{--            </div>--}}

  @if(\App\Helpers\Helper::isSuperAdmin())
    <div class="mt-2">
      <input id="choose_all_seller" type="checkbox" data-todo-id="">
      <label for="choose_all_seller">{{__('crm.choose_all')}}</label>
    </div>

    <div>
      <div class="field-name mb-2">{{__('crm.select_seller')}}</div>
      <select id="todo-sellers-ids" name="sellers_id[]" class="form-input mt-2" data-placeholder=""  multiple>
        @foreach($sellers as $seller)
          <option value="{{$seller->id}}">{{$seller->name}}</option>
        @endforeach
      </select>
    </div>

  @else
    <div>
      <div class="field-name mb-2">{{__('crm.select_seller')}}</div>
      <select name="sellers_id[]" class="form-input-ne mt-2"  disabled>
        <option selected value="{{CurrentSeller::user()->id}}">{{CurrentSeller::user()->name}}</option>
      </select>
    </div>
  @endif

  <div class="comment-block d-none">
    <div class="d-flex justify-content-between mt-2">
      <div>{{__('crm.three_recent_status_changes')}}</div>
    </div>
    <div class="recent-status-changes mt-2">
      <div id="contact-comment-last-set-statuses-loader" class="text-center load">
        <div class="lds-ellipsis">
          <div style="background: #4ec4ff;"></div>
          <div style="background: #4ec4ff;"></div>
          <div style="background: #4ec4ff;"></div>
          <div style="background: #4ec4ff;"></div>
        </div>
      </div>
      <div id="contact-comment-last-set-statuses-block" class="comments mt-2"></div>
    </div>
    <div class="mt-2">
      @include('comment.form-create-comment_new', ['quickCreation' => true])
    </div>
  </div>
</form>
@push('scripts')
  <script>

    $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });

    document.querySelector('select[name="repetition_period"]').removeAttribute('disabled')
    function nameGeneration(){
      let inputNameTodo = document.querySelector("input[name='header']")
      let selectCompany = document.getElementById("todo-company-ids")
      let currentCompanyName = selectCompany.options[selectCompany.selectedIndex].text
      let currentCompanyId = selectCompany.options[selectCompany.selectedIndex].value
      if (currentCompanyId !== "0") {
        document.querySelector('select[name="repetition_period"]').removeAttribute("disabled")
        let contactSelect = document.querySelector("select[name='contact_id']")
        let currentContactValue = contactSelect.options[contactSelect.selectedIndex].value
        document.getElementById('modal-create-to-do').setAttribute('data-modal-contact-to-do_customer_id', currentContactValue)
        let nameTodo = ''
        if (currentContactValue !== "0") {
          let currentContactName = contactSelect.options[contactSelect.selectedIndex].text
          let indexSpaceInNameCustomer = currentContactName.indexOf(' ') + 1
          let nameCustomer = (indexSpaceInNameCustomer)?
            currentContactName.slice(0, currentContactName.indexOf(' ')+1) : currentContactName
          let surnameCustomer = (indexSpaceInNameCustomer)?
            currentContactName.substr(indexSpaceInNameCustomer, 2) : ""
          nameTodo = currentCompanyName.substr(0,12) + ' ' + nameCustomer + surnameCustomer
        } else {
          nameTodo = currentCompanyName.substr(0,12)
        }
        inputNameTodo.value = nameTodo
      }
    }

    $('select[name="repetition_period"]').on('change', e => {
      if (e.target.value === 'never') {
        document.querySelector('input[name="repeat_to_date"]').classList.add('d-none')
      } else {
        let endDate = document.querySelector('input[name="task_date_end"]')
        document.querySelector('input[name="repeat_to_date"]').setAttribute("min", endDate.value)
        document.querySelector('input[name="repeat_to_date"]').classList.remove('d-none')
      }
    })

    $('.timepicker').on('click', ()=>{
      $('.ui-timepicker-container.ui-timepicker-no-scrollbar.ui-timepicker-standard').css('z-index','9910')
    })

    $('#todo-company-ids').on('change', function (){
      nameGeneration()
    })

    $('#modal-contact-to-do .todo-contact-id-js').on('click', function () {
      fetchContactComments({
        _token: "{{ csrf_token() }}",
        contact_id: $(this).data('contact-id')
      });
      $(this).removeAttr('data-contact-id')
    })

    $('#modal-contact-to-do .todo-contact-id-js-contacts').on('click', function () {
      fetchContactComments({
        _token: "{{ csrf_token() }}",
        contact_id: $(this).data('contact-id')
      });
      $(this).removeAttr('data-contact-id')
    })

    $('.contact-select').on('change', function () {
      nameGeneration()
      fetchContactComments({
        _token: "{{ csrf_token() }}",
        contact_id: $(this).val()
      })
    })

    function fetchContactComments(data) {
      const lastSetStatusesLoader =  $('#contact-comment-last-set-statuses-loader.load');
      const lastSetStatusesBlock =  $('#contact-comment-last-set-statuses-block.comments');
      lastSetStatusesLoader.removeClass('d-none')
      lastSetStatusesBlock.addClass('d-none')
      let currentContactId = false
      if (typeof data.primary_contact_id !== "undefined") {
        currentContactId = data.primary_contact_id
      } else {
        currentContactId = data.contact_id
      }
      //document.querySelector('input[name="create_comment"]').value = ''
      document.querySelector('div[name="modal-contact-to-do"]').setAttribute('data-modal-contact-to-do_customer_id', currentContactId)
      if(data !== null) {
        $('.comment-block').removeClass('d-none')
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
              ++i
            })
            lastSetStatusesBlock.html(statusesAndCommentsInnerHtml);
            toggleBlock()
            lastSetStatusesLoader.addClass('d-none');
            lastSetStatusesBlock.removeClass('d-none');

            $(".editor").jinplace({
              submitFunction: function(opts, value) {
                console.log(opts)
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

            let selectorComment = $('#contact-comment-last-set-statuses-block').length == 1
              ? $('#contact-comment-last-set-statuses-block')
              : $('#contact-to-do-block');

            selectorComment.find('.delete-comment').on('click', function(){
              let commentId = $(this).data('comment-id');
              let contactId= $('[name="contact_id"]').val();
              $.ajax({
                type: 'POST',
                url: "{{ route(locale().'.remove-comment')}}",
                data: {
                  _token: "{{ csrf_token() }}",
                  contact_id: contactId,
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
    function toggleBlock() {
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

  </script>
@endpush
