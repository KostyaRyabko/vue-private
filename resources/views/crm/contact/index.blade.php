@extends('layouts.app')

@section('content')
  <div class="wrapper">
    <div class="crm-container">

      <div class="main-part crm-box">

        <div class="crm-box-top-part justify-content-start">
          <div id="arrow-back" onclick="returnToCompanyPage()" style="width: 20px" class="crm-step-back">
            <svg width="16" height="12" viewBox="0 0 16 12" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M16 5L3.83 5L7.41 1.41L6 0L0 6L6 12L7.41 10.59L3.83 7L16 7V5Z" fill="#2984D9"/>
            </svg>
          </div>

          <div class="ml-3">
            <a href="{{ route(locale() . '.get-company') }}/{{ $companyContact->id }}">
              {{ $companyContact->name }}
            </a>
          </div>
        </div>

        <table id="crm-desktop-table" class="crm-table d-none d-sm-table mt-4">
          <thead>
            <th>{{__('crm.name')}}</th>
            <th>{{__('crm.email')}}</th>
            <th>{{__('crm.phone')}}</th>
            <th>{{__('crm.status')}}</th>
          </thead>
          <tbody class="company-table">
              <tr>
                <td>{{ $contact->name }}</td>
                <td>{{ $contact->email }}</td>
                <td>{{ $contact->phone_number }}</td>
                <td class="status">
                  <button class="crm-table-status" data-device="desktop" data-micromodal-trigger="modal-change-status" style="background: {{ $contact->status['color'] ?? "transparent"}}">{{ $contact->status['name']  ?? __('crm.no_status') }}</button>
                </td>
              </tr>
          </tbody>
        </table>

        <div class="record-item d-sm-none mt-3" style="cursor: pointer">
          <div class="d-flex flex-wrap">
            <div class="col-sm-5 mt-2 mb-2">
              <div class="record-title">{{__('crm.name')}}</div>
              <div class="crm-table-mobile-record-text">{{ $contact->name }}</div>
            </div>

            <div class="col-sm-5 mt-2 mb-2">
              <div class="record-title">{{__('crm.email')}}</div>
              <div class="crm-table-mobile-record-text">{{ $contact->email }}</div>
            </div>

            <div class="col-sm-5 mt-2 mb-2">
              <div class="record-title">{{__('crm.phone')}}</div>
              <div class="crm-table-mobile-record-text">{{ $contact->phone_number }}</div>
            </div>

            <div class="col-sm-5 mt-2 mb-2">
              <div class="record-title">{{__('crm.action')}}</div>
              <div class="crm-table-mobile-record-text">
                <button
                  class="crm-table-status"
                  data-device="desktop"
                  data-micromodal-trigger="modal-change-status"
                >
                  {{ $contact->status['name']  ?? 'no status' }}
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="crm-company-tabs mt-4">
          <div class="crm-company-tabs-item d-flex flex-wrap mb-2">
            <div class="mr-3">
              <a class="crm-company-info-tab mb-3" href="#files" data-show-tab="files">{{__('crm.files')}}</a>
            </div>

            <div class="mr-3">
              <a class="crm-company-info-tab mb-3" href="#history" data-show-tab="history">{{__('crm.history')}}</a>
            </div>
          </div>

          <div class="crm-company-tabs-body">
            <input type="hidden" class="contact_id" name="contact_id" value="{{$contact->id}}">
            <div data-tab="files" class="d-none">
              <div class="uploaded-file-form">

                <form class="mt-3" id="upload-files-contact-form" action="{{ route(locale() . '.upload-files-contact') }}" method="post" enctype="multipart/form-data">
                  @csrf
                  <input type="hidden" name="entity_id" value="{{ $contact->id }}">
                  {{-- <input type="file" name="uploaded_files[]" multiple/> --}}
                  <div class="field__wrapper">
                    <input
                      type="file"
                      name="uploaded_files[]"
                      id="import-call-list"
                      class="field field__file"
                      multiple
                    >
                    <label class="field__file-wrapper" for="import-call-list">
                      <div class="field__file-fake">{{__('crm.no_file_selected')}}</div>
                      <div class="field__file-button">{{__('crm.choose')}}</div>
                    </label>
                  </div>
                  <div class="text-center mt-4">
                    <button type="submit" class="button is-accent">{{__('crm.upload_file')}}</button>
                  </div>
                </form>

                <table class="crm-table d-none d-sm-table mt-4">
                  <thead>
                    <th>{{__('crm.files')}}</th>
                    <th>{{__('crm.name')}}</th>
                    <th>{{__('crm.action')}}</th>
                  </thead>
                  <tbody>
                    @foreach($contact->files as $file)
                      <tr data-file-id="{{ $file->id }}">
                        <td>{{$file->file_name}}</td>
                        <td>{{$file->user_name}}</td>
                        <td width="45" class="action-icon">
                          <a href="{{route(locale() . '.remove-file-upload-file-contact',[$file->id, $contact->id])}}">
                            <img
                              src="/assets/images/delete_icon.svg"
                              data-micromodal-toggle="modal-remove-file"
                              data-link="{{route(locale() . '.remove-file-upload-file-contact',[$file->id, $contact->id])}}"
                              alt=""
                            >
                          </a>
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>

                @foreach($contact->files as $file)
                  <div class="record-item d-sm-none mt-3" data-file-id="{{ $file->id }}" style="cursor: pointer">
                    <div class="d-flex flex-wrap">
                      <div class="col-sm-5 mt-2 mb-2">
                        <div class="record-title">{{__('crm.files')}}</div>
                        <div class="crm-table-mobile-record-text">{{$file->file_name}}</div>
                      </div>

                      <div class="col-sm-5 mt-2 mb-2">
                        <div class="record-title">{{__('crm.name')}}</div>
                        <div class="crm-table-mobile-record-text">{{$file->user_name}}</div>
                      </div>

                      <div class="col-sm-5 mt-2 mb-2">
                        <div class="record-title">{{__('crm.action')}}</div>
                        <div class="crm-table-mobile-record-text">
                          {{-- <a href="{{route(locale() . '.remove-file-upload-file-contact',[$file->id, $contact->id])}}">Remove file</a>  --}}
                          <a href="{{route(locale() . '.remove-file-upload-file-contact',[$file->id, $contact->id])}}">
                            <img
                              src="/assets/images/delete_icon.svg"
                              data-micromodal-toggle="modal-remove-file"
                              data-link="{{route(locale() . '.remove-file-upload-file-contact',[$file->id, $contact->id])}}"
                              alt=""
                            >
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>

            </div>

            <div data-tab="history" class="d-none">
              @if(count($histories) > 0)
                <table class="crm-table d-none d-lg-table">
                  <thead>
                    <th>{{__('crm.action_date')}}</th>
                    <th>{{__('crm.user')}}</th>
                    <th>{{__('crm.type')}}</th>
                    <th>{{__('crm.description')}}</th>
                  </thead>
                  <tbody>
                  @foreach($histories as $history)
                    <tr>
                      <td>{{$history->created_at}}</td>
                      <td>{{$history->user}}</td>
                      <td>
                        {{$history->action}}
                      </td>
                      <td>
                        {{$history->comment}}:
                        @if($history->action === \App\Http\Controllers\CRM\CallListController::ACTION_UPDATE)
                          <span style="background-color: indianred; color: #fff; padding: 3px; border-radius: 4px;">{{$history->original_state ?? '-'}}</span>  ändra till  <span style="background-color: rgba(38, 194, 129, .9); color: #fff; padding: 3px; border-radius: 4px;"> {{$history->changes_state}}</span>
                        @elseif($history->action === \App\Http\Controllers\CRM\CallListController::ACTION_REMOVE)
                          <span style="background-color: indianred; color: #fff; padding: 3px; border-radius: 4px;">{{$history->original_state ?? '-'}}</span>
                        @else
                          <span style="background-color: rgba(38, 194, 129, .9); color: #fff; padding: 3px; border-radius: 4px;"> {{$history->changes_state ?? '-'}}</span>
                        @endif
                      </td>
                    </tr>
                  @endforeach
                  </tbody>
                </table>

                @foreach($histories as $history)
                  <div class="record-item d-lg-none">
                    <div class="d-flex flex-wrap">
                      <div class="col-lg-1 col-md-4 mt-2 mb-2">
                        <div class="record-title">{{__('crm.type')}}</div>
                        <div class="crm-table-mobile-record-text">
                          @if ($history->action == 'insert')
                            create
                          @else
                            {{$history->action}}
                          @endif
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
                            <span style="background-color: indianred; color: #fff; padding: 3px; border-radius: 4px;">{{$history->original_state ?? '-'}}</span>  ändra till  <span style="background-color: rgba(38, 194, 129, .9); color: #fff; padding: 3px; border-radius: 4px;"> {{$history->changes_state}}</span>
                          @elseif($history->action === \App\Http\Controllers\CRM\CallListController::ACTION_REMOVE)
                            <span style="background-color: indianred; color: #fff; padding: 3px; border-radius: 4px;">{{$history->original_state ?? '-'}}</span>
                          @else
                            <span style="background-color: rgba(38, 194, 129, .9); color: #fff; padding: 3px; border-radius: 4px;"> {{$history->changes_state ?? '-'}}</span>
                          @endif
                        </div>
                      </div>
                    </div>
                  </div>
                @endforeach
              @else
                <div class="text-center">
                  {{__('crm.no_history')}}
                </div>
              @endif

{{--              @if(!empty($comment_form_todo))--}}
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
          </div>
        </div>

      </div>
    </div>

    <div class="modal micromodal-slide" id="modal-add-new-comment" aria-hidden="true">
      <div class="modal__overlay" tabindex="-1">
        <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-add-new-comment">
          <header class="modal__header">
            <h2 class="crm-modal-title" id="modal-add-new-comment">
              {{__('crm.add_new_comment')}}
            </h2>
            <button class="modal__close" aria-label="Close modal" data-micromodal-close></button>
          </header>
          <main class="modal__content" id="modal-add-new-comment">
            <form id="form_add_new_comment" class="row" action="{{route(locale() . '.add-new-comment')}}" method="POST">
              @csrf
              <input type="hidden" name="contact_id" value="{{ $contact->id }}">

              <div class="col-12">
                <label>{{__('crm.comment')}}</label>
                <input id="comment" type="text" name="comment" class="form-input">
              </div>

            </form>
          </main>
          <footer class="modal__footer">
            <button
              type="submit"
              form="form_add_new_comment"
              style="background: #2984D9; color: #fff;"
              class="delete-status modal__btn mr-2"
            >
              {{__('crm.save')}}
            </button>
            <button class="modal__btn" data-micromodal-close aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
          </footer>
        </div>
      </div>
    </div>

    <div class="modal micromodal-slide" id="modal-change-comment" aria-hidden="true">
      <div class="modal__overlay" tabindex="-1">
        <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-change-comment-title">
          <header class="modal__header">
            <h2 class="crm-modal-title" id="modal-change-comment-title">
              {{__('crm.change_comment')}}
            </h2>
            <button class="modal__close" aria-label="Close modal" data-micromodal-close></button>
          </header>
          <main class="modal__content" id="modal-change-comment-content">
            <div>
              <form id="form-comment-change" class="row" action="{{route(locale() . '.edit-comment')}}" method="POST">
                <input type="hidden" class="comment_id" name="comment_id">
                <input type="hidden" class="contact_id" name="contact_id" value="{{$contact->id}}">
                <div class="col">
                  <label>{{__('crm.comment')}}</label>
                  <input type="text" name="comment" id="comment" class="form-input">
                </div>
              </form>
            </div>
          </main>
          <footer class="modal__footer">
            <button type="submit" form="form-comment-change" style="background: #2984D9; color: #fff;" class="change-status modal__btn mr-2" value="Save new status">{{__('crm.save')}}</button>
            <button class="modal__btn" data-micromodal-close aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
          </footer>
        </div>
      </div>
    </div>

    <div class="modal micromodal-slide" id="modal-remove-comment" aria-hidden="true">
      <div class="modal__overlay" tabindex="-1">
        <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-remove-comment">
          <header class="modal__header">
            <h2 class="crm-modal-title" id="modal-remove-comment">
              {{__('crm.remove_status')}}
            </h2>
            <button class="modal__close" aria-label="Close modal" data-micromodal-close></button>
          </header>
          <main class="modal__content" id="modal-remove-comment">
            <div>
              <form id="form-status-delete" action="{{route(locale() . '.remove-comment')}}" method="POST">
                @csrf
                <input type="hidden" id="deleted-comment-id" name="comment_id">
                <input type="hidden" class="contact_id" name="contact_id" value="{{$contact->id}}">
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
            <button class="modal__btn" data-micromodal-close aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
          </footer>
        </div>
      </div>
    </div>

    <div class="modal micromodal-slide" id="modal-remove-file" aria-hidden="true">
      <div class="modal__overlay" tabindex="-1">
        <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-remove-file">
          <header class="modal__header">
            <h2 class="crm-modal-title" id="modal-remove-file-header">
              {{__('crm.remove_file')}}
            </h2>
            <button class="modal__close" aria-label="Close modal" data-micromodal-close></button>
          </header>
          <main class="modal__content" id="modal-remove-file-content">
            <div>
              <form id="form-file-delete" action="">
                @csrf
                <input type="hidden" id="deleted-comment-id" name="comment_id">
                <input type="hidden" class="contact_id" name="contact_id" value="{{$contact->id}}">
                <div>
                  <div class="mb-2">
                    {{__('crm.are_you_sure_you_want_to_delete_the_file')}} <strong>"<span id="name-of-the-deleted-file"></span>"</strong>?
                  </div>
                </div>
              </form>
            </div>
          </main>
          <footer class="modal__footer">
            <button type="submit" form="form-file-delete" style="background: #2984D9; color: #fff;" class="delete-status modal__btn mr-2" value="Save new status">{{__('crm.remove')}}</button>
            <button class="modal__btn" data-micromodal-close aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
          </footer>
        </div>
      </div>
    </div>

    <div class="modal micromodal-slide" id="modal-change-status" aria-hidden="true">
      <div class="modal__overlay" tabindex="-1">
        <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-1-title">
          <header class="modal__header">
            <h2 class="modal__title" id="modal-change-status-title">
              {{__('crm.change_status')}}
            </h2>
            <button class="modal__close" aria-label="Close modal" data-micromodal-close></button>
          </header>
          <main class="modal__content" id="modal-change-status-content">
            <div>

              <div id="change-status-modal-company-name">
                {{__('crm.company_name')}}
              </div>

              <form id="change-status-form" action="{{route(locale() . '.change-contact-status')}}">
                <input type="hidden" id="contact_id" name="contact_id" value="{{ $contact->id }}">

                <div class="mt-4">
                  <label for="crm-choose-company-status">{{__('crm.status')}}</label>
                  <div>
                    <select id="crm-choose-company-status" class="form-input status-list" aria-label="Customer" name="status">
                      @foreach($statusList as $status)
                        <option value="{{$status->id}}">{{$status->name}}</option>
                      @endforeach
                    </select>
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
            <button class="modal__btn mr-2" type="submit" onclick="statusCompany(event)" style="background: #2984D9; color: #fff;">{{__('crm.save')}}</button>
            <button class="modal__btn" data-micromodal-close aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
          </footer>
        </div>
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

      function returnToCompanyPage() {
        const prevPage = document.referrer,
          curPage = document.location

        const callList = "{{route(locale() . '.call-list')}}",
          inProgress = "{{route(locale() . '.in-progress')}}",
          inCustomer = "{{route(locale() . '.in-customer')}}",
          getCompany = "{{route(locale() . '.get-company')}}"

        if ('' == prevPage || new URL(prevPage).hostname !== new URL(curPage).hostname) {
          console.log('came from outside')
          location.href = callList
        } else if ( new URL(prevPage).pathname == new URL(inProgress).pathname ) {
          console.log('in progress')
          location.href = inProgress
        } else if ( new URL(prevPage).pathname == new URL(inCustomer).pathname ) {
          console.log('in customer')
          location.href = inCustomer
        } else if (new URL(prevPage).pathname.includes(new URL(getCompany).pathname)) {
          console.log('isBackToCompanyPage')
          let idCompany = localStorage.getItem('isBackToCompanyPage');
          location.href= getCompany + '/' + idCompany + '#contacts'
        } else {
          console.log('other')
          location.href = callList
        }
      }

      $('#form_add_new_comment').on('submit', (e) => {
        e.preventDefault()
        let contactId = $('.contact_id').val();
        let comment = $('#comment').val();
        $.ajax({
          type: 'POST',
          url: "{{ route(locale().'.add-new-comment')}}",
          data: {
            _token: "{{ csrf_token() }}",
            contact_id: contactId,
            comment: comment,
            entity: 'contact',
          },
          success: function (data) {
            console.log(data, 'data');

            // desktop
            $('#table-comments-desktop').append(`
              <tr data-comment-id="${data.id}">
                <td>${data.created_at}</td>
                <td>${data.user_name}</td>
                <td></td>
                <td>${ comment || '-'  }</td>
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
                    <div class="crm-table-mobile-record-text">${ comment || '-'  }</div>
                  </div>

                  <div class="col-sm-5 mt-2 mb-2">
                    <div class="record-title">{{__('crm.action')}}</div>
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

            MicroModal.close('modal-add-new-comment')
            modalHendler()
          }
        })
      })

      $('#form-comment-change').on('submit', (e) => {
        e.preventDefault()
        let commentId = $('#form-comment-change').find('.comment_id').val();
        let comment = $('#form-comment-change #comment').val();
        let contactId = $('#form-comment-change').find('.contact_id').val();

        $.ajax({
          type: 'POST',
          url: "{{ route(locale().'.edit-comment')}}",
          data: {
            _token: "{{ csrf_token() }}",
            comment_id: commentId,
            comment: comment,
            contact_id:contactId,
          },
          success: function (data) {
            console.log(data, 'data');

            // desktop
            const tr = document.querySelector(`tr[data-comment-id="${commentId}"]`)
            tr.querySelectorAll('td')[3].innerText = comment

            // mobile
            const recordItem = document.querySelector(`div.record-item[data-comment-id="${commentId}"]`)
            recordItem.querySelectorAll('div.col-sm-5.mt-2.mb-2')[3]
              .querySelector('div.crm-table-mobile-record-text').
              innerText = comment

            MicroModal.close('modal-change-comment')
          }
        })
      })

      const showTab = (hash) => {
        if (hash == '') {
          location.hash = 'files'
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

      function statusCompany(e) {
        e.preventDefault();
        setModalDisabledOnSubmit('modal-change-status')
        $('#modal-change-status-content .status-list').val()
        var selectedOption = $('#modal-change-status-content .status-list').val();
        var idRowContact = $('#contact_id').val();
        var comment = $('#comment_status').val()
        $.ajax({
          type: 'POST',
          url: "{{ route(locale().'.change-contact-status')}}",
          data: {
            _token: "{{ csrf_token() }}",
            status_id: selectedOption,
            id: idRowContact,
            comment_status: comment
          },
          success: function (data) {
            console.log(data)

            const statusButton = document.querySelector('.crm-table-status')
            statusButton.style.background = data.status_color
            statusButton.innerHTML = data.status_name

            setModalDisabledOnSubmit('modal-change-status', false)
            MicroModal.close('modal-change-status')
            document.getElementById('change-status-form').reset()
          },
          error: function (err) {
            setModalDisabledOnSubmit('modal-change-status', false)
          }
        })
      }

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
            .querySelector('div.crm-table-mobile-record-text').
            innerText
        }

        return {id, comment}
      }

      const modalHendler = () => {
        const modalCustomSelector = 'data-micromodal-toggle';
        document.querySelectorAll('[' + modalCustomSelector + ']').forEach( (element) => {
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

              console.log(event.target, 'event.target')

              const form = modal.querySelector('#form-file-delete')

              console.log(form, 'form')

              form.setAttribute(
                'action',
                event.target.dataset.link
              )

              if (window.innerWidth > 575) {
                const tableRow = event.target.closest('tr')
                document.getElementById('name-of-the-deleted-file').innerText =
                  tableRow.querySelector('td').innerText
              } else {
                const recordItem = event.target.closest('.record-item.d-sm-none')
                const nameOfFile = recordItem.querySelector('.col-sm-5.mt-2.mb-2')
                  .querySelector('.crm-table-mobile-record-text')
                  .innerText
                document.getElementById('name-of-the-deleted-file').innerText = nameOfFile
              }

            }

            MicroModal.show(modalCustomId, {
              disableScroll: true,
              awaitCloseAnimation: true,
              onClose: (modal) => {
                if (modal.id === 'modal-add-new-status') {
                  document.getElementById("form-status-create").reset();
                }
                document.activeElement.blur();
              }
            });
          });
        });
      }

      modalHendler()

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

      $('#modal-remove-comment').on('submit', (e) => {
        e.preventDefault()
        let companyId = $('.contact_id').val();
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
            console.log(data, 'data');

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
        const form = e.target
          // document.getElementById('form-file-delete')
        let requestUrl = form.getAttribute('action')

        $.ajax({
          type: 'GET',
          url: requestUrl,
          success: function (data) {
            console.log(data, 'data');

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

      document.getElementById('upload-files-contact-form').addEventListener('submit', e => {
        const filesInput = document.getElementById('import-call-list')

        if (filesInput.value) {
          e.target.querySelector('button[type="submit"]').classList.add('disabled-block')
        } else {
          e.preventDefault()
          document.querySelector('.field__file-fake').style.border = '1px solid red'
        }
      })

    </script>
  @endpush
@endsection
