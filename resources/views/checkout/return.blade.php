@extends('layouts.app')

@section('content')
<div class="wrapper">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <h1>{{ __('checkout.return_order.header') }}</h1>
        @error('failed')
        <div class="message is-critic">{{ __('message.failed.'.$message) }}</div>
        @enderror
        @error('products')
        <div class="message is-critic">{{ __('customer.cart_return_message') }}</div>
        @enderror
        <form id="checkout-form" method="post" action="{{ route(locale() . '.checkout.return-order') }}" class="row" data-shipping-logic>
          @csrf
          <input id="object_name" type="hidden" name="object_name">
          <input name="object_id" type="hidden" value="{{ $cart->first()->options->object_id }}">
          <input id="shipping_name" type="hidden" name="shipping_name">
          <input id="default_contact_email" type="hidden" name="default_contact_email">
          <input id="default_contact_name" type="hidden" name="default_contact_name">
          <input id="object_code" name="object_code" type="hidden">
          <div class="col-12">
            <div class="row">
              <div class="col-md-4 pr-md-5">
                <div class="form-field mt-3">
                  <label for="delivery_date">{{ __('checkout.return_order.date') }}</label>
                  <input id="delivery_date" data-format="Y-m-d" class="form-input datepicker-delivery @error('delivery_date') border-danger @enderror" name="delivery_date" placeholder="____-__-__" required>
                </div>
                <div class="form-field mt-3">
                  <label for="object">{{ __('checkout.object') }}</label>
                  <select class="form-select @error('object_id') border-danger @enderror" id="object" required>
                    @if(isset($dataObject) && !empty((array) $dataObject))
                      <option data-address="{{ $dataObject->address }}" data-code="{{$dataObject->code}}" data-city="{{ $dataObject->city }}" data-zip="{{ $dataObject->zip }}" value="{{ $dataObject->id }}" @if($dataObject->id == $cart->first()->options->object_id) selected @endif
                      >
                        {{ $dataObject->name }}-{{ $dataObject->address }}
                      </option>
                    @else
                      <option value="">{{ __('checkout.select_object') }}</option>
                    @endif
                    @foreach($objects as $object)
                    <option data-address="{{ $object->address }}" data-code="{{$object->code}}" data-city="{{ $object->city }}" data-zip="{{ $object->zip }}" value="{{ $object->id }}"
                      >
                      {{ $object->name }}-{{ $object->address }}
                    </option>
                    @endforeach
                  </select>
                </div>
                <div class="form-field mt-3">
                  <label for="contact">{{ __('checkout.contact') }}</label>
                  <select class="form-select @error('contact_id') border-danger @enderror selectContactForm primary-contact-selector contacts-selector-list" name="contact_id" id="contact" required>
                    <option disabled selected value="" data-name="" data-email=""
                            data-phone="">{{ __('checkout.select_contact') }}</option>
                    <option value="create">
                      + {{ __('customer.contacts.create') }}
                    </option>
                    @foreach($contacts as $contact)
                    <option value="{{ $contact->primary_id }}" @if($contact->primary_id == session('user')->id) selected @endif
                      data-name="{{ $contact->name }}"
                      data-email="{{ $contact->email }}"
                      data-phone="{{ $contact->phone }}"
                      >
                      {{ $contact->name }}
                    </option>
                    @endforeach
                  </select>
                </div>
                <div class="form-field mt-3">
                  <label for="shipping">{{ __('checkout.shipping') }}</label>
                  <select class="form-select @error('shipping_id') border-danger @enderror" name="shipping_id" id="shipping" list="{{ json_encode($shipping) }}" holidays="{{ json_encode($holidays) }}" data-has-special-shipping="{{ $hasSpecialShipping }}">
                    <option value="">{{ __('checkout.shipping') }}</option>
                  </select>
                </div>
                <div class="fixed_time_shipping form-field mt-3 d-none">
                  <label for="shipping_time">{{ __('checkout.shipping_time') }}</label>
                  <input id="shipping_time" disabled class="form-input datepicker-delivery-time @error('shipping_time') border-danger @enderror" name="shipping_time" placeholder="__:__" required>
                </div>

                @if($hasSpecialShipping)
                <p>
                  <small> * Leverans anläggning innebär att ni debiteras med den kostnad som tillfaller COT Sverige i samband med extern körning pga vikt eller skrymmande storlek.</small>
                </p>
                @endif
                <p class=" fixed_time_shipping d-none">
                  <small>{{ __('checkout.return_order.fixed_time_shipping_notice') }}</small>
                </p>
                <p class=" choose_working_day d-none">
                  <small style="color:#f2545b;">{{ __('checkout.choose_working_day_notice') }}</small>
                </p>
              </div>
              <div class="col-md-4 px-md-5 google-address-block">
                <div class="form-field mt-3">
                  <label for="object_address">{{ __('checkout.object_address') }}</label>
                  <input
                    id="object_address"
                    autocomplete="off"
                    class="form-input google-address-input @error('address') border-danger @enderror"
                    placeholder=""
                    name="address"
                    required
                  >
                </div>
                <div class="form-field mt-3">
                  <label for="object_zip">{{ __('checkout.object_zip') }}</label>
                  <input
                    id="object_zip"
                    autocomplete="off"
                    class="form-input google-postcode-input @error('zip') border-danger @enderror"
                    name="zip"
                    required
                  >
                </div>
                <div class="form-field mt-3">
                  <label for="object_city">{{ __('checkout.object_city') }}</label>
                  <input
                    id="object_city"
                    autocomplete="off"
                    class="form-input google-city-input @error('city') border-danger @enderror"
                    name="city"
                    required
                  >
                </div>
                <div class="form-field mt-3">
                  <label for="secondary_contact">{{ __('checkout.secondary_name') }}</label>
                  <select class="form-select @error('contact_id') border-danger @enderror secondary-contact-selector contacts-selector-list" id="secondary_contact">
                    <option value="" data-name="" data-email=""
                            data-phone="">{{ __('checkout.select_contact') }}</option>
                    <option value="create">
                      + {{ __('customer.contacts.create') }}
                    </option>
                    @foreach($contacts as $contact)
                    <option value="{{ $contact->id }}"
                      data-name="{{ $contact->name }}"
                      data-email="{{ $contact->email }}"
                      data-phone="{{ $contact->phone }}"
                      >
                      {{ $contact->name }}
                    </option>
                    @endforeach
                  </select>
                  <input type="hidden" id="secondary_contact_name" name="secondary_contact_name">
                </div>
              </div>
              <div class="col-md-4 pl-md-5">
                <div class="form-field mt-3">
                  <label for="contact_name">{{ __('checkout.contact_name') }}</label>
                  <input id="contact_name" autocomplete="off" class="form-input @error('contact_name') border-danger @enderror" name="contact_name" required>
                </div>
                <div class="form-field mt-3">
                  <label for="contact_email">{{ __('checkout.contact_email') }}</label>
                  <input id="contact_email" autocomplete="off" class="form-input @error('contact_email') border-danger @enderror" name="contact_email" required>
                </div>
                <div class="form-field mt-3">
                  <label for="contact_phone">{{ __('checkout.contact_phone') }}</label>
                  <input id="contact_phone" autocomplete="off" class="form-input @error('contact_phone') border-danger @enderror" name="contact_phone" required>
                </div>
                <div class="form-field mt-3">
                  <label for="secondary_phone">{{ __('checkout.secondary_phone') }}</label>
                  <input id="secondary_phone" autocomplete="off" class="form-input @error('secondary_phone') border-danger @enderror" name="secondary_phone">
                </div>
              </div>
              <div class="col-12">
                <div class="form-field">
                  <label for="message">{{ __('checkout.message') }}</label>:
                  <label for="message" style="font-size: .9rem;color:#f2545b;">{{ __('checkout.message_info') }}</label>
                  <textarea id="message" name="message" class="form-input" rows="3">{{ old('message', '') }}</textarea>
                </div>
                @if(\App\Helpers\Helper::isSeller())
                  <div class="form-field mt-3">
                    <label for="note">{{ __('checkout.note') }}</label>
                    <textarea id="note" name="note" class="form-input" rows="3">{{ old('note', '') }}</textarea>
                  </div>
                @endif
              </div>
            </div>
          </div>
          @if(isset($cart->first()->options->products['tools']))
          <div class="col-12">
            <h3>{{ __('customer.tools') }}</h3>
            <table class="table mobile">
              <thead>
                <tr class="grid-third">
                  <th class="bolder">{{ __('customer.code') }}</th>
                  <th class="bolder">{{ __('customer.name') }}</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                @foreach($cart->first()->options->products['tools'] as $tool)
                <tr class="grid-third">
                  <td data-title="{{ __('customer.code') }}:">{{ $tool['code'] }}</td>
                  <td data-title="{{ __('customer.name') }}:">
                    <label for="{{ $tool['id'] }}" class="m-0">{{ $tool['name'] }}</label>
                    <input type="hidden" id="{{ $tool['id'] }}" name="products[tools][{{ $tool['id'] }}][id]" value="{{ $tool['id'] }}">
                  </td>
                  <td></td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          @endif
          @if(!empty($cart->first()->options->products['loan']))
          <div class="col-12">
            <h3>{{ __('customer.loan') }}</h3>
            <table class="table mobile">
              <thead>
                <tr class="grid-third">
                  <th class="bolder">{{ __('customer.code') }}</th>
                  <th class="bolder">{{ __('customer.name') }}</th>
                  <th class="bolder">{{ __('customer.amount') }}</th>
                </tr>
              </thead>
              <tbody>
                @foreach($cart->first()->options->products['loan'] as $loan)
                <tr class="grid-third">
                  <td data-title="{{ __('customer.code') }}:">
                    {{ $loan['code'] }}
                  </td>
                  <td data-title="{{ __('customer.name') }}:">
                    <label for="{{ $loan['id'] }}" class="m-0">{{ $loan['name'] }}</label>
                  </td>
                  <td data-title="{{ __('customer.amount') }}:" class="td-last">
                    {{ $loan['amount'] }}
                    <input type="hidden" name="products[loan][{{ $loan['id'] }}][amount]" value="{{ $loan['amount'] }}">
                    <input type="hidden" id="{{ $loan['id'] }}" name="products[loan][{{ $loan['id'] }}][id]" value="{{ $loan['id'] }}">
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          @endif
          <div class="col-12 mt-4 checkout-info-box" style="text-align: right">
            <button id="submit-form" form="checkout-form" class="button is-secondary">{{ __('customer.submit') }}</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
  <script>

    let timer = null;
    const inputHandler = () => {
      if (!timer) {
        timer = setTimeout(() => {
          localStorage.setItem('r_message', $('#message').val())
          localStorage.setItem('r_note', $('#note').val())
          timer = null
        }, 500)
      }
    };

    // устанавливает значение поля сообщение при загрузке
    $('#message').val(localStorage.getItem('r_message'));
    $('#message').on('input', inputHandler);
    $('#note').val(localStorage.getItem('r_note'));
    $('#note').on('input', inputHandler);

    const localStorageController = {
      saveToStorage(key, value) {
        return localStorage.setItem(key, JSON.stringify(value));
      },
      getFromStorage(key) {
        return JSON.parse(localStorage.getItem(key));
      },
      clearCheckoutData() {
        localStorage.setItem('r_shipping_kod','');
        localStorage.setItem('r_delivery_date','');
        localStorage.setItem('r_message','')
        localStorage.setItem('r_note','')
      }
    };

    const defaultState = {
      contact_name: '',
      contact_email: '',
      contact_phone: '',
      object_address: '',
      object_city: '',
      object_zip: '',
      object_name: '',
      contact: '',
      object: '',
      secondary_contact: '',
      secondary_contact_name: '',
      secondary_phone: '',
      object_code: ''
    };

    let formState = localStorageController.getFromStorage('return_info') || defaultState;

    Object.keys(formState).forEach((key) => {
      $(`#${key}`).on('input', (e) => {
        const value = e.target.value;
        if (value == 'create') return;

        localStorageController.saveToStorage('return_info', {
          ...formState,
          [key]: value
        });

        formState = localStorageController.getFromStorage('return_info');
      });
    });

    // update storage after autocomplete event
    const fillAddressAutocompleteStorage = () => {
      localStorageController.saveToStorage('checkout_info', {
        ...formState,
        object_address: document.getElementById('object_address').value,
        object_city: document.getElementById('object_city').value,
        object_zip: document.getElementById('object_zip').value,
      });

      formState = localStorageController.getFromStorage('checkout_info');
    }

    const fillForm = () => Object.entries(formState).forEach(([key, value]) => $(`#${key}`).val(value));

    const isContactPreloaded = () => {
      let select = $('#contact').find(':selected');
      try {
        return select.data('name').length !== 0 && select.data('email').length !== 0 && select.data('phone').length !== 0
      } catch {
        return false
      }
    };

    const isObjectPreloaded = () => {
      let select = $('#object').find(':selected');
      try {
        return select.data('address').length !== 0 && select.data('city').length !== 0 && select.data('zip').length !== 0
      } catch {
        return false
      }
    };

    const isSecondaryContactPreloaded = () => {
      let select = $('#secondary_contact').find(':selected');
      try {
        return select.data('phone').length !== 0
      } catch {
        return false
      }
    };

    $(function() {
      $('#checkout-form').on('submit', function() {
        $('#submit-form').prop('disabled', true);
      });

      $('#shipping').on('change', function() {
        $('#shipping_name').val($(this).find(':selected').text().trim());
      });

      $('#contact').on('change', fillContactFields);
      $('#object').on('change', fillObjectFields);
      $('#secondary_contact').on('change', fillSecondaryContactFields);

      function fillContactFields(e) {
        let select = $('#contact').find(':selected');

        $('#contact_name').val(select.data('name'));
        $('#contact_email').val(select.data('email'));
        $('#contact_phone').val(select.data('phone'));

        localStorageController.saveToStorage('return_info', {
          ...formState,
          contact_name: select.data('name'),
          contact_email: select.data('email'),
          contact_phone: select.data('phone'),
          contact: select.val(),
        });

        formState = localStorageController.getFromStorage('return_info');

        $('#default_contact_email').val(select.data('email'));
        $('#default_contact_name').val(select.data('name'));
      }

      function fillObjectFields(e) {
        let select = $('#object').find(':selected');

        // console.log('select obj', object);
        $('#object_code').val(select.data('code'));
        $('#object_address').val(select.data('address'));
        $('#object_city').val(select.data('city'));
        $('#object_zip').val(select.data('zip'));

        localStorageController.saveToStorage('return_info', {
          ...formState,
          object_address: select.data('address'),
          object_city: select.data('city'),
          object_zip: select.data('zip'),
          object_name: select.text().trim(),
          object_code: select.data('code'),
          object: select.val()
        });

        $('#object_name').val(select.text().trim());

        formState = localStorageController.getFromStorage('return_info');
      }

      function fillSecondaryContactFields() {
        let select = $('#secondary_contact').find(':selected');
        if (select.val() == 'create') return;

        $('#secondary_contact').val(select.val())
        $('#secondary_contact_name').val(select.data('name'))
        $('#secondary_phone').val(select.data('phone'))

        localStorageController.saveToStorage('return_info', {
          ...formState,
          secondary_contact: select.val(),
          secondary_contact_name: select.data('name'),
          secondary_phone: select.data('phone'),
        });
        formState = localStorageController.getFromStorage('return_info');
      }


      fillObjectFields();
      fillForm();

      // if (!isContactPreloaded() && localStorageController.getFromStorage('return_info')) {
      //   // fillForm();
      //   console.log(1);
      // } else {
      //   console.log(2);
      //   // fillForm();
      //   // isContactPreloaded() && fillContactFields();
      //   fillContactFields()
      //   // isObjectPreloaded() && fillObjectFields();
      //   // fillObjectFields()
      //   // isSecondaryContactPreloaded() && fillSecondaryContactFields()
      //   fillSecondaryContactFields()
      // }

    });
    // PREV WORKING PART
    // const localStorageController = {
    //       saveToStorage(key,value) {
    //         return localStorage.setItem(key, JSON.stringify(value));
    //       },
    //       getFromStorage(key) {
    //         return JSON.parse(localStorage.getItem(key));
    //       }
    //     }

    //     const defaultState = {
    //       contact_name: '',
    //       contact_email: '',
    //       contact_phone: '',
    //       object_address: '',
    //       object_city: '',
    //       object_zip: '',
    //       object_name: ''
    //     }

    //     let formState = localStorageController.getFromStorage('return_info') || defaultState;

    //     Object.keys(formState).forEach((key) => {
    //       $(`#${key}`).on('input',(e) => {

    //         const value = e.target.value;
    //         localStorageController.saveToStorage('return_info', {...formState, [key]: value})

    //         formState = localStorageController.getFromStorage('return_info');
    //       });
    //     })

    //     const fillForm = () => Object.entries(formState).forEach(([key,value]) => $(`#${key}`).val(value));

    //     const isContactPreloaded = () => {
    //       let select = $('#contact').find(':selected');
    //       return select.data('name').length !== 0 && select.data('email').length !== 0 && select.data('phone').length !== 0
    //     }

    //     const isObjectPreloaded = () => {
    //       let select = $('#object').find(':selected');
    //       return select.data('address').length !== 0 && select.data('city').length !== 0 && select.data('zip').length !== 0
    //     }

    //     $(function () {
    //       $('#submit-form').on('click', function () {
    //         console.log('submitted');
    //         $('#submit-form').prop('disabled', true);
    //         $('#checkout-form').submit();

    //         localStorageController.saveToStorage('return_info', defaultState)
    //       });

    //       $('#shipping').on('change', function () {
    //         console.log('shipping change')
    //         $('#shipping_name').val($(this).find(':selected').text().trim());
    //       });

    //       $('#contact').on('change', fillContactFields);
    //       $('#object').on('change', fillObjectFields);

    //       function fillContactFields(e) {
    //         let select = $('#contact').find(':selected');

    //         $('#contact_name').val(select.data('name'));
    //         $('#contact_email').val(select.data('email'));
    //         $('#contact_phone').val(select.data('phone'));

    //         localStorageController.saveToStorage('return_info', {
    //           ...formState,
    //           contact_name: select.data('name'),
    //           contact_email: select.data('email'),
    //           contact_phone: select.data('phone'),
    //         });

    //         formState = localStorageController.getFromStorage('return_info');

    //         $('#default_contact_email').val(select.data('email'));
    //         $('#default_contact_name').val(select.data('name'));
    //       }

    //       function fillObjectFields(e) {
    //         let select = $('#object').find(':selected');

    //         $('#object_address').val(select.data('address'));
    //         $('#object_city').val(select.data('city'));
    //         $('#object_zip').val(select.data('zip'));

    //         localStorageController.saveToStorage('return_info', {
    //           ...formState,
    //           object_address: select.data('address'),
    //           object_city: select.data('city'),
    //           object_zip: select.data('zip'),
    //           object_name: select.text().trim(),
    //         });

    //         $('#object_name').val(select.text().trim());

    //         formState = localStorageController.getFromStorage('return_info');
    //       };


    //       if(!isContactPreloaded() && localStorageController.getFromStorage('return_info')) {
    //         fillForm();
    //       } else {
    //         fillForm();
    //         isContactPreloaded() && fillContactFields();
    //         isObjectPreloaded() && fillObjectFields();
    //       }

    //     });

    // PREV WORKING PART  END

    // $(function () {
    //   $('#submit-form').on('click', function () {
    //     $('#submit-form').prop('disabled', true);
    //     $('#checkout-form').submit();
    //   });

    //   $('#shipping').on('change', function () {
    //     $('#shipping_name').val($(this).find(':selected').text().trim());
    //   });

    //   $('#contact').on('change', fillContactFields);
    //   $('#object').on('change', fillObjectFields);

    //   function fillContactFields() {
    //     let select = $('#contact').find(':selected');
    //     $('#contact_name').val(select.data('name'));
    //     $('#contact_email').val(select.data('email'));
    //     $('#contact_phone').val(select.data('phone'));

    //     $('#default_contact_email').val(select.data('email'));
    //     $('#default_contact_name').val(select.data('name'));
    //   }

    //   function fillObjectFields() {
    //     let select = $('#object').find(':selected');
    //     $('#object_address').val(select.data('address'));
    //     $('#object_city').val(select.data('city'));
    //     $('#object_zip').val(select.data('zip'));

    //     $('#object_name').val(select.text().trim());
    //   }
    //   fillContactFields()
    //   fillObjectFields()
    // });
  </script>

  <script>
    MicroModal.init();

    var modalOptions = {
      disableScroll: true,
    };

    @if($errors->any() && !$errors->has('remove-failed'))

    if(localStorage.getItem("contactDataSended") !== null) {
      localStorage.removeItem('contactDataSended')

      @if(old('id', false))
      MicroModal.show('modal-edit-contact', modalOptions);
      @else
      MicroModal.show('modal-1-contact', modalOptions);
      @endif
    }

    if(localStorage.getItem("objectDataSended") !== null) {
      localStorage.removeItem('objectDataSended')
      MicroModal.show('modal-1-object', modalOptions);
    }

    @endif
  </script>
@endpush

@push('scripts')
  @include('components.creating-checkout-script')

  @include('components.creating-contact-script', ['contacts' => $contacts])
@endpush

@push('modals')
  @include('components.creating-contact')
@endpush
