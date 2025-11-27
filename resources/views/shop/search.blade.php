@extends('layouts.app')

@section('content')
    <div class="wrapper">
      <div class="row">
        @if($relatedCategories && $inventoryItems->isNotEmpty())
          <div class="col-sm-6 col-md-4 col-lg-3 sidebar-col">
            <div class="d-flex d-sm-none">
              <button class="button is-accent is-block is-small mr-1 px-0" type="button"
                      id="sidebar-toggle-filters">
                <img src="/assets/images/heroicons/outline/funnel.svg" class="heroicon" alt="">
                {{ __('sidebar.filters') }}
              </button>
            </div>
            <div class="sidebar mt-3 mt-sm-0">
            <form id="filter-form" class="sidebar" method="get" action="javascript:void(0)">
              <div id="sidebar-categories">
                <div class="box">
                  <h5 class="m-0">{{ __('product.categories') }}</h5>
                </div>
                <div class="box sidebar-categories">
                  @foreach($relatedCategories as $category)
                    <div class="form-field mb-0">
                      <input type="hidden" name="fc[{{ $category->id }}][category_id]" value="{{ $category->id }}">
                      <input class="form-selector form-checkbox-search-page" id="filter-checkbox-{{ $category->id }}"
                            type="checkbox"
                            name="fc[{{$category->id}}][param_value]"
                            value="{{ $category->id }}"
                            @isset($category->checked) checked @endisset>
                      <label class="form-label filter--label-checkbox mb-2" for="filter-checkbox-{{ $category->id }}">
                        <span>{{ $category->name }}</span>
                      </label>
                    </div>
                  @endforeach
                </div>
              </div>
              <div id="sidebar-filters">
                {{-- <form id="filter-form" method="get" action="javascript:void(0)"> --}}
                  @csrf
                  <input type="hidden" value="{{ route(locale().'.filtered-products') }}"
                        data-search-ajax-route disabled>
                  <input type="hidden" name="search" value="{{ old('search') ?? '' }} ">

                  @if($dataForLeftSide->hasFilterFields())
                    <div class="box">
                      <h5 class="m-0">{{ __('sidebar.filters') }}</h5>
                    </div>
                    {{-- INPUT FILTERS --}}
                    @foreach($dataForLeftSide->getFilterData()['input'] as $key => $filter)
                      <div class="box">
                        <div class="form-field">
                          <input type="hidden" name="filter[{{ $filter['param_id'] }}][param_id]"
                                value="{{ $filter['param_id'] }}">
                          <label for="filter-input-{{ $key }}">{{ $filter['label'] }}</label>
                          <input
                            type="text"
                            class="form-input is-small"
                            id="filter-input-{{ $key }}"
                            name="filter[{{ $filter['param_id'] }}][param_value]"
                            value="{{ request()->get('filter')[$filter['param_id']]['param_value'] ?? '' }}"
                          >
                        </div>
                      </div>
                    @endforeach
                    {{-- CHECKBOX FILTERS --}}
                    @foreach($dataForLeftSide->getFilterData()['list'] as $filter)
                      <div class="box">
                        <input type="hidden" name="filter[{{ $filter['param_id'] }}][param_id]"
                              value="{{ $filter['param_id'] }}">
                        <h6 class="fw-normal">{{ $filter['label'] }}</h6>
                        @foreach($filter['options'] as $key => $option)
                          <div class="form-field mb-0">
                            <input
                              class="form-selector"
                              id="filter-checkbox-{{ $key }}-{{ $filter['param_id'] }}"
                              type="checkbox"
                              name="filter[{{ $filter['param_id'] }}][{{ $key }}][param_value]"
                              value="{{ $option['label'] }}"
                              @if(isset(request()->get('filter')[$filter['param_id']][$key]['param_value']) && request()->get('filter')[$filter['param_id']][$key]['param_value'] == $option['label']) checked @endif
                            >
                            <label class="form-label filter--label-checkbox mb-2" for="filter-checkbox-{{ $key }}-{{ $filter['param_id'] }}">
                              <span>{{ $option['label'] }}</span>
                              <span>{{ $option['count'] }}</span>
                            </label>
                          </div>
                        @endforeach
                      </div>
                    @endforeach
                    {{-- RANGE FILTERS --}}
                    @foreach($dataForLeftSide->getFilterData()['number'] as $filter)
                      <div class="box">
                        <input type="hidden" name="filter[{{ $filter['param_id'] }}][param_id]"
                              value="{{ $filter['param_id'] }}">
                        <label>{{ $filter['label'] }}</label>
                        <input
                          type="hidden"
                          name="filter[{{ $filter['param_id'] }}][min]"
                          value="{{ request()->get('filter')[$filter['param_id']]['min'] ?? $filter['min'] }}"
                          data-filter-range="min"
                        />
                        <input
                          type="hidden"
                          name="filter[{{ $filter['param_id'] }}][max]"
                          value="{{ request()->get('filter')[$filter['param_id']]['max'] ?? $filter['max'] }}"
                          data-filter-range="max"
                        />
                        <input
                          class="js-range-filter"
                          data-min="{{ $filter['min'] }}"
                          data-max="{{ $filter['max'] }}"
                          data-from="{{ request()->get('filter')[$filter['param_id']]['min'] ?? $filter['min'] }}"
                          data-to="{{ request()->get('filter')[$filter['param_id']]['max'] ?? $filter['max'] }}"
                          aria-label="{{ $filter['label'] }}"
                        >
                      </div>
                    @endforeach
                  @endif
                {{-- </form> --}}
                <form action="{{ route(locale().'.search-products') }}" method="get">
                  <input type="hidden" name="search" value="{{ old('search') }}">
                  <div class="box">
                    <button type="submit" class="button is-faint is-block is-small">
                      {{ __('sidebar.reset') }}
                    </button>
                  </div>
                </form>
              </div>
            </form>
            </div>
          </div>
        @endif
        @if($inventoryItems->isNotEmpty())
          <div class="@if($relatedCategories) col-sm-6 col-md-8 col-lg-9 @else col-12 @endif">
            <div class="row">
              <div class="col-12">
                <div
                  class="box mb-4 mt-4 mt-sm-0 d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between">
                  @include('components.breadcrumbs')
                  <div class="form-field m-0" style="width: auto;">
                    <select name="sort" class="form-select" aria-label="Sort">
                      <option value='{"order":"name","dir":"asc"}'>{{ __('sort-element.sort_alphabetically_asc') }}</option>
                      <option value='{"order":"name","dir":"desc"}'>{{ __('sort-element.sort_alphabetically_desc') }}</option>
                      @if(\App\Helpers\Helper::authUser())
                        <option value='{"order":"price","dir":"asc"}'>{{ __('sort-element.lowest_price') }}</option>
                        <option value='{"order":"price","dir":"desc"}'>{{ __('sort-element.highest_price') }}</option>
                      @endif
                    </select>
                  </div>
                </div>
              </div>
            </div>
            <div class="row no-gutters is-loading" id="products">
              {{-- template for ajax --}}
              <div class="product-template" style="opacity: 0;">
                {% if is_package %}
                <div class="col-md-6 col-lg-4 col-xl-3">
                  <div class="product-item ">
                    <div>
                      <div onclick="location.href='{{ route(locale() . '.shop-product') }}/###ID###'">
                        <div class="product-item-preview">
                          <img src="" alt="@{{ name }}">
                        </div>
                        <div class="product-item-name">
                          <div class="product-item-link">@{{ name }}</div>
                          <div class="product-item-unit">
                            {% if quantity_per_package != 1 %}
                            <div class="text-sm-right text-color-base-strong">
                              <small>@{{ quantity_per_package }} {% if unit == 'fp' %} @{{ package_display }} {% else %} @{{ unit_display }}/@{{ package_display }} {% endif %}</small>
                            </div>
                            {% endif %}
                          </div>
                        </div>
                      </div>
                      {% if authUser %}
                      {% for k, package_price in package_prices %}

                      <div onclick="location.href='{{ route(locale() . '.shop-product') }}/###ID###'" class="product-item-prices d-none d-md-flex align-items-md-center justify-content-md-between">
                        {% if package_price.price != package_price.user_price %}
                        {% if show_only_user_price !== true %}
                        <div class="product-item-old-price">
                            <span class="price-in-product-item-old">
                              @{{ package_price.price }} kr
                            </span>
                        </div>
                        {% endif %}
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

                      {% if showFavorite %}
                      <button
                        type="button"
                        data-product-primary-id="@{{ primary_id }}"
                        class="button is-transparent is-icon-small heart"
                      >
                        {% if isFavorite %}
                        <svg class="is-active" data-product-primary-id="@{{ primary_id }}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#4C6671" aria-hidden="true">
                          <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-.383-.218 25.18 25.18 0 01-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0112 5.052 5.5 5.5 0 0116.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 01-4.244 3.17 15.247 15.247 0 01-.383.219l-.022.012-.007.004-.003.001a.752.752 0 01-.704 0l-.003-.001z"/>
                        </svg>
                        {% else %}
                        <svg data-product-primary-id="@{{ primary_id }}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#4C6671" aria-hidden="true">
                          <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-.383-.218 25.18 25.18 0 01-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0112 5.052 5.5 5.5 0 0116.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 01-4.244 3.17 15.247 15.247 0 01-.383.219l-.022.012-.007.004-.003.001a.752.752 0 01-.704 0l-.003-.001z"/>
                        </svg>
                        {% endif %}
                      </button>
                      {% endif %}
                      {% endif %}
                    </div>
                    {% if authUser %}
                    <div class="product-item-bottom-buttons">

                      <form action="{{ route(locale(). '.cart.add-package') }}" class="add-product-to-cart-form quantity-controls d-flex align-items-center flex-md-column mt-2 quantity-controls-product-item">
                        {% for element in elements %}
                        <input type="hidden" name="package[@{{ element.id }}}][id]" value="@{{ element.id }}">
                        <input type="hidden" name="package[@{{ element.id }}}][article_number]" value="@{{ element.article_number }}">
                        <input type="hidden" name="package[@{{ element.id }}}][primary_id]" value="@{{ element.primary_id }}">
                        <input type="hidden" name="package[@{{ element.id }}}][price]" value="@{{ element.price }}">
                        <input type="hidden" name="package[@{{ element.id }}}][cost_price]" value="@{{ element.cost_price }}">
                        <input type="hidden" name="package[@{{ element.id }}}][name]" value="@{{ element.name }}">
                        {% if show_only_user_price !== true %}
                        <input type="hidden" name="package[@{{ element.id }}}][discount]" value="@{{ element.discount }}">
                        {% endif %}
                        <input type="hidden" name="package[@{{ element.id }}}][quantity_per_package]" value="@{{ element.quantity_per_package }}">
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
                        <button type="submit" class="button is-primary is-small fz-small js-add-to-cart px-0 ml-2 ml-md-0 mt-md-2">
                          <i class="fal fa-cart-plus d-md-none"></i>
                          <span class="d-none d-md-inline">{{ __('product.add_to_cart') }}</span>
                          <strong class="d-md-none price-in-product-item-new">
                            @{{ user_price }} kr<small>/@{{ price_display }}</small>
                          </strong>
                        </button>
                        @endif
                      </form>
                    </div>
                    {% else %}
                    <div class="product-item-bottom-buttons">
                      <button
                        class="button is-primary is-small fz-small js-add-to-cart px-0 ml-2 ml-md-0 mt-md-2"
                        style="width: 100%"
                        data-micromodal-trigger="contact-with-company"
                        data-product-primary-id="@{{ primary_id }}"
                        data-article-number-id="@{{ article_number }}"
                      >{{__('product.un_auth_user.card_btn_show_price')}}</button>
                    </div>
                    {% endif %}
                  </div>
                </div>
                {% else %}
                <div class="col-md-6 col-lg-4 col-xl-3">
                  <div class="product-item ">
                    <div>
                      <div onclick="location.href='{{ route(locale() . '.shop-product') }}/###ID###'">
                        <div class="product-item-preview">
                          <img src="" alt="@{{ name }}">
                        </div>
                        <div class="product-item-name">
                          <div class="product-item-link">@{{ name }}</div>
                          <div class="product-item-unit">
                            {% if quantity_per_package != 1 %}
                            <div class="text-sm-right text-color-base-strong">
                              <small>@{{ quantity_per_package }} {% if unit == 'fp' %} @{{ package_display }} {% else %} @{{ unit_display }}/@{{ package_display }} {% endif %}</small>
                            </div>
                            {% endif %}
                          </div>
                        </div>
                      </div>
                      {% if authUser %}
                      <div onclick="location.href='{{ route(locale() . '.shop-product') }}/###ID###'" class="product-item-prices d-none d-md-flex align-items-md-center justify-content-md-between">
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
                          <strong class="text-color-success">@{{ user_price }}</strong>
                          <small class="tooltip">
                            kr/@{{ price_display }}
                            {% if is_tool %}
                            <span class="tooltiptext">kr/@{{ price_display_tooltip }}</span>
                            {% endif %}
                          </small>
                        </div>
                      </div>
                      {% if showFavorite %}
                      <button
                        type="button"
                        data-product-primary-id="@{{ primary_id }}"
                        class="button is-transparent is-icon-small heart"
                      >
                        {% if isFavorite %}
                        <svg class="is-active" data-product-primary-id="@{{ primary_id }}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#4C6671" aria-hidden="true">
                          <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-.383-.218 25.18 25.18 0 01-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0112 5.052 5.5 5.5 0 0116.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 01-4.244 3.17 15.247 15.247 0 01-.383.219l-.022.012-.007.004-.003.001a.752.752 0 01-.704 0l-.003-.001z"/>
                        </svg>
                        {% else %}
                        <svg data-product-primary-id="@{{ primary_id }}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#4C6671" aria-hidden="true">
                          <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-.383-.218 25.18 25.18 0 01-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0112 5.052 5.5 5.5 0 0116.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 01-4.244 3.17 15.247 15.247 0 01-.383.219l-.022.012-.007.004-.003.001a.752.752 0 01-.704 0l-.003-.001z"/>
                        </svg>
                        {% endif %}
                      </button>
                      {% endif %}
                      {% endif %}
                    </div>
                    {% if authUser %}
                    <div class="product-item-bottom-buttons">

                      <form action="{{ route(locale(). '.cart.add-product') }}" class="add-product-to-cart-form quantity-controls d-flex align-items-center flex-md-column mt-2 quantity-controls-product-item">
                        <input type="hidden" name="id" value="@{{ id }}">
                        <input type="hidden" name="article_number" value="@{{ article_number }}">
                        <input type="hidden" name="primary_id" value="@{{ primary_id }}">
                        <input type="hidden" name="price" value="@{{ price }}">
                        <input type="hidden" name="name" value="@{{ name }}">
                        <input type="hidden" name="discount" value="@{{ discount }}">
                        <input type="hidden" name="cost_price" value="@{{ cost_price }}">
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
                        <button type="submit" class="button is-primary is-small fz-small js-add-to-cart px-0 ml-2 ml-md-0 mt-md-2">
                          <i class="fal fa-cart-plus d-md-none"></i>
                          <span class="d-none d-md-inline">{{ __('product.add_to_cart') }}</span>
                          <strong class="d-md-none price-in-product-item-new">
                            @{{ user_price }} kr<small>/@{{ price_display }}</small>
                          </strong>
                        </button>
                        @endif
                      </form>
                    </div>
                    {% else %}
                    <div class="product-item-bottom-buttons">
                      <button
                        class="button is-primary is-small fz-small js-add-to-cart px-0 ml-2 ml-md-0 mt-md-2"
                        style="width: 100%"
                        data-micromodal-trigger="contact-with-company"
                        data-product-primary-id="@{{ primary_id }}"
                        data-article-number-id="@{{ article_number }}"
                      >{{__('product.un_auth_user.card_btn_show_price')}}</button>
                    </div>
                    {% endif %}
                  </div>
                </div>
                {% endif %}
              </div>
              {{-- / template for ajax --}}
            </div>
            <div class="row">
              <div class="col-12 mt-4 mt-lg-5" id="pagination"></div>
            </div>
          </div>
        @else
          <div class="col-12">
            <h2>{{ __('search.no_results') }}</h2>
          </div>
        @endif
      </div>
    </div>

    @if(\App\Helpers\Helper::authUser())
      <div id="wishlist-sidebar"></div>
    @endif

  @include('shop.partials.si_pris_form')
@endsection
