@extends('layouts.app')

@section('content')
  <div id="vue-main-app"></div>
@endsection

@push('scripts')
  <script src="{{ mix('assets/js/vue-main.js') }}"></script>
@endpush
