<div id="steps" class="box mt-12 mb-12 police-report-pagination d-flex justify-content-between">


  <div class="police-report-steps">
    <div class="step-title">
      <span class="step-iter">{{ __('police.steps.' . $step) }}:</span>
      <span class="step-name">{{ __('police.steps_titles.' . $step) }}</span>
    </div>
  </div>

<!--  <div class="tabs profile-tabs">
    <div class="step step-active">{{ __('police.instructions.title') }}</div>
    <i class="fal fa-chevron-right"></i>
    <div class="step">{{ __('police.steps.1') }}</div>
    <i class="fal fa-chevron-right"></i>
    <div class="step">{{ __('police.steps.2') }}</div>
    <i class="fal fa-chevron-right"></i>
    <div class="step">{{ __('police.steps.3') }}</div>
    <i class="fal fa-chevron-right"></i>
    <div class="step">{{ __('police.steps.4') }}</div>
    <i class="fal fa-chevron-right"></i>
    <div class="step">{{ __('police.steps.5') }}</div>
  </div>-->

  <div>

  </div>
</div>

<div id="cancel-report-modal" class="close-modal">
  <div class="police-modal-overlay">
    <div  class="police-modal-window">
      <div class="police-modal-header"><i id="close-icon" style="cursor: pointer" class="fas fa-times"></i></div>
      <div class="police-modal-body">{{ __('police.close_modal.text') }}</div>
      <div class="police-modal-footer d-flex justify-content-end">

        <form action="{{ route(locale() . '.delete-report') }}" method="post">
          @csrf
          <button id="yes" type="submit" class="button is-accent text-capitalize ml-2">
            {{ __('police.yes') }}
          </button>
        </form>
        <button id="btn_no" class="button is-accent text-capitalize ml-2">
          {{ __('police.no') }}
        </button>
      </div>
    </div>
  </div>
</div>

@push('scripts')
  <script>
    jQuery(document).ready(function($) {
      $('.steps-footer-container .btn-cancel').click(function (e) {
        e.preventDefault();
        $('#cancel-report-modal').addClass('open-modal');
      })
      $('#cancel-report-modal #close-icon').click(function (e) {
        e.preventDefault();
        $('#cancel-report-modal').removeClass('open-modal');
      })
      $('#cancel-report-modal #btn_no').click(function (e) {
        e.preventDefault();
        $('#cancel-report-modal').removeClass('open-modal');
      })
    })
  </script>
@endpush
