@extends('sign.layouts.default', [
    'columns' => '8'
])

@section('title', __('sign.company.title'))

@section('content')
  <form @submit.prevent="submit" class="box" x-data="page" x-cloak>
    @csrf
    <div class="box-header text-center">
      <h4>{{ __('sign.Hello name', ['name' => $request->cleanName()]) }}</h4>
      <p class="mb-0">{{ __('sign.Select the company you wish to become a customer with at COT') }}:</p>
    </div>
    <div class="box-body">
      <template x-for="item in companies" :key="item.id">
        <div class="mb-2" x-id="['company']">
          <input
            :id="$id('company')"
            class="form-check"
            type="radio"
            name="company"
            :value="item.id"
            x-model.number="company"
          >
          <label
            :for="$id('company')"
            class="form-label mb-0"
            x-text="item.name"
          ></label>
        </div>
      </template>
    </div>
    <div class="box-footer">
      <div class="d-flex flex-column flex-md-row justify-content-md-end">
        <button
          :class="{ 'is-loading': loading }"
          :disabled="company === null || loading"
          class="btn is-primary"
        >
          {{ __('sign.Continue') }}
        </button>
      </div>
    </div>
  </form>
@endsection

@push('scripts')
  <script>
    window.Alpine.data('page', function () {
      return {
        init: function () {
          this.companies = JSON.parse('@json($companies ?? [])');
        },

        // Data
        loading: false,
        company: null,
        companies: [],

        // Methods
        submit: function () {
          this.loading = true;
          window.location = '{{ route(locale() . '.sign.form', ['token'=>$token]) }}'+'/'+this.company;
        },
      };
    });
  </script>
@endpush
