@if($breadcrumbs)
  <nav class="breadcrumbs mb-4 mb-lg-0 pr-lg-4">
    <ul>
      @foreach($breadcrumbs as $key => $breadcrumb)
        <li>
          @if($breadcrumbs->count()-1 !== $key)
            <a
              href="{{ route(locale() . '.shop-category', $breadcrumb->getUriParameters()) }}"
            >
              {{ $breadcrumb->name }}
            </a>
            <img src="/assets/images/heroicons/outline/chevron-right.svg" class="heroicon" alt="">
          @else
            <span class="category-name">{{ $breadcrumb->name }}</span>
          @endif
        </li>
      @endforeach
    </ul>
  </nav>
@endif
