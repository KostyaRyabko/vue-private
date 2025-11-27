@extends('layouts.vue')

@section('content')
  <div id="driverOrdersComponent"></div>
@endsection

@push('scripts')
  <script id="shippingColorMap" type="application/json">@json($shippingColorMap)</script>

  <script src="{{ mix('assets/js/components/driver-orders.js') }}"></script>
@endpush
