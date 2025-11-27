@extends('layouts.app')

@section('content')
  <div class="wrapper">
    <div class="row">
      <div class="col-12 mt-12 box">
        <div class="d-flex flex-md-row flex-column align-items-center align-items-md-start">
            <div style="width: 100px"  class="checkmark-report-completed-column">
              <svg id="Layer_1" class="checkmark-report-completed d-none d-md-block" style="enable-background:new 0 0 612 792;" version="1.1" viewBox="0 0 612 792" xml:space="preserve" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><style type="text/css">
                .st0{fill:#41AD49;}
              </style><g><path class="st0" d="M562,396c0-141.4-114.6-256-256-256S50,254.6,50,396s114.6,256,256,256S562,537.4,562,396L562,396z    M501.7,296.3l-241,241l0,0l-17.2,17.2L110.3,421.3l58.8-58.8l74.5,74.5l199.4-199.4L501.7,296.3L501.7,296.3z"/></g></svg>
              <svg id="Layer_1" class="checkmark-report-completed d-flex d-md-none" width="61" height="60" viewBox="0 0 61 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M6.125 30C6.125 16.5381 17.0381 5.625 30.5 5.625C43.9619 5.625 54.875 16.5381 54.875 30C54.875 43.4619 43.9619 54.375 30.5 54.375C17.0381 54.375 6.125 43.4619 6.125 30ZM39.5257 25.4648C40.1276 24.6222 39.9325 23.4511 39.0898 22.8493C38.2472 22.2474 37.0761 22.4425 36.4742 23.2852L28.3857 34.6091L24.3258 30.5492C23.5936 29.8169 22.4064 29.8169 21.6742 30.5492C20.9419 31.2814 20.9419 32.4686 21.6742 33.2008L27.2992 38.8258C27.6889 39.2156 28.2304 39.4141 28.7797 39.3686C29.3289 39.3232 29.8304 39.0383 30.1508 38.5898L39.5257 25.4648Z" fill="#649E31"/>
              </svg>

            </div>
            <div style="padding: 15px" class="report-completed-side-column">
              {{-- <h2 style="color: green">{{$valid}}</h2> --}}
              <h2 class="success-color font-weight-bold">{{__('police.finish.title')}}</h2>
              @if ($hasCustoms)
                <p>
                  {{ __('police.ending_text_pre') }} <a target="_blank" href="https://cotsverige.se/vara-hyresvillkor/" class="finish-link">{{ __('police.ending_text_link') }}</a>{{ __('police.ending_text_after') }}
                </p>
                <p>
                  {{ __('police.ending_text_subs_pre') }}
                  <br>
                  {{ __('police.ending_text_subs_after') }}
                </p>
              @else
                <p>
                  {{ __('police.ending_text_nocustoms_pre') }} <a target="_blank" href="https://cotsverige.se/vara-hyresvillkor/" class="finish-link">{{ __('police.ending_text_nocustoms_link') }}</a>{{ __('police.ending_text_nocustoms_after') }}
                </p>
                <p>
                  {{ __('police.ending_text_subs_pre') }}
                  <br>
                  {{ __('police.ending_text_subs_after') }}
                </p>
              @endif
              <a href="{{route(locale() . '.customer-objects')}}" class="button is-small finish-button font-weight-bold">{{__('customer.return_to_objects')}}</a>
            </div>
        </div>
      </div>
    </div>
  </div>
@endsection
