<strong class="text-color-success">
  @if ($product->show_only_user_price  && $product->belstroj_price !== null)
    @money($product->belstroj_price)
  @else
    @money($product->user_price)
  @endif
</strong>
