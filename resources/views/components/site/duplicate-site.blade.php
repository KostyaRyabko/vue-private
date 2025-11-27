<div class="modal micromodal-slide" id="modal-duplicate-site" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1" style="position: absolute">
        <div class="modal__container" role="dialog" aria-modal="true">
            <header class="modal__header">
                <h2 class="modal__title">
                    {{ __('customer.objects.duplicate_object') }}
                </h2>
                <button class="modal__close" aria-label="Close modal" data-micromodal-close></button>
            </header>
            <form id='modal-form' method="post" action="{{ route(locale() . '.customer-create-object') }}">
                @csrf
                <input type="hidden" name="is_duplicate" value="1">
                <main class="modal__content google-address-block">
                    @error('failed')
                    <div class="">
                        <div class="message is-critic">{{ $message }}</div>
                    </div>
                    @enderror

                    <div class="form-field">
                        <label for="duplicate-name">{{ __('customer.objects.name') }}</label>
                        <input
                            id="duplicate-name"
                            class="form-input @error('name') border-danger @enderror"
                            name="name"
                            autocomplete="off"
                            value="{{ old('name', '') }}"
                        >
                    </div>
                    <div class="form-field">
                        <label for="duplicate-address">{{ __('customer.objects.address') }}</label>
                        <input
                            id="duplicate-address"
                            class="form-input google-address-input @error('address') border-danger @enderror"
                            placeholder=""
                            name="address"
                            autocomplete="off"
                            value="{{ old('address', '') }}"
                        >
                    </div>
                    <div class="form-field">
                        <label for="duplicate-postnummer">{{ __('customer.objects.postnummer') }}</label>
                        <input
                            id="duplicate-postnummer"
                            class="form-input google-postcode-input @error('postnummer') border-danger @enderror"
                            name="postnummer"
                            autocomplete="off"
                            value="{{ old('postnummer', '') }}"
                        >
                    </div>
                    <div class="form-field">
                        <label for="duplicate-ort">{{ __('customer.objects.ort') }}</label>
                        <input
                            id="duplicate-ort"
                            class="form-input google-city-input @error('ort') border-danger @enderror"
                            name="ort"
                            autocomplete="off"
                            value="{{ old('ort', '') }}"
                        >
                    </div>

                    <div class="form-field">
                        <label for="duplicate-contact_id">{{ __('checkout.contact') }}</label>
                        <select class="form-select @error('customer_contact_id') border-danger @enderror modal-primary-contact-selector"
                            name="customer_contact_id"
                            id="duplicate-contact_id"
                            required
                        ></select>
                    </div>

                    <div class="form-field">
                        <label for="duplicate-secondary_contact_id">{{ __('customer.objects.secondary_contacts') }}</label>
                        <select
                            class="form-select @error('customer_contact_id') border-danger @enderror modal-secondary-contact-selector"
                            id="duplicate-secondary_contact_id"
                        >
                            <option value="" selected>{{ __('checkout.select_contact') }}</option>
                            @foreach($contacts as $contact)
                                <option value="{{ $contact->id }}">
                                    {{ $contact->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <table id="duplicate-secondaryContactsTable" class="table secondaryContactsTable">
                        <thead id="secondContactThead">
                            <tr>
                                <th>{{ __('customer.contacts.table-col.name') }}</th>
                                <th class="text-center"></th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>

                </main>
                <footer class="modal__footer d-flex justify-content-end">
                    <button type="button" class="modal__close_one button is-faint-weak is-small" data-micromodal-close aria-label="Close this dialog window">
                        {{ __('customer.objects.close') }}
                    </button>
                    <button class="button is-primary is-small mt-2 ml-2 mt-sm-0 sendObjectData" onclick="" id='modal-submit'>
                        {{ __('customer.objects.duplicate') }}
                    </button>
                </footer>
            </form>
        </div>
    </div>
</div>
