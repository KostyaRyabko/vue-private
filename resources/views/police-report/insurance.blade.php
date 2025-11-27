@extends('layouts.app')

@section('content')
  <div data-step="5" class="wrapper">
    @include('police-report.steps')
    <div class="box">
      <div class="row">
        <div class="col-12 mt-12">
          @if(!empty(Session::get('checkReturnDate')))
            @foreach(Session::get('checkReturnDate') as $product)
              <ul>
                <li style="color: red; list-style-type: none">Man: {{$product->name}}, date: {{$product->start_date}}</li>
              </ul>
            @endforeach
          @endif
          <form id="form_submit_police_report" action="{{route(locale() . '.save-insurance-data')}}" method="post">
            @csrf

            <h2>{{ __('police.insurance.reporter') }}</h2>

            <div class="mt-4">{{ __('police.additional_information.person_number_info') }}</div>

            <div class="mt-4">
              <label for=""><strong>{{ __('police.insurance.personnummer') }}</strong> <br/> {{ __('police.insurance.datesample') }} </label>
              <input type="text" class="form-input @error('social_security_number') border-danger @enderror" name="social_security_number" minlength="12" maxlength="12" required>
              @error('social_security_number')
                <p class="mt-2" style="color: red">{{ $message }}</p>
              @enderror
            </div>

            <div class="mt-4">
              <label for=""><strong>{{ __('police.insurance.firstname') }}</strong></label>
              <input type="text" class="form-input @error('first_name') border-danger @enderror" name="first_name" value="{{$firstName ?? ''}}" required>
              @error('first_name')
                <p class="mt-2" style="color: red">{{ $message }}</p>
              @enderror
            </div>

            <div class="mt-4">
              <label for=""><strong>{{ __('police.insurance.lastname') }}</strong></label>
              <input type="text" class="form-input @error('last_name') border-danger @enderror" name="last_name" value="{{$lastName ?? ''}}" required>
              @error('last_name')
                <p class="mt-2" style="color: red">{{ $message }}</p>
              @enderror
            </div>

            <div class="mt-4">
              <label for=""><strong>{{ __('police.insurance.email') }}</strong></label>
              <input type="text" class="form-input @error('e_post') border-danger @enderror" name="e_post" value="{{$userEmail ?? ''}}" required>
              @error('e_post')
                <p class="mt-2" style="color: red">{{ $message }}</p>
              @enderror
            </div>

            <div class="mt-4">
              <label for=""><strong>{{ __('police.insurance.phone') }}</strong></label>
              <input type="text" class="form-input @error('user_phone') border-danger @enderror" name="user_phone" value="{{$userPhone ?? ''}}" required>
              @error('user_phone')
              <p class="mt-2" style="color: red">{{ $message }}</p>
              @enderror
            </div>

            <h2 class="mt-4">{{ __('police.insurance.descevent') }}</h2>

            <div class="mt-4">
              <div>{{ __('police.insurance.elseperson') }}</div>
              <div class="d-flex mt-2">
                <div class="form-field mb-0 col-6">
                  <input class="form-selector @error('affected_by_the_burglary') border-danger @enderror" id="c13" type="radio" name="affected_by_the_burglary" value="1" required>
                  <label class="form-label pl-3 d-flex" for="c13">
                    <div style="margin-left: 10px"> {{ __('police.insurance.yes') }}</div>
                  </label>
                </div>
                <div class="form-field mb-0 col-6">
                  <input class="form-selector @error('affected_by_the_burglary') border-danger @enderror" id="c14" type="radio" name="affected_by_the_burglary" value="0" required>
                  <label class="form-label pl-3 d-flex" for="c14">
                    <div style="margin-left: 10px">{{ __('police.insurance.no') }}</div>
                  </label>
                </div>
              </div>
              @error('affected_by_the_burglary')
                <p class="mt-2" style="color: red">{{ $message }}</p>
              @enderror
            </div>

            <div class="slide-fade" id="c13-text-area">
              <div class="mt-4">
                <div class="form-field">
                  <div class="mb-2">{{ __('police.insurance.company') }}</div>
                  <textarea name="affected_by_the_burglary_text_area" class="form-input @error('affected_by_the_burglary_text_area') border-danger @enderror" rows="3">{{ old('message', '') }}</textarea>
                  @error('affected_by_the_burglary_text_area')
                  <p class="mt-2" style="color: red">{{ $message }}</p>
                  @enderror
                </div>
              </div>
            </div>

            <div class="mt-4">
              <label for="subject"><strong>{{ __('police.insurance.yourmessage') }}</strong></label>
              <select class="form-select @error('subject') border-danger @enderror" name="subject" id="subject" required>
                <option value="">{{ __('police.insurance.selectchoice') }}</option>
                <option
                  value="Inbrott i en verktygscontainer på en byggarbetsplats (Break-in in a tool container at a construction site)">
                  {{ __('police.insurance.contbreak') }}
                </option>
                <option value="Inbrott i en bil på en byggarbetsplats (Break-in in a car at a construction site)">
                  {{ __('police.insurance.autobreak') }}
                </option>
                <option
                  value="Inbrott i en bil utanför en byggarbetsplats (Break-in in a car outside a construction site)">
                  {{ __('police.insurance.stealauto') }}
                </option>
                <option value="Inbrott på ett kontor (Break-in at an office)">
                  {{ __('police.insurance.officebreak') }}
                </option>
                <option value="alternativ var" name="alternativ_var_subject" id="another_variant_option">
                  {{ __('police.insurance.anotheroption') }}
                </option>
              </select>
              @error('subject')
                <p class="mt-2" style="color: red">{{ $message }}</p>
              @enderror
            </div>

            <div class="slide-fade" id="another_variant_input">
              <label for="another_variant"><strong>{{ __('police.insurance.anotheroption') }}:</strong></label>
              <input type="text" class="form-input @error('another_variant') border-danger @enderror" name="another_variant" id="another_variant">
              @error('another_variant')
                <p class="mt-2" style="color: red">{{ $message }}</p>
              @enderror
            </div>

            <div class="mt-4">
              <div class=""><strong>{{ __('police.insurance.whappened') }}</strong></div>
              <label for="">{{ __('police.insurance.descwhappened') }}</label>
              <div class="form-field">
                <textarea name="what_happened" class="form-input @error('what_happened') border-danger @enderror" rows="3" required>{{ old('message', '') }}</textarea>
              </div>
              @error('what_happened')
                <p class="mt-2" style="color: red">{{ $message }}</p>
              @enderror
            </div>

            <div class="mt-4">
              <div class="form-field">
                <div><strong>{{ __('police.insurance.stepsaftersteal') }} </strong> {{ __('police.insurance.unnecessary') }}</div>
                <label for="">{{ __('police.insurance.smthvisual') }}</label>
                <textarea name="traces_of_crime" class="form-input @error('traces_of_crime') border-danger @enderror" rows="3">{{ old('message', '') }}</textarea>
                @error('traces_of_crime')
                <p class="mt-2" style="color: red">{{ $message }}</p>
                @enderror
              </div>
            </div>

            <div class="mt-4">
              <div class="form-field">
                <div><strong>{{ __('police.insurance.aboutthiefquestio') }}</strong> {{ __('police.insurance.unnecessary') }}</div>
                <label for="">
                  {{ __('police.insurance.aboutthieftext') }}
                </label>
                <textarea name="description_of_the_offender" class="form-input @error('description_of_the_offender') border-danger @enderror"
                          rows="3">{{ old('message', '') }}</textarea>
                @error('description_of_the_offender')
                <p class="mt-2" style="color: red">{{ $message }}</p>
                @enderror
              </div>
            </div>

            <div class="mt-4">
              <h2>{{ __('police.insurance.wherewhen') }}</h2>
              <div>{{ __('police.insurance.period') }}</div>
              <div class="d-flex mt-3">
                <div class="col-md-6 pr-md-6 pl-0">
                  <label for=""><strong>{{ __('police.insurance.fromdate') }}</strong></label>
                  <input type="date" class="form-input datepicker-police datepicker-before flatpickr-input @error('date_1') border-danger @enderror" placeholder="{{ __('police.insurance.choose_date') }}"
                         name="date_1" required>
                  <img src="/assets/images/heroicons/outline/calendar-before.svg" class="input-before" alt="">
                </div>
                <div class="col-md-6 pl-md-6 pr-0">
                  <label for=""><strong>{{ __('police.insurance.time') }}</strong></label>
                  <input
                    type="text"
                    data-clicked="true"
                    data-time="1"
                    class="form-input timepicker-police timepicker-before flatpickr-input @error('time_1') border-danger @enderror"
                    placeholder="__:__"
                    name="time_1"
                    autocomplete="off"
                    required
                  >
                  <img src="/assets/images/heroicons/outline/clock.svg" class="input-before-clock" alt="">
                </div>
              </div>
              @error('time_1')
                <p class="mt-2" style="color: red">{{ $message }}</p>
              @enderror
              <div class="d-flex mt-3">
                <div class="col-md-6 pr-md-6 pl-0">
                  <label for=""><strong>{{ __('police.insurance.todate') }}</strong></label>
                  <input type="date" class="form-input datepicker-police datepicker-before flatpickr-input @error('date_2') border-danger @enderror" placeholder="{{ __('police.insurance.choose_date') }}"
                         name="date_2" required>
                  <img src="/assets/images/heroicons/outline/calendar-before.svg" class="input-before" alt="">
                </div>
                <div class="col-md-6 pl-md-6 pr-0">
                  <label for=""><strong>{{ __('police.insurance.time') }}</strong></label>
                  <input
                    type="text"
                    data-clicked="true"
                    data-time="2"
                    class="form-input timepicker-police timepicker-before flatpickr-input @error('time_2') border-danger @enderror"
                    placeholder="__:__"
                    name="time_2"
                    autocomplete="off"
                    required
                  >
                  <img src="/assets/images/heroicons/outline/clock.svg" class="input-before-clock" alt="">
                </div>
              </div>
              @error('date_2')
                <p class="mt-2" style="color: red">{{ $message }}</p>
              @enderror
            </div>

            <div class="mt-4">
              <label for=""><strong>{{ __('police.insurance.camerathere') }}</strong></label>
              <select class="form-select @error('place_camera') border-danger @enderror" name="place_camera" required>
                <option value="">{{ __('police.insurance.chose') }}</option>
                <option value="Ja">{{ __('police.insurance.yes') }}</option>
                <option value="Nej">{{ __('police.insurance.no') }}</option>
                <option value="Osäker">{{ __('police.insurance.notsure') }}</option>
              </select>
              @error('place_camera')
                <p class="mt-2" style="color: red">{{ $message }}</p>
              @enderror
            </div>

            <div class="mt-4">
              <h3>{{ __('police.insurance.witnesses') }}</h3>
              <div><strong>{{ __('police.insurance.anysawthis') }}</strong></div>
              <div>{{ __('police.insurance.anysawthis_part_two') }}</div>
              <div class="d-flex mt-2">
                <div class="form-field mb-0 col-6">
                  <input class="form-selector @error('witnesses') border-danger @enderror" id="c9" type="radio" name="witnesses" value="1" required>
                  <label class="form-label pl-3 d-flex" for="c9">
                    <div style="margin-left: 10px"> {{ __('police.insurance.yes') }}</div>
                  </label>
                </div>
                <div class="form-field mb-0 col-6">
                  <input class="form-selector @error('witnesses') border-danger @enderror" id="c10" type="radio" name="witnesses" value="0" required>
                  <label class="form-label pl-3 d-flex" for="c10">
                    <div style="margin-left: 10px">{{ __('police.insurance.no') }}</div>
                  </label>
                </div>
              </div>
              @error('witnesses')
                <p class="mt-2" style="color: red">{{ $message }}</p>
              @enderror
            </div>

            {{-- <div class="slide-fade" id="crime-scene"> --}}
            <div class="slide-fade" id="c9-text-area">
              <div class="mt-4">
                <div class="form-field">
                  <div class="mb-2">{{ __('police.insurance.unnecessary') }}</div>
                  {{-- <label for="">Till exempel skoavtryck, fingeravtryck eller något föremål som lämnat kvar.</label> --}}
                  <textarea name="witnesses_text_area" class="form-input @error('witnesses_text_area') border-danger @enderror" rows="3">{{ old('message', '') }}</textarea>
                  @error('witnesses_text_area')
                  <p class="mt-2" style="color: red">{{ $message }}</p>
                  @enderror
                </div>
              </div>
            </div>

            <div class="mt-4">
              <div><strong>{{ __('police.insurance.impinfo') }}</strong></div>
              <div>{{ __('police.insurance.impinfo_part_two') }}</div>
              <div class="d-flex mt-2">
                <div class="form-field mb-0 col-6">
                  <input class="form-selector @error('important_information') border-danger @enderror" id="c11" type="radio" name="important_information" value="1" required>
                  <label class="form-label pl-3 d-flex" for="c11">
                    <div style="margin-left: 10px"> {{ __('police.insurance.yes') }}</div>
                  </label>
                </div>
                <div class="form-field mb-0 col-6">
                  <input class="form-selector @error('important_information') border-danger @enderror" id="c12" type="radio" name="important_information" value="0" required>
                  <label class="form-label pl-3 d-flex" for="c12">
                    <div style="margin-left: 10px">{{ __('police.insurance.no') }}</div>
                  </label>
                </div>
              </div>
              @error('important_information')
                <p class="mt-2" style="color: red">{{ $message }}</p>
              @enderror
            </div>

            <div class="slide-fade" id="c11-text-area">
              <div class="mt-4">
                <div class="form-field">
                  <div class="mb-2">{{ __('police.insurance.unnecessary') }}</div>
                  {{-- <label for="">Till exempel skoavtryck, fingeravtryck eller något föremål som lämnat kvar.</label> --}}
                  <textarea name="important_information_text_area" class="form-input @error('important_information_text_area') border-danger @enderror" rows="3">{{ old('message', '') }}</textarea>
                  @error('important_information_text_area')
                  <p class="mt-2" style="color: red">{{ $message }}</p>
                  @enderror
                </div>
              </div>
            </div>

            <div class="mt-4">
              <label for=""><strong>{{ __('police.insurance.locktype') }}</strong></label>
              <select class="form-select @error('type_of_lock') border-danger @enderror" name="type_of_lock" required>
                <option value="">{{ __('police.insurance.chose') }}</option>
                <option value="Klass 2">Klass 2</option>
                <option value="Klass 3">Klass 3</option>
                <option value="Klass 4">Klass 4</option>
                <option value="Annat">{{ __('police.insurance.other') }}</option>
              </select>
              @error('type_of_lock')
                <p class="mt-2" style="color: red">{{ $message }}</p>
              @enderror
            </div>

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
                  onclick="location.href='{{ route(locale() . '.report') }}'"
                  data-back="{{ __('police.back') }}"
                  data-steps='{{ route(locale() . '.police-report') }} {{ route(locale() . '.chosen-object') }} {{ route(locale() . '.chosen-products') }} {{ route(locale() . '.chosen-list-product') }} {{ route(locale() . '.report') }}'
                >
                  {{ __('police.back') }}
                </div>
                <button data-button type="submit" class="button is-accent next-step-perform mb-md-0 mb-3">{{ __('police.insurance.send') }}</button>
              </div>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
  @push('scripts')
  <script>
    const formSubmit = document.getElementById('form_submit_police_report')
    formSubmit.addEventListener('submit', () => {
      const btnSubmit = document.getElementById('btn_submit_police_report')
      btnSubmit.disabled = true
    })
  </script>
  @endpush
@endsection
