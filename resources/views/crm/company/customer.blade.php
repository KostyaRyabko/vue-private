@extends('layouts.app')
@php
  /**
  * @var \App\Models\CRM\Contact $contact
  * @var \App\Models\CRM\Company $company
  */
@endphp
@section('content')
  <div class="wrapper">
    Kundinformation
    <div class="customer_info google-address-block">
      <form method="POST" class="d-none d-md-flex row" action="{{ route(locale().'.move-to-in-customer') }}">
        @csrf
        <input type="hidden" name="id" value="{{$company->id}}">

        <div class="col-md-6 mt-3">
          <label>{{__('crm.name')}}*</label>
          <input type="text" name="name" class="form-input @error('name') border-danger @enderror" value="{{ old('name') ?? $company->name}}">
        </div>

        <div class="col-md-6 mt-3">
          <label>{{__('crm.phone')}}*</label>
          <input type="text" name="phone" class="form-input @error('phone') border-danger @enderror" value="{{ old('phone') ?? $company->phone ?? ''}}">
        </div>

        <div class="col-md-6 mt-3">
          <label>{{__('crm.email')}}*</label>
          <input type="text" name="email" class="form-input @error('email') border-danger @enderror" value="{{ old('email') ?? ($company->email ?? '')}}">
        </div>

        <div class="col-md-6 mt-3">
          <label>{{__('profile.fakturamail')}}*</label>
          <input type="text" name="fakturamail" class="form-input @error('fakturamail') border-danger @enderror"
                 value="{{ old('fakturamail') ?? $company->fakturamail }}">
        </div>

        <div class="col-md-6 mt-3">
          <label>{{__('crm.org_number')}}*</label>
          <input type="text" name="org_number" class="form-input @error('org_number') border-danger @enderror" value="{{ old('org_number') ?? ($company->org_number ?? '' )}}">
        </div>

        <div class="col-md-6 mt-3">
          <label>{{__('profile.vat')}}*</label>
          <input type="text" name="vat_number" class="form-input @error('vat_number') border-danger @enderror" value="{{ old('vat_number') ?? ($company->vat_number ?? '')}}">
        </div>

        <div class="col-md-6 mt-3">
          <label>{{__('profile.address')}}*</label>
          <input
            type="text"
            name="utd_adress"
            class="form-input google-address-input @error('utd_adress') border-danger @enderror"
            placeholder=""
            value="{{ old('utd_adress') ?? $company->utd_adress }}"
          >
        </div>

        <div class="col-md-6 mt-3">
          <label>{{__('profile.city')}}*</label>
          <input
            type="text"
            name="postort_utd_adress"
            class="form-input google-city-input @error('postort_utd_adress') border-danger @enderror"
            value="{{ old('postort_utd_adress') ?? $company->postort_utd_adress }}"
          >
        </div>

        <div class="col-md-6 mt-3">
          <label>{{__('profile.zip')}}*</label>
          <input
            type="text"
            name="postnr_utd_adress"
            class="form-input google-postcode-input @error('postnr_utd_adress') border-danger @enderror"
            value="{{ old('postnr_utd_adress') ?? $company->postnr_utd_adress }}"
          >
        </div>

        <div class="col-md-6 mt-3">
          <label>{{__('profile.comment')}}</label>
          <input type="text" name="comment" class="form-input @error('comment') border-danger @enderror"
                 value="{{ old('comment') ?? $company->comment }}">
        </div>

        <div class="col-12">
          <div class="">
            <h3>{{__('crm.contacts')}}</h3>
            @if(empty($company->customer->primary_id))
              <button type="button" class="button is-accent" data-micromodal-trigger="modal-add-new-contact">{{__('crm.add_new_contact')}}</button>
            @endif
          </div>
        </div>

        <div class="col-12">
          <table id="crm-desktop-table-contacts" class="crm-table d-none d-md-table mt-4">
            <thead>
            <th>{{__('crm.name')}}</th>
            <th>{{__('crm.email')}}</th>
            <th>{{__('crm.phone')}}</th>
            <th>{{__('crm.type')}}</th>
            <th>{{ __('crm.user_rights') }}</th>
            <th>{{__('crm.action_crud')}}</th>
            </thead>
            <tbody>
            @foreach($company->contacts as $contact)
              <tr data-id="{{ $contact->id }}"
              >
                <td>
                  <input type="hidden" name="contact[{{ $contact->id }}][id]" value="{{ $contact->id }}">
                  <input type="text"
                         class="form-input"
                         name="contact[{{ $contact->id }}][name]"
                         value="{{ old('contact.'.$contact->id.'.name', $contact->name) }}"
                  >
                </td>
                <td>
                  <input type="text"
                         class="form-input @if($errors->has('contact.'.$contact->id.'.email')) border-danger @endif"
                         name="contact[{{ $contact->id }}][email]"
                         value="{{ old('contact.'.$contact->id.'.email', $contact->email) }}"
                  >
                </td>
                <td>
                  <input type="text"
                         class="form-input"
                         name="contact[{{ $contact->id }}][phone_number]"
                         value="{{ old('contact.'.$contact->id.'.phone_number', $contact->phone_number) }}"
                  >
                </td>
                <td>
                  @foreach( \App\Models\CRM\Contact::listTitles() as $id=>$title)
                    @if($contact->type == $id) {{__('position.' . $title)}} @endif
                  @endforeach
                </td>
                <td
                  @php
                    $contactRole = $contact->has_account ? ($contact->store_admin ? 'Administrator' : 'User') : 'No account';
                  @endphp
                  data-value="{{ $contactRole }}">{{ $contactRole }}
                </td>
                <td class="status">
                  <span>
                    @if(empty($company->customer->primary_id))
                      <a href="{{route(locale() . '.remove-contact',['id'=>$contact->id, 'company_id' => $company->id])}}">
                        <img src="/assets/images/delete_icon.svg" alt="">
                      </a>
                    @endif
                  </span>
                </td>
              </tr>
            @endforeach
            </tbody>
          </table>
        </div>

        @if(empty($company->customer->primary_id))
          <div class="col-12 mt-3">
            <input type="submit" class="button is-accent" value="{{__('crm.save')}}">
          </div>
        @endif
      </form>

      <form method="POST" class="row d-md-none" action="{{ route(locale().'.move-to-in-customer') }}">
        @csrf
        <input type="hidden" name="id" value="{{$company->id}}">

        <div class="col-md-6 mt-3">
          <label>{{__('crm.name')}}</label>
          <input type="text" name="name" class="form-input @error('name') border-danger @enderror" value="{{ old('name') ?? $company->name}}">
        </div>

        <div class="col-md-6 mt-3">
          <label>{{__('crm.email')}}</label>
          <input type="text" name="email" class="form-input @error('email') border-danger @enderror" value="{{ old('email') ?? ($company->email ?? '')}}">
        </div>

        <div class="col-md-6 mt-3">
          <label>{{__('crm.org_number')}}</label>
          <input type="text" name="org_number" class="form-input @error('org_number') border-danger @enderror" value="{{ old('org_number') ?? ($company->org_number ?? '' )}}">
        </div>

        <div class="col-md-6 mt-3">
          <label>{{__('profile.vat')}}</label>
          <input type="text" name="vat_number" class="form-input @error('vat_number') border-danger @enderror" value="{{ old('vat_number') ?? ($company->vat_number ?? '')}}">
        </div>

        <div class="col-md-6 mt-3">
          <label>{{__('profile.address')}}</label>
          <input type="text" name="utd_adress" class="form-input @error('utd_adress') border-danger @enderror" value="{{ old('utd_adress') ?? $company->utd_adress }}">
        </div>

        <div class="col-md-6 mt-3">
          <label>{{__('profile.zip')}}</label>
          <input type="text" name="postnr_utd_adress" class="form-input @error('postnr_utd_adress') border-danger @enderror"
                 value="{{ old('postnr_utd_adress') ?? $company->postnr_utd_adress }}">
        </div>
        <div class="col-md-6 mt-3">
          <label>{{__('profile.city')}}</label>
          <input type="text" name="postort_utd_adress" class="form-input @error('postort_utd_adress') border-danger @enderror"
                 value="{{ old('postort_utd_adress') ?? $company->postort_utd_adress }}">
        </div>

        <div class="col-md-6 mt-3">
          <label>{{__('profile.fakturamail')}}</label>
          <input type="text" name="fakturamail" class="form-input @error('fakturamail') border-danger @enderror"
                 value="{{ old('fakturamail') ?? $company->fakturamail }}">
        </div>

        <div class="col-md-6 mt-3">
          <label>{{__('profile.comment')}}</label>
          <input type="text" name="comment" class="form-input @error('comment') border-danger @enderror"
                 value="{{ old('comment') ?? $company->comment }}">
        </div>

        <div class="col-12">
          <div class="">
            <h3>{{__('crm.contacts')}}</h3>
            @if(empty($company->customer->primary_id))
              <button type="button" class="button is-accent" data-micromodal-trigger="modal-add-new-contact">{{__('crm.add_new_contact')}}</button>
            @endif
          </div>
        </div>

        <div id="crm-mobile-table-contacts" class="col-12 mt-4">
          @foreach($company->contacts as $contact)
            <div class="record-item" style="cursor: pointer"  data-id="{{ $contact->id }}">
              <div class="d-flex flex-wrap">

                <div class="col-sm-5 mt-2 mb-2">
                  <div class="record-title">{{__('crm.name')}}</div>
                  <div class="crm-table-mobile-record-text">
                    <input type="hidden" name="contact[{{ $contact->id }}][id]" value="{{ $contact->id }}">
                    <input type="text" class="form-input" name="contact[{{ $contact->id }}][name]" value="{{ $contact->name }}">
                  </div>
                </div>

                <div class="col-sm-5 mt-2 mb-2">
                  <div class="record-title">{{__('crm.email')}}</div>
                  <div class="crm-table-mobile-record-text">
                    <input type="text" class="form-input @if($errors->has('contact.'.$contact->id.'.email')) border-danger @endif" name="contact[{{ $contact->id }}][email]" value="{{ $contact->email }}">
                  </div>
                </div>

                <div class="col-sm-5 mt-2 mb-2">
                  <div class="record-title">{{__('crm.phone')}}</div>
                  <div class="crm-table-mobile-record-text">
                    <input type="text" class="form-input" name="contact[{{ $contact->id }}][phone_number]" value="{{ $contact->phone_number }}">
                  </div>
                </div>

                <div class="col-sm-5 mt-2 mb-2">
                  <div class="record-title">{{__('crm.has_account')}}</div>
                  <div class="crm-table-mobile-record-text">
                    <input class="contact-has-account form-input" type="checkbox" @if($contact->has_account) checked @endif value="1">
                  </div>
                </div>

                <div class="col-sm-5 mt-2 mb-2">
                  <div class="record-title">{{__('crm.store_admin')}}</div>
                  <div class="crm-table-mobile-record-text">
                    <input class="contact-store-admin form-input" type="checkbox" @if($contact->store_admin) checked @endif value="1">
                  </div>
                </div>

                <div class="col-sm-5 mt-2 mb-2">
                  <div class="record-title">{{__('crm.action_crud')}}</div>
                  <div class="crm-table-mobile-record-text">
                    <span>
                      <a href="{{route(locale() . '.remove-contact',['id'=>$contact->id, 'company_id' => $company->id])}}">
                        <img src="/assets/images/delete_icon.svg" alt="">
                      </a>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>

        @if(empty($company->customer->primary_id))
          <div class="col-12 mt-3">
            <input type="submit" class="button is-accent" value="{{__('crm.save')}}">
          </div>
        @endif
      </form>

    </div>
  </div>

  <div class="modal micromodal-slide" id="modal-add-new-contact" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-add-new-contact">
        <header class="modal__header">
          <h2 class="crm-modal-title" id="modal-add-new-contact">
            {{__('crm.add_new_contact')}}
          </h2>
          <button class="modal__close" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <main class="modal__content" id="modal-add-new-contact">
          <form id="form_add_new_contact" class="row" action="{{route(locale() . '.add-new-contact')}}" method="POST">
            @csrf
            <input type="hidden" name="new_contact_company_id" value="{{ $company->id }}">

            <div class="col-12 mt-3">
              <label>{{__('crm.name')}}</label>
              <input type="text" name="new_contact_name" autocomplete="off" class="form-input">
            </div>

            <div class="col-12 mt-3">
              <label>{{__('crm.phone')}}</label>
              <input type="text" name="new_contact_phone_number" autocomplete="off" class="form-input">
            </div>

            <div class="col-12 mt-3">
              <label>{{__('crm.email')}}</label>
              <input type="text" name="new_contact_email" autocomplete="off" class="form-input">
            </div>

            <div class="col-12 mt-3">
              <label>{{__('crm.type')}}</label>
              <select name="new_contact_type" class="form-select">
                @foreach( \App\Models\CRM\Contact::listTitles() as $id=>$title)
                  <option value="{{$id}}">{{__('position.' . $title)}}</option>
                @endforeach
              </select>
            </div>

            <div class="col-12 mt-3">
              <label>{{__('crm.user_rights')}}</label>
              <select name="new_contact_user_role" class="form-select">
                @foreach(\App\Models\CRM\Contact::listUserRoles() as $id=>$title)
                  <option value="{{$id}}">{{$title}}</option>
                @endforeach
              </select>
            </div>
          </form>
        </main>
        <footer class="modal__footer d-flex flex-column flex-sm-row justify-content-sm-end">
          <button type="button" class="button is-faint-weak is-small mr-sm-2 modal__close_one" data-micromodal-close aria-label="Close this dialog window">
            {{__('crm.cancel')}}
          </button>
          <button id="modal-submit"
                  type="submit"
                  form="form_add_new_contact"
                  class="button is-primary is-small mt-2 mt-sm-0 sendCreateContact">
            {{__('crm.add_new_contact')}}
          </button>
        </footer>
      </div>
    </div>
  </div>
@endsection
@push('scripts')
  <script>
    $(function () {

      $('#crm-desktop-table-contacts').on('click', '.contact-has-account', function () {
        $.ajax({
          type: 'POST',
          url: "{{ route(locale().'.contact-edit-has-account')}}",
          data: {
            _token: "{{ csrf_token() }}",
            id: $(this).closest('tr').data('id'),
            has_account: $(this).prop("checked") === true ? 1 : 0
          },
          success: function (data) {
          }
        })
      });
      $('#crm-desktop-table-contacts').on('click', '.contact-store-admin', function () {
        $.ajax({
          type: 'POST',
          url: "{{ route(locale().'.contact-edit-store-admin')}}",
          data: {
            _token: "{{ csrf_token() }}",
            id: $(this).closest('tr').data('id'),
            store_admin: $(this).prop("checked") === true ? 1 : 0
          },
          success: function (data) {
          }
        })
      });
      $('#form_add_new_contact').on('submit', (e) => {
        e.preventDefault()
        $('input[name=new_contact_email]').removeClass('border-danger');
        $('input[name=new_contact_phone_number]').removeClass('border-danger');
        $('input[name=new_contact_name]').removeClass('border-danger');
        let companyId = $('input[name=new_contact_company_id]').val();
        let name = $('input[name=new_contact_name]').val();
        let phone_number = $('input[name=new_contact_phone_number]').val();
        let email = $('input[name=new_contact_email]').val();
        let type = $('select[name=new_contact_type]').val();
        let user_role = $('select[name=new_contact_user_role]').val();
        let has_account = 0;
        let store_admin = 0;
        if (user_role === 'admin') {
          has_account = 1;
          store_admin = 1;
        } else if (user_role === 'user') {
          has_account = 1;
        }
        $.ajax({
          type: 'POST',
          url: "{{ route(locale().'.add-new-contact')}}",
          data: {
            _token: "{{ csrf_token() }}",
            company_id: companyId,
            name: name,
            phone_number: phone_number,
            email: email,
            type: type,
            has_account: has_account,
            store_admin: store_admin
          },
          error: function (jqXHR) {
            let errors = JSON.parse(jqXHR.responseText).errors;
            if (errors.email !== undefined) {
              $('input[name=new_contact_email]').addClass('border-danger')
            }
            if (errors.name !== undefined) {
              $('input[name=new_contact_name]').addClass('border-danger')
            }
            if (errors.phone_number !== undefined) {
              $('input[name=new_contact_phone_number]').addClass('border-danger')
            }
          },
          success: function (data) {
            console.log(data, 'data');

            // desktop
            $('#crm-desktop-table-contacts tbody').append(`
              <tr data-id="` + data.id + `">
              <td>
                <input type="hidden" name="contact[` + data.id + `][id]" value="` + data.id +`">
                <input type="text" class="form-input" name="contact[` + data.id + `][name]" value="` + data.name +`">
              </td>
              <td>
                <input type="text" class="form-input" name="contact[` + data.id + `][email]" value="` + data.email + `">
              </td>
              <td>
                <input type="text" class="form-input" name="contact[` + data.id + `][phone_number]" value="`+ data.phone_number + `">
              </td>
              <td>
                <input class="contact-has-account form-input" type="checkbox" name="contact[` + data.id + `][has_account]" value="1">
              </td>
              <td>
                <input class="contact-store-admin form-input" type="checkbox" name="contact[` + data.id + `][store_admin]" value="1">
              </td>
              <td class="status">
                <span>
                  <a href="`+ data.remove_url +`">
                    <img src="/assets/images/delete_icon.svg" alt="">
                  </a>
                </span>
              </td>
            </tr>
            `)

            $('#crm-mobile-table-contacts').append(`
              <div class="record-item" style="cursor: pointer" data-id="` + data.id + `">
                <div class="d-flex flex-wrap">

                  <div class="col-sm-5 mt-2 mb-2">
                    <div class="record-title">{{__('crm.name')}}</div>
                    <div class="crm-table-mobile-record-text">
                      <input type="hidden" name="contact[` + data.id + `][id]" value="` + data.id +`">
                      <input type="text" class="form-input" name="contact[` + data.id + `][name]" value="` + data.name +`">
                    </div>
                  </div>

                  <div class="col-sm-5 mt-2 mb-2">
                    <div class="record-title">{{__('crm.email')}}</div>
                    <div class="crm-table-mobile-record-text">
                      <input type="text" class="form-input" name="contact[` + data.id + `][email]" value="` + data.email + `">
                    </div>
                  </div>

                  <div class="col-sm-5 mt-2 mb-2">
                    <div class="record-title">{{__('crm.phone')}}</div>
                    <div class="crm-table-mobile-record-text">
                      <input type="text" class="form-input" name="contact[` + data.id + `][phone_number]" value="`+ data.phone_number + `">
                    </div>
                  </div>

                  <div class="col-sm-5 mt-2 mb-2">
                    <div class="record-title">{{__('crm.has_account')}}</div>
                    <div class="crm-table-mobile-record-text">
                      <input class="contact-has-account form-input" type="checkbox" name="contact[` + data.id + `][has_account]" value="1">
                    </div>
                  </div>

                  <div class="col-sm-5 mt-2 mb-2">
                    <div class="record-title">{{__('crm.store_admin')}}</div>
                    <div class="crm-table-mobile-record-text">
                      <input class="contact-store-admin form-input" type="checkbox" name="contact[` + data.id + `][store_admin]" value="1">
                    </div>
                  </div>

                  <div class="col-sm-5 mt-2 mb-2">
                    <div class="record-title">{{__('crm.action_crud')}}</div>
                    <div class="crm-table-mobile-record-text">
                      <span>
                        <a href="`+ data.remove_url +`">
                          <img src="/assets/images/delete_icon.svg" alt="">
                        </a>
                      </span>
                    </div>
                  </div>

                </div>
              </div>
            `)

            MicroModal.close('modal-add-new-contact')
          }
        })
      })

    });
  </script>
@endpush
