<div class="d-none d-lg-block">
  <table class="tablesorter">
    <thead>
    <tr>
      <th style="width: 14%;">{{ __('order.list.table-col.id') }}</th>
      <th style="width: 10%;">{{ __('order.list.table-col.status') }}</th>
      <th style="width: 10%;">{{ __('order.info.object_name') }}</th>
      <th style="width: 20%;">{{ __('order.list.table-col.delivery_date') }}</th>
      <th style="width: 20%;">{{ __('order.list.table-col.sent') }}</th>
      <th style="width: 20%;">{{ __('order.list.table-col.created_at') }}</th>
      <th style="width: 6%;" data-sorter="false" class="text-right">{{ __('order.list.table-col.actions') }}</th>
    </tr>
    </thead>
    <tbody>
    @foreach($orders as $order)
      @if($order->created_by_contact == \App\Helpers\Helper::getUserId() || \App\Helpers\Helper::isShopAdmin() || \App\Helpers\Helper::isSeller())
      <tr>
        <td>
          <a href="{{ route(locale() . '.order.info', ['id' => $order->id]) }}">
            {{ $order->type == 1 ? __('order.info.header', ['id' => !empty($order->fake_id) ? $order->fake_id : $order->id]) : __('order.info.header_return', ['id' => $order->id]) }}
          </a>
        </td>
        <td>
          <div class="label is-{{ $order->status ?? 'none' }}" data-match-width="order-status">
            {{ __('order.status.'.$order->status) }}
          </div>
        </td>
        <td>{{ $order->object_name ?? '-' }}</td>
        <td>{{ $order->delivery_date ?? '-'}}</td>
        <td>{{ $order->sent_at ?? '-' }}</td>
        <td>{{ $order->created_at ?? '-' }}</td>
        <td class="text-right">
          <a href="{{ route(locale() . '.order.info', ['id' => $order->id]) }}"><img src="/assets/images/heroicons/solid/eye.svg" class="heroicon" alt=""></a>
          @if(!\App\Helpers\Helper::withoutClient() && $order->amount_docs)
            <a class="order-docs" href="#" data-micromodal-trigger="modal-1" data-id="{{ $order->id }}" title="{{ $order->amount_docs }}"><i class="fas fa-file"></i></a>
          @endif

          @if(!\App\Helpers\Helper::withoutClient() && $order->meta && isset($order->meta->customerContactName))
            <a class="order-contact" href="#" data-micromodal-trigger="modal-2" data-id="{{ $order->id }}"  title="{{ $order->meta->customerContactName}}"><img src="/assets/images/heroicons/solid/user.svg" class="heroicon" alt=""></a>
          @endif


        </td>
      </tr>
      @endif
    @endforeach
    </tbody>
  </table>
</div>
<div class="d-lg-none">
  @foreach($orders as $order)
    <div class="record-item">
      <div class="row">
        <div class="col-12 col-md-6">
          <div class="record-title">{{ __('order.list.table-col.id') }}:</div>
          <a href="{{ route(locale() . '.order.info', ['id' => $order->id]) }}">
            {{ $order->type == 1 ? __('order.info.header', ['id' => $order->id]) : __('order.info.header_return', ['id' => $order->id]) }}
          </a>
        </div>
        <div class="col-12 col-md-6">
          <div class="record-title">{{ __('order.list.table-col.status') }}:</div>
          <div class="label is-{{ $order->status ?? 'none' }}" data-match-width="order-status">
            {{ __('order.status.'.$order->status) }}
          </div>
        </div>
        <div class="col-12 col-md-6">
          <div class="record-title">{{ __('order.info.object_name') }}:</div>
          {{ $order->object_name ?? '-' }}
        </div>
        <div class="col-12 col-md-6">
          <div class="record-title">{{ __('order.list.table-col.delivery_date') }}:</div>
          {{ $order->delivery_date ?? '-'}}
        </div>
        <div class="col-12 col-md-6">
          <div class="record-title">{{ __('order.list.table-col.sent') }}:</div>
          {{ $order->sent_at ?? '-' }}
        </div>
        <div class="col-12">
          <div class="record-title">{{ __('order.list.table-col.created_at') }}:</div>
          {{ $order->created_at ?? '-' }}
        </div>
        <div class="@if(!\App\Helpers\Helper::withoutClient() && $order->amount_docs)col-6 @else col-12 @endif ">
          <div class="record-title">{{ __('order.list.table-col.actions') }}:</div>
          <a href="{{ route(locale() . '.order.info', ['id' => $order->id]) }}" class="button is-accent-weak is-small">{{ __('base.view') }}</a>
          @if(!\App\Helpers\Helper::withoutClient() && $order->meta && isset($order->meta->customerContactName))
            <a href="#" data-micromodal-trigger="modal-2" data-id="{{ $order->id }}"  title="{{ $order->meta->customerContactName}}" class="button is-accent-weak is-small">{{ __('base.contacts') }}</a>
          @endif

        </div>
        @if(!\App\Helpers\Helper::withoutClient() && $order->amount_docs)
          <div class="col-6">
            <div class="record-title">{{ __('order.info.docs') }}:</div>
            <a class="order-docs button is-accent-weak is-small" href="#" data-micromodal-trigger="modal-1" data-id="{{ $order->id }}" title="{{ $order->amount_docs }}">{{ __('order.info.docs') }}</a>
          </div>
        @endif
      </div>
    </div>
  @endforeach
</div>
@if(!\App\Helpers\Helper::withoutClient())
  @push('scripts')
    <script>
      MicroModal.init();
      $(function () {
        $('#modal-1 [data-micromodal-close]').click(function (e) {
          e.preventDefault();
          e.stopPropagation();
          MicroModal.close('modal-1')
          $('#modal-1-content').html('');
        })
        $('#modal-2 [data-micromodal-close]').click(function (e) {
          e.preventDefault();
          e.stopPropagation();
          MicroModal.close('modal-2')
        })
        $('.order-docs').on('click', function () {
          let orderId = $(this).data('id');
          let url = '{{ config('api-service.url.domain') }}';

          $.get('{{ route(locale(). '.shop-index') }}/order/' + orderId + '?ajax=1', function (data) {
            let html = '<div class="row"><table style="width:100%"><tr><th>Bild</th><th class="text-center" style="width: 90px">Storlek</th></tr>';
            console.log(data);
            console.log(data.orderInfo);
            for (let i in data.orderInfo.docs.images) {
              let file = data.orderInfo.docs.images[i];
              html += '<tr>';
              html += '<td width="auto" class="flex-column"> <a href="'+file.url+'" target="_blank">' +
                ' <img src="'+file.url+'" id="image-'+i+'" class="orders-image"></a>' +
                '<div class="rotate-controls d-flex flex-row my-1">'+
                '<span class="rotate-left mr-1 cursor-pointer" style="cursor: pointer" data-image-id="'+i+'"><img src="/assets/images/heroicons/outline/arrow-uturn-left.svg" class="heroicon" alt=""></span>'+
                '<span class="rotate-right cursor-pointer" style="cursor: pointer" data-image-id="'+i+'"><img src="/assets/images/heroicons/outline/arrow-uturn-right.svg" class="heroicon" alt=""></span>'+
                '</div>'+
                '</td>';
              html += '<td class="text-center">' + file.size + ' MB</td>';
              html += '<td class="text-center">';
              html += '</td>';
              html += '</tr>';
            }
            html += '</table></div><div class="row mt-4">';
            html +='<table style="width:100%"><tr><th>Namn</th><th class="text-right" style="width: 70px">Storlek</th></tr>';
            html +='<tr><td>' + data.orderInfo.contact_name + '</td><td class="text-right" style="width: 70px">' + data.orderInfo.customer_message + '</td></tr>';
            for (let i in data.orderInfo.docs.files) {
              let file = data.orderInfo.docs.files[i];
              html += '<tr>';
              if(file.url) {
                html += '<td><a href="'+file.url+'" target="_blank">' + file.name + '</a></td>';
              } else {
                html += '<td><a href="'+url+'file.php?token='+file.token+'">' + file.name + '</a></td>';
              }

              html += '<td class="text-right">' + file.size + ' MB</td>';
              html += '</tr>';
            }
            html += '</table></div>';
            $('#modal-1-content').html(html);
          })
        });
        $('#modal-1-content').on('click', '.rotate-left', function() {
          const imageId = $(this).data('image-id');
          rotateImage(imageId, -90);
        });

        $('#modal-1-content').on('click', '.rotate-right', function() {
          const imageId = $(this).data('image-id');
          rotateImage(imageId, 90);
        });

        function rotateImage(imageId, angle) {
          const image = $(`#image-${imageId}`);
          const currentRotation = image.data('rotation') || 0;
          const newRotation = currentRotation + angle;
          image.css({
            transform: `rotate(${newRotation}deg)`,
            transition: 'transform 0.3s ease-in-out'
          });
          image.data('rotation', newRotation);
        }

        $('.order-contact').on('click', function () {
          $('#modal-2-content').html($(this).attr('title'));
        });
      });
    </script>
  @endpush

  @push('modals')

    <div class="modal micromodal-slide" id="modal-2" aria-hidden="true">
      <div class="modal__overlay" tabindex="-1">
        <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-2-title">
          <header class="modal__header">
            <h2 class="modal__title" id="modal-2-title">
              {{ __('order.info.contact_name') }}
            </h2>
            <button class="modal__close" aria-label="Close modal" data-micromodal-close></button>
          </header>
          <main class="modal__content container" id="modal-2-content">
            <div class="col-12">
              <div class="row">

              </div>
            </div>
          </main>
          <footer class="modal__footer d-flex justify-content-end">
            <button type="button" class="modal__btn" data-micromodal-close aria-label="Close this dialog window">{{ __('customer.objects.close') }}</button>
          </footer>
        </div>
      </div>
    </div>

    <div class="modal micromodal-slide" id="modal-1" aria-hidden="true">
      <div class="modal__overlay" tabindex="-1">
        <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-1-title">
          <header class="modal__header">
            <h2 class="modal__title" id="modal-1-title">
              {{ __('order.info.docs') }}
            </h2>
            <button class="modal__close" aria-label="Close modal" data-micromodal-close></button>
          </header>
          <main class="modal__content container" id="modal-1-content">
            <div class="col-12">
              <div class="row">

              </div>
            </div>
          </main>
          <footer class="modal__footer d-flex justify-content-end">
            <button type="button" class="modal__close_one modal__btn" data-micromodal-close aria-label="Close this dialog window">{{ __('customer.objects.close') }}</button>
          </footer>
        </div>
      </div>
    </div>
  @endpush
@endif
