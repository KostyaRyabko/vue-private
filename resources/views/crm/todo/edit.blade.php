@extends('layouts.app')

@section('content')
  <div class="wrapper" style="max-width: 1550px;">
    <div class="row">
      <form action="{{route(locale() . '.todo-update', ['id'=> $todo->id])}}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{$todo->id}}">
        <input type="text" name="header" value="{{$todo->header}}">
        <select name="parent_id" class="col-sm-6 mt-3">
          <option value="0" >Select todo</option>
          @foreach($todos as $todo_item)
            <option @if($todo->parent_id === $todo_item->id) selected @endif  value="{{$todo_item->id}}">{{$todo_item->header}}</option>
          @endforeach
        </select>
        <select name="sellers_id[]" class="col-sm-6 mt-3" multiple>
          <option value="0" >Select seller</option>

          @if(!empty($todo->sellers))
          @foreach($sellers as $seller)
                <option value="{{$seller->id}}"
                @foreach($todo->sellers as $todo_sellet)
                @if($todo_sellet->id === $seller->id)
                  selected
                @endif
                @endforeach
                  >{{$seller->name}}</option>
          @endforeach
          @else

          @endif
        </select>

        <select name="type" class="col-sm-6 mt-3">
          <option value="0" >Select type</option>
          @foreach($types as $type)
            <option @if($todo->type === $type->id) selected @endif value="{{$type->id}}">{{$type->name}}</option>
          @endforeach
        </select>

        <textarea name="description">{{$todo->description}}</textarea>

        <input class="form-input col-sm-6 mt-3" type="date" name="task_date_start" value="{{$todo->task_date_start}}">
        <input class="form-input col-sm-6 mt-3" type="time" name="task_date_start_time" value="{{$todo->task_date_start_time}}">
        <input class="form-input col-sm-6 mt-3" type="date" name="task_date_end" value="{{$todo->task_date_end}}">
        <input class="form-input col-sm-6 mt-3" type="time" name="task_date_end_time" value="{{$todo->task_date_end_time}}">


        <select name="company_id" class="col-sm-6 mt-3 company-select">
          <option value="0" >Select contact</option>
          @if(!empty($company_contacts['company']))
            <option selected value="{{$company_contacts['company']->id}}">{{$company_contacts['company']->name}}</option>
          @endif
          @foreach($companies as $companie)
            <option value="{{$companie->id}}">{{$companie->name}}</option>
          @endforeach
        </select>

        <select name="contact_id" class="col-sm-6 mt-3 contact-select">
          <option value="0" >Select contact</option>
          @foreach($company_contacts['contacts'] as $contact)
            <option @if($todo->contact_id === $contact->id) selected @endif value="{{$contact->id}}">{{$contact->name}}</option>
          @endforeach
        </select>

        <input class="form-input col-sm-6 mt-3" type="checkbox" name="repeated_every_day" {{$todo->repeated_every_day === 1 ? 'checked=checked' : ''}}>


        <input class="form-input col-sm-6 mt-3" type="checkbox" name="repeated_every_week" {{$todo->repeated_every_week === 1 ? 'checked=checked' : ''}}>


        <input class="form-input col-sm-6 mt-3" type="checkbox" name="repeated_every_month" {{$todo->repeated_every_month === 1 ? 'checked=checked' : ''}}>


        <input class="form-input col-sm-6 mt-3" type="checkbox" name="repeated_every_year" {{$todo->repeated_every_year === 1 ? 'checked=checked' : ''}}>

        <input class="form-input col-sm-6 mt-3" type="hidden" name="author_task_id" value="{{$todo->author_task_id}}">
        <input type="submit">
      </form>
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
