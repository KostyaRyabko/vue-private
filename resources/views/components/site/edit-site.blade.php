<div class="modal micromodal-slide" id="modal-edit-site" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
        <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-1-title">
            <header class="modal__header">
                <h2 class="modal__title" id="modal-1-title">
                    {{ __('customer.objects.change_contact') }}
                </h2>
                <button class="modal__close" aria-label="Close modal" data-micromodal-close></button>
            </header>
            <main class="modal__content" id="modal-1-content">
                <form method="post" id="updateObjectForm" action="{{ route(locale() . '.update-object') }}">
                    @csrf
                    <input id="change_contact_object_id" type="hidden" name="object_id">

                    <div class="@if(!\App\Helpers\Helper::isShopAdmin()) hide-if-not-contact @endif">
                        <div class="google-address-block">
                            <div class="">
                                <div class="form-field">
                                    <label for="change-name">{{ __('customer.objects.name') }}</label>
                                    <input
                                        id="change-name"
                                        class="form-input @error('name') border-danger @enderror"
                                        name="name"
                                        autocomplete="off"
                                        value="{{ old('name', '') }}"
                                    >
                                </div>
                                <div class="form-field">
                                    <label for="change-address">{{ __('customer.objects.address') }}</label>
                                    <input
                                        id="change-address"
                                        class="form-input google-address-input @error('address') border-danger @enderror"
                                        placeholder=""
                                        name="address"
                                        autocomplete="off"
                                        value="{{ old('address', '') }}"
                                    >
                                </div>
                                <div class="form-field">
                                    <label for="change-postnummer">{{ __('customer.objects.postnummer') }}</label>
                                    <input
                                        id="change-postnummer"
                                        class="form-input google-postcode-input @error('postnummer') border-danger @enderror"
                                        name="postnummer"
                                        autocomplete="off"
                                        value="{{ old('postnummer', '') }}"
                                    >
                                </div>
                                <div class="form-field">
                                    <label for="change-ort">{{ __('customer.objects.ort') }}</label>
                                    <input
                                        id="change-ort"
                                        class="form-input google-city-input @error('ort') border-danger @enderror"
                                        name="ort"
                                        autocomplete="off"
                                        value="{{ old('ort', '') }}"
                                    >
                                </div>

                                <div class="form-field">
                                    <label for="contact_id">{{ __('checkout.contact') }}</label>
                                    <select
                                        class="form-select @error('customer_contact_id') border-danger @enderror"
                                        name="customer_contact_id"
                                        id="contact_id"
                                    ></select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-field">
                        <label for="contact_id">{{ __('customer.objects.secondary_contacts') }}</label>
                        <select data-contacts="{{ json_encode($contacts) }}" class="form-select @error('customer_contact_id') border-danger @enderror"
                            id="secondaryContacts">
                            <option value="-1">{{ __('customer.select') }}</option>
                        </select>
                    </div>
                    <table id="secondaryContactsTable" class="table">
                        <thead>
                        <tr>
                            <th>{{ __('customer.contacts.table-col.name') }}</th>
                            <th class="text-center"></th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </form>
            </main>

            <footer class="modal__footer d-flex justify-content-end">
                <button type="button" class="modal__close_one button is-faint-weak is-small" data-micromodal-close aria-label="Close this dialog window">
                    {{ __('customer.objects.close') }}
                </button>
                <button class="button is-primary is-small mt-2 ml-2 mt-sm-0" form="updateObjectForm" onclick="" id='modal-submit'>
                    {{ __('customer.objects.save') }}
                </button>
            </footer>
        </div>
    </div>
</div>
