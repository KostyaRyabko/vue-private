@php
  $listMaxHeight = $listMaxHeight ?? '281px';
@endphp

<form class="form-add-comment" data-meta="{{ json_encode([
    'text' => [
        'show_more' => trans('crm.show_more'),
        'hide_more' => trans('crm.hide_more'),
        'added' => trans('crm.added'),
    ]
]) }}">
  <div class="form-field input-with-button">
    <input type="text" class="form-input-new" name="comment" style="padding-right: 40px"
           placeholder="{{ __('customer.create_new_comment_placeholder') }}">
    <button type="submit" class="input-button btn-like-text d-flex align-items-center justify-content-center">
      <img src="/assets/images/heroicons/outline/plus-circle.svg" aria-hidden="true" class="heroicon" alt="">
    </button>
  </div>
</form>
<h6 class="mt-4">{{ trans('crm.history') }}</h6>
<div class="recent-status-changes" style="max-height: {{ $listMaxHeight }};">
  <div class="comments-list"></div>
</div>
