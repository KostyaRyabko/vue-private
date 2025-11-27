<input type="hidden" name="__lang['item_added_to_cart']" value="{{ __('product.item_added_to_cart') }}">
<input type="hidden" name="__lang['item_removed_from_cart']" value="{{ __('product.item_removed_from_cart') }}">
<input type="hidden" name="__lang['item_added_to_wishlist']" value="{{ __('product.item_added_to_wishlist') }}">
<input type="hidden" name="__lang['item_removed_from_wishlist']" value="{{ __('product.item_removed_from_wishlist') }}">
<input type="hidden" name="__lang['confirm']" value="{{ __('order.info.cancel_confirm') }}">
<input type="hidden" name="__lang['create_comment']" value="{{ __('customer.comment_created') }}">
<input type="hidden" name="__lang['functionality_in_development']" value="{{ __('wishlist.functionality_in_development') }}">

<script src="{{ mix('assets/js/vendors.js') }}"></script>
<script src="{{ mix('assets/js/main.dist.js') }}"></script>
@stack('scripts')
<script>window.Alpine.start();</script>
