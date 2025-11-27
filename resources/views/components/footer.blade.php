<footer class="main-footer footer">
  <div class="wrapper">
    <div class="row">
      <div class="col-sm-6 d-none d-md-flex col-md-4 col-lg-2">
        <ul class="footer-nav">
          <li>
            <a href="{{ route(locale(). '.shop-index') }}">
              {{ __('navbar.home') }}
            </a>
          </li>
          <li>
            <a href="{{ route(locale() . '.shop-category', ['slug' => 'tool']) }}">
              {{ __('navbar.boxes.category-1') }}
            </a>
          </li>
          <li>
            <a href="{{ route(locale() . '.shop-category', ['slug' => 'material']) }}">
              {{ __('navbar.material') }}
            </a>
          </li>
          @if(\App\Helpers\Helper::authUser() && !\App\Helpers\Helper::withoutClient())
          <li>
            <a href="{{ route(locale(). '.customer-objects') }}">
              {{ __('navbar.objects') }}
            </a>
          </li>
          @endif
        </ul>
      </div>
      @if(\App\Helpers\Helper::authUser())
        <div class="col-sm-6 d-none d-md-flex col-md-4 col-lg-2">
          <ul class="footer-nav">
            @if(\App\Helpers\Helper::authUser() && !\App\Helpers\Helper::withoutClient())
              <li><a href="{{ route(locale() . '.customer-contacts') }}">{{ __('navbar.customer.contacts') }}</a></li>
              <li><a href="{{ route(locale() . '.order.list') }}">{{ __('navbar.orders') }}</a></li>
              <li><a href="{{ route(locale() . '.statistic') }}">{{ __('navbar.statistic') }}</a></li>
              <li><a href="{{ route(locale() . '.menu-economy-index') }}">{{ __('economy.economy') }}</a></li>
            @endif
          </ul>
        </div>
      @endif
      @if(\App\Helpers\Helper::authUser())
      <div class="col-sm-6 d-none d-md-flex col-md-4 col-lg-2">
        <ul class="footer-nav">
          @if(\App\Helpers\Helper::authUser())
            <li><a href="{{ route(locale() . '.profile-show') }}">{{ __('navbar.profile') }}</a></li>
          @endif
          @if(\App\Helpers\Helper::authUser() && !\App\Helpers\Helper::withoutClient())
            <li>
              <a
                href="{{ route(locale() . '.wishlist') }}"
              >{{ __('navbar.wishlist') }}</a></li>
            <li><a href="{{ route(locale() . '.checkout.index') }}">{{ __('navbar.cart') }}</a></li>
          @endif
        </ul>
      </div>
      @endif
      <div class="col-sm-6 d-none d-md-flex col-md-4 col-lg-2">
        <ul class="footer-nav">
          <li><a target="_blank" href="https://cotsverige.se/om-oss/">{{ __('navbar.about-us') }}</a></li>
          <li><a target="_blank" href="https://cotsverige.se/kontakta-oss/">{{ __('navbar.contact-us') }}</a></li>
          <li>
            <a href="https://cotsverige.se/vara-hyresvillkor/" target="_blank">
              {{ __('navbar.terms_and_conditions') }}
            </a>
          </li>
        </ul>
      </div>
      <div class="col-sm-12 col-md-12 <?php echo !\App\Helpers\Helper::authUser() ? 'col-lg-6' : 'col-lg-4'; ?>">
        <div class="pb-2 fz-small footer-description">
          {{ __('base.footer_info') }}
        </div>
        <div class="footer-copyright">COT Sverige AB {{ Date('Y') }}</div>
      </div>
    </div>
  </div>
</footer>
