@extends('layouts.app')

@section('content')
  <div id="wishlistCategoriesComponent"></div>
@endsection

@push('scripts')
  <script src="{{ mix('assets/js/pages/wishlist.js') }}"></script>
@endpush
