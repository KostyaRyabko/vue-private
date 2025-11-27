<form onsubmit="return false;" class="create-wishlist" action="{{ route(locale() . '.add-new-comment') }}" method="post">
  @csrf
  <div class="form-field mt-2">
    <input type="text" id="create_comment" class="form-input" name="create_comment" placeholder="{{ __('customer.create_new_comment_placeholder') }}">
    <input type="hidden" class="form-input" name="create_comment_entity" value="contact">
    @if(isset($quickCreation) && $quickCreation)
      <img
        src="/assets/images/heroicons/solid/plus-circle-gray.svg"
        data-create-handler="{{ route(locale() . '.add-new-comment') }}"
        class="heroicon create-only-comment-btn-modal link position-icon"
        alt=""
        style="width: 35px; cursor: pointer"
      >
    @endif
  </div>
</form>
