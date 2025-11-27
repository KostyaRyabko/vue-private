@extends('layouts.app')

@section('content')
  <div class="wrapper">
    <div class="row">
      <div class="col-sm-12">
        @if(\App\Helpers\Helper::getUserFirstName())
          <h2 class="mb-0 text-center">{{__('crm.welcome')}} {{ \App\Helpers\Helper::getUserFirstName()}}</h2>
        @endif
        @if(\App\Helpers\Helper::isBlocked())
          <h6 class="text-left customer-blocked-ws message is-critic text-center">{{ \App\Helpers\Helper::getBlockedText() }}</h6>
        @endif
      </div>
      <div class="col-sm-12 shop-messages-list">
        @foreach($shopMessages as $message)
          <div class="shop-message-item text-break" style="border-color: #{{ $message->color }}; background-color: #{{ $message->color }}AA;">
            {{ $message->name }}
          </div>
        @endforeach
      </div>
      <div class="col-lg-4 mt-3">
        <a href="{{ route(locale() . '.shop-category', ['slug' => 'tool']) }}" class="category-box">
          <div class="category-box-image category-box-image-1"></div>
          <div>
            <strong>{{ __('navbar.boxes.category-1') }}</strong>
            @include('includes.icons.arrow-long-right')
          </div>
        </a>
      </div>
      <div class="col-lg-4 mt-3">
        <a href="{{ route(locale().'.shop-category', ['slug' => getValueByKeyFromArray(28, $boxInfo)]) }}" class="category-box">
          <div class="category-box-image category-box-image-2"></div>
          <div>
            <strong>{{ __('navbar.boxes.category-2') }}</strong>
            @include('includes.icons.arrow-long-right')
          </div>
        </a>
      </div>
      <div class="col-lg-4 mt-3">
        <a href="{{ route(locale() . '.shop-category', ['slug' => getValueByKeyFromArray(145, $boxInfo)]) }}" class="category-box">
          <div class="category-box-image category-box-image-3"></div>
          <div>
            <strong>{{ __('navbar.boxes.category-3') }}</strong>
            @include('includes.icons.arrow-long-right')
          </div>
        </a>
      </div>
    </div>
    @if (!\App\Helpers\Helper::authUser())
      @include('includes.about-team')
    @endif
    @if (\App\Helpers\Helper::authUser() && !\App\Helpers\Helper::withoutClient())
      @if ($wishlistItems->isNotEmpty())
      <div class="row no-gutters mt-4" id="products">
        @foreach($wishlistItems as $product)
          <div class="col-sm-4 col-md-3 col-lg-2">
            @include('components.product-item', ['product' => $product])
          </div>
        @endforeach
        {{-- Example: show more --}}
        {{-- TODO: Show more favorite products --}}
        @php($favorites = [])
        @if (count($favorites) > 0)
          <div class="col-12 text-center my-2" x-data="{ collapsed: false }" >
            <button @click.prevent="collapsed = true" class="button is-primary" x-show="!collapsed">
              {{ __('navbar.show_more') }}
            </button>
            <div class="row no-gutters" x-show="collapsed" x-collapse>
              @foreach($favorites as $n)
                <div class="col-sm-4 col-md-3 col-lg-2">
                  {{ $n }}
                </div>
              @endforeach
            </div>
          </div>
        @endif
        {{-- END Example: show more --}}
      </div>
      <div class="row">
        <div class="col-12 mt-4 mt-lg-5">
          {{ $wishlistItems->links("pagination::bootstrap-4") }}
        </div>
      </div>
      @else
        <div class="row mt-4">
          <div class="col-12">
            <div class="message is-info text-center fz-extra-large p-2 p-sm-3 p-md-4 p-lg-5">
              {{ __('wishlist.list_is_empty') }}
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#ef6e6e" aria-hidden="true" style="width: 24px;">
                <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-.383-.218 25.18 25.18 0 01-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0112 5.052 5.5 5.5 0 0116.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 01-4.244 3.17 15.247 15.247 0 01-.383.219l-.022.012-.007.004-.003.001a.752.752 0 01-.704 0l-.003-.001z"/>
              </svg>
            </div>
          </div>
        </div>
      @endif
    @endif
  </div>

  @if(\App\Helpers\Helper::authUser())
    <div id="wishlist-sidebar"></div>
  @endif
@endsection
