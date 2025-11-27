@extends('layouts.app')

@section('content')
<div class="wrapper">
  <div class="box">
    <div class="row">
      @if(session()->has('error-message'))
        <div class="message is-critic">{{ session()->get('error-message') }}</div>
      @endif
      @error('remove-failed')
      <div class="col-12">
        <div class="message is-critic">{{ $message }}</div>
      </div>
      @enderror
      <div class="align-items-md-center col-12 d-flex flex-column flex-md-row justify-content-between">
        <h1 class="mb-md-0">{{ __('customer.contacts.header') }}</h1>
        <button type="button" data-micromodal-trigger="modal-1-contact" class="button new-contact is-secondary is-small">{{ __('customer.contacts.create') }}</button>
      </div>
      <div class="col-12 d-none d-lg-block">
        <table class="tablesorter">
          <thead>
            <tr>
              <th style="width: 15%;">{{ __('customer.contacts.table-col.id') }}</th>
              <th style="width: 25%;">{{ __('customer.contacts.table-col.name') }}</th>
              <th style="width: 25%;" data-sorter="false">{{ __('customer.contacts.table-col.email') }}</th>
              <th style="width: 25%;" data-sorter="false">{{ __('customer.contacts.table-col.phone') }}</th>
              @if(\App\Helpers\Helper::isShopAdmin())
                <th style="width: 10%;" class="text-center" data-sorter="false">{{ __('customer.contacts.table-col.action') }}</th>
              @endif
            </tr>
            </thead>
            <tbody>
            @foreach($contacts as $contact)
              <tr>
                <td>{{ $contact->primary_id ?? '-'}}</td>
                <td>{{ $contact->name ?? '-' }}</td>
                <td>{{ $contact->email ?? '-' }}</td>
                <td>{{ $contact->phone_number ?? '-' }}</td>
                @if(\App\Helpers\Helper::isShopAdmin())
                  <td class="text-center" style="min-width: 144px">
                    @if(\App\Helpers\Helper::isSeller())
                      <span
                        style="cursor: pointer; color: #3b76f0;"
                        data-micromodal-toggle="modal-contact-to-do"
                        data-contact-id="{{$contact->primary_id}}"
                      >
                    <img src="/assets/images/heroicons/outline/chat-bubble-left-right.svg" class="heroicon" alt="">
                  </span>
                @endif
                <a href="{{ route(locale(). '.customer-contacts-sizes', $contact->primary_id) }}">
                  <img src="/assets/images/heroicons/outline/sizes.svg" class="heroicon" alt="" />
                </a>
                <a
                  href="#"
                  data-micromodal-trigger="modal-edit-contact"
                  class="edit-contact-button text-decoration-none"
                  data-url="{{ route(locale(). '.editContact') }}"
                  data-id="{{ $contact->primary_id ?? '' }}"
                  data-name="{{ $contact->name ?? '' }}"
                  data-email="{{ $contact->email ?? '' }}"
                  data-phone="{{ $contact->phone_number ?? '' }}"
                  data-type="{{ $contact->type ?? '' }}"
                  data-has_account="{{ $contact->has_account ?? '' }}"
                  data-store_admin="{{ $contact->is_shop_admin ?? '' }}"
                >
                  <img src="/assets/images/heroicons/outline/pencil-square.svg" class="heroicon" alt="">
                </a>
{{--                <span--}}
{{--                  style="cursor: pointer; color: #3b76f0;"--}}
{{--                  data-contact-id="{{$contact->primary_id}}"--}}
{{--                  data-micromodal-toggle="modal-contact-comment"--}}
{{--                >--}}
{{--                  <i class="fas fa-comments"></i>--}}
{{--                </span>--}}
                @if(\App\Helpers\Helper::isSuperAdmin() || !($contact->has_account && $contact->is_shop_admin))
                <a
                  href="#"
                  class="remove-contact-button text-color-critic-strong"
                  data-url="{{ route(locale(). '.removeContact', $contact->primary_id) }}"
                >
                  <img src="/assets/images/heroicons/solid/trash.svg" class="heroicon" alt="">
                </a>
                @endif
              </td>
              @endif
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="col-12 d-lg-none">
        @foreach($contacts as $contact)
        <div class="record-item">
          <div class="row">
            <div class="col-12 col-md-6">
              <div class="record-title">{{ __('customer.contacts.table-col.id') }}:</div>
              {{ $contact->primary_id ?? '-'}}
            </div>
            <div class="col-12 col-md-6">
              <div class="record-title">{{ __('customer.contacts.table-col.name') }}:</div>
              {{ $contact->name ?? '-' }}
            </div>
            <div class="col-12 col-md-6">
              <div class="record-title">{{ __('customer.contacts.table-col.email') }}:</div>
              {{ $contact->email ?? '-' }}
            </div>
            <div class="col-12 col-md-6">
              <div class="record-title">{{ __('customer.contacts.table-col.phone') }}:</div>
              {{ $contact->phone_number ?? '-' }}
            </div>
            @if(\App\Helpers\Helper::isShopAdmin())
            <div class="col-12 col-6">
              <div class="record-title">{{ __('customer.contacts.table-col.action') }}:</div>
              @if(\App\Helpers\Helper::isSeller())
                <button
                  class="button is-critic is-small mb-1"
                  style="cursor: pointer; background-color: #3681ab"
                  data-micromodal-toggle="modal-contact-to-do"
                  data-contact-id="{{$contact->primary_id}}"
                >
                  Todo
                </button>
              @endif
              <a
                href="#"
                style="background-color: #3681ab"
                data-micromodal-trigger="modal-edit-contact"
                class="button is-critic is-small edit-contact-button mb-1"
                data-url="{{ route(locale(). '.editContact') }}"
                data-id="{{ $contact->primary_id ?? '' }}"
                data-name="{{ $contact->name ?? '' }}"
                data-email="{{ $contact->email ?? '' }}"
                data-phone="{{ $contact->phone_number ?? '' }}"
                data-type="{{ $contact->type ?? '' }}"
                data-has_account="{{ $contact->has_account ?? '' }}"
                data-store_admin="{{ $contact->is_shop_admin ?? '' }}"
              >
                {{ __('base.edit_contact') }}
              </a>
              <span
                class="button is-critic is-small mb-1"
                style="cursor: pointer; background-color: #3681ab"
                data-contact-id="{{$contact->primary_id}}"
                data-micromodal-toggle="modal-contact-comment"
              >
               {{ __('crm.comment') }}
              </span>
              <a
                href="#"
                class="button is-critic is-small remove-contact-button mb-1"
                data-url="{{ route(locale(). '.removeContact', $contact->primary_id) }}"
              >
                {{ __('base.remove') }}
              </a>
            </div>
            @endif
          </div>
        </div>
        @endforeach
      </div>

    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  MicroModal.init({
    disableFocus: true,
    onShow: modal => {
      if (modal.id === 'modal-1-contact' || modal.id === 'modal-edit-contact') {
        $("body, html").css('overflow', 'hidden');
        $('input[name="name"]').blur();
        $('input[name="edit_name"]').blur();
      }
    },
    onClose: modal => {
      if (modal.id === 'modal-1-contact' || modal.id === 'modal-edit-contact') {
        $("body, html").css('overflow', '');
      }
      document.activeElement.blur();
    },
  });
  $(document).ready(function() {
    $('.modal__close_one').on('click', function() {
      const modalId = $(this).closest('.modal').attr('id');
      const modal = document.getElementById(modalId);
      modal.classList.remove('is-open');
      modal.setAttribute('aria-hidden', 'true');
      $('body, html').css('overflow', '');
    });
  });
  $('.modal__container input').on('mousedown', function(e) {
    e.stopPropagation();
  });
  @if($errors->any() && !$errors->has('remove-failed'))
    @if(old('id', false))
      MicroModal.show('modal-edit-contact');
    @else
      MicroModal.show('modal-1-contact');
    @endif
  @endif
  $(function() {
    $('.remove-contact-button').on('click', function() {
      if (!confirm('{{ __("base.remove_contact") }}')) {
        return;
      }
      let url = $(this).data('url');
      let token = $("meta[name=csrf-token]").attr("content");
      $('<form action="' + url + '" method="post"><input type="hidden" name="_token" value="' + token +
        '"><input type="hidden" name="_method" value="delete"></form>').appendTo('body').submit().remove();
    });

      $('#contact-modal-form').submit((e) => {
        $('#modal-submit').attr('disabled',true);
        $('#contact-create-loader').css({'display': 'block'})
      })
    });
    $(document).ready(function() {
      function closeAllCustomSelects() {
        $('.custom-select').removeClass('active-select');
        $('.options-list').hide();
      }
      function handleCustomSelectClick(event) {
        const target = $(event.target);
        if (
          !target.closest('.custom-select').length &&
          !target.closest('.options-list').length
        ) {
          $('.custom-select').removeClass('active-select');
          $('.options-list').hide();
        }
      }

      $('.select-header').click(function() {
        let customSelect = $(this).closest('.custom-select');
        let optionsList = customSelect.find('.options-list');

        if (optionsList.is(':hidden')) {
          closeAllCustomSelects();
          customSelect.addClass('active-select');
          optionsList.show();
        } else {
          customSelect.removeClass('active-select');
          optionsList.hide();
        }
      });

      $('.options-list li').click(function() {
        let selectedOption = $(this);
        let customSelect = selectedOption.closest('.custom-select');
        let radioInput = selectedOption.find('input[type="radio"]');
        let label = selectedOption.find('label').text();
        let selectOption = customSelect.find('.select-option');

        customSelect.find('.options-list li').removeClass('active');
        selectedOption.addClass('active');
        radioInput.prop('checked', true);
        selectOption.text(label);

        let optionText = $(this).find('label').text();
        $(this).closest('.custom-select').find('.selected-option').text(optionText);

        $(this).addClass('selected').siblings().removeClass('selected');
        $(this).closest('.options-list').hide();
      });
      $(document).on('click', '.modal', handleCustomSelectClick);
      $('.modal__container').on('click', handleCustomSelectClick);
    });
  </script>
@endpush
@push('modals')
  @include('components.creating-contact')

  <div class="modal micromodal-slide" id="modal-edit-contact" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-modal-edit-contact-title">
        <header class="modal__header">
          <h2 class="modal__title" id="modal-modal-edit-contact-title">
            {{ __('customer.contacts.edit_contact') }}
          </h2>
          <button class="modal__close_one" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <form method="post" id="edit-contact-form" action="{{ route(locale(). '.editContact') }}">
          @csrf
          <main class="modal__content" id="modal-modal-edit-contact-content">
            <div class="">
              <div class="">
                <div class="">
                  @error('failed')
                  <div class="col-12">
                    <div class="message is-critic">{{ __($message) }}</div>
                  </div>
                  @enderror
                  <div class="form-field">
                    <label for="edit-name">{{ __('customer.contacts.contact_name') }}</label>
                    <input id="edit-name" class="form-input @error('edit_name') border-danger @enderror" name="edit_name" value="{{ old('edit_name', '') }}">
                    <input type="hidden" name="id" value="{{ old('id', '') }}">
                  </div>
                  <div class="form-field">
                    <label for="edit-email">{{ __('customer.contacts.contact_email') }}</label>
                    <input id="edit-email" class="form-input @error('edit_email') border-danger @enderror" name="edit_email" value="{{ old('edit_email', '') }}">
                  </div>
                  <div class="form-field mb-2">
                    <label for="edit-phone">{{ __('customer.contacts.contact_phone') }}</label>
                    <input id="edit-phone" class="form-input @error('edit_phone') border-danger @enderror" name="edit_phone" value="{{ old('edit_phone', '') }}">
                  </div>
                  {{--                <div class="form-field">--}}
                  {{--                  <button id="send_invite_to_contact" type="submit" class="modal__btn" name="send_invitation"--}}
                  {{--                          style="background: #2984D9; color: #fff;width: 205px;">--}}
                  {{--                    {{__('crm.send_invitation')}}--}}
                  {{--                  </button>--}}
                  {{--                </div>--}}
                  <div class="form-field">
                    <label for="edit_type" class="sub-title">{{__('crm.contact_type')}}</label>
                    <div class="custom-select" data-box="edit_type">
                      <div class="select-header">
                        <span class="selected-option">{{__('crm.select_title')}}</span>
                      </div>
                      <ul class="options-list">
                        @foreach( \App\Models\CRM\Contact::listTitles() as $id=>$title)
                          <li>
                            <input type="radio" id="{{$id}}" value="{{$id}}" name="edit_type">
                            <label class="m-0 ml-2" for="{{$id}}">{{__('position.' . $title)}}</label>
                          </li>
                        @endforeach
                      </ul>
                    </div>
                  </div>
                  <div class="form-field">
                    <label for="edit_user_role" class="sub-title">{{__('crm.user_rights')}}</label>
                    <div class="custom-select" data-box="edit_user_role">
                      <div class="select-header">
                        <span class="selected-option">{{__('crm.select_user_rights')}}</span>
                      </div>
                      <ul class="options-list" style="max-height: 100px;">
                        @if(\App\Helpers\Helper::isShopAdmin())
                          @foreach(\App\Models\CRM\Contact::listUserRoles() as $id=>$title)
                            <li>
                              <input type="radio" id="{{$id}}" value="{{$id}}" name="edit_user_role">
                              <label class="m-0 ml-2" for="{{$id}}">{{$title}}</label>
                            </li>
                          @endforeach
                        @else
                          @foreach(\App\Models\CRM\Contact::listUserRoles() as $id=>$title)
                            @if($id !== 'admin')
                              <li>
                                <input type="radio" id="{{$id}}" value="{{$id}}" name="edit_user_role">
                                <label class="m-0 ml-2" for="{{$id}}">{{$title}}</label>
                              </li>
                            @endif
                          @endforeach
                        @endif
                      </ul>
                    </div>
                  </div>
                  <div class="form-field position-relative pb-2 mb-3">
                    <div class="invite-sent-popup message is-success" style="display: none;width: 205px;">
                      {{ __('crm.invitation_sent') }}
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </main>
          <footer class="modal__footer d-flex justify-content-md-end flex-column flex-md-row">
            <button type="button" class="button is-faint-weak is-small mr-md-2 modal__close_one" data-micromodal-close aria-label="Close this dialog window">{{ __('customer.objects.close') }}</button>
            <button id="modal-submit" class="button is-primary is-small mt-2 mt-md-0 sendObjectData">{{ __('customer.objects.save') }}</button>
          </footer>
        </form>
      </div>
    </div>
  </div>

@if(\App\Helpers\Helper::isSeller())
<div
  class="modal micromodal-slide"
  id="modal-contact-to-do"
  aria-hidden="true"
  name="modal-contact-to-do"
  data-modal-contact-to-do_customer_id=""
  data-get-all-coment-url="{{ route(locale() . '.last-contact-comment') }}"
>
  <div class="modal__overlay" tabindex="-1">
    <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-contact-to-do">
      <header class="modal__header">
        <h2 class="crm-modal-title">
          {{__('crm.contact_todo_tab_2')}}
        </h2>
        <button class="modal__close_one" aria-label="Close modal" data-micromodal-close></button>
      </header>
      <main class="modal__content">
        <div class="crm-modal-tabs">
          <nav class="crm-modal-tabs-items mb-3">
            <a href="#contact-to-do_tab_1" data-id="1" class="crm-modal-tabs-item todo-contact-list-js" style="outline: #0000 auto 1px !important;"><span>{{__('crm.contact_todo_tab_1')}}</span></a>
            <a href="#contact-to-do_tab_2" data-id="2" class="crm-modal-tabs-item todo-contact-id-js-contacts" style="outline: #0000 auto 1px !important;"><span>{{__('crm.contact_todo_tab_2')}}</span></a>
          </nav>

          <div class="crm-modal-tabs-body">
            <div id="contact-to-do_tab_1" class="crm-modal-tabs-block">
              <div class="mt-4">
                <div class="d-flex justify-content-between mb-2">
                  <div>{{__('crm.three_recent_status_changes')}}</div>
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
            </div>
            <div id="contact-to-do_tab_2" class="crm-modal-tabs-block">
              @include('crm.todo.create_form', ['setHiddenInputs' => false])
            </div>
          </div>
        </div>
      </main>
      <footer id="todo-create-modal-footer" class="modal__footer">
        <button class="modal__btn mr-2" form="create-or-update-todo" type="submit" style="background: #2984D9; color: #fff;">{{__('crm.save')}}</button>
        <button class="modal__btn" data-micromodal-close aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
      </footer>
    </div>
  </div>
</div>
@endif
@endpush

@push('scripts')
  <script>
    /*
    $.ajax({
      type: 'GET',
      url: "{{ route(locale() . '.dev-contacts') }}",
      data: {
        _token: "{{ csrf_token() }}",
        page : 2,
        // email : 'email@gmail.com',
        // phone_number : 3213213123,
        // type : 0,
        // primary_id: 2757,
        // user_role : 1,
        // has_account : 1,
        // is_shop_admin : 1,
      },
      error: function (jqXHR) {

      },
      success: function (data) {
        $('.invite-sent-popup').show(300);
        setTimeout(function () {
          $('.invite-sent-popup').hide(300);
        }, 3000);
      }
    })
    */
    MicroModal.init({
      disableFocus: true,
      onClose: function() {
        document.activeElement.blur();

        const customSelectType = $('.custom-select[data-box="edit_type"]');
        customSelectType.find('.selected-option').text('');
        customSelectType.find('input[type="radio"]').prop('checked', false);
        customSelectType.find('li').removeClass('selected');

        const customSelectUserRole = $('.custom-select[data-box="edit_user_role"]');
        customSelectUserRole.find('.selected-option').text('');
        customSelectUserRole.find('input[type="radio"]').prop('checked', false);
        customSelectUserRole.find('li').removeClass('selected');
      }
    });

    const editContact = (e) => {
      e.preventDefault();

      const editTypeValue = e.currentTarget.getAttribute('data-type');
      let hasAccount = e.currentTarget.getAttribute('data-has_account');
      let storeAdmin = e.currentTarget.getAttribute('data-store_admin');
      const selectUserRoleValue = hasAccount === '1' ? (storeAdmin === '1' ? 'admin' : 'user') : 'no_account';
      $('#edit-contact-form select[name=edit_user_role]').val(selectUserRoleValue);

      const customSelectType = $('.custom-select[data-box="edit_type"]');
      const selectedLiType = customSelectType.find(`li input#${editTypeValue}`).closest('li');
      selectedLiType.addClass('selected').siblings().removeClass('selected');
      customSelectType.find('input[type="radio"]').prop('checked', false);
      customSelectType.find(`input#${editTypeValue}`).prop('checked', true);
      customSelectType.find('.selected-option').text($(`label[for="${editTypeValue}"]`).first().text());

      const customSelectUserRole = $('.custom-select[data-box="edit_user_role"]');
      const selectedLiUserRole = customSelectUserRole.find(`li input#${selectUserRoleValue}`).closest('li');
      selectedLiUserRole.addClass('selected').siblings().removeClass('selected');
      customSelectUserRole.find('input[type="radio"]').prop('checked', false);
      customSelectUserRole.find(`input#${selectUserRoleValue}`).prop('checked', true);
      customSelectUserRole.find('.selected-option').text($(`label[for="${selectUserRoleValue}"]`).first().text());

      $('#edit-contact-form input[name=id]').val(e.currentTarget.getAttribute('data-id'));
      $('#edit-contact-form input[name=edit_name]').val(e.currentTarget.getAttribute('data-name'));
      $('#edit-contact-form input[name=edit_email]').val(e.currentTarget.getAttribute('data-email'));
      $('#edit-contact-form input[name=edit_phone]').val(e.currentTarget.getAttribute('data-phone'));
    };

    $('#send_invite_to_contact').on('click', function (e) {
      $(this).blur();
      e.stopPropagation();
      e.preventDefault();
      let contactId = $('#modal-edit-contact input[name=id]').val();
      let contactEmail = $('#modal-edit-contact input[name=edit_email]').val();

      $.ajax({
        type: 'POST',
        url: "{{route(locale() . '.send-invite-contact')}}",
        data: {
          _token: "{{ csrf_token() }}",
          contact_id: contactId,
          contact_email: contactEmail
        },
        error: function (jqXHR) {

        },
        success: function (data) {
          $('.invite-sent-popup').show(300);
          setTimeout(function () {
            $('.invite-sent-popup').hide(300);
          }, 3000);
        }
      })
    })

    $('.edit-contact-button').on('click', editContact);

    $('#form_add_new_comment').on('submit', function (e) {
      e.preventDefault();
      e.stopPropagation();
      $.ajax({
        type: 'POST',
        url: '{{ route(locale() . '.add-new-comment')}}',
        data: {
          _token: "{{ csrf_token() }}",
          primary_contact_id: $('.crm-modal-tabs-block input[name=contact_id]').val(),
          comment: $('.crm-modal-tabs-block #comment').val(),
          entity: 'contact',
        },
        success: function (data) {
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

           if (modalCustomId === 'modal-contact-to-do') {
             location.hash = 'contact-to-do_tab_1'

             document.querySelector('[form="create-or-update-todo"]').classList.add('d-none')

             document.getElementById('contact-to-do-loader').classList.remove('d-none')
             document.getElementById('contact-to-do-block').classList.add('d-none')

             const contactId = Number(event.target.closest('[data-contact-id]').dataset.contactId)
             document.getElementById('modal-contact-to-do').setAttribute('data-modal-contact-to-do_customer_id', contactId)
             const companytId = Number(document.querySelector('#todo-company-ids option').value)

             setContactIdToData(contactId)
             setCompanyIdToData(companytId)
             const contactSelectOption = $('#create-or-update-todo [name="contact_id"] option')
             contactSelectOption.val(contactId)

             $.ajax({
               type: 'POST',
               url: "{{ route(locale() . '.get-todo-by-contact-id') }}",
               data: {
                 _token: "{{ csrf_token() }}",
                 primary_contact_id: contactId
               },
               success: function (data) {
                 document.querySelector('#todo-company-ids option').value = data.contact.company_id
                 const contactSelectOption = $('#create-or-update-todo [name="contact_id"] option')
                 contactSelectOption.val(data.contact.id)

                 let contactTODO = ''

                 let i = 1
                 data.todos_profile_contact.forEach(item => {

                   if (!isShowTodoToCurrentUser(data.current_user, item)) {
                     return
                   }

                   let todoDescriptionBlock = ''
                   if (item.description && item.description.length > 40) {
                     todoDescriptionBlock = `
                        <div>
                          <div class="comment-block-ellipsis">${item.description}</div>
                          <div class="step-active" data-show-comment-block-ellipsis="" style="cursor: pointer;">Visa mer</div>
                        </div>`
                   } else {
                     todoDescriptionBlock = item.description || '-'
                   }

                   let taskTime = moment(item.task_date_end).format('DD-MM-YY')

                   contactTODO +=
                     `<div class="pt-2">
                          <div class="row">
                              <div class="col-sm-1">${i}.</div>
                              <div class="col-sm-6">${item.header}</div>
                              <div class="col-sm-5"> ${taskTime}</div>
                          </div>
                          <div class="row mt-1">
                            <div class="col-sm-1"></div>
                            <div class="col-11"> ${todoDescriptionBlock}</div>
                          </div>
                        </div>`
                   ++i
                 })
                 document.getElementById('contact-to-do-block').innerHTML = contactTODO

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

                 document.getElementById('contact-to-do-loader').classList.add('d-none')
                 document.getElementById('contact-to-do-block').classList.remove('d-none')
               },
               error: function (jqXHR) {

               },
             })
           }


          MicroModal.show(modalCustomId, {
            disableScroll: true,
            awaitCloseAnimation: true,
            onClose: () => {
              if (modalCustomId === 'modal-show-assigned-customers-list') {
                setTimeout(() => {
                  $("#crm-assign-call-list").select2("val", "0");

                  listOfLists
                    .querySelectorAll('tbody[data-list-id]')
                    .forEach(table => {
                      table.classList.add('d-none')
                      currentCustomers.dataset.isActive = false
                    })

                  users = document.querySelectorAll('[data-user-id]')
                  users.forEach(item => {
                    if (item.classList.contains('to-delete-js-css')) {
                      item.classList.remove('to-delete-js-css')
                    } else if (item.classList.contains('to-add-js-css')) {
                      item.remove()
                    }
                  })
                }, 300)
              } else if (modalCustomId === 'modal-contact-comment') {
                document.getElementById('form_add_new_comment').reset()
              }
              document.activeElement.blur();
            }
          });
        });
      });
    }

    const prepareContactCommentModal = () => {
      const modal = document.getElementById('modal-contact-comment')

      if (modal !== null) {
        const tabs = modal.querySelectorAll('.crm-modal-tabs-item')

        for (let i = 0; i < tabs.length; i++) {
          tabs[i].addEventListener('click', (e) => {
            const curTab = tabs[i].dataset.id

            for (let j = 0; j < tabs.length; j++) {
              if (curTab == 1) {
                document.getElementById('contact_comment_tab_2_btn').classList.add('d-none')
              } else {
                document.getElementById('contact_comment_tab_2_btn').classList.remove('d-none')
              }
            }
          })
        }
      }
    }

    const prepareContactTodoModal = () => {
      const modal = document.getElementById('modal-contact-to-do')
      if (modal !== null) {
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
    }
    const setContactIdToData = (contactId) => {
      $('.todo-contact-id-js-contacts').data('contact-id', contactId)
      $('[name="hidden_contact_id"]').val(contactId)
    }

    const setCompanyIdToData = (companytId) => {
      $('[name="hidden_company_id"]').val(companytId)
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

    modalHendler()
  </script>
@endpush
