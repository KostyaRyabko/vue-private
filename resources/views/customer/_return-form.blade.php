@if(!empty($possibleReturn['tools']) || !empty($possibleReturn['loan']))
<div class="col-12 mt-4">
  <h2>{{ __('customer.return_title') }}:</h2>
  <form action="{{ route(locale() . '.cart.return-order') }}" method="post">
    @csrf
    @method('post')
    <input type="hidden" name="object_id" value="{{ $objectId }}">
    @error('products')
    @if(session()->has('error-message'))
    <div class="message is-critic">{{ session()->get('error-message') }}</div>
    @endif
    @enderror
    <!-- mobile start -->
    @if(!empty($possibleReturn['tools']) || !empty($possibleReturn['loan']))
      <h3>{{ __('customer.loan') }}</h3>

      <div class="form-field m-3 d-flex justify-content-between flex-wrap align-items-center">
        <div class="d-flex align-items-end">
          <input class="form-selector" type="checkbox" id="сhoose-all">
          <label class="form-label pl-3" for="сhoose-all"> </label>
          <div class="ml-2">{{ __('police.choose_prodact.choose_all_checkbox') }}</div>
        </div>

        <div>
          <div class="sort-by d-flex d-md-none justify-content-end">
            <button class="sort-by-button" type="button">
              {{ __('police.sort_by') }}
              <span class="select-sort-by">{{ __('customer.name') }}</span>
              <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M3.53424 5.81812H11.5749C12.1311 5.81812 12.4092 6.48999 12.0155 6.88374L7.99674 10.9056C7.75299 11.1494 7.35611 11.1494 7.11236 10.9056L3.09361 6.88374C2.69986 6.48999 2.97799 5.81812 3.53424 5.81812Z" fill="#4A6671"/>
              </svg>
            </button>
            <ul class="sort-by-list">
              <li class="sort-by-item" data-sort="name">{{ __('customer.name') }}</li>
              <li class="sort-by-item" data-sort="code">{{ __('customer.code') }}</li>
            </ul>
          </div>
        </div>
      </div>
    @endif

    @if(!empty($possibleReturn['tools']) || !empty($possibleReturn['loan']))
      <div class="d-md-block">
        <table class="tablesorter sites-table" data-sortlist="[[2,0]]">
          <thead>
            <tr>
              <th style="width: 10%;" data-sorter="false" class="">{{ __('customer.select') }}</th>
              <th data-sorter="false" style="width: 10%"></th>
              <th>{{ __('customer.name') }}</th>
              <th style="width: 40%">{{ __('customer.code') }}</th>
            </tr>
          </thead>
          <tbody>
            @foreach(collect($possibleReturn['tools'])->sortBy('name') as $tool)
              <tr>
                <td class="">
                  <div class="form-field mb-0">
                    <input class="form-selector" id="{{ $tool['id'] }}" type="checkbox" name="products[tools][{{ $tool['id'] }}][id]" value="{{ $tool['id'] }}">
                    <label class="form-label pl-3" for="{{ $tool['id'] }}">&#8201;</label>
                  </div>
                  <input type="hidden" name="products[tools][{{ $tool['id'] }}][code]" value="{{ $tool['code'] }}">
                  <input type="hidden" name="products[tools][{{ $tool['id'] }}][name]" value="{{ $tool['name'] }}">
                  <input type="hidden" name="products[tools][{{ $tool['id'] }}][tool_type_id]" value="{{ $tool['tool_type_id'] ?? '' }}">
                </td>
                <td></td>
                <td><label for="{{ $tool['id'] }}" class="m-0">{{ $tool['name'] }}</label></td>
                <td>{{ $tool['code'] }}</td>
              </tr>
            @endforeach
            @foreach(collect($possibleReturn['loan'])->sortBy('name') as $loan)
              <tr>
                <td>
                  <div class="form-field mb-0">
                    <input class="form-selector" type="checkbox" id="{{ $loan['id'] }}" name="products[loan][{{ $loan['id'] }}][id]" value="{{ $loan['id'] }}">
                    <label class="form-label pl-3" for="{{ $loan['id'] }}">&#8201;</label>
                  </div>
                  <input type="hidden" name="products[loan][{{ $loan['id'] }}][code]" value="{{ $loan['code'] }}">
                  <input type="hidden" name="products[loan][{{ $loan['id'] }}][name]" value="{{ $loan['name'] }}">
                </td>
                <td>
                  <input type="hidden" name="products[loan][{{ $loan['id'] }}][amount]" value="{{ $loan['amount'] }}">
                  <input type="hidden" name="products[loan][{{ $loan['id'] }}][old_amount]" value="{{ $loan['amount'] }}">
                  <input type="number" class="form-input is-micro sync-input" data-sync-input="products[loan][{{ $loan['id'] }}][amount]" value="{{ $loan['amount'] }}" min="1" max="{{ $loan['amount'] }}" aria-label="{{ __('customer.amount') }}" style="width: 50px;">
                </td>
                <td>{{ $loan['name'] }}</td>
                <td style="width: 20%">{{ $loan['code'] }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="d-none mobile-box-checkout">
        @foreach($possibleReturn['tools'] as $tool)
          <label class="record-item d-block checkable" for="{{ $tool['id'] }}" data-checkbox-id="{{ $tool['id'] }}">
            <div class="row">
              <div class="col-12">
                <div class="record-title">{{ __('customer.code') }}:</div>
                {{ $tool['code'] }}
              </div>
              <div class="col-12">
                <div class="record-title">{{ __('customer.name') }}:</div>
                <div data-name="">{{ $tool['name'] }}</div>
              </div>
            </div>
          </label>
        @endforeach

        @foreach($possibleReturn['loan'] as $loan)
          <label class="record-item d-block checkable" for="{{ $loan['id'] }}" data-checkbox-id="{{ $loan['id'] }}">
            <div class="row">
              <div class="col-12">
                <div class="record-title">{{ __('customer.code') }}:</div>
                {{ $loan['code'] }}
              </div>
              <div class="col-12">
                <div class="record-title">{{ __('customer.name') }}:</div>
                <div data-name="">{{ $loan['name'] }}</div>
              </div>
              <div class="col-12">
                <div class="record-title">{{ __('customer.amount') }}:</div>
                <input type="number" class="form-input is-small sync-input" data-sync-input="products[loan][{{ $loan['id'] }}][amount]" value="{{ $loan['amount'] }}" min="1" max="{{ $loan['amount'] }}" style="width: 150px;">
              </div>
            </div>
          </label>
        @endforeach
      </div>
    @endif

    <div class="row mt-5">
      <div class="col-md-8 col-lg-6">
        <div class="row">
          <div class="col-12">
            <button class="button is-secondary">{{ __('customer.submit') }}</button>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>
@endif

@push('scripts')
<script>
  let mobileBlocks = document.querySelectorAll('.record-item.d-block.checkable')
  mobileBlocks = Array.from(mobileBlocks)
  mobileBlocks.sort((a, b) => {
    if (a.querySelector('[data-name]').innerText < b.querySelector('[data-name]').innerText) {
      return -1
    } else if (a.querySelector('[data-name]').innerText > b.querySelector('[data-name]').innerText) {
      return 1
    }
    return 0
  })

  const mobileBlock = $('.d-md-none.mobile-box-checkout')
  mobileBlock.empty()
  mobileBlocks.forEach(element => {
    mobileBlock.append(element)
  })


  const mobileSortByNameBtn = document.getElementById('mobile-sort-by-name-btn')

  if (mobileSortByNameBtn) {
    mobileSortByNameBtn.addEventListener('click', e => {
      e.preventDefault()
      const toolsAndLoansBlocks = document.querySelector('.d-md-none.mobile-box-checkout')

      let toolsAndLoans = Array.from(toolsAndLoansBlocks.querySelectorAll('[data-checkbox-id]'))

      const angle = e.target.querySelector('i')

      if (angle.className == 'fas fa-angle-down') {
        angle.className = 'fas fa-angle-up'
        // по возрастанию

        toolsAndLoans.sort((a, b) => {
          return a.querySelector('[data-name]').innerHTML.localeCompare(b.querySelector('[data-name]').innerHTML)
        })
      } else {
        // по убыванию
        angle.className = 'fas fa-angle-down'

        toolsAndLoans.sort((a, b) => {
          return b.querySelector('[data-name]').innerHTML.localeCompare(a.querySelector('[data-name]').innerHTML)
        })
      }

      toolsAndLoansBlocks.innerHTML = ''

      toolsAndLoans.forEach(tool => {
        toolsAndLoansBlocks.append(tool)
      })
    })
  }
  jQuery(document).ready(function($) {
    $('.sort-by-button').click(function() {
      $('.sort-by-list').toggle();
    });

    $('.sort-by-item').click(function() {
      $('.sort-by-list').hide();
      $('.select-sort-by').text($(this).text());

      const sortBy = $(this).data('sort') === 'name' ? 2: 3;
      $(".sites-table").find(`th:eq(${sortBy})`).trigger("sort");
    });

    $(document).on('click', function(e) {
      const target = $(e.target);
      if (!target.closest('.sort-by-button').length && !target.closest('.sort-by-list').length) {
        $('.sort-by-list').hide();
      }
    });
  });
</script>
@endpush
