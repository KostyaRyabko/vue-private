@extends('layouts.app')

@section('content')
  <div class="wrapper">
    <div class="crm-container mb-4">
      <div class="main-part crm-box" style="min-height: auto;">
        <div class="crm-box-top-part">
          <div id="arrow-back" onclick="location.href='{{route(locale() . '.call-list')}}'" class="crm-step-back">
            <svg width="16" height="12" viewBox="0 0 16 12" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M16 5L3.83 5L7.41 1.41L6 0L0 6L6 12L7.41 10.59L3.83 7L16 7V5Z" fill="#2984D9"/>
            </svg>
          </div>
        </div>

        <div class="crm-box-top-part pb-2">
          <div class="crm-company-tabs">
            <div class="crm-company-tabs-item d-flex flex-wrap mb-2">
              <div class="mr-3">
                <a class="crm-company-info-tab mb-0" href="#call_lists"  data-show-tab="call_lists">{{__('crm.call-list')}}</a>
              </div>

              <div class="mr-3">
                <a class="crm-company-info-tab mb-0" href="#archive" data-show-tab="archive">{{__('crm.to_archive')}}</a>
              </div>

              <div class="mr-3">
                <a class="crm-company-info-tab mb-0" href="#delete" data-show-tab="delete">{{__('crm.tab_delete')}}</a>
              </div>
            </div>
          </div>
        </div>

        <div class="crm-box-top-part all-call-list mb-2">

          <button class="crm-btn btn-import-list mb-2 ml-1 mr-1" data-micromodal-trigger="modal-import-call-list">{{__('import.button_import')}}</button>
          <button class="crm-btn btn-assign m-0 mb-2 ml-1 mr-1" data-micromodal-trigger="modal-add-new-assign">{{__('crm.assign')}}</button>

          <div class="form-field mb-2 ml-1 mr-1" data-icon="&#xf002">
            <input
              id="search"
              type="text"
              name="search"
              style="padding: 4px 3px 4px 2.3rem; border: none; box-shadow: 0 2px 4px rgba(0, 0, 0, .1); background: #F4F8FF;"
              class="form-input" aria-label="{{ __('navbar.search') }}" autocomplete="off"
            >
          </div>
          @foreach ($errors->all() as $error)
            <span style="margin-top: 5px; color: #d66969;">{{ $error }}</span>
            <br>
          @endforeach
        </div>


        <div data-tab="call_lists">
          <div class="d-flex justify-content-between">
            <label class="d-none1">
              <input type="checkbox" id="calllist-mark-all">
              Markera alla
            </label>

            <div>
              <button class="crm-table-mobile-record-text crm-table-status btn-archive-lists mb-2 ml-1 mr-1">{{__('crm.to_archive')}}</button>
              <button class="crm-table-mobile-record-text crm-table-status btn-delete-lists mb-2 ml-1 mr-1">{{__('crm.to_delete')}}</button>
            </div>
          </div>
{{--          @dump($callList)--}}
{{--          @dd(CurrentSeller::user())--}}
          <table class="crm-table d-none d-sm-table">

            <thead>
              <th style="width: 50px"></th>
              <th>{{__('crm.call-list')}}</th>
              <th>{{__('order.info.created_at')}}</th>
              <th>{{__('crm.user')}}</th>
              <th>{{__('crm.action')}}</th>
            </thead>

            <tbody id="desktop-version-table" class="company-table">
              @foreach($callList as $list)
              <tr>
                <td>
                  @if(CurrentSeller::user()->is_superadmin === 1)
                    <input class="checked-lists" type="checkbox" value="{{$list->id}}">
                  @else
                    @if(CurrentSeller::user()->id === $list->author_id)
                      <input class="checked-lists" type="checkbox" value="{{$list->id}}">
                    @endif
                  @endif
                </td>

                <td>
                  <span class="list-title mr-2">{{$list->name}}</span>
                </td>

                <td>
                  <span class="list-text mr-2">{{$list->created_at}}</span>
                </td>

                <td>
                  @if(count($list->users) === 1 )
                    {{ $list->users[0]->name ?? '-' }}
                  @elseif(count($list->users) > 1)
                    <img style="height: 20px" data-id="{{$list->id}}" data-micromodal-toggle="modal-show-assigned-customers-list" src="/assets/images/customer-list-icon.svg">
                  @else
                    {{__('crm.not_assigned')}}
                  @endif
                </td>

                <td>
                  @if(CurrentSeller::user()->is_superadmin === 1)
                    <button class="soft-archive-js crm-table-mobile-record-text crm-table-status" data-call-list-id="{{$list->id}}">{{__('crm.to_archive')}}</button>
                    <button class="soft-delete-js crm-table-mobile-record-text crm-table-status" data-call-list-id="{{$list->id}}">{{__('crm.to_delete')}}</button>
                  @else
                    @if(CurrentSeller::user()->id === $list->author_id)
                      <button class="soft-archive-js crm-table-mobile-record-text crm-table-status" data-call-list-id="{{$list->id}}">{{__('crm.to_archive')}}</button>
                      <button class="soft-delete-js crm-table-mobile-record-text crm-table-status" data-call-list-id="{{$list->id}}">{{__('crm.to_delete')}}</button>
                    @endif
                  @endif
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>

          <div id="mobile-version-table">
            @foreach($callList as $list)
              <div class="record-item d-sm-none">
                <div class="d-flex flex-wrap" data-id="{{$list->id}}">
                  <div class="col-sm-5 mt-2 mb-2">
                    <div class="record-title">{{__('crm.name')}}</div>
                    <div class="crm-table-mobile-record-text">{{$list->name}}</div>
                  </div>

                  <div class="col-sm-5 mt-2 mb-2">
                    <div class="record-title">{{__('order.info.created_at')}}</div>
                    <div class="crm-table-mobile-record-text">{{$list->created_at}}</div>
                  </div>

                  <div class="col-sm-5 mt-2 mb-2">
                    <div class="record-title">{{__('crm.user')}}</div>
                    <div class="crm-table-mobile-record-text">
                      @if(count($list->users) === 1 )
                        {{ $list->users[0]->name ?? '-' }}
                      @elseif(count($list->users) > 1)
                        <img style="height: 20px" data-id="{{$list->id}}" data-micromodal-toggle="modal-show-assigned-customers-list" src="/assets/images/customer-list-icon.svg">
                      @else
                        {{__('crm.not_assigned')}}
                      @endif
                    </div>
                  </div>

                  <div class="col-sm-5 mt-2 mb-2">
                    <div class="record-title">{{__('crm.action')}}</div>
                    <button class="soft-archive-js crm-table-mobile-record-text crm-table-status" data-call-list-id="{{$list->id}}">{{__('crm.to_archive')}}</button>
                  </div>
                  <div class="col-sm-5 mt-2 mb-2">
                    <div class="record-title">{{__('crm.action')}}</div>
                    <button class="soft-delete-js crm-table-mobile-record-text crm-table-status" data-call-list-id="{{$list->id}}">{{__('crm.to_delete')}}</button>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>

        <div data-tab="archive">
          <div class="d-flex justify-content-between">
            <label class="d-none1">
              <input type="checkbox" id="archive-mark-all">
              Markera alla
            </label>
            <button class="crm-table-mobile-record-text crm-table-status btn-remove-archive-lists mb-2 ml-1 mr-1">Återuppta från arkiv</button>
          </div>
          <table class="crm-table d-none d-sm-table">

            <thead>
            <th style="width: 50px"></th>
            <th>{{__('crm.call-list')}}</th>
            {{-- <th></th> --}}
            <th>{{__('order.info.created_at')}}</th>
            <th>{{__('crm.user')}}</th>
            <th>{{__('crm.action')}}</th>
            </thead>

            <tbody id="desktop-version-table" class="company-table">
            @foreach($callListArchive as $list)
              <tr>
                <td>
                  <input class="checked-lists" type="checkbox" value="{{$list->id}}">
                </td>

                <td>
                  <span class="list-title mr-2">{{$list->name}}</span>
                </td>

                <td>
                  <span class="list-text mr-2">{{$list->created_at}}</span>
                </td>

                <td>
                  @if(count($list->users) === 1 )
                    {{ $list->users[0]->name ?? '-' }}
                  @elseif(count($list->users) > 1)
                    <img style="height: 20px" data-id="{{$list->id}}" data-micromodal-toggle="modal-show-assigned-customers-list" src="/assets/images/customer-list-icon.svg">
                  @else
                    {{__('crm.not_assigned')}}
                  @endif
                </td>

                <td>
                  <button class="return-call-list-js crm-table-mobile-record-text crm-table-status" data-call-list-id="{{$list->id}}">{{__('crm.from_archive')}}</button>
                </td>
              </tr>
            @endforeach
            </tbody>
          </table>

          @foreach($callListArchive as $list)
            <div class="record-item d-sm-none">
              <div class="d-flex flex-wrap" data-id="{{$list->id}}">
                <div class="col-sm-5 mt-2 mb-2">
                  <div class="record-title">{{__('crm.name')}}</div>
                  <div class="crm-table-mobile-record-text">{{$list->name}}</div>
                </div>
                <div class="col-sm-5 mt-2 mb-2">
                  <div class="record-title">{{__('order.info.created_at')}}</div>
                  <div class="crm-table-mobile-record-text">{{$list->created_at}}</div>
                </div>
                <div class="col-sm-5 mt-2 mb-2">
                  <div class="record-title">{{__('crm.user')}}</div>
                  <div class="crm-table-mobile-record-text">
                    @if(count($list->users) === 1 )
                      {{ $list->users[0]->name ?? '-' }}
                    @elseif(count($list->users) > 1)
                      <img style="height: 20px" data-id="{{$list->id}}" data-micromodal-toggle="modal-show-assigned-customers-list" src="/assets/images/customer-list-icon.svg">
                    @else
                      {{__('crm.not_assigned')}}
                    @endif
                  </div>
                </div>
                <div class="col-sm-5 mt-2 mb-2">
                  <div class="record-title">{{__('crm.action')}}</div>
                  <button class="return-call-list-js crm-table-mobile-record-text crm-table-status" data-call-list-id="{{$list->id}}">{{__('crm.from_archive')}}</button>
                </div>
              </div>
            </div>
          @endforeach
        </div>

        <div data-tab="delete">
          <div class="d-flex justify-content-between">
            <label class="d-none1">
              <input type="checkbox" id="delete-mark-all">
              Markera alla
            </label>
            <button class="crm-table-mobile-record-text crm-table-status btn-return-delete-archive-lists mb-2 ml-1 mr-1">Återuppta från papperskorg</button>
          </div>
          <table class="crm-table d-none d-sm-table">

            <thead>
            <th style="width: 50px"></th>
            <th>{{__('crm.call-list')}}</th>
            {{-- <th></th> --}}
            <th>{{__('order.info.created_at')}}</th>
            <th>{{__('crm.user')}}</th>
            <th>{{__('crm.action')}}</th>
            </thead>

            <tbody id="desktop-version-table" class="company-table">
            @foreach($callListDelete as $list)
              <tr>
                <td>
                  <input class="checked-lists" type="checkbox" value="{{$list->id}}">
                </td>

                <td>
                  <span class="list-title mr-2">{{$list->name}}</span>
                </td>

                <td>
                  <span class="list-text mr-2">{{$list->created_at}}</span>
                </td>

                <td>
                  @if(count($list->users) === 1 )
                    {{ $list->users[0]->name ?? '-' }}
                  @elseif(count($list->users) > 1)
                    <img style="height: 20px" data-id="{{$list->id}}" data-micromodal-toggle="modal-show-assigned-customers-list" src="/assets/images/customer-list-icon.svg">
                  @else
                    {{__('crm.not_assigned')}}
                  @endif
                </td>

                <td>
                  <button class="return-deleted-call-list-js crm-table-mobile-record-text crm-table-status" data-call-list-id="{{$list->id}}">{{__('crm.from_delete')}}</button>
                </td>
              </tr>
            @endforeach
            </tbody>
          </table>

          @foreach($callListDelete as $list)
            <div class="record-item d-sm-none">
              <div class="d-flex flex-wrap" data-id="{{$list->id}}">
                <div class="col-sm-5 mt-2 mb-2">
                  <div class="record-title">{{__('crm.name')}}</div>
                  <div class="crm-table-mobile-record-text">{{$list->name}}</div>
                </div>
                <div class="col-sm-5 mt-2 mb-2">
                  <div class="record-title">{{__('order.info.created_at')}}</div>
                  <div class="crm-table-mobile-record-text">{{$list->created_at}}</div>
                </div>
                <div class="col-sm-5 mt-2 mb-2">
                  <div class="record-title">{{__('crm.user')}}</div>
                  <div class="crm-table-mobile-record-text">
                    @if(count($list->users) === 1 )
                      {{ $list->users[0]->name ?? '-' }}
                    @elseif(count($list->users) > 1)
                      <img style="height: 20px" data-id="{{$list->id}}" data-micromodal-toggle="modal-show-assigned-customers-list" src="/assets/images/customer-list-icon.svg">
                    @else
                      {{__('crm.not_assigned')}}
                    @endif
                  </div>
                </div>
                <div class="col-sm-5 mt-2 mb-2">
                  <div class="record-title">{{__('crm.action')}}</div>
                  <button class="return-deleted-call-list-js crm-table-mobile-record-text crm-table-status" data-call-list-id="{{$list->id}}">{{__('crm.from_archive')}}</button>
                </div>
              </div>
            </div>
          @endforeach
        </div>

        <div id="no_data_block" class="d-none p-2 text-center">No data</div>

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
          <button class="modal__close" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <main class="modal__content" id="modal-show-assigned-customers-list-content">
          <div id="list-of-list-assigned-customers">

            <table class="crm-table">

              <thead>
                <th>{{__('crm.customers_list')}}</th>
                <th></th>
              </thead>

              @foreach($callList as $list)
                <tbody class="company-table d-none" data-list-id="{{ $list->id }}" data-is-active="false">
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
          {{-- <button onclick="moveToInProgress(event)">Move to in progress</button> --}}
          {{-- <button type="submit" onclick="statusCompany(event)">Save</button> --}}
          <button type="submit" id="btn-save-users-list" class="modal__btn mr-2" style="background: #2984D9; color: #fff;">{{__('crm.save')}}</button>
          <button class="modal__btn" data-micromodal-close aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
        </footer>
      </div>
    </div>
  </div>

  <div class="modal micromodal-slide" id="modal-add-new-assign" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-add-new-assign-title">
        <header class="modal__header">
          <h2 class="crm-modal-title" id="modal-add-new-assign-title">
            {{__('crm.cancel')}}
          </h2>
          <button class="modal__close" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <main class="modal__content" id="modal-add-new-assign-content">
          <div class="crm-modal-tabs">
            <div class="crm-modal-tabs-body">
              <form action="{{route(locale() . '.assign-callList')}}" method="POST">
                @csrf
                <div class="mt-4">
                    <div class="mb-2">
                      {{__('crm.assigned_to')}}
                    </div>
                    <div>
                      <div class="mt-xl-0 customer-select-wrapper header-cart" style="z-index: 1">
                        <div id='crm-assign-seller-search-icon' data-icon="&#xf002"></div>
                        <select id="crm-assign-sellers"  class="form-input" aria-label="Customer" name="selected_sellers[]" multiple="multiple" >
                          <option value="">
                            {{ __('seller.choose_client') }}
                          </option>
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
        </main>
        <footer class="modal__footer">
          <button class="modal__btn mr-2 save-js" type="submit"  style="background: #2984D9; color: #fff;">{{__('crm.save')}}</button>
          <button class="modal__btn" data-micromodal-close aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
        </footer>
      </div>
    </div>
  </div>

  <div class="modal micromodal-slide" id="modal-import-call-list" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-import-call-list-title" style="overflow: hidden">
        <header class="modal__header">
          <h2 class="modal__title" id="modal-import-call-list-title">
            {{__('crm.upload_file')}}
          </h2>
          <button class="modal__close" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <main class="modal__content" id="modal-import-call-list-content">
          <div>
            <form id="form-import-call-list" action="{{ route(locale() . '.import') }}" method="POST" enctype="multipart/form-data">
              @csrf

              <div class="field__wrapper">
                <input
                  type="file"
                  name="importFile"
                  id="import-call-list"
                  class="field field__file"
                  multiple
                >

                <label class="field__file-wrapper" for="import-call-list">
                  <div class="field__file-fake">{{__('crm.no_file_selected')}}</div>
                  <div class="field__file-button">{{__('crm.choose')}}</div>
                </label>
              </div>

            </form>
          </div>
        </main>
        <footer class="modal__footer">
          <button class="modal__btn mr-2" style="background: #2984D9; color: #fff;" form="form-import-call-list">{{__('crm.import_user_data')}}</button>
          <button class="modal__btn" data-micromodal-close aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
        </footer>
      </div>
    </div>
  </div>

  @push('scripts')
    <script>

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

      const showTab = (hash) => {
        if (hash == '') {
          location.hash = 'call_lists'
          hash = location.hash
        }

        const arrOfSimbols =  hash.split('')
        arrOfSimbols.shift()
        const tabName = arrOfSimbols.join('')
        const tabs = document.querySelectorAll('a[data-show-tab]')
        const tabsBlocks = document.querySelectorAll('[data-tab]')

        for (let i = 0; i < tabs.length; i++) {
          if (tabsBlocks[i].dataset.tab === tabName) {
            tabsBlocks[i].classList.remove('d-none')
          } else {
            tabsBlocks[i].classList.add('d-none')
          }

          if (tabs[i].getAttribute('href') === hash) {
            tabs[i].classList.add('active')
          } else {
            tabs[i].classList.remove('active')
          }
        }
      }

      showTab(location.hash)

      const tabs = document.querySelectorAll('a[data-show-tab]')
      tabs.forEach(tab => {
        tab.addEventListener('click', () => {
          showTab(tab.getAttribute('href'))
        })
      })

      $.ajaxSetup({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
      });

      const softDeleteHandler = () => {
        $('.soft-delete-js').on('click', function (e) {
          e.target.classList.add('disabled-block')
          let callListsId = $(this).data('call-list-id');
          $.ajax({
            type: 'POST',
            url: '{{ route(locale() . '.soft-delete')}}',
            data: {
              _token: "{{ csrf_token() }}",
              call_list_id: callListsId,
            },
            success: function (data) {
              console.log(data)
              location.reload()
            }
          });
        });
      }

      softDeleteHandler();

      const softArchiveHandler = () => {
        $('.soft-archive-js').on('click', function (e) {
          e.target.classList.add('disabled-block')
          let callListsId = $(this).data('call-list-id');
          $.ajax({
            type: 'POST',
            url: '{{ route(locale() . '.soft-archive')}}',
            data: {
              _token: "{{ csrf_token() }}",
              call_list_id: callListsId,
            },
            success: function (data) {
              console.log(data)
              location.reload()
            }
          });
        });
      }

      softArchiveHandler();

       // mark callLists
      $('#calllist-mark-all').on('click', function () {
        let mark = $(this).prop('checked');
        getTablesInputs('call_lists').each(function(index, element) {
          $(element).prop('checked', mark);
        })
      });
      $('#archive-mark-all').on('click', function () {
        let mark = $(this).prop('checked');
        getTablesInputs('archive').each(function(index, element) {
          $(element).prop('checked', mark);
        })
      });
      $('#delete-mark-all').on('click', function () {
        let mark = $(this).prop('checked');
        getTablesInputs('delete').each(function(index, element) {
          $(element).prop('checked', mark);
        })
      });
      // end mark CallList

      $('.btn-archive-lists').on('click', function(e) {
        let ids = getCheckedInputs('call_lists');
        if (ids.length === 0) {
          return confirm('Select Call List!');
        }
        e.target.classList.add('disabled-block')
        $.ajax({
          type: 'POST',
          url: '{{ route(locale() . '.soft-archive')}}',
          data: {
            _token: "{{ csrf_token() }}",
            call_list_ids: ids,
          },
          success: function (data) {
            console.log(data)
            location.reload()
          }
        });
      });
      $('.btn-delete-lists').on('click', function(e) {
        let ids = getCheckedInputs('call_lists');
        if (ids.length === 0) {
          return confirm('Select Call List!');
        }
        e.target.classList.add('disabled-block')
        $.ajax({
          type: 'POST',
          url: '{{ route(locale() . '.soft-delete')}}',
          data: {
            _token: "{{ csrf_token() }}",
            call_list_ids: ids,
          },
          success: function (data) {
            console.log(data)
            location.reload()
          }
        });
      });

      $('.btn-remove-archive-lists').on('click', function(e) {
        let ids = getCheckedInputs('archive');
        if (ids.length === 0) {
          return confirm('Select Call List!');
        }
        e.target.classList.add('disabled-block')
        $.ajax({
          type: 'POST',
          url: '{{ route(locale() . '.return-call-list')}}',
          data: {
            _token: "{{ csrf_token() }}",
            call_list_ids: ids,
          },
          success: function (data) {
            console.log(data)
            location.reload()
          }
        });
      });
      $('.btn-return-delete-archive-lists').on('click', function(e) {
        let ids = getCheckedInputs('delete');
        if (ids.length === 0) {
          return confirm('Select Call List!');
        }
        e.target.classList.add('disabled-block')
        $.ajax({
          type: 'POST',
          url: '{{ route(locale() . '.return-deleted-call-list')}}',
          data: {
            _token: "{{ csrf_token() }}",
            call_list_ids: ids,
          },
          success: function (data) {
            console.log(data)
            location.reload()
          }
        });
      });

      {{--$('.return-call-list-js').on('click', function () {--}}
      {{--  let callListsId = getCheckedInputs('call_lists');--}}

      {{--  console.log('return-call-list');--}}

      {{--  $.ajax({--}}
      {{--    type: 'POST',--}}
      {{--    url: '{{ route(locale() . '.return-call-list')}}',--}}
      {{--    data: {--}}
      {{--      _token: "{{ csrf_token() }}",--}}
      {{--      call_list_id: callListsId,--}}
      {{--    },--}}
      {{--    success: function (data) {--}}
      {{--      console.log(data)--}}
      {{--      location.reload()--}}
      {{--    }--}}
      {{--  });--}}
      {{--});--}}

      const getTablesInputs = (tabName) => {
        return $("div").find("[data-tab='"+tabName+"']").find('.checked-lists');
      };

      const getCheckedInputs = (tabName) => {
        let ids = [];
        getTablesInputs(tabName).each(function(index, element) {
          if ($(element).prop('checked') === true) {
            ids.push($(element).val());
          }
        });
        return ids;
      };


      $('.return-call-list-js').on('click', function (e) {
        e.target.classList.add('disabled-block')
        let callListsId = $(this).data('call-list-id');

        console.log('return-call-list');

        $.ajax({
          type: 'POST',
          url: '{{ route(locale() . '.return-call-list')}}',
          data: {
            _token: "{{ csrf_token() }}",
            call_list_id: callListsId,
          },
          success: function (data) {
            console.log(data)
            location.reload()
          }
        });
      });
      $('.return-deleted-call-list-js').on('click', function (e) {
        let callListsId = $(this).data('call-list-id');

        e.target.classList.add('disabled-block')

        console.log('return-call-list');

        $.ajax({
          type: 'POST',
          url: '{{ route(locale() . '.return-deleted-call-list')}}',
          data: {
            _token: "{{ csrf_token() }}",
            call_list_id: callListsId,
          },
          success: function (data) {
            console.log(data)
            location.reload()
          }
        });
      });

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



      // fetchCallList();

      $('.save-js').on('click', function (e){
        e.preventDefault();
        e.stopPropagation();
        var callListsIds = $(".checked-lists:checked").map(function () {
          return $(this).val();
        }).get();

        if (callListsIds.length == 0) {
          alert('Select calllist')
        }

        const sellers = $('#crm-assign-sellers').val()
        if (sellers.length == 0) {
          $('.select2-selection.select2-selection--multiple').css('border', '1px solid red')
          return
        }

        setModalDisabledOnSubmit('modal-add-new-assign')

        $.ajax({
          type: 'POST',
          url: '{{ route(locale() . '.assign-callList')}}',
          data: {
            _token: "{{ csrf_token() }}",
            call_lists_ids: callListsIds,
            sellers: $('#crm-assign-sellers').val()
          },
          success: function (data) {
            console.log(data)
            fetchCallList()
            setModalDisabledOnSubmit('modal-add-new-assign', false)
            MicroModal.close('modal-add-new-assign');
          },
          error: function (err) {
            setModalDisabledOnSubmit('modal-add-new-assign', false)
          }
        });
      })

      const modalHendler = () => {
        const modalCustomSelector = 'data-micromodal-toggle';
        document.querySelectorAll('[' + modalCustomSelector + ']').forEach( (element) => {
          element.addEventListener('click', (event) => {
            event.preventDefault();
            const modalCustomId = event.target.closest('[' + modalCustomSelector + ']').getAttribute(modalCustomSelector);
            const listOfLists = document.getElementById('list-of-list-assigned-customers')
            const currentCustomers = listOfLists.querySelector(`[data-list-id='${element.dataset.id}']`)

            hideUserFromHtmlHandler()

            currentCustomers.classList.remove('d-none')
            currentCustomers.dataset.isActive = true

            MicroModal.show(modalCustomId, {
              disableScroll: true,
              awaitCloseAnimation: true,
              onClose: () => {
                setTimeout(() => {
                  listOfLists
                  .querySelectorAll('tbody[data-list-id]')
                  .forEach(element => {
                    element.classList.add('d-none')
                    currentCustomers.dataset.isActive = false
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
              }
            });
          });
        });
      }

      modalHendler()

      const hideUserFromHtmlHandler = () => {
        const users = document.querySelectorAll('[data-user-id]')
        users.forEach(item => {
          const cross = item.querySelector('.fas.fa-times')
          cross.addEventListener('click', () => {
            item.classList.add('to-delete-js-css')
          })
        })
      }

      const btnSendAssignedUsersList = document.getElementById('btn-save-users-list')
      btnSendAssignedUsersList.addEventListener('click', (event) => {
        event.preventDefault()
        setModalDisabledOnSubmit('modal-show-assigned-customers-list')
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
            const users = document.querySelectorAll('[data-user-id]')
            users.forEach(item => {
              if (item.classList.contains('to-delete-js-css')) {
                item.remove()
              } else if (item.classList.contains('to-add-js-css')) {
                item.classList.remove('to-add-js-css')
              }
            })
            fetchCallList()
            setModalDisabledOnSubmit('modal-show-assigned-customers-list', false)
            MicroModal.close('modal-show-assigned-customers-list')
          },
          error: function (err) {
            setModalDisabledOnSubmit('modal-show-assigned-customers-list', false)
          }
        })
      })

      MicroModal.init({
        onClose: (modal) => {
          if (modal.id === 'modal-add-new-assign') {
            $("#crm-assign-sellers").select2("val", "0");
            $('.select2-selection.select2-selection--multiple').css('border', '1px solid rgba(196, 196, 196, 0.6)')
          }
        }
      })

      function fetchCallList(query = '') {
        $.ajax({
          url:"{{route(locale() . '.live-search')}}",
          method:"POST",
          data:{query:query},
          dataType:'json',
          success:function (data) {
            console.log(data, 'data');

            if (data.length == 0) {
              document.getElementById('no_data_block').classList.remove('d-none')
              $('#desktop-version-table').empty()
              $('#mobile-version-table').empty()
            } else {
              renderCalllists(data)
              document.getElementById('no_data_block').classList.add('d-none')
            }

            modalHendler()
          }
        })
      }

      $(document).on('keyup', '#search', function(){
        fetchCallList($(this).val());
      });

      const renderCalllists = (list) => {
        console.log(list);

        let desctopList = '',
          mobileList = ''
        list.forEach(item => {
          let usersInfoContent = ''
          if (item.users.length === 1) {
            usersInfoContent = item.users[0].name
          } else if (item.users.length > 1) {
            usersInfoContent = `<img style="height: 20px" data-id="${item.id}" data-micromodal-toggle="modal-show-assigned-customers-list" src="/assets/images/customer-list-icon.svg">`
          } else {
            usersInfoContent = "{{__('crm.not_assigned')}}"
          }

          desctopList +=
            `<tr>
              <td>
                <input class="checked-lists" type="checkbox" value="${item.id}">
              </td>

              <td>
                <span class="list-title mr-2">${item.name}</span>
              </td>

              <td>
                <span class="list-text mr-2">${moment(item.created_at).format('YYYY-MM-DD hh:mm:ss')}</span>
              </td>
              <td>
                ${usersInfoContent}
              </td>
              <td>
                <button class="soft-delete-js crm-table-mobile-record-text crm-table-status" data-call-list-id="${item.id}">{{__('crm.to_archive')}}</button>
              </td>
            </tr>`

          mobileList +=
            `<div class="record-item d-sm-none">
              <div class="d-flex flex-wrap" data-id="${item.id}">
                <div class="col-sm-5 mt-2 mb-2">
                  <div class="record-title">{{__('crm.name')}}</div>
                  <div class="crm-table-mobile-record-text">${item.name}</div>
                </div>

                <div class="col-sm-5 mt-2 mb-2">
                  <div class="record-title">{{__('order.info.created_at')}}</div>
                  <div class="crm-table-mobile-record-text">${moment(item.created_at).format('YYYY-MM-DD hh:mm:ss')}</div>
                </div>

                <div class="col-sm-5 mt-2 mb-2">
                  <div class="record-title">{{__('crm.user')}}</div>
                  <div class="crm-table-mobile-record-text">
                  ${usersInfoContent}
                  </div>
                </div>

                <div class="col-sm-5 mt-2 mb-2">
                  <div class="record-title">{{__('order.info.created_at')}}</div>
                  <div class="crm-table-mobile-record-text">
                    <button class="soft-delete-js crm-table-mobile-record-text crm-table-status" data-call-list-id="${item.id}">{{__('crm.to_archive')}}</button>
                  </div>
                </div>
              </div>
            </div>`
        })

        $('#desktop-version-table').empty()
        $('#desktop-version-table').html(desctopList)


        $('#mobile-version-table').empty()
        $('#mobile-version-table').html(mobileList)

        // тут нужно перересовать модалки

        modalHendler()
        renderModalTable(list)
        softDeleteHandler()
      }

      const renderModalTable = (listOfCalllists) => {
        const listOfListAssignedCustomers = document.getElementById('list-of-list-assigned-customers')
        const table = listOfListAssignedCustomers.querySelector('table')
        const tbody = listOfListAssignedCustomers.querySelectorAll('tbody.company-table')

        for (let i = 0; i < tbody.length; i++) {
          tbody[i].remove()
        }

        const toPrintBodies = listOfCalllists.map(list => {
          let body =
          `<tbody class="company-table d-none" data-list-id="${list.id}" data-is-active="false">`
          list.users.forEach(user => {
            body +=
            `<tr data-user-id="${user.id}">
              <td>
                <span class="list-title mr-2">${user.name}</span>
              </td>
              <td style="padding-left: 15px; width: 45px;"><img src="/assets/images/heroicons/solid/x-mark.svg" class="heroicon" alt=""></td>
            </tr>`
          })
          body += '</tbody>'

          return body
        })

        toPrintBodies.forEach(item => {
          $(table).append(item)
        })
      }

      document.getElementById('form-import-call-list').addEventListener('submit', e => {
        setModalDisabledOnSubmit('modal-import-call-list')
      })

    </script>
  @endpush
@endsection

