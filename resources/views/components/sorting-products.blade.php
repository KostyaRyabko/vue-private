<div class="tumble">
  <a href="javascript:void(0)" class="tumble-trigger tumble-trigger-select" data-tumble-trigger="sort-list">
    {{ __("sort-element.$sorting_label") }}
  </a>
  <div class="tumble-list tumble-list-full tumble-list-right" data-tumble-list="sort-list" style="display: none;">
    @foreach($sortingElements as $label => $url)
      @if($label !== $sorting_label)
        <a href="{{ $url }}" class="tumble-item">{{ __("sort-element.$label") }}</a>
      @endif
    @endforeach
  </div>
</div>
