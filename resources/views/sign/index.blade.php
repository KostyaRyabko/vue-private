@extends('sign.layouts.default', [
    'columns' => '6 col-sm-8'
])

@section('title', __('sign.index.title'))

@section('content')
  <form class="box" x-data="page" x-cloak>
    <div class="box-header text-center">
      <h4 class="mb-0">{{ __('sign.index.subtitle') }}</h4>
    </div>
    <div class="box-body">
      <div class="d-flex flex-column">
        <div class="message is-dark mt-2 pt-4 pb-4" id="bankIdStatus" style="display: none; text-align: center"></div>
        <button
          @click.prevent="continueBankID"
          class="btn is-primary is-loading"
          :class="{ 'is-loading': loadingBtnPrimary }"
        >
          {{ __('sign.Continue with BankID') }}
          @include('sign.includes._bankid-logo')
        </button>
      </div>
    </div>
  </form>
@endsection

@push('scripts')
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>
  <script src="{{ asset('js/bankid.js') }}"></script>

  <script>
    BIS.init({
      input: '#bankid',
      redirect: '{{URL::current()}}',
      bankIdStatus: '#bankIdStatus',
      loginWithOtherDevice: '#loginWithOtherDevice',
      loginWithThisDevice: '#loginWithThisDevice',
      orderRef: '{{Request::has('orderRef') ? Request::get('orderRef') : ''}}',
      bankId: '{{Request::has('bankid') ? Request::get('bankid') : ''}}',
      authUrl: '{{ route(locale() . '.sign.login-bankid') }}',
      pollUrl: '{{ route(locale() . '.sign.poll_login_bankid') }}'
    });
  </script>

  <script>
    window.Alpine.data('page', function () {
      return {
        init: function () {},

        // Data
        loadingBtnPrimary: false,
        loadingBtnSecondary: false,

        // Methods
        continueBankID: function () {
          this.loadingBtnPrimary = true;
          BIS.submit(()=>{
            this.loadingBtnPrimary = false;
          });
        },

        forceMobile: function (){
          BIS.forceThisDevice();
        }
      };
    });
  </script>
@endpush
