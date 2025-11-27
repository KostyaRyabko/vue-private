@extends('layouts.app')
@php
  /**
   * @var \App\Models\CRM\Company $company
   */
@endphp
@section('content')
  <div class="wrapper">
    <div class="dropdown-actions d-inline-block d-md-none mb-3 w-100">
      <button type="button" class="actions_dropdown nav-mobile-btn button flex-row d-flex align-items-center">
        <img src="/assets/images/heroicons/outline/menu.svg" class="heroicon mr-3" alt="">
        <div class="w-100"></div>
      </button>
      <ul class="dropdown-actions-list" style="right: unset; width: 95%">
        <li class="w-100">
          <a class="crm-company-info-tab w-100" href="#general_info"
             data-show-tab="general_info">{{__('crm.information')}}</a>
        </li>
        @if($isAssigned)
          <li class="w-100">
            <a class="crm-company-info-tab w-100" href="#files" data-show-tab="files">{{__('crm.files')}}</a>
          </li>
          <li class="w-100">
            <a class="crm-company-info-tab w-100" href="#access_rights"
               data-show-tab="access_rights">{{__('crm.access_rights')}}</a>
          </li>
        @endif
        <li class="w-100">
          <a class="crm-company-info-tab w-100" href="#contacts" data-show-tab="contacts">{{__('crm.contacts')}}</a>
        </li>
        @if($isAssigned)
          <li class="w-100">
            <a class="crm-company-info-tab w-100" href="#history" data-show-tab="history">{{__('crm.history')}}</a>
          </li>
        @endif
      </ul>
    </div>
    <div class="crm-company-tabs-item d-none d-md-flex flex-wrap">
      <div>
        <a class="crm-company-info-tab" href="#general_info"
           data-show-tab="general_info">{{__('crm.information')}}</a>
      </div>

      @if($isAssigned)
        <div>
          <a class="crm-company-info-tab" href="#files" data-show-tab="files">{{__('crm.files')}}</a>
        </div>

        <div>
          <a class="crm-company-info-tab" href="#access_rights"
             data-show-tab="access_rights">{{__('crm.access_rights')}}</a>
        </div>
      @endif

      <div>
        <a class="crm-company-info-tab" href="#contacts" data-show-tab="contacts">{{__('crm.contacts')}}</a>
      </div>

      @if($isAssigned)
        <div>
          <a class="crm-company-info-tab" href="#history" data-show-tab="history">{{__('crm.history')}}</a>
        </div>
      @endif

    </div>
    {{-- <div class="main-part crm-box"> --}}
    <div class="main-part crm-box crm-box-no-border">

      <div
        class="crm-box-top-part row"
        style="align-items: baseline;"
      >
        <div class="col-sm-12 col-md-4">
          <p class="company-name m-0">{{ $company->name }}</p>
          <span data-tab="general_info" class="company-org-number">{{ $company->org_number }}</span>
        </div>
        @if($isAssigned)
          <div data-tab="general_info" class="mr-md-3 mx-3 mx-md-0 mt-2 mt-md-0 head-crm-company creditsafe align-items-start align-items-md-end">
            <img src="/assets/images/creditsafe_logo.svg" alt="" style="height: 13px">
            <span class="creditsafe-description">{{__('crm.synchronizing_once_per_year')}}</span>
            <span class="creditsafe-date">{{__('crm.last_sync')}} -</span>
          </div>
          <div data-tab="contacts" class="mr-md-3 mx-3 mx-md-0 head-crm-company">
            <button class="button crm-button"
                    data-micromodal-trigger="modal-add-new-contact">
              <img src="/assets/images/heroicons/outline/plus-white.svg" class="heroicon" alt="">
              {{__('crm.create_contact')}}
            </button>
          </div>
          <div data-tab="files" class="mr-md-3 mx-3 mx-md-0 flex-md-row flex-column head-crm-company" style="display: flex">
            <button data-tab="files" id="toggle-favorites" data-show-favorites="false" class="field__folder-button mr-0 mr-md-2 mb-2 mb-md-0" type="button" style="border: none">
              <img src="/assets/images/heroicons/outline/heart-files.svg" class="heroicon" alt="">
              {{__('crm.favorites')}}
            </button>
            <button data-tab="files" class="field__folder-button mr-0 mr-md-2 mb-2 mb-md-0" type="button" data-micromodal-trigger="modal-create-folder">
              <img src="/assets/images/heroicons/outline/folder-outline.svg" class="heroicon" alt="">
              {{__('crm.add_folder')}}
            </button>
            <button data-tab="files" type="button" id="modal-upload-files-opening" class="field__file-button">
              <img src="/assets/images/heroicons/outline/file.svg" class="heroicon" alt="">
              {{__('crm.add_file')}}
            </button>
          </div>
          <div data-tab="access_rights" class="mr-md-3 mx-3 mx-md-0 head-crm-company">
            <button class="button crm-button"
                    data-micromodal-trigger="modal-add-new-seller">
              <img src="/assets/images/heroicons/outline/plus-white.svg" class="heroicon" alt="">
              {{__('crm.add_seller')}}
            </button>
          </div>
        @endif
        <div class="col-sm-12 col-md-7 offset-md-1 company-tags-container d-flex flex-wrap justify-content-start">
          @foreach($tagsCompany as $single)
            <div class="company-tag-single mr-4 mb-2 tag-{{ $single->id }}">{{ $single->tag_name }}
              <a href="#" data-tag-id="{{ $single->id }}" data-company-id="{{ $company->id }}" class="remove-tag-item">
                <img src="/assets/images/delete_icon.svg" alt="Isac Aiderfors">
              </a>
            </div>
          @endforeach
        </div>
      </div>

{{--      <div class="crm-company-tags-form mb-4">--}}
{{--        <form id="add-tags-listing-form" action="">--}}
{{--          @csrf--}}
{{--          <input type="hidden" name="company_id" value="{{$company->id}}">--}}
{{--          <p>Add tags</p>--}}

{{--          <div class="row">--}}
{{--            <div class="col-md-6 col-sm-12">--}}
{{--              <select name="tags-listing[]" class="col-sm-10" id="form-tags-listing" multiple>--}}
{{--                @foreach($tags as $single)--}}
{{--                  <option value="{{ $single->tag_name }}">{{ $single->tag_name }}</option>--}}
{{--                @endforeach--}}
{{--              </select>--}}
{{--            </div>--}}
{{--            <div class="button-container col-md-6 col-sm-12">--}}
{{--              <button type="submit" class="button is-accent">{{ 'Add tags' }}</button>--}}
{{--            </div>--}}
{{--          </div>--}}
{{--        </form>--}}
{{--      </div>--}}

      <div class="crm-company-tabs">

        <div class="crm-company-tabs-body">
          <div class="general-info" data-tab="general_info">

            <input type="hidden" autocomplete="off" class="company_id" name="company_id" value="{{$company->id}}">

            <div class="row general-info-head">
              <div class="d-flex flex-column flex-md-row mb-2 mb-md-0 general-info-head-item">
                <img src="/assets/images/heroicons/outline/calendar_icon.svg" alt="" class="heroicon">
                <div>
                  <div class="general-info-head-title">{{ $company->date_register }}</div>
                  <div class="general-info-head-subtitle">{{__('crm.reg_date')}}</div>
                </div>
              </div>

{{--              <div class="col-sm-6 mt-3">--}}
{{--                <div><b>{{__('crm.address')}}</b></div>--}}
{{--                <div>{{ $company->utd_adress }}</div>--}}
{{--              </div>--}}

{{--              <div class="col-sm-6 mt-3">--}}
{{--                <div><b>{{__('crm.city')}}</b></div>--}}
{{--                <div>{{ $company->postnr_utd_adress? substr($company->postnr_utd_adress,0,3).' '.substr($company->postnr_utd_adress,3) : '' }} {{ $company->postort_utd_adress }}</div>--}}
{{--              </div>--}}

              <div class="d-flex flex-column flex-md-row mb-2 mb-md-0 general-info-head-item">
                <img src="/assets/images/heroicons/outline/arrow-path.svg" alt="" class="heroicon">
                <div>
                  <div class="general-info-head-title">{{ number_format((float)($company->min_revenue / 1000), 1, '.', '')  }}
                    -{{ number_format((float)($company->max_revenue / 1000), 1, '.', '') }} mnkr
                  </div>
                  <div class="general-info-head-subtitle">{{__('crm.revenue')}}</div>
                </div>
              </div>

              <div class="d-flex flex-column flex-md-row mb-2 mb-md-0 general-info-head-item">
                <img src="/assets/images/heroicons/outline/users.svg" alt="" class="heroicon">
                <div>
                  <div class="general-info-head-title">{{ $company->min_amount_of_workers }}-{{ $company->max_amount_of_workers }}</div>
                  <div class="general-info-head-subtitle">{{__('crm.number_of_employees')}}</div>
                </div>
              </div>

              <div class="d-flex flex-column flex-md-row mb-2 mb-md-0 general-info-head-item">
                <img src="/assets/images/heroicons/outline/banknotes.svg" alt="" class="heroicon">
                <div>
                  <div class="general-info-head-title">
                    @if(mb_strlen($company->profit_before_tax) > 3)
                      {{ number_format((float)$company->profit_before_tax / 1000, 1, '.', ' ') }} mnkr
                    @else
                      {{ number_format((float)$company->profit_before_tax, 1, '.', ' ') }} tkr
                    @endif
                  </div>
                  <div class="general-info-head-subtitle">{{__('crm.profit_before_tax')}}</div>
                </div>
              </div>
            </div>

            <div class="general-info-body show-info">
              <div class="d-flex justify-content-end">
                <button class="button is-secondary is-small mt-4 edit-info">
                  {{__('crm.edit')}}
                  <img src="/assets/images/heroicons/outline/pencil-square-white.svg" class="heroicon" alt="">
                </button>
              </div>
              <label class="general-info-label-edit">{{__('crm.information')}}</label>
              <div class="general-info-show">
                <div class="general-info-show-line">
                  <label>{{__('crm.address')}}</label>
                  <span>{{ $company->utd_adress }}</span>
                </div>
                <div class="general-info-show-line">
                  <label>{{__('crm.postal_code')}}</label>
                  <span>{{ $company->postnr_utd_adress }}</span>
                </div>
                <div class="general-info-show-line">
                  <label>{{__('crm.city')}}</label>
                  <span>{{ $company->postort_utd_adress }}</span>
                </div>
                <div class="general-info-show-line">
                  <label>{{__('crm.phone')}}</label>
                  <span>{{ $company->phone }}</span>
                </div>
                <div class="general-info-show-line">
                  <label>{{__('crm.email')}}</label>
                  <span>{{ $company->email ?? '' }}</span>
                </div>
              </div>
              <label class="general-info-label-edit">{{__('crm.economic_info')}}</label>
              <div class="general-info-show">
                <div class="general-info-show-line">
                  <label>{{__('crm.vat_registration_number')}}</label>
                  <span>{{ $company->vat_number }}</span>
                </div>
                <div class="general-info-show-line">
                  <label>{{__('crm.billing_email_address')}}</label>
                  <span>{{ $company->fakturamail }}</span>
                </div>
                <div class="general-info-show-line">
                  <label>{{__('crm.extra_billing_email')}}</label>
                  <span>{{ $company->extra_fakturamail }}</span>
                </div>
              </div>
              <label class="general-info-label-edit">{{__('crm.сompany_type')}}</label>
              <div class="general-info-show">
                  @if (!empty($customerRabatts))
                    @foreach($customerRabatts as $item)
                      @foreach($companyTypes as $groupData)
                        @php
                          if((int)$item->typeId != $groupData['group']['id']) continue;
                        @endphp
                        <div class="general-info-show-line">
                          <label>{{ $groupData['group']['name'] }}</label>
                          @if ((int)$item->discountId == 0)
                            <span>{{__('crm.without_discount')}}</span>
                          @endif
                          @foreach($groupData['rabbats'] as $rgitem)
                            @php
                              if($rgitem['id'] != (int)$item->discountId) continue;
                            @endphp
                            <span>{{ $rgitem['name'] }}</span>
                          @endforeach
                        </div>
                      @endforeach

                    @endforeach
                  @endif
                </div>
              <label class="general-info-label-edit">{{__('crm.general_information')}}</label>
              <div class="general-info-show">
                <span>{{ $company->comment }}</span>
              </div>
            </div>
            <form
              method="POST"
              id="general-info-tab-main-company-info-form"
              class="row general-info-body d-none google-address-block"
              action="{{route(locale() . '.edit-company')}}"
            >
              @csrf
              <input type="hidden" name="id" value="{{$company->id}}">

              <label class="general-info-label-edit">{{__('crm.information')}}</label>
              <div class="edit-general-info mb-2">
                <div>
                  <label>{{__('crm.company_name')}}<span class="text-color-danger">*</span></label>
                  <input type="text" required name="name" class="form-input" value="{{$company->name}}">
                </div>

                <div>
                  <label>{{__('crm.org_number')}}<span class="text-color-danger">*</span></label>
                  <input type="text" required name="org_number" class="form-input" value="{{ $company->org_number }}">
                </div>
              </div>

              <div class="edit-general-info mb-2">
                <div>
                  <label>{{__('crm.address')}}</label>
                  <input type="text" name="utd_adress" class="form-input google-address-input" value="{{ $company->utd_adress }}">
                </div>

                <div>
                  <label>{{__('crm.postal_code')}}</label>
                  <input
                    type="text"
                    name="postnr_utd_adress"
                    class="form-input google-postcode-input"
                    id="postnr_utd_adress"
                    value="{{ $company->postnr_utd_adress }}"
                  >
                </div>

                <div>
                  <label>{{__('crm.city')}}</label>
                  <input type="text" name="postort_utd_adress" class="form-input google-city-input"
                         value="{{ $company->postort_utd_adress }}">
                </div>
              </div>

              <div class="edit-general-info mb-2">
                <div>
                  <label>{{__('crm.phone')}}</label>
                  <input type="text" name="phone" class="form-input" value="{{ $company->phone }}">
                </div>

                <div>
                  <label>{{__('crm.email')}}</label>
                  <input type="text" name="email" class="form-input" value="{{$company->email ?? ''}}">
                </div>
              </div>

              <label class="general-info-label-edit">{{__('crm.economic_info')}}</label>
              <div class="edit-general-info">
                <div>
                  <label>{{__('crm.vat_registration_number')}}</label>
                  <input type="text" name="vat_number" class="form-input" value="{{ $company->vat_number }}">
                </div>

                <div>
                  <label>{{__('crm.billing_email_address')}}</label>
                  <input type="text" name="fakturamail" class="form-input" value="{{ $company->fakturamail }}">
                </div>
                <div>
                  <label>{{__('crm.extra_billing_email')}}</label>
                  <input type="text" name="company_invoice_extra_email" class="form-input" value="{{ $company->extra_fakturamail }}">
                </div>
              </div>

              <label class="general-info-label-edit d-flex align-items-center">
                {{__('crm.сompany_type')}}
                <small class="tooltip">
                  <img src="/assets/images/heroicons/outline/icon_info.svg" class="heroicon cursor-pointer" alt="">
                  <span class="tooltiptext">{{ __('crm.company_type_tooltip') }}</span>
                </small>
              </label>
              @php
                $prioritiesList = [
                    0 => [
                        'class' => 'high-group',
                        'translate' => 'high_priority',
                        'subclass' => 'high-priority'
                      ],
                    1 => [
                        'class' => 'medium-group',
                        'translate' => 'medium_priority',
                        'subclass' => 'medium-priority'
                      ],
                    2 => [
                        'class' => 'low-group',
                        'translate' => 'low_priority',
                        'subclass' => 'low-priority'
                      ],
                ];
                $iter = 0;
              @endphp
              @if (!empty($customerRabatts))
                @foreach($customerRabatts as $item)
                  <div class="w-100 mt-4 {{ $prioritiesList[$item->priority]['class'] }}">
                    <div class="dropdown-actions d-inline-block">
                      <button type="button" class="actions_dropdown button is-none header-controls-item d-inline-block">
                        <div class="{{ $prioritiesList[$item->priority]['subclass'] }}">{{__('crm.' . $prioritiesList[$item->priority]['translate'])}}</div>
                      </button>
                      <ul class="dropdown-actions-list" style="right: unset">
                        <li class="select-priority">
                          <span class="tooltiptext">{{__('crm.high_priority')}}</span>
                        </li>
                        <li class="select-priority">
                          <span class="tooltiptext">{{__('crm.medium_priority')}}</span>
                        </li>
                        <li class="select-priority">
                          <span class="tooltiptext">{{__('crm.low_priority')}}</span>
                        </li>
                      </ul>
                    </div>
                    <div class="edit-general-info align-items-start align-items-md-end">
                      <div>
                        <label>{{__('crm.select_company_type')}}<span class="text-color-danger">*</span></label>
                        <select required class="form-select groupSelect">
                          <option value="">{{__('crm.select_company_type')}}</option>
                          @foreach($companyTypes as $groupData)
                            <option value="{{ $groupData['group']['id'] }}" @if($item->typeId == $groupData['group']['id']) selected @endif>{{ $groupData['group']['name'] }}</option>
                          @endforeach
                        </select>
                      </div>
                      <div class="m-0">
                        <label>{{__('crm.discount_group')}}</label>
                        <select
                          name="discount_group_id"
                          class="form-select rabbatSelect"
                        >
                          <option value="0">{{__('crm.without_discount')}}</option>
                          @foreach($companyTypes as $groupData)
                              @php
                                if ($groupData['group']['id'] !== (int)$item->typeId) continue;
                              @endphp
                            @foreach($groupData['rabbats'] ?? [] as $rtypeitem)
                              <option value="{{ $rtypeitem['id'] }}" @if($rtypeitem['id'] == (int)$item->discountId) selected @endif>{{ $rtypeitem['name'] }}</option>
                            @endforeach
                          @endforeach

                        </select>
                      </div>
                      <button type="button" class="button p-2 is-none header-controls-item d-inline-block delete-group" @if($iter == 0) disabled @endif>
                        @if($iter == 0)
                          <img src="/assets/images/heroicons/outline/trash-disabled.svg" class="heroicon-align-vertical" alt="">
                        @else
                          <img src="/assets/images/heroicons/outline/trash-red.svg" class="heroicon-align-vertical" alt="">
                        @endif
                      </button>
                    </div>
                  </div>
                  @php
                    $iter++;
                  @endphp
                @endforeach
              @else
                <div class="w-100 mt-4 high-group">
                  <div class="dropdown-actions d-inline-block">
                    <button type="button" class="actions_dropdown button is-none header-controls-item d-inline-block">
                      <div class="high-priority">{{__('crm.high_priority')}}</div>
                    </button>
                    <ul class="dropdown-actions-list" style="right: unset">
                      <li class="select-priority">
                        <span class="tooltiptext">{{__('crm.high_priority')}}</span>
                      </li>
                      <li class="select-priority">
                        <span class="tooltiptext">{{__('crm.medium_priority')}}</span>
                      </li>
                      <li class="select-priority">
                        <span class="tooltiptext">{{__('crm.low_priority')}}</span>
                      </li>
                    </ul>
                  </div>
                  <div class="edit-general-info align-items-start align-items-md-end">
                    <div>
                      <label>{{__('crm.select_company_type')}}<span class="text-color-danger">*</span></label>
                      <select class="form-select groupSelect">
                        @foreach($companyTypes as $groupData)
                          <option value="{{ $groupData['group']['id'] }}">{{ $groupData['group']['name'] }}</option>
                        @endforeach
                      </select>
                    </div>
                    <div class="m-0">
                      <label>{{__('crm.discount_group')}}</label>
                      <select
                        name="discount_group_id"
                        class="form-select rabbatSelect"
                      >
                        <option value="0">{{__('crm.without_discount')}}</option>
                      </select>
                    </div>
                    <button type="button" class="button p-2 is-none header-controls-item d-inline-block delete-group" disabled>
                      <img src="/assets/images/heroicons/outline/trash-disabled.svg" class="heroicon-align-vertical" alt="">
                    </button>
                  </div>
                </div>
              @endif

              <button class="add-custom-type p-0" type="button">
                {{ __('police.choose_prodact.add_new_custom') }}
                <img src="/assets/images/heroicons/outline/plus.svg" class="heroicon" alt="">
              </button>

              <div class="edit-general-info flex-column mt-4">
                <label>{{__('crm.general_information')}}</label>
                <textarea class="form-input" name="comment" id="comment">{{ $company->comment }}</textarea>
              </div>

              @if($isAssigned)
                <div class="edit-general-info align-items-end justify-content-end mt-4 flex-row">
                  <button type="button" class="button is-faint-weak is-small mr-2 cancel-edit-info form-footer-btn">
                    {{__('crm.cancel')}}
                  </button>
                  <button class="button is-secondary is-small mt-2 mt-sm-0 form-footer-btn">
                    {{__('crm.save')}}
                  </button>
                </div>
              @endif
            </form>

          </div>

          @if($isAssigned)
            <div data-tab="files" class="d-none">
              <form id="form-import-call-list">
                @csrf
                <input type="hidden" name="entity_id" value="0">
                <input type="hidden" name="company_id" value="{{ $company->id }}">

                <div class="field__wrapper m-0">
                  <label class="field__file-wrapper justify-content-between" for="import-call-list">
                    <div class="field__file-fake d-none">{{__('crm.no_file_selected')}}</div>
                    <div class="files-search-wrapper">
                      <input type="text" id="files-search" class="files-search" name="files-search" placeholder="{{ __('crm.search_files') }}">
                    </div>
                  </label>
                </div>
              </form>
              <table id="crm-desktop-table" class="crm-table d-table mt-4">
                <thead>
                  <th class="col-4">{{__('crm.name_files')}}</th>
                  <th class="col-4" style="padding-left: 15px">{{__('crm.uploaded_by')}}</th>
                  <th class="col-2" style="padding-left: 15px" class="text-nowrap">{{__('crm.upload_date')}}</th>
                  <th class="text-center col-actions">{{__('crm.action')}}</th>
                </thead>

                <tbody class="flex-column">
                @foreach($folders as $folder)
                  <tr data-folder-id="{{ $folder->id }}" class="open-folder">
                    <td>
                      <img src="/assets/images/heroicons/solid/open-folder.svg" alt="" class="heroicon">
                      <span class="folder-name" data-name="{{ $folder->id }}">{{$folder->name}}</span>
                      <img src="/assets/images/heroicons/solid/arrow-down-filled.svg" alt="" class="heroicon is-open-folder">
                    </td>
                    <td style="padding-left: 15px">{{$folder->user->name}}</td>
                    <td></td>
                    <td class="text-center">
                      <small class="tooltip">
                        <img src="/assets/images/heroicons/outline/pencil-square.svg" class="heroicon edit-file-name mr-1" alt=""
                             data-id="{{ $folder->id }}"
                             data-type="folder"
                             data-favorit="{{ $folder->is_favorit }}"
                             data-name="{{ $folder->name }}"
                        >
                        <span  style="left: -150%" class="tooltiptext">{{ __('crm.edit') }}</span>
                      </small>
                      <small class="tooltip">
                        @if($folder->is_favorit == 0)
                          <img
                            src="/assets/images/heroicons/outline/heart-files.svg"
                            class="heroicon mr-1 is-favorite"
                            alt=""
                            data-id="{{ $folder->id }}"
                            data-type="folder"
                            data-favorit="{{ $folder->is_favorit }}"
                            data-name="{{ $folder->name }}"
                          >
                        @else
                          <img
                            src="/assets/images/heroicons/outline/heart-active-files.svg"
                            class="heroicon mr-1 is-favorite"
                            alt=""
                            data-id="{{ $folder->id }}"
                            data-type="folder"
                            data-favorit="{{ $folder->is_favorit }}"
                            data-name="{{ $folder->name }}"
                          >
                        @endif
                        <span style="left: -150%" class="tooltiptext">{{ __('crm.add_to_favorites') }}</span>
                      </small>
                      <small class="tooltip">
                        <img src="/assets/images/heroicons/outline/trash.svg" class="heroicon remove-file" alt="" data-name="{{ $folder->name }}" data-id="{{ $folder->id }}" data-type="folder">
                        <span style="left: -150%" class="tooltiptext">{{ __('crm.remove') }}</span>
                      </small>
                    </td>
                  </tr>
                  @foreach($folder->files as $file)
                    <tr class="folder-files" data-folder-id="{{ $folder->id }}" style="display: none">
                      <td class="pl-4">
                        <a href="{{ $file->download_url }}" download>
                          <img src="/assets/images/heroicons/outline/doc.svg" alt="" class="heroicon">
                          <span data-name="{{ $file->id }}">{{ $file->file_name }}</span>
                        </a>
                      </td>
                      <td style="padding-left: 15px">
                            {{ $file->user_name }}
                      </td>
                      <td>{{ date('d.m.Y', strtotime($file->created_at)) }}</td>
                      <td class="text-center">
                        <small class="tooltip">
                          <img src="/assets/images/heroicons/outline/pencil-square.svg" class="heroicon edit-file-name mr-1" alt=""
                               data-id="{{ $file->id }}"
                               data-type="file"
                               data-favorit="{{ $file->is_favorit }}"
                               data-name="{{ $file->file_name }}"
                          >
                          <span style="left: -150%" class="tooltiptext">{{ __('crm.edit') }}</span>
                        </small>
                        <small class="tooltip">
                          @if($file->is_favorit == 0)
                            <img
                              src="/assets/images/heroicons/outline/heart-files.svg"
                              class="heroicon mr-1 is-favorite"
                              alt=""
                              data-id="{{ $file->id }}"
                              data-type="file"
                              data-favorit="{{ $file->is_favorit }}"
                              data-name="{{ $file->file_name }}"
                            >
                          @else
                            <img
                              src="/assets/images/heroicons/outline/heart-active-files.svg"
                              class="heroicon mr-1 is-favorite"
                              alt=""
                              data-id="{{ $file->id }}"
                              data-type="file"
                              data-favorit="{{ $file->is_favorit }}"
                              data-name="{{ $file->file_name }}"
                            >
                          @endif
                          <span style="left: -150%" class="tooltiptext">{{ __('crm.add_to_favorites') }}</span>
                        </small>
                        <small class="tooltip">
                          <img src="/assets/images/heroicons/outline/trash.svg" class="heroicon remove-file" alt="" data-id="{{ $file->id }}" data-name="{{ $file->file_name }}" data-type="file">
                          <span style="left: -150%" class="tooltiptext">{{ __('crm.remove') }}</span>
                        </small>
                      </td>
                    </tr>
                  @endforeach
                  @foreach($folder->children as $child)
                    <tr class="open-folder" style="display: none" data-folder-id="{{ $child->id }}" data-parent-folder-id="{{ $folder->id }}">
                      <td class="pl-4">
                          <img src="/assets/images/heroicons/solid/open-folder.svg" alt="" class="heroicon">
                          <span class="folder-name" data-name="{{ $child->id }}">{{$child->name}}</span>
                          @if(count($child->files) > 0)
                            <img src="/assets/images/heroicons/solid/arrow-down-filled.svg" alt="" class="heroicon is-open-folder">
                          @endif
                        </td>
                        <td style="padding-left: 15px">{{$child->user->name}}</td>
                        <td></td>
                      <td class="text-center">
                        <small class="tooltip">
                          <img src="/assets/images/heroicons/outline/pencil-square.svg" class="heroicon edit-file-name mr-1" alt=""
                               data-id="{{ $child->id }}"
                               data-type="folder"
                               data-favorit="{{ $child->is_favorit }}"
                               data-name="{{ $child->name }}"
                          >
                          <span style="left: -150%" class="tooltiptext">{{ __('crm.edit') }}</span>
                        </small>
                        <small class="tooltip">
                          @if($child->is_favorit == 0)
                            <img
                              src="/assets/images/heroicons/outline/heart-files.svg"
                              class="heroicon mr-1 is-favorite"
                              alt=""
                              data-id="{{ $child->id }}"
                              data-type="folder"
                              data-favorit="{{ $child->is_favorit }}"
                              data-name="{{ $child->name }}"
                            >
                          @else
                            <img
                              src="/assets/images/heroicons/outline/heart-active-files.svg"
                              class="heroicon mr-1 is-favorite"
                              alt=""
                              data-id="{{ $child->id }}"
                              data-type="folder"
                              data-favorit="{{ $child->is_favorit }}"
                              data-name="{{ $child->name }}"
                            >
                          @endif
                          <span style="left: -150%" class="tooltiptext">{{ __('crm.add_to_favorites') }}</span>
                        </small>
                        <small class="tooltip">
                          <img src="/assets/images/heroicons/outline/trash.svg" class="heroicon remove-file" alt="" data-id="{{ $child->id }}" data-name="{{ $child->name }}" data-type="folder">
                          <span style="left: -150%" class="tooltiptext">{{ __('crm.remove') }}</span>
                        </small>
                      </td>
                      </tr>
                      @foreach($child->files as $file)
                        <tr class="folder-files" data-folder-id="{{ $child->id }}" style="display:none;">
                          <td class="pl-5">
                            <a href="{{ $file->download_url }}" download>
                              <img src="/assets/images/heroicons/outline/doc.svg" alt="" class="heroicon">
                              <span data-name="{{ $file->id }}">{{ $file->file_name }}</span>
                            </a>
                          </td>
                          <td style="padding-left: 15px">
                            {{ $file->user_name }}
                          </td>
                          <td>{{ date('d.m.Y', strtotime($file->created_at)) }}</td>
                          <td class="text-center">
                            <small class="tooltip">
                              <img src="/assets/images/heroicons/outline/pencil-square.svg" class="heroicon edit-file-name mr-1" alt=""
                                   data-id="{{ $file->id }}"
                                   data-type="file"
                                   data-favorit="{{ $file->is_favorit }}"
                                   data-name="{{ $file->file_name }}"
                              >
                              <span style="left: -150%" class="tooltiptext">{{ __('crm.edit') }}</span>
                            </small>
                            <small class="tooltip">
                              @if($file->is_favorit == 0)
                                <img
                                  src="/assets/images/heroicons/outline/heart-files.svg"
                                  class="heroicon mr-1 is-favorite"
                                  alt=""
                                  data-id="{{ $file->id }}"
                                  data-type="file"
                                  data-favorit="{{ $file->is_favorit }}"
                                  data-name="{{ $file->file_name }}"
                                >
                              @else
                                <img
                                  src="/assets/images/heroicons/outline/heart-active-files.svg"
                                  class="heroicon mr-1 is-favorite"
                                  alt=""
                                  data-id="{{ $file->id }}"
                                  data-type="file"
                                  data-favorit="{{ $file->is_favorit }}"
                                  data-name="{{ $file->file_name }}"
                                >
                              @endif
                              <span style="left: -150%" class="tooltiptext">{{ __('crm.add_to_favorites') }}</span>
                            </small>
                            <small class="tooltip">
                              <img src="/assets/images/heroicons/outline/trash.svg" class="heroicon remove-file" alt="" data-id="{{ $file->id }}" data-name="{{ $file->file_name }}" data-type="file">
                              <span style="left: -150%" class="tooltiptext">{{ __('crm.remove') }}</span>
                            </small>
                          </td>
                        </tr>
                      @endforeach
                    @endforeach
                  @endforeach
                  </tbody>
                </table>
                <div id="empty-content-image" class="d-none flex-column align-items-center justify-content-center">
                  <img src="/assets/images/match-not-found.png" alt="">
                  <span class="not-files">{{__('crm.no_files')}}</span>
                </div>

              <form id="form-import-call-list" class="mt-4" action="{{ route(locale() . '.upload-files-company') }}"
                    method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" autocomplete="off" name="entity_id" value="{{ $company->id }}">

              </form>
            </div>

            <div data-tab="history" class="d-none">
              @if($isAssigned)
                {{-- modal-add-new-comment --}}
                <button class="button is-accent"
                        data-micromodal-trigger="modal-add-new-comment">{{__('crm.add_new_comment')}}</button>
              @endif

              <div class="row mb-4">
                <div class="col-sm-6 mt-4">
                  <input style="line-height: normal;" type="text" class="form-input search-in-history" autocomplete="off"
                         placeholder="{{__('crm.history_search')}}">
                </div>

                {{--              <div class="col-sm-4 mt-4">--}}
                {{--                <select class="form-input select2" onchange="sortByName(this)" id="sellers-select">--}}
                {{--                  @foreach($sellers as $seller)--}}
                {{--                    <option value="{{$seller->name}}">{{$seller->name}}</option>--}}
                {{--                  @endforeach--}}
                {{--                </select>--}}
                {{--              </div>--}}

                <div class="col-sm-6 mt-4">
                  <select
                    class="form-input"
                    id="contact-select"
                    data-placeholder="{{__('crm.select_contact')}}"
                    data-allow-clear="true"
                    style="width: 100%"
                  >
                    <option value=""></option>
                    @foreach($company->contacts as $contact)
                      <option value="{{$contact->name}}">{{$contact->name}}</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-sm-6 mt-4">
                  {{--                <select class="form-input select2" onchange="sortByType(this)">--}}
                  {{--                  <option value="">{{__('crm.select_type')}}</option>--}}
                  {{--                  <option value="{{\App\Http\Controllers\CRM\CallListController::ACTION_CREATE}}">{{\App\Http\Controllers\CRM\CallListController::ACTION_CREATE}}</option>--}}
                  {{--                  <option value="{{\App\Http\Controllers\CRM\CallListController::ACTION_UPDATE}}">{{\App\Http\Controllers\CRM\CallListController::ACTION_UPDATE}}</option>--}}
                  {{--                  <option value="{{\App\Http\Controllers\CRM\CallListController::ACTION_REMOVE}}">{{\App\Http\Controllers\CRM\CallListController::ACTION_REMOVE}}</option>--}}
                  {{--                </select>--}}
                </div>

                {{--              <div class="col-sm-6 mt-4">--}}
                {{--                <button class="button is-accent" style="width: 100%" onclick="reset();$('#select2-sellers-select-container').text($('#sellers-select option:eq(0)').val());"> {{__('crm.reset')}} </button>--}}
                {{--              </div>--}}
              </div>

              @if(count($histories) > 0)
                <table class="crm-table d-none d-lg-table tablesorter-blue tablesorter " id="table-sort">
                  <thead>
                  <th class="tablesorter-header tablesorter-headerUnSorted sortable">{{__('crm.action_date')}}</th>
                  <th class="tablesorter-header tablesorter-headerUnSorted sortable">{{__('crm.user')}}</th>
                  <th class="tablesorter-header tablesorter-headerUnSorted sortable">{{__('crm.type')}}</th>
                  <th>{{__('crm.description')}}</th>
                  <th>{{__('crm.contact_name')}}</th>
                  </thead>
                  <tbody class="sorted-tbody">
                  @foreach($histories as $history)
                    <tr>
                      <td>{{$history->created_at}}</td>
                      <td>{{$history->user}}</td>
                      <td>
                        {{$history->action}}
                      </td>
                      <td>
                        <div style="margin-bottom: 5px;">{{$history->comment}}:</div>
                        @if($history->action === \App\Http\Controllers\CRM\CallListController::ACTION_UPDATE)
                          <span
                            style="background-color: indianred; color: #fff; padding: 3px; border-radius: 4px;">{{$history->original_state ?? '-'}}</span>
                          &nbsp; {{__('crm.comment_updated')}} <span
                            style="background-color: rgba(38, 194, 129, .9); color: #fff; padding: 3px; border-radius: 4px;"> {{$history->changes_state}}</span>
                        @elseif($history->action === \App\Http\Controllers\CRM\CallListController::ACTION_REMOVE)
                          <span
                            style="background-color: indianred; color: #fff; padding: 3px; border-radius: 4px;">{{$history->original_state ?? '-'}}</span>
                        @else
                          <span
                            style="background-color: rgba(38, 194, 129, .9); color: #fff; padding: 3px; border-radius: 4px;"> {{$history->changes_state ?? '-'}}</span>
                        @endif
                      </td>
                      <td>{{$history->contact_name ?? '-'}}</td>
                    </tr>
                  @endforeach
                  </tbody>
                </table>

                <div class="mobile-history">
                  @foreach($histories as $history)
                    <div class="record-item d-lg-none">
                      <div class="d-flex flex-wrap">
                        <div class="col-lg-1 col-md-4 mt-2 mb-2">
                          <div class="record-title">{{__('crm.type')}}</div>
                          <div class="crm-table-mobile-record-text">
                            {{$history->action}}
                          </div>
                        </div>

                        <div class="col-12 col-sm-6 col-md-4 mt-2 mb-2">
                          <div class="record-title">{{__('crm.action_date')}}</div>
                          <div class="crm-table-mobile-record-text"> {{$history->created_at}} </div>
                        </div>

                        <div class="col-12 col-sm-6 col-md-4 mt-2 mb-2">
                          <div class="record-title">{{__('crm.user')}}</div>
                          <div class="crm-table-mobile-record-text"> {{$history->user}} </div>
                        </div>

                        <div class="col-lg-1 mt-2 mb-2">
                          <div class="record-title">{{__('crm.description')}}</div>
                          <div class="crm-table-mobile-record-text">
                            {{$history->comment}}:
                            @if($history->action === \App\Http\Controllers\CRM\CallListController::ACTION_UPDATE)
                              <span
                                style="background-color: indianred; color: #fff; padding: 3px; border-radius: 4px;">{{$history->original_state ?? '-'}}</span>
                              ändra till  <span
                                style="background-color: rgba(38, 194, 129, .9); color: #fff; padding: 3px; border-radius: 4px;"> {{$history->changes_state}}</span>
                            @elseif($history->action === \App\Http\Controllers\CRM\CallListController::ACTION_REMOVE)
                              <span
                                style="background-color: indianred; color: #fff; padding: 3px; border-radius: 4px;">{{$history->original_state ?? '-'}}</span>
                            @else
                              <span
                                style="background-color: rgba(38, 194, 129, .9); color: #fff; padding: 3px; border-radius: 4px;"> {{$history->changes_state ?? '-'}}</span>
                            @endif
                          </div>
                        </div>
                      </div>
                    </div>
                  @endforeach
                </div>
              @else
                <div class="text-center">
                  {{__('crm.no_history')}}
                </div>
              @endif

              {{--            @if(!empty($comment_form_todo))--}}
              {{--                <h3>ToDo</h3>--}}
              {{--                <table class="crm-table d-none d-sm-table">--}}
              {{--                  <thead>--}}
              {{--                  <th>{{__('crm.date')}}</th>--}}
              {{--                  <th>{{__('crm.header')}}</th>--}}
              {{--                  <th>{{__('crm.comment')}}</th>--}}
              {{--                  <th></th>--}}
              {{--                  <th></th>--}}
              {{--                  </thead>--}}
              {{--                  <tbody id="table-comments-desktop">--}}

              {{--                  @foreach($comment_form_todo as $todo_data)--}}
              {{--                    @if($todo_data['description'] === null)--}}
              {{--                      @continue--}}
              {{--                    @endif--}}
              {{--                    <tr data-comment-id="{{ $todo_data['id'] }}" data-contact-id="{{$todo_data['contact_id']}}">--}}
              {{--                      <td>{{ $todo_data['created_at'] }}</td>--}}
              {{--                      <td>{{ $todo_data['header'] }}</td>--}}
              {{--                      <td>{{ $todo_data['description']}}</td>--}}
              {{--                    </tr>--}}
              {{--                  @endforeach--}}
              {{--                  </tbody>--}}
              {{--                </table>--}}
              {{--              @endif--}}
            </div>

            <div class="access-rights" data-tab="access_rights">
              <table class="crm-table d-table mt-4">
                <thead>
                <th>{{__('crm.seller_name')}}</th>
                <th>{{__('crm.primary_contact')}}</th>
                <th></th>
                <th>{{__('crm.action')}}</th>
                </thead>

                <tbody class="company-table">

                @foreach($attachSellers as $seller)
                  @if(!empty($seller))
                    <tr class="user-{{$seller['id']}}">
                      <td>{{$seller['name']}}</td>
                      <td>
                        <input class="is_primary" name="is_primary_d" type="radio" autocomplete="off" value="{{$seller['id']}}"
                               @if($seller['is_primary']) checked @endif>
                      </td>
                      <td></td>
                      {{-- <td> --}}
                      {{-- <span class="delete" data-user-id="{{$seller['id']}}"> Delete</span> --}}
                      <td width="45" class="action-icon delete" data-user-id="{{$seller['id']}}"
                          data-micromodal-toggle="modal-remove-access-rights">
                        <small class="tooltip">
                          <img src="/assets/images/heroicons/outline/trash.svg" alt="" class="heroicon">
                          <span style="right: 50%; left: unset" class="tooltiptext">{{ __('crm.disconnect') }}</span>
                        </small>
                      </td>
                    </tr>
                    {{-- </tr> --}}
                  @endif
                @endforeach
                </tbody>
              </table>
            </div>
          @endif

          <div class="contacts d-none" data-tab="contacts">
            <div id="contacts-pool" style="overflow-x: auto;"></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="modal micromodal-slide" id="modal-add-new-contact" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-add-new-contact">
        <header class="modal__header">
          <h2 class="crm-modal-title" id="modal-add-new-contact">
            {{__('crm.create_contact')}}
          </h2>
          <button class="modal__close modal__close_one" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <main class="modal__content" id="modal-add-new-contact">
          <form id="form_add_new_contact" class="row" action="{{route(locale() . '.add-new-contact')}}" method="POST">
            <input type="hidden" name="company_id" value="{{ $company->id }}">

            <div class="col-12 mt-3">
              <label>{{__('crm.name')}}</label>
              <input type="text" name="name" autocomplete="off" class="form-input">
            </div>

            <div class="col-12 mt-3">
              <label>{{__('crm.phone')}}</label>
              <input type="text" name="phone_number" autocomplete="off" class="form-input">
            </div>

            <div class="col-12 mt-3">
              <label>{{__('crm.email')}}</label>
              <input type="text" name="email" autocomplete="off" class="form-input">
            </div>
            <div class="col-12 mt-3">
              <label>{{__('crm.contact_type')}}</label>
              <div class="custom-select" data-box="type">
                <div class="select-header">
                  <span class="selected-option">{{__('crm.select_title')}}</span>
                </div>
                <ul class="options-list" style="max-height: 100px;">
                  @foreach( \App\Models\CRM\Contact::listTitles() as $id=>$title)
                    <li>
                      <input type="radio" id="{{$id}}" value="{{$id}}" name="type" autocomplete="off">
                      <label class="m-0 ml-2" for="{{$id}}">{{__('position.' . $title)}}</label>
                    </li>
                  @endforeach
                </ul>
              </div>
            </div>
            @if($isCustomer)
             {{-- <div class="col-12 mt-3">
                <label>{{__('crm.has_account')}}</label>
                <input type="checkbox" name="has_account" @if($isCustomer) checked @endif value="1">
              </div>
              <div class="col-12 mt-3">
                <label>{{__('crm.store_admin')}}</label>
                <input type="checkbox" name="store_admin">
              </div>--}}
              <div class="col-12 mt-3">
                <label for="user_role" class="sub-title">{{__('crm.user_rights')}}</label>
                <div class="custom-select" data-box="user_role">
                  <div class="select-header">
                    <span class="selected-option">{{__('crm.select_user_rights')}}</span>
                  </div>
                  <ul class="options-list" style="max-height: 100px;">
                    @foreach(\App\Models\CRM\Contact::listUserRoles() as $id=>$title)
                      <li>
                        <input type="radio" id="{{$id}}" value="{{$id}}" name="user_role">
                        <label class="m-0 ml-2" for="{{$id}}">{{__('customer.' . $id) }}</label>
                      </li>
                    @endforeach
                  </ul>
                </div>
              </div>
            @endif


          </form>
        </main>
        <footer class="modal__footer d-flex flex-column flex-sm-row justify-content-sm-end">
          <button type="button" class="button is-faint-weak is-small mr-sm-2 modal__close_one" data-micromodal-close aria-label="Close this dialog window">
            {{__('crm.cancel')}}
          </button>
          <button id="modal-submit"
                  type="submit"
                  form="form_add_new_contact"
                  class="button is-primary is-small mt-2 mt-sm-0 sendCreateContact">
            {{__('crm.add_new_contact')}}
          </button>
        </footer>
      </div>
    </div>
  </div>

  <div class="modal micromodal-slide" id="modal-add-new-seller" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-add-new-seller">
        <header class="modal__header">
          <h2 class="crm-modal-seller-title" id="modal-add-new-seller">
            {{__('crm.add_seller')}}
          </h2>
          <button class="modal__close modal__close_one" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <main class="modal__content" id="modal-add-new-contact">
          <form id="form_add_new_seller">
            <div class="crm-modal-seller-subtitle">{{__('crm.select_seller')}}</div>
            <select name="add_seller" required id="add_seller" class="form-input access-rights-seller">
              <option value="" disabled selected hidden>{{__('crm.seller_name')}}</option>
              @foreach($sellers as $seller)
                <option value="{{$seller->id}}"> {{$seller->name}}</option>
              @endforeach
            </select>
            <div class="d-flex mt-4">
              <input class="form-selector" type="checkbox" autocomplete="off" id="make_primary">
              <label class="form-label pl-3" for="make_primary"> </label>
              <div class="ml-2">{{ __('crm.make_primary') }}</div>
            </div>
          </form>
        </main>
        <footer class="modal__footer d-flex justify-content-end">
          <button class="modal__close_one modal_close_btn mr-2" data-micromodal-close
                  aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
          <button
            type="submit"
            form="form_add_new_seller"
            class="delete-status modal__btn modal_save_btn"
          >
            {{__('crm.add_seller')}}
          </button>
        </footer>
      </div>
    </div>
  </div>

  @if($isAssigned)
    <div class="modal micromodal-slide modal-lg" id="modal-add-new-comment" aria-hidden="true">
      <div class="modal__overlay" tabindex="-1">
        <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-add-new-comment">
          <header class="modal__header">
            <h2 class="crm-modal-title" id="modal-add-new-comment">
              {{__('crm.add_new_comment')}}
            </h2>
            <button class="modal__close modal__close_one" aria-label="Close modal" data-micromodal-close></button>
          </header>
          <main class="modal__content" id="modal-add-new-comment">
            <div id="companyCommentTodoComponent">
              @include('components.comment-todo')
            </div>
          </main>
          <footer class="modal__footer">
            <button class="modal__btn" data-micromodal-close
                    aria-label="Close this dialog window">{{__('crm.close')}}</button>
          </footer>
        </div>
      </div>
    </div>
  @endif

  <div class="modal micromodal-slide" id="modal-change-comment" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-change-comment-title">
        <header class="modal__header">
          <h2 class="crm-modal-title" id="modal-change-comment-title">
            {{__('crm.change_comment')}}
          </h2>
          <button class="modal__close modal__close_one" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <main class="modal__content" id="modal-change-comment-content">
          <div>
            <form id="form-comment-change" class="row" action="{{route(locale() . '.edit-comment')}}" method="POST">
              <input type="hidden" class="comment_id" autocomplete="off" name="comment_id">
              <input type="hidden" class="company_id" autocomplete="off" name="company_id" value="{{$company->id}}">
              <div class="col">
                <label>{{__('crm.comment')}}</label>
                <input type="text" name="comment" autocomplete="off" id="comment" class="form-input">
              </div>
            </form>
          </div>
        </main>
        <footer class="modal__footer">
          <button type="submit" form="form-comment-change" style="background: #2984D9; color: #fff;"
                  class="change-status modal__btn mr-2" value="Save new status">{{__('crm.save')}}</button>
          <button class="modal__btn" data-micromodal-close
                  aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
        </footer>
      </div>
    </div>
  </div>

  <div class="modal micromodal-slide" id="modal-remove-comment" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-remove-comment">
        <header class="modal__header">
          <h2 class="crm-modal-title" id="modal-remove-comment">
            {{__('crm.remove_comment')}}
          </h2>
          <button class="modal__close modal__close_one" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <main class="modal__content" id="modal-remove-comment">
          <div>
            <form id="form-status-delete" action="{{route(locale() . '.remove-comment')}}" method="POST">
              <input type="hidden" id="deleted-comment-id" autocomplete="off" name="comment_id">
              <input type="hidden" name="company_id" autocomplete="off" value="{{$company->id}}">
              <div>
                <div class="mb-2">
                  {{__('crm.are_you_sure_you_want_to_delete_the_comment_comment_text')}} <strong>"<span
                      id="name-of-the-deleted-status"></span>"</strong>?
                </div>
              </div>
            </form>
          </div>
        </main>
        <footer class="modal__footer">
          <button type="submit" form="form-status-delete" style="background: #2984D9; color: #fff;"
                  class="delete-status modal__btn mr-2" value="Save new status">{{__('crm.remove')}}</button>
          <button class="modal__btn" data-micromodal-close
                  aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
        </footer>
      </div>
    </div>
  </div>

  <div class="modal micromodal-slide" id="modal-remove-file" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-remove-file">
        <header class="modal__header">
          <h2 class="crm-modal-title" id="modal-remove-file-title">
            {{__('crm.remove_file')}}
          </h2>
          <button class="modal__close_one" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <main class="modal__content">
          <div>
            <form id="form-file-delete" action="">
              <div>
                <div class="mb-2">
                  {{__('crm.are_you_sure_you_want_to_delete_the_file')}} <strong>"<span
                      id="name-of-the-deleted-file"></span>"</strong>?
                </div>
              </div>
            </form>
          </div>
        </main>
        <footer class="modal__footer">
          <button type="submit" form="form-file-delete" style="background: #2984D9; color: #fff;"
                  class="delete-status modal__btn mr-2" value="Save new status">{{__('crm.remove')}}</button>
          <button class="modal__btn modal__close_one" data-micromodal-close
                  aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
        </footer>
      </div>
    </div>
  </div>

  <div class="modal micromodal-slide" id="modal-change-contact" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-change-contact">
        <header class="modal__header">
          <h2 class="crm-modal-title" id="modal-change-contact-title">
            {{__('crm.update_contact')}}
          </h2>
          <button class="modal__close modal__close_one" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <main class="modal__content">
          <div>
            <form id="form-change-contact" class="row" action="{{ route(locale() . '.edit-contact') }}">
              @csrf
              <input type="hidden" autocomplete="off" name="company_id" value="{{ $company->id }}">
              <input type="hidden" autocomplete="off" name="primary_id" value="">
              <input type="hidden" autocomplete="off" name="main_id" value="">

              <div class="col-12">
                <label>{{__('crm.name')}}</label>
                <input type="text" autocomplete="off" name="name" class="form-input">
              </div>

              <div class="col-12 mt-3">
                <label>{{__('crm.phone')}}</label>
                <input type="text" autocomplete="off" name="phone_number" class="form-input">
              </div>

              <div class="col-12 mt-3">
                <label>{{__('crm.email')}}</label>
                <input type="text" autocomplete="off" name="email" class="form-input">
              </div>
              <div class="col-12 mt-3">
                <label>{{__('crm.contact_type')}}</label>
                <div class="custom-select" data-box="type">
                  <div class="select-header">
                    <span class="selected-option">{{__('crm.select_title')}}</span>
                  </div>
                  <ul class="options-list" style="max-height: 100px;">
                    @foreach( \App\Models\CRM\Contact::listTitles() as $id=>$title)
                      <li>
                        <input type="radio" autocomplete="off" id="{{$id}}" value="{{$id}}" name="type">
                        <label class="m-0 ml-2" for="{{$id}}">{{__('position.' . $title)}}</label>
                      </li>
                    @endforeach
                  </ul>
                </div>
              </div>
              @if($isCustomer)
<!--                <div class="col-12 mt-3">
                  <label>{{__('crm.has_account')}}
                    <input type="checkbox" name="has_account" value="1">
                  </label>
                </div>
                <div class="col-12 mt-3">
                  <label>{{__('crm.store_admin')}}
                    <input type="checkbox" name="store_admin">
                  </label>
                </div>-->
                <div class="col-12 mt-3">
                  <label for="user_role" class="sub-title">{{__('crm.user_rights')}}</label>
                  <div class="custom-select" data-box="user_role">
                    <div class="select-header">
                      <span class="selected-option">{{__('crm.select_user_rights')}}</span>
                    </div>
                    <ul class="options-list" style="max-height: 100px;">
                      @foreach(\App\Models\CRM\Contact::listUserRoles() as $id=>$title)
                        <li>
                          <input type="radio" id="{{$id}}" value="{{$id}}" name="user_role">
                          <label class="m-0 ml-2" for="{{$id}}">{{__('customer.' . $id) }}</label>
                        </li>
                      @endforeach
                    </ul>
                  </div>
                </div>
                <div class="position-relative col-12 pb-2 mb-3">
                  <div class="invite-sent-popup message is-success" style="display: none; left: 15px;width: 205px;">
                    {{ __('crm.invitation_sent') }}
                  </div>
                </div>
              @endif
            </form>
          </div>
        </main>
        <footer class="modal__footer d-flex flex-column flex-sm-row justify-content-sm-end">
          <button type="button" class="button is-faint-weak is-small mr-sm-2 modal__close_one" data-micromodal-close aria-label="Close this dialog window">
            {{__('crm.cancel')}}
          </button>
          <button
            type="submit"
            form="form-change-contact"
            class="button is-primary is-small mt-2 mt-sm-0">
            {{__('crm.save')}}
          </button>
        </footer>
      </div>
    </div>
  </div>

  <div
    class="modal micromodal-slide modal-lg"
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
          <div id="commentTodoComponent">
            @include('components.comment-todo')
          </div>
        </main>
        <footer class="modal__footer">
          <button class="modal__btn" data-micromodal-close
                  aria-label="Close modal">{{__('crm.close')}}</button>
        </footer>
      </div>
    </div>
  </div>

  <div class="modal micromodal-slide" id="modal-contact-comment" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-contact-comment-title">
        <header class="modal__header">
          <h2 class="crm-modal-title" id="modal-contact-comment-title">
            {{__('crm.comment_header')}}
          </h2>
          <button class="modal__close modal__close_one" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <main class="modal__content" id="modal-contact-comment-content">
          <div class="crm-modal-tabs">
            <nav class="crm-modal-tabs-items mb-3">
              <a href="#tab_1" data-id="1" class="crm-modal-tabs-item"><span>{{__('crm.comment_left_tab')}}</span></a>
              <a href="#tab_2" data-id="2" class="crm-modal-tabs-item"><span>{{__('crm.comment_right_tab')}}</span></a>
            </nav>

            <div class="crm-modal-tabs-body">
              <div id="tab_1" class="crm-modal-tabs-block">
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
              </div>
              <div id="tab_2" class="crm-modal-tabs-block">
                <form id="form_add_new_comment-to-user" class="row" action="{{route(locale() . '.add-new-comment')}}"
                      method="POST">
                  @csrf
                  <input type="hidden" autocomplete="off" name="contact_id">
                  <div class="col-12">
                    <label>{{__('crm.comment')}}</label>
                    <input id="comment" type="text" autocomplete="off" name="comment" class="form-input">
                  </div>
                </form>
              </div>
            </div>
          </div>
        </main>
        <footer class="modal__footer">
          <button class="modal__btn mr-2 d-none" form="form_add_new_comment-to-user" id="tab_2_btn" type="submit"
                  style="background: #2984D9; color: #fff;">{{__('crm.save')}}</button>

          <button class="modal__btn" data-micromodal-close
                  aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
        </footer>
      </div>
    </div>
  </div>

  <div class="modal micromodal-slide" id="modal-remove-contact" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-remove-contact">
        <header class="modal__header">
          <h2 class="crm-modal-title" id="modal-remove-contact-title">
            {{__('crm.remove_file')}}
          </h2>
          <button class="modal__close modal__close_one" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <main class="modal__content">
          <div>
            <form id="form-contact-delete" action="" data-form-id="" data-form-contact-id="">
              <div>
                <div class="mb-2">
                  {{__('crm.are_you_sure_you_want_to_delete_the_file')}} <strong>"<span
                      id="name-of-the-deleted-contact"></span>"</strong>?
                </div>
              </div>
            </form>
          </div>
        </main>
        <footer class="modal__footer">
          <button type="submit" form="form-contact-delete" style="background: #2984D9; color: #fff;"
                  class="delete-status modal__btn mr-2" value="Save new status">{{__('crm.remove')}}</button>
          <button class="modal__btn" data-micromodal-close
                  aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
        </footer>
      </div>
    </div>
  </div>

  <div class="modal micromodal-slide" id="modal-remove-access-rights" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-remove-access-rights">
        <header class="modal__header">
          <h2 class="crm-modal-seller-title" id="modal-remove-access-rights-title">
            {{__('crm.disconnect_seller')}}
          </h2>
          <button class="modal__close_one" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <main class="modal__content">
          <div>
            <form id="form-remove-access-rights" action="{{ route(locale().'.detach-seller')}}">
              <input type="hidden" autocomplete="off" name="company_id">
              <input type="hidden" autocomplete="off" name="seller_id">

              <div class="text-center">
                <div class="mb-2 crm-modal-seller-normal-text">
                  {{__('crm.do_you_really_want_to_disconnect')}} <strong class="crm-modal-seller-strong">"<span
                      id="name-of-the-deleted-access-rights"></span>"</strong>{{__('crm.from_customer')}}?
                </div>
              </div>
            </form>
          </div>
        </main>
        <footer class="modal__footer d-flex justify-content-center">
          <button class="modal__btn modal__close_one modal_close_btn mr-2" data-micromodal-close
                  aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
          <button type="submit" form="form-remove-access-rights"
                  class="delete-status modal__btn modal_save_btn" value="Save new status">{{__('crm.disconnect')}}</button>
        </footer>
      </div>
    </div>
  </div>

  <div class="modal micromodal-slide" id="modal-create-folder" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-1-title">
        <header class="modal__header">
          <h2 class="modal__title" id="modal-create-folder-title">
            {{__('crm.add_folder')}}
          </h2>
          <button class="modal__close modal__close_one" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <form id='modal-form' action="{{ route(locale() . '.createFolder') }}" method="post">
          @csrf
          <main class="modal__content" id="modal-create-folder-content">
            <div class="">
              <label class="label-files-modal">{{__('crm.name_files')}}</label>
              <input id="folder-name" type="text" class="form-input folder-input mb-3" name="name" placeholder="{{__('crm.enter_name')}}">
              <label class="label-files-modal">{{__('crm.select_folder')}}</label>
              <select id="crm-documentation-create-folder" class="select2 folder-input" name="parent_id">
                <option value="0">{{__('crm.main_folder')}}</option>
                @foreach($folders as $folder)
                  <option value="{{ $folder->id }}">{{ $folder->name }}</option>
                @endforeach
              </select>
            </div>
          </main>
          <footer class="modal__footer d-flex justify-content-end">
            <button class="modal__close_one modal_close_btn mr-2" data-micromodal-close
                    aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
            <button id="modal-submit" class="create-folder-btn modal__btn modal_save_btn">
              {{__('crm.create_folder')}}
            </button>
          </footer>
        </form>
      </div>
    </div>
  </div>

  <div class="modal micromodal-slide" id="modal-edit-folder-name" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-edit-folder-name-title">
        <header class="modal__header">
          <h2 class="modal__title">
            {{__('crm.update_name')}}
          </h2>
          <button class="modal__close modal__close_one" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <form id="form-edit-folder-name" action="{{ route(locale() . '.rename-file-or-folder') }}" method="post">
          @csrf
          <main class="modal__content" id="modal-edit-folder-name">
            <div class="form-field">
              <input type="hidden" name="type">
              <input type="hidden" name="id">
              <input type="hidden" name="is_favorit">
              <input class="form-input" type="text" name="name">
            </div>
          </main>
          <footer class="modal__footer d-flex justify-content-end">
            <button class="modal__close_one modal_close_btn mr-2" data-micromodal-close
                    aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
            <button id="modal-submit" onclick="" class="create-folder-btn modal__btn modal_save_btn">
              {{__('customer.objects.save')}}
            </button>
          </footer>
        </form>
      </div>
    </div>
  </div>

  <div class="modal micromodal-slide" id="modal-upload-files" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-1-title" style="overflow-x: hidden;">
        <header class="modal__header">
          <h2 class="modal__title" id="modal-upload-files-title">
            {{__('crm.add_file')}}
          </h2>
          <button class="modal__close modal__close_one" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <main class="modal__content" id="modal-upload-files-container">
          <form id="form-upload" action="{{ route(locale() . '.upload-files') }}" method="post" enctype="multipart/form-data">
            @csrf
            <select id="crm-documentation-upload-files-choose-folder" class="select2" name="entity_id">
              <option value="0">{{__('crm.select_folder')}}</option>
              @foreach($folders as $folder)
                <option value="{{ $folder->id }}">{{ $folder->name }}</option>
                @foreach($folder->children as $child)
                  <option value="{{ $child->id }}">{{ $folder->name }} -> {{ $child->name }}</option>
                @endforeach
              @endforeach
            </select>

            <div class="mt-2 upload-line flex-column">
              <input id="file-upload" class="file-input" type="file" name="uploaded_files[]" multiple/>

              <div class="d-none" id="flie-upload-block">
                <div class="">{{ __('police.upload_photo.choose_photos') }}</div>
                <label for="file-upload" class="custom-file-upload">
                  {{ __('police.upload_photo.btn_load') }}
                </label>
              </div>

              <div class="d-none drug-n-drop-container mb-3 text-center" id="drug-n-drop">
                <label for="file-upload" class="drug-n-drop-inner-block">
                  <img src="/assets/images/heroicons/outline/document-arrow-up.svg" alt="" class="heroicon">
                  <span class="box__dragndrop">{{__('police.upload_photo.file_upload_text.part_1')}} {{__('police.upload_photo.file_upload_text.part_2')}}</span>
                </label>
              </div>
            </div>

            <div class="list-of-choosen-photos d-none" id="list-of-choosen-photos" style="background: white">
            </div>

          </form>
        </main>

        <footer class="modal__footer d-flex justify-content-end">
          <button class="modal__close_one modal_close_btn mr-2" id="close-files-modal" data-micromodal-close
                  aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
          <button id="btn-form-upload" form="form-upload" class="add-file-to-folder-js modal__btn modal_save_btn">
            {{__('customer.objects.save')}}
          </button>
        </footer>
      </div>
    </div>
  </div>

  <div class="modal micromodal-slide" id="modal-remove-files" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-1-title" style="overflow-x: hidden;">
        <header class="modal__header">
          <h2 class="modal__title" id="modal-remove-files-title">
            {{__('crm.remove_file')}}
          </h2>
          <button class="modal__close modal__close_one" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <main class="modal__content" id="modal-remove-files">
          <div class="text-center">{{__('crm.are_you_sure_you_want_to_delete_the_file')}} <strong>"<span id="removed-file-name"></span>"</strong>?</div>
        </main>
        <footer class="modal__footer d-flex justify-content-center">
          <button class="modal__btn modal__close_one modal_close_btn mr-2" data-micromodal-close
                  aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
          <button type="submit" id="modal-remove-file-btn" onclick=""
                  class="delete-status modal__btn modal_save_btn" value="Save new status">{{__('crm.remove')}}</button>
        </footer>
      </div>
    </div>
  </div>

  @push('scripts')
    <script>

      $(function () {
        $("#postnr_utd_adress").mask("999 99?999999999", {placeholder: " "});
      });

      function setModalDisabledOnSubmit(modalId, isMakeDisabled = true) {
        const modal = document.getElementById(modalId)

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

      $("#table-sort").tablesorter({
        selectorHeaders: 'thead th.sortable'
      });

      $('#form-tags-listing').select2({
        tags: true,
        height: '100%'
      });

      let historyArray = @json($histories);

      function sortByType(type) {
        renderResult(historyArray.filter(el => el.action == type.value));
      }

      function sortByName(name) {
        renderResult(historyArray.filter(el => el.user == name.value));
      }

      $('#contact-select').on('change', historySearch);

      function historySearch() {
        const contactName = $('#contact-select').val();
        const searchString = $('.search-in-history').val();

        renderResult(contactName || searchString ? historyArray.filter((item) => {
          let matchedByContact = null;
          let matchedBySearchString = null;

          if (contactName) {
            matchedByContact = item.contact_name === contactName;
          }

          if (searchString) {
            const regex = new RegExp(searchString, "i");

            const originalState = item.original_state ?? '';
            const changesState = item.changes_state ?? '';

            matchedBySearchString = (originalState.search(regex) !== -1)
              || (changesState.search(regex) !== -1);
          }

          return (matchedByContact === null || matchedByContact)
            && (matchedBySearchString === null || matchedBySearchString);
        }) : historyArray);
      }

      let searchInHistoryTimeout = null;

      $('.search-in-history').on('keyup', function (e) {
        if (searchInHistoryTimeout) {
          clearTimeout(searchInHistoryTimeout);
        }

        searchInHistoryTimeout = setTimeout(() => {
          historySearch();
        }, 500);
      });

      function reset() {
        renderResult(historyArray);
      }

      function renderResult(result) {
        let html = '';
        let mobileHtml = '';
        result.forEach(item => {
          if (item.action == '{{\App\Http\Controllers\CRM\CallListController::ACTION_UPDATE}}') {
            var state = `<span style="background-color: indianred; color: #fff; padding: 3px; border-radius: 4px;">${item.original_state ?? ''}</span>  ändra till  <span style="background-color: rgba(38, 194, 129, .9); color: #fff; padding: 3px; border-radius: 4px;"> ${item.changes_state ?? ''}</span>`;
          } else if (item.action == '{{\App\Http\Controllers\CRM\CallListController::ACTION_REMOVE}}') {
            var state = `<span style="background-color: indianred; color: #fff; padding: 3px; border-radius: 4px;">${item.original_state ?? ''}</span>`
          } else {
            var state = `<span style="background-color: rgba(38, 194, 129, .9); color: #fff; padding: 3px; border-radius: 4px;"> ${item.changes_state ?? ''}</span>`
          }
          html += `
          <tr>
            <td>${moment(item.created_at).format('YYYY-MM-DD hh:mm:ss') || '-'}</td>
            <td>${item.user}</td>
            <td>${item.action}</td>
          <td>
            ${item.comment}: ${state}
          </td>
            <td>
            ${item.contact_name}
          </td>
          </tr>`
        })
        $('.sorted-tbody').html(html);

        result.forEach(item => {
          if (item.action == '{{\App\Http\Controllers\CRM\CallListController::ACTION_UPDATE}}') {
            var state = `<span style="background-color: indianred; color: #fff; padding: 3px; border-radius: 4px;">${item.original_state ?? ''}</span>  ändra till  <span style="background-color: rgba(38, 194, 129, .9); color: #fff; padding: 3px; border-radius: 4px;"> ${item.changes_state ?? ''}</span>`;
          } else if (item.action == '{{\App\Http\Controllers\CRM\CallListController::ACTION_REMOVE}}') {
            var state = `<span style="background-color: indianred; color: #fff; padding: 3px; border-radius: 4px;">${item.original_state ?? ''}</span>`
          } else {
            var state = `<span style="background-color: rgba(38, 194, 129, .9); color: #fff; padding: 3px; border-radius: 4px;"> ${item.changes_state ?? ''}</span>`
          }
          mobileHtml += `
            <div class="record-item d-lg-none">
            <div class="d-flex flex-wrap">
              <div class="col-lg-1 col-md-4 mt-2 mb-2">
                <div class="record-title">{{__('crm.type')}}</div>
                <div class="crm-table-mobile-record-text">
                 ${item.action}
            </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 mt-2 mb-2">
              <div class="record-title">{{__('crm.action_date')}}</div>
              <div class="crm-table-mobile-record-text"> ${moment(item.created_at).format('YYYY-MM-DD hh:mm:ss') || '-'} </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 mt-2 mb-2">
              <div class="record-title">{{__('crm.user')}}</div>
              <div class="crm-table-mobile-record-text"> ${item.user} </div>
            </div>
            <div class="col-lg-1 mt-2 mb-2">
              <div class="record-title">{{__('crm.description')}}</div>
              <div class="crm-table-mobile-record-text">
                  ${item.comment}: ${state}
              </div>
            </div>
            </div>
             <div class="col-lg-1 mt-2 mb-2">
              <div class="record-title">{{__('crm.description')}}</div>
              <div class="crm-table-mobile-record-text">
                  ${item.contact_name}
              </div>
            </div>
            </div>
          </div>`
        })

        $('.mobile-history').html(mobileHtml);
      }


      function setCompanyId(id) {
        localStorage.setItem('isBackToCompanyPage', id)
      }

      const showTab = (hash) => {
        if (hash == '') {
          location.hash = 'general_info'
          hash = location.hash
        }

        const arrOfSimbols = hash.split('')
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

        let buttonText;
        switch (tabName) {
          case 'general_info':
            buttonText = "{{__('crm.information')}}";
            break;
          case 'files':
            buttonText = "{{__('crm.files')}}";
            break;
          case 'access_rights':
            buttonText = "{{__('crm.access_rights')}}";
            break;
          case 'contacts':
            buttonText = "{{__('crm.contacts')}}";
            break;
          case 'history':
            buttonText = "{{__('crm.history')}}";
            break;
        }

        $('.actions_dropdown div.w-100').text(buttonText);
      }


      // только для страницы company info
      if (location.hash.includes('tab_')) {
        location.hash = 'contacts'
      }

      showTab(location.hash)

      const tabs = document.querySelectorAll('a[data-show-tab]')
      tabs.forEach(tab => {
        tab.addEventListener('click', () => {
          showTab(tab.getAttribute('href'))
        })
      })

      let fields = document.querySelectorAll('.field__file');
      Array.prototype.forEach.call(fields, function (input) {
        let label = input.nextElementSibling,
          labelVal = label.querySelector('.field__file-fake').innerText;

        input.addEventListener('change', function (e) {
          if (this.files.length > 0)
            label.querySelector('.field__file-fake').innerText = this.value;
          else
            label.querySelector('.field__file-fake').innerText = labelVal;
        });
      });

      // изменить
      const accessRightsRadioBtns = () => {

        $('.is_primary').on('click', function () {
          let userId = $(this).val();
          let companyId = $('.company_id').val();

          $.ajax({
            type: 'POST',
            url: "{{ route(locale().'.primary-seller')}}",
            data: {
              _token: "{{ csrf_token() }}",
              company_id: companyId,
              seller_id: userId
            },
            success: function (data) {
              $(`.is_primary[value="${userId}"]`).prop('checked', true)
            }
          })
        });
      }

      accessRightsRadioBtns()

      $('#form_add_new_comment').on('submit', (e) => {
        e.preventDefault()
        setModalDisabledOnSubmit('modal-add-new-comment')
        let companyId = $('.company_id').val();
        let comment = $('#company-comment').val();
        var selectedOption = $('#modal-add-new-comment .status-list').val();
        $.ajax({
          type: 'POST',
          url: "{{ route(locale().'.change-company-status')}}",
          data: {
            _token: "{{ csrf_token() }}",
            id: companyId,
            comment_status: comment,
            entity: 'company',
            status_id: selectedOption,
          },
          success: function (data) {
            // desktop
            $('#table-comments-desktop').append(`
              <tr data-comment-id="${data.id}">
                <td>${data.created_at}</td>
                <td>${data.user_name}</td>
                <td></td>
                <td>${comment || '-'}</td>
                <td width="45" class="action-icon" data-micromodal-toggle="modal-change-comment">
                  <img src="/assets/images/pencil_icon.svg" alt="" class="heroicon">
                </td>
                <td width="45" class="action-icon" data-micromodal-toggle="modal-remove-comment">
                  <img src="/assets/images/delete_icon.svg" alt="" class="heroicon">
                </td>
              </tr>
            `)

            // mobile
            $('#table-comments-mobile').append(`
              <div class="record-item d-sm-none" data-comment-id="${data.id}">
                <div class="d-flex flex-wrap">
                  <div class="col-sm-5 mt-2 mb-2">
                    <div class="record-title">{{__('crm.date')}}</div>
                    <div class="crm-table-mobile-record-text">${data.created_at}</div>
                  </div>

                  <div class="col-sm-5 mt-2 mb-2">
                    <div class="record-title">{{__('crm.user')}}</div>
                    <div class="crm-table-mobile-record-text">${data.user_name}</div>
                  </div>

                  <div class="col-sm-5 mt-2 mb-2">
                    <div class="record-title">{{__('crm.status')}}</div>
                    <div class="crm-table-mobile-record-text"></div>
                  </div>

                  <div class="col-sm-5 mt-2 mb-2">
                    <div class="record-title">{{__('crm.comment')}}</div>
                    <div class="crm-table-mobile-record-text">${comment || '-'}</div>
                  </div>

                  <div class="col-sm-5 mt-2 mb-2">
                    <div class="record-title">{{__('crm.action_crud')}}</div>
                    <div class="d-flex mt-2">
                      <img
                        src="/assets/images/pencil_icon.svg"
                        class="mr-3"
                        data-micromodal-toggle="modal-change-comment"
                        alt=""
                      >

                      <img
                        src="/assets/images/delete_icon.svg"
                        data-micromodal-toggle="modal-remove-comment"
                        alt=""
                      >
                    </div>
                  </div>
                </div>
              </div>
            `)

            setModalDisabledOnSubmit('modal-add-new-comment', false)
            loadAddNewCommentModalComments(document.getElementById('addNewCommentCommentsBlock'));
            modalHendler()

            document.getElementById('form_add_new_comment').reset()
          },
          error: function (err) {
            setModalDisabledOnSubmit('modal-add-new-comment', false)
          }
        })
      })

      $('#form-comment-change').on('submit', (e) => {
        e.preventDefault()
        let commentId = $('#form-comment-change').find('.comment_id').val();
        let comment = $('#form-comment-change #comment').val();
        let companyId = $('#form-comment-change').find('.company_id').val();

        $.ajax({
          type: 'POST',
          url: "{{ route(locale().'.edit-comment')}}",
          data: {
            _token: "{{ csrf_token() }}",
            comment_id: commentId,
            comment: comment,
            company_id: companyId,
          },
          success: function (data) {
            // desktop
            const tr = document.querySelector(`tr[data-comment-id="${commentId}"]`)
            tr.querySelectorAll('td')[3].innerText = comment

            // mobile
            const recordItem = document.querySelector(`div.record-item[data-comment-id="${commentId}"]`)
            recordItem.querySelectorAll('div.col-sm-5.mt-2.mb-2')[3]
              .querySelector('div.crm-table-mobile-record-text').innerText = comment

            MicroModal.close('modal-change-comment')
          }
        })
      })

      $('#form-status-delete').on('submit', (e) => {
        e.preventDefault()
        let companyId = $('.company_id').val();
        let commentId = $('#deleted-comment-id').val();
        $.ajax({
          type: 'POST',
          url: "{{ route(locale().'.remove-comment')}}",
          data: {
            _token: "{{ csrf_token() }}",
            company_id: companyId,
            comment_id: commentId,
          },
          success: function (data) {
            document.querySelectorAll(`[data-comment-id="${commentId}"]`)
              .forEach(item => {
                item.remove()
              })

            MicroModal.close('modal-remove-comment')
          }
        })
      })

      $('#form-file-delete').on('submit', (e) => {
        e.preventDefault()
        setModalDisabledOnSubmit('modal-remove-file')
        const form = document.getElementById('form-file-delete')
        let requestUrl = form.getAttribute('action')
        $.ajax({
          type: 'GET',
          url: requestUrl,
          success: function (data) {

            requestUrl = requestUrl.split('/')
            const fileId = requestUrl[requestUrl.length - 2]
            document.querySelectorAll(`[data-file-id="${fileId}"]`)
              .forEach(item => {
                item.remove()
              })

            setModalDisabledOnSubmit('modal-remove-file', false)
            MicroModal.close('modal-remove-file')
          },
          error: function (err) {
            setModalDisabledOnSubmit('modal-remove-file', false)
          }
        })
      })

      MicroModal.init({
        onClose: modal => {
          const form = modal.querySelector('form')
          form.reset()
        }
      })

      const getCommentIdAndCommentText = (event) => {
        let id = null,
          comment = null

        if (window.innerWidth > 575) {
          const tableRow = event.target.closest('tr')
          id = tableRow.dataset.commentId
          comment = tableRow.querySelectorAll('td')[3].innerText
        } else {
          const recordItem = event.target.closest('div[data-comment-id]')
          id = recordItem.dataset.commentId
          comment = recordItem.querySelectorAll('div.col-sm-5.mt-2.mb-2')[3]
            .querySelector('div.crm-table-mobile-record-text').innerText
        }

        return {id, comment}
      }

      const commentTodoSettings = {
        csrf: '{{ csrf_token() }}',
        text: {
          commentAdded: '{{ trans('customer.comment_created') }}',
          todoCreated: '{{ trans('crm.todo_created') }}',
          todoUpdated: '{{ trans('crm.todo_updated') }}',
        }
      };

      const contactCommentTodoComponent = new CommentTodoComponent(
        '#commentTodoComponent',
        commentTodoSettings
      );

      const companyCommentTodoComponent = new CommentTodoComponent(
        '#companyCommentTodoComponent',
        {
          ...commentTodoSettings,
          entity: {
            type: 'company',
            id: {{ $company->id }},
          }
        }
      );

      const modalHendler = () => {
        const modalCustomSelector = 'data-micromodal-toggle';
        document.querySelectorAll('[' + modalCustomSelector + ']').forEach((element) => {
          element.addEventListener('click', (event) => {
            event.preventDefault();
            const modalCustomId = event.target.closest('[' + modalCustomSelector + ']').getAttribute(modalCustomSelector);
            const modal = document.getElementById(modalCustomId)

            if (modalCustomId === 'modal-change-comment') {
              const {id, comment} = getCommentIdAndCommentText(event)

              modal.querySelector('input[type="hidden"][name="comment_id"]').value = id
              modal.querySelector('input.form-input').value = comment === '-' ? '' : comment
            } else if (modalCustomId === 'modal-remove-comment') {
              const {id, comment} = getCommentIdAndCommentText(event)

              modal.querySelector('input[type="hidden"][name="comment_id"]').value = id
              modal.querySelector('#name-of-the-deleted-status').innerText = comment
            } else if (modalCustomId === 'modal-remove-file') {
              const form = modal.querySelector('form')
              form.setAttribute(
                'action',
                event.target.dataset.link
              )

              if (window.innerWidth > 575) {
                const tableRow = event.target.closest('tr')
                document.getElementById('name-of-the-deleted-file').innerText = tableRow.querySelector('a').innerText
              } else {
                const recordItem = event.target.closest('.record-item.d-sm-none')
                const nameOfFile = recordItem.querySelector('.col-sm-5.mt-2.mb-2')
                  .querySelector('.crm-table-mobile-record-text')
                  .innerText
                document.getElementById('name-of-the-deleted-file').innerText = nameOfFile
              }

            } else if (modalCustomId === 'modal-contact-to-do') {
              const contactId = Number(event.target.closest('span[data-contact-id]').dataset.contactId);

              contactCommentTodoComponent.setEntity({
                type: 'contact',
                id: contactId,
              });
            } else if (modalCustomId === 'modal-contact-comment') {
              $('#' + modalCustomId).find('[name="contact_id"]').val(event.target.closest('[data-contact-id]').dataset.contactId)
              window.location.hash = 'tab_1'

              document.getElementById('tab_2_btn').classList.add('d-none')

              // const tabs = modal.querySelectorAll('.crm-modal-tabs-item')
              // const modalBatton = modal.querySelector("#tab_2_btn")
              //
              // modalBatton.classList.add('d-none')
              //
              // for (let i = 0; i < tabs.length; i++) {
              //   tabs[i].addEventListener('click', (e) => {
              //     const curTab = tabs[i].dataset.id
              //
              //     if (curTab == '2') {
              //       modalBatton.classList.remove('d-none')
              //     } else {
              //       modalBatton.classList.add('d-none')
              //     }
              //   })
              // }

              const lastSetStatusesLoader = document.getElementById('last-set-statuses-loader')
              const lastSetStatusesBlock = document.getElementById('last-set-statuses-block')

              lastSetStatusesLoader.classList.remove('d-none')
              lastSetStatusesBlock.classList.add('d-none')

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
                    let secondInicials = typeof names[1] != 'undefined' ? names[1][0] + names[1][1] + '.' : '';
                    let inicials = firstInicials + '. ' + secondInicials;

                    let contactId = $('[name="contact_id"]').val()

                    let contactIdFromForms = $('#modal-contact-to-do').data('modal-contact-to-do_customer_id');
                    let contact = contactId == 0 ? contactIdFromForms : contactId
                    let data = JSON.stringify({
                      contact_id: contact,
                      comment_id: item.id,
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
                  document.getElementById('last-set-statuses-block').innerHTML = statusesAndCommentsInnerHtml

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
            } else if (modalCustomId === 'modal-remove-contact') {

              const form = document.getElementById('form-contact-delete'),
                href = event.target.dataset.href

              let contactName = null,
                dataId = null,
                dataContactId = null

              if (window.innerWidth >= 768) {
                // desktop
                const tr = event.target.closest('tr[data-id][data-contact-id]')
                contactName = tr.querySelector('a[href]').innerText,
                  dataId = tr.dataset.id,
                  dataContactId = tr.dataset.contactId
              } else {
                // mobile
                const recordItem = event.target.closest('div.record-item[data-id][data-contact-id]')
                contactName = recordItem.querySelector('div.crm-table-mobile-record-text > a').innerText,
                  dataId = recordItem.dataset.id,
                  dataContactId = recordItem.dataset.contactId
              }

              form.setAttribute('action', href)
              form.dataset.formId = dataId
              form.dataset.formContactId = dataContactId
              document.getElementById('name-of-the-deleted-contact').innerText = contactName
            } else if (modalCustomId === 'modal-remove-access-rights') {
              const form = document.getElementById('form-remove-access-rights'),
                spanName = document.getElementById('name-of-the-deleted-access-rights')

              let sellerId = null,
                companyId = $('.company_id').val(),
                sellerName = null

              if (window.innerWidth >= 576) {
                // desktop
                const td = event.target.closest('td[data-micromodal-toggle="modal-remove-access-rights"]')
                sellerId = td.dataset.userId

                sellerName = event.target.closest(`tr.user-${sellerId}`).querySelector('td').innerText
              } else {
                // mobile
                sellerId = event.target.dataset.userId
                sellerName = event.target.closest(`div.record-item.user-${sellerId}`).querySelector('.crm-table-mobile-record-text').innerText
              }

              form.querySelector('input[name="company_id"]').value = companyId
              form.querySelector('input[name="seller_id"]').value = sellerId
              spanName.innerText = sellerName
            } else {
              // если id не соответствует не одному из условий
              return
            }

            MicroModal.show(modalCustomId, {
              disableScroll: true,
              awaitCloseAnimation: true,
              onClose: (modal) => {
                if (modal.id === 'modal-add-new-status') {
                  document.getElementById("form-status-create").reset();
                } else if (modal.id == 'modal-contact-comment') {
                  window.location.hash = 'contacts'
                  document.getElementById('form_add_new_comment-to-user').reset()
                }
              }
            });
          });
        });
      }

      $('#form-remove-access-rights').on('submit', function (e) {
        e.preventDefault()
        setModalDisabledOnSubmit('modal-remove-access-rights')

        const userId = e.target.querySelector('input[name="seller_id"]').value,
          companyId = e.target.querySelector('input[name="company_id"]').value,
          url = e.target.getAttribute('action')

        $.ajax({
          type: 'POST',
          url: url,
          data: {
            _token: "{{ csrf_token() }}",
            company_id: companyId,
            seller_id: userId
          },
          success: function (data) {
            $('.user-' + userId).remove();

            setModalDisabledOnSubmit('modal-remove-access-rights', false)
            MicroModal.close('modal-remove-access-rights')
          },
          error: function (err) {
            setModalDisabledOnSubmit('modal-remove-access-rights', false)
          }
        })
      })

      $('#form_add_new_comment-to-user').on('submit', function (e) {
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
            setModalDisabledOnSubmit('modal-contact-comment', false)
            MicroModal.close('modal-contact-comment')
          },
          error: function (err) {
            setModalDisabledOnSubmit('modal-contact-comment', false)
          }
        });
      });


      $('#form-contact-delete').on('submit', function (e) {
        e.preventDefault();

        setModalDisabledOnSubmit('modal-remove-contact')

        $.ajax({
          url: e.target.getAttribute('action'),
          success: function (data) {
            loadCompanyContacts();

            setModalDisabledOnSubmit('modal-remove-contact', false)
            MicroModal.close('modal-remove-contact')
          },
          error: function (err) {
            setModalDisabledOnSubmit('modal-remove-contact', false)
          }
        });
      });

      const changeModalHandler = () => {
        const modalId = 'modal-change-contact'
        const changeIcons = document.querySelectorAll(`[data-micromodal-toggle="${modalId}"]`)
        const modal = document.getElementById('modal-change-contact')
        const inputContactId = modal.querySelector('[name="primary_id"]')
        const inputContactMainId = modal.querySelector('[name="main_id"]')
        const inputName = modal.querySelector('[name="name"]')
        const inputPhoneNumber = modal.querySelector('[name="phone_number"]')
        const inputEmail = modal.querySelector('[name="email"]')
        const inputType = modal.querySelector('[name="type"]')

        @if($isCustomer)
        /*const checkboxHasAccount = modal.querySelector('[name="has_account"]');
        const checkboxStoreAdmin = modal.querySelector('[name="store_admin"]');*/
        const selectUserRole = modal.querySelector('[name="user_role"]')
        @endif

        changeIcons.forEach(icon => {
          icon.addEventListener('click', e => {
            let contactData = $(icon).data('contact');

            let name = null,
              phone = null,
              email = null,
              contactId = null,
              hasAccount = null,
              contactType = null,
              storeAdmin = null,
              primaryCId = null


            name = contactData.name;
            email = contactData.email;
            phone = contactData.phone_number;
            contactId = contactData.id;
            hasAccount = contactData.has_account;
            storeAdmin = contactData.store_admin;
            contactType = contactData.type;
            primaryCId = contactData.primary_id


            inputName.value = name
            inputPhoneNumber.value = phone
            inputEmail.value = email
            inputContactId.value = primaryCId
            inputContactMainId.value = contactId
            inputType.value = contactType
            @if($isCustomer)
            /*hasAccount ? checkboxHasAccount.setAttribute('checked', 'checked') : checkboxHasAccount.removeAttribute('checked')
            storeAdmin ? checkboxStoreAdmin.setAttribute('checked', 'checked') : checkboxStoreAdmin.removeAttribute('checked');*/
            selectUserRole.value = hasAccount ? (storeAdmin ? 'admin' : 'user') : 'no_account';
            if (hasAccount && contactData.account_type == 1) {
              selectUserRole.value = 'buyer_role';
            }
            @endif

            const editTypeValue = contactData.type;
            const customSelectType = $('#form-change-contact .custom-select[data-box="type"]');
            const selectedLiType = customSelectType.find(`li input#${editTypeValue}`).closest('li');
            selectedLiType.addClass('selected').siblings().removeClass('selected');
            selectedLiType.addClass('active').siblings().removeClass('active');
            customSelectType.find('input[type="radio"]').prop('checked', false);
            customSelectType.find(`input#${editTypeValue}`).prop('checked', true);
            customSelectType.find('.selected-option').text($(`label[for="${editTypeValue}"]`).first().text());

            const editUserRoleValue = selectUserRole.value;
            const customSelectUserRole = $('#form-change-contact .custom-select[data-box="user_role"]');
            const selectedLiUserRole = customSelectUserRole.find(`li input#${editUserRoleValue}`).closest('li');
            selectedLiUserRole.addClass('selected').siblings().removeClass('selected');
            selectedLiUserRole.addClass('active').siblings().removeClass('active');
            customSelectUserRole.find('input[type="radio"]').prop('checked', false);
            customSelectUserRole.find(`input#${editUserRoleValue}`).prop('checked', true);
            customSelectUserRole.find('.selected-option').text($(`label[for="${editUserRoleValue}"]`).first().text());

            MicroModal.show(modalId)
          })
        })
      }

      changeModalHandler()

      modalHendler()


      $('#form-change-contact').on('submit', function (e) {
        e.preventDefault()
        const url = this.getAttribute('action')

        setModalDisabledOnSubmit('modal-change-contact')

        const _token = "{{ csrf_token() }}"
        const company_id = this.querySelector('[name="company_id"]').value
        const primary_id = this.querySelector('[name="primary_id"]').value
        const main_id = this.querySelector('[name="main_id"]').value
        const name = this.querySelector('[name="name"]').value
        const phone_number = this.querySelector('[name="phone_number"]').value
        const email = this.querySelector('[name="email"]').value
        const type = $(e.target).find(".custom-select[data-box='type'] li.active input").val();
        @if($isCustomer)
        /*let has_account = this.querySelector('[name="has_account"]').checked ? 1 : 0;
        let store_admin = this.querySelector('[name="store_admin"]').checked ? 1 : 0;*/
        let user_role = $('#form-change-contact').find(".custom-select[data-box='user_role'] li.active input").val();
        let has_account = 0;
        let store_admin = 0;
        if (user_role === 'admin') {
          has_account = 1;
          store_admin = 1;
        } else if (user_role === 'user') {
          has_account = 1;
        } else if (user_role === 'buyer_role') {
          has_account = 1;
        }
        let send_invitation = 0;
        if (this.querySelector('[name="send_invitation"]')) {
          send_invitation = this.querySelector('[name="send_invitation"]').checked ? 1 : 0;
          this.querySelector('[name="send_invitation"]').checked = false;
        }
        @endif

        $.ajax({
          type: 'POST',
          url: url,
          data: {
            _token,
            company_id,
            primary_id,
            name,
            phone_number,
            email,
            type,
            @if($isCustomer)
              has_account,
              store_admin,
              send_invitation,
            @endif
              user_role
          },
          error: function (jqXHR) {
            let errors = JSON.parse(jqXHR.responseText).errors;
            if (errors.email !== undefined) {
              $('input[name=email]').addClass('border-danger')
            }
            if (errors.name !== undefined) {
              $('input[name=name]').addClass('border-danger')
            }
            if (errors.phone_number !== undefined) {
              $('input[name=phone_number]').addClass('border-danger')
            }
            setModalDisabledOnSubmit('modal-change-contact', false)
          },
          success: function (data) {
            loadCompanyContacts();
            setModalDisabledOnSubmit('modal-change-contact', false)

            MicroModal.close('modal-change-contact')
          }
        })
      })

      $('#arrow-back').on('click', e => {
        const prevPage = document.referrer,
          curPage = document.location

        const callList = "{{route(locale() . '.call-list')}}",
          inProgress = "{{route(locale() . '.in-progress')}}",
          inCustomer = "{{route(locale() . '.in-customer')}}"

        if ('' == prevPage || new URL(prevPage).hostname !== new URL(curPage).hostname) {
          location.href = callList
        } else if (new URL(prevPage).pathname == new URL(inProgress).pathname) {
          location.href = inProgress
        } else if (new URL(prevPage).pathname == new URL(inCustomer).pathname) {
          location.href = inCustomer
        } else {
          location.href = callList
        }

      })

      $('#form_add_new_contact').on('submit', (e) => {
        e.preventDefault()

        setModalDisabledOnSubmit('modal-add-new-contact')

        $('#form_add_new_contact input[name=email]').removeClass('border-danger');
        $('#form_add_new_contact input[name=phone_number]').removeClass('border-danger');
        $('#form_add_new_contact input[name=name]').removeClass('border-danger');

        let companyId = $('#form_add_new_contact input[name=company_id]').val();
        let name = $('#form_add_new_contact input[name=name]').val();
        let phone_number = $('#form_add_new_contact input[name=phone_number]').val();
        let email = $('#form_add_new_contact input[name=email]').val();
        let contactType = $(".custom-select[data-box='type'] li.active input").val();

        @if($isCustomer)
        /*let has_account = $('#form_add_new_contact input[name=has_account]').is(':checked') ? 1 : 0;
        let store_admin = $('#form_add_new_contact input[name=store_admin]').is(':checked') ? 1 : 0;*/
        let user_role = $(".custom-select[data-box='user_role'] li.active input").val();
        let has_account = 0;
        let store_admin = 0;
        if (user_role === 'admin') {
          has_account = 1;
          store_admin = 1;
        } else if (user_role === 'user') {
          has_account = 1;
        } else if (user_role === 'buyer_role') {
          has_account = 1;
        }
        @endif
        $.ajax({
          type: 'POST',
          url: "{{ route(locale().'.add-new-contact')}}",
          data: {
            _token: "{{ csrf_token() }}",
            company_id: companyId,
            name: name,
            phone_number: phone_number,
            email: email,
            type: contactType,
            user_role: user_role,
            @if($isCustomer)
            has_account: has_account,
            store_admin: store_admin
            @endif
          },
          error: function (jqXHR) {
            let errors = JSON.parse(jqXHR.responseText).errors;
            if (errors.email !== undefined) {
              $('#form_add_new_contact input[name=email]').addClass('border-danger')
            }
            if (errors.name !== undefined) {
              $('#form_add_new_contact input[name=name]').addClass('border-danger')
            }
            if (errors.phone_number !== undefined) {
              $('#form_add_new_contact input[name=phone_number]').addClass('border-danger')
            }
            setModalDisabledOnSubmit('modal-add-new-contact', false)
          },
          success: function (data) {

            $('#form_add_new_contact input[name=name]').val("");
            $('#form_add_new_contact input[name=phone_number]').val("");
            $('#form_add_new_contact input[name=email]').val("");
            $('#form_add_new_contact select[name=type]').val(0);

            loadCompanyContacts();

            setModalDisabledOnSubmit('modal-add-new-contact', false)

            MicroModal.close('modal-add-new-contact')
          }
        })
      })

      jQuery(document).ready(function($) {
        $('#add_seller').on('change', function() {
          let selectedOption = $(this).find('option:selected');

          if (selectedOption.index() === 0) {
            selectedOption.addClass('placeholder-select');
          } else {
            selectedOption.removeClass('placeholder-select');
          }
        });
      });

      $('#form_add_new_seller').on('submit', (e) => {
        $('#form_add_new_seller select[name=add_seller]').removeClass('border-danger');
        let userId = $('#add_seller').val()
        let companyId = $('.company_id').val()
        let userName = $('#add_seller option:selected').text()
        let makePrimary = $('#make_primary').prop('checked');

        $.ajax({
          type: 'POST',
          url: "{{ route(locale().'.attach-seller')}}",
          data: {
            _token: "{{ csrf_token() }}",
            company_id: companyId,
            seller_id: userId,
            seller_name: userName,
          },
          error: function (jqXHR) {
            $('#add_seller').val('')
            setModalDisabledOnSubmit('modal-add-new-seller', false)
          },
          success: function (data) {
            setModalDisabledOnSubmit('modal-add-new-seller', false)

            $("#add_seller").removeClass("disabled-block");
            if (data) {

              const desktop = `
                <tr class="user-${userId}">
                  <td>${userName}</td>
                  <td>
                    <input class="is_primary" autocomplete="off" name="is_primary_d" type="radio" value="${userId}">
                  </td>
                  <td>
                    <td
                      width="45"
                      class="action-icon delete"
                      data-micromodal-toggle="modal-remove-access-rights"
                      data-user-id="${userId}"
                      data-user-name="${userName}"
                    >
                      <img src="/assets/images/heroicons/outline/trash.svg" alt="${userName}" class="heroicon">
                    </td>
                  </td>
                </tr>`

              $('.company-table').append(desktop);
              if(makePrimary) {
                $.ajax({
                  type: 'POST',
                  url: "{{ route(locale().'.primary-seller')}}",
                  data: {
                    _token: "{{ csrf_token() }}",
                    company_id: companyId,
                    seller_id: userId
                  },
                  success: function (data) {
                    $(`.is_primary[value="${userId}"]`).prop('checked', true)
                    $('#make_primary').prop('checked', false);
                  }
                })
              }
              accessRightsRadioBtns()
              modalHendler()
            }
            $('#add_seller').val('')

            MicroModal.close('modal-add-new-seller')
          }
        })
        e.preventDefault()

        setModalDisabledOnSubmit('modal-add-new-seller')
      })

      MicroModal.init({
        onClose: modal => {
          if (modal.id == 'modal-add-new-contact') {
            $('#form_add_new_contact input[name=email]').removeClass('border-danger')
            $('#form_add_new_contact input[name=name]').removeClass('border-danger')
            $('#form_add_new_contact input[name=phone_number]').removeClass('border-danger')
            document.getElementById('form_add_new_contact').reset();
            $('#form_add_new_contact').find('li').removeClass('active');
          }
        }
      })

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

      const renderContactAppearence = (contact) => {
        const desktop = `
          <tr data-id="${contact.company.id}" data-contact-id="${contact.id}">
            <td>
              @if($isAssigned)
        <a onclick="setCompanyId(${contact.company.id})" href="${'/crm/get-contact/' + contact.id}">${contact.name}</a>
              @else
        ${contact.name}
              @endif
        </td>
        <td>${contact.email}</td>
            <td>${contact.phone_number}</td>
            <td>${contact.type}</td>
            @if($isCustomer)
        <td data-value="${contact.has_account == 1 ? 'yes' : 'no'}">${contact.has_account == 1 ? '{{__('police.yes')}}' : '{{__('police.no')}}'}</td>
              <td data-value="${contact.store_admin == 1 ? 'yes' : 'no'}">${contact.store_admin == 1 ? '{{__('police.yes')}}' : '{{__('police.no')}}'}</td>
            @endif
        @if($isAssigned)
        <td class="status">
          <span class="mr-3" data-micromodal-toggle="modal-contact-comment">
            <img src="/assets/images/heroicons/solid/chat-bubble-left-right.svg" class="heroicon" alt="">
          </span>
          <span class="mr-3" data-micromodal-toggle="modal-change-contact">
            <img src="/assets/images/pencil_icon.svg" alt="" class="heroicon">
          </span>
          <span>
            <img src="/assets/images/delete_icon.svg" alt="" class="heroicon" data-href="${contact.remove_url}" data-micromodal-toggle="modal-remove-contact">
                </span>
              </td>
            @endif
        </tr>`

        const mobile = `
          <div class="record-item d-md-none" data-id="${contact.company.id}" data-contact-id="${contact.id}">
            <div class="d-flex flex-wrap" data-id="${contact.id}">
              <div class="col-sm-5 mt-2 mb-2">
                <div class="record-title">{{__('crm.name')}}</div>
                <div class="crm-table-mobile-record-text">
                  @if($isAssigned)
        <a onclick="setCompanyId(${contact.company.id})" href="${'/crm/get-contact/' + contact.id}">${contact.name}</a>
                  @else
        ${contact.name}
                  @endif
        </div>
      </div>
      <div class="col-sm-5 mt-2 mb-2">
        <div class="record-title">{{__('crm.email')}}</div>
                <div class="crm-table-mobile-record-text">${contact.email}</div>
              </div>
              <div class="col-sm-5 mt-2 mb-2">
                <div class="record-title">{{__('crm.phone')}}</div>
                <div class="crm-table-mobile-record-text">${contact.phone_number}</div>
              </div>
                  <div class="col-sm-5 mt-2 mb-2">
                <div class="record-title">{{__('crm.contact_type')}}</div>
                <div class="crm-table-mobile-record-text">${contact.type}</div>
              </div>
              @if($isCustomer)
        <div class="col-sm-5 mt-2 mb-2">
          <div class="record-title">{{__('crm.has_account')}}</div>
                  <div data-value="${contact.has_account == 1 ? 'yes' : 'no'}" class="crm-table-mobile-record-text">${contact.has_account == 1 ? '{{__('police.yes')}}' : '{{__('police.no')}}'}</div>
                </div>
                <div class="col-sm-5 mt-2 mb-2">
                  <div class="record-title">{{__('crm.store_admin')}}</div>
                  <div data-value="${contact.store_admin == 1 ? 'yes' : 'no'}" class="crm-table-mobile-record-text">${contact.store_admin == 1 ? '{{__('police.yes')}}' : '{{__('police.no')}}'}</div>
                </div>
              @endif
        @if($isAssigned)
        <div class="col-sm-5 mt-2 mb-2">
          <div class="record-title">{{__('crm.action_crud')}}</div>
                  <div class="crm-table-mobile-record-text">
                    <span class="mr-3" data-micromodal-toggle="modal-contact-comment">
                      <img src="/assets/images/heroicons/solid/chat-bubble-left-right.svg" class="heroicon" alt="">
                    </span>
                    <span class="mr-3" data-micromodal-toggle="modal-change-contact">
                      <img src="/assets/images/pencil_icon.svg" alt="" class="heroicon">
                    </span>
                    <span>
                      <img src="/assets/images/delete_icon.svg" alt="" class="heroicon" data-href="${contact.remove_url}" data-micromodal-toggle="modal-remove-contact">
                    </span>
                  </div>
                </div>
              @endif
        </div>
      </div>`

        $('#crm-desktop-table-contacts tbody').append(desktop)
        $('#crm-mobile-table-contacts').append(mobile)


      }

      document.getElementById('general-info-tab-main-company-info-form').addEventListener('submit', e => {
        e.target.querySelector('input[type="submit"]').classList.add('disabled-block')
      })

      const prepareContactCommentModal = () => {
        const modal = document.getElementById('modal-contact-comment')
        const tabs = modal.querySelectorAll('.crm-modal-tabs-item')
        const modalBatton = modal.querySelector("#tab_2_btn")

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
      }

      const setContactIdToData = (contactId) => {
        $('.todo-contact-id-js').data('contact-id', contactId)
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

      function hideHistorik(id) {
        if (id == 1) {
          document.getElementById('create-or-update-todo').style.display = 'none'
          document.getElementById('contact-to-do_tab_1').style.display = 'block'
        } else {
          document.getElementById('create-or-update-todo').style.display = 'block'
          document.getElementById('contact-to-do_tab_1').style.display = 'none'
        }
      }

      prepareContactCommentModal()

      const fetchContactCommentsCrm = (data) => {
        $('.comment-block').remove()
        const lastSetStatusesLoader = $('#contact-to-do-loader');
        const lastSetStatusesBlock = $('#contact-to-do-block');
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
        if (data !== null) {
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
                let secondInicials = typeof names[1] != 'undefined' ? names[1][0] + names[1][1] + '.' : '';
                let inicials = firstInicials + '. ' + secondInicials;
                //contacts comments
                let contactId = $('[name="contact_id"]').val()

                let contactIdFromForms = $('#modal-contact-to-do').data('modal-contact-to-do_customer_id');
                let contact = contactId == 0 ? contactIdFromForms : contactId
                let data = JSON.stringify({
                  contact_id: contact,
                  comment_id: item.id,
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

              if (data.length == 0) {
                $('.hidden-todo').slideToggle("slow");
              }

              $('#contact-to-do-block').find(".editor").jinplace({
                submitFunction: function (opts, value) {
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

              $('#contact-to-do-block').find('.delete-comment').on('click', function () {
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
          setTimeout(function () {
            $('.comment-block').addClass('d-none')
          }, 100)
        }
      }

      $('#show-hidden-todo').on('click', function () {
        $('.hidden-todo').slideToggle("slow");
        // Alternative animation for example
      });

      const addNewCommentModalCommentsBlock = document.getElementById('addNewCommentCommentsBlock');

      fillAddNewCommentModalComments(addNewCommentModalCommentsBlock, {!! $company->comments->toJson() !!});

      function fillAddNewCommentModalComments(containerEl, data) {
        let commentsBlockHtml = '';

        data.forEach(function (item) {
          let names = item.user_name.split(' ');
          let firstInicials = names[0][0] + names[0][1];
          let secondInicials = typeof names[1] != 'undefined' ? names[1][0] + names[1][1] + '.' : '';
          let inicials = firstInicials + '. ' + secondInicials;

          let commentTextHtml = '';

          const editData = JSON.stringify({
            company_id: item.pivot.company_id,
            comment_id: item.id,
          });

          if (item.comment && item.comment.length > 30) {
            commentTextHtml = `
              <div>
                <div class="editor comment-block-ellipsis" data-length="${item.comment.length}" data-type="text" data-attribute='${editData}' data-url="{{ route(locale().'.edit-comment')}}">
                  ${item.comment}
                </div>
                <div class="step-active" data-show-comment-block-ellipsis="" style="cursor: pointer;">Visa mer</div>
              </div>
            `
          } else {
            commentTextHtml = `
              <div class="editor" data-type="text" data-length="${item.comment?.length ?? 0}" data-attribute='${editData}' data-url="{{ route(locale().'.edit-comment')}}">
                ${item.comment || '-'}
              </div>
            `;
          }

          commentsBlockHtml += `
            <div class="pt-2">
              <div class="row">
                <div class="col-sm-5 comment-block">${commentTextHtml}</div>
                <div class="col-sm-5">${inicials} ${moment(item.updated_at).format('DD-MM-YY') || '-'}</div>
                <img class="delete-comment" data-comment-id="${item.id}" src="/assets/images/delete_icon.svg" alt="delete">
              </div>
            </div>
          `
        });

        $(containerEl).html(commentsBlockHtml);

        $('[data-show-comment-block-ellipsis]').on('click', e => {
          const textblock = e.target.previousElementSibling
          if (textblock.classList.contains('comment-block-ellipsis')) {
            textblock.classList.remove('comment-block-ellipsis')
            e.target.innerText = 'Dölj'
          } else {
            textblock.classList.add('comment-block-ellipsis')
            e.target.innerText = 'Visa mer'
          }
        });

        $('#addNewCommentCommentsBlock').find(".editor").jinplace({
          submitFunction: function (opts, value) {
            $.ajax(opts.url, {
              type: "post",
              data: {
                ...JSON.parse(opts.attribute),
                comment: value
              },
              dataType: 'text',
            }).done(function () {
              loadAddNewCommentModalComments(addNewCommentModalCommentsBlock);
            });
          },
        });

        $('.delete-comment').click(function (e) {
          setLoaderHtml(addNewCommentModalCommentsBlock);

          $.ajax({
            type: 'POST',
            url: "{{ route(locale().'.remove-comment')}}",
            data: {
              _token: "{{ csrf_token() }}",
              company_id: {{ $company->id }},
              comment_id: e.target.dataset.commentId,
            }
          }).done(function () {
            loadAddNewCommentModalComments(addNewCommentModalCommentsBlock);
          });
        })
      }

      function loadAddNewCommentModalComments(containerEl) {
        setLoaderHtml(containerEl);

        $.ajax({
          url: '{{ route(locale() . '.get-company-comments', ['company' => $company]) }}',
          type: 'GET',
          success: function (data) {
            fillAddNewCommentModalComments(containerEl, data.data);
          },
        });
      }

      $('#add-tags-listing-form').on('submit', function (e) {
        e.preventDefault();
        let companyId = $('#add-tags-listing-form [name=company_id]').val();
        let data = {
          tags: $('#form-tags-listing').val(),
          _token: "{{ csrf_token() }}",
        };
        $.ajax({
          url: '{{ route(locale() . '.insert-tags-list') }}/' + companyId,
          type: 'POST',
          data: data,
          success: function (response) {

            for (let id in response.added_tags) {
              console.log(id);
              console.log(response.added_tags[id])
              $('.company-tags-container').append("<div class='company-tag-single mr-4 mb-2 tag-" + response.added_tags[id].id + "'>" + response.added_tags[id].name  +
                '<a href="#" data-tag-id="' + response.added_tags[id].id + '" data-company-id="' + companyId + '" class="remove-tag-item">' +
                '<img src="/assets/images/delete_icon.svg" alt="Isac Aiderfors">' +
                '</a>' +
            '</div>');
            }
            $('#form-tags-listing').select2("val", "");
          },
        });
      })

      $('body').on('click', '.remove-tag-item', function() {
        let tagId = $(this).data('tagId')
        let companyId = $(this).data('companyId');
        let data = {
          _token: "{{ csrf_token() }}",
        }
        $.ajax({
          url: '{{ route(locale() . '.delete-tags-relation') }}/' + companyId + '/' + tagId,
          type: 'POST',
          data: data,
          success: function (response) {
            $('.company-tag-single.tag-' + tagId).remove();
          },
        });
      })

      function setLoaderHtml(el) {
        $(el).html(`<div class="text-center">
          <div class="lds-ellipsis dark"><div></div><div></div><div></div><div></div></div>
        </div>`);
      }

      $('#companyTodoDataTabs a')
        .on('click', function (e) {
          e.preventDefault();

          if (this.classList.contains('active')) {
            closeBsTab(this);
          } else {
            $(this).tab('show');
          }
        });

      function closeBsTab(tabElement) {
        const tabId = $(tabElement).prop('hash');
        const tab = document.querySelector(tabId);

        $(tabElement).trigger('hide.bs.tab');
        tabElement.classList.remove('active');
        tab.classList.remove('active', 'show');
        $(tabElement).trigger('hidden.bs.tab');
      }

      fillAddNewCommentModalTodos(
        {!! \App\Http\Resources\TodoResource::collection($company->todos()->with('type')->get())->toJson() !!},
        document.getElementById('addNewCommentCompanyTodoList')
      );

      /** @deprecated */
      function fillAddNewCommentModalTodos(data, el) {
        /*let todoListHtml = '';

        data.forEach(function (item) {
          todoListHtml += `
            <div class="todo-item mt-3">
              <p class="mb-0">${item.header}</p>
              <small class="text-secondary">${item.type.name}, ${item.task_date_start}</small>
            </div>
          `
        });

        el.innerHTML = todoListHtml;*/
      }

      function loadCompanyTodos(el) {
        setLoaderHtml(el);

        $.ajax({
          'type': 'GET',
          'url': '{{ route(locale() . '.get-company-todos', ['company' => $company]) }}',
          success: function (data) {
            fillAddNewCommentModalTodos(data.data, el);
          }
        })
      }

      $('#create-or-update-todo').on('submitted', function () {
        if (location.hash === '#history') {
          loadCompanyTodos(document.getElementById('addNewCommentCompanyTodoList'));
        }
      });

      $('#contact-select').select2();

      function loadCompanyContacts() {
        $.ajax({
          'type': 'GET',
          'url': '{{ route(locale() . '.get-company-contacts', ['id' => $company->id]) }}',
          success: function (data) {
            $('#contacts-pool').html(data);
            modalHendler();
            changeModalHandler();
          }
        })
      }

      loadCompanyContacts();

      jQuery(document).ready(function($) {
        $('body').on('click', '.dropdown-actions', function(e) {
          e.stopPropagation();
          const dropdownList = $(this).find('.dropdown-actions-list');
          $('.dropdown-actions-list').not(dropdownList).removeClass('open');
          dropdownList.toggleClass('open');
        });

        $(document).on('click', function(e) {
          const target = $(e.target);
          if (!target.closest('.dropdown-actions').length) {
            $('.dropdown-actions-list').removeClass('open');
          }
        });
      });
      jQuery(document).ready(function($) {
        $('body').on('click', '.crm-primary-contact', function() {
          let $currentContact = $(this);
          let $currentToggle = $currentContact.closest('td').find('.crm-primary-toggle');

          let $content = $currentContact.find('.crm-primary-contact-content');

          $currentToggle.toggleClass('open');
          $currentContact.toggleClass('rotate-up');

          if ($currentToggle.hasClass('open')) {
            $content.css('visibility', 'hidden');
          } else {
            $content.css('visibility', 'visible');
          }
        });
      });
      function toggleFolderAndChildren(folderId, open) {
        $(`.folder-files[data-folder-id="${folderId}"]`).toggleClass('d-table-row', open);
        const nestedFolders = $(`.open-folder[data-parent-folder-id="${folderId}"]`);
        nestedFolders.toggleClass('d-table-row', open);

        nestedFolders.each(function() {
          const childFolderId = $(this).data('folder-id');
          const childOpenFolderImg = $(this).find('.is-open-folder');
          const isChildFolderRotated = childOpenFolderImg.hasClass('rotate-img');

          if (!open && isChildFolderRotated) {
            childOpenFolderImg.removeClass('rotate-img');
            toggleFolderAndChildren(childFolderId, false);
          }
        });
      }
      $('#crm-desktop-table > tbody').on('click', '.open-folder', function() {
        const folderId = $(this).data('folder-id');
        const isOpenFolderImg = $(this).find('.is-open-folder');
        const isFolderRotated = isOpenFolderImg.hasClass('rotate-img');

        if (isFolderRotated) {
          toggleFolderAndChildren(folderId, false);
          isOpenFolderImg.removeClass('rotate-img');
        } else {
          toggleFolderAndChildren(folderId, true);
          isOpenFolderImg.addClass('rotate-img');
        }
      });
      function setModalDisabledOnSubmit(modalId, isMakeDisabled = true) {
        const modal = document.getElementById(modalId)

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

      MicroModal.init({
        disableScroll: true, // [6]
        disableFocus: false, // [7]
        onClose: modal => {
          if (modal.id == 'modal-create-folder') {
            document.getElementById('modal-form').reset()
            document.getElementById('folder-name').classList.remove('border-danger')
          } else if (modal.id == 'modal-upload-files') {
            document.getElementById('form-upload').reset()
            document.getElementById('list-of-choosen-photos').innerHTML = ''

            document.getElementById('drug-n-drop').style.border = 'none'
            document.querySelector('[aria-labelledby="select2-crm-documentation-upload-files-choose-folder-container"]').style.border = '1px solid #ecf0f1'


            $("#crm-documentation-upload-files-choose-folder")
              .val($("#crm-documentation-upload-files-choose-folder option:first").val())
              .trigger('change')

            // console.log($('#crm-documentation-upload-files-choose-folder').val())

          }
        }
      })

      $('#close-files-modal').click(function(e) {
        e.preventDefault();
        e.stopPropagation();

        MicroModal.close('modal-upload-files');
      })
      $('#modal-upload-files-opening').click(function (e) {
        e.preventDefault();
        e.stopPropagation();
        MicroModal.show('modal-upload-files')
      })
      $('#modal-create-folder [data-micromodal-close]').click(function (e) {
        e.preventDefault();
        e.stopPropagation();
        MicroModal.close('modal-create-folder')
      })
      $('#modal-edit-folder-name [data-micromodal-close]').click(function (e) {
        e.preventDefault();
        e.stopPropagation();
        MicroModal.close('modal-edit-folder-name')
      })
      $('#modal-remove-files [data-micromodal-close]').click(function (e) {
        e.preventDefault();
        e.stopPropagation();
        MicroModal.close('modal-remove-files')
      })

      const iconHandler = () => {
        $('.remove-file').click(function() {
          const type = $(this).data('type')
          let id = $(this).data('id')

          document.getElementById('modal-remove-file-btn').dataset.type = type
          document.getElementById('modal-remove-file-btn').dataset.id = id

          document.getElementById('removed-file-name').innerText =
            $(this).closest('[data-name]').data('name');

          MicroModal.show('modal-remove-files')
        });

        $('.edit-file-name ').on('click', e => {
          $("#modal-edit-folder-name input[name=id]").val(e.target.dataset.id);
          $("#modal-edit-folder-name input[name=type]").val(e.target.dataset.type);
          $("#modal-edit-folder-name input[name=is_favorit]").val(e.target.dataset.favorit);
          let filename = e.target.dataset.name;
          if (e.target.dataset.type === 'file') {
            filename = filename.split('.').slice(0, -1).join('.');
          }

          $("#modal-edit-folder-name input[name=name]").val(filename);

          MicroModal.show('modal-edit-folder-name')
        })
      }

      iconHandler()

      $('#modal-remove-file-btn').on('click', e => {

        setModalDisabledOnSubmit('modal-remove-files')

        const type = e.target.dataset.type,
          id = e.target.dataset.id

        let data = {
          _token: '{{ csrf_token() }}',
          folder_ids: type === 'folder' ? {0: id} : {},
          files: type === 'file' ? {0: id} : {}
        };
        function removeFolderOptions(folderId) {
          $('#crm-documentation-create-folder').find(`option[value="${folderId}"]`).remove();
          $('#crm-documentation-upload-files-choose-folder').find(`option[value="${folderId}"]`).remove();

          $('body').find(`tr[data-folder-id="${folderId}"]`).remove();
          $('body').find(`tr[data-parent-folder-id="${folderId}"]`).each(function() {
            const childFolderId = $(this).data('folder-id');
            if (childFolderId) {
              removeFolderOptions(childFolderId);
            }
          });
        }
        axios.post('{{ route(locale() . '.delete-files') }}', data)
          .then((response) => {
            if (type === 'folder') {
              removeFolderOptions(id);
            } else {
              $('body').find(`.remove-file[data-id="${id}"][data-type="${type}"]`).closest('tr').remove();
            }
            setModalDisabledOnSubmit('modal-remove-files', false);
            MicroModal.close('modal-remove-files');
          })
          .catch(err => {
            setModalDisabledOnSubmit('modal-remove-files', false)
          })
      })

      $('#form-edit-folder-name').on('submit', e => {
        e.preventDefault()
        setModalDisabledOnSubmit('modal-edit-folder-name')
        $("#modal-edit-folder-name input[name=name]").removeClass('has-error')
        const url = e.target.getAttribute('action'),
          data = {
            _token: '{{ csrf_token() }}',
            id: $("#modal-edit-folder-name input[name=id]").val(),
            type: $("#modal-edit-folder-name input[name=type]").val(),
            name: $("#modal-edit-folder-name input[name=name]").val(),
            is_favorit: $("#modal-edit-folder-name input[name=is_favorit]").val(),
          }

        axios.post(url, data)
          .then((response) => {
            const element = document.querySelector(`span[data-name="${$("#modal-edit-folder-name input[name=id]").val()}"]`);

            if (element) {
              const newName = $("#modal-edit-folder-name input[name=name]").val();
              const fileType = $("#modal-edit-folder-name input[name=type]").val();

              if (fileType === 'file') {
                const currentName = element.innerText;
                const fileExtension = currentName.split('.').pop();

                const newFileName = newName.endsWith(fileExtension) ? newName : `${newName}.${fileExtension}`;
                element.innerText = newFileName;
              } else {
                element.innerText = newName;
              }
            }
            setModalDisabledOnSubmit('modal-edit-folder-name', false);
            MicroModal.close('modal-edit-folder-name');
          })
          .catch(err => {
            console.log(err);
            $("#modal-edit-folder-name input[name=name]").addClass('has-error');
            setModalDisabledOnSubmit('modal-edit-folder-name', false);
          });
      })

      let oldUploadFiles = null;

      const removeFile = (upload, index) => {
        const arrFiles = upload.files
        upload.type = ''
        upload.type = 'file'

        const newFileList = new DataTransfer()
        for (let i = 0; i < arrFiles.length; i++) {
          if (i !== index) {
            newFileList.items.add(arrFiles[i])
          }
        }
        upload.files = newFileList.files
        oldUploadFiles = upload.files;
      }

      const fillChoosenPhotoList = () => {
        const list = document.getElementById('list-of-choosen-photos')
        const upload = document.getElementById('file-upload')

        if (upload.files.length == 0) {
          list.classList.add('d-none')
          return
        }
        list.classList.remove('d-none')
        list.innerHTML = ''

        for(let i = 0; i < upload.files.length; ++i) {
          let div = document.createElement('div');

          const cross = document.createElement('div')
          cross.className = 'align-items-center'
          cross.innerHTML = '<img src="/assets/images/heroicons/outline/trash-red.svg" class="heroicon link" alt="">'
          cross.addEventListener('click', () => {
            removeFile(upload, i)
            fillChoosenPhotoList()
          })

          const fileSize = upload.files[i].size / 1024;
          const fileExtension = upload.files[i].type.split('/').pop();
          div.className = 'd-flex justify-content-between align-items-center'
          div.innerHTML = `<div class="d-flex flex-row mb-2">
                <img src="/assets/images/heroicons/outline/${fileExtension === 'pdf' ? 'pdf' : 'doc'}.svg" class="heroicon link" alt="" style="width: 32px">
                <div class="uploaded-file">
                <span class="uploaded-file-name">${upload.files[i].name}</span>
                <span class="uploaded-file-description">${fileExtension}<span/>
                <span class="uploaded-file-description">${fileSize.toFixed(2)}MB<span/>
              </div>
            </div>`
          div.append(cross)

          list.append(div)
        }
      }

      (function() {

        const upload = document.getElementById('file-upload')
        if (upload) {
          upload.addEventListener('input', () => {
            if (oldUploadFiles) {
              upload.files = mergeFileLists(upload.files, oldUploadFiles);
            }

            oldUploadFiles = upload.files;

            fillChoosenPhotoList()
          })

          // проверка поддержки браузера
          const isAdvancedUpload = function() {
            var div = document.createElement('div');
            return (('draggable' in div) || ('ondragstart' in div && 'ondrop' in div)) && 'FormData' in window && 'FileReader' in window;
          }();

          if (isAdvancedUpload) {
            document.getElementById('drug-n-drop').classList.remove('d-none')
            let droppedFiles = false;

            const $form = $('#drug-n-drop')
            $form.on('drag dragstart dragend dragover dragenter dragleave drop', function(e) {
              e.preventDefault();
              e.stopPropagation();
            })
              .on('dragover dragenter', function() {
                $form.addClass('is-dragover');
              })
              .on('dragleave dragend drop', function() {
                $form.removeClass('is-dragover');
              })
              .on('drop', function(e) {
                droppedFiles = e.originalEvent.dataTransfer.files;
                const upload = document.getElementById('file-upload');

                upload.files = mergeFileLists(upload.files, droppedFiles);
                oldUploadFiles = upload.files;

                fillChoosenPhotoList();
              });

          } else {
            document.getElementById('flie-upload-block').classList.remove('d-none')
            document.getElementById('flie-upload-block').classList.add('d-flex')
          }
        }
      }());

      const createFolderHandler = (event) => {
        event.preventDefault();
        setModalDisabledOnSubmit('modal-create-folder')

        let data = {
          _token: '{{ csrf_token() }}',
          parent_id: document.getElementById('crm-documentation-create-folder').value,
          company_id: {{ $company->id }},
          name: document.getElementById('folder-name').value
        };
        axios.post('{{ route(locale() . '.createFolder') }}', data).then((response) => {
          const { id, name, user, userName, parent_id } = response.data;
          const isFavorite = 0;

          const isNested = parent_id !== null;
          let isFolderOpen = false;
          if (isNested) {
            let parentFolderRow = document.querySelector(`[data-folder-id="${parent_id}"]`);
            isFolderOpen = parentFolderRow.querySelector('.is-open-folder.rotate-img') !== null;
          }

          let newRowHtml = `
        <tr data-folder-id="${id}" class="open-folder" ${isNested && !isFolderOpen ? 'style="display: none"' : ''} ${isNested ? `data-parent-folder-id="${parent_id}"` : ''}>
            <td ${isNested ? 'class="pl-4"' : ''}>
                <img src="/assets/images/heroicons/solid/open-folder.svg" alt="" class="heroicon">
                <span class="folder-name">${name}</span>
                <img src="/assets/images/heroicons/solid/arrow-down-filled.svg" alt="" class="heroicon is-open-folder">
            </td>
            <td style="padding-left: 15px">${userName}</td>
            <td width="45" class="action-icon text-right"></td>
            <td class="text-center">
                <img src="/assets/images/heroicons/outline/pencil-square.svg" class="heroicon edit-file-name mr-1" alt=""
                    data-id="${id}"
                    data-type="folder"
                    data-favorit="${isFavorite}"
                    data-name="${name}"
                >
                <img
                    src="/assets/images/heroicons/outline/heart-files.svg"
                    class="heroicon mr-1 is-favorite"
                    alt=""
                    data-id="${id}"
                    data-type="folder"
                    data-favorit="${isFavorite}"
                    data-name="${name}"
                >
                <img src="/assets/images/heroicons/outline/trash.svg" class="heroicon remove-file" alt="" data-id="${id}" data-name="${name}" data-type="folder">
            </td>
        </tr>
    `;

          if (data.parent_id == '0') {
            let parent = document.querySelector('#crm-desktop-table > tbody');
            parent.insertAdjacentHTML('beforeend', newRowHtml);
          } else {
            let parent = document.querySelector('[data-folder-id="' + data.parent_id + '"]');
            if (parent) {
              let nextSibling = parent.nextElementSibling;
              while (nextSibling && (nextSibling.classList.contains('open-folder') || nextSibling.classList.contains('d-table-row'))) {
                nextSibling = nextSibling.nextElementSibling;
              }
              if (nextSibling) {
                nextSibling.insertAdjacentHTML('beforebegin', newRowHtml);
              } else {
                let parentElement = document.querySelector('#crm-desktop-table > tbody');
                parentElement.insertAdjacentHTML('beforeend', newRowHtml);
              }
            }
          }

          iconHandler()

          let optionText = ''

          if (response.data.parent_id) {
            const id = response.data.parent_id,
              option = document.querySelector(`#crm-documentation-upload-files-choose-folder option[value="${id}"]`)

            optionText = `${option.innerHTML} -> ${response.data.name}`
          } else {
            optionText = response.data.name
            $('#crm-documentation-create-folder').append(new Option(response.data.name, response.data.id, false, false)).trigger('change');
          }

          $('#crm-documentation-upload-files-choose-folder').append(new Option(optionText, response.data.id, false, false)).trigger('change')

          setModalDisabledOnSubmit('modal-create-folder', false)
          MicroModal.close('modal-create-folder')
          updateTheadVisibility();
        }).catch(() => {
          setModalDisabledOnSubmit('modal-create-folder', false)
          document.getElementById('folder-name').classList.add('border-danger')
        })
      };

      const addFilesToFolderHandler = (event) => {
        event.preventDefault();
        const formData = new FormData(document.getElementById('form-upload'));

        const selectFolder = $('#crm-documentation-upload-files-choose-folder'),
          fileUpload = $('#file-upload');

        selectFolder.on('change', () => {
          $('[aria-labelledby="select2-crm-documentation-upload-files-choose-folder-container"]').removeClass('danger-border');
        });

        fileUpload.on('change', () => {
          $('#drug-n-drop').removeClass('danger-border');
        });

        let isValid = true;

        if (selectFolder.val() == 0) {
          $('[aria-labelledby="select2-crm-documentation-upload-files-choose-folder-container"]').addClass('danger-border');
          isValid = false;
        }

        if (fileUpload.val() == '') {
          $('#drug-n-drop').addClass('danger-border');
          isValid = false;
        }

        if (isValid) {
          setModalDisabledOnSubmit('modal-upload-files');

          axios.post('{{ route(locale() . '.ajax-upload-files') }}', formData)
            .then((response) => {
              let folderId = document.getElementById('crm-documentation-upload-files-choose-folder').value
              let newFiles = response.data.original;

              if (folderId != 0) {
                let html = '';
                let targetFolder = document.querySelector(`[data-folder-id="${folderId}"].open-folder`);
                let isFolderOpen = targetFolder && targetFolder.querySelector('.is-open-folder.rotate-img');
                let displayStyle = isFolderOpen ? ' d-table-row' : '';


                newFiles.forEach(function (file, index) {
                  html += `
                  <tr class="folder-files${displayStyle}" data-folder-id="${folderId}" style="display: none">
                    <td class="pl-4">
                      <a href="${file.download_url}" download">
                        <img src="/assets/images/heroicons/outline/doc.svg" alt="" class="heroicon">
                        <span data-name="${file.id}">${file.file_name}</span>
                      </a>
                    </td>
                    <td style="padding-left: 15px">${file.user_name}</td>
                    <td>${getDateFormatJs(response.data.original[index].created_at)}</td>
                    <td class="text-center">
                      <img src="/assets/images/heroicons/outline/pencil-square.svg" class="heroicon edit-file-name mr-1" alt=""
                        data-id="${file.id}"
                        data-type="file"
                        data-favorit="${file.is_favorit}"
                        data-name="${file.file_name}"
                      >
                      <img src="/assets/images/heroicons/outline/heart-files.svg" class="heroicon mr-1 is-favorite" alt=""
                            data-id="${file.id}"
                            data-type="file"
                            data-favorit="${file.is_favorit}"
                            data-name="${file.file_name}"
                     >
                      <img src="/assets/images/heroicons/outline/trash.svg" class="heroicon remove-file" alt="" data-id="${file.id}" data-name="${file.file_name}" data-type="file">
                    </td>
                  </tr>`;
                });

                if (folderId !== '0') {
                  const targetFolder = document.querySelector(`[data-folder-id="${folderId}"].open-folder`);

                  if (targetFolder) {
                    let nextElement = targetFolder.nextElementSibling;

                    while (nextElement && !nextElement.classList.contains('open-folder')) {
                      nextElement = nextElement.nextElementSibling;
                    }

                    if (nextElement) {
                      nextElement.insertAdjacentHTML('beforebegin', html);
                    } else {
                      const parentElement = document.querySelector('#crm-desktop-table > tbody');
                      parentElement.insertAdjacentHTML('beforeend', html);
                    }
                  }
                }
              }

                iconHandler()

              setModalDisabledOnSubmit('modal-upload-files', false)

              MicroModal.close('modal-upload-files')

              document.getElementById('form-upload').reset()

              $("#crm-documentation-upload-files-choose-folder").val($("#crm-documentation-upload-files-choose-folder option:first").val());
              $(".blitz-notifs .col-12").empty().append('<div class="message is-success">{{ __('crm.file_uploaded') }}</div>');
              const listOfChoosenPhotos = document.getElementById('list-of-choosen-photos')
              $('body').css('overflow', '');
              listOfChoosenPhotos.innerHTML = ''
              listOfChoosenPhotos.classList.add('d-none')
            })
            .catch(err => {
              setModalDisabledOnSubmit('modal-upload-files', false)
              $('body').css('overflow', '');
            });
        }
      };

      document.querySelector('.create-folder-btn').addEventListener('click',  createFolderHandler);
      document.querySelector('.add-file-to-folder-js').addEventListener('click',  addFilesToFolderHandler);

      function getDateFormatJs(dataTime){
        const currentTime = new Date(dataTime);
        return currentTime.getDate() + '.' + (currentTime.getMonth()+1) + '.' + currentTime.getFullYear()
      }

      const mergeFileLists = (firstList, secondList) => {
        const fileDataTransfer = new DataTransfer();

        for (let i = 0; i < firstList.length; i++) {
          fileDataTransfer.items.add(firstList.item(i));
        }

        for (let i = 0; i < secondList.length; i++) {
          fileDataTransfer.items.add(secondList.item(i));
        }

        return fileDataTransfer.files;
      }

      $(document).ready(function() {
        jQuery('body').on('click', '.is-favorite', function (e) {
          const fileId = $(this).data('id');
          const fileType = $(this).data('type');
          const fileName = $(this).data('name');
          const fileFavorit = $(this).data('favorit');

          const fileNameWithoutExtension = fileType === 'file' ? fileName.split('.').slice(0, -1).join('.') : fileName;
          const newFileFavorit = fileFavorit === 0 ? 1 : 0;

          const elements = document.querySelectorAll(`[data-id="${fileId}"][data-type="${fileType}"][data-name*="${fileNameWithoutExtension}"]`);
          const elementsArray = Array.from(elements);

          elementsArray.forEach(function(element) {
            $(element).data('favorit', newFileFavorit);
          });

          const clickedElement = elementsArray.find(function(element) {
            return $(element).hasClass('is-favorite');
          });

          if (clickedElement) {
            if (newFileFavorit === 1) {
              $(clickedElement).attr('src', '/assets/images/heroicons/outline/heart-active-files.svg');
            } else {
              $(clickedElement).attr('src', '/assets/images/heroicons/outline/heart-files.svg');
            }
          }

          $.ajax({
            type: 'POST',
            url: "{{ route(locale().'.rename-file-or-folder')}}",
            data: {
              _token: '{{ csrf_token() }}',
              id: fileId,
              type: fileType,
              name: fileNameWithoutExtension,
              is_favorit: newFileFavorit,
            },
            error: function(err) {
              console.error('Error:', err);
            }
          });
        });
      });


      $(document).ready(function() {
        $('#toggle-favorites').on('click', function() {
          let showFavorites = $(this).data('show-favorites') === "true";

          if(showFavorites) {
            $(this).find('img').attr('src', '/assets/images/heroicons/outline/heart-files.svg');
          } else {
            $(this).find('img').attr('src', '/assets/images/heroicons/outline/heart-active-files.svg');
          }

          if(showFavorites) {
            $('.open-folder, .folder-files').removeClass('files-filter');
            $(this).data('show-favorites', "false");
          } else {
            $('.open-folder').each(function() {
              const folderId = $(this).data('folder-id');
              const isFolderFavorite = $(this).find('.is-favorite').data('favorit') == 1;
              const hasFavoriteFiles = $(`.folder-files[data-folder-id="${folderId}"] .is-favorite[data-favorit="1"]`).length > 0;
              const childFolders = $(`tr[data-parent-folder-id="${folderId}"]`);

              let hasChildFolderFavoriteFiles = false;

              childFolders.each(function() {
                const childFolderId = $(this).data('folder-id');

                if ($(`.folder-files[data-folder-id="${childFolderId}"] .is-favorite[data-favorit="1"]`).length > 0) {
                  hasChildFolderFavoriteFiles = true;
                  return false;
                }
              });

              if (!isFolderFavorite && !hasFavoriteFiles && !hasChildFolderFavoriteFiles) {
                $(this).addClass('files-filter');
              } else {
                $(this).removeClass('files-filter');
              }
            });

            $('.folder-files').each(function() {
              const isFileFavorite = $(this).find('.is-favorite').data('favorit') == 1;

              if (!isFileFavorite) {
                $(this).addClass('files-filter');
              }
            });
            $(this).data('show-favorites', "true");
          }
          updateTableVisibility($('.open-folder:not(.files-filter), .folder-files:not(.files-filter)').length !== 0, 'favorites')
        });
      });
      $(document).ready(function() {
        $('#files-search').on('keyup', function() {
          let searchValue = $(this).val().toLowerCase();

          $('.folder-files').each(function() {
            let fileName = $(this).find('span[data-name]').text().toLowerCase();

            if(fileName.indexOf(searchValue) === -1) {
              $(this).addClass('files-filter');
            } else {
              $(this).removeClass('files-filter');
            }
          });
        });
      });

      function updateTheadVisibility() {
        const theadElement = document.getElementById('crm-table-head');
        const tbodyElement = document.querySelector('#crm-desktop-table tbody');

        if (tbodyElement.children.length > 0) {
          theadElement.style.display = "";
        } else {
          theadElement.style.display = "none";
        }
      }
      function updateTableVisibility(shouldShow, type = 'files') {
        $('#crm-desktop-table thead, #crm-desktop-table tbody').toggle(shouldShow);
        $('#empty-content-image').toggleClass('d-none', shouldShow).toggleClass('d-flex', !shouldShow);
        $('.files-search-wrapper').toggleClass('d-none', !shouldShow).toggleClass('d-flex', shouldShow);
        if(type === 'favorites' && $('#crm-desktop-table tbody').children().length !== 0) {
          $('.not-files').text('{{__('crm.no_favorites')}}');
        } else {
          $('.not-files').text('{{__('crm.no_files')}}');
        }
      }
      $(document).ready(function() {
        const tableBody = $('#crm-desktop-table tbody');

        const observer = new MutationObserver(function(mutations) {
          updateTableVisibility($('#crm-desktop-table tbody').children().length !== 0)
        });

        observer.observe(tableBody[0], { childList: true });

        updateTableVisibility($('#crm-desktop-table tbody').children().length !== 0);
      });

      $(document).ready(function() {
        $('.add-custom-type').on('click', function() {
          let companyTypes = @json($companyTypes);
          const priorities = ["high", "medium", "low"];
          let currentPriorityIndex = priorities.findIndex(p => $(".w-100.mt-4." + p + "-group").length === 0);
          let priority = priorities[currentPriorityIndex] || priorities[0];

          let localizedPriority;
          switch(priority) {
            case 'low':
              localizedPriority = '{{ __('crm.low_priority') }}';
              break;
            case 'medium':
              localizedPriority = '{{ __('crm.medium_priority') }}';
              break;
            default:
              localizedPriority = '{{ __('crm.high_priority') }}';
          }

          let existingGroup = $('.w-100.mt-4.' + priorities.join("-group, .w-100.mt-4.") + '-group').first();
          let newGroup = existingGroup.clone();
          newGroup.removeClass(priorities.map(p => p + "-group").join(" ")).addClass(priority + "-group");
          newGroup.find('button[disabled]').removeAttr('disabled');
          newGroup.find('.' + priorities.join('-priority, .') + '-priority').removeClass(priorities.map(p => p + "-priority").join(" ")).addClass(priority + '-priority').text(localizedPriority);
          newGroup.find('.delete-group .heroicon-align-vertical').attr('src', '/assets/images/heroicons/outline/trash-red.svg');
          $(this).before(newGroup);

          newGroup.find('.groupSelect').val('');
          let rabbatSelect = newGroup.find('.rabbatSelect');
          rabbatSelect.empty().append('<option value="0">{{__('crm.without_discount')}}</option>');

          newGroup.find('.groupSelect').on('change', function() {
            let selectedGroupId = $(this).val();
            rabbatSelect.empty();

            let groupData = companyTypes[selectedGroupId];
            if (groupData) {
              rabbatSelect.append('<option value="0">{{__('crm.without_discount')}}</option>');
              groupData['rabbats'].forEach(function(rabbat) {
                rabbatSelect.append('<option value="' + rabbat.id + '">' + rabbat.name + '</option>');
              });
            }
          });
          updateAddButtonVisibility();
          updatePriorityOptions();
          updateSelectOptions();
          updateDeleteButtonState();
        });
      });
      $(document).on('click', '.delete-group', function() {
        $(this).closest('.w-100.mt-4').remove();
        updateAddButtonVisibility();
        updatePriorityOptions();
        reassignPriorities();
        updateSelectOptions();
        updateDeleteButtonState();
      })
      function updateAddButtonVisibility() {
        const groupCount = $('.w-100.mt-4').length;
        if (groupCount >= 4) {
          $('.add-custom-type').hide();
        } else {
          $('.add-custom-type').show();
        }
      }
      $(document).ready(function() {
        $('.edit-info').on('click', function() {
          $('#general-info-tab-main-company-info-form').removeClass('d-none');
          $('.general-info-body.show-info').addClass('d-none');
          updateAddButtonVisibility();
          updatePriorityOptions();
          updateSelectOptions();
          updateDeleteButtonState();
        });

        $('.cancel-edit-info').on('click', function() {
          $('#general-info-tab-main-company-info-form').addClass('d-none');
          $('.general-info-body.show-info').removeClass('d-none');
          updatePriorityOptions();
        });
      });
      const data = @json($companyTypes);
      $('.groupSelect').change(function() {
        const selectedGroupId = $(this).val();
        const rabbatSelect = $(this).closest('.w-100').find('.rabbatSelect');

        rabbatSelect.empty();

        if (selectedGroupId) {
          const rabbats = data[selectedGroupId].rabbats;
          rabbatSelect.append($('<option>', {
            value: 0,
            text: '{{__('crm.without_discount')}}'
          }));
          $.each(rabbats, function(index, rabbat) {
            rabbatSelect.append($('<option>', {
              value: rabbat.id,
              text: rabbat.name
            }));
          });
        }
      });
      function collectFormData() {
        const rabattypes = [];
        const rabattgroups = {};
        const rabattpriorities = {};

        $('.w-100.mt-4').each(function() {
          const groupId = $(this).find('.groupSelect').val();
          if (groupId) {
            const rabattId = $(this).find('.rabbatSelect').val();
            rabattypes.push(groupId);
            rabattgroups[groupId] = rabattId;
            let priorityIndex;
            if ($(this).hasClass('high-group')) {
              priorityIndex = 0;
            } else if ($(this).hasClass('medium-group')) {
              priorityIndex = 1;
            } else if ($(this).hasClass('low-group')) {
              priorityIndex = 2;
            }

            rabattpriorities[groupId] = priorityIndex;
          }
        });

        return {
          rabattypes,
          rabattgroups,
          rabattpriorities,
          ...$('#general-info-tab-main-company-info-form').serializeArray().reduce((obj, item) => {
            obj[item.name] = item.value;
            return obj;
          }, {})
        };
      }

      $('#general-info-tab-main-company-info-form').on('submit', (e) => {
        e.preventDefault();

        const formData = collectFormData();

        $.ajax({
          type: 'POST',
          url: "{{ route(locale().'.edit-company') }}",
          data: formData,
          success: function(data) {
            location.reload();
          },
        });
      });

      $('.general-info-body').on('click', '.select-priority', function() {
        const selectedPriorityText = $(this).find('span').text().trim();

        const priorityMapping = {
          '{{__('crm.high_priority')}}': 'high',
          '{{__('crm.medium_priority')}}': 'medium',
          '{{__('crm.low_priority')}}': 'low'
        };

        const classMapping = {
          'high': 'high-group',
          'medium': 'medium-group',
          'low': 'low-group'
        };

        const priorityClassMapping = {
          'high': 'high-priority',
          'medium': 'medium-priority',
          'low': 'low-priority'
        };

        const selectedPriority = priorityMapping[selectedPriorityText];
        const container = $(this).closest('.w-100.mt-4');
        const priorityElement = container.find('.actions_dropdown div');

        const currentPriorityClass = container.attr('class').match(/(high|medium|low)-group/)[0];
        const currentPriority = currentPriorityClass.split('-')[0];

        const samePriorityElement = $('.general-info-body .w-100.mt-4.' + classMapping[selectedPriority]);
        if (samePriorityElement.length && !samePriorityElement.is(container)) {
          samePriorityElement.removeClass(classMapping[selectedPriority]).addClass(currentPriorityClass);
          samePriorityElement.find('.actions_dropdown div')
            .removeClass(priorityClassMapping[selectedPriority])
            .addClass(priorityClassMapping[currentPriority])
            .text(Object.keys(priorityMapping).find(key => priorityMapping[key] === currentPriority));
        }

        if (selectedPriority) {
          container.removeClass('high-group medium-group low-group').addClass(classMapping[selectedPriority]);
          priorityElement.removeClass('high-priority medium-priority low-priority').addClass(priorityClassMapping[selectedPriority]).text(selectedPriorityText);
        }
      });
      function updatePriorityOptions() {
        const totalBlocks = $('.w-100.mt-4').length - 1;
        $('.select-priority').hide();

        if (totalBlocks >= 1) {
          $('.tooltiptext:contains("{{__('crm.high_priority')}}")').parent().show();
        }

        if (totalBlocks >= 2) {
          $('.tooltiptext:contains("{{__('crm.medium_priority')}}")').parent().show();
        }

        if (totalBlocks >= 3) {
          $('.tooltiptext:contains("{{__('crm.low_priority')}}")').parent().show();
        }
      }
      function reassignPriorities() {
        const groupCount = $('.general-info-body .w-100.mt-4').length;;
        $('.general-info-body .w-100.mt-4').each(function(index) {
          const priorityElement = $(this).find('.actions_dropdown div');

          $(this).removeClass('high-group medium-group low-group');
          priorityElement.removeClass('high-priority medium-priority low-priority');

          if (groupCount === 1 || index === 0) {
            $(this).addClass('high-group');
            priorityElement.addClass('high-priority').text('{{__('crm.high_priority')}}');
          } else if (groupCount === 2 || index === 1) {
            $(this).addClass('medium-group');
            priorityElement.addClass('medium-priority').text('{{__('crm.medium_priority')}}');
          } else if (groupCount === 3 || index === 2) {
            $(this).addClass('low-group');
            priorityElement.addClass('low-priority').text('{{__('crm.low_priority')}}');
          }
        });
      }
      function updateSelectOptions() {
        $('.groupSelect option').show();

        let selectedValues = [];
        $('.groupSelect').each(function() {
          let selectedValue = $(this).val();
          if (selectedValue) {
            selectedValues.push(selectedValue);
          }
        });
        selectedValues.forEach(function(value) {
          $('.groupSelect').find(`option[value=${value}]`).not(`:selected`).hide();
        });
      }
      $(document).ready(function () {
        $(document).on('change', '.groupSelect', function() {
          updateSelectOptions();
        });
        updateSelectOptions();
      });
      function updateDeleteButtonState() {
        const totalGroups = $('.w-100.mt-4').length - 1;
        $('.delete-group').each(function(index, element) {
          const deleteButton = $(element);
          const icon = deleteButton.find('.heroicon-align-vertical');
          if (totalGroups <= 1) {
            deleteButton.attr('disabled', true);
            icon.attr('src', '/assets/images/heroicons/outline/trash-disabled.svg');
          } else {
            deleteButton.removeAttr('disabled');
            icon.attr('src', '/assets/images/heroicons/outline/trash-red.svg');
          }
        });
      }





    </script>

  @endpush
@endsection
