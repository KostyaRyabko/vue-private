@extends('sign.layouts.default', [
    'columns' => '12'
])

@section('title', __('sign.form.title'))

@section('content')
  <form @submit="submit" class="box" x-data="page" method="post" action="{{ route(locale() . '.sign.done', ['token'=>$token]) }}" x-cloak>
    @csrf
    <div class="box-header text-center">
      {!! __('sign.You have chosen to become a customer of company. Address: address', [
        'name' => $customer->company_name,
        'address' => $customer->company_address.', '.$customer->company_zip. ' '.$customer->company_city,
      ]) !!}
    </div>
    <div class="box-body">
      <div class="row">
        {{-- Email --}}
        <div class="col-md-4 form-group">
          <label for="email" class="form-label required">
            {{ __('sign.Your email address') }}
          </label>
          <input
            id="email"
            type="email"
            class="form-control"
            @input="email = $event.target.value.trim()"
            name="email"
            placeholder="{{ __('sign.Enter your email') }}"
          >
        </div>
        {{-- Phone --}}
        <div class="col-md-4 form-group">
          <label for="phone" class="form-label required">
            {{ __('sign.Your phone number') }}
          </label>
          <input
            id="phone"
            type="tel"
            class="form-control"
            @input="phone = $event.target.value.trim()"
            name="phone"
            placeholder="{{ __('sign.Enter your phone number') }}"
          >
        </div>
        {{-- Email invoice --}}
        <div class="col-md-4 form-group">
          <label for="email_invoice" class="form-label required">
            {{ __('sign.Your invoice email') }}
          </label>
          <input
            id="email_invoice"
            type="email"
            class="form-control"
            @input="emailInvoice = $event.target.value.trim()"
            name="email_invoice"
            placeholder="{{ __('sign.Enter your invoice email') }}"
          >
        </div>
      </div>
      <div class="mt-2">
        <div x-show="!editedColleague" x-collapse>
          <div class="colleagues-wrapper">
            <table class="colleagues" x-show="colleagues.length">
              <thead>
              <tr>
                <th>{{ __('sign.Name') }}</th>
                <th>{{ __('sign.Email') }}</th>
                <th>{{ __('sign.Phone number') }}</th>
                <th></th>
              </tr>
              </thead>
              <tbody>
              <template x-for="item, idx in colleagues" :key="item.id">
                <tr>
                  <td x-text="item.name"></td>
                  <td x-text="item.email"></td>
                  <td x-text="item.phone"></td>
                  <td class="text-right">
                    <input type="hidden" name="colleagues[][name]" x-model="item.name">
                    <input type="hidden" name="colleagues[][phone]" x-model="item.phone">
                    <input type="hidden" name="colleagues[][email]" x-model="item.email">
                    <button class="btn is-squared is-small ml-2" @click.prevent="edit(idx)">
                      @include('sign.includes._icon-pen')
                    </button>
                    <button class="btn is-squared text-danger is-small" @click.prevent="remove(item.id)">
                      @include('sign.includes._icon-trash')
                    </button>
                  </td>
                </tr>
              </template>
              </tbody>
            </table>
          </div>
          <h6 class="mt-3">{{ __('sign.Click here if you want to invite an additional colleague directly') }}</h6>
          <button @click.prevent="add" class="btn is-primary is-squared is-small">
            @include('sign.includes._icon-plus')
          </button>
        </div>
        <template x-if="editedColleague">
          <div class="row">
            <h6 class="col-12">{{ __('sign.Add a colleague') }}</h6>
            {{-- Name --}}
            <div class="col-md-4 form-group">
              <label for="colleague-name" class="form-label required">
                {{ __('sign.Name') }}
              </label>
              <input
                id="colleague-name"
                class="form-control"
                x-model.trim="editedColleague.name"
                name="colleagues[][name]"
                placeholder="{{ __("sign.Enter your colleague's name") }}"
              >
            </div>
            {{-- Phone --}}
            <div class="col-md-4 form-group">
              <label for="colleague-phone" class="form-label required">
                {{ __('sign.Phone number') }}
              </label>
              <input
                id="colleague-phone"
                type="tel"
                class="form-control"
                x-model.trim="editedColleague.phone"
                placeholder="{{ __("sign.Enter your colleague's phone number") }}"
              >
            </div>
            {{-- Email --}}
            <div class="col-md-4 form-group">
              <label for="colleague-email" class="form-label required">
                {{ __('sign.Email') }}
              </label>
              <input
                id="colleague-email"
                type="email"
                class="form-control"
                x-model.trim="editedColleague.email"
                name="colleagues[][email]"
                placeholder="{{ __("sign.Enter your colleague's email") }}"
              >
            </div>
            <div class="col-12 mt-2">
              <button
                @click.prevent="save"
                class="btn is-primary is-squared is-small"
                :disabled="saveDisabled"
              >
                @include('sign.includes._icon-check')
              </button>
              <button
                @click.prevent="cancel"
                class="btn is-light is-squared is-small"
              >
                @include('sign.includes._icon-x')
              </button>
            </div>
          </div>
        </template>
      </div>
    </div>
    <div class="box-footer">
      <div class="d-flex flex-column flex-lg-row justify-content-lg-between align-items-lg-center">
        <div class="ml-lg-auto pr-lg-4 order-lg-1">
          <input
            id="accept"
            class="form-check"
            type="checkbox"
            name="accept"
            value="1"
            x-model.number="accept"
          >
          <label for="accept" class="form-label mb-0">
            {!! __('sign.By becoming a customer, you accept our general terms and conditions') !!}
          </label>
        </div>
        <button
          :class="{ 'is-loading': loading }"
          :disabled="submitDisabled"
          class="btn is-primary mt-3 mt-lg-0 order-lg-2"
        >
          {{ __('sign.Continue') }}
        </button>
        <a class="btn is-light mt-3 mt-lg-0 order-lg-0" href="{{ route(locale() . '.sign.company', ['token'=>$token]) }}">
          {{ __('sign.Choose another company') }}
        </a>
      </div>
    </div>
  </form>
@endsection

@push('scripts')
  <script>
    if(localStorage.getItem('isBankIdSent')) {
      localStorage.removeItem('isBankIdSent');
      window.location.href = "{{ route(locale(). '.shop-index') }}";
    }
    window.Alpine.data('page', function () {
      var CONTACT_TEMPLATE = { name: '', phone: '', email: '' };

      return {
        init: function () {
          this.colleagues = _.map(JSON.parse('@json(old('colleagues', []))'), function (item) {
            return _.assign(item, { id: _.uniqueId()});
          });
          this.email = '{{ old('email', '') }}';
          this.phone = '{{ old('phone', '') }}';
          this.emailInvoicel = '{{ old('email_invoice', '') }}';
        },

        // Data
        loading: false,
        accept: false,

        email: '',
        phone: '',
        emailInvoice: '',

        colleagues: [],
        editedColleague: null,

        // Computed
        get submitDisabled() {
          return this.accept === false
            || this.editedColleague !== null
            || this.email === '' || !validator.isEmail(this.email)
            || this.phone === ''
            || this.emailInvoice === '' || !validator.isEmail(this.emailInvoice);
        },
        get saveDisabled() {
          return this.editedColleague.name === '' || !validator.isLength(this.editedColleague.name, { min: 3, max: 255 })
            || this.editedColleague.phone === ''
            || this.editedColleague.email === '' || !validator.isEmail(this.editedColleague.email)
        },

        // Methods
        add: function () {
          this.editedColleague = _.assign(_.clone(CONTACT_TEMPLATE), { id: _.uniqueId() });
        },
        remove: function (id) {
          if (confirm('{{ __('sign.Are you sure?') }}')) {
            this.colleagues = _.filter(this.colleagues, function (item) {
              return item.id !== id;
            });
          }
        },
        edit: function (idx) {
          this.editedColleague = _.clone(this.colleagues[idx]);
        },
        save: function () {
          var idx = _.findIndex(this.colleagues, _.bind(function (colleague) {
            return colleague.id === this.editedColleague.id;
          }, this));
          if (idx >= 0) {
            this.colleagues[idx] = _.clone(this.editedColleague);
          } else {
            this.colleagues.push(_.clone(this.editedColleague));
          }
          this.editedColleague = null;
        },
        cancel: function () {
          this.editedColleague = null;
        },
        submit: function () {
          this.loading = true;
        },
      };
    });
  </script>
@endpush
