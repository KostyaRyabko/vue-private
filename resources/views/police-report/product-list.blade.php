@extends('layouts.app')

@section('content')
  <div data-step="3" class="wrapper">
    @include('police-report.steps')
    <div class="row">

      <div class="col-12 mt-12">
        <div class="d-block box no-mobile-sorting" style="overflow-x: unset">
          <h2 class="text-left text-md-center">{{ __('police.steps_titles.3') }}</h2>
          @if(!empty($products))
            <div class="d-md-none d-flex justify-content-between">
              <h5>{{ __('police.products') }}</h5>
              <div class="sort-by">
                <button class="sort-by-button" id="sort-by-button" type="button">
                  {{ __('police.sort_by') }}
                  <span class="select-sort-by">{{ __('customer.name') }}</span>
                  <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3.53424 5.81812H11.5749C12.1311 5.81812 12.4092 6.48999 12.0155 6.88374L7.99674 10.9056C7.75299 11.1494 7.35611 11.1494 7.11236 10.9056L3.09361 6.88374C2.69986 6.48999 2.97799 5.81812 3.53424 5.81812Z" fill="#4A6671"/>
                  </svg>
                </button>
                <ul class="sort-by-list" id="sort-by-list">
                  <li class="sort-by-item" data-sort="name">{{ __('customer.name') }}</li>
                  <li class="sort-by-item" data-sort="code">{{ __('customer.code') }}</li>
                  <li class="sort-by-item" data-sort="quantity">{{ __('police.choose_prodact.qty') }}</li>
                </ul>
              </div>
            </div>
            <table class="tablesorter policererport-table">
              <thead>
              <tr>
                <th>{{ __('customer.name') }}</th>
                <th>{{ __('customer.code') }}</th>
                <th>{{ __('police.choose_prodact.qty') }}</th>
              </tr>
              </thead>
              <tbody>
              @foreach($order as $id)

                @php
                  $product = $products[$id];
                @endphp
                <tr>
                  <td><label for="{{ $product->id }}" class="m-0">{{ $product->name }}</label></td>
                  <td>{{ $product->kod }}</td>
                  <td>{{ ($product->type == 'tool') ? 1 : $storedData[$product->id] }}</td>
                </tr>
              @endforeach
              </tbody>
            </table>
          @elseif (empty($customs))
            <p class="text-center">
              No data
            </p>
            <div class="text-center mt-4">
              <button data-button="" onclick="location.href='{{ route(locale() . '.chosen-products') }}'" class="button is-accent text-capitalize">
                {{ __('police.back') }}
              </button>
            </div>
          @endif
          @if(!empty($customs))
            <div class="d-md-none d-flex justify-content-between align-items-baseline mt-4">
              <h5>{{ __('police.own_tools') }}</h5>
              <div class="sort-by">
                <button class="sort-by-button" id="sort-by-button-customs" type="button">
                  {{ __('police.sort_by') }}
                  <span class="select-sort-by-customs">{{ __('customer.manufacturer') }}</span>
                  <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3.53424 5.81812H11.5749C12.1311 5.81812 12.4092 6.48999 12.0155 6.88374L7.99674 10.9056C7.75299 11.1494 7.35611 11.1494 7.11236 10.9056L3.09361 6.88374C2.69986 6.48999 2.97799 5.81812 3.53424 5.81812Z" fill="#4A6671"/>
                  </svg>
                </button>
                <ul class="sort-by-list" id="sort-by-list-customs">
                  <li class="sort-by-item-customs" data-sort="manufacturer">{{ __('customer.manufacturer') }}</li>
                  <li class="sort-by-item-customs" data-sort="model">{{ __('customer.model') }}</li>
                  <li class="sort-by-item-customs" data-sort="serialnum">{{ __('customer.serialnum') }}</li>
                  <li class="sort-by-item-customs" data-sort="purchprice">{{ __('customer.purchprice') }}</li>
                  <li class="sort-by-item-customs" data-sort="owner">{{ __('customer.owner') }}</li>
                </ul>
              </div>
            </div>
            <div style="overflow-x: auto">
              <table class="tablesorter policererport-table-customs">
                <thead>
                <tr>
                  <th>{{ __('customer.manufacturer') }}</th>
                  <th>{{ __('customer.model') }}</th>
                  <th>{{ __('customer.serialnum') }}</th>
                  <th>{{ __('customer.purchprice') }}</th>
                  <th>{{ __('customer.owner') }}</th>
                </tr>
                </thead>
                <tbody>
                @foreach($customs as $product)
                  <tr>
                    <td><label class="m-0">{{ $product->manufacturer }}</label></td>
                    <td>{{ $product->model }}</td>
                    <td>{{ $product->serial }}</td>
                    <td>{{ $product->price }}</td>
                    <td>{{ $product->owner }}</td>
                  </tr>
                @endforeach
                </tbody>
              </table>
            </div>
          @endif
          <div class="steps-footer-container d-flex flex-md-row flex-column flex-column-reverse">
            <div class="col-md-6 col p-0">
              <button class="btn-cancel" id="cancel_report" style="outline: none;">
                <span class="adapvive">{{ __('police.cancel_report') }}</span> &nbsp;
              </button>
            </div>
            <div class="col-md-6 col mb-md-0 mb-3 p-0 d-flex justify-content-end flex-md-row flex-column flex-column-reverse">
              <div
                id="btn_back"
                class="prev-step-perform"
                onclick="location.href='{{ route(locale() . '.chosen-products') }}'"
                data-back="{{ __('police.back') }}"
                data-steps='{{ route(locale() . '.police-report') }} {{ route(locale() . '.chosen-object') }} {{ route(locale() . '.chosen-products') }} {{ route(locale() . '.chosen-list-product') }} {{ route(locale() . '.report') }}'
              >
                {{ __('police.back') }}
              </div>
              @if (!empty($products) || !empty($customs))
                <button data-button type="submit" onclick="location.href='{{ route(locale() . '.report') }}'" class="button is-accent next-step-perform mb-md-0 mb-3">{{ __('police.next') }}</button>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@push('scripts')
<script>
  const btns = document.querySelectorAll('[data-button]')

  btns.forEach(btn => {
    btn.addEventListener('click', () => {
      btns.forEach(item => {
        item.disabled = true
      })
    })
  });

  jQuery(document).ready(function() {
    $('#sort-by-button').click(function() {
      $('#sort-by-list').toggle();
    });

    $('.sort-by-item').click(function() {
      $('#sort-by-list').hide();
      $('.select-sort-by').text($(this).text());

      const sortBy = $(this).data('sort');
      const index = sortBy === 'name' ? 0 : sortBy === 'code' ? 1 : 2
      $(".policererport-table").find(`th:eq(${index})`).trigger("sort");
    });
  });
  jQuery(document).ready(function() {
    $('#sort-by-button-customs').click(function() {
      $('#sort-by-list-customs').toggle();
    });

    $('.sort-by-item-customs').click(function() {
      $('#sort-by-list-customs').hide();
      $('.select-sort-by-customs').text($(this).text());

      const sortBy = $(this).data('sort');
      const index = sortBy === 'manufacturer' ? 0 : sortBy === 'model' ? 1 : sortBy === 'serialnum' ? 2 : sortBy === 'purchprice' ? 3 : 4
      $(".policererport-table-customs").find(`th:eq(${index})`).trigger("sort");
    });
  });
</script>
@endpush
@endsection
