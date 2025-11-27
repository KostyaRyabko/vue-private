@extends('layouts.app')

@section('content')
  <div data-step="0" class="wrapper">
    @include('police-report.steps')
    <div  class="box">
      <div id="profile-tabs-container">
        <div id="tab-info">
          <h2 class="text-center">{{ __('police.instructions.title') }}</h2>

          <ol>
            <li class="mt-4">{{ __('police.instructions.firstinfo') }}</li>
            <li class="mt-4">{{ __('police.instructions.subinfo') }}</li>
          </ol>

          <div class="steps-footer-container row">
            <div class="col-md-6 col-12">
              <button class="btn-cancel" id="cancel_report" style="outline: none;">
                <span class="adapvive">{{ __('police.cancel_report') }}</span> &nbsp;
              </button>
            </div>
            <div class="col-md-6 col-12 mt-md-0 mt-4 d-flex justify-content-end">
              <div
                id="btn_back"
                class="prev-step-perform"
                onclick="location.href='{{ route(locale() . '.customer-objects') }}'"
                data-back="{{ __('police.back') }}"
                data-steps='{{ route(locale() . '.police-report') }} {{ route(locale() . '.chosen-object') }} {{ route(locale() . '.chosen-products') }} {{ route(locale() . '.chosen-list-product') }} {{ route(locale() . '.report') }}'
              >
                {{ __('police.back') }}
              </div>
              <a data-button href="{{ route(locale() . '.chosen-object') }}" class="button is-accent next-step-perform">{{ __('police.next') }}</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
@push('scripts')
  <script>
    const btnNext = document.getElementById('btn_next_police_report')
    btnNext.addEventListener('click', () => {
      btnNext.disabled = true
      location.href='{{ route(locale() . '.chosen-object') }}'
    })
  </script>
  @endpush
