@extends('layouts.app')

@section('content')
  <div class="wrapper blitz-notifs">
    <div class="row">
      <div class="col-12">

      </div>
    </div>
  </div>
  <div class="p-3">
    <div class="wrapper crm-box main-part">
      @if (\App\Helpers\Helper::isAllowedRoles())
        <div class="field__wrapper m-0">
          <label class="field__file-wrapper justify-content-between" for="import-call-list">
            <div class="field__file-fake d-none">{{__('crm.no_file_selected')}}</div>
            <div class="files-search-wrapper">
              <input type="text" id="files-search" class="files-search" name="files-search" placeholder="{{ __('crm.search_files') }}">
            </div>
            <div class="d-flex flex-row mt-3 mt-md-0">
              <button id="toggle-favorites" data-show-favorites="false" class="field__folder-button mr-2" type="button" style="border: none">
                <img src="/assets/images/heroicons/outline/heart-files.svg" class="heroicon" alt="">
                {{__('crm.favorites')}}
              </button>
              <button class="field__folder-button mr-2" type="button" data-micromodal-trigger="modal-create-folder">
                <img src="/assets/images/heroicons/outline/folder-outline.svg" class="heroicon" alt="">
                {{__('crm.add_folder')}}
              </button>
              @if($folders->count())
                <button type="button" id="modal-upload-files-opening" class="field__file-button">
                  <img src="/assets/images/heroicons/outline/file.svg" class="heroicon" alt="">
                  {{__('crm.add_file')}}
                </button>
              @endif
            </div>
          </label>
        </div>
        @error('uploaded_files')
        <div class="message is-critic">{{ __($message) }}</div>
        @enderror
      @endif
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
  </div>

    @endsection
    @if (\App\Helpers\Helper::isAllowedRoles())
      @push('modals')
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
      @endpush

      @push('scripts')
        <script>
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
        <tr data-folder-id="${id}" class="${isNested ? 'open-folder' : ''}" ${isNested && !isFolderOpen ? 'style="display: none"' : ''} ${isNested ? `data-parent-folder-id="${parent_id}"` : ''}>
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
            })
              .catch(err => {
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
                      <a href="${file.download_url}" download>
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
            $('.files-search-wrapper').toggleClass('visibility-hidden', !shouldShow);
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

            updateTableVisibility($('#crm-desktop-table tbody').children().length !== 0)
          });
        </script>
  @endpush
  @endif
