@extends('layouts.app')

@section('content')
  <div class="wrapper">
    <div class="box">
      <div class="row">
        <div class="col-12">
          @if(!empty($customers))
            <div class="mt-3 mt-xl-0 mr-xl-4 customer-select-wrapper header-cart" style="z-index: 1">
              <div id='search-icon' data-icon="&#xf002"></div>
              <select id="customerSelect2" onchange="removeChangedPrices(); localStorage.removeItem('checkout_info')" aria-label="Customer">
                <option value="{{ route(locale() . '.seller.set-customer', -1) }}">
                  {{ __('seller.choose_client') }}
                </option>
                @if(!empty($customers))
                @foreach($customers as $customer)
                <option value="{{ route(locale() . '.seller.set-customer', $customer->id) }}"
                  >
                  {{ $customer->name }}
                </option>
                @endforeach
                @endif
              </select>
            </div>
          @endif
          <a class="button is-accent-weak is-block mt-3" id="without-client"
             onclick="removeChangedPrices()"
             href="{{ route(locale() . '.seller.set-customer', -1) }}">
            {{ __('seller.without_client') }}
          </a>
          <div class="row mt-3">
            <div class="col-12 d-none d-lg-block">
              <table class="tablesorter">
                <thead>
                <tr>
                  <th style="width: 30%;">{{ __('seller.customer.name') }}</th>
                  <th style="width: 30%;">{{ __('seller.customer.email') }}</th>
                  <th style="width: 30%;">{{ __('seller.customer.created_at') }}</th>
                </tr>
                </thead>
                <tbody>
                @if(!empty($customers))
                @foreach($customers as $customer)
                  <tr>
                    <td>
                      <a onclick="removeChangedPrices()"
                         href="{{ route(locale() . '.seller.set-customer', $customer->id) }}">{{ $customer->name ?? '-' }}
                      </a>
                    </td>
                    <td >{{ $customer->email ?? '-' }}</td>
                    <td>{{ $customer->created_at ?? '-' }}</td>
                  </tr>
                @endforeach
                @endif
                </tbody>
              </table>
            </div>
            <div class="col-12 d-lg-none">
              @if(!empty($customers))
              @foreach($customers as $customer)
                <div class="record-item">
                  <div class="row">
                    <div class="col-12 col-md-6">
                      <div class="record-title">{{ __('seller.customer.id') }}:</div>
                      <a href="{{ route(locale() . '.seller.set-customer', $customer->id) }}">{{ $customer->id ?? '-'}}</a>
                    </div>
                    <div class="col-12 col-md-6">
                      <div class="record-title">{{ __('seller.customer.name') }}:</div>
                      <a href="{{ route(locale() . '.seller.set-customer', $customer->id) }}">{{ $customer->name ?? '-' }}</a>
                    </div>
                    <div class="col-12 col-md-6">
                      <div class="record-title">{{ __('seller.customer.email') }}:</div>
                      <p class='text-with-overflow'>{{ $customer->email ?? '-' }}</p>
                    </div>
                    <div class="col-12 col-md-6">
                      <div class="record-title">{{ __('seller.customer.created_at') }}:</div>
                      {{ $customer->created_at ?? '-' }}
                    </div>
                  </div>
                </div>
              @endforeach
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
