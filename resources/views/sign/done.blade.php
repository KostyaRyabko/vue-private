@extends('sign.layouts.default', [
    'columns' => '8'
])

@section('title', __('sign.done.title'))

@section('content')
  <form class="box" x-data="page" x-cloak>
    <div class="box-header text-center">
      <h5 class="mb-0">{{ $customer->cleanName() }}</h5>

    </div>
    <div class="box-body text-center">
      @if($error)
        @if(!$exists)
        <p
          class="mt-2 text-danger">{{__('sign.An unknown error has occured. Please try again later or contact the sales.')}}</p>
        @else
          <p
            class="mt-2 text-danger">{{__('sign.The company is already registered int hte system.')}}</p>
        @endif
      @else
        <p>{!! __('sign.We warmly welcome you and company as our customer at COT Sweden', ['company' => $customer->company_name]) !!}</p>
        <p
          class="mb-0">{{ __('sign.You will shortly receive an invitation from the COT order system containing a login link to our portal') }}</p>
      @endif

    </div>
    <div class="box-footer">
      <div class="d-flex flex-column">
        <a class="btn is-primary" href="{{ route(locale(). '.shop-index') }}">
          {{ __('sign.Return to home page') }}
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
          localStorage.setItem('isBankIdSent', 1);
          setTimeout(() => {
            window.location.href = "{{ route(locale(). '.shop-index') }}";
          }, 15000);
        }
      };
    });
  </script>
@endpush
