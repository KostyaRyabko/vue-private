@extends('layouts.app')

@section('content')
<div data-step="1" class="wrapper">
  @include('police-report.steps')
  <div class="box">
    <div class="row">
      <div class="col-12">
        <h2>{{ __('police.choose_object.title') }}</h2>
        <p>{{ __('police.choose_object.info') }}</p>
        <div class="sort-by d-md-none d-flex justify-content-end">
          <button class="sort-by-button" type="button">
            {{ __('police.sort_by') }}
            <span class="select-sort-by">{{ __('customer.objects.table-col.name') }}</span>
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M3.53424 5.81812H11.5749C12.1311 5.81812 12.4092 6.48999 12.0155 6.88374L7.99674 10.9056C7.75299 11.1494 7.35611 11.1494 7.11236 10.9056L3.09361 6.88374C2.69986 6.48999 2.97799 5.81812 3.53424 5.81812Z" fill="#4A6671"/>
            </svg>
          </button>
          <ul class="sort-by-list">
            <li class="sort-by-item" data-sort="name">{{ __('customer.objects.table-col.name') }}</li>
            <li class="sort-by-item" data-sort="address">{{ __('customer.objects.table-col.address') }}</li>
            <li class="sort-by-item" data-sort="items">{{ __('customer.objects.table-col.items') }}</li>
          </ul>
        </div>
        @error('id')
          <div class="mt-4 mb-2" style="color: red">{{$message}}</div>
        @enderror
      </div>
      <div class="col-12 d-lg-block">
        <form id="form-desktop" action="{{route(locale() . '.save-object')}}" method="post" class="no-mobile-sorting">
          @csrf
          <div style="overflow-x: auto">
            <table class="tablesorter policererport-table">
              <thead>
              <tr>
                <th data-sorter="false" class="select-police">{{ __('police.select') }}</th>
                <th>{{ __('customer.objects.table-col.name') }}</th>
                <th>{{ __('customer.objects.table-col.address') }}</th>
                <th class="text-center text-md-left">{{ __('customer.objects.table-col.items') }}</th>
              </tr>
              </thead>
              <tbody>

              @foreach($object_list as $object)
                <tr>
                  <td class="text-center">
                    <input type="radio" name="id" value="{{$object->id}}">
                  </td>
                  <td>{{ $object->name }}</td>
                  <td>{{ $object->city . ' ' . $object->address }}</td>
                  <td class="text-center text-md-left">{{ $object->items}}</td>
                </tr>
              @endforeach
              </tbody>
            </table>
          </div>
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
                onclick="location.href='{{ route(locale() . '.police-report') }}'"
                data-back="{{ __('police.back') }}"
                data-steps='{{ route(locale() . '.police-report') }} {{ route(locale() . '.chosen-object') }} {{ route(locale() . '.chosen-products') }} {{ route(locale() . '.chosen-list-product') }} {{ route(locale() . '.report') }}'
              >
                {{ __('police.back') }}
              </div>
              <button data-button type="submit" class="button is-accent next-step-perform mb-md-0 mb-3">{{ __('police.next') }}</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@push('scripts')
<script>
  const forms = document.querySelectorAll('form[id^="form"]')
  const inputs = document.querySelectorAll('input[type="submit"]')

  forms.forEach(form => {
    form.addEventListener('submit', () => {
      inputs.forEach(input => {
        input.disabled = true
      })
    })
  })

  jQuery(document).ready(function() {
    $('.sort-by-button').click(function() {
      $('.sort-by-list').toggle();
    });

    $('.sort-by-item').click(function() {
      $('.sort-by-list').hide();
      $('.select-sort-by').text($(this).text());

      const sortBy = $(this).data('sort') === 'name' ? 1 : $(this).data('sort') === 'address' ? 2 : 3;
      $(".policererport-table").find(`th:eq(${sortBy})`).trigger("sort");
    });
  });
</script>
@endpush
@endsection
