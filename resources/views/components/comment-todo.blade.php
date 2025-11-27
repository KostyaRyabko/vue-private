<div class="row">
  <div class="col-md-6">
    @php $creteTodoFormId = Str::uuid() @endphp
    <div class="create-todo-form">
      @include('components.todo-form')
    </div>
  </div>

  <div class="col-md-6 comments" style="padding-top: 37px;">
    @include('components.comments')
  </div>

  <div class="col-md-12">
    <div class="tabs-wrapper tab-content">
      <div class="mt-4 tab-pane fade active show" data-tab-panel="todo-list">
        <h6>{{ trans('crm.contact_todo_list') }}</h6>
        <div class="todo-list contact-modal-todo-list"></div>
      </div>

      <div class="mt-4 tab-pane fade" data-tab-panel="todo-update-form">
        <h6>{{ trans('crm.edit_todo') }}</h6>
        <div class="update-todo-form">
          @include('components.todo-form')
        </div>
      </div>
    </div>
  </div>
</div>
