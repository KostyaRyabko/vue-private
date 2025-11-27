<table id="crm-desktop-table-contacts" class="crm-table d-table mt-4 with-tooltip">
  <thead>
  <th>{{__('crm.name')}}</th>
  <th>{{__('crm.email')}}</th>
  <th>{{__('crm.phone')}}</th>
  <th>{{__('crm.type')}}</th>
  <th class="text-nowrap">
    {{ __('crm.column_sites') }}
    <small class="tooltip line-tooltip">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="#4C6671" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
      </svg>
      <span class="tooltiptext">{{ __('crm.column_sites_tooltip') }}</span>
    </small>
  </th>
  @if($isCustomer)
{{--    <th>{{ __('crm.has_account') }}</th>
    <th>{{ __('crm.store_admin') }}</th>--}}
    <th>{{ __('crm.user_rights') }}</th>
  @endif
  @if($isAssigned)
    <th>{{__('crm.action')}}</th>
  @endif
  </thead>
  <tbody>
  @foreach($company->contacts as $contact)
    @if($contact !== null)
      <tr data-id="{{ $company->id }}" data-contact-id="{{ $contact->id }}"
      >
        <td>
          @if($isAssigned)
            <a onclick="setCompanyId({{$company->id}})"
               href="{{route(locale() . '.get-contact', ['id' => $contact->id])}}">{{ $contact->name }}</a>
          @else
            {{ $contact->name }}
          @endif
        </td>
        <td><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></td>
        <td><a href="tel:{{ $contact->phone_number }}">{{ $contact->phone_number }}</a></td>
        <td>

            @foreach( \App\Models\CRM\Contact::listTitles() as $id=>$title)
              @if($contact->type == $id) {{__('position.' . $title)}} @endif
            @endforeach

        </td>
        <td>
          @if(!empty($objectsByContacts->{$contact->primary_id}))
            @foreach($objectsByContacts->{$contact->primary_id} as $object)
              @if($loop->first)
                <div class="crm-primary-first">
                  <div class="custom-column-crm">
                    @if(!empty($companyId) && !empty($customerPrimary) && $companyId == $customerPrimary)
                      <a href="{{ route(locale() . '.customer-object', $object->Id) }}">
                        <img src="/assets/images/heroicons/outline/arrow-top-right-on-square.svg" class="heroicon" alt="">
                        {{$object->Rname}}
                      </a>
                    @else
                      {{$object->Rname}}
                    @endif
                  </div>
                  @if(count($objectsByContacts->{$contact->primary_id}) > 1)
                    <div class="crm-primary-contact">
                      <span class="crm-primary-contact-content">+{{count($objectsByContacts->{$contact->primary_id}) - 1}}...</span>
                    </div>
                  @endif
                </div>
              @else
                <div class="custom-column-crm crm-primary-toggle" style="display: none">
                  @if(!empty($companyId) && !empty($customerPrimary) && $companyId == $customerPrimary)
                    <a href="{{ route(locale() . '.customer-object', $object->Id) }}">
                    <img src="/assets/images/heroicons/outline/arrow-top-right-on-square.svg" class="heroicon" alt="">
                    {{$object->Rname}}
                    </a>
                  @else
                    {{$object->Rname}}
                  @endif
                </div>
              @endif
            @endforeach
          @endif
        </td>
          @if($isCustomer)
            {{-- <td
              data-value="{{ $contact->has_account ? 'yes' : 'no' }}">{{ $contact->has_account ? __('police.yes') : __('police.no') }}</td>
            <td
              data-value="{{ $contact->store_admin ? 'yes' : 'no' }}">{{ $contact->store_admin ? __('police.yes') : __('police.no') }}</td>--}}
            <td
              @php
                $contactRole = $contact->has_account ? ($contact->store_admin ? __('customer.admin') : __('customer.user')) : __('customer.no_account');
                if ($contact->has_account && !$contact->store_admin && $contact->account_type == 1) {
                    $contactRole = __('customer.buyer_role');
                }
              @endphp
              data-value="{{ $contactRole }}">{{ $contactRole }}
            </td>
          @endif
          @if($isAssigned)
          <td class="status d-flex align-items-center">
            <div class="dropdown-actions d-inline-block d-md-none">
              <button class="actions_dropdown button is-none header-controls-item ml-1 d-inline-block" title="{{ __('navbar.profile') }}">
                <img src="/assets/images/heroicons/outline/ellipsis-vertical.svg" class="heroicon-align-vertical" alt="">
              </button>
              <ul class="dropdown-actions-list">
                <li>
                  <span class="mr-2 send_invite_to_contact" data-contact='{!! json_encode($contact) !!}' data-url="{{ route(locale() . '.send-invite-contact') }}">
                    <img src="/assets/images/heroicons/outline/email.svg" class="heroicon" alt="">
                    <span class="tooltiptext">{{ __('crm.resend_invitation') }}</span>
                  </span>
                </li>
                <li>
                  <span
                    class="mr-2"
                    data-contact-id="{{ $contact->id }}"
                    data-company-id="{{ $company->id }}"
                    data-micromodal-toggle="modal-contact-to-do"
                  >
                    <img src="/assets/images/heroicons/outline/chat-bubble-left-right.svg" class="heroicon" alt="">
                    <span class="tooltiptext">{{ __('crm.comment') }}</span>
                  </span>
                </li>
                <li>
                  <span class="mr-2" data-micromodal-toggle="modal-change-contact" data-contact='{!! json_encode($contact) !!}'>
                    <img src="/assets/images/heroicons/outline/pencil-square.svg" alt="" class="heroicon">
                    <span class="tooltiptext">{{ __('crm.edit') }}</span>
                  </span>
                </li>
                <li>
                  <span>
                    <img src="/assets/images/heroicons/outline/trash.svg" alt="" class="heroicon"
                         data-href="{{route(locale() . '.remove-contact',['id'=>$contact->id, 'company_id' => $company->id])}}"
                         data-micromodal-toggle="modal-remove-contact">
                    <span class="tooltiptext">{{ __('crm.to_delete') }}</span>
                  </span>
                </li>
              </ul>
            </div>
            <span class="mr-2 d-none d-md-inline-block send_invite_to_contact" data-contact='{!! json_encode($contact) !!}' data-url="{{ route(locale() . '.send-invite-contact') }}">
              <small class="tooltip">
                <img src="/assets/images/heroicons/outline/email.svg" class="heroicon" alt="">
                <span class="tooltiptext">{{ __('crm.resend_invitation') }}</span>
              </small>
            </span>
            <span
              class="mr-2 d-none d-md-block"
              data-contact-id="{{ $contact->id }}"
              data-company-id="{{ $company->id }}"
              data-micromodal-toggle="modal-contact-to-do"
            >
              <small class="tooltip">
                <img src="/assets/images/heroicons/outline/chat-bubble-left-right.svg" class="heroicon" alt="">
                <span class="tooltiptext">{{ __('crm.comment') }}</span>
              </small>
            </span>
            <span class="mr-2 d-none d-md-block" data-micromodal-toggle="modal-change-contact" data-contact='{!! json_encode($contact) !!}'>
              <small class="tooltip">
                <img src="/assets/images/heroicons/outline/pencil-square.svg" alt="" class="heroicon">
                <span class="tooltiptext">{{ __('crm.edit') }}</span>
              </small>
            </span>
            <span class="d-none d-md-block">
              <small class="tooltip">
                <img src="/assets/images/heroicons/outline/trash.svg" alt="" class="heroicon"
                     data-href="{{route(locale() . '.remove-contact',['id'=>$contact->id, 'company_id' => $company->id])}}"
                     data-micromodal-toggle="modal-remove-contact">
                <span class="tooltiptext">{{ __('crm.to_delete') }}</span>
              </small>
            </span>
          </td>
        @endif
      </tr>
    @endif
  @endforeach
  </tbody>
</table>

<div class="mt-4" id="crm-mobile-table-contacts">
  @foreach($company->contacts as $contact)
    <div class="record-item d-none" data-id="{{ $company->id }}" data-contact-id="{{ $contact->id }}">
      <div class="d-flex flex-wrap" data-id="${data.companies.data[index_companies].id}">
        <div class="col-sm-5 mt-2 mb-2">
          <div class="record-title">{{__('crm.name')}}</div>
          <div class="crm-table-mobile-record-text">
            @if($isAssigned)
              <a onclick="setCompanyId({{$company->id}})"
                 href="{{route(locale() . '.get-contact', ['id' => $contact->id])}}">{{ $contact->name }}</a>
            @else
              {{ $contact->name }}
            @endif
          </div>
        </div>

        <div class="col-sm-5 mt-2 mb-2">
          <div class="record-title">{{__('crm.email')}}</div>
          <div class="crm-table-mobile-record-text">{{ $contact->email }}</div>
        </div>

        <div class="col-sm-5 mt-2 mb-2">
          <div class="record-title">{{__('crm.phone')}}</div>
          <div class="crm-table-mobile-record-text">{{ $contact->phone_number }}</div>
        </div>

        <div class="col-sm-5 mt-2 mb-2">
          <div class="record-title">{{__('crm.contact_type')}}</div>
          <div class="crm-table-mobile-record-text">

              @foreach( \App\Models\CRM\Contact::listTitles() as $id=>$title)
                @if($contact->type == $id) {{__('position.' . $title)}} @endif
              @endforeach

          </div>
        </div>

        @if($isCustomer)
          <div class="col-sm-5 mt-2 mb-2">
            <div class="record-title">{{__('crm.has_account')}}</div>
            <div data-value="{{ $contact->has_account ? 'yes' : 'no' }}"
                 class="crm-table-mobile-record-text">{{ $contact->has_account ? __('police.yes') : __('police.no') }}</div>
          </div>
          <div class="col-sm-5 mt-2 mb-2">
            <div class="record-title">{{__('crm.store_admin')}}</div>
            <div data-value="{{ $contact->store_admin ? 'yes' : 'no' }}"
                 class="crm-table-mobile-record-text">{{ $contact->store_admin ? __('police.yes') : __('police.no') }}</div>
          </div>
        @endif
        @if($isAssigned)
          <div class="col-sm-5 mt-2 mb-2">
            <div class="record-title">{{__('crm.action_crud')}}</div>
            <div class="crm-table-mobile-record-text">
                          <span
                            class="mr-3"
                            data-contact-id="{{ $contact->id }}"
                            data-company-id="{{ $company->id }}"
                            data-micromodal-toggle="modal-contact-to-do"
                          >
                            <img src="/assets/images/heroicons/outline/chat-bubble-left-right.svg" class="heroicon" alt="">
                          </span>
              <span class="mr-3" data-micromodal-toggle="modal-change-contact"  data-contact='{!! json_encode($contact) !!}'>
                            <img src="/assets/images/pencil_icon.svg" class="heroicon" alt="">
                          </span>
              <span>
                            <img src="/assets/images/delete_icon.svg" class="heroicon" alt=""
                                 data-href="{{route(locale() . '.remove-contact',['id'=>$contact->id, 'company_id' => $company->id])}}"
                                 data-micromodal-toggle="modal-remove-contact">
                          </span>
            </div>
          </div>
        @endif
      </div>
    </div>
  @endforeach
</div>
