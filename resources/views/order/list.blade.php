@extends('layouts.app')

@section('content')
  <div class="wrapper">
    <div class="box">
      <div class="row">
        <div class="col-12">
          <h1>{{ __('order.list.header') }}</h1>
        </div>
        <div class="col-12">
          <form method="get" action="{{ route(locale() . '.order.list') }}" class="d-md-flex align-items-md-center">
            <div class="form-field mb-md-0 mr-md-4" data-icon="&#xf073">
              <input
                type="text"
                class="form-input datepicker"
                data-format="Y-m-d"
                name="date_from"
                value="{{ request()->get('date_from') ?? '' }}"
                aria-label="{{ __('order.list.form.date_form') }}"
                placeholder="{{ __('order.list.form.date_form') }}"
              >
            </div>
            <div class="form-field mb-md-0 mr-md-4" data-icon="&#xf073">
              <input
                type="text"
                class="form-input datepicker"
                data-format="Y-m-d"
                name="date_to"
                value="{{ request()->get('date_to') ?? '' }}"
                aria-label="{{ __('order.list.form.date_to') }}"
                placeholder="{{ __('order.list.form.date_to') }}"
              >
            </div>
            <div class="form-field mb-md-0 mr-md-4">
              <select
                style="min-width: 260px;"
                name="status"
                id="status"
                class="form-select"
                aria-label="{{ __('order.list.form.status') }}"
              >
                <option value="" selected>{{ __('order.status.all') }}</option>
                <option @if(request()->get('status') == 'new') selected @endif value="new">
                  {{ __('order.status.new') }}
                </option>
                <option @if(request()->get('status') == 'sent') selected @endif value="sent">
                  {{ __('order.status.sent') }}
                </option>
              </select>
            </div>
            <button class="button is-secondary">{{ __('order.list.form.send') }}</button>
          </form>
        </div>
        <div class="col-12 mt-4">
          @include('order.order-list', ['orders' => $orders->orders ?? []])
        </div>
      </div>
    </div>
  </div>
@endsection
@push('scripts')
  <script>

    let prefix = null,
            key = null

    @if (isset($_SERVER['HTTP_REFERER']) && $_SERVER['HTTP_REFERER'] == route(locale() . '.checkout.return-order'))
            prefix = 'r',
            key = 'return_info'
    @elseif (isset($_SERVER['HTTP_REFERER']) && $_SERVER['HTTP_REFERER'] == route(locale() . '.checkout.index'))
            prefix = 'c',
            key = 'checkout_info'
    @endif

    const defaultState = {
      contact_name: '',
      contact_email: '',
      contact_phone: '',
      object_address: '',
      object_city: '',
      object_zip: '',
      object_name: '',
      contact: '',
      object: '',
      secondary_contact: '',
      secondary_contact_name: '',
      secondary_phone: '',
    }

    const localStorageController = {
      saveToStorage(key, value) {
        return localStorage.setItem(key, JSON.stringify(value));
      },
      clearCheckoutData() {
        localStorage.setItem(`${prefix}_shipping_kod`,'')
        localStorage.setItem(`${prefix}_delivery_date`,'')
        localStorage.setItem(`${prefix}_message`,'')
        localStorage.setItem(`${prefix}_note`,'')
      }
    }

    window.onload = () => {
      if ($('.message.is-success').length > 0 && key !== null) {
        localStorageController.saveToStorage(key, defaultState)
        localStorageController.clearCheckoutData()
      }
    }
  </script>
@endpush
