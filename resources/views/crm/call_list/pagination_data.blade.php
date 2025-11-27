<table id="crm-desktop-table" class="crm-table d-none d-md-table">
  <thead>
  <th></th>
  <th>{{__('crm.company_name')}}</th>
  <th>{{__('crm.phone')}}</th>
  {{-- <th class="d-none d-xl-table-cell">Besöksadress</th> --}}
  {{-- <th class="d-none d-xl-table-cell">Bes.postort</th> --}}
  <th class="d-none d-xl-table-cell">Antal anställda</th>
  <th class="d-none d-xl-table-cell">Omsättning</th>
  <th>{{__('crm.status')}}</th>
  <th>{{__('crm.contact')}}</th>
  <th>{{__('crm.status_update')}}</th>
  </thead>

  <tbody class="company-table">
  @foreach($companies as $company)
    <tr onclick="getCompanyDataWrapper({{$company->id}}, 'ajax-content' )" data-company-id="{{$company->id}}">
      <td>
        <div class="form-field mb-0 mr-2">
          <input class="form-selector checked-company" data-device="desktop" id="d{{$company->id}}" type="checkbox" name=""
                 value="{{$company->id}}">
          <label class="form-label pl-3" for="d{{$company->id}}"> </label>
        </div>
      </td>
      <td>
        <a href="{{route(locale() . '.get-company-id')}}/{{$company->id}}">
          {{$company->name}}
        </a>
      </td>
      <td><a href="tel:{{$company->phone}}">{{$company->phone}}</a></td>
      {{-- <td class="d-none d-xl-table-cell">{{$company->besoksadress}}</td> --}}
      {{-- <td class="d-none d-xl-table-cell">{{$company->bes_postort}}</td> --}}
      <td class="d-none d-xl-table-cell">{{$company->min_amount_of_workers}} - {{$company->max_amount_of_workers}}</td>
      <td class="d-none d-xl-table-cell">

        @if(Str::length($company->max_revenue) > 3)
          {{number_format((float)($company->min_revenue / 1000), 1, '.', '')}}-
          {{number_format((float)($company->max_revenue / 1000), 1, '.', '')}} mnkr
        @else
        {{$company->min_revenue}} - {{$company->max_revenue}} tkr
        @endif

      </td>
      <td class="status">
        <button
          class="crm-table-status"
          data-device="desktop"
          data-micromodal-toggle="modal-change-status"
          data-in-progress="{{$company->in_progress}}"
          data-in-customer="{{$company->in_customer}}"
          style="background: {{!empty($company->status['color']) ? $company->status['color'] : ""}};
            width: 100%; white-space: nowrap;"
          onclick="event.stopPropagation()"
        >{{$company->status['name'] ?? \App\Http\Controllers\CRM\CallListController::STATUS_NEW}}</button>
      </td>
      <td>{{$company->getPrimaryContactInitials(true) ?? '-'}}</td>
      <td>{{!empty($company->lastStatus[0]) ? $company->lastStatus[0]->updated_at->format('Y-m-d') : '-'}}</td>
    </tr>
  @endforeach
  </tbody>
</table>

<div id="crm-mobile-table" class="d-md-none">
  @foreach ($companies as $company)
    <div class="record-item" style="cursor: pointer" onclick="getCompanyDataWrapper({{$company->id}}, 'ajax-content' )" data-company-id="{{$company->id}}">
      <div class="d-flex flex-wrap" data-id="{{$company->id}}">
        <div class="col-sm-5 mt-2 mb-2">
          <div class="record-title"></div>
          <div class="crm-table-mobile-record-text">
            <div class="form-field mb-0 mr-2">
              <input class="form-selector checked-company" data-device="mobile" id="m{{$company->id}}" type="checkbox" name=""
                     value="{{$company->id}}">
              <label class="form-label pl-3" for="m{{$company->id}}"> </label>
            </div>
          </div>
        </div>

        <div class="col-sm-5 mt-2 mb-2">
          <div class="record-title">{{__('crm.company_name')}}</div>
          <div class="crm-table-mobile-record-text">
            <a href="{{route(locale() . '.get-company-id')}}/{{$company->id}}">
              {{$company->name}}
            </a>
          </div>
        </div>

        <div class="col-sm-5 mt-2 mb-2">
          <div class="record-title">{{__('crm.phone')}}</div>
          <div class="crm-table-mobile-record-text"><a href="tel:{{$company->phone}}">{{$company->phone ?? '-'}}</a></div>
        </div>

        <div class="col-sm-5 mt-2 mb-2">
          <div class="record-title">Besöksadress</div>
          <div class="crm-table-mobile-record-text"> {{$company->besoksadress}} </div>
        </div>

        <div class="col-sm-5 mt-2 mb-2">
          <div class="record-title">Bes.postort</div>
          <div class="crm-table-mobile-record-text"> {{$company->bes_postort}} </div>
        </div>

        <div class="col-sm-5 mt-2 mb-2">
          <div class="record-title">Antal anställda</div>
          <div class="crm-table-mobile-record-text"> {{$company->min_amount_of_workers}} - {{$company->max_amount_of_workers}} </div>
        </div>

        <div class="col-sm-5 mt-2 mb-2">
          <div class="record-title">Omsättning</div>
          <div class="crm-table-mobile-record-text"> {{$company->min_revenue}} - {{$company->max_revenue}} tkr </div>
        </div>

        <div class="col-sm-5 mt-2 mb-2">
          <div class="record-title">{{__('crm.user')}}</div>
          <div class="crm-table-mobile-record-text">{{$company->getPrimaryContactInitials() ?? '-'}}</div>
        </div>

        <div class="col-sm-5 mt-2 mb-2">
          <div class="record-title">{{__('crm.status_update')}}</div>
          <div class="crm-table-mobile-record-text">{{$company->updated_at_status ?? '-'}}</div>
        </div>

        <div class="col-sm-5 mt-2 mb-2">
          <div class="record-title">{{__('crm.status')}}</div>
          <button
            class="crm-table-mobile-record-text crm-table-status"
            data-device="mobile"
            data-micromodal-toggle="modal-change-status"
            data-in-progress="{{$company->in_progress}}"
            data-in-customer="{{$company->in_customer}}"
            style="background: {{!empty($company->status['color']) ? $company->status['color'] : ""}};
              width: 100%; white-space: nowrap;"
            onclick="event.stopPropagation()"
          >
          {{$company->status['name'] ?? \App\Http\Controllers\CRM\CallListController::STATUS_NEW}}
          </button>
        </div>

      </div>
    </div>
  @endforeach
</div>

@include('crm.call_list.paginate')
