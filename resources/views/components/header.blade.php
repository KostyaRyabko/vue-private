<header class="main-header">
  <div class="header">
    <div class="wrapper">
      <div class="container-grid-header{{ !\App\Helpers\Helper::authUser() || \App\Helpers\Helper::withoutClient() ? ' unset-gap' : '' }}">
        <div class="logo-box">
          <a href="{{ \App\Helpers\Helper::isBuyerUser() ? route(locale() . '.shop-category', 'clothes') : route(locale(). '.shop-index') }}" class="header-logo">
            <img src="{{ asset('assets/images/logo2.png') }}" alt="">
          </a>
        </div>
        <div class="search-box">
          <div id="searchBar" class="overlay-none">
            <form
              action="{{ route(locale() . '.search-products') }}"
              class="search-autocomplete-form"
              id="search-form"
              data-product-page-route="{{ route(locale() . '.shop-product') }}"
              data-category-route="{{ route(locale() . '.shop-category') }}"
              autocomplete="off"
            >
              <div class="form-field mb-0 p-3 p-sm-0">

                <input
                  id="search-input"
                  name="search"
                  class="form-input header-input"
                  placeholder="{{ __('navbar.search') }}"
                  aria-label="{{ __('navbar.search') }}"
                  autocomplete="off" value="{{ old('search')?? '' }}"
                  @if (\App\Helpers\Helper::isBuyerUser()) style="display: none;" @endif
                  @if (session()->has('user') && session('user')->role == config('api-service.role.seller') && !session()->has('customer_id')) disabled @endif
                >
                <a
                        href="javascript:void(0)"
                        id="searchOff"
                        @if (\App\Helpers\Helper::isBuyerUser()) style="display: none;" @endif
                        class="d-sm-none search-close overlay-close">
                  <i class="fal fa-times"></i>
                </a>
              </div>
            </form>
            <div
              class="search-autocomplete is-mini is-loading is-transparent is-centered"
              id="search-autocomplete"
              style="display: none;"
            >
              <ul
                class="search-autocomplete-result"
                data-products="{{ __('navbar.products') }}"
                data-categories="{{ __('navbar.categories') }}"
                id="search-autocomplete-result"
                data-add-product-to-cart-url="{{ route(locale(). '.cart.add-product') }}"
                data-add-package-to-cart-url="{{ route(locale(). '.cart.add-package') }}"
                data-user="{{ session()->has('user') ? json_encode(session('user')) : '' }}"
                data-customer-id="{{ session()->has('customer_id') ? session('customer_id') : '' }}"
              ></ul>
              <div class="search-autocomplete-info text-center px-2">
                <button
                  class="button is-primary is-small is-block mb-2"
                  id="search-autocomplete-show-more"
                  style="display: none;"
                  form="search-form"
                  type="submit"
                >
                  {{ __('navbar.show_more') }}<span></span>
                </button>
                <div id="search-autocomplete-empty" class="py-3">{{ __('navbar.no_results') }}</div>
              </div>
            </div>
          </div>
        </div>

        <div class="control-box d-flex align-items-center">
          @if (\App\Helpers\Helper::authUser())
            <div
              class="header-controls-item mini-cart-wrapper d-md-inline-block"
              id="mini-cart-wrapper"
              data-cart-fetch-url="{{ route(locale() . '.cart.getCart') }}"
            >
              <a
                href="{{ route(locale() . '.checkout.index') }}"
                class="button is-faint-weak header-cart is-head-button mini-cart d-none d-md-inline-block"
                id="mini-cart"
              >
                <span class="cart-basket header-cart-count">
                  {{ \App\Services\CartService::getQuantityInfo() }}
                </span>

                <img
                  src="/assets/images/heroicons/outline/shopping-cart.svg"
                  class="heroicon-align-vertical" alt=""
                />
              </a>

              <div
                class="mini-cart-mobile-popup is-loading is-mini is-centered without-blur is-empty"
                id="mini-cart-mobile-popup"
              >
                <section class="mini-cart-mobile-popup-inner">
                  <header class="mini-cart-mobile-popup-header box d-flex align-items-center justify-content-between">
                    <span class="title">
                      {{ __('checkout.cart') }}
                    </span>

                    <button class="is-none text-color-faint-strong d-md-none" id="mini-cart-mobile-popup-close">
                      <img
                        src="/assets/images/heroicons/outline/x-mark.svg"
                        class="heroicon"
                        style="width: 24px; height: 24px" alt=""
                      >
                    </button>
                  </header>

                  <main class="mini-cart-mobile-popup-main">
                    <div id="mini-cart-mobile-popup-main-list" class="container-fluid">
                      <div class="d-flex justify-content-end delete-all-mobile">
                        <form
                          id="remove-all-products-form"
                          class="remove-product-form ml-auto"
                          action="{{ route(locale() . '.cart.emptyCart') }}"
                          data-place="miniCart"
                          method="post"
                        >
                          @csrf
                          <button
                            class="btn-remove-product is-none d-flex"
                            title="{{ __('checkout.table.cart') }}"
                          >
                            <span class="remove-all d-flex fz-normal fw-700">
                              {{ __('checkout.delete_all') }}
                            </span>
                            <img
                              src="/assets/images/heroicons/outline/trash.svg"
                              class="heroicon remove-file fa-sm"
                              style="width: 20px; height: 20px; margin: 0 15px 0 6px;" alt=""
                            />
                          </button>
                        </form>
                      </div>

                      <div id="mini-cart-mobile-popup-main-items">
                        <div id="mini-cart-mobile-popup-main-item-template">
                          <div class="mini-cart-mobile-popup-main-item d-flex align-items-center">
                            <div class="mini-cart-mobile-popup-main-item-row mb-4 mt-3">
                              <div class="col-6">
                                <a
                                  class="mini-cart-mobile-popup-main-item-name"
                                  href="@{{ product_url }}"
                                  target="_blank"
                                >
                                  @{{ name }}
                                </a>
                              </div>

                              <div class="col-6 text-right">
                                {% if price_display %}
                                <strong class="fz-small">
                                  @{{ subtotal }} <small class="tooltip">
                                    kr/@{{ price_display }}
                                    {% if is_tool %}
                                    <span class="tooltiptext">
                                      kr/@{{ price_display_tooltip }}
                                    </span>
                                    {% endif %}
                                  </small>
                                </strong>
                                {% else %}
                                <strong class="fz-small">@{{ subtotal }} <small>кr</small></strong>
                                {% endif %}
                              </div>
                            </div>

                            <div class="mini-cart-mobile-popup-main-item-row mb-3">
                              <div class="col-6">
                                <form
                                  class="quantity-with-controls change-amount-product-form mini-cart-mobile-num-form d-flex align-items-center"
                                  data-place="miniCart"
                                  action="{{ route(locale(). '.cart.change-amount-product') }}"
                                >
                                  @csrf
                                  <input type="hidden" name="rowId" value="@{{ rowId }}">
                                  <button type="button" class="sub button-default p-0" style="width: 26px; height: 26px; padding: 0px!important;">
                                    <img src="/assets/images/heroicons/outline/minus.svg" class="heroicon" alt="">
                                  </button>
                                  <input
                                    class="qty qty-input form-input-default mx-1"
                                    type="number"
                                    name="qty"
                                    value="@{{ qty }}"
                                    min="{% if sell_as_locked == 1 %}@{{ quantity_per_package }}{% else %}1{% endif %}"
                                    data-step="{% if sell_as == 1 %}1{% else %}@{{ quantity_per_package }}{% endif %}"
                                    aria-label="Quantity"
                                    style="height: 26px;"
                                  >
                                  <button type="button" class="add button-default" style="width: 26px; height: 26px; padding: 0px!important;">
                                    <img src="/assets/images/heroicons/outline/plus.svg" class="heroicon" alt="">
                                  </button>
                                </form>
                              </div>

                              <form class="col-6 text-right remove-product-form" action="{{ route(locale() . '.cart.remove-product') }}" data-place="miniCart">
                                @csrf
                                <input type="hidden" name="rowId" value="@{{ rowId }}">
                                <button class="btn-remove-product is-none">
                                  <img src="/assets/images/heroicons/outline/trash.svg" class="heroicon" alt="">
                                </button>
                              </form>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div id="mini-cart-mobile-popup-main-empty" class="checkout-empty text-center py-2">
                      {{ __('checkout.cart_is_empty') }}
                    </div>
                  </main>

                  <footer class="mini-cart-mobile-popup-footer d-flex align-items-center justify-content-between">
                    <div class="row justify-content-between w-100">
                      <span
                        class="text-color-faint-weak"
                        style="font-size: 18px"
                      >
                        {{ __('checkout.table.totalPrice') }}
                      </span>
                      <br>
                      <span
                        class="fw-bold text-color-faint-weak"
                        id="mini-cart-mobile-popup-footer-total"
                        style="font-size: 18px"
                      ></span>
                    </div>

                    <a
                      href="{{ route(locale() . '.checkout.index') }}"
                      class="button is-primary is-small w-100 mt-4"
                    >
                      {{ __('navbar.cart') }}
                    </a>
                  </footer>
                </section>
              </div>

              <div
                class="mini-cart-popup is-loading is-mini is-centered without-blur is-empty"
                id="mini-cart-popup"
              >
                <section class="mini-cart-popup-inner">
                  <header class="mini-cart-popup-header d-flex align-items-center justify-content-between">
                    <span class="title">
                      {{ __('checkout.cart') }}
                    </span>
                    <form
                      id="remove-all-products-form"
                      class="remove-product-form ml-auto"
                      action="{{ route(locale() . '.cart.emptyCart') }}"
                      data-place="miniCart"
                      method="post"
                    >
                      <button
                        class="btn-remove-product is-none"
                        title="{{ __('checkout.table.cart') }}"
                      >
                        <span class="remove-all d-flex fz-normal fw-700">
                          {{ __('checkout.delete_all') }}
                        </span>

                        <img
                          src="/assets/images/heroicons/outline/trash.svg"
                          class="heroicon remove-file fa-sm"
                          style="width: 20px; height: 20px;" alt=""
                        />
                      </button>
                    </form>
                  </header>
                  <main class="mini-cart-popup-main">
                    <div id="mini-cart-popup-main-list" class="container-fluid">
                      <div class="row fw-700 pt-4 pb-2">
                        <div class="col-6">{{ __('checkout.table.name') }}</div>
                        <div class="col-2 p-0">{{ __('checkout.table.quantity') }}</div>
                        <div class="col-3 p-0">{{ __('checkout.table.price') }}</div>
                        <div class="col-1 d-flex align-items-center"></div>
                      </div>
                      <div id="mini-cart-popup-main-items">
                        <div id="mini-cart-popup-main-item-template">
                          <div class="mini-cart-popup-main-item row d-flex align-items-center">
                            <div class="col-6">
                              <a
                                class="mini-cart-popup-main-item-name"
                                href="@{{ product_url }}"
                                target="_blank"
                              >
                                <div class="product-name">@{{ name }}</div>
                                {% if contact_name %}
                                <div class="employee-name">@{{ contact_name }}</div>
                                {% endif %}
                              </a>
                            </div>

                            <div class="col-2">
                              <form
                                class="quantity-with-controls change-amount-product-form mini-cart-num-form d-flex align-items-center"
                                data-place="miniCart"
                                action="{{ route(locale(). '.cart.change-amount-product') }}"
                              >
                                <input type="hidden" name="rowId" value="@{{ rowId }}">
                                <button type="button" class="sub button-default"><i class="fal fa-minus"></i></button>
                                <input
                                  class="qty qty-input form-input-default mx-1"
                                  type="number"
                                  name="qty"
                                  value="@{{ qty }}"
                                  min="{% if sell_as_locked == 1 %}@{{ quantity_per_package }}{% else %}1{% endif %}"
                                  data-step="{% if sell_as == 1 %}1{% else %}@{{ quantity_per_package }}{% endif %}"
                                  aria-label="Quantity"
                                >
                                <button type="button" class="add button-default"><i class="fal fa-plus"></i></button>
                              </form>
                            </div>
                            <div class="col-3 p-0">
                              {% if price_display %}
                              <strong class="fz-small">
                                <span class="fz-medium fw-900 text-color-success">
                                  @{{ subtotal }}
                                </span>
                                <small class="tooltip">
                                  kr/@{{ price_display }}
                                  {% if is_tool %}
                                  <span class="tooltiptext">kr/@{{ price_display_tooltip }}</span>
                                  {% endif %}
                                </small>
                              </strong>
                              {% else %}
                              <strong class="fz-small">
                                <span class="fz-medium fw-900 text-color-success">
                                  @{{ subtotal }}
                                </span>
                                <small>кr</small>
                              </strong>
                              {% endif %}
                            </div>

                            <form
                              class="col-1 d-flex justifi-content-end text-right remove-product-form"
                              action="{{ route(locale() . '.cart.remove-product') }}"
                              data-place="miniCart"
                            >
                              <input type="hidden" name="rowId" value="@{{ rowId }}">
                              <button class="btn-remove-product ml-auto is-none text-color-critic-strong">
                                <img
                                  src="/assets/images/heroicons/outline/trash.svg"
                                  class="heroicon fa-sm"
                                  style="width: 20px; height: 20px;" alt=""
                                />
                              </button>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div id="mini-cart-popup-main-empty" class="text-center py-2">
                      {{ __('checkout.cart_is_empty') }}
                    </div>
                  </main>
                  <footer class="mini-cart-popup-footer box d-flex align-items-center justify-content-between">
                    <div>
                      <span class="fz-normal fw-700 text-color-base-color">
                        {{ __('checkout.table.totalPrice') }}
                      </span>
                      <br>
                      <span
                        class="fz-medium fw-900 text-color-success"
                        id="mini-cart-popup-footer-total"
                      ></span>
                    </div>
                    <a
                      href="{{ route(locale() . '.checkout.index') }}"
                      class="button is-primary is-small">
                        {{ __('navbar.cart') }}
                      </a>
                  </footer>
                </section>
              </div>
            </div>
            @if (!\App\Helpers\Helper::withoutClient())
              @if (!\App\Helpers\Helper::isBuyerUser())
                <a
                  href="{{ route(locale() . '.wishlist') }}"
                  class="button is-faint-weak is-head-button header-controls-item ml-1 d-none d-md-inline-block"
                  title="{{ __('navbar.wishlist') }}">
                  <img src="/assets/images/heroicons/outline/heart.svg" class="heroicon-align-vertical" alt="">
                </a>
              @endif
              <div class="dropdown-user d-none d-md-inline-block">
                <button id="dropdown_user" class="button is-faint-weak is-icon-small header-controls-item ml-1 d-inline-block" title="{{ __('navbar.profile') }}">
                  <img src="/assets/images/heroicons/outline/user.svg" class="heroicon-align-vertical" alt="">
                </button>
                <ul class="dropdown-user-list">
                  <div class="dropdown-user-list-header">
                    {{ __('navbar.account') }}
                  </div>
                  <li>
                    <a href="{{ route(locale() . '.profile-show') }}#info" onclick="navigateToProfile(this)">
                      {{ __('profile.user_info') }}
                    </a>
                  </li>
                  @if (!\App\Helpers\Helper::isSuperAdmin())
                  <li>
                    <a href="{{ route(locale() . '.profile-show') }}#password" onclick="navigateToProfile(this)">
                      {{ __('profile.change_password_button') }}
                    </a>
                  </li>
                  @endif

                  <!--
                  @if(\App\Helpers\Helper::isSuperAdmin())
                  <li>
                    <a href="{{ route(locale() . '.profile-show') }}#translation-category-import">
                      {{ __('profile.translation_category_import') }}
                    </a>
                  </li>
                  <li>
                    <a href="{{ route(locale() . '.profile-show') }}#translation-parameter-import">
                      {{ __('profile.translation_parameter_import') }}
                    </a>
                  </li>
                  @endif
                  -->

                  <li onclick="removeChangedPrices(); localStorage.removeItem('currentUser'); localStorage.removeItem('checkout_info')">
                    <a href="{{ route(locale() . '.auth-logout') }}">{{ __('navbar.logout') }}</a>
                  </li>
                </ul>
              </div>
            @endif
          @else
            <a
              href="{{ Route::has(locale(). '.sign.index') ? route(locale(). '.sign.index') : '#' }}"
              style="gap: 4px"
              class="button is-faint-weak is-small-head-button mx-1 header-controls-item d-none d-md-flex justify-content-center align-items-center"
            >
              <span class="text-overflowed">{{ __('base.Become a client') }}</span>
              <svg class="ml-md-0 ml-1 size-svg-bank" width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M5.98742 9.1991L6.723 4.50554C6.4227 4.50554 5.91994 4.50554 5.91994 4.50554C5.55214 4.50554 5.06963 4.30646 4.91779 3.9218C4.86717 3.78683 4.76595 3.33806 5.38681 2.90278C5.60276 2.75094 5.7546 2.5856 5.77147 2.45063C5.80521 2.31567 5.77147 2.20094 5.67024 2.09971C5.55214 1.98162 5.28558 1.90063 4.95153 1.90063C4.38466 1.90063 3.98313 2.23468 3.94938 2.46751C3.91564 2.64971 4.06748 2.78468 4.18221 2.86904C4.53313 3.1356 4.61748 3.52027 4.39816 3.88806C4.16533 4.25585 3.67944 4.50554 3.16319 4.50554C3.16319 4.50554 2.64693 4.50554 2.34325 4.50554C2.27576 4.95769 1.17239 11.9727 1.09141 12.5227H5.5049C5.52178 12.2899 5.72086 10.9537 5.98742 9.1991Z" fill="currentColor"/>
                <path d="M11.8856 0.395691H7.40797L6.80736 4.18833H7.57668C7.99509 4.18833 8.39662 4.00612 8.56196 3.71931C8.61257 3.63495 8.64631 3.5506 8.64631 3.48649C8.64631 3.33465 8.54509 3.20305 8.43036 3.13557C8.13006 2.91962 8.07944 2.68342 8.07944 2.51808C8.07944 2.48434 8.07944 2.4506 8.07944 2.43373C8.14693 2.03219 8.68006 1.59692 9.39877 1.59692C9.83404 1.59692 10.1512 1.69814 10.3503 1.88035C10.519 2.04907 10.6 2.28189 10.5494 2.51471C10.4819 2.79815 10.1985 3.03097 10.0331 3.14907C9.59785 3.44937 9.64846 3.71594 9.6822 3.80029C9.76656 4.03311 10.1175 4.18495 10.384 4.18495H11.5549C13.1408 4.20183 13.9945 4.92054 13.711 6.62453C13.4613 8.19354 12.2567 8.87851 10.8227 8.89538L10.2221 12.5193H11.0589C14.6153 12.5193 17.5071 10.2316 18.0908 6.63802C18.7994 2.18403 15.9617 0.395691 11.8856 0.395691Z" fill="currentColor"/>
                <path d="M0.845089 14.1423H2.6503C3.41963 14.1423 3.60184 14.527 3.55122 14.8948C3.50061 15.1782 3.3184 15.3975 2.96748 15.5291C3.40276 15.6979 3.5681 15.9475 3.50061 16.3491C3.41625 16.8518 2.98435 17.2163 2.41411 17.2163H0.3592L0.845089 14.1423ZM2.02944 15.4279C2.38037 15.4279 2.5457 15.2457 2.57945 15.0264C2.61319 14.7936 2.51196 14.6248 2.16104 14.6248H1.84386L1.70889 15.4279H2.02944ZM1.83037 16.7641C2.19816 16.7641 2.39724 16.6123 2.44785 16.312C2.48159 16.0623 2.34662 15.8936 1.9957 15.8936H1.64478L1.50981 16.7607H1.83037V16.7641Z" fill="currentColor"/>
                <path d="M6.00429 17.25C5.53527 17.2838 5.30245 17.2331 5.20122 17.0341C4.95153 17.1859 4.68497 17.2669 4.38129 17.2669C3.84816 17.2669 3.66257 17.0003 3.71319 16.6831C3.73006 16.5313 3.81441 16.3997 3.96288 16.2816C4.24632 16.0319 4.9819 15.9982 5.26533 15.7957C5.28221 15.5798 5.19785 15.4954 4.93129 15.4954C4.61411 15.4954 4.36441 15.5966 3.91227 15.897L4.01349 15.1951C4.39816 14.9117 4.76595 14.7936 5.19785 14.7936C5.74785 14.7936 6.23374 15.0095 6.13251 15.6135L6.03129 16.2985C5.99754 16.5313 5.99754 16.6157 6.26411 16.6157L6.00429 17.25ZM5.2046 16.1973C4.95491 16.3491 4.48589 16.3322 4.43527 16.6494C4.4184 16.8012 4.50276 16.916 4.65122 16.916C4.79969 16.916 4.98527 16.8485 5.12024 16.7473C5.10337 16.6966 5.12024 16.6292 5.13711 16.5313L5.2046 16.1973Z" fill="currentColor"/>
                <path d="M6.89171 14.8442H7.82637L7.77576 15.1613C8.07607 14.9117 8.29202 14.8104 8.5957 14.8104C9.11196 14.8104 9.36502 15.1276 9.28067 15.6607L9.0276 17.2331H8.09294L8.29202 15.9307C8.32576 15.6978 8.25828 15.5797 8.07607 15.5797C7.92423 15.5797 7.79263 15.6641 7.65766 15.8294L7.44171 17.2163H6.50705L6.89171 14.8442Z" fill="currentColor"/>
                <path d="M10.0129 14.1423H10.9509L10.7181 15.6607L11.619 14.8408H12.773L11.619 15.8598L12.5368 17.2331H11.3524L10.6337 16.1298H10.6169L10.4482 17.2331H9.51349L10.0129 14.1423Z" fill="currentColor"/>
                <path d="M0.845089 14.1423H2.6503C3.41963 14.1423 3.60184 14.527 3.55122 14.8948C3.50061 15.1782 3.3184 15.3975 2.96748 15.5291C3.40276 15.6979 3.5681 15.9475 3.50061 16.3491C3.41625 16.8518 2.98435 17.2163 2.41411 17.2163H0.3592L0.845089 14.1423ZM2.02944 15.4279C2.38037 15.4279 2.5457 15.2457 2.57945 15.0264C2.61319 14.7936 2.51196 14.6248 2.16104 14.6248H1.84386L1.70889 15.4279H2.02944ZM1.83037 16.7641C2.19816 16.7641 2.39724 16.6123 2.44785 16.312C2.48159 16.0623 2.34662 15.8936 1.9957 15.8936H1.64478L1.50981 16.7607H1.83037V16.7641Z" fill="currentColor"/>
                <path d="M6.00429 17.25C5.53527 17.2838 5.30245 17.2331 5.20122 17.0341C4.95153 17.1859 4.68497 17.2669 4.38129 17.2669C3.84816 17.2669 3.66257 17.0003 3.71319 16.6831C3.73006 16.5313 3.81441 16.3997 3.96288 16.2816C4.24632 16.0319 4.9819 15.9982 5.26533 15.7957C5.28221 15.5798 5.19785 15.4954 4.93129 15.4954C4.61411 15.4954 4.36441 15.5966 3.91227 15.897L4.01349 15.1951C4.39816 14.9117 4.76595 14.7936 5.19785 14.7936C5.74785 14.7936 6.23374 15.0095 6.13251 15.6135L6.03129 16.2985C5.99754 16.5313 5.99754 16.6157 6.26411 16.6157L6.00429 17.25ZM5.2046 16.1973C4.95491 16.3491 4.48589 16.3322 4.43527 16.6494C4.4184 16.8012 4.50276 16.916 4.65122 16.916C4.79969 16.916 4.98527 16.8485 5.12024 16.7473C5.10337 16.6966 5.12024 16.6292 5.13711 16.5313L5.2046 16.1973Z" fill="currentColor"/>
                <path d="M6.89171 14.8442H7.82637L7.77576 15.1613C8.07607 14.9117 8.29202 14.8104 8.5957 14.8104C9.11196 14.8104 9.36502 15.1276 9.28067 15.6607L9.0276 17.2331H8.09294L8.29202 15.9307C8.32576 15.6978 8.25828 15.5797 8.07607 15.5797C7.92423 15.5797 7.79263 15.6641 7.65766 15.8294L7.44171 17.2163H6.50705L6.89171 14.8442Z" fill="currentColor"/>
                <path d="M10.0129 14.1423H10.9509L10.7181 15.6607L11.619 14.8408H12.773L11.619 15.8598L12.5368 17.2331H11.3524L10.6337 16.1298H10.6169L10.4482 17.2331H9.51349L10.0129 14.1423Z" fill="currentColor"/>
                <path d="M13.323 14.1423H14.4095L13.9236 17.2163H12.8371L13.323 14.1423Z" fill="currentColor"/>
                <path d="M14.9258 14.1423H16.461C17.6454 14.1423 17.9963 15.0095 17.8816 15.7282C17.7804 16.4301 17.2135 17.2331 16.1776 17.2331H14.4567L14.9258 14.1423ZM15.9279 16.4975C16.4442 16.4975 16.7478 16.2479 16.8288 15.6945C16.8963 15.2929 16.7613 14.8914 16.1945 14.8914H15.8942L15.6445 16.511L15.9279 16.4975Z" fill="currentColor"/>
              </svg>
            </a>
            <div class="dropdown-auth-button d-md-inline-block">
              <div id="authLogin" class="button is-primary is-small-head-button header-controls-item d-none d-md-flex align-items-center" style="min-width: 111px">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M15.75 9V5.25C15.75 4.00736 14.7426 3 13.5 3L7.5 3C6.25736 3 5.25 4.00736 5.25 5.25L5.25 18.75C5.25 19.9926 6.25736 21 7.5 21H13.5C14.7426 21 15.75 19.9926 15.75 18.75V15M18.75 15L21.75 12M21.75 12L18.75 9M21.75 12L9 12" stroke="#4A6671" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span class="ml-1">{{ __('login.login_button') }}</span>
              </div>
              <div class="dropdown-auth @error('failed') open @enderror" data-dropdown="true">
                @error('failed')
                <div class="message is-critic">{{ __('login.failed') }}</div>
                @enderror
                <form class="dropdown-auth-form" method="post" action="{{ route(locale() . '.auth-login') }}">
                  @csrf
                  <h5 class='dropdown-auth-title text-left'>{{ __('login.login_button') }}</h5>
                  <fieldset class="form-field">
                    <input required class="form-input @error('failed') border-danger @enderror" id='loginEmail' type="email" name="login" autocapitalize='off' spellcheck='false' placeholder="{{ __('login.email') }}" />
                  </fieldset>
                  <fieldset class="form-field">
                    <input required class="form-input @error('failed') border-danger @enderror" id='password' type="password" name="password" autocapitalize='off' spellcheck='false' placeholder="{{ __('login.password') }}" />
                  </fieldset>
                  <div class='form-field'>
                    <input class='form-selector' id='remember_me' name="remember_me" type="checkbox">
                    <label class='form-label filter--label-checkbox' for="remember_me">{{ __('login.remember') }}</label>
                  </div>
                  <div class="flex-column justify-content-between m-0">
                    <button class='dropdown-auth-submit button is-primary login-btn-popup' type='submit'>
                      {{ __('login.login_button') }}
                    </button>
                    <a
                      href="{{ Route::has(locale(). '.sign.index') ? route(locale(). '.sign.index') : '#' }}"
                      style="gap: 0"
                      class="button d-flex is-faint-weak is-small mt-2 header-controls-item d-inline-block d-md-none justify-content-center align-items-center login-btn-popup"
                    >
                      <span class="text-overflowed">{{ __('base.Become a client') }}</span>
                      <svg class="ml-md-0 ml-1 size-svg-bank" width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5.98742 9.1991L6.723 4.50554C6.4227 4.50554 5.91994 4.50554 5.91994 4.50554C5.55214 4.50554 5.06963 4.30646 4.91779 3.9218C4.86717 3.78683 4.76595 3.33806 5.38681 2.90278C5.60276 2.75094 5.7546 2.5856 5.77147 2.45063C5.80521 2.31567 5.77147 2.20094 5.67024 2.09971C5.55214 1.98162 5.28558 1.90063 4.95153 1.90063C4.38466 1.90063 3.98313 2.23468 3.94938 2.46751C3.91564 2.64971 4.06748 2.78468 4.18221 2.86904C4.53313 3.1356 4.61748 3.52027 4.39816 3.88806C4.16533 4.25585 3.67944 4.50554 3.16319 4.50554C3.16319 4.50554 2.64693 4.50554 2.34325 4.50554C2.27576 4.95769 1.17239 11.9727 1.09141 12.5227H5.5049C5.52178 12.2899 5.72086 10.9537 5.98742 9.1991Z" fill="currentColor"/>
                        <path d="M11.8856 0.395691H7.40797L6.80736 4.18833H7.57668C7.99509 4.18833 8.39662 4.00612 8.56196 3.71931C8.61257 3.63495 8.64631 3.5506 8.64631 3.48649C8.64631 3.33465 8.54509 3.20305 8.43036 3.13557C8.13006 2.91962 8.07944 2.68342 8.07944 2.51808C8.07944 2.48434 8.07944 2.4506 8.07944 2.43373C8.14693 2.03219 8.68006 1.59692 9.39877 1.59692C9.83404 1.59692 10.1512 1.69814 10.3503 1.88035C10.519 2.04907 10.6 2.28189 10.5494 2.51471C10.4819 2.79815 10.1985 3.03097 10.0331 3.14907C9.59785 3.44937 9.64846 3.71594 9.6822 3.80029C9.76656 4.03311 10.1175 4.18495 10.384 4.18495H11.5549C13.1408 4.20183 13.9945 4.92054 13.711 6.62453C13.4613 8.19354 12.2567 8.87851 10.8227 8.89538L10.2221 12.5193H11.0589C14.6153 12.5193 17.5071 10.2316 18.0908 6.63802C18.7994 2.18403 15.9617 0.395691 11.8856 0.395691Z" fill="currentColor"/>
                        <path d="M0.845089 14.1423H2.6503C3.41963 14.1423 3.60184 14.527 3.55122 14.8948C3.50061 15.1782 3.3184 15.3975 2.96748 15.5291C3.40276 15.6979 3.5681 15.9475 3.50061 16.3491C3.41625 16.8518 2.98435 17.2163 2.41411 17.2163H0.3592L0.845089 14.1423ZM2.02944 15.4279C2.38037 15.4279 2.5457 15.2457 2.57945 15.0264C2.61319 14.7936 2.51196 14.6248 2.16104 14.6248H1.84386L1.70889 15.4279H2.02944ZM1.83037 16.7641C2.19816 16.7641 2.39724 16.6123 2.44785 16.312C2.48159 16.0623 2.34662 15.8936 1.9957 15.8936H1.64478L1.50981 16.7607H1.83037V16.7641Z" fill="currentColor"/>
                        <path d="M6.00429 17.25C5.53527 17.2838 5.30245 17.2331 5.20122 17.0341C4.95153 17.1859 4.68497 17.2669 4.38129 17.2669C3.84816 17.2669 3.66257 17.0003 3.71319 16.6831C3.73006 16.5313 3.81441 16.3997 3.96288 16.2816C4.24632 16.0319 4.9819 15.9982 5.26533 15.7957C5.28221 15.5798 5.19785 15.4954 4.93129 15.4954C4.61411 15.4954 4.36441 15.5966 3.91227 15.897L4.01349 15.1951C4.39816 14.9117 4.76595 14.7936 5.19785 14.7936C5.74785 14.7936 6.23374 15.0095 6.13251 15.6135L6.03129 16.2985C5.99754 16.5313 5.99754 16.6157 6.26411 16.6157L6.00429 17.25ZM5.2046 16.1973C4.95491 16.3491 4.48589 16.3322 4.43527 16.6494C4.4184 16.8012 4.50276 16.916 4.65122 16.916C4.79969 16.916 4.98527 16.8485 5.12024 16.7473C5.10337 16.6966 5.12024 16.6292 5.13711 16.5313L5.2046 16.1973Z" fill="currentColor"/>
                        <path d="M6.89171 14.8442H7.82637L7.77576 15.1613C8.07607 14.9117 8.29202 14.8104 8.5957 14.8104C9.11196 14.8104 9.36502 15.1276 9.28067 15.6607L9.0276 17.2331H8.09294L8.29202 15.9307C8.32576 15.6978 8.25828 15.5797 8.07607 15.5797C7.92423 15.5797 7.79263 15.6641 7.65766 15.8294L7.44171 17.2163H6.50705L6.89171 14.8442Z" fill="currentColor"/>
                        <path d="M10.0129 14.1423H10.9509L10.7181 15.6607L11.619 14.8408H12.773L11.619 15.8598L12.5368 17.2331H11.3524L10.6337 16.1298H10.6169L10.4482 17.2331H9.51349L10.0129 14.1423Z" fill="currentColor"/>
                        <path d="M0.845089 14.1423H2.6503C3.41963 14.1423 3.60184 14.527 3.55122 14.8948C3.50061 15.1782 3.3184 15.3975 2.96748 15.5291C3.40276 15.6979 3.5681 15.9475 3.50061 16.3491C3.41625 16.8518 2.98435 17.2163 2.41411 17.2163H0.3592L0.845089 14.1423ZM2.02944 15.4279C2.38037 15.4279 2.5457 15.2457 2.57945 15.0264C2.61319 14.7936 2.51196 14.6248 2.16104 14.6248H1.84386L1.70889 15.4279H2.02944ZM1.83037 16.7641C2.19816 16.7641 2.39724 16.6123 2.44785 16.312C2.48159 16.0623 2.34662 15.8936 1.9957 15.8936H1.64478L1.50981 16.7607H1.83037V16.7641Z" fill="currentColor"/>
                        <path d="M6.00429 17.25C5.53527 17.2838 5.30245 17.2331 5.20122 17.0341C4.95153 17.1859 4.68497 17.2669 4.38129 17.2669C3.84816 17.2669 3.66257 17.0003 3.71319 16.6831C3.73006 16.5313 3.81441 16.3997 3.96288 16.2816C4.24632 16.0319 4.9819 15.9982 5.26533 15.7957C5.28221 15.5798 5.19785 15.4954 4.93129 15.4954C4.61411 15.4954 4.36441 15.5966 3.91227 15.897L4.01349 15.1951C4.39816 14.9117 4.76595 14.7936 5.19785 14.7936C5.74785 14.7936 6.23374 15.0095 6.13251 15.6135L6.03129 16.2985C5.99754 16.5313 5.99754 16.6157 6.26411 16.6157L6.00429 17.25ZM5.2046 16.1973C4.95491 16.3491 4.48589 16.3322 4.43527 16.6494C4.4184 16.8012 4.50276 16.916 4.65122 16.916C4.79969 16.916 4.98527 16.8485 5.12024 16.7473C5.10337 16.6966 5.12024 16.6292 5.13711 16.5313L5.2046 16.1973Z" fill="currentColor"/>
                        <path d="M6.89171 14.8442H7.82637L7.77576 15.1613C8.07607 14.9117 8.29202 14.8104 8.5957 14.8104C9.11196 14.8104 9.36502 15.1276 9.28067 15.6607L9.0276 17.2331H8.09294L8.29202 15.9307C8.32576 15.6978 8.25828 15.5797 8.07607 15.5797C7.92423 15.5797 7.79263 15.6641 7.65766 15.8294L7.44171 17.2163H6.50705L6.89171 14.8442Z" fill="currentColor"/>
                        <path d="M10.0129 14.1423H10.9509L10.7181 15.6607L11.619 14.8408H12.773L11.619 15.8598L12.5368 17.2331H11.3524L10.6337 16.1298H10.6169L10.4482 17.2331H9.51349L10.0129 14.1423Z" fill="currentColor"/>
                        <path d="M13.323 14.1423H14.4095L13.9236 17.2163H12.8371L13.323 14.1423Z" fill="currentColor"/>
                        <path d="M14.9258 14.1423H16.461C17.6454 14.1423 17.9963 15.0095 17.8816 15.7282C17.7804 16.4301 17.2135 17.2331 16.1776 17.2331H14.4567L14.9258 14.1423ZM15.9279 16.4975C16.4442 16.4975 16.7478 16.2479 16.8288 15.6945C16.8963 15.2929 16.7613 14.8914 16.1945 14.8914H15.8942L15.6445 16.511L15.9279 16.4975Z" fill="currentColor"/>
                      </svg>
                    </a>
                  </div>
                  <a class='dropdown-auth-link text-center mt-3' href="{{ route(locale() . '.auth-forgot-password') }}">{{ __('login.forgot-password') }}</a>
                </form>
              </div>
            </div>
          @endif
          <div class="dropdown-languages d-none d-md-inline-block ml-1">
            <button class="button is-faint-weak is-small" type="button">
              <img src="" alt="">
              <span></span>
            </button>
            <div class="dropdown-languages-list d-none"></div>
            <ul class="d-none">
              @foreach($languages as $key => $language)
                <li data-href="{{ $language }}" data-flag="{{ asset("assets/images/icons/languages/{$key}.svg") }}" data-locale="{{ $key }}">
                </li>
              @endforeach
            </ul>
          </div>

          <div id='user-col' class="col d-flex justify-content-sm-center d-md-none p-0 ml-1">
            @if (\App\Helpers\Helper::authUser())
              <a href="{{ route(locale() . '.checkout.index') }}" class="button is-faint-weak header-cart is-head-button header-controls-item" id="mini-cart-mobile">
                <div class="cart-basket header-cart-count"> {{ \App\Services\CartService::getQuantityInfo() }}</div>
                <img src="/assets/images/heroicons/outline/shopping-cart.svg" class="heroicon-align-vertical" alt="" />
              </a>
            @else
              <div class="col d-flex justify-content-sm-center d-sm-none p-0">
                <a href="javascript:void(0)" id="open-search-bar" class="button is-faint-weak is-head-button ml-1 header-controls-item d-md-inline-block">
                  <img src="/assets/images/heroicons/outline/magnifying-glass.svg" class="heroicon-align-vertical" alt="" />
                </a>
              </div>
            <!-- href="{{ route(locale().'.auth-login') }}"
        title="{{ __('login.login_button') }}" -->
              <button id='mobile_auth' class="button is-faint-weak is-head-button ml-1 header-controls-item">
                <img src="/assets/images/heroicons/outline/user.svg" class="heroicon-align-vertical" alt="">
              </button>
              <!-- <i class="far fa-sign-in-alt fz-14"></i> -->
            @endif
          </div>
          @if (\App\Helpers\Helper::authUser())
            <div class="col d-flex justify-content-sm-center d-sm-none p-0">
              <a href="javascript:void(0)" id="open-search-bar" class="button is-faint-weak is-head-button ml-1 header-controls-item d-md-inline-block">
                <img src="/assets/images/heroicons/outline/magnifying-glass.svg" class="heroicon-align-vertical" alt="">
              </a>
            </div>
          @endif
          @if (\App\Helpers\Helper::authUser())
            <div class="d-inline-block d-md-none">
              <button id="open_menu_user" class="button is-faint-weak is-head-button ml-1 header-controls-item d-md-inline-block"><img src="/assets/images/heroicons/outline/user.svg" class="heroicon-align-vertical" alt=""></button>
              <div class="col-12 overlay-sidemenu-user">
                <div class="sidemenu-user">
                  <ul class="sidemenu-user-list">
                    <div class="sidemenu-user-list-header">
                      <span>{{ __('navbar.account') }}</span>
                      <svg class="close-sidemenu" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M19.5 12L4.5 12M4.5 12L11.25 18.75M4.5 12L11.25 5.25" stroke="#4A6671" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                      </svg>
                    </div>
                    <li style="padding: 40px 20px 20px 20px;">
                      <a href="{{ route(locale() . '.profile-show') }}">
                        {{ __('profile.user_info') }}
                      </a>
                    </li>
                    <li>
                      <a href="{{ route(locale() . '.profile-show') }}#tab-change-password">
                        {{ __('profile.change_password_button') }}
                      </a>
                    </li>
                    @if(\App\Helpers\Helper::isSuperAdmin())
                      <li>
                        <a href="{{ route(locale() . '.profile-show') }}#translation-category-import">
                          {{ __('profile.translation_category_import') }}
                        </a>
                      </li>
                      <li>
                        <a href="{{ route(locale() . '.profile-show') }}#translation-parameter-import">
                          {{ __('profile.translation_parameter_import') }}
                        </a>
                      </li>
                    @endif
                    <div class="footer-mobile-nav d-md-none">
                      <li class="p-4">
                        <div class="dropdown-languages-user d-inline-block">
                          <button class="button is-faint-weak is-small" type="button">
                            <img src="" alt="">
                            <span></span>
                          </button>
                          <div class="dropdown-languages-list-user d-none"></div>
                          <ul class="d-none">
                            @foreach($languages as $key => $language)
                              <li data-href="{{ $language }}" data-flag="{{ asset("assets/images/icons/languages/{$key}.svg") }}" data-locale="{{ $key }}">
                              </li>
                            @endforeach
                          </ul>
                        </div>
                      </li>
                      @if(\App\Helpers\Helper::authUser())
                        <li class="d-md-none nav-item p-4" onclick="removeChangedPrices(); localStorage.removeItem('currentUser'); localStorage.removeItem('checkout_info')">
                          <a href="{{ route(locale() . '.auth-logout') }}">{{ __('navbar.logout') }}</a>
                        </li>
                      @endif
                    </div>
                  </ul>
                </div>
              </div>
            </div>
          @endif
          <div class="col d-flex justify-content-sm-center d-md-none p-0">
            <a href="#" class="menu-toggle button is-faint-weak is-head-button ml-1 header-controls-item d-md-inline-block"><img src="/assets/images/heroicons/outline/bars-3.svg" class="heroicon-align-vertical" alt=""></a>
          </div>
        </div>

        <div class="customers-box">
          @if ($customerId && !empty($customers))
            <select id="customerSelect" onchange="removeChangedPrices(); localStorage.removeItem('currentUser'); localStorage.removeItem('checkout_info')" aria-label="Customer">
              <option class="header-input" value="{{ route(locale() . '.seller.set-customer', -1) }}">
                {{ __('seller.without_client') }}
              </option>
              @foreach($customers as $customer)
                <option
                  value="{{ route(locale() . '.seller.set-customer', $customer->id) }}"
                  @if ($customerId==$customer->id) selected @endif
                >
                  {{ $customer->name }}
                </option>
              @endforeach
            </select>
          @endif
        </div>
      </div>
    </div>
  </div>

  @include('components.navbar')

</header>

@push('scripts')
  <script>
    window.cot = window.cot || {}
    // window.cot.user = '<?php echo session('user')->role ?>'

    const user = JSON.parse('<?php echo json_encode(session('user')) ?>')
    
    user.isNoAccount = user.account_type === 0
    user.isBuyer     = user.account_type === 1
    user.isCustomer  = user.account_type === 2
    user.isAdmin     = user.account_type === 3
    user.isSeller    = user.is_superadmin

    window.cot.user = user

    function navigateToProfile(e) {
      window.location.replace(e.href)
      window.location.reload()
    }

    function removeChangedPrices() {
      let changedPriceIds = localStorage.getItem('changed_price_ids');
      if (changedPriceIds) {
        changedPriceIds = changedPriceIds.split(',');
        changedPriceIds.forEach(element => localStorage.removeItem(element));
        localStorage.removeItem('changed_price_ids');
      }

      let changedDiscountIds = localStorage.getItem('changed_discount_ids');
      if (changedDiscountIds) {
        changedDiscountIds = changedDiscountIds.split(',');
        changedDiscountIds.forEach(element => localStorage.removeItem(element));
        localStorage.removeItem('changed_discount_ids');
      }
    }

    const list = document.querySelector('.nav .stellarnav.desktop > ul');
    const navbar = document.querySelector('.nav');
    const input = document.getElementById('search-input');
    const isAuth = navbar.dataset.isAuth;
    const isBuyer = <?php echo json_encode(\App\Helpers\Helper::isBuyerUser()); ?>;

    const listItems = document.querySelectorAll('.nav .stellarnav.desktop > ul > li + li > a');
    const description = document.querySelector('.description_to_hide');
    let isNotSwedish = /en|ru|pl/;

    if (isAuth && !isBuyer) {
      if (list) {
        list.classList.add('flex-fix');
      }
    } else {
      listItems.forEach((elem) => {
        elem.style.paddingLeft = '25px';
        elem.style.paddingRight = '25px';
      });
    }

    if (isNotSwedish.test(document.documentElement.getAttribute('lang'))) {
      if (description) description.style.display = 'none';

      // listItems.forEach((elem) => {
      //   elem.style.paddingLeft = '0px';
      //   elem.style.paddingRight = '0px';
      // });
      }

      if (/en/.test(window.location.pathname)) {
        input.classList.add('mobile_input');
      }

      if (/stats/.test(window.location.pathname)) {
        navbar.style.display = 'none';
      }


      if ($(window).width() < 587) {
        setTimeout(function () {
          document.getElementById("search-input").focus();
        }, 2000);
      }


      // $(document).click(function (e) {
      //   const openOverlay = $('#searchBar');
      //   if (openOverlay.hasClass("overlay")) {
      //     const openInput = $('#search-input');
      //     if (!openInput.is(e.target) && !$('#searchBar').is(e.target)) {
      //       console.log("hej");
      //       // $("#searchBar").removeClass("overlay");
      //       // $("#searchBar").addClass("overlay");
      //
      //     }
      //   }
      // });


      $(document).ready(function () {

      //Search
      $("#block-block-3 p").click(function () {
        $(".searchform-overlay").addClass("header-search-active");

      });
      $(".close-btn").click(function () {
        $(".searchform-overlay").removeClass("header-search-active");
      });

      $('.dropdown-auth-form').on('submit', (e) => {
        e.preventDefault();
        localStorage.removeItem('currentUser');
        e.target.submit();
      })
    });
  </script>
@endpush
