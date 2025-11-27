@extends('layouts.app')

@section('content')
  <div data-step="4" class="wrapper">
    @include('police-report.steps')
    <div class="box">
      <div class="row">
        <div class="col-12 mt-12 box">
          <h2 class="text-center">{{ __('police.upload_photo.title') }}</h2>

          <div class="mt-4">{{ __('police.upload_photo.info') }} <br class="d-md-none"> {{ __('police.upload_photo.info_second') }}</div>

          <form id="form-upload" action="{{ route(locale() . '.upload-report') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mt-2 upload-line flex-column">
              <input id="file-upload" class="file-input" type="file" name="report_files[]" accept="image/*" multiple/>

              <div class="d-none" id="flie-upload-block">
                <div class="">{{ __('police.upload_photo.choose_photos') }}</div>
                <label for="file-upload" class="custom-file-upload">
                  {{ __('police.upload_photo.btn_load') }}
                </label>
              </div>

              <div class="d-none drug-n-drop-container mb-3" id="drug-n-drop">
                <label for="file-upload" class="drug-n-drop-inner-block">
                  <img src="/assets/images/heroicons/outline/document-arrow-up.svg" class="heroicon d-md-none d-flex" alt="">
                  <span class="box__dragndrop text-center"> {{__('police.upload_photo.file_upload_text.part_1')}}&nbsp; {{__('police.upload_photo.file_upload_text.part_2')}}</span>
                </label>
              </div>
            </div>

            <div class="list-of-choosen-photos {{ empty($filesSelected) ? 'd-none' : '' }}" id="list-of-choosen-photos">

              @foreach($filesSelected ?? [] as $index => $item)
                <div class="d-flex justify-content-between stored-file-item">
                  <input type="hidden" name="stored_files[]" value="{{ $item['file_name'] }}">
                  <div>{{ $index + 1 }} {{ $item['file_name'] }}</div>
                  <div class="align-items-center remove-stored-file">
                    <img src="/assets/images/heroicons/outline/x-mark.svg" class="heroicon link" alt="">
                  </div>
                </div>
              @endforeach
            </div>

            <div id="cause" class="d-none mt-4">
              <div class="form-field mb-0">
                <input class="form-selector" id="checkbox" type="checkbox" name="cause">
                <label class="form-label pl-3" for="checkbox"> </label>
              </div>
              <label class="ml-2 mb-0" style="cursor: pointer; font-weight: 700;" for="checkbox">{{ __('police.upload_photo.reason_not_uploaded') }}</label>
            </div>
            @error('cause')
              <p class="mt-2" style="color: red">{{ $message }}</p>
            @enderror

            @error('report_files')
            <p class="mt-2" style="color: red">{{ $message }}</p>
            @enderror

            @error('report_files.*')
            <p class="mt-2" style="color: red">{{ $message }}</p>
            @enderror

            <div class="steps-footer-container d-flex flex-md-row flex-column flex-column-reverse">
              <div class="col-md-6 col p-0">
                <button class="btn-cancel" id="cancel_report" style="outline: none;">
                  <span class="adapvive">{{ __('police.cancel_report') }}</span> &nbsp;
                </button>
              </div>
              <div class="col-md-6 col mb-md-0 mb-3 p-0 d-flex justify-content-end flex-md-row flex-column flex-column-reverse">
                <div
                  id="btn_back"
                  data-redirect-locale="{{ route(locale() . '.chosen-list-product') }}"
                  class="prev-step-perform prev-step-files"
                  data-back="{{ __('police.back') }}"
                  data-steps='{{ route(locale() . '.police-report') }} {{ route(locale() . '.chosen-object') }} {{ route(locale() . '.chosen-products') }} {{ route(locale() . '.chosen-list-product') }} {{ route(locale() . '.report') }}'
                >
                  {{ __('police.back') }}
                </div>
                <button id="btn-form-upload" data-button class="button is-accent next-step-perform mb-md-0 mb-3">{{ __('police.next') }}</button>
              </div>
            </div>

          </form>
        </div>
      </div>
  </div>
  </div>
  @push('scripts')
  <script>

    const formUpload = document.getElementById('form-upload')
    formUpload.addEventListener('submit', () => {
      document.getElementById('btn-form-upload').disabled = true
    })
  </script>
  @endpush
@endsection
