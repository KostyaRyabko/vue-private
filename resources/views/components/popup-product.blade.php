<div class="product-popup-example modal__overlay" style="display: none;">
  <div class="modal__container">
    <div class="modal__header">
      <div class="modal__title">@{{ name }}</div>
      <div class="modal__close" aria-label="Close modal" data-micromodal-close=""></div>
    </div>
    <div class="modal__content">
      <div class="product-template">
        {% if is_package %}
        <div class="product-item ">
          <div onclick="location.href='{{ route(locale() . '.shop-product') }}/@{{ slug }}'">
            <div class="product-item-preview">
              <img src='' alt="@{{ name }}">
            </div>
            <div class="product-item-name">
              <div class="product-item-link">@{{ name }}</div>
              <div class="product-item-unit">
                {% if quantity_per_package != 1 %}
                <div class="text-sm-right text-color-base-strong">
                  <small>@{{ quantity_per_package }} {% if unit == 'fp' %} @{{ package_display }} {% else %} @{{
                    unit_display }}/@{{ package_display }} {% endif %}</small>
                </div>
                {% endif %}
              </div>
            </div>
            {% if authUser %}
            {% for k, package_price in package_prices %}
            <div class="product-item-prices d-none d-md-flex align-items-md-center justify-content-md-between">
              {% if package_price.price != package_price.user_price %}
              <div class="product-item-old-price">
                            <span class="price-in-product-item-old">
                              @{{ package_price.price }} kr
                            </span>
              </div>
              {% endif %}
              <div class="product-item-actual-price price-in-product-item-new">
                <strong class="text-color-success">@{{ package_price.user_price }}</strong>
                <small>kr/@{{ package_price.unit_display }}</small>
              </div>
            </div>
            {% endfor %}

            <button
              type="button"
              data-product-primary-id="@{{ primary_id }}"
              class="button is-transparent is-icon-small package-icon"
            >
              <i class="fas fa-box"></i>
            </button>

            {{-- {% if showFavorite %}
            <button
              type="button"
              data-micromodal-trigger="modal-wishlist"
              data-product-primary-id="@{{ primary_id }}"
              class="button is-transparent is-icon-small heart"
              data-add-handler="{{ route(locale() . '.create-wishlist-or-add-product') }}"
              data-remove-handler="{{ route(locale() . '.remove-from-wishlist') }}"
            >
              {% if isFavorite %}
              <i class="fas fa-heart is-active" data-product-primary-id="@{{ primary_id }}"></i>
              {% else %}
              <i class="fas fa-heart" data-product-primary-id="@{{ primary_id }}"></i>
              {% endif %}
            </button>
            {% endif %} --}}
            {% endif %}
          </div>
          {% if authUser %}
          <div class="product-item-bottom-buttons">

            <form action="{{ route(locale(). '.cart.add-package') }}"
                  class="add-product-to-cart-form quantity-controls d-flex align-items-center flex-md-column mt-2 quantity-controls-product-item">
              {% for element in elements %}
              <input type="hidden" name="package[@{{ element.id }}}][id]" value="@{{ element.id }}">
              <input type="hidden" name="package[@{{ element.id }}}][article_number]"
                     value="@{{ element.article_number }}">
              <input type="hidden" name="package[@{{ element.id }}}][primary_id]" value="@{{ element.primary_id }}">
              <input type="hidden" name="package[@{{ element.id }}}][price]" value="@{{ element.price }}">
              <input type="hidden" name="package[@{{ element.id }}}][cost_price]" value="@{{ element.cost_price }}">
              <input type="hidden" name="package[@{{ element.id }}}][name]" value="@{{ element.name }}">
              <input type="hidden" name="package[@{{ element.id }}}][discount]" value="@{{ element.discount }}">
              <input type="hidden" name="package[@{{ element.id }}}][quantity_per_package]"
                     value="@{{ element.quantity_per_package }}">
              <input type="hidden" name="package[@{{ element.id }}}][sell_as]" value="@{{ element.sell_as }}">
              <input type="hidden" name="package[@{{ element.id }}}][unit]" value="@{{ element.unit }}">
              <input type="hidden" name="package[@{{ element.id }}}][amount]" value="@{{ element.amount }}">
              {% endfor %}
              <div class="d-flex align-items-center">
                <button type="button" class="sub button-default"><i class="far fa-minus"></i></button>
                <input
                  class="qty-input form-input-default mx-1"
                  name="qty"
                  type="number"
                  min="{% if sell_as_locked == 1 %}@{{ quantity_per_package }}{% else %}1{% endif %}"
                  value="{% if sell_as == 1 %}1{% else %}@{{ quantity_per_package }}{% endif %}"
                  data-step="{% if sell_as == 1 %}1{% else %}@{{ quantity_per_package }}{% endif %}"
                  aria-label="Count"
                >
                <button type="button" class="add button-default"><i class="far fa-plus"></i></button>
              </div>
              @if (!\App\Helpers\Helper::withoutClient())
              <button type="submit"
                      class="button is-primary is-small fz-small js-add-to-cart px-0 ml-2 ml-md-0 mt-md-2">
                <i class="fal fa-cart-plus d-md-none"></i>
                <span class="d-none d-md-inline">{{ __('product.add_to_cart') }}</span>
                <strong class="d-md-none price-in-product-item-new">
                  @{{ user_price }} kr<small>/@{{ unit_display }}</small>
                </strong>
              </button>
              @endif
            </form>
          </div>
          {% endif %}
        </div>
        {% else %}
        <div class="product-item ">
          <div onclick="location.href='{{ route(locale() . '.shop-product') }}/@{{ slug }}'">
            <div class="product-item-preview">
              <img src="" alt="@{{ name }}">
            </div>
            <div class="product-item-name">
              <div class="product-item-link">@{{ name }}</div>
              <div class="product-item-unit">
                {% if quantity_per_package != 1 %}
                <div class="text-sm-right text-color-base-strong">
                  <small>@{{ quantity_per_package }} {% if unit == 'fp' %} @{{ package_display }} {% else %} @{{
                    unit_display }}/@{{ package_display }} {% endif %}</small>
                </div>
                {% endif %}
              </div>
            </div>
            {% if authUser %}
            <div class="product-item-prices d-none d-md-flex align-items-md-center justify-content-md-between">
              {% if price_formatted != user_price %}
                {% if show_only_user_price !== true %}
                <div class="product-item-old-price">
                          <span class="price-in-product-item-old">
                            @{{ price_formatted }} kr
                          </span>
                </div>
                {% endif %}
              {% endif %}
              <div class="product-item-actual-price price-in-product-item-new">
                <strong class="text-color-success tooltip">
                  @{{ user_price }} kr<small>/@{{ price_display }}</small>
                  {% if is_tool %}
                  <span class="tooltiptext">kr/@{{ price_display_tooltip }}</span>
                  {% endif %}
                </strong>
              </div>
            </div>
            {{-- {% if showFavorite %}
            <button
              type="button"
              data-micromodal-trigger="modal-wishlist"
              data-product-primary-id="@{{ primary_id }}"
              class="button is-transparent is-icon-small heart"
              data-add-handler="{{ route(locale() . '.create-wishlist-or-add-product') }}"
              data-remove-handler="{{ route(locale() . '.remove-from-wishlist') }}"
            >
              {% if isFavorite %}
              <i class="fas fa-heart is-active" data-product-primary-id="@{{ primary_id }}"></i>
              {% else %}
              <i class="fas fa-heart" data-product-primary-id="@{{ primary_id }}"></i>
              {% endif %}
            </button>
            {% endif %} --}}
            {% endif %}
          </div>
          {% if authUser %}
          <div class="product-item-bottom-buttons">

            <form action="{{ route(locale(). '.cart.add-product') }}"
                  class="add-product-to-cart-form quantity-controls d-flex align-items-center flex-md-column mt-2 quantity-controls-product-item">
              <input type="hidden" name="id" value="@{{ id }}">
              <input type="hidden" name="article_number" value="@{{ article_number }}">
              <input type="hidden" name="primary_id" value="@{{ primary_id }}">
              <input type="hidden" name="price" value="@{{ price }}">
              <input type="hidden" name="cost_price" value="@{{ cost_price }}">
              <input type="hidden" name="name" value="@{{ name }}">
              <input type="hidden" name="discount" value="@{{ discount }}">
              <input type="hidden" name="quantity_per_package" value="@{{ quantity_per_package }}">
              <input type="hidden" name="sell_as" value="@{{ sell_as }}">
              <input type="hidden" name="unit" value="@{{ unit }}">
              <div class="d-flex align-items-center">
                <button type="button" class="sub button-default"><i class="far fa-minus"></i></button>
                <input
                  class="qty-input form-input-default mx-1"
                  name="qty"
                  type="number"
                  min="{% if sell_as_locked == 1 %}@{{ quantity_per_package }}{% else %}1{% endif %}"
                  value="{% if sell_as == 1 %}1{% else %}@{{ quantity_per_package }}{% endif %}"
                  data-step="{% if sell_as == 1 %}1{% else %}@{{ quantity_per_package }}{% endif %}"
                  aria-label="Count"
                >
                <button type="button" class="add button-default"><i class="far fa-plus"></i></button>
              </div>
              @if (!\App\Helpers\Helper::withoutClient())
              <button type="submit"
                      class="button is-primary is-small fz-small js-add-to-cart px-0 ml-2 ml-md-0 mt-md-2">
                <i class="fal fa-cart-plus d-md-none"></i>
                <span class="d-none d-md-inline">{{ __('product.add_to_cart') }}</span>
                <strong class="d-md-none price-in-product-item-new tooltip">
                  @{{ user_price }} kr<small>/@{{ unit_display }}</small>
                  {% if is_tool %}
                  <span class="tooltiptext">kr/@{{ unit_display_tooltip }}</span>
                  {% endif %}
                </strong>
              </button>
              @endif
            </form>
          </div>
          {% endif %}
        </div>
        {% endif %}
      </div>
    </div>
  </div>
</div>
<div class="product-popup modal__overlay product_model__overlay" style="display: none">
</div>

@if(\App\Helpers\Helper::authUser())
  <div id="wishlist-sidebar"></div>
@endif
