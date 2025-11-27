<div class="row">
  <div class="col-12 mt-4 mb-2">
    <div id="pagination" class="pagination-light">
      {{ $items->appends(request()->all())->links("pagination::bootstrap-4") }}
    </div>
  </div>
</div>
