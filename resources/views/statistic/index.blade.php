@extends('layouts.app')

@section('content')
  <div id="vue-main-app"></div>
@endsection

@push('scripts')
  <script src="{{ mix('assets/js/vue-main.js') }}"></script>
@endpush

{{--@extends('layouts.app')--}}

{{--@section('content')--}}
{{--  <div class="wrapper">--}}
{{--    <div class="box">--}}
{{--      <div class="row">--}}
{{--        <div class="col-12">--}}
{{--          <h1>{{ __('statistic.header_title') }}</h1>--}}
{{--          @if(session()->has('failed'))--}}
{{--          <div class="message is-critic">{{ session('failed') }}</div>--}}
{{--          @endif--}}
{{--        </div>--}}
{{--        <div class="col-12">--}}
{{--          <form method="get" class="d-md-flex align-items-md-center">--}}
{{--            <div class="form-field mb-md-0 mr-md-4" data-icon="&#xf073">--}}
{{--              <input--}}
{{--                type="text"--}}
{{--                class="form-input datepicker"--}}
{{--                data-format="Y-m-d"--}}
{{--                name="date_from"--}}
{{--                value="{{ $dateFrom }}"--}}
{{--                aria-label="{{ __('statistic.date_form') }}"--}}
{{--                placeholder="{{ __('statistic.date_form') }}"--}}
{{--              >--}}
{{--            </div>--}}
{{--            <div class="form-field mb-md-0 mr-md-4" data-icon="&#xf073">--}}
{{--              <input--}}
{{--                type="text"--}}
{{--                class="form-input datepicker"--}}
{{--                data-format="Y-m-d"--}}
{{--                name="date_to"--}}
{{--                value="{{ $dateTo }}"--}}
{{--                aria-label="{{ __('statistic.date_to') }}"--}}
{{--                placeholder="{{ __('statistic.date_to') }}"--}}
{{--              >--}}
{{--            </div>--}}
{{--            <button class="button is-secondary">{{ __('statistic.submit') }}</button>--}}
{{--          </form>--}}
{{--        </div>--}}
{{--        <div class="col-12 mt-4 d-none d-lg-block">--}}
{{--          <table class="tablesorter">--}}
{{--            <thead>--}}
{{--            <tr>--}}
{{--              <th style="width: 50%;">{{ __('statistic.object') }}</th>--}}
{{--              <th style="width: 50%;">{{ __('statistic.price') }}</th>--}}
{{--              <th data-sorter="false"></th>--}}
{{--            </tr>--}}
{{--            </thead>--}}
{{--            <tbody>--}}
{{--            @foreach($statistics as $statistic)--}}
{{--              @if (empty($statistic->object_id))--}}
{{--                continue--}}
{{--              @endif--}}
{{--              <tr>--}}
{{--                <td><a href="{{ route(locale(). '.customer-object', $statistic->object_id) }}">{{ $statistic->object ?? '-'}}</a></td>--}}
{{--                <td data-sort-value="{{ $statistic->price }}">--}}
{{--                  @money($statistic->price ?? 0) <small>kr</small>--}}
{{--                </td>--}}
{{--                <td class="text-right"><a href="{{ route(locale(). '.customer-object', $statistic->object_id) }}"><img src="/assets/images/heroicons/solid/eye.svg" class="heroicon" alt=""></a></td>--}}
{{--              </tr>--}}
{{--            @endforeach--}}
{{--            </tbody>--}}
{{--          </table>--}}
{{--        </div>--}}
{{--        <div class="col-12 mt-4 d-lg-none">--}}
{{--          @foreach($statistics as $statistic)--}}
{{--            <div class="record-item">--}}
{{--              <div class="row">--}}
{{--                <div class="col-12 col-md-6">--}}
{{--                  <div class="record-title">{{ __('statistic.object') }}:</div>--}}
{{--                  <a href="{{ route(locale(). '.customer-object', $statistic->object_id) }}">{{ $statistic->object ?? '-'}}</a>--}}
{{--                </div>--}}
{{--                <div class="col-12 col-md-6">--}}
{{--                  <div class="record-title">{{ __('statistic.price') }}:</div>--}}
{{--                  @money($statistic->price ?? 0) <small>kr</small>--}}
{{--                </div>--}}
{{--                <div class="col-12">--}}
{{--                  <a href="{{ route(locale(). '.customer-object', $statistic->object_id) }}" class="button is-accent-weak is-small">{{ __('base.view') }}</a>--}}
{{--                </div>--}}
{{--              </div>--}}
{{--            </div>--}}
{{--          @endforeach--}}
{{--        </div>--}}
{{--        <div class="col-12">--}}
{{--          <div class="fz-extra-large fw-medium mt-3 text-right">--}}
{{--            {{ __('statistic.total_price') }}:--}}
{{--            <span class="pl-3">@money($sum) <small>kr</small></span>--}}
{{--          </div>--}}
{{--        </div>--}}
{{--      </div>--}}
{{--    </div>--}}
{{--  </div>--}}
{{--@endsection--}}
