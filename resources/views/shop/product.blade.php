@extends('layouts.app')

@if (!empty($product->images[0]))
  @section('ogImage', $product->images[0]->url)
@endif

@section('content')
  <div class="row wrapper d-block d-sm-none">
    @include('components.breadcrumbs')
  </div>
  <div class="wrapper" id="product-view">
    {{--
    <pre>user_price: {{ $product->user_price }}</pre>
    <pre>discount: {{ $product->discount }}</pre>
    <pre>stock: {{ $product->getStock() }}</pre>
    <pre>stockOnLager: {{ $stockOnLager }}</pre>
    <pre>isSeller: {{ \App\Helpers\Helper::isSeller() }}</pre>
    <pre>show_only_user_price: {{ $product->show_only_user_price }}</pre>
    <pre>{{ $product->elementItems }}</pre>
    @dump($product)
    --}}

    <div class="row align-items-lg-start" x-data="page" @resize.window.debounce.200ms="calcRelatedSidebarMaxHeight">
      <div
        class="{{ empty($relatedProducts) ? 'col-12' : 'col-lg-9 col-xl-10' }}"
        x-ref="productView"
      >
        <div class="box">
          <div class="row">
            <div class="col-12 mb-3 d-none d-sm-block">
              @include('components.breadcrumbs')
            </div>

            {{-- Vue mount point --}}
            <div
              id="product-details"
              class="col-12"
              style="margin-top: -15px;"
              data-product-name="{{ $product -> name }}"
              data-auth-user="{{ \App\Helpers\Helper::authUser() }}"
              data-without-client="{{ \App\Helpers\Helper::withoutClient() }}"
              data-is-seller="{{ \App\Helpers\Helper::isSeller() }}"
              data-is-favorite="{{ $isFavorite }}"

              data-is-package="{{ $product->isPackage() }}"
              data-only-user-price="{{ \App\Helpers\Helper::showOnlyUserPrice() }}"
              data-price-translated="{{ $product->getPriceDisplayTranslated() }}"
              data-price-translated-full="{{ $product->getPriceDisplayTranslated(true) }}"
              data-user-price="{{ $product->user_price }}"
              data-discount="{{ $product->getDiscount() }}"
              data-amount="{{ $product->amount }}"
              data-stock="{{ $product->getStock() }}"
              data-elements="{{ $product->elementItems }}"

              data-url="{{ route(locale(). '.cart.add-product') }}"
            >

            {{-- This block will be removed after Vue instance is created --}}
            {{--
            <!--
            <div class="col-12 mb-2 d-flex flex-column align-items-start flex-md-row justify-content-md-between align-items-md-start">
              <h1 class="product-title m-0">{{ $product->name }}</h1>
              @if(\App\Helpers\Helper::authUser() && !\App\Helpers\Helper::withoutClient())
                <div class="product-item-buttons">
                  <button
                    type="button"
                    class="button is-transparent fz-extra-large heart text-right p-2"
                    style="right: 0"
                    data-product-primary-id="{{ $product->primary_id }}"
                  >
                    <svg class="@if($isFavorite) is-active @endif" data-product-primary-id="{{ $product->primary_id }}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#4C6671" aria-hidden="true">
                      <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-.383-.218 25.18 25.18 0 01-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0112 5.052 5.5 5.5 0 0116.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 01-4.244 3.17 15.247 15.247 0 01-.383.219l-.022.012-.007.004-.003.001a.752.752 0 01-.704 0l-.003-.001z"/>
                    </svg>
                  </button>
                </div>
              @endif
            </div>

            <div class="col-md-4 col-lg-5">
              <div class="fotorama" data-nav="thumbs" data-width="100%">
                @forelse ($product->images as $image)
                  <a href="{{ $image->url }}"><img src="{{ $image->url }}" alt="{{ e($product->name) }}"></a>
                @empty
                  <a href="{{ asset('assets/images/default-product-img.png') }}">
                    <img src="{{ asset('assets/images/default-product-img.png') }}" alt="{{ e($product->name) }}">
                  </a>
                @endforelse
              </div>
            </div>

            <div class="col-md-8 col-lg-7">
              <div class="mt-3 mt-md-1">
                <span class="text-color-secondary-60">Art. no:</span>
                <strong>{{ $product->article_number }}</strong>
              </div>
              <div class="mt-3 mt-md-4">
                <div class='description_to_hide'>
                  <h4 class="text-color-secondary">{{ __('product.description') }}:</h4>
                  <p class="text-color-secondary-60">
                    @if ($product->description)
                      {!! nl2br(e($product->description)) !!}
                    @else
                    {{ __('product.empty_description') }}
                    @endif
                  </p>
                </div>

                @if(\App\Helpers\Helper::authUser())
                  @if($product->isPackage())
                    <div class="d-flex justify-content-between">
                    @foreach($product->elementItems as $type => $elements)
                      <div class="mt-4"> {{ __("product.{$type}_price") }}:
                        @if ($elements->sum(function ($pr) { return $pr->getDiscount(); }) != 0 && !\App\Helpers\Helper::showOnlyUserPrice())
                          <div class="d-flex align-items-center">
                            <strong class="text-color-faint-strong fw-medium td-through">@money($elements->sum(function($pr) { return $pr->price * $pr->amount; })) kr</strong>
                            <span class="label is-secondary is-filled ml-2">
                              -{{ 100 - round(100*$elements->sum(function($pr) { return $pr->user_price * $pr->amount; }) / $elements->sum(function($pr) { return $pr->price * $pr->amount; }), 2) }}%
                            </span>
                          </div>
                        @endif
                        <h3 class="m-0 lh-1 mt-3">
                          @money($elements->sum(function($pr) { return $pr->user_price * $pr->amount; }))

                          <small class="fz-small tooltip">
                            kr/{{ $elements->first()->getPriceDisplayTranslated() }}
                            @if($elements->first()->isTool())
                              <span class="tooltiptext">kr/{{ $elements->first()->getPriceDisplayTranslated(true) }}</span>
                            @endif
                          </small>
                        </h3>
                      </div>
                    @endforeach
                    </div>

                    <form
                      class="d-flex mt-4 flex-column flex-sm-row align-items-sm-center add-product-to-cart-form"
                      action="{{ route(locale(). '.cart.add-package') }}"
                    >
                      @php
                      $countElement = 0;
                      @endphp
                      @foreach($product->elementItems as $type => $elements)
                        @foreach($elements as $element)
                          <input type="hidden" name="package[{{ $countElement  }}][id]" value="{{ $element->id }}">
                          <input type="hidden" name="package[{{ $countElement  }}][article_number]" value="{{ $element->article_number }}">
                          <input type="hidden" name="package[{{ $countElement  }}][primary_id]" value="{{ $element->primary_id }}">
                          <input type="hidden" name="package[{{ $countElement  }}][price]" value="{{ $element->price }}">
                          <input type="hidden" name="package[{{ $countElement  }}][name]" value="{{ $element->name }}">
                          <input type="hidden" name="package[{{ $countElement  }}][cost_price]" value="{{ $element->cost_price }}">
                          @if(!\App\Helpers\Helper::showOnlyUserPrice())
                            <input type="hidden" name="package[{{ $countElement  }}][discount]" value="{{ $element->getDiscount() }}">
                          @endif
                          <input type="hidden" name="package[{{ $countElement  }}][quantity_per_package]" value="{{ $element->quantity_per_package }}">
                          <input type="hidden" name="package[{{ $countElement  }}][sell_as]" value="{{ $element->sell_as }}">
                          <input type="hidden" name="package[{{ $countElement  }}][unit]" value="{{ $element->unit }}">
                          <input type="hidden" name="package[{{ $countElement  }}][amount]" value="{{ $element->amount }}">
                          @php
                            $countElement++;
                          @endphp
                        @endforeach
                      @endforeach

                      <div class="d-flex align-items-center quantity-controls">
                        <button type="button" class="sub button-default"><i class="far fa-minus"></i></button>
                        <input
                          class="form-input-default qty-input mx-1"
                          name="qty"
                          type="number"
                          min="1"
                          value="{{ $product->sell_as ? 1 : $product->quantity_per_package }}"
                          data-step="{{ $product->sell_as ? 1 : $product->quantity_per_package }}"
                          aria-label="Count"
                          autocapitalize="off"
                          autocomplete="off"
                          autocorrect="off"
                          required
                          {{ $product->sell_as_locked ? 'readonly' : ''}}
                        >
                        <button type="button" class="add button-default"><i class="far fa-plus"></i></button>
                      </div>

                      @if (!\App\Helpers\Helper::withoutClient())
                        <button type="submit" class="button is-primary mt-4 mt-sm-0 ml-sm-4">{{ __('product.add_to_cart') }}</button>
                      @endif
                    </form>

                    <div class="mt-4">
                      @if (\App\Helpers\Helper::isSeller() &&  $stockOnLager)
                        <p>{{ __('product.stock') }} {{ $stockOnLager }} pc</p>
                      @endif
                    </div>

                  @else
                    <div class="mt-4">
                      @if($product->getDiscount() != 0 && $product->show_only_user_price !== true)
                        <div class="d-flex align-items-center">
                          <span class="text-color-faint-strong fw-medium td-through">@money($product->price) kr</span>
                          <span class="label is-secondary is-filled ml-2">-{{ $product->getDiscount() }}%</span>
                        </div>
                      @endif
                      <h3 class="m-0 lh-1 mt-3">
                        @include('partials.price', [
                            'product' => $product,
                        ])
                        <small class="fz-small tooltip">
                          kr/{{ $product->getPriceDisplayTranslated() }}
                          @if($product->isTool())
                            <span class="tooltiptext">kr/{{ $product->getPriceDisplayTranslated(true) }}</span>
                          @endif
                        </small>
                      </h3>
                    </div>

                    <form
                      class="d-flex mt-4 flex-column flex-sm-row align-items-sm-center add-product-to-cart-form"
                      action="{{ route(locale(). '.cart.add-product') }}"
                    >
                      <input type="hidden" name="id" value="{{ $product->id }}">
                      <input type="hidden" name="article_number" value="{{ $product->article_number }}">
                      <input type="hidden" name="primary_id" value="{{ $product->primary_id }}">
                      <input type="hidden" name="name" value="{{ $product->name }}">
                      <input type="hidden" name="quantity_per_package" value="{{ $product->quantity_per_package }}">
                      <input type="hidden" name="sell_as" value="{{ $product->sell_as }}">
                      <input type="hidden" name="unit" value="{{ $product->unit }}">
                      <input type="hidden" name="cost_price" value="{{ $product->cost_price }}">
                      @if ($product->show_only_user_price  && $product->belstroj_price !== null)
                        <input type="hidden" name="price" value="{{ $product->belstroj_price }}">
                        <input type="hidden" name="discount" value="0">
                      @else
                        <input type="hidden" name="price" value="{{ $product->price }}">
                        <input type="hidden" name="discount" value="{{ $product->getDiscount() }}">
                      @endif
                      <div class="d-flex align-items-center quantity-controls">
                        <button type="button" class="sub button-default">-</button>
                        <input
                          class="form-input-default qty-input mx-1"
                          name="qty"
                          type="number"
                          min="1"
                          value="{{ $product->sell_as ? 1 : $product->quantity_per_package }}"
                          data-step="{{ $product->sell_as ? 1 : $product->quantity_per_package }}"
                          aria-label="Count"
                          {{ $product->sell_as_locked ? 'readonly' : ''}}
                          required
                        >
                        <button type="button" class="add button-default">+</button>
                      </div>
                      @if (!\App\Helpers\Helper::withoutClient())
                        <button type="submit" class="button is-primary mt-4 mt-sm-0 ml-sm-4">{{ __('product.add_to_cart') }}</button>
                      @endif
                    </form>
                    <div class="mt-1 text-color-secondary">
                      @if(\App\Helpers\Helper::isSeller() && !empty($stockOnLager))
                        <p>{{ __('product.stock') }} {{ $stockOnLager }} pc</p>
                      @endif
                    </div>
                  @endif
                @else
                  <div class="product-item-bottom-buttons-product-cart">
                    <input type="hidden" name="product_id" value="{{ $product->primary_id }}">
                    <input type="hidden" name="article_number" value="{{ $product->article_number }}">
                    <button
                      class="button is-primary is-small fz-small js-add-to-cart px-0 ml-2 ml-md-0 mt-md-2"
                      style="width: 100%"
                      data-micromodal-trigger="contact-with-company"
                      data-product-primary-id="@{{ primary_id }}"
                      data-article-number-id="@{{ article_number }}"
                    >{{__('product.un_auth_user.card_btn_show_price')}}</button>
                  </div>
                @endif
              </div>
            </div>
            -->
            --}}
            </div>

            @if($product->elementItems->isNotEmpty())

              @foreach($product->elementItems as $type => $elements)
                <div class="col-12 mt-5">
                  <h2 class='title-mobile'>{{ __('product.' . $type) }}</h2>
                  <div class="row">
                    <div class="col-12">
                      <table class="table mobile">
                        <tr>
                          <td class="px-0"></td>
                          <td class="px-0">Produkt</td>
                          @if(\App\Helpers\Helper::authUser())
                            <td class="px-0">Pris</td>
                          @endif
                          <td class="td-last px-0">
                            Antal
                          </td>
                        </tr>
                        @foreach($elements as $element)
                          <tr>
                            <td class="px-0"><img class='product-image-package' src="{{ $element->image }}" alt=""></td>
                            <td class="px-0 py-4">{{ $element->name }}</td>
                            @if(\App\Helpers\Helper::authUser())
                              <td class="px-0 py-4">@money($element->user_price * $element->amount)
                                <small class="fz-small tooltip">
                                  kr/{{ $element->getPriceDisplayTranslated() }}
                                  @if($element->isTool())
                                    <span class="tooltiptext">kr/{{ $element->getPriceDisplayTranslated(true) }}</span>
                                  @endif
                                </small>
                              </td>
                            @endif
                            <td class="td-last px-0 py-4">
                              {{ $element->amount }}
                            </td>
                          </tr>
                        @endforeach
                      </table>
                    </div>
                  </div>
                </div>
              @endforeach
            @endif

            {{--
            @if($product->productCategoryParameters->isNotEmpty())
              @php

                $params = $product->getParameters();
                $count = count($params);
                $paramsCols = $params->chunk(ceil($count / ($count > 1 ? 2 : 1)));

                $paramsFirst = $paramsCols->first();
                if ($count > 1) {
                    $paramsLast = $paramsCols->last();
                }
              @endphp
              <div class="col-12 mt-5">
                <h2 class='title-mobile'>{{ __('product.parameters') }}</h2>
                <div class="row">
                  <div class="col-lg-6">
                    @foreach($paramsFirst as $parameterValue)
                      <div class="param-row d-flex justify-content-between py-1 mb-3 flex-wrap">
                        <span class="fz-small text-color-secondary-60">{{ $parameterValue['name'] }}</span>
                        <strong class="fz-small">{{ $parameterValue['value'] }}</strong>
                      </div>
                    @endforeach
                  </div>
                  @if (isset($paramsLast))
                    <div class="col-lg-6">
                      @foreach($paramsLast as $parameterValue)
                        <div class="param-row d-flex justify-content-between py-1 mb-3 flex-wrap">
                          <span class="fz-small text-color-secondary-60">{{ $parameterValue['name'] }}</span>
                          <strong class="fz-small">{{ $parameterValue['value'] }}</strong>
                        </div>
                      @endforeach
                    </div>
                  @endif
                </div>
              </div>
            @endif
            --}}
            {{--
            @if($product->files->isNotEmpty())
              <div class="col-12 mt-5">
                <h2 class='title-mobile'>{{ __('product.files') }}</h2>
                <div class="row">
                  <div class="col-12">
                    <table class="table product-files">
                      @foreach($product->files as $file)
                        <tr>
                          <td class="px-0 col-10">{{ $file->name }}</td>
                          <td class="td-last px-0 col-2 text-right">
                            <a href="{{ route(locale() . '.download', $file->token) }}" target="_blank" download>
                              <img src="/assets/images/heroicons/outline/arrow-down-tray.svg" class="heroicon" alt="">
                              <span class="d-none d-md-inline-block">{{ __('product.download') }}</span>
                            </a>
                          </td>
                        </tr>
                      @endforeach
                    </table>
                  </div>
                </div>
              </div>
            @endif
            --}}
          </div>
        </div>
      </div>

      @if (!empty($relatedProducts))
        {{-- Related products sidebar --}}
        <div class="d-none d-lg-block col-lg-3 col-xl-2">
          <h5>{{ __('product.related-products') }}</h5>
          <div class="related-products-sidebar" :style="{ 'max-height': relatedSidebarMaxHeight + 'px' }">
            @foreach($relatedProducts as $product)
              @include('components.product-item', ['product' => $product])
            @endforeach
          </div>
        </div>
        {{-- END Related products sidebar --}}

        {{-- Related products carousel --}}
        <div class="col-12 d-lg-none mt-4">
          <h4>{{ __('product.related-products') }}</h4>
          <section class="splide pb-5" x-ref="relatedCarousel">
            <div class="splide__track">
              <ul class="splide__list">
                @foreach($relatedProducts ?? [] as $product)
                  <li class="splide__slide">
                    @include('components.product-item', ['product' => $product])
                  </li>
                @endforeach
              </ul>
            </div>
          </section>
        </div>
        {{-- END Related products carousel --}}
      @endif
    </div>
  </div>
  @include('shop.partials.si_pris_form')

  @if(\App\Helpers\Helper::authUser())
    <div id="wishlist-sidebar"></div>
  @endif
@endsection

@push('scripts')
  <script>
    /*
    const originalTitle = document.title;
    
    document.title = <?php echo json_encode($product -> name); ?>;

    window.addEventListener('beforeunload', function() {
      document.title = originalTitle;
    });
    */
    window.Alpine.data('page', function () {
      return {
        // Data
        relatedCarousel: null,
        relatedSidebarMaxHeight: 0,

        // Initial
        init: function () {
          this.calcRelatedSidebarMaxHeight();
          this.relatedCarousel = new Splide(this.$refs.relatedCarousel, {
            type: 'loop',
            arrows: false,
            autoplay: 600,
            dots: true,
            mediaQuery: 'min',
            breakpoints: {
              320: { perPage: 1 },
              567: { perPage: 2 },
              768: { perPage: 3 },
            }
          });
          this.relatedCarousel.mount();
        },
        calcRelatedSidebarMaxHeight: function () {
          this.relatedSidebarMaxHeight = this.$refs.productView.offsetHeight - 40;
        }
      };
    });
  </script>
  <script src="{{ mix('assets/js/pages/product.js') }}"></script>
@endpush
