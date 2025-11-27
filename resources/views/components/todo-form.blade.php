@php
  /** @var bool $chooseEntity */
  $chooseEntity = $chooseEntity ?? false;
@endphp

<form
  class="todo-form"
  data-current-user="{{ CurrentSeller::user() ? json_encode(CurrentSeller::user()) : '' }}
">
  <div class="main-form-section">
    @csrf
    <input type="hidden" name="author_task_id" value="{{ CurrentSeller::user()->id }}">

    @if ($chooseEntity)
      <div>
      <div class="field-name mt-">{{__('crm.select_company')}}</div>
        <select
          name="company_id"
          class="form-input-new mt-2 company-select"
          data-placeholder="{{__('crm.select_company')}}"
          style="width: 100%"
        >
          <option></option>
          <option value="private">Private todo</option>
          @if(isset($companies))
            @foreach($companies as $company)
              <option value="{{$company->id}}">{{$company->name}}</option>
            @endforeach
          @endif
        </select>
      </div>

      <div class="hide-on-private">
        <div class="field-name mt-2">{{__('crm.select_contact')}}</div>
        <div class="contact-select-wrapper">
          <select
            class="form-input-new mt-2 contact-select"
            data-placeholder="{{__('crm.select_contact')}}"
            data-selection-css-class="contact-select-2"
            data-allow-clear="true"
            disabled
            style="width: 100%"
          >
            <option></option>
          </select>
        </div>
        <div class="text-center contact-select-loader" style="display: none">
          <div class="lds-ellipsis dark small">
            <div></div>
            <div></div>
            <div></div>
            <div></div>
          </div>
        </div>
      </div>
    @else
      <input type="hidden" name="company_id" class="hidden-company">
      <input type="hidden" name="contact_id" class="hidden-contact">
    @endif

    <div>
      <div class="field-name mt-2">{{__('crm.header')}}</div>
      <input class="form-input-new mt-2" type="text" name="header" value="">
    </div>

    <div>
      <div class="field-name mt-2">{{__('crm.type')}}</div>
      <select name="type_id" class="type-options-list form-input-new mt-2">
        <option value="" selected>{{__('crm.select_type')}}</option>
        @foreach($types as $type)
          <option value="{{$type->id}}">{{$type->name}}</option>
        @endforeach
      </select>
    </div>

    <div class="d-flex hover-grey date-time mt-2">
      <div class="mt-2"><img src="/assets/images/heroicons/outline/clock.svg" class="heroicon" alt=""></div>
      <div class="mt-2">
        <span class="ml-2 date-range"></span>
        <span class="ml-3 time-range"></span>
        <span class="ml-3 repetition-period"></span>
      </div>
    </div>

    <div class="slide-fade date-time-block">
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
      <select name="repetition_period" class="form-input-new mt-2">
        <option value="never" data-locale="{{__('crm.todo.never')}}">{{__('crm.do_not_repeat')}}</option>
        <option value="repeated_every_day" data-locale="{{__('crm.calendar.day')}}">{{__('crm.repeated_every_day')}}</option>
        <option value="repeated_every_week" data-locale="{{__('crm.calendar.week')}}">{{__('crm.repeated_every_week')}}</option>
        <option value="repeated_every_month" data-locale="{{__('crm.calendar.month')}}">{{__('crm.repeated_every_month')}}</option>
        <option value="repeated_every_year" data-locale="{{__('crm.todo.year')}}">{{__('crm.repeated_every_year')}}</option>
      </select>

      <input type="date" class="form-input mt-2 repeat_to_date d-none" min="" name="repeat_to_date" />
    </div>
    <div class="d-none hover-grey reschedule-comment mt-2">
      <div class="field-name mt-2">{{ __('customer.create_new_comment_placeholder') }}</div>
      <div class="d-flex">
        <input type="hidden" name="dates-change-comment-enabled" value="0">
        <textarea name="reschedule_notice" id="reschedule_notice" class="reschedule-notice mt-2 form-input-new"></textarea>
      </div>
    </div>

    <div class="date-time-block-hide text-center hover-grey mt-2 d-none">
      {{__('crm.hide')}} <img src="/assets/images/heroicons/outline/chevron-up.svg" class="heroicon" alt="">
    </div>

    <div class="mt-2">
      <div class="field-name">{{__('crm.description_todo')}}</div>
      <textarea class="form-input-new mt-2" name="description" placeholder=""></textarea>
    </div>
    <div>
      <label>
        <input type="checkbox" name="enable_attenders" class="enable-attenders">
        {{__('crm.send_invite')}}
      </label>
    </div>
    @if(\App\Helpers\Helper::isSuperAdmin())
      <div class="mt-2">
        <label>
          <input class="choose-all-seller" type="checkbox">
          {{__('crm.choose_all')}}
        </label>
      </div>

      <div>
        <div class="field-name mb-2">{{__('crm.select_seller')}}</div>
        <select name="sellers_id[]" class="sellers-select" style="width: 100%;" class="form-input mt-2" multiple>
          @foreach($sellers as $seller)
            <option value="{{$seller->id}}">{{$seller->name}}</option>
          @endforeach
        </select>
      </div>
    @else
      <div>
        <div class="field-name mb-2">{{__('crm.select_seller')}}</div>
        <select name="sellers_id[]" class="form-input-ne mt-2" disabled>
          <option selected value="{{CurrentSeller::user()->id}}">{{CurrentSeller::user()->name}}</option>
        </select>
      </div>
    @endif
  </div>

  <div class="hide-on-disabled period-form-section-wrapper">
    <div class="period-form-section mt-4" style="display: none">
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
    </div>
  </div>
  <div class="mt-3 form-buttons">
    <button
      class="modal__btn"
      type="submit"
      style="background: rgb(41, 132, 217); color: rgb(255, 255, 255);">
      Spara
    </button>
    <button
      class="modal__btn ml-2 cancel-btn"
      style="display: none"
      type="button">
      {{ trans('crm.cancel') }}
    </button>
  </div>

  <div class="mt-4 accept-buttons" style="display: none">
    <div class="d-flex justify-content-between">
      <button type="button" class="modal__btn accept-btn" style="background: #4A6671; color: #fff; width: 100%;">
        {{__('crm.accept_btn')}}
      </button>
      <button type="button" class="modal__btn ml-2 decline-btn" style="background: #F24A51; color: #fff; width: 100%;">
        {{__('crm.decline_btn')}}
      </button>
    </div>
  </div>
</form>
<div class="todo-form-loader text-center" style="display: none">
    <div class="lds-ellipsis dark">
      <div></div>
      <div></div>
      <div></div>
      <div></div>
    </div>
</div>
