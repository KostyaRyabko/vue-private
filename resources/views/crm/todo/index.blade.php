@extends('layouts.app')

@section('content')
  <div
    class="wrapper"
    data-todo-calendar=""
    data-curr-user="{{  json_encode(CurrentSeller::user()) }}"
    data-holidays="{{  json_encode($holidays) }}"
  >
    <div class="d-flex justify-content-end mb-2">
      @if(!empty($active_user))
        <div class="d-flex" style="border-radius: 2px; padding: 4px; background: #d4e2ed;">
          <div style="border-radius: 2px; overflow: hidden; font-size: .8rem;">
            <div class="p-1" style="background: #4a9ee1;">
              {{__('crm.todo.now_synced_with')}}:
            </div>
            <div class="p-1" style="background: #C7E0F4;">
              <div>{!! isset($active_user['userName']) ? $active_user['userName'] : (isset($active_user['userEmail']) ? $active_user['userEmail'] : '') !!}</div>
            </div>
          </div>

          <form action="/signout">
            <input type="submit" class="crm-btn btn-assign mr-0 ml-1" style="height: 100%;" value="{{__('navbar.logout')}}">
          </form>
        </div>
      @else
        <a href="/signin" class="crm-tui-btn btn-assign m-0" style="color: #fff; background: #4A6671; border: 1px solid #4A6671;">{{__('crm.todo.login_in_365')}}</a>
      @endif
    </div>

    <div id="menu" class="d-block d-lg-flex justify-content-between">
      <div id="menu-navi">
        <button type="button" class="crm-tui-btn" data-action="move-today">{{__('crm.calendar.today_btn')}}</button>
        <button type="button" class="crm-tui-btn" data-action="move-prev">
          <img src="/assets/images/heroicons/outline/chevron-left.svg" class="heroicon" alt="">
        </button>
        <button type="button" class="crm-tui-btn" data-action="move-next">
          <img src="/assets/images/heroicons/outline/chevron-right.svg" class="heroicon" alt="">
        </button>

        <span id="renderRange"></span>
      </div>

      <div class="d-block d-md-flex mt-2 mt-lg-0">
        <div id="calendarFilter" data-csrf="{{ csrf_token() }}" class="calendar-filter d-block d-sm-flex">
          <div class="mr-sm-2">
            <select
              class="filter-company"
              class="mr-2"
              data-placeholder="{{__('crm.select_company')}}"
              data-allow-clear="true"
            >
              <option value="">{{__('crm.select_company')}}</option>
              @if(isset($companies))
                @foreach($companies as $company)
                  <option value="{{$company->id}}">{{$company->name}}</option>
                @endforeach
              @endif
            </select>
          </div>

          <div class="mr-sm-2 mt-sm-0 mt-2">
            <div class="filter-contact-wrapper">
              <select
                class="filter-contact"
                data-placeholder="{{ __('crm.select_contact') }}"
                data-allow-clear="true"
                disabled
              >
                <option value="" class="placeholder"></option>
              </select>
            </div>
            <div class="lds-ellipsis dark small text-center filter-contact-loader" style="display: none">
              <div></div><div></div><div></div><div></div>
            </div>
          </div>
        </div>

        <button id="btn-back-to-month-view" class="crm-tui-btn d-none" style="padding: 5px 10px;"><img src="/assets/images/heroicons/solid/calendar-days.svg" class="heroicon-align-vertical" alt=""></button>

        <select id="view-period-select" class="crm-tui-btn" style="background: none;">
          <option value="month">{{__('crm.calendar.month')}}</option>
          <option value="week">{{__('crm.calendar.week')}}</option>
          <option value="day">{{__('crm.calendar.day')}}</option>
        </select>

        <button id="create-new-todo" class="crm-tui-btn" style="padding: 5px 10px;">
          <img src="/assets/images/heroicons/outline/plus.svg" class="heroicon" alt="">
        </button>
      </div>
    </div>

    <div
      id="calendar"
      class="mt-2"
      style="height: 800px;"
      data-todos='{!! json_encode($todos) !!}'
      data-todos-365='{!! json_encode($calendar) !!}'
      data-task-translate="{{__('crm.calendar.task')}}"
      data-all-day-translate="{{__('crm.calendar.all_day')}}"
    ></div>

  </div>

  <!-- Create todo modal -->

  <div
    class="modal micromodal-slide"
    id="modalCreateTodo"
    name="modalCreateTodo"
    aria-hidden="false"
  >
    <div class="modal__overlay" tabindex="-1"="">
      <div class="modal__container" role="dialog" aria-modal="true" >
        <header class="modal__header">
          <h2 class="modal__title">
            {{__('crm.create_todo')}}
          </h2>
          <div class="d-flex">
            <button class="modal__close modal__close_one" aria-label="Close modal" data-micromodal-close="" style="font-weight: bolder"></button>
          </div>
        </header>
        <main class="modal__content mb-0" id="createTodoForm">
          @include('components.todo-form', ['chooseEntity' => true])
        </main>
      </div>
    </div>
  </div>

  <!-- /Create todo modal -->


  <!-- Delete editOnly Todo -->
  <div
    class="modal micromodal-slide"
    id="modal-delete-noedit-todo"
    aria-hidden="false">
    <div class="modal__overlay" tabindex="-1"="">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-create-to-do-title">

        <header class="modal__header">
          <h2
            class="modal__title"
            id="modal-create-to-do-title"
            data-create="{{__('crm.create_todo')}}"
            data-edit="{{__('crm.edit_todo')}}"
          >
          </h2>
          <div class="d-flex">
            <form id="form-remove-todo-outlook" action="{{ route(locale().'.todo-remove-outlook')}}">
              <button class="mr-2" type="submit" id="form-remove-todo-outlook-btn" aria-label="Close modal" style="background: transparent; border: transparent; outline: none;" data-outlook-id=""><img src="/assets/images/heroicons/solid/trash.svg" class="heroicon remove-file" alt=""></button>
            </form>
            <button class="modal__close" aria-label="Close modal" data-micromodal-close="" style="font-weight: bolder"></button>
          </div>
        </header>
        <main class="modal__content mb-0" id="modal-create-to-do-content">
        </main>
      </div>
    </div>
  </div>

  <!-- Update todo modal  -->
  <!-- TODO: change id and name -->
  <div
    class="modal micromodal-slide modal-lg"
    id="modal-create-to-do"
    name="modal-contact-to-do"
    aria-hidden="false"
    data-get-all-coment-url="{{ route(locale() . '.last-contact-comment') }}"
    data-modal-contact-to-do_customer_id=""
  >
    <div class="modal__overlay" tabindex="-1"="">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-create-to-do-title">

        <header class="modal__header">
          <h2
            class="modal__title"
            id="modal-create-to-do-title"
            data-create="{{__('crm.create_todo')}}"
            data-edit="{{__('crm.edit_todo')}}"
          >
          </h2>
          <div class="d-flex">
            <form id="form-remove-todo" action="{{ route(locale().'.todo-remove', ['id'=>0])}}">
              <button class="mr-2" type="submit" aria-label="Close modal" style="background: transparent; border: transparent; outline: none;"><img src="/assets/images/heroicons/solid/trash.svg" class="heroicon remove-file" alt=""></button>
            </form>
            <button class="modal__close" aria-label="Close modal" data-micromodal-close="" style="font-weight: bolder"></button>
          </div>
        </header>
        <main class="modal__content mb-0" id="modal-create-to-do-content">
          <div class="row">
            <div class="col-md-6 modal-main-content">
              <div id="updateForm">
                @include('components.todo-form', [
                    'chooseEntity' => true,
                ])
              </div>
            </div>
            <div class="col-md-6 modal-messages-content">
              <div id="updateTodoComments" class="mt-2 mt-mb-0" style="padding-top: 13px;">
                @include('components.comments', [
                    'listMaxHeight' => '437px'
                ])
              </div>
            </div>
          </div>
        </main>
      </div>
    </div>
  </div>

  {{--<div class="modal micromodal-slide" id="modal-choose-count-of-changed-todos" aria-hidden="false">
    <div class="modal__overlay" tabindex="-1"="">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-choose-count-of-changed-todos-title">
        <header class="modal__header">
          <h2 class="modal__title" id="modal-choose-count-of-changed-todos-title">
            Ändra händelse
          </h2>
          <button class="modal__close" aria-label="Close modal" data-micromodal-close=""></button>
        </header>
        <main class="modal__content" id="modal-choose-count-of-changed-todos-content">

          <form id="form-need-to-change">

            <div class="d-flex align-items-baseline mt-2">
              <input id="only_this" type="radio" name="need_to_change" value="only_this" class="mr-2" style="cursor: pointer">
              <label for="only_this" style="cursor: pointer">Endast denna händelse</label>
            </div>

            <div class="d-flex align-items-baseline mt-2">
              <input id="this_features_tasks" type="radio" name="need_to_change" value="this_features_tasks" class="mr-2" style="cursor: pointer" checked>
              <label for="this_features_tasks" style="cursor: pointer">Denna händelse och efterföljande händelser</label>
            </div>

            <div class="d-flex align-items-baseline mt-2">
              <input id="all_tasks" type="radio" name="need_to_change" value="all_tasks" class="mr-2" style="cursor: pointer" checked>
              <label for="all_tasks" style="cursor: pointer">Alla händelser i denna serie</label>
            </div>

          </form>

        </main>
        <footer class="modal__footer d-flex justify-content-end">
          <button class="modal__btn ml-2" form="form-need-to-change" type="submit" style="background: #2984D9; color: #fff;">Spara</button>
          <button class="modal__btn ml-2" data-micromodal-close="" aria-label="Close this dialog window">Avbryt</button>
        </footer>
      </div>
    </div>
  </div>--}}

  <div class="modal micromodal-slide" id="modal-choose-count-of-delete-todos" aria-hidden="false">
    <div class="modal__overlay" tabindex="-1"="">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-choose-count-of-delete-todos-title">
        <header class="modal__header">
          <h2 class="modal__title" id="modal-choose-count-of-delete-todos-title">
            Ändra händelse
          </h2>
          <button class="modal__close" aria-label="Close modal" data-micromodal-close=""></button>
        </header>
        <main class="modal__content" id="modal-choose-count-of-delete-todos-content">

          <form id="form-need-to-delete">

            <div class="d-flex align-items-baseline mt-2">
              <input id="only_this" type="radio" name="need_to_change" value="only_this" class="mr-2" style="cursor: pointer">
              <label for="only_this" style="cursor: pointer">Endast denna händelse</label>
            </div>

            <div class="d-flex align-items-baseline mt-2">
              <input id="this_features_tasks" type="radio" name="need_to_change" value="this_features_tasks" class="mr-2" style="cursor: pointer" checked>
              <label for="this_features_tasks" style="cursor: pointer">Denna händelse och efterföljande händelser</label>
            </div>

            <div class="d-flex align-items-baseline mt-2">
              <input id="all_tasks" type="radio" name="need_to_change" value="all_tasks" class="mr-2" style="cursor: pointer" checked>
              <label for="all_tasks" style="cursor: pointer">Alla händelser i denna serie</label>
            </div>

          </form>

        </main>
        <footer class="modal__footer d-flex justify-content-end">
          <button class="modal__btn ml-2" form="form-need-to-delete" type="submit" style="background: #2984D9; color: #fff;">Spara</button>
          <button class="modal__btn ml-2" data-micromodal-close="" aria-label="Close this dialog window">Avbryt</button>
        </footer>
      </div>
    </div>
  </div>

  <div id="add-message-after-transfer" class="modal micromodal-slide" aria-hidden="false">
    <div class="modal__overlay" tabindex="-1"="">
      <div class="modal__container" role="dialog" aria-modal="true" >
        <header class="modal__header">
          <h2 class="modal__title">
            {{__('customer.create_new_comment_placeholder')}}
          </h2>
          <div class="d-flex">
            <button class="modal__close" aria-label="Close modal" data-micromodal-close="" style="font-weight: bolder"></button>
          </div>
        </header>
        <main class="modal__content mb-0" id="onCalendarTransferUpd">
          <form action="" id="form-todo-separate-comment">
            <input type="hidden" name="contact_id">
            <input type="hidden" name="triggered_status" value="0">
            <div class="d-flex">
              <textarea name="reschedule_notice" id="after-transfer-reschedule-notice" class="reschedule-notice mt-2 form-input-new"></textarea>
            </div>
            <div class="mt-3 form-buttons">
              <button
                class="modal__btn"
                type="submit"
                style="background: rgb(41, 132, 217); color: rgb(255, 255, 255);">
                Spara
              </button>
            </div>
          </form>
        </main>
      </div>
    </div>
  </div>
  <div
    class="modal micromodal-slide"
    id="modalMoveTodo"
    name="modalMoveTodo"
    aria-hidden="false"
  >
    <div class="modal__overlay" tabindex="-1"="">
      <div class="modal__container" role="dialog" aria-modal="true" >
        <header class="modal__header">
          <h2 class="modal__title">
            {{__('crm.edit_todo')}}
          </h2>
          <div class="d-flex">
            <button class="modal__close" aria-label="Close modal" data-micromodal-close="" style="font-weight: bolder"></button>
          </div>
        </header>
        <main class="modal__content mb-0" id="onMoveUpdateFrom">
          @include('components.todo-form')
        </main>
      </div>
    </div>
  </div>

  @push('scripts')
    <script>
    </script>
  @endpush
@endsection
