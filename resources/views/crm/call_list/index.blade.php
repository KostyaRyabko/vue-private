@extends('layouts.app')

@section('content')
  <div class="wrapper" >
    <div class="crm-container" data-page="call-list">
      <div class="left-part crm-box">

        <div id="filter-toggle" class="d-lg-none mb-3" style="color: #fff; cursor: pointer;">
          Visa filter <img src="/assets/images/heroicons/outline/chevron-down.svg" class="heroicon" alt="">
        </div>

        <div id="filter">

          <div id="filter-header" class="crm-box-top-part" style="align-items: center;">
            <div id="arrow-back" class="crm-step-back d-none">
              <svg  width="16" height="12" viewBox="0 0 16 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M16 5L3.83 5L7.41 1.41L6 0L0 6L6 12L7.41 10.59L3.83 7L16 7V5Z" fill="#2984D9"/>
              </svg>
            </div>

            <button class="crm-btn btn-show-all info-company w-100" id="show-all-call-lists" onclick="">{{__('crm.show_all_call_lists')}}</button>
            <button class="crm-btn btn-show-all info-company d-none" id="show-all-info-company" data-href="{{route(locale() . '.get-company-id')}}">{{__('crm.show_all_info_company')}}</button>
          </div>

          <div class="static-content">
            <div class="list-item-row-body">
              <button class="crm-btn filter btn-assigned-to-me w-75" data-filter="me">{{__('crm.assigned_to_me')}}</button>
              <button class="crm-btn filter btn-all" data-filter="all">{{__('crm.all')}}</button>
            </div>
              @foreach ($errors->all() as $error)
                <span style="margin-top: 5px; color: #d66969;">{{ $error }}</span>
              <br>
              @endforeach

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
                  <label for="" class="list-title">Telefon</label>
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

            <div class="mt-4">

              <div id="left-part-call-list-toggle" class="list-title mb-2" style="cursor: pointer">
                Dölj alla samtalslistor <img src="/assets/images/heroicons/outline/chevron-down.svg" class="heroicon" alt="">
              </div>

              {{-- All --}}
              <div data-list-assigned-info="all" id="call-lists" style="position: relative;">
                <table style="width: 100%; border-collapse: separate; border-spacing: 0px 10px;">
                  <tbody>
                    @foreach($callList as $list)
                      <tr style="">
                        <td>
                          <input class="form-selector checked-call-list" data-left-part="" id="ch{{$list->id}}" type="checkbox"
                            value="{{$list->id}}">
                            <label class="form-label pl-3" for="ch{{$list->id}}"> </label>
                        </td>
                        <td>
                          <div class="list-title mr-2" style="color: #fff">{{$list->name}}</div>
                        </td>
                        <td>
                          <div class="list-text mr-2" style="color: #fff">{{$list->created_at}}</div>
                        </td>
                        <td>
                          @if(count($list->users) === 1 )
                            @foreach($list->users as $user)
                              <div data-micromodal-toggle="modal-show-assigned-customers-list" class="list-text mr-2" data-id="{{$list->id}}" style="color: #fff">{{$user->name ?? '-'}}</div>
                            @endforeach
                          @elseif(count($list->users) > 1)
                            <div data-micromodal-toggle="modal-show-assigned-customers-list" class="list-text mr-2" data-id="{{$list->id}}">
                              <img class="crm-img-svg-white" style="height: 20px" src="/assets/images/customer-list-icon.svg"
                              >
                            </div>
                          @else
                            <div data-micromodal-toggle="modal-show-assigned-customers-list" class="list-text mr-2" style="color: #fff" data-id="{{$list->id}}">{{__('crm.not_assigned')}}</div>
                          @endif
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>

              {{-- not assigned --}}
              <div data-list-assigned-info="no_assigned" id="call-lists-not-assigned-js" class="d-none" style="position: relative;">
                <table style="width: 100%;">
                  <tbody>
                    @foreach($callList as $list)
                    @if(count($list->users) === 0 )
                      <tr>
                        <td>
                          <input class="form-selector checked-call-list" data-left-part="" id="ch{{$list->id}}" type="checkbox"
                            value="{{$list->id}}">
                            <label class="form-label pl-3" for="ch{{$list->id}}"> </label>
                        </td>
                        <td>
                          <div class="list-title mr-2" style="color: #fff">{{$list->name}}</div>
                        </td>
                        <td>
                          <div class="list-text mr-2" style="color: #fff">{{$list->created_at}}</div>
                        </td>
                        <td>
                          <div data-micromodal-toggle="modal-show-assigned-customers-list" class="list-text mr-2" style="color: #fff" data-id="{{$list->id}}">{{__('crm.not_assigned')}}</div>
                        </td>
                      </tr>
                      @endif
                    @endforeach
                  </tbody>
                </table>
              </div>

              <div data-list-assigned-info="me" id="call-lists-me-js" class="d-none" style="position: relative;">
                <table style="width: 100%;">
                  <tbody>
                    @foreach($callList as $list)
                      @foreach($list->users as $userList)
                        @if($userList->name == $userLogin->name)
                          <tr>
                            <td>
                              <input class="form-selector checked-call-list" data-left-part="" id="ch{{$list->id}}" type="checkbox"
                                value="{{$list->id}}">
                                <label class="form-label pl-3" for="ch{{$list->id}}"> </label>
                            </td>
                            <td>
                              <div class="list-title mr-2" style="color: #fff">{{$list->name}}</div>
                            </td>
                            <td>
                              <div class="list-text mr-2" style="color: #fff">{{$list->created_at}}</div>
                            </td>
                            <td>
                              @if(count($list->users) === 1 )
                                @foreach($list->users as $user)
                                  <div data-micromodal-toggle="modal-show-assigned-customers-list" class="list-text mr-2" style="color: #fff" data-id="{{$list->id}}">{{$user->name ?? '-'}}</div>
                                @endforeach
                              @elseif(count($list->users) > 1)
                                <div data-micromodal-toggle="modal-show-assigned-customers-list" class="list-text mr-2" data-id="{{$list->id}}">
                                  <img class="crm-img-svg-white" style="height: 20px" src="/assets/images/customer-list-icon.svg">
                                </div>
                              @else
                                <div data-micromodal-toggle="modal-show-assigned-customers-list" class="list-text mr-2" style="color: #fff" data-id="{{$list->id}}">{{__('crm.not_assigned')}}</div>
                              @endif
                            </td>
                          </tr>
                        @endif
                      @endforeach
                    @endforeach
                  </tbody>
                </table>
              </div>

            </div>
          </div>

          <div class="ajax-content"></div>

          <div id="left-part-loader" style="text-align: center" class=" d-none">
            <div class="lds-ellipsis"><div></div><div></div><div></div><div></div></div>
          </div>

        </div>
      </div>

      <div class="main-part crm-box">
        <div class="crm-box-top-part">
          <div class="d-flex ml-3">
            <div class="form-field mb-0 mr-2">
              <input class="form-selector checked-company" id="choose_all" type="checkbox" name="choose_all" value="{{$ids}}">
              <label class="form-label pl-3" for="choose_all"> </label>
            </div>
            <div class="d-flex">
              <label for="choose_all" style="cursor: pointer;">Markera alla</label>
              <div id="count_of_choosen_companies" class="ml-2 d-none step-active">
                (0)
              </div>
            </div>
          </div>

          <div>
            <div class="form-field mb-0 d-none" data-icon="&#xf002">
              <input id="search-input" type="search" name="crm-search"
                     style="padding: 4px 3px 4px 2.3rem; border: none; box-shadow: 0 2px 4px rgba(0, 0, 0, .2); background: #F4F8FF;"
                     class="form-input" aria-label="{{ __('navbar.search') }}" autocomplete="off"
                     value="{{ old('search')?? '' }}"
              >
            </div>
          </div>

          <div class="d-flex">
            {{-- <button class="crm-btn btn-import-list" data-micromodal-trigger="modal-1">Import list</button> --}}
            <a class="crm-btn btn-assign mb-3 ml-3" id="add_new_company" href="#">{{__('crm.add_new_company')}}</a>

            <button class="crm-btn btn-assign mb-3 ml-3" data-micromodal-trigger="modal-add-new-list">{{__('crm.add_new_list')}}</button>
            <div class="form-field ml-1 mr-1 " data-icon="&#xf002">
              <input
                id="company_search"
                type="text"
                name="name_company"
                style="padding: 4px 3px 4px 2.3rem; border: none; box-shadow: 0 2px 4px rgba(0, 0, 0, .1); background: #F4F8FF;"
                class="form-input filters-input-live-search" aria-label="{{ __('navbar.search') }}" autocomplete="off"
              >
            </div>
          </div>
        </div>

        <div class="main-part-body">
          @include('crm.call_list.pagination_data')
          <div id="company-table-loader" class="mt-4 justify-content-center d-none">
            <div class="lds-ring"><div></div><div></div><div></div><div></div></div>
          </div>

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
            <button class="modal__close_one" aria-label="Close modal" data-micromodal-close></button>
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
                    <select id="crm-choose-company-status" class="form-input status-list" aria-label="Customer" name="status">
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
            <button class="modal__btn modal__close_one" data-micromodal-close aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
          </footer>
        </div>
      </div>
    </div>

    <div class="modal micromodal-slide" id="modal-add-new-list" aria-hidden="true">
      <div class="modal__overlay" tabindex="-1">
        <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-add-new-list-title">
          <header class="modal__header">
            <h2 class="crm-modal-title" id="modal-add-new-list-title">
              {{__('crm.add_new_call_list')}}
            </h2>
            <button class="modal__close modal__close_one" aria-label="Close modal" data-micromodal-close></button>
          </header>
          <main class="modal__content" id="modal-add-new-list-content">
            <div class="crm-modal-tabs">
              <nav class="crm-modal-tabs-items mb-3">
                <a href="#tab_1" data-id="1" class="crm-modal-tabs-item"><span>{{__('crm.create_new_call_list')}}</span></a>
                <a href="#tab_2" data-id="2" class="crm-modal-tabs-item"><span>{{__('crm.add_to_call_list')}}</span></a>
              </nav>

              <div class="crm-modal-tabs-body">
                <div id="tab_1" class="crm-modal-tabs-block">
                  <form action="{{route(locale() . '.save-new-call-list')}}" method="POST">
                    @csrf
                    <div class="mt-4">
                      <div class="mb-2">{{__('crm.name')}}</div>
                      <div>
                        <input type="text" id="modal-add-new-list-name" class="form-input list_name" style="background: #fff" name="list_name">
                      </div>
                    </div>

                    <div class="mt-4">
                      <div class="mb-2">
                        {{__('crm.assigned_to')}}
                      </div>
                      <div>
                        <div class="mt-xl-0 customer-select-wrapper header-cart" style="z-index: 1">
                          <div id='crm-assign-seller-search-icon' data-icon="&#xf002"></div>
                          <select id="crm-assign-seller"  class="form-input" aria-label="Customer" name="selected_sellers[]" multiple="multiple" >
                            @foreach($sellers as $seller)
                              <option value="{{$seller->id}}">
                                {{ $seller->name }}
                              </option>
                            @endforeach
                          </select>
                        </div>
                      </div>
                    </div>
                  </form>
                </div>
                <div id="tab_2" class="crm-modal-tabs-block">
                  <form action="{{route(locale() . '.add-call-list')}}" method="POST">
                    @csrf
                    <div class="mt-4">
                      <div class="mb-2">{{__('crm.call-list')}}</div>
                      <div>
                        <div class="mt-xl-0 customer-select-wrapper header-cart" style="z-index: 1">
                          <div id='crm-call-lists-search-icon' data-icon="&#xf002"></div>
                          <select id="crm-call-lists"  class="form-input" aria-label="Customer" name="call_lists[]" multiple="multiple" >
                            @foreach($callList as $list)
                              @if($list->status !== 'main file')
                              <option value="{{$list->id}}">
                                {{ $list->name }}
                              </option>
                              @endif
                            @endforeach
                          </select>
                        </div>
                      </div>
                    </div>

                    <div class="mt-4">
                      <div class="mb-2">
                        {{__('crm.assigned_to')}}
                      </div>
                      <div>
                        <div class="mt-xl-0 customer-select-wrapper header-cart" style="z-index: 1">
                          <div id='crm-assign-sellers-search-icon' data-icon="&#xf002"></div>
                          <select id="crm-assign-sellers"  class="form-input" aria-label="Customer" name="selected_sellers[]" multiple="multiple" >
                            @foreach($sellers as $seller)
                              <option value="{{$seller->id}}">
                                {{ $seller->name }}
                              </option>
                            @endforeach
                          </select>
                        </div>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </main>
          <footer class="modal__footer">
            {{-- 1 --}}
            <button class="modal__btn mr-2" id="tab_1_btn" type="submit"  style="background: #2984D9; color: #fff;">{{__('crm.save')}}</button>
            {{-- 2 --}}
            <button class="modal__btn mr-2 d-none" id="tab_2_btn" type="submit" style="background: #2984D9; color: #fff;">{{__('crm.save')}}</button>

            <button class="modal__btn modal__close_one mr-2" id="close-popup-new-list" aria-label="Close modal">{{__('crm.cancel')}}</button>
          </footer>
        </div>
      </div>
    </div>

    <div class="modal micromodal-slide" id="modal-show-assigned-customers-list" aria-hidden="true">
      <div class="modal__overlay" tabindex="-1">
        <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-show-assigned-customers-list-title">
          <header class="modal__header">
            <h2 class="crm-modal-title" id="modal-show-assigned-customers-list-title">
              {{__('crm.assign_user')}}
            </h2>
            <button class="modal__close modal__close_one" aria-label="Close modal" data-micromodal-close></button>
          </header>
          <main class="modal__content" id="modal-show-assigned-customers-list-content">
            <div id="list-of-list-assigned-customers">

              <div class="d-flex">
                {{-- <div class="mt-xl-0 customer-select-wrapper header-cart" style="z-index: 1"> --}}
                  {{-- <div id='crm-assign-call-list-icon' data-icon="&#xf002"></div> --}}
                  <select
                    id="crm-assign-call-list"
                    style="width: 100%"
                    class="form-input"
                    aria-label="Customer"
                    name="selected_sellers[]"
                    multiple="multiple"
                    placeholder="{{ __('crm.select_seller') }}"
                  >
                    {{-- <option value="">
                      {{ __('seller.choose_client') }}
                    </option> --}}
                    @foreach($sellers as $seller)
                      <option value="{{$seller->id}}">
                        {{ $seller->name }}
                      </option>
                    @endforeach
                  </select>
                {{-- </div> --}}

                <button id="assign-user-add-btn" class="modal__btn ml-3">{{__('crm.add')}}</button>
              </div>

              <table class="crm-table mt-4">

                <thead>
                  <th>{{__('crm.customers_list')}}</th>
                  <th></th>
                </thead>

                @foreach($callList as $list)
                  <tbody data-list-id="{{ $list->id }}" data-is-active="false" class="d-none">
                    @foreach($list->users as $user)
                      <tr data-user-id="{{ $user->id }}">
                        <td>
                          <span class="list-title mr-2">{{$user->name ?? '-'}}</span>
                        </td>
                        <td style="padding-left: 15px; width: 45px;"><img src="/assets/images/heroicons/solid/x-mark.svg" class="heroicon" alt=""></td>
                      </tr>
                    @endforeach
                  </tbody>
                @endforeach

              </table>

            </div>
          </main>
          <footer class="modal__footer">
            <button type="submit" id="btn-send-assigned-users-list" class="modal__btn mr-2" style="background: #2984D9; color: #fff;">{{__('crm.save')}}</button>
            <button class="modal__btn modal__close_one mr-2" data-micromodal-close aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
          </footer>
        </div>
      </div>
    </div>

    <div
      class="modal modal-lg micromodal-slide"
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
                <div id="comment-todo-component">
                  @include('components.comment-todo')
                </div>
              </div>
            </div>
          </main>
          <footer class="modal__footer">
            <button class="show-with-todo-form modal__btn mr-2" form="create-or-update-todo" type="submit" style="background: #2984D9; color: #fff; display: none">{{__('crm.save')}}</button>
            <button class="modal__btn modal__close_one" data-micromodal-close aria-label="Close this dialog window">{{__('crm.close')}}</button>
          </footer>
        </div>
      </div>
    </div>

  </div>

  @push('scripts')
    <script>

      const commentTodoComponent = new CommentTodoComponent('#comment-todo-component', {
        csrf: '{{ csrf_token() }}',
        text: {
          commentAdded: '{{ trans('customer.comment_created') }}',
          todoCreated: '{{ trans('crm.todo_created') }}',
          todoUpdated: '{{ trans('crm.todo_updated') }}',
        }
      });

      if (document.querySelector('[data-page="call-list"]')) {

        const chooseAll = document.getElementById('choose_all')
        let selectedCompanies = null

        const getSelectedCompanies = () => {
          if (chooseAll.checked) {
            return JSON.parse(chooseAll.value)
          } else {
            return Array.from(
              document.querySelectorAll('input.form-selector.checked-company[type="checkbox"][data-device="desktop"]:checked')
            ).map(input => {
              return input.value
            })
          }
        }

        document.getElementById('add_new_company').addEventListener('click', e => {
          toastrModal.error("This function is temporarily disabled, create a new client through the Admin portal")
        })

        document.getElementById('tab_1_btn').addEventListener('click', e => {

          const newCallListName = document.getElementById('modal-add-new-list-name').value,
            sellersList = $('#crm-assign-seller').val()

          if (newCallListName.trim().length == 0) {
            toastrModal.error("{{__('crm.name_of_callList_is_empty')}}")
          }

          if (sellersList.length == 0) {
            toastrModal.error("{{__('crm.sellers_list_is_empty')}}")
          }

          selectedCompanies = getSelectedCompanies()

          if (selectedCompanies.length == 0) {
            toastrModal.error("{{__('crm.select_company')}}")
          }
        })

        document.getElementById('tab_2_btn').addEventListener('click', e => {

          if ($('#crm-call-lists').val().length == 0) {
            toastrModal.error("{{__('crm.call_list_is_not_selected')}}")
          }

          if ($('#crm-assign-sellers').val().length == 0) {
            toastrModal.error("{{__('crm.assigned_sellers_list_is_empty')}}")
          }

          selectedCompanies = getSelectedCompanies()

          if (selectedCompanies.length == 0) {
            toastrModal.error("{{ __('crm.select_company') }}")
          }
        })
      }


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

      let arrOfChoosenCompanies = []

      function setCompanyId(id) {
        localStorage.setItem('isBackToCompanyPage', id)
      }

      const ifEmptyList = () => {
        const listOfLists = document.querySelectorAll('[data-list-assigned-info]')

        listOfLists.forEach(element => {
          if (element.querySelectorAll('div').length === 0) {
            element.insertAdjacentHTML('beforeend', `<div class="list-title" style="text-align: center;">{{__('crm.you_dont_have_call_list')}}</div>`)
          }
        })
      }

      ifEmptyList()

      const paintWhite = () => {
        $('img.crm-img-svg-white').each(function(){
          var $img = $(this);

          var imgClass = $img.attr('class');
          var imgURL = $img.attr('src');
          $.get(imgURL, function(data) {
            var $svg = $(data).find('svg');
            if(typeof imgClass !== 'undefined') {
              $svg = $svg.attr('class', imgClass+' replaced-svg');
            }
            $svg = $svg.removeAttr('xmlns:a');
            if(!$svg.attr('viewBox') && $svg.attr('height') && $svg.attr('width')) {
              $svg.attr('viewBox', '0 0 ' + $svg.attr('height') + ' ' + $svg.attr('width'))
            }
            $img.replaceWith($svg);
          }, 'xml');
        });
      }

      paintWhite()

      // этот код должен быть переиспользован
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
        var map = {};
        $(".filters-input, .filters-input-live-search").each(function() {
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

      // var channel = pusher.subscribe('my-channel');
      // channel.bind('my-event', function(data) {
      //   alert(JSON.stringify(data));
      // });

      $('.crm-btn.filter').on('click', function () {
        const curFilterBtn = $(this).data('filter')
        const mainTypesCallList = document.querySelectorAll('[data-list-assigned-info]')

        mainTypesCallList.forEach(element => {
          if ( element.dataset.listAssignedInfo === curFilterBtn ) {
            element.classList.remove('d-none')
          } else {
            element.classList.add('d-none')
          }
        });
      });

      $('#tab_2_btn').on('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        if(arrOfChoosenCompanies.length == 0) {
          // tata.warning('Välj företag', '')
          return
        }

        const modalMainBlock = document.getElementById('modal-add-new-list-content'),
          modalFooterBlock = e.target.parentElement

        modalMainBlock.classList.add('disabled-block')
        modalFooterBlock.classList.add('disabled-block')


        $.ajax({
          type: 'POST',
          url: '{{ route(locale() . '.add-call-list')}}',
          data: {
            _token: "{{ csrf_token() }}",
            call_lists:$('#crm-call-lists').val(),
            companies: arrOfChoosenCompanies,
            sellers: $('#crm-assign-sellers').val()
          },
          success: function (data) {

            if (data.success){
              MicroModal.close('modal-add-new-list')
            }

            modalMainBlock.classList.remove('disabled-block')
            modalFooterBlock.classList.remove('disabled-block')
          },
          error: function (data) {
            modalMainBlock.classList.remove('disabled-block')
            modalFooterBlock.classList.remove('disabled-block')
          }
        });
      });

      function addCallListAll(data) {
        $('#call-lists').find('tbody').append(data)
      }

      function addCallListNotAssigned(data) {
        $('#call-lists-not-assigned-js').find('tbody').append(data)
      }

      function addCallListMe(data) {
        $('#call-lists-me-js').find('tbody').append(data)
      }

      const renderCallListItem = (callList, users) => {
        let usersCell = ''

        if (users.length > 1) {
          usersCell = '<img class="crm-img-svg-white" style="height: 20px" src="/assets/images/customer-list-icon.svg">'
        } else if (users.length == 1) {
          usersCell = users[0].text
        } else {
          usersCell = "{{__('crm.not_assigned')}}"
        }

        const callListItem =
          `<tr style="">
            <td>
              <input class="form-selector checked-call-list" data-left-part="" id="ch${callList.id}" type="checkbox" value="${callList.id}">
                <label class="form-label pl-3" for="ch${callList.id}"> </label>
            </td>
            <td>
              <div class="list-title mr-2" style="color: #fff">${callList.name}</div>
            </td>
            <td>
              <div class="list-text mr-2" style="color: #fff">${moment(callList.updated_at).format('YYYY-MM-DD hh:mm:ss')}</div>
            </td>
            <td>
              <div data-micromodal-toggle="modal-show-assigned-customers-list" class="list-text mr-2" data-id="${callList.id}">
                ${usersCell}
              </div>
            </td>
          </tr>`

        return callListItem
      }

      const addCallList = (callList, users) => {
        const select2Data = $('#crm-assign-seller').select2('data')
        const assignedUsersList = select2Data.map(item => {
          let text = item.text.split('\n')[1].trim()
          return {id: item.id, text: text}
        })

        const callListItem = renderCallListItem(callList, assignedUsersList)

        addCallListAll(callListItem)

        if (users.length == 0) {
          addCallListNotAssigned(callListItem)
        }

        const currentUser = JSON.parse(document.querySelector('.sub-nav[data-current-user]').dataset.currentUser)

        let isAssignedToMe = false
        users.forEach(user => {
          if (currentUser.id == user) {
            isAssignedToMe = true
          }
        })

        if (isAssignedToMe) {
          addCallListMe(callListItem)
        }

        const customersTable =
          document.getElementById('list-of-list-assigned-customers')
            .querySelector('table')

        let tbody = `<tbody data-list-id="${callList.id}" data-is-active="false" class="d-none">`

        assignedUsersList.forEach(item => {
          tbody +=
            `<tr data-user-id="${item.id}">
              <td>
                <span class="list-title mr-2">${item.text}</span>
              </td>
              <td style="padding-left: 15px; width: 45px;"><img src="/assets/images/heroicons/solid/x-mark.svg" class="heroicon" alt=""></td>
            </tr>`
        })

        tbody += '</tbody>'

        $(customersTable).append(tbody)

        paintWhite()
        const dataUsersId = document.querySelectorAll('[data-user-id]')
        hideUserFromHtmlHandler(dataUsersId)
        modalHendler()
        $(".checked-call-list[data-left-part]").click(function () {
          $('.filtered-js').trigger('click')
          $('#choose_all').prop('checked', false);
        });
      }

      $('#tab_1_btn').on('click', function (e) {
        e.preventDefault();
        e.stopPropagation();

        if(arrOfChoosenCompanies.length == 0) {
          return
        }

        const modalMainBlock = document.getElementById('modal-add-new-list-content'),
          modalFooterBlock = e.target.parentElement

        modalMainBlock.classList.add('disabled-block')
        modalFooterBlock.classList.add('disabled-block')

        $.ajax({
          type: 'POST',
          url: '{{ route(locale() . '.save-new-call-list')}}',
          data: {
            _token: "{{ csrf_token() }}",
            list_name:$('.list_name').val(),
            companies: arrOfChoosenCompanies,
            sellers: $('#crm-assign-seller').val()
          },
          success: function (data) {

            data.failure ? toastrModal.error(data.failure) : addCallList(data.callList, $('#crm-assign-seller').val())

            modalMainBlock.classList.remove('disabled-block')
            modalFooterBlock.classList.remove('disabled-block')

            MicroModal.close('modal-add-new-list')

            const form = document.getElementById('modal-add-new-list').querySelector('form')
            form.reset()
          },
          error: function (data) {
            modalMainBlock.classList.remove('disabled-block')
            modalFooterBlock.classList.remove('disabled-block')
          }
        });
      });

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

      function getCompanyData(idRowCompany, selector) {
        const arrowBack = document.querySelector('#arrow-back')
        arrowBack.classList.remove('d-none')

        const ajaxContent = document.querySelector('.ajax-content')
        ajaxContent.classList.add('d-none')

        const staticContent = document.querySelector('.static-content')
        staticContent.classList.add('d-none')

        const leftPartLoader = document.getElementById('left-part-loader')
        leftPartLoader.classList.remove('d-none')

        $('#show-all-call-lists').addClass('d-none')
        $('#show-all-info-company').removeClass('d-none')

        $.ajax({
          type: 'POST',
          url: "{{ route(locale().'.get-company')}}",
          data: {
            _token: "{{ csrf_token() }}",
            id: idRowCompany
          },
          success: function (data) {
            $('#show-all-info-company').on('click', e => {
              location.href = e.target.dataset.href + '/' + data.id
              e.target.classList.add('disabled-block')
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
              $('#show-all-call-lists').removeClass('d-none')
              $('#show-all-info-company').addClass('d-none')
              removeSelection()
            })

            let contactsHTML = '<div>'
            data.contacts.forEach((item, i) => {
              if (i < 3) {
                contactsHTML += `
                  <div class="d-flex justify-content-between mt-1">
                  <a
                    href="/crm/get-contact/${item.id}"
                    onclick="setCompanyId(${data.id})"
                    class="list-text"
                  >
                    ${i+1}. ${item.name}
                  </a>
                  <div>
                    <span
                      class="mr-3"
                      style="cursor: pointer; color: #fff;"
                      data-contact-id="${item.id}"
                      data-company-id="${data.id}"
                      data-micromodal-toggle="modal-contact-to-do"
                    >
                      <i class="fas fa-comments"></i>
                    </span>
                  </div>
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

            if (data.files.length == 0) {
              sellerHTML += '<div class="list-text text-left">{{__('crm.no_sellers')}}</div>'
            }
            sellerHTML += '</div>'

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
                <div class="list-text">${(data.min_revenue / 1000).toFixed(1)} - ${(data.max_revenue / 1000).toFixed(1)} mnkr</div>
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

      $('#form_add_new_comment').on('submit', function (e) {
        e.preventDefault();
        e.stopPropagation();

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
          }
        });
      });

      const removeSelection = () => {
        const trs = document.querySelectorAll('tr.active')
        trs.forEach(tr => {
          tr.classList.remove('active')
        })
      }

      const getCompanyDataWrapper = (idRowCompany, selector) => {
        if (event.target.matches('label.form-label') ||
          event.target.matches('input.form-selector.checked-company') ||
          event.target.closest('div.record-item') ||
          event.target.closest('a[href]')
        ) {
          return
        }

        document.getElementById('show-all-info-company').classList.remove('disabled-block')

        removeSelection()
        event.target.closest('tr').classList.add('active')

        getCompanyData(idRowCompany, selector)
      }

      $(".checked-call-list[data-left-part]").click(function () {
        $('.filtered-js').trigger('click')
        $('#choose_all').prop('checked', false);
      });

      function view(data) {
        $('#pagination').html(data['pagination']);
        hideTableLoader();
        if (data.length == 0) {
          $('.company-row').remove();
          return
        }

        document.getElementById('choose_all').value = data.ids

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
          html += `<td><a href="{{route(locale() . '.get-company-id')}}/${data.companies.data[index_companies].id}">${data.companies.data[index_companies].name}</a></td>`
          html += `<td><a href="tel:${phone}"> ${phone} </a></td>`
          // html += '<td>' + data.companies.data[index_companies].besoksadress + '</td>'
          // html += '<td>' + data.companies.data[index_companies].bes_postort + '</td>'
          html += '<td class="d-none d-xl-table-cell">' + data.companies.data[index_companies].min_amount_of_workers + ' - '+ data.companies.data[index_companies].max_amount_of_workers + '</td>'
          html += '<td class="d-none d-xl-table-cell">'

          if (data.companies.data[index_companies].max_revenue > 999) {
            html += `${(data.companies.data[index_companies].min_revenue / 1000).toFixed(1)}-${(data.companies.data[index_companies].max_revenue / 1000).toFixed(1)} mnkr`
          } else {
            html += `${(data.companies.data[index_companies].min_revenue)}-${(data.companies.data[index_companies].max_revenue)} tkr`
          }

            // data.companies.data[index_companies].min_revenue + ' - '+ data.companies.data[index_companies].max_revenue + ' tkr'

          html += '</td>'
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
                        </a>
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
        syncMobileAndDesktopCheckboxes()
      }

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

      function moveToInProgress(e) {
        e.preventDefault();
        // statusCompany(e, true)
        setModalDisabledOnSubmit('modal-change-status')

        $.ajax({
          type: 'POST',
          url: "{{ route(locale().'.move-to-in-progress')}}",
          data: {
            _token: "{{ csrf_token() }}",
            id: $('#company_id').val(),
          },
          success: function (data) {

            const companyAppearence = document.querySelectorAll(`[data-company-id="${$('#company_id').val()}"]`)
            companyAppearence.forEach(item => {
              item.querySelector('button[data-in-progress]').dataset.inProgress = 1
              item.querySelector('button[data-in-customer]').dataset.inCustomer = 0
            })

            const statusColor = hexToRGBA(data.status.color ? data.status.color : '#efefef', 1) // success: "ok"
            const statusName = data.status.name

            const desktop = companyAppearence[0].querySelector('[data-micromodal-toggle="modal-change-status"]')
            const mobile = companyAppearence[1].querySelector('[data-micromodal-toggle="modal-change-status"]')

            desktop.innerText = statusName
            desktop.style.background = statusColor

            mobile.innerText = statusName
            mobile.style.background = statusColor

            setModalDisabledOnSubmit('modal-change-status', false)
            document.getElementById('comment_status').value = ''
            MicroModal.close('modal-change-status')
          }
        })
      }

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

              const statusColor = hexToRGBA(data.status.color ? data.status.color : '#8184df', 1) // success: "ok"
              const statusName = data.status.name

              const desktop = companyAppearence[0].querySelector('[data-micromodal-toggle="modal-change-status"]')
              const mobile = companyAppearence[1].querySelector('[data-micromodal-toggle="modal-change-status"]')

              desktop.innerText = statusName
              desktop.style.background = statusColor

              mobile.innerText = statusName
              mobile.style.background = statusColor

              setModalDisabledOnSubmit('modal-change-status', false)
              document.getElementById('comment_status').value = ''
              MicroModal.close('modal-change-status')
            }
          }
        })
      }

      function backToCallList(e) {
        e.preventDefault();
        // statusCompany(e)
        setModalDisabledOnSubmit('modal-change-status')
        $('#modal-change-status-content .status-list').val()
        $.ajax({
          type: 'POST',
          url: "{{ route(locale().'.back-to-call-list')}}",
          data: {
            _token: "{{ csrf_token() }}",
            id: $('#company_id').val(),
          },
          success: function (data) {

            const companyAppearence = document.querySelectorAll(`[data-company-id="${$('#company_id').val()}"]`)
            companyAppearence.forEach(item => {
              const button = item.querySelector('button[data-in-progress]')
              button.dataset.inProgress = 0
              button.style.background = '#efefef'
              button.style.border = '1px solid #efefef'
              button.innerHTML = 'Utan status'
            })

            setModalDisabledOnSubmit('modal-change-status', false)
            document.getElementById('comment_status').value = ''
            MicroModal.close('modal-change-status')
          }
        })
      }

      const modalHendler = () => {
        const modalCustomSelector = 'data-micromodal-toggle';
        document.querySelectorAll(`[${modalCustomSelector}]`).forEach( (element) => {
          element.addEventListener('click', (event) => {
            event.preventDefault();
            const modalCustomId = event.target.closest('[' + modalCustomSelector + ']').getAttribute(modalCustomSelector);

            $('#contactDataTabs a').each(function (i, el) {
              closeBsTab(el);
              $('.show-with-todo-form').hide();
            });

            if (modalCustomId === 'modal-show-assigned-customers-list') {
              const listOfLists = document.getElementById('list-of-list-assigned-customers')
              const currentCustomers = listOfLists.querySelector(`[data-list-id='${element.dataset.id}']`)
              let users = document.querySelectorAll('[data-user-id]')

              hideUserFromHtmlHandler(users)
              addBtnHandler()

              currentCustomers.classList.remove('d-none')
              currentCustomers.dataset.isActive = true
            } else if (modalCustomId === 'modal-contact-comment') {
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
                  console.log('===== OK =====');

                  document.getElementById('last-set-statuses-loader').classList.add('d-none')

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
                      `<div class="pt-2">
                          <div class="row" data-comment-id-deleted = "${item.id}">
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
            } else if (modalCustomId === 'modal-contact-to-do') {
              const contactId = Number(event.target.closest('span[data-contact-id]').dataset.contactId);

              commentTodoComponent.setEntity({
                type: 'contact',
                id: contactId,
              });
            }

            MicroModal.show(modalCustomId, {
              onClose: () => {
                if (modalCustomId === 'modal-show-assigned-customers-list') {
                  setTimeout(() => {
                    $("#crm-assign-call-list").select2("val", "0");

                    const listOfLists = document.getElementById('list-of-list-assigned-customers')
                    listOfLists
                    .querySelectorAll('tbody[data-list-id]')
                    .forEach(table => {
                      table.classList.add('d-none')
                      table.dataset.isActive = false
                    })

                    const users = document.querySelectorAll('[data-user-id]')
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
              }
            });
          });
        });
      }

      modalHendler()

      const hideUserFromHtmlHandler = (users) => {
        users.forEach(item => {
          const cross = item.querySelector('.fas.fa-times')
          cross.addEventListener('click', () => {
            item.classList.add('to-delete-js-css')
          })
        })
      }

      const addBtnHandler = () => {
        const select = $('#crm-assign-call-list')
        const btnAdd = document.getElementById('assign-user-add-btn')

        btnAdd.addEventListener('click', () => {
          const options = select.find(':selected')
          const ids = []
          const names = []
          for (let i = 0; i < options.length; i++) {
            if (!isExistsInTable(options[i].value)) {
              ids.push(options[i].value)
              names.push(options[i].innerText)
            }
          }
          addUserToHtmlTableFromSelect2(ids, names)
        })
      }

      const isExistsInTable = (id) => {
        const tbody = document.querySelector('tbody[data-is-active="true"]')
        const tr = tbody.querySelector(`tr[data-user-id="${id}"]`)

        return tr ? true : false
      }

      const addUserToHtmlTableFromSelect2 = (ids, names) => {
        const tbody = document.querySelector('tbody[data-is-active="true"]')
        for (let i = 0; i < ids.length; i++) {

          if (ids[i]) {
            tbody.insertAdjacentHTML('afterbegin',
              `<tr class="to-add-js-css" data-user-id="${ids[i]}">
                <td>
                  <span class="list-title mr-2">${names[i]}</span>
                </td>
                <td style="padding-left: 15px; width: 45px;"><img src="/assets/images/heroicons/solid/x-mark.svg" class="heroicon" alt=""></td>
              </tr>`)
          }
        }
        const users = document.querySelectorAll('[data-user-id]')
        hideUserFromHtmlHandler(users)
        $('#crm-assign-call-list').val(null).trigger('change');
      }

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

      const changeListUsersIcon = (users, listId) => {
        const listUsersIcon = document.querySelectorAll(`[data-id="${listId}"][data-micromodal-toggle="modal-show-assigned-customers-list"]`)

        listUsersIcon.forEach(item => {
          const parent = item.parentNode
          item.remove()
          let icon = ''

          if (users.length == 1) {
            icon = `<div data-micromodal-toggle="modal-show-assigned-customers-list" class="list-text mr-2" data-id="${listId}" style="color: #fff">${users[0].querySelector('td > span').innerText}</div>`
          } else if (users.length > 1) {
            icon =
            `<div data-micromodal-toggle="modal-show-assigned-customers-list" class="list-text mr-2" data-id="${listId}">
              <img class="crm-img-svg-white" style="height: 20px" src="/assets/images/customer-list-icon.svg">
            </div>`
          } else {
            icon = `<div data-micromodal-toggle="modal-show-assigned-customers-list" class="list-text mr-2" style="color: #fff" data-id="${listId}">{{__('crm.not_assigned')}}</div>`
          }

          parent.innerHTML = icon

          if (users.length > 1) {
            paintWhite()
          }
          modalHendler()
        })
      }

      const btnSendAssignedUsersList = document.getElementById('btn-send-assigned-users-list')
      btnSendAssignedUsersList.addEventListener('click', (event) => {
        event.preventDefault()
        const modalMainBlock = document.getElementById('modal-show-assigned-customers-list-content'),
          modalFooterBlock = event.target.parentElement

        modalMainBlock.classList.add('disabled-block')
        modalFooterBlock.classList.add('disabled-block')

        const tbody = document.querySelector('tbody[data-is-active="true"]')
        const tr = tbody.querySelectorAll('tr')

        const listId = tbody.dataset.listId
        const sellersIds = []

        tr.forEach(item => {
          if (!item.classList.contains('to-delete-js-css')) {
            sellersIds.push(item.dataset.userId)
          }
        })


        $.ajax({
          type: 'POST',
          url: "{{ route(locale() . '.update-assign-callList') }}",
          data: {
            _token: "{{ csrf_token() }}",
            call_list_id: listId,
            sellers_ids: sellersIds
          },
          success: function (data) {
            MicroModal.close('modal-show-assigned-customers-list')

            modalMainBlock.classList.remove('disabled-block')
            modalFooterBlock.classList.remove('disabled-block')

            const users = document.querySelectorAll('[data-user-id]')
            users.forEach(item => {
              if (item.classList.contains('to-delete-js-css')) {
                item.remove()
              } else if (item.classList.contains('to-add-js-css')) {
                item.classList.remove('to-add-js-css')
              }
            })

            changeListUsersIcon(tbody.querySelectorAll('tr'), listId)
          }
        })
      })

      const getIdOfNeededOption = (str) => {
        const selectStatus = document.getElementById('crm-choose-company-status')
        const options = selectStatus.querySelectorAll('option')

        for (let i = 0; i < options.length; i++) {
          if (options[i].innerText === str) {
            return options[i].value
          }
        }
      }

      const prepareAddNewCallListModal = () => {
        const modal = document.getElementById('modal-add-new-list')
        const tabs = modal.querySelectorAll('.crm-modal-tabs-item')
        const modalBattons = modal.querySelectorAll("button[id^='tab']")

        for (let i = 0; i < tabs.length; i++) {
          tabs[i].addEventListener('click', (e) => {
            const curTab = tabs[i].dataset.id

            for (let j = 0; j < tabs.length; j++) {
              if (modalBattons[j].id == `tab_${curTab}_btn`) {
                modalBattons[j].classList.remove('d-none')
              } else {
                modalBattons[j].classList.add('d-none')
              }
            }
          })
        }
      }

      prepareAddNewCallListModal()

      MicroModal.init({
        onShow: (modal, e) => {
          if (modal.id === 'modal-add-new-list') {
            window.location.hash = 'tab_1'
            const modalButtons = modal.querySelectorAll("button[id^='tab']")

            modalButtons[0].classList.remove('d-none')
            modalButtons[1].classList.add('d-none')
          } else if (modal.id === 'modal-contact-comment') {

          }
        },
        onClose: (modal, e) => {
          if (modal.id === 'modal-1') {
            history.pushState("", document.title, window.location.pathname);
          } else if (modal.id === 'modal-add-new-list') {
            document.getElementById('modal-add-new-list-name').value = ''
            $("#crm-assign-seller").select2("val", "0");
            $("#crm-call-lists").select2("val", "0");
            $("#crm-assign-sellers").select2("val", "0");
          }
        },
      })

        $('#close-popup-new-list').click(function(e) {
          e.preventDefault();
          e.stopPropagation();
          console.log('sad');

          MicroModal.close('modal-add-new-list');
        })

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
                  btnMoveToInProgress.classList.add('d-none')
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

                      statusesAndCommentsInnerHtml +=
                        `<div class="pt-2">
                          <div class="row">
                              <div class="col-sm-1">${i}.</div>
                              <div class="col-sm-6">${item.status_name || '-'} </div>
                              <div class="col-sm-5">${commentBlock}</div>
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

      const madeSelect2Search = () => {
        $('#crm-assign-call-list').select2({
          placeholder: "{{ __('crm.select_seller') }}"
        })
        const select2Multiple = $('.select2-selection.select2-selection--multiple')
        $(select2Multiple[3]).css({
          'padding': '7px 7px 7px 7px',
          'border' : '1px solid rgba(196, 196, 196, 0.6',
          'width': '100%'
        })
        $('input.select2-search__field').css({'width': 'auto'})
      }

      madeSelect2Search()

      $('#crm-reset-filters').on('click', e => {
        document.getElementById('filterCompany').reset()
        $('.filtered-js').trigger('click')
      })

      const strToArr = str => {
        str = str.split(',')
        if (str[0].includes('[')) {
          str[0] = str[0].slice(1);
          str[str.length-1] = str[str.length-1].slice(0, -1)
        }

        return str
      }

      $('#choose_all').on('click', e => {
        arrOfChoosenCompanies = e.target.checked ? strToArr(e.target.value) : []
        updateCuounOfChoosenCompanies()

        const desktopAppearence = document.getElementById('crm-desktop-table')
        const mobileAppearence = document.getElementById('crm-mobile-table')

        const checkboxesDesktop = desktopAppearence.querySelectorAll('.checked-company')
        const checkboxesMoblile = mobileAppearence.querySelectorAll('.checked-company')

        checkboxesDesktop.forEach(item => {
          item.checked = e.target.checked
        })

        checkboxesMoblile.forEach(item => {
          item.checked = e.target.checked
        })

      })

      const syncMobileAndDesktopCheckboxes = () => {
        $('.form-selector.checked-company[data-device]').on('change', e => {
          const chooseAll = document.getElementById('choose_all')

          changeArrOfChoosenCompanies(e.target.value, e.target.checked)

          if(!e.target.checked && chooseAll.checked) {
            chooseAll.checked = false
          }

          const chx = document.querySelectorAll(`.form-selector.checked-company[data-device][value="${e.target.value}"]`)
          chx.forEach(item => {
            item.checked = e.target.checked
          })
        })
      }

      syncMobileAndDesktopCheckboxes()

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

      const changeArrOfChoosenCompanies = (id, action) => {
        if (action) {
          arrOfChoosenCompanies.push(id)
        } else {
          arrOfChoosenCompanies = arrOfChoosenCompanies.filter(item => {
            return item != id
          })
        }

        updateCuounOfChoosenCompanies()
      }

      const updateCuounOfChoosenCompanies = () => {
        const count = document.getElementById('count_of_choosen_companies')
        count.innerText = `(${arrOfChoosenCompanies.length})`
        count.classList.remove('d-none')
      }

      $('#show-all-info-company').on('click', e => {
        localStorage.setItem('came_from_the_page', 'call_list')
      })

      document.getElementById('show-all-call-lists').addEventListener('click', e => {
        e.target.classList.add('disabled-block')
        location.href='{{route(locale() . '.all-call-list')}}'
      })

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
    </script>
  @endpush
@endsection
