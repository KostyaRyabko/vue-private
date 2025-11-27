@extends('layouts.app')

@section('content')
  <div class="wrapper">
    <div class="row">
      <div class="col-12">
        <form action="{{ url('/download_search_exсel') }}" method="get" class="d-md-flex align-items-md-center">
          <div class="form-field mb-md-0 mr-md-4" data-icon="&#xf073">
            <input
                    type="text"
                    class="form-input datepicker"
                    data-format="Y-m-d"
                    name="date_from"
                    value="{{ $dateFrom ?? '' }}"
                    aria-label="{{ __('customer.from') }}"
                    placeholder="{{ __('customer.from') }}"
            >
          </div>
          <div class="form-field mb-md-0 mr-md-4" data-icon="&#xf073">
            <input
                    type="text"
                    class="form-input datepicker"
                    data-format="Y-m-d"
                    name="date_to"
                    value="{{ $dateTo ?? '' }}"
                    aria-label="{{ __('customer.to') }}"
                    placeholder="{{ __('customer.to') }}"
            >
          </div>
          <button class="button is-secondary">Download</button>
        </form>
        <a href="{{ url('/download_search_exсel') }}">Download for all period</a>
      </div>
    </div>
  </div>

@endsection
