@php
  $canAssign = \App\Helpers\Helper::isSuperAdmin()
      || \App\Helpers\Helper::isWebShopRole([1, 3])
      || \App\Helpers\Helper::isDriver();
@endphp

@extends('layouts.vue')

@section('content')
  <div id="orderAssignComponent"></div>
@endsection

@push('scripts')
  <script id="shippingColorMap" type="application/json">@json($shippingColorMap)</script>

  <script src="{{ mix('assets/js/components/orders-assign.js') }}"></script>
@endpush
