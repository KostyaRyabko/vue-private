@extends('layouts.app')

@section('content')
  <div class="wrapper">
    <div class="crm-container">

      <div class="main-part crm-box">

        <div class="crm-box-top-part {{-- justify-content-end --}}">
          <a href="{{ route(locale() . '.index-settings') }}">Status</a>

          <button class="crm-btn btn-assign m-0" data-micromodal-toggle="modal-add-new-todo-type">{{__('crm.add')}}</button>
        </div>

        <table id="crm-desktop-table-todo-type" class="crm-table">
          <tbody class="company-table statuses">
            @forelse($todoTypeList as $todoType)
              <tr data-color="{{$todoType->color ?? ''}}" data-id="{{$todoType->id}}">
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
    </div>
  </div>

  <div class="modal micromodal-slide" id="modal-add-new-todo-type" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-add-new-todo-type-title">
        <header class="modal__header">
          <h2 class="crm-modal-title" id="modal-add-new-todo-type-title">
            {{__('crm.add_new_todo_type')}}
          </h2>
          <button class="modal__close" aria-label="Close modal" data-micromodal-close></button>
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
          <button class="modal__btn" data-micromodal-close aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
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
          <button type="submit" for="form-todo-type-change" style="background: #2984D9; color: #fff;" class="change-todo-type modal__btn mr-2">{{__('crm.save')}}</button>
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
          <button class="modal__close" aria-label="Close modal" data-micromodal-close></button>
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
          <button type="submit" for="form-todo-type-delete" style="background: #2984D9; color: #fff;" class="delete-todo-type modal__btn mr-2">{{__('crm.remove')}}</button>
          <button class="modal__btn" data-micromodal-close aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
        </footer>
      </div>
    </div>
  </div>

  @push('scripts')
    <script>
      $('.save-todo-type').on('click', function (event) {
        event.preventDefault();
        event.stopPropagation();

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
            $('.company-table.statuses').append(`
              <tr data-color="${data.color}" data-id="${data.id}">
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
            modalHendler()
          }
        })
      });

      $('.change-todo-type').on('click', function (event) {
        event.preventDefault();
        event.stopPropagation();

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

            const changedRow = document.querySelector(`tr[data-id='${id}']`)
            changedRow.firstChild.nextElementSibling.innerHTML = name

            const firstCol = changedRow.firstElementChild
            firstCol.style.borderColor = color
            changedRow.dataset.color = color

            modalHendler()
          }
        })
      });


      $('.delete-todo-type').on('click', function (event) {
        event.preventDefault();
        event.stopPropagation();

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
            $(`tr[data-id=${id}]`).remove()
          }
        })
      });

      const modalHendler = () => {
        const modalCustomSelector = 'data-micromodal-toggle';
        document.querySelectorAll('[' + modalCustomSelector + ']').forEach( (element) => {
          element.addEventListener('click', (event) => {
            event.preventDefault();
            const modalCustomId = event.target.closest('[' + modalCustomSelector + ']').getAttribute(modalCustomSelector);

            if (modalCustomId === 'modal-change-todo-type') {
              const modal = document.querySelector('#modal-change-todo-type')
              const inputs = modal.querySelectorAll('input')
              const tableRow = event.target.closest('tr')
              const id = tableRow.dataset.id

              inputs[1].value = id
              inputs[2].value = tableRow.firstChild.nextSibling.innerText
              inputs[3].value = tableRow.dataset.color
            } else if (modalCustomId === 'modal-remove-todo-type') {
              const modal = document.querySelector('#modal-remove-todo-type')
              const nameOfTheDeletedStatus = document.getElementById('name-of-the-deleted-todo-type')
              const tableRow = event.target.closest('tr')
              const inputId = modal.querySelector('input[name=id]')
              const id = tableRow.dataset.id

              inputId.value = id
              nameOfTheDeletedStatus.innerHTML = tableRow.firstChild.nextSibling.innerText
            }

            MicroModal.show(modalCustomId, {
              disableScroll: true,
              awaitCloseAnimation: true,
              onClose: (modal) => {
                if (modal.id === 'modal-add-new-todo-type') {
                  document.getElementById("form-todo-type-create").reset();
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
