<form action="" id="company-data-form" class="d-none google-address-block">
  @csrf
  <h3 class="mt-4">{{ __('profile.customer') }}</h3>
  <input type="hidden" name="id" value="{{ $customer['company_id'] ?? '' }}">
  <div class="row mb-3 mb-md-2">
    <div class="col-md-5 col-lg-4 fw-medium d-flex align-items-center">{{ __('profile.user_name') }}:</div>
    <div class="col-md-7 col-lg-8">
      <input type="text" name="name" class="form-input " value="{{ $user->customer->name ?? '' }}">
    </div>
  </div>
  <div class="row mb-3 mb-md-2">
    <div class="col-md-5 col-lg-4 fw-medium d-flex align-items-center">{{ __('profile.org_id') }}:</div>
    <div class="col-md-7 col-lg-8">
      @if(\App\Helpers\Helper::isSuperAdmin())
        <input type="text" name="org_number" class="form-input " value="{{ $user->customer->orgnumber ?? '' }}">
      @else
        <div class="col-md-7 col-lg-8">{{ $user->customer->orgnumber ?? '' }}</div>
      @endif
    </div>
  </div>
  <div class="row mb-3 mb-md-2">
    <div class="col-md-5 col-lg-4 fw-medium d-flex align-items-center">{{ __('profile.vat') }}:</div>
    <div class="col-md-7 col-lg-8">
      <input type="text" name="vat_number" class="form-input " value="{{ $user->customer->vat ?? '' }}">
    </div>
  </div>
  <div class="row mb-3 mb-md-2">
    <div class="col-md-5 col-lg-4 fw-medium d-flex align-items-center">{{ __('profile.invoice_email') }}:</div>
    <div class="col-md-7 col-lg-8">
      <input type="text" name="company_invoice_email" class="form-input " value="{{ $user->customer->invoice_email ?? '' }}">
    </div>
  </div>
  <div class="row mb-3 mb-md-2">
    <div class="col-md-5 col-lg-4 fw-medium d-flex align-items-center">{{ __('profile.extra_invoice_email') }}:</div>
    <div class="col-md-7 col-lg-8">
      <input type="text" name="company_invoice_extra_email" class="form-input " value="{{ $user->customer->extra_invoice_email ?? '' }}">
    </div>
  </div>
  <div class="row mb-3 mb-md-2">
    <div class="col-md-5 col-lg-4 fw-medium d-flex align-items-center">{{ __('profile.phone') }}:</div>
    <div class="col-md-7 col-lg-8">
      <input type="text" name="phone" class="form-input " value="{{ $user->customer->phone ?? '' }}">
    </div>
  </div>
  <div class="row mb-3 mb-md-2">
    <div class="col-md-5 col-lg-4 fw-medium d-flex align-items-center">{{ __('profile.address') }}:</div>
    <div class="col-md-7 col-lg-8">
      <input
        type="text"
        name="utd_adress"
        class="form-input google-address-input"
        placeholder=""
        value="{{ $user->customer->address ?? '' }}"
      >
    </div>
  </div>
  <div class="row mb-3 mb-md-2">
    <div class="col-md-5 col-lg-4 fw-medium d-flex align-items-center">{{ __('profile.zip') }}:</div>
    <div class="col-md-7 col-lg-8">
      <input
        type="text"
        name="postnr_utd_adress"
        class="form-input google-postcode-input"
        value="{{ $user->customer->zip ?? '' }}"
      >
    </div>
  </div>
  <div class="row mb-3 mb-md-2">
    <div class="col-md-5 col-lg-4 fw-medium d-flex align-items-center">{{ __('profile.city') }}:</div>
    <div class="col-md-7 col-lg-8">
      <input
        type="text"
        name="postort_utd_adress"
        class="form-input google-city-input"
        value="{{ $user->customer->city ?? '' }}"
      >
    </div>
  </div>
  <div class="row mb-3 mb-md-2">
    <div class="col-md-5 col-lg-4 fw-medium d-flex align-items-center">{{ __('profile.email') }}:</div>
    <div class="col-md-7 col-lg-8">
      <input type="text" name="fakturamail" class="form-input " value="{{ $user->customer->email ?? '' }}">
    </div>
  </div>
  <div class="row mb-3 mb-md-2">
    <div class="col-md-5 col-lg-4 fw-medium d-flex align-items-center">{{ __('profile.primary_contact') }}:</div>
    <div class="col-md-7 col-lg-8">
      <div class="col-md-7 col-lg-8 customer-company-company_primary_contact">{{ $user->customer->primary_contact ?? '' }}</div>
    </div>
  </div>
  <div class="row mb-3 mb-md-2">
    <div class="col-md-5 col-lg-4 fw-medium d-flex align-items-center">{{ __('profile.customer_mail_contact') }}:</div>
    <div class="col-md-7 col-lg-8">
      <div class="col-md-7 col-lg-8 customer-company-email">{{ $user->customer->customer_mail_contact ?? '' }}</div>
    </div>
  </div>

  <div class="d-flex justify-content-between mt-4">
    <button type="button" class="button customer-close-form">{{ __('customer.objects.cancel') }}</button>
    <button type="submit" class="button is-secondary">{{ __('customer.objects.save') }}</button>
  </div>
</form>
