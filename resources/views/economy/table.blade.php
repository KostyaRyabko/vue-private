@php
  use App\Helpers\Helper;
@endphp

<div class="economy-filterable-table">
  <table class="tablesorter tablesorter-cot" id="table-sort">
    <thead>
    <tr>
      <th data-sorter="false">{{ __('economy.filters.invnummer') }}</th>
      <th data-sorter="false">{{ __('economy.filters.company') }}</th>
      <th data-sorter="false">{{ __('economy.filters.reference') }}</th>
      <th>{{ __('economy.filters.duedate') }}</th>
      <th data-sorter="false">{{ __('economy.filters.amount') }} <span class="unaccent-text">({{ __('economy.excludevat') }})</span>
      </th>
      <th data-sorter="false">{{ __('economy.filters.ocrnum') }}</th>
      <th>{{ __('economy.filters.status') }}</th>
      <th>{{ __('economy.filters.type') }}</th>
      <th data-sorter="false">{{ __('economy.filters.action') }}</th>
    </tr>
    </thead>
    <tbody>
    @foreach($invoices as $item)
      @php
        if(!Helper::isShopAdmin() && !Helper::isSuperAdmin() && !Helper::isSeller()) {
            $skipFlag = true;

            if (isset($item->formattedData->object->contact) && session('user')->id == $item->formattedData->object->contact->id) {
                $skipFlag = false;
            }
            foreach ($item->formattedData->object->secondaryContacts ?? [] as $contact) {
                if ($contact->id == session('user')->id) {
                    $skipFlag = false;
                }
            }
           if (isset($skipFlag) && $skipFlag) continue;
        }

        $statusHidden = $item->status;
        if ($item->status === 5) {
          $statusHidden = 1;
        }
        $type = $item->type === 2 ? 1 : $item->type;

      @endphp
      <tr data-status="{{ $statusHidden }}" data-type="{{ $type }}">
        <td class="invoice-number">{{ $item->number }}</td>
        <td class="customer-name">
          {{ (!empty($item->formattedData->object)) ? $item->formattedData->object->name : '' }}
        </td>
        <td>
          {{ (!empty($item->formattedData->object) && isset($item->formattedData->object->contact)) ? $item->formattedData->object->contact->name : '' }}</td>
        <td class="due-date-column">{{ $item->due_date }}</td>
        <td>{{ number_format( $item->sum, 2, ',', ' ' ) }} kr</td>
        <td>{{ $item->ocr_number }}</td>
        <td>
          <div class="list-status-item {{ $statuses[$item->status]['slug'] }}-economy-status">
            {{ __('economy.filters.' . $statuses[$item->status]['name']) }}
          </div>
        </td>
        <td class="{{ $types[$type] }}-type-economy">{{ __('economy.filters.' . $types[$type]) }}</td>
        <td>
          <a href="{{ $item->formattedData->link }}" class="d-block text-left" target="_blank"><img
              src="/assets/images/download-ico.svg" alt=""></a>
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
  <div class="not-found-block d-none">
    <div class="not-found-image">
      <img src="/assets/images/match-not-found.png" alt="">
    </div>
    <div class="not-found-text">{{ __('economy.not_found') }}</div>
  </div>
</div>
