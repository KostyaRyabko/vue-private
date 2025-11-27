@extends('layouts.app')

@section('content')
  <div class="wrapper">
    <div class="crm-container">
      <div id="error-non-status" class="alert alert-danger" role="alert">
        {{__('message.failed.status_reserved')}}
      </div>
    </div>
    <div class="crm-container">
      <div class="main-part crm-box">

{{--        <div class="crm-box-top-part justify-content-end">--}}
{{--          <button class="crm-btn btn-assign m-0" data-tab="statuses" data-micromodal-toggle="modal-add-new-status">{{__('crm.add')}}</button>--}}
{{--          <button class="crm-btn btn-assign m-0" data-tab="todo_type" data-micromodal-toggle="modal-add-new-todo-type">{{__('crm.add')}}</button>--}}
{{--        </div>--}}

        <div class="crm-company-tabs">
          <div class="crm-company-tabs-item d-flex justify-content-between mb-2">
            <div class="d-flex flex-wrap">
              <div class="mr-3">
                <a class="crm-company-info-tab mb-3" href="#statuses"  data-show-tab="statuses">{{__('crm.statuses')}}</a>
              </div>

              @if(\App\Helpers\Helper::isSuperAdmin())
                <div class="mr-3">
                  <a class="crm-company-info-tab mb-3" href="#todo_type"  data-show-tab="todo_type">{{__('crm.todo_types')}}</a>
                </div>
              @endif

              @if(\App\Helpers\Helper::isSuperAdmin())
                <div class="mr-3">
                  <a class="crm-company-info-tab mb-3" href="#shop_messages"  data-show-tab="shop_messages">{{__('crm.shop_messages')}}</a>
                </div>
              @endif

            </div>

            <div>
              <button class="crm-btn btn-assign m-0" data-tab="statuses" data-micromodal-toggle="modal-add-new-status">{{__('crm.add')}} {{__('crm.status')}}</button>
              @if(\App\Helpers\Helper::isSuperAdmin())
                <button class="crm-btn btn-assign m-0" data-tab="todo_type" data-micromodal-toggle="modal-add-new-todo-type">{{__('crm.add')}} {{__('crm.todo_type')}}</button>
              @endif
              @if(\App\Helpers\Helper::isSuperAdmin())
                <button class="crm-btn btn-assign m-0" data-tab="shop_messages" data-micromodal-toggle="modal-add-new-shop-message">{{__('crm.add')}} {{__('crm.shop_message')}}</button>
              @endif
            </div>
          </div>

          <div class="crm-company-tabs-body">
            <div class="" data-tab="statuses">
              <table id="crm-desktop-table-status" class="crm-table">
                <tbody class="company-table statuses-js">
                @forelse($statusList as $status)
                  <tr data-color="{{$status->color ?? ''}}" data-status-id="{{$status->id}}">
                    <td  style="border-left: 10px solid {{$status->color ?? ''}};">{{$status->name}}</td>
                    <td></td>
                    <td width="45" class="action-icon" data-micromodal-toggle="modal-change-status">
                        <img src="/assets/images/pencil_icon.svg" alt="Isac Aiderfors" class="heroicon">
                    </td>
                    <td width="45" class="action-icon" @if($status->required_status != 1) data-micromodal-toggle="modal-remove-status" @endif>
                      <img
                        src="/assets/images/delete_icon.svg" class="heroicon"
                        @if($status->required_status == 1) style="opacity: 0.5; cursor: auto;" @endif
                        alt="Isac Aiderfors"
                      >
                    </td>
                  </tr>
                @empty
                  <span class="empty-status-list">{{__('crm.empty_list')}}</span>
                @endforelse
                </tbody>
              </table>
            </div>

            @if(\App\Helpers\Helper::isSuperAdmin())
              <div class="" data-tab="todo_type">
              <table id="crm-desktop-table-todo-type" class="crm-table">
                <tbody class="company-table todo-type-js">
                @forelse($todoTypeList as $todoType)
                  <tr data-color="{{$todoType->color ?? ''}}" data-todo-type-id="{{$todoType->id}}">
                    <td  style="border-left: 10px solid {{$todoType->color ?? ''}};">{{$todoType->name}}</td>
                    <td></td>
                    <td width="45" class="action-icon" data-micromodal-toggle="modal-change-todo-type">
                      <img src="/assets/images/pencil_icon.svg" alt="Isac Aiderfors" class="heroicon">
                    </td>
                    <td width="45" class="action-icon" data-micromodal-toggle="modal-remove-todo-type">
                      <img src="/assets/images/delete_icon.svg" alt="Isac Aiderfors" class="heroicon">
                    </td>
                  </tr>
                @empty
                  <span class="empty-todo-type-list">{{__('crm.empty_list')}}</span>
                @endforelse
                </tbody>
              </table>
            </div>
            @endif

            @if(\App\Helpers\Helper::isSuperAdmin())
              <div class="" data-tab="shop_messages">
                @php
                /*echo "<pre>";
                  var_dump($shopMessages);die;*/
                @endphp
                <table id="crm-desktop-table-todo-type" class="crm-table">
                  <tbody class="company-table todo-type-js">
                  @forelse($shopMessages as $message)
                    <tr data-color="{{$message->color ?? ''}}" data-status="{{ $message->status }}" data-sort-order="{{ $message->sort_order }}" data-shop-message-id="{{$message->id}}">
                      <td class="text-break" style="border-left: 10px solid {{'#' . $message->color ?? ''}};">{{$message->name}}</td>
                      <td>
                        {{__('crm.sort_order') . ': ' . $message->sort_order}}
                      </td>
                      <td>
                        {{ __('crm.message_status') }}:
                        <strong class="message-status-item">
                          {{ ($message->status) ? 'enabled' : 'disabled' }}
                        </strong>
                      </td>
                      <td width="45" class="action-icon" data-micromodal-toggle="modal-change-message-type">
                        <img src="/assets/images/pencil_icon.svg" alt="Isac Aiderfors" class="heroicon">
                      </td>
                      <td width="45" class="action-icon" data-micromodal-toggle="modal-remove-message-type">
                        <img src="/assets/images/delete_icon.svg" alt="Isac Aiderfors" class="heroicon">
                      </td>
                    </tr>
                  @empty
                    <span class="empty-todo-type-list">{{__('crm.empty_list')}}</span>
                  @endforelse
                  </tbody>
                </table>
              </div>
            @endif
          </div>
        </div>

      </div>
    </div>
  </div>


{{--  statuses--}}
  <div class="modal micromodal-slide" id="modal-add-new-status" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-add-new-status-title">
        <header class="modal__header">
          <h2 class="crm-modal-title" id="modal-add-new-status-title">
            {{__('crm.add_new_status')}}
          </h2>
          <button class="modal__close" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <main class="modal__content" id="modal-add-new-status-content">
          <div>
            <form id="form-status-create" action="{{route(locale() . '.create-status')}}" method="POST">
              @csrf
              {{-- <label for="status"> --}}
              <div>
                <div class="mb-2">
                  {{__('crm.create_status')}}
                </div>
                <div class="d-flex">
                  <input type="text" id="modal-add-new-status-name" class="form-input" name="status">
                  <input type="color" class="ml-2" name="status_color" style="height: auto; border: none;">
                </div>
              </div>
            </form>

          </div>
        </main>
        <footer class="modal__footer">
          <button type="submit" for="form-status-create" style="background: #2984D9; color: #fff;" class="save-status modal__btn mr-2" value="Save new status">{{__('crm.save')}}</button>
          <button class="modal__btn mr-2" data-micromodal-close aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
        </footer>
      </div>
    </div>
  </div>

  <div class="modal micromodal-slide" id="modal-change-status" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-change-status-title">
        <header class="modal__header">
          <h2 class="crm-modal-title" id="modal-change-status-title">
            {{__('crm.change_status')}}
          </h2>
          <button class="modal__close modal__close_one" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <main class="modal__content" id="modal-change-status-content">
          <div>
            <form id="form-status-change" action="{{route(locale() . '.edit-status')}}" method="POST">
              @csrf
              <input type="hidden" name="id">
              <div>
                <div class="mb-2">
                  {{-- Create status --}}
                </div>
                <div class="d-flex">
                  <input type="text" class="form-input" name="status">
                  <input type="color" class="ml-2" name="status_color" style="height: auto; border: none;">
                </div>
              </div>
            </form>
          </div>
        </main>
        <footer class="modal__footer">
          <button type="submit" form="form-status-change" style="background: #2984D9; color: #fff;" class="change-status modal__btn mr-2" value="Save new status">{{__('crm.save')}}</button>
          <button class="modal__btn modal__close_one" data-micromodal-close aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
        </footer>
      </div>
    </div>
  </div>

  <div class="modal micromodal-slide" id="modal-remove-status" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-remove-status">
        <header class="modal__header">
          <h2 class="crm-modal-title" id="modal-remove-status">
            {{__('crm.remove_status')}}
          </h2>
          <button class="modal__close modal__close_one" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <main class="modal__content" id="modal-remove-status">
          <div>
            <form id="form-status-delete" action="{{route(locale() . '.delete-status')}}" method="POST">
              @csrf
              <input type="hidden" id="deleted-status-id" name="id">
              <div>
                <div class="mb-2">
                  {{__('crm.are_you_sure_you_want_to_delete_status')}} <strong>"<span id="name-of-the-deleted-status"></span>"</strong>?
                </div>
              </div>
            </form>
          </div>
        </main>
        <footer class="modal__footer">
          <button type="submit" form="form-status-delete" style="background: #2984D9; color: #fff;" class="delete-status modal__btn mr-2" value="Save new status">{{__('crm.remove')}}</button>
          <button class="modal__btn modal__close_one" data-micromodal-close aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
        </footer>
      </div>
    </div>
  </div>

{{-- messages --}}
  <div class="modal micromodal-slide" id="modal-add-new-shop-message" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container shop-messages-container" role="dialog" aria-modal="true" aria-labelledby="modal-add-new-todo-type-title">
        <header class="modal__header">
          <h2 class="crm-modal-title" id="modal-add-new-todo-type-title">
            {{__('crm.create_shop_message')}}
          </h2>
          <button class="modal__close modal__close_one" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <main class="modal__content" id="modal-add-new-todo-type-content">
          <div>
            <form id="form-shop-message-create" action="{{route(locale() . '.create-shop-message')}}" method="POST">
              @csrf
              {{-- <label for="status"> --}}
              <div>
                <div class="d-flex justify-content-between">
                  <div style="width: 46%" class="d-flex flex-column">
                    <div>{{ __('crm.shop_message_item') }}</div>
                  </div>
                  <div style="width: 17%" class="d-flex flex-column">
                    <div>{{ __('crm.shop_message_color') }}</div>
                  </div>
                  <div style="width: 17%" class="d-flex flex-column">
                    <div>{{ __('crm.shop_message_order') }}</div>
                  </div>
                  <div style="width: 14%" class="d-flex flex-column">
                    <div>{{ __('crm.is_enabled') }}</div>
                  </div>
                </div>
                <div class="d-flex justify-content-between">
                  <input style="width: 46%" type="text" id="modal-add-new-shop-messsage-name" class="form-input" name="shop_message_name" >
                  <select style="width: 17%" name="shop_message_status" id="" >
                    <option value="">Please select</option>
                    <option value="E0EEFF" style="background-color: #E0EEFF;">Info</option>
                    <option value="FFDCDD" style="background-color: #FFDCDD;">Felmeddelande</option>
                    <option value="FFF6D3" style="background-color: #fff6d3;">Warning</option>
                    <option value="F8FFFB" style="background-color: #F8FFFB;">Success</option>
                  </select>
                  <input type="number" name="shop_message_sort_order" placeholder="Sort" min="0" style="width: 17%">
                  <div class="d-flex justify-content-start align-content-center" style="width: 14%">
                    <input type="checkbox" name="shop_message_enabled" class="col-6">
                  </div>
                </div>
              </div>
            </form>

          </div>
        </main>
        <footer class="modal__footer">
          <button type="submit" for="form-shop-message-create" style="background: #2984D9; color: #fff;" class="save-shop-message modal__btn mr-2" value="Save new message">{{__('crm.save')}}</button>
          <button class="modal__btn modal__close_one" data-micromodal-close aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
        </footer>
      </div>
    </div>
  </div>

{{--  todo_type--}}
  <div class="modal micromodal-slide" id="modal-add-new-todo-type" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-add-new-todo-type-title">
        <header class="modal__header">
          <h2 class="crm-modal-title" id="modal-add-new-todo-type-title">
            {{__('crm.add_new_todo_type')}}
          </h2>
          <button class="modal__close modal__close_one" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <main class="modal__content" id="modal-add-new-todo-type-content">
          <div>
            <form id="form-todo-type-create" action="{{route(locale() . '.create-todo-type')}}" method="POST">
              @csrf
              {{-- <label for="status"> --}}
              <div>
                <div class="mb-2">
                  {{__('crm.create_todo_type')}}
                </div>
                <div class="d-flex">
                  <input type="text" id="modal-add-new-todo-type-name" class="form-input" name="todo_type_name">
                  {{-- <input type="text" name="status"> --}}
                  <input type="color" class="ml-2" name="todo_type_color" style="height: auto; border: none;">
                </div>
              </div>
            </form>

          </div>
        </main>
        <footer class="modal__footer">
          <button type="submit" for="form-todo-type-create" style="background: #2984D9; color: #fff;" class="save-todo-type modal__btn mr-2" value="Save new status">{{__('crm.save')}}</button>
          <button class="modal__btn modal__close_one" data-micromodal-close aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
        </footer>
      </div>
    </div>
  </div>

  <div class="modal micromodal-slide" id="modal-change-todo-type" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-todo-type-todo-type-title">
        <header class="modal__header">
          <h2 class="crm-modal-title" id="modal-change-todo-type-title">
            {{__('crm.change_todo_type')}}
          </h2>
          <button class="modal__close modal__close_one" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <main class="modal__content" id="modal-change-todo-type-content">
          <div>
            <form id="form-todo-type-change" action="{{route(locale() . '.edit-todo-type')}}" method="POST">
              @csrf
              <input type="hidden" name="id">
              <div>
                <div class="mb-2">
                  {{-- Create status --}}
                </div>
                <div class="d-flex">
                  <input type="text" class="form-input" name="todo_type_name">
                  <input type="color" class="ml-2" name="todo_type_color" style="height: auto; border: none;">
                </div>
              </div>
            </form>
          </div>
        </main>
        <footer class="modal__footer">
          <button type="submit" form="form-todo-type-change" style="background: #2984D9; color: #fff;" class="change-todo-type modal__btn mr-2">{{__('crm.save')}}</button>
          <button class="modal__btn modal__close_one" data-micromodal-close aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
        </footer>
      </div>
    </div>
  </div>

  <div class="modal micromodal-slide" id="modal-remove-todo-type" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-remove-todo-type">
        <header class="modal__header">
          <h2 class="crm-modal-title" id="modal-remove-todo-type">
            {{__('crm.remove_todo_type')}}
          </h2>
          <button class="modal__close modal__close_one" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <main class="modal__content" id="modal-remove-todo-type">
          <div>
            <form id="form-todo-type-delete" action="{{route(locale() . '.delete-todo-type')}}" method="POST">
              @csrf
              <input type="hidden" id="deleted-todo-type-id" name="id">
              <div>
                <div class="mb-2">
                  {{__('crm.are_you_sure_you_want_to_delete_todo_type')}} <strong>"<span id="name-of-the-deleted-todo-type"></span>"</strong>?
                </div>
              </div>
            </form>
          </div>
        </main>
        <footer class="modal__footer">
          <button type="submit" form="form-todo-type-delete" style="background: #2984D9; color: #fff;" class="delete-todo-type modal__btn mr-2">{{__('crm.remove')}}</button>
          <button class="modal__btn modal__close_one" data-micromodal-close aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
        </footer>
      </div>
    </div>
  </div>

  <div class="modal micromodal-slide" id="modal-change-message-type" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container shop-messages-container" role="dialog" aria-modal="true" aria-labelledby="modal-todo-type-todo-type-title">
        <header class="modal__header">
          <h2 class="crm-modal-title" id="modal-change-shop-message-title">
            {{__('crm.change_todo_type')}}
          </h2>
          <button class="modal__close modal__close_one" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <main class="modal__content" id="modal-change-shop-message-content">
          <div>
            <form id="form-shop-message-change" action="" method="POST">
              @csrf
              <input type="hidden" name="id">
              <div>
                <div class="mb-2">
                  {{-- Create status --}}
                </div>
                <div class="d-flex justify-content-between">
                  <div style="width: 46%" class="d-flex flex-column">
                    <div>{{ __('crm.shop_message_item') }}</div>
                  </div>
                  <div style="width: 17%" class="d-flex flex-column">
                    <div>{{ __('crm.shop_message_color') }}</div>
                  </div>
                  <div style="width: 17%" class="d-flex flex-column">
                    <div>{{ __('crm.shop_message_order') }}</div>
                  </div>
                  <div style="width: 14%" class="d-flex flex-column">
                    <div>{{ __('crm.is_enabled') }}</div>
                  </div>
                </div>
                <div class="d-flex justify-content-between">
                  <input type="text" class="form-input" name="shop_message_name" style="width: 46%">

                  <select name="shop_message_color" id="" style="width: 17%" required>
                    <option value="">Please select</option>
                    <option value="E0EEFF" style="background-color: #E0EEFF;">Info</option>
                    <option value="FFDCDD" style="background-color: #FFDCDD;">Felmeddelande</option>
                    <option value="FFF6D3" style="background-color: #fff6d3;">Warning</option>
                    <option value="F8FFFB" style="background-color: #F8FFFB;">Success</option>
                  </select>



                  <input type="text" name="shop_message_order" style="width: 17%">
                  <div class="d-flex justify-content-start align-content-center" style="width: 14%">
                    <input type="checkbox" name="shop_message_enabled" class="col-6">
                  </div>
                </div>
              </div>
            </form>
          </div>
        </main>
        <footer class="modal__footer">
          <button type="submit" form="form-shop-message-change" style="background: #2984D9; color: #fff;" class="change-todo-type modal__btn mr-2">{{__('crm.save')}}</button>
          <button class="modal__btn modal__close_one" data-micromodal-close aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
        </footer>
      </div>
    </div>
  </div>

  <div class="modal micromodal-slide" id="modal-remove-message-type" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-remove-message-type">
        <header class="modal__header">
          <h2 class="crm-modal-title" id="modal-remove-message-type-heading">
            {{__('crm.remove_todo_type')}}
          </h2>
          <button class="modal__close modal__close_one" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <main class="modal__content" id="modal-remove-todo-type">
          <div>
            <form id="form-shop-message-delete-form" action="" method="POST">
              @csrf
              <input type="hidden" id="deleted-shop-message-id" name="id">
              <div>
                <div class="mb-2">
                  {{__('crm.are_you_sure_you_want_to_delete_todo_type')}} <strong>"<span id="name-of-the-deleted-shop-message"></span>"</strong>?
                </div>
              </div>
            </form>
          </div>
        </main>
        <footer class="modal__footer">
          <button type="submit" form="form-shop-message-delete-form" style="background: #2984D9; color: #fff;" class="delete-todo-type modal__btn mr-2">{{__('crm.remove')}}</button>
          <button class="modal__btn modal__close_one" data-micromodal-close aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
        </footer>
      </div>
    </div>
  </div>

  @push('scripts')
    <script>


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

      const showTab = (hash) => {
        if (hash == '') {
          location.hash = 'statuses'
          hash = location.hash
        }

        const arrOfSimbols =  hash.split('')
        arrOfSimbols.shift()
        const tabName = arrOfSimbols.join('')
        const tabs = document.querySelectorAll('a[data-show-tab]')
        const tabsBlocks = document.querySelectorAll('[data-tab]')

        for (let i = 0; i < tabsBlocks.length; i++) {
          if (tabsBlocks[i].dataset.tab === tabName) {
            tabsBlocks[i].classList.remove('d-none')
          } else {
            tabsBlocks[i].classList.add('d-none')
          }
        }

        for (let i = 0; i < tabs.length; i++) {
          if (tabs[i].getAttribute('href') === hash) {
            tabs[i].classList.add('active')
          } else {
            tabs[i].classList.remove('active')
          }
        }
      }


      // // только для страницы company info
      // if (location.hash.includes('tab_')) {
      //   location.hash = 'contacts'
      // }

      @if(!\App\Helpers\Helper::isSuperAdmin())
        location.hash = ''
      @endif

      showTab(location.hash)

      const tabs = document.querySelectorAll('a[data-show-tab]')
      tabs.forEach(tab => {
        tab.addEventListener('click', () => {
          showTab(tab.getAttribute('href'))
        })
      })


      $('.save-status').on('click', function (event) {
        event.preventDefault();
        event.stopPropagation();

        setModalDisabledOnSubmit('modal-add-new-status')

        const form = document.getElementById('form-status-create')
        const status = form.querySelector('input[name="status"]').value
        const color = form.querySelector('input[name="status_color"]').value

        $.ajax({
          type: 'POST',
          url: "{{ route(locale().'.create-status')}}",
          data: {
            "_token": "{{ csrf_token() }}",
            status: status,
            status_color: color
          },
          success: function (data) {
            MicroModal.close('modal-add-new-status');
            $('input[name="status"]').val('');
            if($('.empty-status-list').length > 0) {
              $('.empty-status-list').remove()
            }
            if(data.nonDeleteStatuses){
{{--              alert("{{__('message.failed.status_reserved')}}");--}}
              $("#error-non-status").show();
            } else {
              $("#error-non-status").hide();
              $('#crm-desktop-table-status tbody').append(`
                <tr data-color="${data.color}" data-status-id="${data.id}">
                  <td  style="border-left: 10px solid ${data.color};">${data.name}</td>
                  <td></td>
                  <td width="45" class="action-icon" data-micromodal-toggle="modal-change-status">
                    <img src="/assets/images/pencil_icon.svg" alt="Isac Aiderfors" class="heroicon">
                  </td>
                  <td width="45" class="action-icon" data-micromodal-toggle="modal-remove-status">
                    <img src="/assets/images/delete_icon.svg" alt="Isac Aiderfors" class="heroicon">
                  </td>
                </tr>
              `)
            }
            setModalDisabledOnSubmit('modal-add-new-status', false)
            modalHendler()
          },
          error: function (err) {
            setModalDisabledOnSubmit('modal-add-new-status', false)
            document.getElementById('modal-add-new-status-name').classList.add('border-danger')
          }
        })
      });

      $('.save-shop-message').on('click', function (event) {
        event.preventDefault();
        event.stopPropagation();

        document.getElementById('modal-add-new-shop-messsage-name').classList.remove('border-danger')
        setModalDisabledOnSubmit('modal-add-new-shop-message')

        let form = document.getElementById('form-shop-message-create');
        let name = form.querySelector('input[name="shop_message_name"]').value;
        let color = form.querySelector('select[name="shop_message_status"]').value;
        let sortOrder = form.querySelector('input[name="shop_message_sort_order"]').value;
        let status = 1*jQuery(form).find('input[name = shop_message_enabled]').prop('checked');
        console.log(sortOrder)
        console.log(name)
        console.log(color)
        $.ajax({
          type: 'POST',
          url: "{{ route(locale().'.create-shop-message')}}",
          data: {
            "_token": "{{ csrf_token() }}",
            message: name,
            color: color,
            order: sortOrder,
            status: status
          },
          success: function (data) {
            MicroModal.close('modal-add-new-shop-message');
            $('#form-shop-message-create').trigger('reset');

            if($('.empty-todo-type-list').length > 0) {
              $('.empty-todo-type-list').remove()
            }
            let statusText = 'disabled';
            if (status == 1) {
              statusText = 'enabled';
            }
            $('#crm-desktop-table-todo-type tbody').append(`
              <tr data-color="${data.color}" data-shop-message-id="${data.id}" data-status="${status}" data-sort-order="${sortOrder}">
                <td class="text-break"  style="border-left: 10px solid #${data.color};">${data.name}</td>
                <td>Sorteringsordning: ${sortOrder}</td>
                <td>Message status: <strong>${statusText}</strong></td>
                <td width="45" class="action-icon" data-micromodal-toggle="modal-change-message-type">
                  <img src="/assets/images/pencil_icon.svg" alt="Isac Aiderfors" class="heroicon">
                </td>
                <td width="45" class="action-icon" data-micromodal-toggle="modal-remove-message-type">
                  <img src="/assets/images/delete_icon.svg" alt="Isac Aiderfors" class="heroicon">
                </td>
              </tr>
            `)
            setModalDisabledOnSubmit('modal-add-new-shop-message', false)
            document.getElementById("form-shop-message-create").reset();
            modalHendler()
          },
          error: function (err) {
            setModalDisabledOnSubmit('modal-add-new-shop-message', false);
            document.getElementById("form-shop-message-create").reset();
            document.getElementById('modal-add-new-shop-messsage-name').classList.add('border-danger')
          }
        })
      });

      $('#modal-add-new-status [data-micromodal-close]').click(function (e) {
        e.preventDefault();
        e.stopPropagation();
        MicroModal.close('modal-add-new-status')
      })

      $('.save-todo-type').on('click', function (event) {
        event.preventDefault();
        event.stopPropagation();

        setModalDisabledOnSubmit('modal-add-new-todo-type')

        const form = document.getElementById('form-todo-type-create')
        const name = form.querySelector('input[name="todo_type_name"]').value
        const color = form.querySelector('input[name="todo_type_color"]').value

        $.ajax({
          type: 'POST',
          url: "{{ route(locale().'.create-todo-type')}}",
          data: {
            "_token": "{{ csrf_token() }}",
            name: name,
            color: color
          },
          success: function (data) {
            MicroModal.close('modal-add-new-todo-type');
            $('input[name="todo_type_name"]').val('');
            if($('.empty-todo-type-list').length > 0) {
              $('.empty-todo-type-list').remove()
            }
            $('#crm-desktop-table-todo-type tbody').append(`
              <tr data-color="${data.color}" data-todo-type-id="${data.id}">
                <td  style="border-left: 10px solid ${data.color};">${data.name}</td>
                <td></td>
                <td width="45" class="action-icon" data-micromodal-toggle="modal-change-todo-type">
                  <img src="/assets/images/pencil_icon.svg" alt="Isac Aiderfors" class="heroicon">
                </td>
                <td width="45" class="action-icon" data-micromodal-toggle="modal-remove-todo-type">
                  <img src="/assets/images/delete_icon.svg" alt="Isac Aiderfors" class="heroicon">
                </td>
              </tr>
            `)
            setModalDisabledOnSubmit('modal-add-new-todo-type', false);
            modalHendler()
          },
          error: function (err) {
            setModalDisabledOnSubmit('modal-add-new-todo-type', false)
            document.getElementById('modal-add-new-todo-type-name').classList.add('border-danger')
          }
        })
      });


      $('#form-status-change').on('submit', function (event) {
        event.preventDefault();
        event.stopPropagation();
        setModalDisabledOnSubmit('modal-change-status')

        const form = document.getElementById('form-status-change')
        const status = form.querySelector('input[name="status"]').value
        const color = form.querySelector('input[name="status_color"]').value
        const id = form.querySelector('input[name=id]').value

        $.ajax({
          type: 'POST',
          url: "{{route(locale() . '.edit-status')}}",
          data: {
            "_token": "{{ csrf_token() }}",
            id: id,
            status: status,
            status_color: color
          },
          success: function (data) {
            setModalDisabledOnSubmit('modal-change-status', false)
            MicroModal.close('modal-change-status');
            if(data.nonDeleteStatuses){
              {{--alert("{{__('message.failed.status_reserved')}}");--}}
              $("#error-non-status").show();
            } else {
              $("#error-non-status").hide();
              const changedRow = document.querySelector(`tr[data-status-id='${id}']`)
              changedRow.firstChild.nextElementSibling.innerHTML = status

              const firstCol = changedRow.firstElementChild
              firstCol.style.borderColor = color
              changedRow.dataset.color = color
            }
            modalHendler()
          },
          error: function (err) {
            setModalDisabledOnSubmit('modal-change-status', false)
            document.querySelector('#form-status-change [name="status"]').classList.add('border-danger')
          }
        })
      });

      $('#form-todo-type-change').on('submit', function (event) {
        event.preventDefault();
        event.stopPropagation();
        setModalDisabledOnSubmit('modal-change-todo-type')

        const form = document.getElementById('form-todo-type-change')
        const name = form.querySelector('input[name="todo_type_name"]').value
        const color = form.querySelector('input[name="todo_type_color"]').value
        const id = form.querySelector('input[name=id]').value

        $.ajax({
          type: 'POST',
          url: "{{route(locale() . '.edit-todo-type')}}",
          data: {
            "_token": "{{ csrf_token() }}",
            id: id,
            name: name,
            color: color
          },
          success: function (data) {
            MicroModal.close('modal-change-todo-type');

            const changedRow = document.querySelector(`tr[data-todo-type-id='${id}']`)
            changedRow.firstChild.nextElementSibling.innerHTML = name

            const firstCol = changedRow.firstElementChild
            firstCol.style.borderColor = color
            changedRow.dataset.color = color

            setModalDisabledOnSubmit('modal-change-todo-type', false)

            modalHendler()
          },
          error: function (err) {
            setModalDisabledOnSubmit('modal-change-todo-type', false)
          }
        })
      });


      $('#form-status-delete').on('submit', function (event) {
        event.preventDefault();
        event.stopPropagation();
        setModalDisabledOnSubmit('modal-remove-status')

        const id = $('#deleted-status-id').val()

        $.ajax({
          type: 'POST',
          url: "{{ route(locale().'.delete-status')}}",
          data: {
            "_token": "{{ csrf_token() }}",
            id: id
          },
          success: function (data) {
            MicroModal.close('modal-remove-status');
            if(data.nonDeleteStatuses){
              {{--alert("{{__('message.failed.status_reserved')}}");--}}
              $("#error-non-status").show();
            } else {
              $("#error-non-status").hide();
              $(`tr[data-status-id="${id}"]`).remove()
            }
            setModalDisabledOnSubmit('modal-remove-status', false)
          },
          error: function (err) {
            setModalDisabledOnSubmit('modal-remove-status', false)
          }
        })
      });

      $('#form-shop-message-change').on('submit', function (event) {
        event.preventDefault();
        event.stopPropagation();
        setModalDisabledOnSubmit('modal-change-message-type')

        const form = document.getElementById('form-shop-message-change')
        const name = form.querySelector('input[name = shop_message_name]').value;
        const color = form.querySelector('select[name = shop_message_color]').value;
        const sortOrder = form.querySelector('input[name = shop_message_order]').value;
        const id = form.querySelector('input[name=id]').value
        const status = 1*jQuery('#form-shop-message-change input[name = shop_message_enabled]').prop('checked');
        console.log(status);

        $.ajax({
          type: 'POST',
          url: "{{route(locale() . '.update-shop-message')}}/" + id,
          data: {
            "_token": "{{ csrf_token() }}",
            id: id,
            message: name,
            color: color,
            order: sortOrder,
            status: status
          },
          success: function (data) {


            jQuery(`tr[data-shop-message-id='${id}'] td:first-child`).text(name);
            jQuery(`tr[data-shop-message-id='${id}'] td:first-child`).css('border-left', '10px solid #' + color);
            jQuery(`tr[data-shop-message-id='${id}']`).data('sortOrder', sortOrder);
            jQuery(`tr[data-shop-message-id='${id}']`).data('status', status);
            jQuery(`tr[data-shop-message-id='${id}']`).data('color', color);
            jQuery(`tr[data-shop-message-id='${id}'] td:nth-child(2)`).text('Sorteringsordning: ' + sortOrder);
            let inStatus = 'disabled';
            if (status == 1) {
              inStatus = 'enabled';
            }
            jQuery(`tr[data-shop-message-id='${id}'] td:nth-child(3) strong`).text(inStatus);
            setModalDisabledOnSubmit('modal-change-message-type', false)
            MicroModal.close('modal-change-message-type');
          },
          error: function (err) {
            setModalDisabledOnSubmit('modal-change-message-type', false)
          },

        })
      });

        $('#form-shop-message-delete-form').on('submit', function (event) {
          console.log('submitting')
          event.preventDefault();
          // event.stopPropagation();
          setModalDisabledOnSubmit('modal-remove-message-type')

          const id = $('#deleted-shop-message-id').val()

          $.ajax({
            type: 'POST',
            url: "{{ route(locale().'.delete-shop-message')}}/" + id,
            data: {
              "_token": "{{ csrf_token() }}",
              id: id
            },
            success: function (data) {
              MicroModal.close('modal-remove-message-type');
              if(data.nonDeleteStatuses){
                {{--alert("{{__('message.failed.status_reserved')}}");--}}
                $("#error-non-status").show();
              } else {
                $("#error-non-status").hide();
                $(`tr[data-shop-message-id="${id}"]`).remove()
              }
              setModalDisabledOnSubmit('modal-remove-message-type', false)
            },
            error: function (err) {
              setModalDisabledOnSubmit('modal-remove-todo-type', false)
            }
          })
        });
      $('#form-todo-type-delete').on('submit', function (event) {
        event.preventDefault();
        // event.stopPropagation();
        setModalDisabledOnSubmit('modal-remove-todo-type')

        const id = $('#deleted-todo-type-id').val()

        $.ajax({
          type: 'POST',
          url: "{{ route(locale().'.delete-todo-type')}}",
          data: {
            "_token": "{{ csrf_token() }}",
            id: id
          },
          success: function (data) {
            MicroModal.close('modal-remove-todo-type');
            if(data.nonDeleteStatuses){
              {{--alert("{{__('message.failed.status_reserved')}}");--}}
              $("#error-non-status").show();
            } else {
              $("#error-non-status").hide();
              $(`tr[data-todo-type-id="${id}"]`).remove()
            }
            setModalDisabledOnSubmit('modal-remove-todo-type', false)
          },
          error: function (err) {
            setModalDisabledOnSubmit('modal-remove-todo-type', false)
          }
        })
      });

      const modalHendler = () => {
        const modalCustomSelector = 'data-micromodal-toggle';
        document.querySelectorAll('[' + modalCustomSelector + ']').forEach( (element) => {
          element.addEventListener('click', (event) => {
            event.preventDefault();
            const modalCustomId = event.target.closest('[' + modalCustomSelector + ']').getAttribute(modalCustomSelector);

            // тут нужно добавить if для туду
            if (modalCustomId === 'modal-change-status') {
              const modal = document.querySelector('#modal-change-status')
              const inputs = modal.querySelectorAll('input')
              const tableRow = event.target.closest('tr')
              const id = tableRow.dataset.statusId

              document.querySelector('#form-status-change [name="status"]').classList.remove('border-danger')

              inputs[1].value = id
              inputs[2].value = tableRow.firstChild.nextSibling.innerText
              inputs[3].value = tableRow.dataset.color
            } else if (modalCustomId === 'modal-remove-status') {
              const modal = document.querySelector('#modal-remove-status')
              const nameOfTheDeletedStatus = document.getElementById('name-of-the-deleted-status')
              const tableRow = event.target.closest('tr')
              const inputId = modal.querySelector('input[name=id]')
              const id = tableRow.dataset.statusId

              inputId.value = id
              nameOfTheDeletedStatus.innerHTML = tableRow.firstChild.nextSibling.innerText
            } else if (modalCustomId === 'modal-change-todo-type') {
              const modal = document.querySelector('#modal-change-todo-type')
              const inputs = modal.querySelectorAll('input')
              const tableRow = event.target.closest('tr')
              const id = tableRow.dataset.todoTypeId

              inputs[1].value = id
              inputs[2].value = tableRow.firstChild.nextSibling.innerText
              inputs[3].value = tableRow.dataset.color
            } else if (modalCustomId === 'modal-remove-todo-type') {
              const modal = document.querySelector('#modal-remove-todo-type')
              const nameOfTheDeletedStatus = document.getElementById('name-of-the-deleted-todo-type')
              const tableRow = event.target.closest('tr')
              const inputId = modal.querySelector('input[name=id]')
              const id = tableRow.dataset.todoTypeId

              inputId.value = id
              nameOfTheDeletedStatus.innerHTML = tableRow.firstChild.nextSibling.innerText
            } else if (modalCustomId == 'modal-remove-message-type') {
              const modal = document.querySelector('#modal-remove-message-type')
              const nameOfTheDeletedStatus = document.getElementById('name-of-the-deleted-shop-message')
              const tableRow = event.target.closest('tr')
              const inputId = modal.querySelector('input[name=id]')
              const id = tableRow.dataset.shopMessageId

              inputId.value = id
              nameOfTheDeletedStatus.innerHTML = tableRow.firstChild.nextSibling.innerText
            } else if (modalCustomId === 'modal-change-message-type') {
              const modal = document.querySelector('#modal-change-message-type')
              const inputs = modal.querySelectorAll('input')
              const tableRow = event.target.closest('tr')
              const id = tableRow.dataset.todoTypeId

              modal.querySelector('input[name = shop_message_name]').value = tableRow.firstChild.nextSibling.innerText
              jQuery('#modal-change-message-type input[name = id]').val(jQuery(tableRow).data('shopMessageId'));
              jQuery('#modal-change-message-type select option:checked').prop('checked', false);
              jQuery('#modal-change-message-type select').val(jQuery(tableRow).data('color'));
              jQuery('#modal-change-message-type input[name=shop_message_order]').val(jQuery(tableRow).data('sortOrder'));
              if (jQuery(tableRow).data('status')) {
                jQuery('input[name = shop_message_enabled]').prop('checked', true);
              } else {
                jQuery('input[name = shop_message_enabled]').prop('checked', false);
              }
            }

            MicroModal.show(modalCustomId, {
              disableScroll: true,
              awaitCloseAnimation: true,
              onClose: (modal) => {
                if (modal.id === 'modal-add-new-status') {
                  document.getElementById("form-status-create").reset();
                  document.getElementById('modal-add-new-status-name').classList.remove('border-danger')
                } else if (modal.id === 'modal-add-new-todo-type') {
                  document.getElementById("form-todo-type-create").reset();
                  document.getElementById('modal-add-new-todo-type-name').classList.remove('border-danger')
                }
              }
            });
          });
        });
      }

      modalHendler()

    </script>
  @endpush
@endsection
