@extends('layouts.app')
@php
  /**
   * @var \App\Models\CRM\Company $company
   */
@endphp
@section('content')
  <div class="wrapper">
    {{-- <div class="main-part crm-box"> --}}
    <div class="main-part crm-box">

      <div
        class="crm-box-top-part"
        style="align-items: center;"
      >
        <div id="arrow-back" class="crm-step-back">
          <a href="{{ url()->previous() }}">
            <svg width="16" height="12" viewBox="0 0 16 12" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M16 5L3.83 5L7.41 1.41L6 0L0 6L6 12L7.41 10.59L3.83 7L16 7V5Z" fill="#2984D9"/>
            </svg>
          </a>
        </div>
      </div>

      <div
        class="crm-box-top-part"
        style="align-items: center;"
      >
        <p>Nytt företag</p>
      </div>

      <div class="crm-company-tabs">


        <div class="crm-company-tabs-body">
          <div class="general-info" data-tab="general_info">

            @if ($errors->any())
              <div class="alert alert-danger">
                <ul>
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif


            <form
              method="POST"
              id="general-info-tab-main-company-info-form"
              class="row google-address-block"
              action="{{route(locale() . '.create-company-confirm')}}"
            >
              @csrf

              <div class="col-sm-6 mt-3">
                <label>{{__('crm.name')}}*</label>
                <input type="text" name="name" autocomplete="off" class="form-input" value="{{old('name')}}" required>
              </div>
              <div class="col-sm-6 mt-3">
                <label>{{__('crm.org_number')}}*</label>
                <input type="text" name="org_number" autocomplete="off" class="form-input" value="{{old('org_number')}}" required>
              </div>


              <div class="col-sm-6 mt-3">
                <label>{{__('crm.phone')}}</label>
                <input type="text" name="phone" autocomplete="off" class="form-input" value="{{old('phone')}}">
              </div>

              <div class="col-sm-6 mt-3">
                <label>{{__('crm.email')}}</label>
                <input type="email" name="email" autocomplete="off" class="form-input" value="{{old('email')}}">
              </div>

              <div class="col-sm-6 mt-3">
                <label>Fakturering e-postadress</label>
                <input type="email" name="fakturamail" autocomplete="off" class="form-input" value="{{old('fakturamail')}}">
              </div>


              <div class="col-sm-6 mt-3">
                <label>Momsregistreringsnummer</label>
                <input type="text" name="vat_number" autocomplete="off" class="form-input" value="{{old('vat_number')}}">
              </div>

              <div class="col-sm-6 mt-3">
                <label>Adress</label>
                <input
                  type="text"
                  name="utd_adress"
                  autocomplete="off"
                  class="form-input google-address-input"
                  placeholder=""
                  value="{{old('utd_adress')}}"
                >
              </div>

              <div class="col-sm-6 mt-3">
                <label>Ort</label>
                <input
                  type="text"
                  name="postort_utd_adress"
                  autocomplete="off"
                  class="form-input google-city-input"
                  value="{{old('postort_utd_adress')}}"
                >
              </div>

              <div class="col-sm-6 mt-3">
                <label>Kommentar</label>
                <textarea class="form-input" name="comment" autocomplete="off" id="comment">{{old('comment')}}</textarea>
              </div>

              <div class="col-sm-6 mt-3">
                <label>Postnummer</label>
                <input
                  type="text"
                  autocomplete="off"
                  name="postnr_utd_adress"
                  class="form-input google-postcode-input"
                  id="postnr_utd_adress"
                  value="{{old('postnr_utd_adress')}}"
                >
              </div>

              <div class="col-sm-6 mt-3">
                <label>Rabattgrupp</label>
                <select
                  name="discount_group_id"
                  class="form-select"
                  id="discount_group_id"
                >
                  <option value="0">Utan rabatt grupp</option>
                  @foreach($discountGroups as $discountGroup)
                    <option value="{{$discountGroup->primary_id}}">{{$discountGroup->name}}</option>
                  @endforeach

                </select>
              </div>


              <div class="col-sm-6 mt-3">
                <label>Primär kontakt namn</label>
                <input
                  type="text"
                  autocomplete="off"
                  name="primary_contact_name"
                  class="form-input"
                  id="primary_contact_name"
                  value="{{old('primary_contact_name')}}"
                >
              </div>

              <div class="col-sm-6 mt-3">
                <label>Primär kontakt e-post</label>
                <input
                  type="email"
                  name="primary_contact_email"
                  class="form-input"
                  autocomplete="off"
                  id="primary_contact_email"
                  value="{{old('primary_contact_email')}}"
                >
              </div>

              <div class="col-sm-6 mt-3">
                <label>Primär kontakt telefon</label>
                <input
                  type="text"
                  name="primary_contact_phone"
                  class="form-input"
                  autocomplete="off"
                  id="primary_contact_phone"
                  value="{{old('primary_contact_phone')}}"
                >
              </div>

              <div class="col-sm-6 mt-3">
                <label>Skapa som kund direkt?</label>
                <select
                  type="checkbox"
                  name="create_as_customer"
                  id="create_as_customer"
                  value="1"
                  autocomplete="off"
                  class="form-select"
                >
                  <option value="0">Nej - sparas i bearbetas</option>
                  <option value="1" {{old('create_as_customer')?'selected':''}}>Ja - skapas i Admin och invite skickas
                  </option>
                </select>
              </div>

              <div class="col-12 mt-3">
                <button class="button is-accent">{{__('crm.save')}}</button>
              </div>
            </form>

          </div>


        </div>
      </div>
    </div>
  </div>


  @push('scripts')
    <script>

    </script>

  @endpush
@endsection
