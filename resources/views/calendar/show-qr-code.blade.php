@extends('layouts.app')

@section('content')
  <div class="wrapper">
    <div class="box">
      <div class="row">
        @foreach($users as $user)
          <div class="col-md-6 col-lg-4 col-xl-3" style="border:1px solid #000000; padding: 20px" >
            <a href="{{ route(locale() . '.meet-calendar', ['userid' => $user->id * 1024]) }}">
              <img src="{{asset('storage/'.$user->qr_code) ?? ''}}" alt="" width="250" height="250">
            </a>
            <p>User name : {{$user->user_name}}</p>
            <p>User company name : {{$user->company_name}}</p>
            <p>User phone : {{$user->	user_phone}}</p>
            <p>User address : {{$user->user_address}}</p>
            <p>User email : {{$user->	user_email}}</p>
            <p>User zip : {{$user->	zip}}</p>
            <p>User ort : {{$user->ort}}</p>
            <a class="qr-code-download" href="{{asset('storage/'.$user->qr_code) ?? ''}}" download
            style="border: 1px solid black; padding: 5px; background: #245571; color: #FFFF;">Download QR code</a>
          </div>
        @endforeach
      </div>
    </div>
  </div>
@endsection
