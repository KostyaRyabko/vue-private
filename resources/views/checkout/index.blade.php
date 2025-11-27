@extends('layouts.app')

@section('content')
  <div class="wrapper" id="cart-page-wrapper">
    <div class="row">
      <div class="col-12 box">
        <div class="box" id="wrapper-all">
          <h1>{{ __('checkout.header') }}</h1>

          @if(\App\Helpers\Helper::isBlocked())
            <h5 class="text-left customer-blocked-ws message is-critic">{{ \App\Helpers\Helper::getBlockedText() }}</h5>
          @endif
          @error('failed')
          <div class="message is-critic">{{ $message }}</div>
          @enderror
          <form
            id="checkout-form"
            method="post"
            action="{{ route(locale() . '.checkout.create-order') }}"
            class="p-3 row"
            data-shipping-logic
          >
            @csrf
            <input id="object_name" type="hidden" name="object_name">
            <input id="shipping_name" type="hidden" name="shipping_name">
            <input id="default_contact_email" type="hidden" name="default_contact_email">
            <input id="default_contact_name" type="hidden" name="default_contact_name">
            <input type="hidden" name="special_prices" id="special_prices">
            <input type="hidden" name="is_buyer" id="is_buyer" value="{{ \App\Helpers\Helper::isBuyerUser() ? 1 : 0 }}">

            <div class="col-md-4 pr-md-5">
              <div class="form-field mt-3">
                <label for="object">{{ __('checkout.object') }}</label>
                <button type="button" data-micromodal-trigger="modal-create-site" style="visibility: hidden;" class="objectModalOpen"></button>
                <select
                  class="form-select @error('object_id') border-danger @enderror objectCreateSelect"
                  id="object"
                  name="object_id"
                  required
                >
                  <option value="" data-city="" data-zip="" data-address selected disabled>{{ __('checkout.select_object') }}</option>
                  @if (!\App\Helpers\Helper::isBuyerUser())
                  <option value="create" data-city="" data-zip="" data-address>+ {{ __('customer.objects.create') }}</option>
                  @endif
                  @foreach($objects as $object)
                    <option
                      data-address="{{ $object->address }}"
                      data-city="{{ $object->city }}"
                      data-zip="{{ $object->zip }}"
                      value="{{ $object->id }}"
                    >
                      {{ $object->name }}
                    </option>
                  @endforeach
                </select>
              </div>
              {{--                {{print_r($user)}}--}}
              <div class="form-field mt-3">
                <label for="contact">{{ __('checkout.contact') }}</label>
                <button type="button" data-micromodal-trigger="modal-1-contact" style="visibility: hidden;" class="contactModalOpen"></button>
                <select
                  class="form-select @error('contact_id')
                  border-danger @enderror selectContactForm primary-contact-selector contacts-selector-list"
                  id="contact"
                  name="contact_id"
                  required
                >
                  <option
                    disabled
                    selected value=""
                    data-name=""
                    data-email=""
                    data-phone=""
                  >
                    {{ __('checkout.select_contact') }}
                  </option>
                  @if (!\App\Helpers\Helper::isBuyerUser())
                  <option value="create">
                  + {{ __('customer.contacts.create') }}
                  </option>
                  @endif
                  @foreach($contacts as $contact)
                    @if (\App\Helpers\Helper::isBuyerUser() && session('user')->id != $contact->primary_id)
                      @continue
                    @endif
                  <option
                    autocomplete="off" value="{{ $contact->primary_id }}"
                    @if($contact->primary_id == session('user')->id) selected @endif
                    data-name="{{ $contact->name }}"
                    data-email="{{ $contact->email }}"
                    data-phone="{{ $contact->phone_number }}"
                  >
                    {{ $contact->name }}
                  </option>
                  @endforeach
                </select>
              </div>
              <div class="form-field mt-3">
                <label for="delivery_date">{{ __('checkout.delivery_date') }}</label>
                <input
                  id="delivery_date"
                  class="form-input datepicker-delivery @error('delivery_date') border-danger @enderror"
                  name="delivery_date"
                  placeholder="{{ __('checkout.choose_delivery_date') }}"
                  required
                  data-shipping-ref="shipping"
                >
              </div>

              <div class="form-field mt-3">
                <label for="shipping">{{ __('checkout.shipping') }}</label>
                <select
                  class="form-select @error('shipping_id') border-danger @enderror"
                  id="shipping"
                  name="shipping_id"
                  style="min-width: 95%"
                  list="{{ json_encode($shipping) }}"
                  data-has-special-shipping="{{ $hasSpecialShipping }}"
                  holidays="{{ json_encode($holidays) }}"
                  data-shipping-time-ref="shipping_time"
                >
                  <option value="">{{ __('checkout.shipping') }}</option>
                </select>
              </div>

              <div class="fixed_time_shipping form-field mt-3 d-none">
                <label for="shipping_time">{{ __('checkout.shipping_time') }}</label>
                <input
                  id="shipping_time"
                  disabled
                  class="form-input datepicker-delivery-time @error('shipping_time') border-danger @enderror"
                  name="shipping_time" placeholder="__:__" required
                >
              </div>
              <p class=" fixed_time_shipping d-none">
                <small>{{ __('checkout.fixed_time_shipping_notice') }}</small>
              </p>
              <p class=" choose_working_day d-none">
                <small style="color:#f2545b;">{{ __('checkout.choose_working_day_notice') }}</small>
              </p>

              @if($hasSpecialShipping)
                <p>
                  <small>* {{__('shipping.shipping_politic')}}</small>
                </p>
              @endif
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
                <div id='secondary_contact_field' class="form-field mt-3">
                  <label for="secondary_contact">{{ __('checkout.secondary_contact') }}</label>
                  <select
                    class="form-select @error('contact_id') border-danger @enderror secondary-contact-selector contacts-selector-list"
                    id="secondary_contact"
                  >
                    <option value="" data-name="" data-email="" data-phone="">{{ __('checkout.select_contact') }}</option>
                    @if (!\App\Helpers\Helper::isBuyerUser())
                      <option value="create">
                        + {{ __('customer.contacts.create') }}
                      </option>
                    @endif
                    @foreach($contacts as $contact)
                    <option
                      value="{{ $contact->primary_id }}" @if($contact->primary_id == session('user')->id) selected @endif
                      data-name="{{ $contact->name }}"
                      data-email="{{ $contact->email }}"
                      data-phone="{{ $contact->phone_number }}"
                    >
                      {{ $contact->name }}
                    </option>
                    @endforeach
                  </select>
                  <input
                    type="hidden"
                    id="secondary_contact_name"
                    name="secondary_contact_name"
                  >
                </div>
              </div>
              <div class="col-md-4 pl-md-5">
              <div class="form-field mt-3">
                <label for="contact_name">{{ __('checkout.contact_name') }}</label>
                <input
                  id="contact_name" autocomplete="off"
                  class="form-input @error('contact_name') border-danger @enderror" name="contact_name"
                  required
                >
              </div>
              <div class="form-field mt-3">
                <label for="contact_email">{{ __('checkout.contact_email') }}</label>
                <input
                  id="contact_email"
                  autocomplete="off"
                  class="form-input @error('contact_email') border-danger @enderror" name="contact_email"
                  required
                >
              </div>
              <div class="form-field mt-3">
                <label for="contact_phone">{{ __('checkout.contact_phone') }}</label>
                <input
                  id="contact_phone"
                  autocomplete="off"
                  class="form-input @error('contact_phone') border-danger @enderror" name="contact_phone"
                  required
                >
              </div>
              <div class="form-field mt-3">
                <label for="secondary_phone">{{ __('checkout.secondary_phone') }}</label>
                <input
                  id="secondary_phone"
                  autocomplete="off"
                  class="form-input @error('secondary_phone') border-danger @enderror" name="secondary_phone"
                  spellCheck='false'
                >
              </div>
            </div>
            <div class="col-12">
              <div class="form-field mt-3">
                <label for="message">{{ __('checkout.message') }}</label>:
                <label for="message" style="font-size: .9rem;color:#f2545b;">{{ __('checkout.message_info') }}</label>
                <textarea id="message" name="message" class="form-input" rows="3">{{ old('message', '') }}</textarea>
              </div>
              @if(\App\Helpers\Helper::isSeller())
                <div class="form-field mt-3">
                <label for="note">{{ __('shipping.internal_message') }}</label>
                <textarea id="note" name="note" class="form-input" rows="3">{{ old('note', '') }}</textarea>
                </div>
              @endif
            </div>
            <div id="app-main-table"></div>
          </form>

          <div id="app-info-total"></div>

          @php
            $total = 0;
            foreach ($cart as $element) {
              $priceToCheck = $element->price;
              if (isset($element->options)) {
                  $priceToCheck = $priceToCheck - $priceToCheck / 100 * $element->options->discount;
                }
                $total += $priceToCheck * (int)$element->qty;
            }
          @endphp

          @if (!\App\Helpers\Helper::isBlocked())
            @if (\App\Helpers\Helper::isBuyerUser() && !is_null(session('user')->rest_budget))
              <input id="left-budget" type="hidden" value="{{ session('user')->rest_budget }}">
            @endif
            <div class="row">
              {{-- @@@ error message @@ --}}
              <div class="budget-notice-message col-12 mt-4 text-right @if (\App\Helpers\Helper::isBuyerUser() && !is_null(session('user')->rest_budget) && $total > session('user')->rest_budget) d-block @else d-none @endif" style="font-size: .9rem;color:#f2545b;">
                Available budget is not enough to complete the order
              </div>
              <div class="col-12 mt-4">
                <div class="checkout-info-box">
                  <button id="submit-form" form="checkout-form" class="button is-primary" @if (\App\Helpers\Helper::isBuyerUser() && !is_null(session('user')->rest_budget) && $total > session('user')->rest_budget) disabled="disabled" @endif>
                    {{ __('checkout.create_order') }}
                  </button>
                </div>
              </div>
            </div>
          @endif
        </div>
        <div class="message is-info" id="wrapper-empty" style="display: none;">{{ __('checkout.cart_is_empty') }}</div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/vue/dist/vue.js"></script>

  <script type="text/x-template" id="checkout-template">
    <div class="col-12 mt-2 w-100">
      <div class="row">
        <div class="col-12 d-flex flex-column flex-xl-row justify-content-xl-between" v-if="isSeller">
          <div class="checkout-info-box">
            <button @click.prevent="startModifyPrices" class="button is-secondary mb-3 mb-xl-0 checkout-edit-button">
              Redigera priser
            </button>
          </div>
        </div>
      </div>

      <div v-for="(type, idx) in types">
        <div class="row" :class="{ 'mt-5': idx !== 0 && getByType('tool').length !== 0 }" v-if="getByType(type).length">
          <div class="col-12">
            <h4>@{{ typeOptions[type].title }}</h4>
          </div>

          <div class="col-12 d-none d-lg-block">
            <table class="tablesorter">
              <thead>
                <tr>
                  <th style="width: 32%;">{{ __('checkout.table.name') }}</th>
                  <th class="seller-column" v-if="modifyPrices">Listpris</th>
                  <th class="seller-column" v-if="modifyPrices">Rabatt %</th>
                  <th style="width: 12%;" data-sorter="false">{{ __('checkout.table.quantity_fp') }}</th>
                  <th style="width: 12%;" data-sorter="false">{{ __('checkout.table.price') }}</th>
                  <th style="width: 12%;" data-sorter="false">{{ __('checkout.table.quantity') }}</th>
                  <th style="width: 12%;" data-sorter="false">{{ __('checkout.table.unit') }}</th>
                  <th style="width: 12%;" data-sorter="false">{{ __('checkout.table.totalPrice') }}</th>
                  <th style="width: 8%;" data-sorter="false">
                  </th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="item in getByType(type)">
                  <td>
                    <a :href="productAttributes[item.rowId].link">@{{ item.name?? '-'}}</a>
                    <div
                      v-if="item.options?.contact_name"
                      class="contact_name fz-normal"
                      style="color: #B5C2D2;"
                    >
                      {{ __('checkout.table.employee') }}: @{{ item.options?.contact_name || '' }}
                    </div>
                  </td>

                  <td v-if="modifyPrices">
                    <input
                      class="form-input-default edit-count"
                      style="width: 80px"
                      type="number"
                      v-model="item.new_list_price"
                      min="0"
                      :style="{'border-color': (item.new_list_price != item.options.original_price ? 'red' : '')}"
                      @change="changePrice(item)"
                    >
                    <a
                      href="#"
                      class="mt-1 price-restore-item d-flex justify-content-center"
                      @click.prevent="restorePrice(item)"
                    >
                      <img src="/assets/images/reset_icon.svg" alt="" />
                    </a>
                  </td>

                  <td v-if="modifyPrices">
                    <input
                       class="form-input-default edit-count"
                       style="width: 80px"
                       type="number"
                       v-model="item.new_discount"
                       min="0"
                       :style="{'border-color': (item.new_discount != item.options.discount ? 'red' : '')}"
                       @change="changeDiscount(item)"
                    >
                    <a
                      href="#"
                      class="mt-1 price-restore-item d-flex justify-content-center"
                      @click.prevent="restoreDiscount(item)"
                    >
                      <img src="/assets/images/reset_icon.svg" alt="" >
                    </a>
                  </td>

                  <td>
                    @{{ item.options.quantity_per_package }}
                  </td>

                  <td :data-sort-value="calcPrice(item)">
                    @{{ formatSek(calcPrice(item)) }} kr
                  </td>

                  <td>
                    <div class="quantity-with-controls d-flex">
                      <input type="hidden" name="rowId" :value="item.rowId">
                      <button type="button" class="sub button-default" @click="modify(item,-1)"><img src="/assets/images/heroicons/outline/minus.svg" class="heroicon" alt=""></button>
                      <input
                        data-ignore-legacy="1"
                        class="form-input-default qty-input mx-1"
                        type="number"
                        name="qty"
                        v-model="item.qty"
                        :min="item.options.sell_as_locked ?  item.options.quantity_per_package : 1"
                        aria-label="Quantity"
                        :readonly="!!(item.options.sell_as_locked)"
                        @change="changeAmount(item,true)"
                      >
                      <button type="button" class="add button-default" @click="modify(item,1)"><img src="/assets/images/heroicons/outline/plus.svg" class="heroicon" alt=""></button>
                    </div>
                  </td>

                  <td>
                    @{{ productAttributes[item.rowId].unit }}
                  </td>

                  <td :data-sort-value="calcTotalPrice(item)">
                    @{{ formatSek(calcTotalPrice(item)) }} kr
                  </td>

                  <td class="text-right">
                    <button class="text-color-critic-strong is-none" @click.prevent="removeProduct(item)">
                      <i class="far fa-times"></i>
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="col-12 d-lg-none">
            <div class="record-item" v-for="item in getByType(type)">
              <div class="row">
                <div class="col-12">
                  <div class="record-title">{{ __('checkout.table.name') }}:</div>
                  <a :href="productAttributes[item.rowId].link">@{{ item.name?? '-'}}</a>
                  <div
                    v-if="item.options?.contact_name"
                    class="contact_name fz-normal"
                    style="color: #B5C2D2;"
                  >
                    {{ __('checkout.table.employee') }}: @{{ item.options?.contact_name || '' }}
                  </div>

                </div>
                <div class="col-6">
                  <div class="record-title">{{ __('checkout.table.quantity_fp') }}:</div>
                  @{{ item.options.quantity_per_package }}
                </div>
                <div class="col-6">
                  <div class="record-title">{{ __('checkout.table.price') }}:</div>
                  @{{ formatSek(calcPrice(item)) }} kr
                </div>

                <div class="col-6" v-if="modifyPrices">
                  <input
                    class="form-input"
                    style="width: 80px"
                    type="number"
                    v-model="item.new_list_price"
                    min="0"
                    :style="{'border-color': (item.new_list_price != item.options.original_price ? 'red' : '')}"
                    @change="changePrice(item)"
                  >
                  <a
                    href="javascript:void(0);"
                    class="price-restore-item d-flex justify-content-center"
                    @click="restorePrice(item)"
                  >
                    <i class="fa fa-redo"></i>
                  </a>
                </div>

                <div class="col-6" v-if="modifyPrices">
                  <input
                    class="form-input"
                    style="width: 80px"
                    type="number"
                    v-model="item.new_discount"
                    min="0"
                    :style="{'border-color': (item.new_discount != item.options.discount ? 'red' : '')}"
                    @change="changeDiscount(item)"
                  >
                  <a
                    href="#"
                    class="price-restore-item d-flex justify-content-center"
                    @click.prevent="restoreDiscount(item)"
                  >
                    <i class="fa fa-redo"></i>
                  </a>
                </div>

                <div class="col-6">
                  <div class="record-title">{{ __('checkout.table.quantity') }}:</div>
                  <div class="quantity-with-controls d-flex">
                    <input type="hidden" name="rowId" :value="item.rowId">
                    <button type="button" class="sub button-default" @click="modify(item,-1)"><img src="/assets/images/heroicons/outline/minus.svg" class="heroicon" alt=""></button>
                    <input
                      data-ignore-legacy="1"
                      class="qty qty-input form-input-default mx-1"
                      type="number"
                      name="qty"
                      v-model="item.qty"
                      :min="item.options.sell_as_locked ?  item.options.quantity_per_package : 1"
                      aria-label="Quantity"
                      :readonly="!!(item.options.sell_as_locked)"
                      @change="changeAmount(item,true)"
                    >
                    <button type="button" class="add button-default" @click="modify(item,1)"><img src="/assets/images/heroicons/outline/plus.svg" class="heroicon" alt=""></button>
                  </div>
                </div>
                <div class="col-6">
                  <div class="record-title">{{ __('checkout.table.unit') }}:</div>
                  @{{ productAttributes[item.rowId].unit }}
                </div>
                <div class="col-6">
                  <div class="record-title">{{ __('checkout.table.totalPrice') }}:</div>
                  @{{ formatSek(calcTotalPrice(item)) }} kr
                </div>
                <div class="col-6 ">
                  <div class="record-title">&nbsp;</div>
                  <button class="text-color-critic-strong is-none" @click.prevent="removeProduct(item)"><i
                      class="fas fa-times"></i> Ta bort
                  </button>
                </div>
              </div>
            </div>
          </div>

          <div class="col-12 mt-3">
            <div class="checkout-info-box">
              <strong>@{{ typeOptions[type].summa }}:</strong>
              <span class="pl-1" id="total-price-rent">@{{ totalPrice(type) }} kr</span>
            </div>
          </div>
        </div>
      </div>

      <div class="row box mt-3">
        <div class="col-12">
          <div class="checkout-info-box total-price-align">
            <div>
              <strong class="fw-700" style="font-size: 1.5rem;">{{ __('checkout.table.totalPrice') }}:</strong>
              <span class="pl-1 fw-700" style="font-size: 1.5rem;">@{{ formatSek(calOverAllTotal()) }} kr</span>
            </div>
            <div class="mt-4" v-if="isSeller">
              <button class="button is-none p-0" style="text-decoration:underline !important;" @click.prevent="showTb =! showTb">
                <strong v-if="!showTb">{{__('checkout.show-tb-tg')}} <img src="/assets/images/heroicons/outline/caret-down.svg" class="heroicon" alt=""></strong>
                <strong v-if="showTb">{{__('checkout.hide-tb-tg')}} <img src="/assets/images/heroicons/outline/caret-up.svg" class="heroicon" alt=""></strong>
              </button>
              <div v-if="showTb">
                <strong>TB:</strong>
                <span>@{{ formatSek(calOverAllTotal()-calOverAllCost()) }} kr</span>
                <br>
                <strong>TG:</strong>
                <span v-if="calOverAllTotal() === 0" id="total-tg-all">0%</span>
                <span v-else id="total-tg-all">@{{ formatSek( (calOverAllTotal()-calOverAllCost())/calOverAllTotal()*100)}}%</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </script>


  <script>
    const isBuyerUser = <?php echo json_encode(\App\Helpers\Helper::isBuyerUser()); ?>;

    const infoTotal = {
      price: 0,
      tb: 0,
      tg: 0,
    };

    const checkoutTable = {
      data: function () {
        return {
          showTb: false,
          modifyPrices: false,
          isSeller: {!! json_encode(App\Helpers\Helper::isSeller()) !!},
          typeOptions: {
            'tool': {
              title: '{{ __('checkout.table.rent') }}',
              summa: '{{ __('customer.rent_amount') }}'
            },
            'material': {
              title: '{{ __('checkout.table.material') }}',
              summa: '{{ __('customer.material_amount')  }}'
            },
            'clothes': {
              title: '{{ __('checkout.table.clothes') }}',
              summa: '{{ __('customer.clothes_amount') }}'
            },
            'transfers': {
              title: '{{ __('checkout.table.transfers') }}',
              summa: '{{ __('customer.transfers_amount') }}'
            },
          },
          cart: {!! json_encode($cart) !!},
          productAttributes: {},
          productAttributes: {
            @foreach($cart as $cartItem)
            '{{$cartItem->rowId}}': {
              'link': '{{ route(locale() . '.shop-product', $cartItem->options->id) }}',
              'unit': '{{ __('product.'.$cartItem->options->unit) }}'
            },
            @endforeach
          },
          infoTotal: infoTotal,

          toUpdateSortTable: false,
        }
      },
      created: function () {

        // this.cart = {"e54cba1e2f171c2d2c65fdb0c879e1f2":{"rowId":"e54cba1e2f171c2d2c65fdb0c879e1f2","id":"l-702","name":"IH Aluminiumramp 2st","qty":"2","price":"125.00","weight":0,"options":{"id":"388","primary_id":"l-702","type":"tool","belstroj_price":"65.00","discount":"23","article_number":"1111881712","quantity_per_package":1,"sell_as":0,"sell_as_locked":0,"unit":"st","price_display":"product.B-day","price_display_tooltip":"product.B-day (tooltip)","hasSpecialShipping":true,"cost_price":"50.00","contact_id":0,"contact_name":0},"discount":28.75,"tax":0,"subtotal":192.5,"unit_price":96.25,"new_list_price":125,"new_discount":23,"modified_price":false},"7b0a0a52cfd5bcfb5d89b420d63ffd13":{"rowId":"7b0a0a52cfd5bcfb5d89b420d63ffd13","id":"l-701","name":"IH Körplatta polyuretan 2400x1200mm","qty":"2","price":"65.00","weight":0,"options":{"id":"387","primary_id":"l-701","type":"tool","belstroj_price":"33.00","discount":"23","article_number":"1111880456","quantity_per_package":1,"sell_as":0,"sell_as_locked":0,"unit":"st","price_display":"product.B-day","price_display_tooltip":"product.B-day (tooltip)","hasSpecialShipping":true,"cost_price":"20.00","contact_id":0,"contact_name":0},"discount":14.950000000000001,"tax":0,"subtotal":100.1,"unit_price":50.05,"new_list_price":65,"new_discount":23,"modified_price":false},"34b7fc02bd890e12193a6b859e96f68b":{"rowId":"34b7fc02bd890e12193a6b859e96f68b","id":"m-1892","name":"Bits T30 25mm 2st/fp","qty":"2","price":"31.00","weight":0,"options":{"id":"620","primary_id":"m-1892","type":"material","belstroj_price":"17.00","discount":"22","article_number":"53002393380","quantity_per_package":2,"sell_as":1,"sell_as_locked":0,"unit":"st","price_display":"product.fp","price_display_tooltip":"product.fp","hasSpecialShipping":false,"cost_price":"8.00","contact_id":0,"contact_name":0},"discount":6.82,"tax":0,"subtotal":48.36,"unit_price":24.18,"new_list_price":31,"new_discount":22,"modified_price":false},"6fc587e0b4b5c2bdaafff48fa1ac91e8":{"rowId":"6fc587e0b4b5c2bdaafff48fa1ac91e8","id":"m-1933","name":"Bitssats 18 bits + 1 bitshållare och borr (nyckelring)","qty":"3","price":"285.00","weight":0,"options":{"id":"655","primary_id":"m-1933","type":"material","belstroj_price":"151.00","discount":"22","article_number":"53002445245","quantity_per_package":1,"sell_as":0,"sell_as_locked":0,"unit":"st","price_display":"product.st","price_display_tooltip":"product.st","hasSpecialShipping":false,"cost_price":"82.00","contact_id":0,"contact_name":0},"discount":62.7,"tax":0,"subtotal":666.9,"unit_price":222.29999999999998,"new_list_price":285,"new_discount":22,"modified_price":false},"b3bec10513f6b33601abb697eb83f123":{"rowId":"b3bec10513f6b33601abb697eb83f123","id":"t-203","name":"Kärra till HT 20-bar kompressor","qty":"3","price":"51.00","weight":0,"options":{"id":"95","primary_id":"t-203","type":"tool","belstroj_price":"12.00","discount":"23","article_number":"1111254968","quantity_per_package":1,"sell_as":0,"sell_as_locked":0,"unit":"st","price_display":"product.B-day","price_display_tooltip":"product.B-day (tooltip)","hasSpecialShipping":false,"cost_price":"6.80","contact_id":0,"contact_name":0},"discount":11.73,"tax":0,"subtotal":117.81,"unit_price":39.27,"new_list_price":51,"new_discount":23,"modified_price":false},"1b2c83fd62600b3d6991ac725b40c95b":{"rowId":"1b2c83fd62600b3d6991ac725b40c95b","id":"cl-2","name":"T-Shirt","qty":"1","price":200,"weight":0,"options":{"id":"1612","primary_id":"cl-2","type":"clothes","belstroj_price":"0.00","discount":0,"article_number":"11112530","quantity_per_package":1,"sell_as":0,"sell_as_locked":0,"unit":"","price_display":"","price_display_tooltip":"","hasSpecialShipping":false,"cost_price":"100.00","contact_id":0,"contact_name":0},"discount":0,"tax":0,"subtotal":200,"unit_price":200,"new_list_price":200,"new_discount":0,"modified_price":false},"b2105846a7d2fbf1be00870e673ee518":{"rowId":"b2105846a7d2fbf1be00870e673ee518","id":"cl-25","name":"T-Shirt","qty":"2","price":200,"weight":0,"options":{"id":"1613","primary_id":"cl-25","type":"clothes","belstroj_price":"0.00","discount":0,"article_number":"111131625","quantity_per_package":1,"sell_as":0,"sell_as_locked":0,"unit":"","price_display":"","price_display_tooltip":"","hasSpecialShipping":false,"cost_price":"100.00","contact_id":0,"contact_name":0},"discount":0,"tax":0,"subtotal":400,"unit_price":200,"new_list_price":200,"new_discount":0,"modified_price":false},"f7b7b9c89a706529a02e220457fdffce":{"rowId":"f7b7b9c89a706529a02e220457fdffce","id":"cl-26","name":"T-Shirt","qty":"3","price":200,"weight":0,"options":{"id":"1614","primary_id":"cl-26","type":"clothes","belstroj_price":"0.00","discount":0,"article_number":"111132890","quantity_per_package":1,"sell_as":0,"sell_as_locked":0,"unit":"","price_display":"","price_display_tooltip":"","hasSpecialShipping":false,"cost_price":"100.00","contact_id":0,"contact_name":0},"discount":0,"tax":0,"subtotal":600,"unit_price":200,"new_list_price":200,"new_discount":0,"modified_price":false}}
        // this.cart = {"f590a95fbc49e5affc80f16a7bce610f":{"rowId":"f590a95fbc49e5affc80f16a7bce610f","id":"cl-39","name":"Belt","qty":1,"price":141,"weight":0,"options":{"id":1620,"primary_id":"cl-39","type":"clothes","belstroj_price":null,"discount":0,"article_number":"BLT49335","quantity_per_package":1,"sell_as":0,"sell_as_locked":0,"unit":"","price_display":"","price_display_tooltip":"","hasSpecialShipping":false,"cost_price":"130.00","contact_id":0,"contact_name":0},"discount":0,"tax":0,"subtotal":141,"unit_price":141,"new_list_price":141,"new_discount":0,"modified_price":false},"0b46354f2f0d5163c40d7fff6b18e520":{"rowId":"0b46354f2f0d5163c40d7fff6b18e520","id":"tr-7","name":"100x10mm","qty":"1","price":"194400.00","weight":0,"options":{"id":"285","primary_id":"tr-7","type":"transfers","belstroj_price":null,"discount":"0","article_number":"11118855","quantity_per_package":1,"sell_as":0,"sell_as_locked":0,"unit":"st","price_display":"product.st","price_display_tooltip":"product.st","hasSpecialShipping":false,"cost_price":"180000.00","contact_id":0,"contact_name":0},"discount":0,"tax":0,"subtotal":194400,"unit_price":194400,"new_list_price":194400,"new_discount":0,"modified_price":false},"1fef7adce1086fa42df70e6a69cd970e":{"rowId":"1fef7adce1086fa42df70e6a69cd970e","id":"tr-8","name":"100x50mm","qty":"1","price":"3578.00","weight":0,"options":{"id":"286","primary_id":"tr-8","type":"transfers","belstroj_price":"3578.00","discount":"0","article_number":"111110120","quantity_per_package":1,"sell_as":0,"sell_as_locked":0,"unit":"st","price_display":"product.st","price_display_tooltip":"product.st","hasSpecialShipping":false,"cost_price":"8.59","contact_id":0,"contact_name":0},"discount":0,"tax":0,"subtotal":3578,"unit_price":3578,"new_list_price":3578,"new_discount":0,"modified_price":false},"50e8f1ba3eb3117e4502a0ceae47e234":{"rowId":"50e8f1ba3eb3117e4502a0ceae47e234","id":"t-38","name":"ABS Golvslipmaskin","qty":"1","price":"296.00","weight":0,"options":{"id":"20","primary_id":"t-38","type":"tool","belstroj_price":"56.00","discount":"23","article_number":"SF47728","quantity_per_package":1,"sell_as":0,"sell_as_locked":0,"unit":"st","price_display":"product.B-day","price_display_tooltip":"product.B-day (tooltip)","hasSpecialShipping":false,"cost_price":"38.40","contact_id":0,"contact_name":0},"discount":68.08,"tax":0,"subtotal":227.92,"unit_price":227.92,"new_list_price":296,"new_discount":23,"modified_price":false},"170b5d97c910c38d710b59bba2183267":{"rowId":"170b5d97c910c38d710b59bba2183267","id":"t-447","name":"Alligatorsåg","qty":3,"price":"137.00","weight":0,"options":{"id":"224","primary_id":"t-447","type":"tool","belstroj_price":"16.00","discount":"23","article_number":"SG561432","quantity_per_package":1,"sell_as":0,"sell_as_locked":0,"unit":"st","price_display":"product.B-day","price_display_tooltip":"product.B-day (tooltip)","hasSpecialShipping":false,"cost_price":"10.40","contact_id":0,"contact_name":0},"discount":31.51,"tax":0,"subtotal":316.47,"unit_price":105.49000000000001,"new_list_price":137,"new_discount":23,"modified_price":false}}
        /*
        Object.values(this.cart).forEach(el => {
          this.productAttributes[el.rowId] = {
            link: `http://cot-portal.test/en/produkt/${el?.options?.id}`,
            unit: el?.options?.unit
          }
        })
        */

        this.updateCartPrices();

        $.ajaxSetup({
          headers: {
            'X-CSRF-TOKEN': '{{csrf_token()}}'
          }
        });
      },
      updated: function () {
        if (this.toUpdateSortTable) {
          this.toUpdateSortTable = false;
          this.updateSortedTable();
        }
      },
      computed: {},
      methods: {
        updateCart() {
          const that = this;
          $.ajax({
            type: 'GET',
            url: '{{ route(locale() . '.checkout.checkout-items')}}',
            success: function (data) {
              that.productAttributes = data.productAttributes;
              that.cart = data.cart;
              that.updateCartPrices();
              that.toUpdateSortTable = true;
            }
          });
        },
        updateCartPrices() {
          for (let rowId in this.cart) {
            this.$set(this.cart[rowId], 'unit_price', this.cart[rowId].subtotal / this.cart[rowId].qty);
            let new_list_price = localStorage.getItem('changed_price_id_' + rowId);
            if (new_list_price) {
              this.$set(this.cart[rowId], 'new_list_price', new_list_price);
            } else {
              this.$set(this.cart[rowId], 'new_list_price', Number(this.cart[rowId].price));
            }
            let new_discount = localStorage.getItem('changed_discount_id_' + rowId);
            if (new_discount) {
              this.$set(this.cart[rowId], 'new_discount', new_discount);
            } else {
              this.$set(this.cart[rowId], 'new_discount', Number(this.cart[rowId].options.discount));
            }
            this.$set(this.cart[rowId], 'modified_price', false);
          }
        },
        updateSortedTable() {
          const sortedTables = $('.tablesorter');
          if (sortedTables.length) {
            sortedTables.each(function () {
              const tableEl = $(this);
              tableEl.tablesorter({
                theme: 'cot',
                textExtraction: (node) => $(node).attr('data-sort-value') || $(node).text(),
              });
            });
          }
        },
        getByType(type) {
          let list = [];
          for (let rowId in this.cart) {
            if (this.cart[rowId].options.type === type) {
              list.push(this.cart[rowId]);
            }
          }
          return list;
        },
        calcPrice(item) {
          if (!item.new_list_price && !item.new_discount) {
            return Number(item.unit_price);
          } else {
            return Number(item.new_list_price) * (1 - (Number(item.new_discount) / 100));
          }
        },
        calcCost(item) {
          return Number(item.options.cost_price);
        },
        calcTotalPrice(item) {
          return this.calcPrice(item) * item.qty;
        },
        calcTotalCost(item) {
          return this.calcCost(item) * item.qty;
        },
        calcTotalForType(type) {
          let sum = 0;
          let items = this.getByType(type);
          items.forEach(item => {
            sum += this.calcTotalPrice(item);
          });
          return sum;
        },

        calcTotalCostForType(type) {
          let sum = 0;
          let items = this.getByType(type);
          items.forEach(item => {
            sum += this.calcTotalCost(item);
          });
          return sum;
        },

        isDirty(a,b) {
          return Number(a) !== Number(b);
        },

        calOverAllTotal() {
          let toEncode = {}; let hasEncoding = false;
          for (let rowId in this.cart) {
            if (this.isDirty(this.cart[rowId].options.discount, this.cart[rowId].new_discount) || this.isDirty(this.cart[rowId].price, this.cart[rowId].new_list_price)) {
              toEncode[rowId] = {
                price: this.cart[rowId].new_list_price,
                discount: this.cart[rowId].new_discount,
              };
              hasEncoding = true;
            }
          }
          if(hasEncoding) {
            $("#special_prices").val(JSON.stringify(toEncode));
          } else {
            $("#special_prices").val('');
          }

          const overAllPrice = Object.keys(this.typeOptions).reduce((acc, val) =>
            acc + this.calcTotalForType(val), 0
          )
          .toFixed(2);

          infoTotal.price = overAllPrice;
          return overAllPrice;
        },

        calOverAllCost() {
          return Object.keys(this.typeOptions).reduce((acc, val) =>
            acc + this.calcTotalCostForType(val), 0
          )
        },
        totalPrice(type) {
          this.calOverAllTotal(type)
          return this.formatSek(this.calcTotalForType(type).toFixed(2))
        },
        tb() {
          const tb = this.formatSek((this.calOverAllTotal() - this.calOverAllCost()).toFixed(2));
          infoTotal.tb = tb;
          return tb;
        },
        tg() {
          const tg = ((this.calOverAllTotal() - this.calOverAllCost() ) / this.calOverAllTotal() * 100).toFixed(2);
          infoTotal.tg = tg;
          return tg;
        },
        formatSek: function (number) {
          return new Intl.NumberFormat('sv', {currency: 'SEK'}).format(number);
        },
        // @@@ modify
        modify(item, factor) {
          let min = item.options.sell_as_locked ? item.options.quantity_per_package : 1;
          let step = item.options.sell_as ? 1 : item.options.quantity_per_package;

          item.qty = Number(item.qty);

          item.qty += factor * step;
          if (item.qty < min) {
            item.qty = min;
          }
          this.changeAmount(item).then(() => {
            this.tb();
            this.tg();
          });
        },
        changeAmount(item) {
          $('body .preloader').removeClass('d-none');

          return $.post('{{ route(locale(). '.cart.change-amount-product') }}', {
            rowId: item.rowId,
            qty: item.qty
          })
          .always(function() {
            $('body .preloader').addClass('d-none');

            if (isBuyerUser) {
              const isOverPrice = parseFloat($('#left-budget').val()) < infoTotal.price
              isOverPrice
                ? $('.budget-notice-message').removeClass('d-none').addClass('d-block')
                : $('.budget-notice-message').removeClass('d-block').addClass('d-none')
                
              $('#submit-form').attr('disabled', isOverPrice)
            }
          });
        },
        removeProduct(item) {
          $.post('{{ route(locale() . '.cart.remove-product') }}', {
            rowId: item.rowId
          }, () => {
            let newCart = {};
            for (let rowId in this.cart) {
              if (rowId != item.rowId) {
                newCart[rowId] = this.cart[rowId]
              } else {
                localStorage.removeItem('changed_price_id_' + rowId);
                localStorage.removeItem('changed_discount_id_' + rowId);
              }
            }
            this.cart = newCart;

            // change cart count in the header cart menu
            document.querySelectorAll('.header-cart-count').forEach((counter) => {
              counter.textContent = parseInt(counter.textContent) - 1;
            });
          });
        },

        startModifyPrices() {
          for (let rowId in this.cart) {
            let new_list_price = localStorage.getItem('changed_price_id_' + rowId);
            if (new_list_price) {
              this.cart[rowId].new_list_price = new_list_price;
            } else {
              this.cart[rowId].new_list_price = Number(this.cart[rowId].price);
            }
            let new_discount = localStorage.getItem('changed_discount_id_' + rowId);
            if (new_discount) {
              this.cart[rowId].new_discount = new_discount;
            } else {
              this.cart[rowId].new_discount = Number(this.cart[rowId].options.discount);
            }
            this.cart[rowId].modified_price = false;
          }
          this.modifyPrices = !this.modifyPrices;
        },

        restorePrice(item) {
          item.new_list_price = Number(item.options.original_price);
          this.saveNewPrice(item);
        },

        restoreDiscount(item) {
          item.new_discount = Number(item.options.discount);
          this.saveNewDiscount(item);
        },

        changePrice(item) {
          this.saveNewPrice(item);
        },

        changeDiscount(item) {
          this.saveNewDiscount(item);
        },

        saveNewPrice(item) {
          $.post('<?php echo e(route(locale(). '.cart.change-price-product')); ?>', {
              rowId: item.rowId,
              new_list_price: item.new_list_price
          }).always(function() {
              $('body .preloader').addClass('d-none');
          });
          localStorage.setItem('changed_price_id_' + item.rowId, item.new_list_price);
          let countChangedIds = localStorage.getItem('count_changed_price_ids') ?? 0;
          if (countChangedIds < 20) {
            localStorage.setItem('changed_price_ids', localStorage.getItem('changed_price_ids') + ',changed_price_id_' + item.rowId);
            localStorage.setItem('count_changed_price_ids', Number(countChangedIds) + 1);
          } else {
            let changedPriceIds = localStorage.getItem('changed_price_ids') + ',changed_price_id_' + item.rowId;
            let uniqueChangedPriceIds = '';
            let uniqueIds = [];
            changedPriceIds.split(',').forEach(element => {
              if (!uniqueIds.includes(element)) {
                uniqueChangedPriceIds += ',' + element;
                uniqueIds.push(element);
              }
            });
            localStorage.setItem('changed_price_ids', uniqueChangedPriceIds);
            localStorage.setItem('count_changed_price_ids', 1);
          }
        },

        saveNewDiscount(item) {
          $.post('<?php echo e(route(locale(). '.cart.change-discount-product')); ?>', {
              rowId: item.rowId,
              discount: item.new_discount
          }).always(function() {
              $('body .preloader').addClass('d-none');
          });
          localStorage.setItem('changed_discount_id_' + item.rowId, item.new_discount);
          let countChangedIds = localStorage.getItem('count_changed_discount_ids') ?? 0;
          if (countChangedIds < 20) {
            localStorage.setItem('changed_discount_ids', localStorage.getItem('changed_discount_ids') + ',changed_discount_id_' + item.rowId);
            localStorage.setItem('count_changed_discount_ids', Number(countChangedIds) + 1);
          } else {
            let changedDiscountIds = localStorage.getItem('changed_discount_ids') + ',changed_discount_id_' + item.rowId;
            let uniqueChangedDiscountIds = '';
            let uniqueIds = [];
            changedDiscountIds.split(',').forEach(element => {
              if (!uniqueIds.includes(element)) {
                uniqueChangedDiscountIds += ',' + element;
                uniqueIds.push(element);
              }
            });
            localStorage.setItem('changed_discount_ids', uniqueChangedDiscountIds);
            localStorage.setItem('count_changed_discount_ids', 1);
          }
        }
      }
    }
    var app = new Vue({
      el: '#app-main-table',
      template: '#checkout-template',
      mixins: [checkoutTable],
      data: () => ({
        // types: ['tool', 'material'],
        types: ['tool', 'material', 'clothes', 'transfers'],
      })
    })
    /*
    new Vue({
      el: '#app-clothes-table',
      template: '#checkout-template',
      mixins: [checkoutTable],
      data: () => ({
        types: ['clothes'],
      })
    })
    new Vue({
      el: '#app-transfers-table',
      template: '#checkout-template',
      mixins: [checkoutTable],
      data: () => ({
        types: ['transfers'],
      })
    })
    */
  </script>

  <!--
  <script type="text/x-template" id="info-total">
    <div class="row box mt-3">
      <div class="col-12">
        <div class="checkout-info-box total-price-align">
          <div>
            <strong class="fw-700" style="font-size: 1.5rem;">{{ __('checkout.table.totalPrice') }}:</strong>
            <span class="pl-1 fw-700" style="font-size: 1.5rem;">@{{ formatSek(infoTotal.price) }} kr</span>
          </div>
          <div class="mt-4" v-if="isSeller">
            <button class="button is-none p-0" style="text-decoration:underline !important;" @click.prevent="showTb =! showTb">
              <strong v-if="!showTb">{{__('checkout.show-tb-tg')}} <img src="/assets/images/heroicons/outline/caret-down.svg" class="heroicon" alt=""></strong>
              <strong v-if="showTb">{{__('checkout.hide-tb-tg')}} <img src="/assets/images/heroicons/outline/caret-up.svg" class="heroicon" alt=""></strong>
            </button>
            <div v-if="showTb">
              <strong>TB:</strong>
              <span>@{{ infoTotal.tb || tb() }} kr</span>
              <br>
              <strong>TG:</strong>
              <span v-if="calOverAllTotal() === '0.00'">0%</span>
              <span v-else>@{{ infoTotal.tg || tg() }}%</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </script>

  <script>
    new Vue({
      el: '#app-info-total',
      template: '#info-total',
      mixins: [checkoutTable],
    })
  </script>
  -->
  <script>
    window.currentSeller = "{{$isCurrentUserSeller}}";

    let timer = null;
    const inputHandler = () => {
      if (!timer) {
        timer = setTimeout(() => {
          localStorage.setItem('c_message', $('#message').val())
          localStorage.setItem('c_note', $('#note').val())
          timer = null
        }, 500)
      }
    }

    // устанавливает значение поля сообщение при загрузке
    $('#message').val(localStorage.getItem('c_message'))
    $('#message').on('input', inputHandler)
    $('#note').val(localStorage.getItem('c_note'))
    $('#note').on('input', inputHandler)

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
    }

    const localStorageController = {
      saveToStorage(key, value) {
        return localStorage.setItem(key, JSON.stringify(value));
      },
      getFromStorage(key) {
        return JSON.parse(localStorage.getItem(key));
      },
      clearCheckoutData() {
        localStorage.setItem('c_shipping_kod', '')
        localStorage.setItem('c_delivery_date', '')
        localStorage.setItem('c_message', '')
        localStorage.setItem('c_note', '')
      }
    }

    let formState = localStorageController.getFromStorage('checkout_info') || defaultState;

    Object.keys(formState).forEach((key) => {
      $(`#${key}`).on('input', (e) => {
        const value = e.target.value;
        if (value == 'create') return;

        localStorageController.saveToStorage('checkout_info', {
          ...formState,
          [key]: value
        })

        formState = localStorageController.getFromStorage('checkout_info');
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

    const fillForm = () => Object.entries(formState).forEach(([key, value]) => {
      let formItem = $(`#${key}`);
      let clothesFormItem = $(`#clothes_${key}`);

      formItem.val(value);
      clothesFormItem.val(value);

      if (formItem.is('select') || clothesFormItem.is('select')) {
        clothesFormItem.find('option[value="' + value + '"]').prop('selected', true);
      }
    });

    const isContactPreloaded = () => {
      let select = $('#contact').find(':selected');
      return select.data('name').length !== 0 && select.data('email').length !== 0 && select.data('phone').length !== 0
    }

    const isObjectPreloaded = () => {
      let select = $('#object').find(':selected');
      return select.data('address').length !== 0 && select.data('city').length !== 0 && select.data('zip').length !== 0
    }

    const isSecondaryContactPreloaded = () => {
      let select = $('#secondary_contact').find(':selected');
      try {
        return select.data('phone').length !== 0
      } catch {
        return false
      }
    }
    $(function () {
      $('#checkout-form').on('submit', function () {
        removeChangedPrices();
        $('#submit-form').prop('disabled', true);
      });

      $('#shipping').on('change', function () {
        $('#shipping_name').val($(this).find(':selected').text().trim());
        $('#clothes_shipping_name').val($(this).find(':selected').text().trim());
      });

      $('#contact').on('change', fillContactFields);
      $('#object').on('change', fillObjectFields);
      $('#secondary_contact').on('change', fillSecondaryContactFields)

      function fillContactFields(e) {
        let select = $('#contact').find(':selected');

        $('#contact_name').val(select.data('name'));
        $('#contact_email').val(select.data('email'));
        $('#contact_phone').val(select.data('phone'));

        $('#clothes_contact_name').val(select.data('name'));
        $('#clothes_contact_email').val(select.data('email'));
        $('#clothes_contact_phone').val(select.data('phone'));

        localStorageController.saveToStorage('checkout_info', {
          ...formState,
          contact_name: select.data('name'),
          contact_email: select.data('email'),
          contact_phone: select.data('phone'),
          contact: select.val(),
        });

        formState = localStorageController.getFromStorage('checkout_info');

        $('#default_contact_email').val(select.data('email'));
        $('#default_contact_name').val(select.data('name'));
      }

      function fillObjectFields(e) {
        let select = $('#object').find(':selected');

        $('#object_address').val(select.data('address'));
        $('#object_city').val(select.data('city'));
        $('#object_zip').val(select.data('zip'));

        $('#clothes_object_address').val(select.data('address'));
        $('#clothes_object_city').val(select.data('city'));
        $('#clothes_object_zip').val(select.data('zip'));

        localStorageController.saveToStorage('checkout_info', {
          ...formState,
          object_address: select.data('address'),
          object_city: select.data('city'),
          object_zip: select.data('zip'),
          object_name: select.text().trim(),
          object: select.val()
        });

        $('#object_name').val(select.text().trim());

        formState = localStorageController.getFromStorage('checkout_info');
      }

      function fillSecondaryContactFields() {
        let select = $('#secondary_contact').find(':selected');
        if (select.val() == 'create') return;

        $('#secondary_contact').val(select.val())
        $('#secondary_contact_name').val(select.data('name'))
        $('#secondary_phone').val(select.data('phone'))

        $('#clothes_secondary_contact').val(select.val())
        $('#clothes_secondary_contact_name').val(select.data('name'))
        $('#clothes_secondary_phone').val(select.data('phone'))

        localStorageController.saveToStorage('checkout_info', {
          ...formState,
          secondary_contact: select.val(),
          secondary_contact_name: select.data('name'),
          secondary_phone: select.data('phone'),
        })
        formState = localStorageController.getFromStorage('checkout_info');
      }


      if (!isContactPreloaded() && localStorageController.getFromStorage('checkout_info')) {
        fillForm();
      } else {
        fillForm();
        isContactPreloaded() && fillContactFields();
        isObjectPreloaded() && fillObjectFields();
        isSecondaryContactPreloaded() && fillSecondaryContactFields()
      }

    });
  </script>

  <script>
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
      MicroModal.show('modal-create-site', modalOptions);
    }

    @endif
  </script>
@endpush

@push('modals')
  @if(\App\Helpers\Helper::isSeller())
    <div
      class="modal micromodal-slide"
      id="modal-contact-to-do"
      aria-hidden="true"
      name="modal-contact-to-do"
      data-modal-contact-to-do_customer_id=""
      data-get-all-coment-url="{{ route(locale() . '.last-contact-comment') }}"
    >
      <div class="modal__overlay" tabindex="-1">
        <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-contact-to-do">
          <header class="modal__header">
            <h2 class="crm-modal-title">
              {{__('crm.contact_todo_tab_2')}}
            </h2>
            <button class="modal__close" aria-label="Close modal" data-micromodal-close></button>
          </header>
          <main class="modal__content">
            <div class="crm-modal-tabs">
              <nav class="crm-modal-tabs-items mb-3">
                <a href="#contact-to-do_tab_1" data-id="1" class="crm-modal-tabs-item todo-contact-list-js" style="outline: #0000 auto 1px !important;"><span>{{__('crm.contact_todo_tab_1')}}</span></a>
                <a href="#contact-to-do_tab_2" data-id="2" class="crm-modal-tabs-item todo-contact-id-js-contacts" style="outline: #0000 auto 1px !important;"><span>{{__('crm.contact_todo_tab_2')}}</span></a>
              </nav>

              <div class="crm-modal-tabs-body">
                <div id="contact-to-do_tab_1" class="crm-modal-tabs-block">
                  <div class="mt-4">
                    <div class="d-flex justify-content-between mb-2">
                      <div>{{__('crm.three_recent_status_changes')}}</div>
                    </div>
                    <div class="recent-status-changes">
                      <div id="contact-to-do-loader" class="text-center">
                        <div class="lds-ellipsis">
                          <div style="background: #4ec4ff;"></div>
                          <div style="background: #4ec4ff;"></div>
                          <div style="background: #4ec4ff;"></div>
                          <div style="background: #4ec4ff;"></div>
                        </div>
                      </div>
                      <div id="contact-to-do-block"></div>
                    </div>
                  </div>
                </div>
                <div id="contact-to-do_tab_2" class="crm-modal-tabs-block">
{{--                  @include('crm.todo.create_form', ['setHiddenInputs' => false])--}}
                </div>
              </div>
            </div>
          </main>
          <footer id="todo-create-modal-footer" class="modal__footer">
            <button class="modal__btn mr-2" form="create-or-update-todo" type="submit" style="background: #2984D9; color: #fff;">{{__('crm.save')}}</button>
            <button class="modal__btn" data-micromodal-close aria-label="Close this dialog window">{{__('crm.cancel')}}</button>
          </footer>
        </div>
      </div>
    </div>
  @endif
@endpush

@push('scripts')
  <script>

    MicroModal.init({
      disableFocus: true,
      onClose: () => {
        document.activeElement.blur();
        jQuery('body').css('overflow', '');
      }
    });

    const editContact = (e) => {
      e.preventDefault();

      $('#edit-contact-form input[name=id]').val(e.currentTarget.getAttribute('data-id'));
      $('#edit-contact-form input[name=edit_name]').val(e.currentTarget.getAttribute('data-name'));
      $('#edit-contact-form input[name=edit_email]').val(e.currentTarget.getAttribute('data-email'));
      $('#edit-contact-form input[name=edit_phone]').val(e.currentTarget.getAttribute('data-phone'));
    };


    $('.edit-contact-button').on('click', editContact);

    $('#form_add_new_comment').on('submit', function (e) {
      e.preventDefault();
      e.stopPropagation();
      $.ajax({
        type: 'POST',
        url: '{{ route(locale() . '.add-new-comment')}}',
        data: {
          _token: "{{ csrf_token() }}",
          primary_contact_id: $('.crm-modal-tabs-block input[name=contact_id]').val(),
          comment: $('.crm-modal-tabs-block #comment').val(),
          entity: 'contact',
        },
        success: function (data) {
          MicroModal.close('modal-contact-comment')
        }
      });
    });

    const modalHendler = () => {
      const modalCustomSelector = 'data-micromodal-toggle';
      document.querySelectorAll(`[${modalCustomSelector}]`).forEach( (element) => {
        element.addEventListener('click', (event) => {
          event.preventDefault();
          const modalCustomId = event.target.closest('[' + modalCustomSelector + ']').getAttribute(modalCustomSelector);

          if (modalCustomId === 'modal-contact-to-do') {
            location.hash = 'contact-to-do_tab_1'

            document.querySelector('[form="create-or-update-todo"]').classList.add('d-none')

            document.getElementById('contact-to-do-loader').classList.remove('d-none')
            document.getElementById('contact-to-do-block').classList.add('d-none')

            const contactId = Number(event.target.closest('[data-contact-id]').dataset.contactId)
            document.getElementById('modal-contact-to-do').setAttribute('data-modal-contact-to-do_customer_id', contactId)
            const companytId = Number(document.querySelector('#todo-company-ids option').value)

            setContactIdToData(contactId)
            setCompanyIdToData(companytId)
            const contactSelectOption = $('#create-or-update-todo [name="contact_id"] option')
            contactSelectOption.val(contactId)

            $.ajax({
              type: 'POST',
              url: "{{ route(locale() . '.get-todo-by-contact-id') }}",
              data: {
                _token: "{{ csrf_token() }}",
                primary_contact_id: contactId
              },
              success: function (data) {
                document.querySelector('#todo-company-ids option').value = data.contact.company_id
                const contactSelectOption = $('#create-or-update-todo [name="contact_id"] option')
                contactSelectOption.val(data.contact.id)

                let contactTODO = ''

                let i = 1
                data.todos_profile_contact.forEach(item => {

                  if (!isShowTodoToCurrentUser(data.current_user, item)) {
                    return
                  }

                  let todoDescriptionBlock = ''
                  if (item.description && item.description.length > 40) {
                    todoDescriptionBlock = `
                        <div>
                          <div class="comment-block-ellipsis">${item.description}</div>
                          <div class="step-active" data-show-comment-block-ellipsis="" style="cursor: pointer;">Visa mer</div>
                        </div>`
                  } else {
                    todoDescriptionBlock = item.description || '-'
                  }

                  let taskTime = moment(item.task_date_end).format('DD-MM-YY')

                  contactTODO +=
                    `<div class="pt-2">
                          <div class="row">
                              <div class="col-sm-1">${i}.</div>
                              <div class="col-sm-6">${item.header}</div>
                              <div class="col-sm-5"> ${taskTime}</div>
                          </div>
                          <div class="row mt-1">
                            <div class="col-sm-1"></div>
                            <div class="col-11"> ${todoDescriptionBlock}</div>
                          </div>
                        </div>`
                  ++i
                })
                document.getElementById('contact-to-do-block').innerHTML = contactTODO

                $('[data-show-comment-block-ellipsis]').on('click', e => {
                  const textblock = e.target.previousElementSibling
                  if (textblock.classList.contains('comment-block-ellipsis')) {
                    textblock.classList.remove('comment-block-ellipsis')
                    e.target.innerText = 'Dölj'
                  } else {
                    textblock.classList.add('comment-block-ellipsis')
                    e.target.innerText = 'Visa mer'
                  }
                })

                document.getElementById('contact-to-do-loader').classList.add('d-none')
                document.getElementById('contact-to-do-block').classList.remove('d-none')
              },
              error: function (jqXHR) {

              },
            })
          }


          MicroModal.show(modalCustomId, {
            disableScroll: true,
            awaitCloseAnimation: true,
            onClose: () => {
              if (modalCustomId === 'modal-show-assigned-customers-list') {
                setTimeout(() => {
                  $("#crm-assign-call-list").select2("val", "0");

                  listOfLists
                    .querySelectorAll('tbody[data-list-id]')
                    .forEach(table => {
                      table.classList.add('d-none')
                      currentCustomers.dataset.isActive = false
                    })

                  users = document.querySelectorAll('[data-user-id]')
                  users.forEach(item => {
                    if (item.classList.contains('to-delete-js-css')) {
                      item.classList.remove('to-delete-js-css')
                    } else if (item.classList.contains('to-add-js-css')) {
                      item.remove()
                    }
                  })
                }, 300)
              } else if (modalCustomId === 'modal-contact-comment') {
                document.getElementById('form_add_new_comment').reset()
              }
            }
          });
        });
      });
    }

    const prepareContactCommentModal = () => {
      const modal = document.getElementById('modal-contact-comment')

      if (modal !== null) {
        const tabs = modal.querySelectorAll('.crm-modal-tabs-item')

        for (let i = 0; i < tabs.length; i++) {
          tabs[i].addEventListener('click', (e) => {
            const curTab = tabs[i].dataset.id

            for (let j = 0; j < tabs.length; j++) {
              if (curTab == 1) {
                document.getElementById('contact_comment_tab_2_btn').classList.add('d-none')
              } else {
                document.getElementById('contact_comment_tab_2_btn').classList.remove('d-none')
              }
            }
          })
        }
      }
    }

    const prepareContactTodoModal = () => {
      const modal = document.getElementById('modal-contact-to-do')
      if (modal !== null) {
        const tabs = modal.querySelectorAll('.crm-modal-tabs-item')
        for (let i = 0; i < tabs.length; i++) {
          tabs[i].addEventListener('click', (e) => {
            const curTab = tabs[i].dataset.id

            for (let j = 0; j < tabs.length; j++) {
              if (curTab == 1) {
                modal.querySelector('[form="create-or-update-todo"]').classList.add('d-none')
              } else {
                modal.querySelector('[form="create-or-update-todo"]').classList.remove('d-none')
              }
            }
          })
        }
      }
    }
    const setContactIdToData = (contactId) => {
      $('.todo-contact-id-js-contacts').data('contact-id', contactId)
      $('[name="hidden_contact_id"]').val(contactId)
    }

    const setCompanyIdToData = (companytId) => {
      $('[name="hidden_company_id"]').val(companytId)
    }

    const isShowTodoToCurrentUser = (currentUser, todo) => {

      const isAuthor = currentUser.id === todo.author_task_id

      let isAssignOnCurrentUser = false
      for (let i = 0; !isAssignOnCurrentUser && i < todo.sellers.length; ++i) {

        isAssignOnCurrentUser = todo.sellers[i].id === currentUser.id
      }

      return isAssignOnCurrentUser || isAuthor
    }

    prepareContactTodoModal()

    modalHendler()
  </script>
@endpush

@push('scripts')
    @include('components.creating-checkout-script')

    @include('components.creating-contact-script', ['contacts' => $contacts])
@endpush

@push('modals')

  @include('components.site.create-site', ['checkout' => true])

  <div class="modal micromodal-slide" id="modal-1" aria-hidden="true">
    <div class="modal__overlay" tabindex="-1">
      <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-1-title">
        <header class="modal__header">
          <h2 class="modal__title" id="modal-1-title">
            {{ __('customer.contacts.create_contact') }}
          </h2>
          <button class="modal__close" aria-label="Close modal" data-micromodal-close></button>
        </header>
        <form method="post" id="modal-form">
          @csrf
          <main class="modal__content" id="modal-1-content" style="position: relative">
            <div class="">
              <div class="">
                <div class="">
                  <div id="contact-create-loader" style="display:none" class="text-center">
                    <div class="lds-ellipsis" style="position: absolute;z-index: 3;top: 48%;left: 40%;">
                      <div style="background: #4ec4ff;"></div>
                      <div style="background: #4ec4ff;"></div>
                      <div style="background: #4ec4ff;"></div>
                      <div style="background: #4ec4ff;"></div>
                    </div>
                  </div>
                  @error('failed_contact')
                  <div>
                    <div class="message is-critic">{{ __($message) }}</div>
                  </div>
                  @enderror
                  <div class="form-field">
                    <label for="name">{{ __('customer.contacts.contact_name') }}</label>
                    <input id="name" autocomplete="off" class="form-input @error('name') border-danger @enderror" name="name" value="{{ old('name', '') }}">
                  </div>
                  <div class="form-field">
                    <label for="email">{{ __('customer.contacts.contact_email') }}</label>
                    <input id="email" autocomplete="off" class="form-input @error('email') border-danger @enderror" name="email" value="{{ old('email', '') }}">
                  </div>
                  <div class="form-field">
                    <label for="phone">{{ __('customer.contacts.contact_phone') }}</label>
                    <input id="phone" autocomplete="off" class="form-input @error('phone') border-danger @enderror" name="phone" value="{{ old('phone', '') }}">
                  </div>
                </div>
              </div>
            </div>
          </main>
          <footer class="modal__footer d-flex justify-content-between">
            <button type="button" class="modal__btn modal__close_one" data-micromodal-close aria-label="Close this dialog window">{{ __('customer.objects.close') }}</button>
            <button id="modal-submit" class="modal__btn button is-accent">{{ __('customer.objects.save') }}</button>
          </footer>
        </form>
      </div>
    </div>
  </div>

  @include('components.creating-contact')
@endpush
