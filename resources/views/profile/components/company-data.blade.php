<div class="company-data-plain">
  <h3 class="mt-4">{{ __('profile.customer') }}</h3>
  <div class="row mb-3 mb-md-2">
    <div class="col-md-5 col-lg-4 fw-medium">{{ __('profile.user_name') }}:</div>
    <div class="col-md-7 col-lg-8 customer-company-name">{{ $user->customer->name ?? '' }}</div>
  </div>
  <div class="row mb-3 mb-md-2">
    <div class="col-md-5 col-lg-4 fw-medium">{{ __('profile.org_id') }}:</div>
    <div class="col-md-7 col-lg-8 customer-company-org_number">{{ $user->customer->orgnumber ?? '' }}</div>
  </div>
  <div class="row mb-3 mb-md-2">
    <div class="col-md-5 col-lg-4 fw-medium">{{ __('profile.vat') }}:</div>
    <div class="col-md-7 col-lg-8 customer-company-vat_number">{{ $user->customer->vat ?? '' }}</div>
  </div>
  <div class="row mb-3 mb-md-2">
    <div class="col-md-5 col-lg-4 fw-medium">{{ __('profile.invoice_email') }}:</div>
    <div class="col-md-7 col-lg-8 customer-company-company_invoice_email">{{ $user->customer->invoice_email ?? '' }}</div>
  </div>
  <div class="row mb-3 mb-md-2">
    <div class="col-md-5 col-lg-4 fw-medium">{{ __('profile.extra_invoice_email') }}:</div>
    <div class="col-md-7 col-lg-8 customer-company-company_invoice_extra_email">{{ $user->customer->extra_invoice_email ?? '' }}</div>
  </div>
  <div class="row mb-3 mb-md-2">
    <div class="col-md-5 col-lg-4 fw-medium">{{ __('profile.phone') }}:</div>
    <div class="col-md-7 col-lg-8 customer-company-phone">{{ $user->customer->phone ?? '' }}</div>
  </div>
  <div class="row mb-3 mb-md-2">
    <div class="col-md-5 col-lg-4 fw-medium">{{ __('profile.address') }}:</div>
    <div class="col-md-7 col-lg-8 customer-company-utd_adress">{{ $user->customer->address ?? '' }}</div>
  </div>
  <div class="row mb-3 mb-md-2">
    <div class="col-md-5 col-lg-4 fw-medium">{{ __('profile.zip') }}:</div>
    <div class="col-md-7 col-lg-8 customer-company-postnr_utd_adress">{{ $user->customer->zip ?? '' }}</div>
  </div>
  <div class="row mb-3 mb-md-2">
    <div class="col-md-5 col-lg-4 fw-medium">{{ __('profile.city') }}:</div>
    <div class="col-md-7 col-lg-8 customer-company-postort_utd_adress">{{ $user->customer->city ?? '' }}</div>
  </div>
  <div class="row mb-3 mb-md-2">
    <div class="col-md-5 col-lg-4 fw-medium">{{ __('profile.email') }}:</div>
    <div class="col-md-7 col-lg-8 customer-company-fakturamail">{{ $user->customer->email ?? '' }}</div>
  </div>
  <div class="row mb-3 mb-md-2">
    <div class="col-md-5 col-lg-4 fw-medium">{{ __('profile.primary_contact') }}:</div>
    <div class="col-md-7 col-lg-8 customer-company-company_primary_contact">{{ $user->customer->primary_contact ?? '' }}</div>
  </div>
  <div class="row mb-3 mb-md-2">
    <div class="col-md-5 col-lg-4 fw-medium">{{ __('profile.customer_mail_contact') }}:</div>
    <div class="col-md-7 col-lg-8 customer-company-email">{{ $user->customer->customer_mail_contact ?? '' }}</div>
  </div>
  @if (\App\Helpers\Helper::isShopAdmin())
    <button type="button" class="button is-secondary switch-to-editor mt-4">{{ __('customer.objects.edit') }}</button>
  @endif
</div>
