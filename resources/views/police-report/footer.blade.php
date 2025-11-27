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
      onclick="location.href='{{ route(locale() . '.chosen-object') }}'"
      data-back="{{ __('police.back') }}"
      data-steps='{{ route(locale() . '.police-report') }} {{ route(locale() . '.chosen-object') }} {{ route(locale() . '.chosen-products') }} {{ route(locale() . '.chosen-list-product') }} {{ route(locale() . '.report') }}'
    >
      {{ __('police.back') }}
    </div>
    <button data-button class="button is-accent next-step-perform mb-md-0 mb-3">{{ __('police.next') }}</button>
  </div>
</div>
