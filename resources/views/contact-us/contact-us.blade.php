@extends('layouts.app')

@section('content')
  <div class="wrapper">
    <div class="row space-under-section">
      <div class="col-12 mt-3 mb-3">
        <h1>{{ __('contact-us.title') }}</h1>
      </div>
      <div class="col-md-12 col-lg-6">

      <div class="row">
        <div class="col-md-6">
            <p>
              <strong>{{ __('contact-us.content_title_0') }}</strong>
              <br>
              {{ __('contact-us.content_text_0') }} <a href="mailto:faktura@cotsverige.se">faktura@cotsverige.se</a>
            </p>
            <p>
              <strong>{{ __('contact-us.content_title_1') }}</strong>
              <br>
              {{ __('contact-us.content_text_1') }}
            </p>

        </div>

          <div class="col-md-6">
            <p>
              <strong>{{ __('contact-us.content_title_address') }}</strong>
              <br>
                Galgbacksvägen 2, 186 30 Vallentuna
            </p>
            <p>
              <strong>{{ __('contact-us.content_title_2') }}</strong>
              <br>
              {{ __('contact-us.content_text_2') }}
            </p>
          </div>
      </div>

      <div class="row">
        <div class="col-12">
          <form class='mt-3' action="{{ route(locale() . '.contactUs') }}" method="post">
            @method('post')
            @csrf
            <div class="row">
                <div class="col-md-6">
                  <fieldset class="form-field">
                    <label for="name">
                      <strong>{{ __('contact-us.name') }} *</strong>
                    </label>
                    <input
                      required
                      class="form-input @error('name') border-danger @enderror"
                      id='name'
                      type="text"
                      autocapitalize='off'
                      spellcheck='false'
                      name='name'
                    />
                  </fieldset>
                </div>
                <div class="col-md-6">
                  <fieldset class="form-field">
                    <label for="phone"><strong>{{ __('contact-us.phone') }} *</strong></label>
                    <input
                      required
                      id="phone"
                      type="text"
                      class="form-input @error('phone') border-danger @enderror"
                      name="phone"
                      type="tel" inputmode='tel'
                      autocapitalize='off'
                      spellcheck='false'
                    >
                  </fieldset>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6">
                  <fieldset class="form-field">
                    <label for="email"><strong>{{ __('contact-us.email') }} *</strong></label>
                    <input
                      required
                      class="form-input"
                      id='email'
                      type="email"
                      autocapitalize='off'
                      spellcheck='false'
                      autocapitalize='off'
                      spellcheck='false'
                      name='email'
                      />
                  </fieldset>
                </div>
                <div class="col-md-6">
                  <fieldset class="form-field">
                    <label for="company_name"><strong>{{ __('contact-us.company_name') }}</strong></label>
                    <input

                      id="company_name"
                      type="text"
                      class="form-input @error('company_name') border-danger @enderror"
                      name="company_name"
                      autocapitalize='off'
                      spellcheck='false'
                    >
                  </fieldset>
                </div>
              </div>
              <div class="row">
                <div class="col-12">
                  <fieldset class="form-field">
                    <label for="message"><strong>{{ __('contact-us.message') }}</strong></label>
                    <textarea
                      id="message"
                      class="form-input @error('message') border-danger @enderror"
                      name="message"
                      autocapitalize='off'
                      spellcheck='false'
                    ></textarea>
                  </fieldset>
                </div>
              </div>
              <button class='button is-accent' type='submit'>
                {{ __('contact-us.submit') }}
              </button>
          </form>
        </div>
      </div>
    </div>
    <div class="col-md-12 col-lg-6">
      <div id='map'></div>
    </div>
    </div>



    <!-- <div class="row">
      <div class="col-6">
        <div class="row">
          <div class="col-6">
            <p>{{ __('contact-us.content') }}</p>
          </div>
          <div class="col-6">
            <p>Address: Galgbacksvägen 2, 186 30 Vallentuna, Sweden</p>
          </div>
        </div>
        <form class="row" action="{{ route(locale() . '.contactUs') }}" method="post">
          @method('post')
          @csrf
          <div class="col-6">
            <div class="form-field mt-3">
              <label for="name">{{ __('contact-us.name') }}*</label>
              <input
                id="name"
                type="text"
                class="form-input @error('name') border-danger @enderror"
                name="name"
              >
            </div>
            <div class="form-field mt-3">
              <label for="email">{{ __('contact-us.email') }}*</label>
              <input
                id="email"
                type="email"
                class="form-input @error('email') border-danger @enderror"
                name="email"
              >
            </div>
          </div>
          <div class="col-6">
            <div class="form-field mt-3">
              <label for="phone">{{ __('contact-us.phone') }}*</label>
              <input
                id="phone"
                type="text"
                class="form-input @error('phone') border-danger @enderror"
                name="phone"
              >
            </div>
            <div class="form-field mt-3">
              <label for="company_name">{{ __('contact-us.company_name') }}</label>
              <input
                id="company_name"
                type="text"
                class="form-input @error('company_name') border-danger @enderror"
                name="company_name"
              >
            </div>
          </div>

          <div class="col-12">
            <div class="form-field mt-3">
              <label for="message">{{ __('contact-us.message') }}</label>
              <textarea
                id="message"
                class="form-input @error('message') border-danger @enderror"
                name="message"
              ></textarea>
            </div>
          </div>

          <div class="col-12">
            <button type="submit" class="button is-accent">{{ __('contact-us.submit') }}</button>
          </div>
        </form>
      </div>
      <div class="col-6">
        Map
      </div>
    </div>
    <div class="row">

    </div> -->
  </div>
@endsection
