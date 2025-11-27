@extends('layouts.app')

@section('content')
<div data-step="2" class="wrapper">
  @include('police-report.steps')

  <div class="box">
    <div class="row">
      <div class="col-12">

        @if(!empty($tools) || !empty($loans))
          <h2 class="police-reports-title">{{ __('police.choose_prodact.title') }}:</h2>
          <div class="row step-meta align-items-baseline">
            <div class="form-field col-6 col-md-4 d-md-flex d-none">
              <input class="form-selector" type="checkbox" id="сhoose-all">
              <label class="form-label pl-3 choose-all-selector" for="сhoose-all"> </label>
              <div class="ml-2">{{ __('police.choose_prodact.choose_all_checkbox') }}</div>
            </div>
            <div class="form-field col-8 d-flex justify-content-end align-items-center mobile-add-custom">
              <div class="ml-2 add-own-tools-button align-items-center">
                <input type="hidden" name="own-enabled" value="{{ empty($storedObjets['customs']) ? '0' : '1' }}">
                <img src="/assets/images/heroicons/outline/plus.svg" class="heroicon" alt="">
                {{ __('police.choose_prodact.add_custom') }}
              </div>
            </div>
          </div>

{{--          sort btn for mobile version --}}

{{--          <button class="d-md-none">Sort by name</button>--}}

          <div class="d-md-none d-flex justify-content-between mb-2 flex-column">
            <h2 class="m-2 police-reports-descriptions">{{ __('customer.tools') }}</h2>

            <div class="d-flex justify-content-between align-items-baseline">
              <div class="form-field col-6 col-md-4 d-flex" style="padding-left: 0;">
                <input class="form-selector" type="checkbox" id="сhoose-all-tools">
                <label class="form-label pl-3 choose-all-selector" for="сhoose-all-tools"> </label>
                <div class="ml-2">{{ __('police.choose_prodact.choose_all_checkbox') }}</div>
              </div>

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
                </ul>
              </div>
            </div>
          </div>

          <form data-prodact="" action="{{ route(locale() . '.save-product') }}" method="post" class="no-mobile-sorting">
            @csrf
            @method('post')
            <input type="hidden" name="object_id" value="{{ $objectId }}">
            <input type="hidden" name="row_id" value="{{ $row_id }}">
            @error('products')
            @if(session()->has('error-message'))
              <div class="message is-critic">{{ session()->get('error-message') }}</div>
            @endif
            @enderror




            @if(!empty($tools))
              {{-- desktop --}}
              <div class="d-block mt-md-4">
                <table id="tools-table" class="tablesorter policererport-table">
                  <thead>
                  <tr>
                    <th style="width: 10%;" data-sorter="false" class="">{{ __('customer.select') }}</th>
                    <th data-sorter="false" style="width: 10%"></th>
                    <th>{{ __('customer.name') }}</th>
                    <th style="width: 40%">{{ __('customer.code') }}</th>
                  </tr>
                  </thead>
                  <tbody>
                  @foreach(collect($tools)->sortBy('name') as $tool)
                    <tr>
                      <td>
                        <div class="form-field mb-0">
                          <input class="form-selector" id="{{ $tool['id'] }}pc" type="checkbox"
                                name="products[tools][]" value="{{ $tool['id'] }}" {{ (!empty($storedObjets) && isset($storedObjets['tools'][$tool['id']])) ? 'checked="checked"' : '' }}>
                          <label class="form-label pl-3" for="{{ $tool['id'] }}pc">&#8201;</label>
                        </div>
                      </td>
                      <td></td>
                      <td><label for="{{ $tool['id'] }}" class="m-0">{{ $tool['name'] }}</label></td>
                      <td>{{ $tool['code'] }}</td>
                    </tr>
                  @endforeach
                  </tbody>
                </table>
              </div>
            @endif


            @if(!empty($loans))
              {{-- desktop --}}
              <div class="d-block mt-4">
                <div class="d-md-none d-flex justify-content-between mb-2 flex-column">
                  <h2 class="police-reports-descriptions">{{ __('customer.loan') }}</h2>

                  <div class="d-flex justify-content-between align-items-baseline">
                    <div class="form-field col-6 col-md-4 d-flex" style="padding-left: 0;">
                      <input class="form-selector" type="checkbox" id="сhoose-all-loans">
                      <label class="form-label pl-3 choose-all-selector" for="сhoose-all-loans"> </label>
                      <div class="ml-2">{{ __('police.choose_prodact.choose_all_checkbox') }}</div>
                    </div>

                    <div class="sort-by">
                      <button class="sort-by-button" id="sort-by-button-customs" type="button">
                        {{ __('police.sort_by') }}
                        <span class="select-sort-by-customs">{{ __('customer.name') }}</span>
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M3.53424 5.81812H11.5749C12.1311 5.81812 12.4092 6.48999 12.0155 6.88374L7.99674 10.9056C7.75299 11.1494 7.35611 11.1494 7.11236 10.9056L3.09361 6.88374C2.69986 6.48999 2.97799 5.81812 3.53424 5.81812Z" fill="#4A6671"/>
                        </svg>
                      </button>
                      <ul class="sort-by-list" id="sort-by-list-customs">
                        <li class="sort-by-item-customs" data-sort="name">{{ __('customer.name') }}</li>
                        <li class="sort-by-item-customs" data-sort="code">{{ __('customer.code') }}</li>
                      </ul>
                    </div>
                  </div>
                </div>
                <table id="loans-table" class="tablesorter policererport-table-customs">
                  <thead>
                  <tr>
                    <th style="width: 10%;" data-sorter="false">{{ __('customer.select') }}</th>
                    <th data-sorter="false" style="width: 10%" class="select-police">{{ __('police.choose_prodact.qty') }}</th>
                    <th>{{ __('customer.name') }}</th>
                    <th style="width: 40%">{{ __('customer.code') }}</th>
                  </tr>
                  </thead>
                  <tbody>
                  @foreach(collect($loans)->sortBy('name') as $loan)
                    <tr>
                      <td>
                        <div class="form-field mb-0">
                          <input class="form-selector" type="checkbox" id="{{ $loan['id'] }}pc"
                                name="products[loan][ids][]" value="{{ $loan['id'] }}" {{ (!empty($storedObjets) && isset($storedObjets['loans'][$loan['id']])) ? 'checked="checked"' : '' }}>
                          <label class="form-label pl-3" for="{{ $loan['id'] }}pc">&#8201;</label>
                        </div>
                      </td>
                      <td>
                        <input type="hidden" id="{{ $loan['id'] }}cnthid" name="products[loan][{{ $loan['id'] }}][amount]" value="{{ (!empty($storedObjets) && isset($storedObjets['loans'][$loan['id']])) ? $storedObjets['loans'][$loan['id']] : $loan['amount'] }}">
                        <input required type="number" id="{{ $loan['id'] }}cnt" class="form-input is-micro sync-input form-input-mobile"
                              data-sync-input="products[loan][{{ $loan['id'] }}][amount]" value="{{ (!empty($storedObjets) && isset($storedObjets['loans'][$loan['id']])) ? $storedObjets['loans'][$loan['id']] : $loan['amount'] }}"
                              min="1" max="{{ $loan['amount'] }}" aria-label="{{ __('customer.amount') }}"
                        >
                      </td>
                      <td>{{ $loan['name'] }}</td>
                      <td style="width: 20%">{{ $loan['code'] }}</td>
                    </tr>
                  @endforeach
                  </tbody>
                </table>
              </div>
            @endif
            <input type="hidden" name="actual-customer-name" id="actual-customer-name" value="{{ session()->get('user')->customer->name }}">
            <div class="custom-products-table mt-4 {{ empty($storedObjets['customs']) ? 'd-none' : '' }}">
              <h2 class="police-reports-descriptions">{{ __('police.own_tools') }}</h2>
              <table>
                <thead>
                <tr>
                  <th>{{ __('customer.manufacturer') }}</th>
                  <th>{{ __('customer.model') }}</th>
                  <th>{{ __('customer.serialnum') }}</th>
                  <th>{{ __('customer.purchprice') }}</th>
                  <th>{{ __('customer.owner') }}</th>
                  <th></th>
                </tr>
                </thead>
              </table>
              <table style="border-collapse: collapse">
                <tbody>
                @if (!empty($storedObjets['customs']))
                  @php
                    $iter = 1;
                  @endphp
                  @foreach($storedObjets['customs'] as $item)
                    <tr>
                      <td>
                        <input type="text" id="custom-manufacturer-{{ $iter }}" name="customselected[manufacturer][]" placeholder="Manufacturer" style="width:100%;" value="{{ $item['manufacturer'] }}">
                        <label for="custom-manufacturer-{{ $iter }}">{{ __('police.phemanufacturer') }}</label>
                      </td>
                      <td>
                        <input type="text" id="custom-model-{{ $iter }}" name="customselected[model][]" placeholder="Model" style="width:100%;" value="{{ $item['model'] }}">
                        <label for="custom-model-{{ $iter }}">{{ __('police.phemodel') }}</label>
                      </td>
                      <td>
                        <input type="text" id="custom-serial-{{ $iter }}" name="customselected[serial][]" placeholder="020997" style="width:100%;" value="{{ $item['serial'] }}">
                        <label for="custom-serial-{{ $iter }}">{{ __('police.pheserial') }}</label>
                      </td>
                      <td>
                        <input type="text" id="custom-price-{{ $iter }}" name="customselected[price][]" placeholder="110 $" style="width:100%;" value="{{ $item['price'] }}">
                        <label for="custom-price-{{ $iter }}">{{ __('police.pheprice') }}</label>
                      </td>
                      <td class="edit-owner">
                        <input type="text" id="custom-owner-{{ $iter }}" name="customselected[owner][]" placeholder="08 Betong i Stockholm AB" style="width:100%;" value="{{ $item['owner'] }}">
                        <label for="custom-owner-{{ $iter }}">{{ __('police.pheowner') }}</label>
                      </td>
                      <td class="remove-current-custom">
                        <img src="/assets/images/heroicons/solid/x-mark.svg" class="heroicon" alt="">
                      </td>
                    </tr>
                    @php
                      $iter++;
                    @endphp
                  @endforeach
                @else
<!--                <tr>
                  <td>
                    <input type="text" id="custom-manufacturer-1" name="customselected[manufacturer][]" placeholder="Enter manufacturer *" style="width:100%;" required="required">
                    <label for="custom-manufacturer-1">{{ __('police.phemanufacturer') }}</label>
                  </td>
                  <td>
                    <input type="text" id="custom-model-1" name="customselected[model][]" placeholder="Model" style="width:100%;" required="required">
                    <label for="custom-model-1">{{ __('police.phemodel') }}</label>
                  </td>
                  <td class="custom-unrequired">
                    <input type="text" id="custom-serial-1" name="customselected[serial][]" placeholder="{{ __('police.pheserial') }}" style="width:100%;">
                  </td>
                  <td>
                    <input type="text" id="custom-price-1" name="customselected[price][]" placeholder="110 $" style="width:100%;" required="required">
                    <label for="custom-price-1">{{ __('police.pheprice') }}</label>
                  </td>
                  <td class="edit-owner">
                    <input type="text" id="custom-owner-1" name="customselected[owner][]" style="width:100%;" required="required" value="{{ session()->get('user')->customer->name }}">
                    <label for="custom-owner-1">{{ __('police.pheowner') }}</label>
                  </td>
                  <td class="remove-current-custom">
                    <i class="fas fa-times"></i>
                  </td>
                </tr>-->
                @endif
                </tbody>
              </table>
              <button class="add-custom-product" id="add-custom-product">
                <img src="/assets/images/heroicons/outline/plus.svg" class="heroicon" alt="">
                {{ __('police.choose_prodact.add_new_custom') }}
              </button>
            </div>
            @include('police-report.footer')
          </form>

          @if($errors->any())
            {{-- /*implode('', $errors->all('<div>:message</div>'))*/ --}}
          @endif
        @else
          <div class="text-center mt-4">
              {{ __('police.no_choosen_tools') }}
          </div>
          <div class="text-center mt-4">
              <a id="btn-back" class="button is-accent text-capitalize"  href="{{ route(locale() . '.chosen-object') }}">{{ __('police.back') }}</a>
          </div>
        @endif



      </div>
    </div>
  </div>

</div>

@push('scripts')
<script>
  const forms = document.querySelectorAll('form[data-prodact]')
  const btns = document.querySelectorAll('[data-button]')

  if (forms.length > 0) {
    forms.forEach(form => {
      form.addEventListener('submit', () => {
        btns.forEach(btn => {
          btn.disabled = true
        })
      })
    })
  }

  jQuery(document).ready(function() {
    $('#sort-by-button').click(function() {
      $('#sort-by-list').toggle();
    });

    $('.sort-by-item').click(function() {
      $('#sort-by-list').hide();
      $('.select-sort-by').text($(this).text());

      const sortBy = $(this).data('sort') === 'name' ? 2 : 3;
      $(".policererport-table").find(`th:eq(${sortBy})`).trigger("sort");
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
      const index = sortBy === 'manufacturer' ? 0 : sortBy === 'name' ? 2 : 3
      $(".policererport-table-customs").find(`th:eq(${index})`).trigger("sort");
    });
  });
  $(document).ready(function() {
    $('input[type="checkbox"]').change(function() {
      if($(this).is(':checked')) {
        $(this).closest('tr').addClass('selected-row');
      } else {
        $(this).closest('tr').removeClass('selected-row');
      }
    });
  });

  const mobileSortByNameBtn = document.getElementById('mobile-sort-by-name-btn')

  jQuery(document).ready(function() {
    jQuery('.loan-amount-item').on('input', function () {
      let searchedId = jQuery(this).data('filter');
      jQuery('#' + searchedId).val(jQuery(this).val())
      jQuery('#' + searchedId + 'hid').val(jQuery(this).val())
    })
    jQuery('#add-custom-product').click(function (e) {
      e.preventDefault();
      let currentIteration = 1*jQuery('.custom-products-table tbody tr').length + 1;
      let tableRowToAppend = '';
      let companyDefault = jQuery('#actual-customer-name').val();
      tableRowToAppend = '<tr>'+
        '<td>'+
          '<input type="text" id="custom-manufacturer-' + currentIteration + '" name="customselected[manufacturer][]" placeholder="Enter manufacturer *" style="width:100%;"  required="required">'+
          '<label for="custom-manufacturer-' + currentIteration + '">' + "{{ __('police.phemanufacturer') }}" + '</label>' +
        '</td>'+
        '<td>'+
          '<input type="text" id="custom-model-' + currentIteration + '" name="customselected[model][]" placeholder="Model" style="width:100%;"  required="required">'+
        '<label for="custom-model-' + currentIteration + '">' + "{{ __('police.phemodel') }}" + '</label>' +
        '</td>'+
        '<td class="custom-unrequired">'+
          '<input type="text" name="customselected[serial][]" placeholder="' + "{{ __('police.pheserial') }}" + '" style="width:100%;">'+
        '</td>'+
        '<td>'+
          '<input type="text" id="custom-price-' + currentIteration + '" name="customselected[price][]" placeholder="110 $" style="width:100%;" required="required">'+
          '<label for="custom-price-' + currentIteration + '">' + "{{ __('police.pheprice') }}" + '</label>' +
        '</td>'+
        '<td class="edit-owner">'+
          '<input type="text" id="custom-owner-' + currentIteration + '" name="customselected[owner][]" placeholder="08 Betong i Stockholm AB" style="width:100%;" required="required" value="' + companyDefault + '">'+
          '<label for="custom-owner-' + currentIteration + '">' + "{{ __('police.pheowner') }}" + '</label>' +
        '</td>'+
        '<td class="remove-current-custom">'+
          '<img src="/assets/images/heroicons/solid/x-mark.svg" class="heroicon d-md-flex d-none" alt="">'+
          '<img src="/assets/images/heroicons/outline/trash-red.svg" class="heroicon d-flex d-md-none" alt="">'+
        '</td>'+
      '</tr>';
      jQuery('.custom-products-table tbody').append(tableRowToAppend);
    })
    jQuery('body').on('click', '.custom-products-table .custom-selected-remove', function (e) {
      e.preventDefault();
      jQuery(this).closest('tr').remove();
    })
    jQuery('body').on('click', '.remove-current-custom img', function () {
      jQuery(this).closest('tr').remove();
      if (jQuery('.custom-products-table tbody tr').length == 0) {
        jQuery('.custom-products-table tbody').empty();
        jQuery('[name="own-enabled"]').val(0)
        jQuery('.custom-products-table').addClass('d-none')
        localStorage.setItem('police-report-active-customs', false);
      }
    })
    jQuery('.add-own-tools-button').click(function () {
      let currentIteration = 1*jQuery('.custom-products-table tbody tr').length;
      if (jQuery(this).find('[name="own-enabled"]').val() == 0) {
        $("html, body").animate({ scrollTop: $(document).height()-$(window).height() });
        jQuery(this).find('[name="own-enabled"]').val(1)
        if (currentIteration == 0) {
          currentIteration++;
          let companyDefault = jQuery('#actual-customer-name').val();
          let tableRowToAppend = '<tr>'+
            '<td>'+
              '<input type="text" id="custom-manufacturer-' + currentIteration + '" name="customselected[manufacturer][]" placeholder="Enter manufacturer *" style="width:100%;"  required="required">'+
              '<label for="custom-manufacturer-' + currentIteration + '">' + "{{ __('police.phemanufacturer') }}" + '</label>' +
            '</td>'+
            '<td>'+
              '<input type="text" id="custom-model-' + currentIteration + '" name="customselected[model][]" placeholder="Model" style="width:100%;"  required="required">'+
              '<label for="custom-model-' + currentIteration + '">' + "{{ __('police.phemodel') }}" + '</label>' +
            '</td>'+
              '<td class="custom-unrequired">'+
              '<input type="text" name="customselected[serial][]" placeholder="' + "{{ __('police.pheserial') }}" + '" style="width:100%;">'+
            '</td>'+
            '<td>'+
              '<input type="text" id="custom-price-' + currentIteration + '" name="customselected[price][]" placeholder="110 $" style="width:100%;" required="required">'+
              '<label for="custom-price-' + currentIteration + '">' + "{{ __('police.pheprice') }}" + '</label>' +
            '</td>'+
            '<td class="edit-owner">'+
              '<input type="text" id="custom-owner-' + currentIteration + '" name="customselected[owner][]" placeholder="08 Betong i Stockholm AB" style="width:100%;" required="required" value="' + companyDefault + '">'+
              '<label for="custom-owner-' + currentIteration + '">' + "{{ __('police.pheowner') }}" + '</label>' +
            '</td>'+
            '<td class="remove-current-custom">'+
            '<img src="/assets/images/heroicons/solid/x-mark.svg" class="heroicon d-md-flex d-none" alt="">'+
            '<img src="/assets/images/heroicons/outline/trash-red.svg" class="heroicon d-flex d-md-none" alt="">'+
            '</td>'+
            '</tr>';
          jQuery('.custom-products-table tbody').append(tableRowToAppend);
        } else {
          jQuery('.custom-products-table tbody input').prop('disabled', false);
        }
      } else if (jQuery(this).find('[name="own-enabled"]').val() == 1) {
        jQuery(this).find('[name="own-enabled"]').val(0)
        jQuery('.custom-products-table tbody input').prop('disabled', true);
      }
      if (jQuery(this).find('[name="own-enabled"]').val() == 1) {
        localStorage.setItem('police-report-active-customs', true);
      } else {
        localStorage.setItem('police-report-active-customs', false);
      }
      jQuery('.custom-products-table').toggleClass('d-none')
    })
  })
  jQuery(document).ready(function () {
    mobileSortByNameBtn.addEventListener('click', e => {
      const toolsAndLoansBlocks = document.querySelectorAll('.d-md-none.mobile-box-checkout')

      let tools = Array.from(toolsAndLoansBlocks[0].querySelectorAll('.record-item.d-block.checkable')),
        loans = Array.from(toolsAndLoansBlocks[1].querySelectorAll('.record-item.d-block.checkable'))

      const angle = e.target.querySelector('i')

      if (angle.className == 'fas fa-angle-down') {
        angle.className = 'fas fa-angle-up'
        // по возрастанию

        tools.sort((a, b) => {
          return a.querySelector('[data-name]').innerHTML.localeCompare(b.querySelector('[data-name]').innerHTML)
        })

        loans.sort((a, b) => {
          return a.querySelector('[data-name]').innerHTML.localeCompare(b.querySelector('[data-name]').innerHTML)
        })
      } else {
        // по убыванию
        angle.className = 'fas fa-angle-down'

        tools.sort((a, b) => {
          return b.querySelector('[data-name]').innerHTML.localeCompare(a.querySelector('[data-name]').innerHTML)
        })

        loans.sort((a, b) => {
          return b.querySelector('[data-name]').innerHTML.localeCompare(a.querySelector('[data-name]').innerHTML)
        })
      }

      toolsAndLoansBlocks[0].innerHTML = ''
      toolsAndLoansBlocks[1].innerHTML = ''

      tools.forEach(tool => {
        toolsAndLoansBlocks[0].append(tool)
      })

      loans.forEach(loan => {
        toolsAndLoansBlocks[1].append(loan)
      })
    })
  })

  const chooseAllCheckboxesTable = (tableId, checkboxId) => {
    const chooseAllChB = document.getElementById(checkboxId);

    if (chooseAllChB) {
      chooseAllChB.addEventListener('input', () => {
        const table = document.getElementById(tableId);
        const checkboxes = table.querySelectorAll('input[type="checkbox"]');
        const mobileLabels = table.querySelectorAll('[data-checkbox-id]');
        const flag = chooseAllChB.checked;
        for (let i = 0; i < checkboxes.length; i++) {
          if (checkboxes[i].getAttribute("id") === "add-custom") {
            continue;
          }
          checkboxes[i].checked = flag;
          if (mobileLabels[i]) {
            mobileLabels[i].classList[flag ? 'add' : 'remove']('is-checked');
          }
        }
      });
    }
  }

  chooseAllCheckboxesTable('tools-table', 'сhoose-all-tools');
  chooseAllCheckboxesTable('loans-table', 'сhoose-all-loans');
</script>
@endpush
@endsection
