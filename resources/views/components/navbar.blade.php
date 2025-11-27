<nav data-is-auth="{{ (\App\Helpers\Helper::authUser()) }}" class="nav">
  <div class="wrapper">
    <div class="row">
      <div class="col-12 overlay-stellarnav">
        <div class="overlay-stellarnav-block stellarnav-close"></div>
        <div @class(['stellarnav', 'mobile-view' => $isMobileView ?? false])>
          <ul id="nav-items">
            <li @class(['nav-item', 'd-md-none' => !($isMobileView ?? false), 'pt-3', 'nav-item-current' => Str::contains(request()->route()->getName(), locale() . '.shop-index')]) >
              <a href="{{ route(locale(). '.shop-index') }}">
                {{ __('navbar.home') }}
              </a>
            </li>
            @if(!isset($oofNavBar) || (isset($oofNavBar) && $oofNavBar === false))
              @if($customerId && !empty($customers))
                <li class="d-none nav-item">
                  <a href="javascript:void(0)">
                    {{ __('navbar.customer.customer') }}
                    {{ $customers->find($customerId)->name ?? ''  }}
                  </a>
                  <ul>
                    @foreach($customers as $customer)
                      <li>
                        <a href="{{ route(locale() . '.seller.set-customer', $customer->id) }}">{{ $customer->name }}</a>
                      </li>
                    @endforeach
                  </ul>
                </li>
              @endif
            @if (!\App\Helpers\Helper::isBuyerUser())
              @foreach($categories as $type => $elements)
                @if ($type == 'clothes' || $type == 'transfers')
                  @continue
                @endif
                <li class="drop-right nav-item-parent nav-item">
                  <a href="javascript:void(0)">{{ __('navbar.'.$type) }}</a>
                  <ul>
                    @foreach(sortCollectionByName($elements) as $element)
                      <li>
                        <a href="{{ route(locale().'.shop-category', $element->getUriParameters()) }}">
                          {{ $element->name }}
                        </a>
                        @if($element->childrenRecursive->count())
                          <ul>
                            @foreach(sortCollectionByName($element->childrenRecursive) as $children)
                              <li>
                                <a href="{{ route(locale().'.shop-category', $children->getUriParameters()) }}">
                                  {{ $children->translate_name }}
                                </a>
                                @if($children->childrenRecursive->count())
                                  <ul>
                                    @foreach(sortCollectionByName($children->childrenRecursive) as $child)
                                      <li>
                                        <a href="{{ route(locale().'.shop-category', $child->getUriParameters()) }}">
                                          {{ $child->translate_name }}
                                        </a>
                                      </li>
                                    @endforeach
                                  </ul>
                                @endif
                              </li>
                            @endforeach
                          </ul>
                        @endif
                      </li>
                    @endforeach
                  </ul>
                </li>
              @endforeach
            @endif
              @php
              @endphp
              @if(!empty($categories['clothes']) && \App\Helpers\Helper::authUser() && (\App\Helpers\Helper::isSeller() || (isset(session('user')->customer_id) && in_array(session('user')->customer_id, ['487', '518', '119']))))
                <li class="drop-right nav-item-parent nav-item has-sub">
                  <a href="javascript:void(0)">{{ __('navbar.clothes') }}</a>
                  <ul>
                    @foreach(sortCollectionByName($categories['clothes']) as $element)
                      <li>
                        <a href="{{ route(locale().'.shop-category', $element->getUriParameters()) }}">
                          {{ $element->name }}
                        </a>
                        @if($element->childrenRecursive->count())
                          <ul>
                            @foreach(sortCollectionByName($element->childrenRecursive) as $children)
                              <li>
                                <a href="{{ route(locale().'.shop-category', $children->getUriParameters()) }}">
                                  {{ $children->translate_name }}
                                </a>
                                @if($children->childrenRecursive->count())
                                  <ul>
                                    @foreach(sortCollectionByName($children->childrenRecursive) as $child)
                                      <li>
                                        <a
                                          href="{{ route(locale().'.shop-category', $child->getUriParameters()) }}">
                                          {{ $child->translate_name }}
                                        </a>
                                      </li>
                                    @endforeach
                                  </ul>
                                @endif
                              </li>
                            @endforeach
                          </ul>
                        @endif
                      </li>
                    @endforeach
                    @if(\App\Helpers\Helper::authUser() && !\App\Helpers\Helper::withoutClient() && isset($categories['transfers']))
                    <li>
                      @foreach(sortCollectionByName($categories['transfers']) as $element)
                        <a href="{{ route(locale().'.shop-category', $element->getUriParameters()) }}">{{ __('navbar.transfers') }}</a>
                      @endforeach
                    </li>
                    @endif
                  </ul>
                </li>
              @endif
              @if(\App\Helpers\Helper::authUser() && !\App\Helpers\Helper::withoutClient())
                @if (!\App\Helpers\Helper::isBuyerUser())
                  <li @class(['nav-item', 'nav-item-current' => Str::contains(request()->route()->getName(), locale() . '.customer-objects')]) >
                  <a href="{{ route(locale() . '.customer-objects') }}">{{ __('navbar.objects') }}</a>
                  </li>
                  <li @class(['nav-item', 'nav-item-current' => Str::contains(request()->route()->getName(), locale(). '.contacts')])>
                  <a href="{{ route(locale() . '.contacts') }}">{{ __('navbar.customer.contacts') }}</a>
                  </li>
                @endif
                <li @class(['nav-item', 'nav-item-current' => Str::contains(request()->route()->getName(), locale(). '.order.')])>
                <a href="{{ route(locale() . '.order.list') }}">{{ __('navbar.orders') }}</a>
                </li>
                @if (!\App\Helpers\Helper::isBuyerUser())
                  <li @class(['nav-item', 'nav-item-current' => Str::contains(request()->route()->getName(), locale() . '.statistic')])>
                  <a href="{{ route(locale() . '.statistic') }}">{{ __('navbar.statistic') }}</a>
                  </li>
                  <li @class(['nav-item', 'nav-item-current' => Str::contains(request()->route()->getName(), locale(). '.menu-economy-index')])>
                  <a href="{{ route(locale() . '.menu-economy-index') }}">{{ __('economy.economy') }}</a>
                  </li>
                  <li @class(['nav-item', 'd-md-none' => !($isMobileView ?? false), 'nav-item-current' => Str::contains(request()->route()->getName(), locale(). '.wishlist')])>
                  <a
                    href="{{ route(locale() . '.wishlist') }}"
                  >{{ __('navbar.wishlist') }}</a>
                  </li>
                @endif
              @endif

              @if(\App\Helpers\Helper::isSeller())
                {{--                <li class="nav-item"><a href="{{ route(locale() . '.call-list') }}">CRM</a></li>--}}
                <li @class(['nav-item', 'nav-item-parent', 'nav-item-current' => Str::contains(request()->route()->getName(), locale(). '.crm-dashboard')])>
                <a href="javascript:void(0)">CRM</a>
                <ul class="nav-item-tablet">
                  <li>
                    <a href="{{route(locale() . '.crm-dashboard')}}" id="dashboard" style="color: #4c6772">{{__('crm.dashboard')}}</a>
                  </li>
                  <li>
                    <a href="{{route(locale() . '.call-list')}}" id="call-list" style="color: #4c6772">{{__('crm.call-list')}}</a>
                  </li>
                  <li>
                    <a href="{{route(locale() . '.in-progress')}}" id="in_progress" style="color: #4c6772">{{__('crm.in_progress')}}</a>
                  </li>
                  <li>
                    <a href="{{route(locale() . '.in-customer')}}" id="in_customer" style="color: #4c6772">{{__('crm.customer')}}</a>
                  </li>
                  <li>
                    <a href="{{route(locale() . '.stats.sellers')}}" id="sellers" style="color: #4c6772">{{__('navbar.sellersStats')}}</a>
                  </li>
                  <li>
                    <a href="{{ route(locale().'.todo-index')}}" id="in_todo" style="color: #4c6772">{{__('crm.calendar_title')}}</a>
                  </li>
                  <li>
                    <a href="{{route(locale() . '.folders')}}" id="in_folders" style="color: #4c6772">{{__('crm.documents_title')}}</a>
                  </li>
                  <li>
                    <a href="{{route(locale() . '.index-settings')}}" id="in_settings" style="color: #4c6772">{{__('crm.settings_title')}}</a>
                  </li>
                </ul>
                </li>
              @endif
              @if(\App\Helpers\Helper::isSeller())
                <li @class(['nav-item', 'nav-item-parent', 'nav-item-current' => Str::contains(request()->route()->getName(), locale(). '.stats.stock')])>
                <a href="javascript:void(0)">{{ __('navbar.stock') }}</a>
                <ul style="right: 0">
                  <li>
                    <a href="{{route(locale() . '.driver-order.index')}}" style="color: #4c6772">{{__('navbar.driver_order')}}</a>
                  </li>
                  <li>
                    <a href="{{route(locale() . '.stats.stock')}}" style="color: #4c6772">{{__('navbar.liveStats')}}</a>
                  </li>
                </ul>
                </li>
              @endif
            @endif
            <div @class(['footer-mobile-nav', 'd-md-none' => !($isMobileView ?? false)])>
              <li class="p-4">
                <div class="dropdown-languages-mobile d-inline-block">
                  <button class="button is-faint-weak is-small" type="button">
                    <img src="" alt="">
                    <span></span>
                  </button>
                  <div class="dropdown-languages-list-mobile d-none"></div>
                  <ul class="d-none">
                    @foreach($languages as $key => $language)
                      <li data-href="{{ $language }}" data-flag="{{ asset("assets/images/icons/languages/{$key}.svg") }}" data-locale="{{ $key }}">
                      </li>
                    @endforeach
                  </ul>
                </div>
              </li>
              @if(\App\Helpers\Helper::authUser())
                <li @class(['nav-item', 'p-4', 'd-md-none' => !($isMobileView ?? false)]) onclick="removeChangedPrices(); localStorage.removeItem('currentUser'); localStorage.removeItem('checkout_info')">
                  <a class="p-0" href="{{ route(locale() . '.auth-logout') }}">{{ __('navbar.logout') }}</a>
                </li>
              @endif
            </div>
          </ul>
        </div>
      </div>
    </div>
  </div>
</nav>

@if (Str::contains(Request::url(), 'crm'))
  <div class="sub-nav d-none d-md-block" style="background: #F8FFFB;" data-current-user="{{ json_encode(\CurrentSeller::user()) }}">
    <div class="wrapper d-flex justify-content-between crm-navbar">
      <div class="d-flex ml-2 flex-wrap">
        <div @class(['sub-nav-item', 'sub-nav-item-current' => Str::contains(request()->route()->getName(), locale(). '.crm-dashboard')])>
          <a href="{{route(locale() . '.crm-dashboard')}}" id="dashboard" style="color: #4c6772">{{__('crm.dashboard')}}</a>
        </div>
        <div @class(['sub-nav-item', 'sub-nav-item-current' => Str::contains(request()->route()->getName(), locale(). '.call-list')])>
          <a href="{{route(locale() . '.call-list')}}" id="call-list" style="color: #4c6772">{{__('crm.call-list')}}</a>
        </div>
        <div @class(['sub-nav-item', 'sub-nav-item-current' => Str::contains(request()->route()->getName(), locale(). '.in-progress')])>
          <a href="{{route(locale() . '.in-progress')}}" id="in_progress" style="color: #4c6772">{{__('crm.in_progress')}}</a>
        </div>
        <div @class(['sub-nav-item', 'sub-nav-item-current' => Str::contains(request()->route()->getName(), locale(). '.in-customer')])>
          <a href="{{route(locale() . '.in-customer')}}" id="in_customer" style="color: #4c6772">{{__('crm.customer')}}</a>
        </div>
          <div @class(['sub-nav-item', 'sub-nav-item-current' => Str::contains(request()->route()->getName(), locale(). '.stats.sellers')])>
        <a href="{{route(locale() . '.stats.sellers')}}" id="in_seller" style="color: #4c6772">{{__('navbar.sellersStats')}}</a>
          </div>
        <div @class(['sub-nav-item', 'sub-nav-item-current' => Str::contains(request()->route()->getName(), locale(). '.todo-index')])>
          <a href="{{route(locale() . '.todo-index')}}" id="in_todo" style="color: #4c6772">{{__('crm.calendar_title')}}</a>
        </div>
        <div @class(['sub-nav-item', 'sub-nav-item-current' => Str::contains(request()->route()->getName(), locale(). '.folders')])>
          <a href="{{route(locale() . '.folders')}}" id="in_folders" style="color: #4c6772">{{__('crm.documents_title')}}</a>
        </div>
        <div @class(['sub-nav-item', 'sub-nav-item-current' => Str::contains(request()->route()->getName(), locale(). '.index-settings')])>
          <a href="{{route(locale() . '.index-settings')}}" id="in_settings" style="color: #4c6772">{{__('crm.settings_title')}}</a>
        </div>
      </div>
    </div>
  </div>
@endif
