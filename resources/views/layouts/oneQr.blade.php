<!doctype html>
<html lang="{{ App::getLocale() }}">
@include('components.head')
<body>
  {{-- <!-- @yield('content') --> --}}
  <div class="IE-error-page">
    <div>

      <form method="post" action="{{route('one-qr-save')}}">
        @csrf

        <div>
          Ange URL (börja med https://, ex: https://youtube.com/cot):
        </div>

        <input type="url" name="url"  value="{{$urlData}}" style="width:400px;">
        <div class="mt-2">
          Ange kod:
        </div>
        <input type="password" name="code" style="width:200px;">
        <button>Spara</button>
        @if(session()->has('error-message'))
          <div class="message is-critic mt-4">{{ session()->get('error-message') }}</div>
        @endif

        @if(session()->has('success'))
          <div class="message is-success mt-4">{{ session()->get('success') }}</div>
        @endif


      </form>

    </div>
  </div>

  <style>
    .IE-error-page {
      background: #f7fafc;
      color: rgba(160, 174, 192, 1);
      display: flex;
      height: 100vh;
      justify-content: center;
      align-items: center;
    }
  </style>
</html>
