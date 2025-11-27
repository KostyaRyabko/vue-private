@extends('sign.layouts.default', [
    'columns' => '8'
])

@section('title', __('sign.exists.title'))

@section('content')
  <form class="box" x-data="page" x-cloak>
    <div class="box-header text-center">
      <h5 class="mb-0">{{ $customer->cleanName() }}</h5>
    </div>
    <div class="box-body text-center">

          <p
            class="mt-2 text-danger">{{__('sign.The company is already registered int hte system.')}}</p>


    </div>
    <div class="box-footer">
      <div class="d-flex flex-column">
        <a class="btn is-light mt-3 mt-lg-0 order-lg-0" href="{{ route(locale() . '.sign.company', ['token'=>$token]) }}">
          {{ __('sign.Choose another company') }}
        </a>
      </div>
    </div>
  </form>
@endsection

@push('scripts')
  <script>
    window.Alpine.data('page', function () {
      return {
        init: function () {
        },
      };
    });
  </script>
@endpush
