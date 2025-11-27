@extends('layouts.app')

@section('content')
  <div class="wrapper" style="max-width: 1550px;">
    <div class="row">
      <div class="form-field">
        <form action="{{route(locale() . '.todo-store')}}" method="POST">
          @csrf
          <input class="form-input col-sm-6 mt-3" type="text" name="header" value="">


          <select name="parent_id" class="col-sm-6 mt-3">
            <option value="0" selected>Select todo</option>
            @foreach($todos as $todo)
              <option value="{{$todo->id}}">{{$todo->header}}</option>
            @endforeach
          </select>

          <select name="sellers_id[]" class="col-sm-6 mt-3" multiple>
            <option value="0" selected>Select todo</option>
            @foreach($sellers as $seller)
              <option value="{{$seller->id}}">{{$seller->name}}</option>
            @endforeach
          </select>


          <select name="type" class="col-sm-6 mt-3">
            <option value="0" selected>Select type</option>
            @foreach($types as $type)
              <option value="{{$type->id}}">{{$type->name}}</option>
            @endforeach
          </select>

          <textarea name="description"></textarea>

          <input class="form-input col-sm-6 mt-3" type="date" name="task_date_start">
          <input class="form-input col-sm-6 mt-3" type="time" name="task_date_start_time">
          <input class="form-input col-sm-6 mt-3" type="date" name="task_date_end">
          <input class="form-input col-sm-6 mt-3" type="time" name="task_date_end_time">

          <select name="company_id" class="col-sm-6 mt-3 company-select">
            <option value="0" selected>Select company</option>
            @foreach($companies as $companie)
              <option value="{{$companie->id}}">{{$companie->name}}</option>
            @endforeach
          </select>


          <select name="contact_id" class="col-sm-6 mt-3 contact-select">
            <option value="0" selected>Select contact</option>
          </select>


          <input class="form-input col-sm-6 mt-3" type="checkbox" name="repeated_every_day">


          <input class="form-input col-sm-6 mt-3" type="checkbox" name="repeated_every_week">


          <input class="form-input col-sm-6 mt-3" type="checkbox" name="repeated_every_month">


          <input class="form-input col-sm-6 mt-3" type="checkbox" name="repeated_every_year">


          <input class="form-input col-sm-6 mt-3" type="hidden" name="author_task_id" value="{{CurrentSeller::user()->id}}">
          <input type="submit" value="save">
        </form>
      </div>
    </div>
  </div>
  @push('scripts')
    <script>
      $('.company-select').on('change', function (){
        $.ajax({
          type: 'POST',
          url: "{{ route(locale().'.todo-get-contacts')}}",
          data: {
            _token: "{{ csrf_token() }}",
            company_id: $(this).val(),
          },
          success: function (data) {
            let contactsHTML = '<option value="0">Select contact</option>';
            data.contacts.forEach((item, i) => {
              console.log(item)
                contactsHTML += `<option value="${item.id}">${item.name}</option>`
            })

            $('.contact-select').html(contactsHTML);
          }
        })
      })
    </script>
  @endpush
@endsection
