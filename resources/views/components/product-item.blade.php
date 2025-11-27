@if($product)
  <div class="product-item">
    <div>
      <div
        onclick="location.href='{{ route(locale() . '.shop-product', ['slug' => $product->slug ?? $product->id]) }}'">
        <div class="product-item-preview d-block">
          <img src="{{ $product->image }}" alt="{{ e($product->name) }}" loading="lazy">
        </div>
        <div class="product-item-name">
          <div class="product-item-link">{{ $product->name }}</div>
          <div class="product-item-unit">
            @if($product->quantity_per_package != 1)
              <div class="text-sm-right text-color-base-strong">
                @if($product->unit == 'fp')
                  <small>{{ $product->quantity_per_package }} {{ $product->getUnitDisplayTranslated() }}</small>
                @else
                  <small>
                    {{ $product->quantity_per_package }} {{ $product->getUnitDisplayTranslated() }}/{{ __('product.fp') }}
                  </small>
                @endif
              </div>
            @endif
          </div>
        </div>
        @if(\App\Helpers\Helper::authUser())
          @if($product->isPackage())
            @foreach($product->elementItems as $type => $elements)
              <div class="product-item-prices d-none d-md-flex align-items-md-center justify-content-md-between">
                @if($elements->sum(function ($pr) { return $pr->getDiscount(); }) != 0 && $product->elementItems->show_only_user_price !== true)
                  <div class="product-item-old-price">
                    @if (!Str::endsWith(Route::current()->getName(), 'wishlist'))
                      <span class="price-in-product-item-old">
                    @money($elements->sum(function($pr) { return $pr->price * $pr->amount; })) kr
                  </span>
                    @endif
                  </div>
                @endif
                <div class="product-item-actual-price price-in-product-item-new">
                  <strong class="text-color-success"> @money($elements->sum(function($pr) { return $pr->user_price *
                    $pr->amount; }))</strong>
                  <small>kr/{{ $elements->first()->getPriceDisplayTranslated() }}</small>
                </div>
              </div>
            @endforeach
          @else
            <div class="product-item-prices d-none d-md-flex align-items-md-center justify-content-md-between">
              @if($product->getDiscount() != 0 && $product->show_only_user_price !== true)
                <div class="product-item-old-price">
                  @if (!Str::endsWith(Route::current()->getName(), 'wishlist'))
                    <span class="price-in-product-item-old">
                    @money($product->price) kr
                  </span>
                  @endif
                </div>
              @endif
              <div class="product-item-actual-price price-in-product-item-new">
                @include('partials.price', ['product' => $product,])
                <small class="tooltip">
                  kr/{{ $product->getPriceDisplayTranslated() }}
                  @if($product->isTool())
                      <span class="tooltiptext">kr/{{ $product->getPriceDisplayTranslated(true) }}</span>
                  @endif
                </small>
              </div>
            </div>
          @endif
        @endif
      </div>
      @if(\App\Helpers\Helper::authUser())
        <button
          type="button"
          data-product-primary-id="{{ $product->primary_id }}"
          class="button is-transparent is-icon-small heart"
        >
          @if(!\App\Helpers\Helper::withoutClient())
            @if(!$product->isFavorite)
              <svg class="@if($product->isFavorite) is-active @endif" data-product-primary-id="{{ $product->primary_id }}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#4C6671" aria-hidden="true">
                <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-.383-.218 25.18 25.18 0 01-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0112 5.052 5.5 5.5 0 0116.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 01-4.244 3.17 15.247 15.247 0 01-.383.219l-.022.012-.007.004-.003.001a.752.752 0 01-.704 0l-.003-.001z"/>
              </svg>
            @else
              <svg class="is-active" data-product-primary-id="{{ $product->primary_id }}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#4C6671" aria-hidden="true">
                <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-.383-.218 25.18 25.18 0 01-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0112 5.052 5.5 5.5 0 0116.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 01-4.244 3.17 15.247 15.247 0 01-.383.219l-.022.012-.007.004-.003.001a.752.752 0 01-.704 0l-.003-.001z"/>
              </svg>
            @endif
          @endif
        </button>
      @endif
    </div>
    @if(\App\Helpers\Helper::authUser())
      <div class="product-item-bottom-buttons">
        @if($product->isPackage())
          <form
            class="add-product-to-cart-form quantity-controls d-flex align-items-center flex-md-column mt-2 quantity-controls-product-item"
            action="{{ route(locale(). '.cart.add-package') }}"
          >
            @php
              $countElement = 0;
            @endphp
            @foreach($product->elementItems as $type => $elements)
              @foreach($elements as $element)
                <input type="hidden" name="package[{{ $countElement  }}][id]" value="{{ $element->id }}">
                <input type="hidden" name="package[{{ $countElement  }}][article_number]"
                       value="{{ $element->article_number }}">
                <input type="hidden" name="package[{{ $countElement  }}][primary_id]"
                       value="{{ $element->primary_id }}">
                <input type="hidden" name="package[{{ $countElement  }}][price]" value="{{ $element->price }}">
                <input type="hidden" name="package[{{ $countElement  }}][cost_price]"
                       value="{{ $element->cost_price }}">
                <input type="hidden" name="package[{{ $countElement  }}][name]" value="{{ $element->name }}">
                @if (!$product->elementItems->show_only_user_price)
                  <input type="hidden" name="package[{{ $countElement  }}][discount]"
                         value="{{ $element->getDiscount() }}">
                @endif
                <input type="hidden" name="package[{{ $countElement  }}][quantity_per_package]"
                       value="{{ $element->quantity_per_package }}">
                <input type="hidden" name="package[{{ $countElement  }}][sell_as]" value="{{ $element->sell_as }}">
                <input type="hidden" name="package[{{ $countElement  }}][unit]" value="{{ $element->unit }}">
                <input type="hidden" name="package[{{ $countElement  }}][amount]" value="{{ $element->amount }}">
                @php
                  $countElement++;
                @endphp
              @endforeach
            @endforeach
            <div class="d-flex align-items-center">
              <button type="button" class="sub button-default"><i class="far fa-minus"></i></button>
              <input
                class="qty-input form-input-default mx-1"
                name="qty"
                type="number"
                min="{{ $product->sell_as_locked ? $product->quantity_per_package : 1 }}"
                value="{{ $product->sell_as ? 1 : $product->quantity_per_package }}"
                data-step="{{ $product->sell_as ? 1 : $product->quantity_per_package }}"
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
                  @include('partials.price', [
                    'product' => $product,
                  ])
                  kr<small class="tooltip">
                        /{{ $product->getUnitDisplayTranslated() }}
                        @if($product->isTool())
                            <span class="tooltiptext">kr/{{ $product->getUnitDisplayTranslated(true) }}</span>
                        @endif
                    </small>
                </strong>
              </button>
            @endif
          </form>
        @else
          <form action="{{ route(locale(). '.cart.add-product') }}"
                class="add-product-to-cart-form quantity-controls d-flex align-items-center flex-md-column mt-2 quantity-controls-product-item">
            <input type="hidden" name="id" value="{{ $product->id }}">
            <input type="hidden" name="article_number" value="{{ $product->article_number }}">
            <input type="hidden" name="primary_id" value="{{ $product->primary_id }}">
            <input type="hidden" name="name" value="{{ $product->name }}">
            <input type="hidden" name="quantity_per_package" value="{{ $product->quantity_per_package }}">
            <input type="hidden" name="sell_as" value="{{ $product->sell_as }}">
            <input type="hidden" name="unit" value="{{ $product->unit }}">
            <input type="hidden" name="cost_price" value="{{ $product->cost_price }}">
            @if ($product->show_only_user_price)
              <input type="hidden" name="price" value="{{ $product->belstroj_price }}">
              <input type="hidden" name="discount" value="0">
            @else
              <input type="hidden" name="price" value="{{ $product->price }}">
              <input type="hidden" name="discount" value="{{ $product->getDiscount() }}">
            @endif
            <div class="d-flex align-items-center">
              <button type="button" class="sub button-default"><i class="far fa-minus"></i></button>
              <input
                class="form-input-default qty-input mx-1"
                name="qty"
                type="number"
                min="{{ $product->sell_as_locked ? $product->quantity_per_package : 1 }}"
                value="{{ $product->sell_as ? 1 : $product->quantity_per_package }}"
                data-step="{{ $product->sell_as ? 1 : $product->quantity_per_package }}"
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
                  @if ($product->show_only_user_price && $product->belstroj_price !== null)
                    @money($product->belstroj_price)
                  @else
                    @money($product->user_price)
                  @endif kr<small class="tooltip">
                          /{{ $product->getUnitDisplayTranslated() }}
                          @if($product->isTool())
                              <span class="tooltiptext">kr/{{ $product->getUnitDisplayTranslated(true) }}</span>
                          @endif
                      </small>
                </strong>
              </button>
            @endif
          </form>
        @endif
      </div>
    @endif
  </div>
@endif
