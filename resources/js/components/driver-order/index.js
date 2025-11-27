import axios from "axios";
import toast from "../toast";
import { Sortable, MultiDrag } from 'sortablejs';
import OrderContextMenu from './order-context-menu';

Sortable.mount(new MultiDrag());

/**
 * @param {object|string} el - Element wrapper
 * @param {{
 *   [disallowDraggable]: boolean,
 *   [fullDriverOrders]: boolean,
 *   drivers: {
 *     name: string,
 *     id: number,
 *   }[]
 * }} [settings]
 */
export default function (el, settings = {}) {
  const $el = $(el);

  const init = () => {
    if (settings.disallowDraggable) {
      $el.find('.order-draggable').removeClass('order-draggable');
    } else {
      $el.find('.driver-orders-list').each((i, item) => {
        new Sortable(item, {
          sort: !item.closest('.driver-orders-list-box'),
          group: 'drivers-order',
          filter: '.loading',

          multiDrag: true,
          selectedClass: 'selected',
          avoidImplicitDeselect: true,

          scroll: true,
          scrollSensitivity: 120,

          onEnd,
          onStart,
        });
      });
    }

    $el.find('.driver-orders-list-wrapper .button-show-more').on('click', showMoreOrdersOnClick);
    $el.find('.filter-select').select2({ allowClear: true }).on('change', filterOnChange);
    $el.find('.drivers-toggle').on('click', driverOrdersToggleOnClick);

    const orderContextMenu = new OrderContextMenu({
      assignToDriverText: 'Assign to driver',
      assignToDriverOnClick,
      drivers: settings.drivers,
    });

    $el.find('.driver-order').on('contextmenu', (e) => {
      e.preventDefault();
      orderContextMenu.show(e);
    });

    processAllDropInfo();
    processAllListsShowMore();
    sortOrdersList();
  };

  const sortOrdersList = (sortBy = 'address', order = 'asc') => {
    const $ordersList = $el.find('.driver-orders-list-box .driver-orders-list');

    $ordersList.find('.driver-order').sort((a, b) => {
      let aSortValue = a.getAttribute(`data-${ sortBy }`)
      let bSortValue = b.getAttribute(`data-${ sortBy }`)

      if (['zip', 'shipping-id'].includes(sortBy)) {
        aSortValue = parseInt(aSortValue.replace(/\D+/g, ''));
        bSortValue = parseInt(bSortValue.replace(/\D+/g, ''));
      }

      if (typeof aSortValue === 'string' && typeof bSortValue === 'string') {
        aSortValue = aSortValue.toLocaleLowerCase();
        bSortValue = bSortValue.toLocaleLowerCase();
      }

      return order === 'asc'
        ? aSortValue > bSortValue ? 1 : -1
        : aSortValue < bSortValue ? 1 : -1;
    }).appendTo($ordersList);
  };

  const processShowMoreOrders = (container, viewCount = 2) => {
    const $container = $(container);
    const $moreOrders = $container.find(`.driver-order:gt(${viewCount - 1})`);
    const $showMoreButton = $container.closest('.driver-orders-list-wrapper').find('.button-show-more');

    $container.find('.more-hidden').removeClass('more-hidden');

    if ($moreOrders.length > 0) {
      $moreOrders.addClass('more-hidden');

      processShowMoreButtonText($container);

      $showMoreButton.show();
    } else {
      $container.find('.driver-order.more-hidden').removeClass('more-hidden');
      $showMoreButton.hide();
    }
  };

  const processAllListsShowMore = () => {
    $('.more-hidden').removeClass('more-hidden');

    if (!settings.fullDriverOrders) {
      $el.find('.drivers-grid .driver-orders-list').each((i, item) => {
        processShowMoreOrders(item);
      });
    }
  };

  const showMoreOrdersOnClick = (e) => {
    const $ref = $(e.target);
    const $container = $ref.closest('.driver-orders-list-wrapper');
    const $showMoreContainer = $container.find('.driver-orders-list');

    if ($showMoreContainer.hasClass('all-orders')) {
      $showMoreContainer.removeClass('all-orders');
    } else {
      $showMoreContainer.addClass('all-orders');
    }

    processShowMoreButtonText($showMoreContainer);
  };

  const processShowMoreButtonText = (showMoreContainer) => {
    const $showMoreContainer = $(showMoreContainer);
    const $showMoreContainerWrapper = $showMoreContainer.closest('.driver-orders-list-wrapper');
    const $button = $showMoreContainerWrapper.find('.button-show-more');

    if ($showMoreContainer.hasClass('all-orders')) {
      $button.html($button.data('hide-text'))
      $button.addClass('on-show');
    } else {
      $button.html(`${ $button.data('show-text') } (${ $showMoreContainerWrapper.find('.driver-order.more-hidden').length })`);
      $button.removeClass('on-show');
    }
  };

  const filterOnChange = () => {
    const filterByShippingId = $el.find('[name=shipping_filter]').val()?.map((val) => String(val));
    const filterByZip = $el.find('[name=zip_filter]').val()?.map((val) => String(val));
    const filterByCity = $el.find('[name=city_filter]').val()?.map((val) => String(val));

    $el.find('.driver-orders-list-box .driver-orders-list .driver-order').each((i, item) => {
      let inFilter = true;

      if (
        filterByShippingId.length
        && !filterByShippingId.includes(String(item.dataset.shippingId))
      ) {
        inFilter = false;
      }

      if (
        filterByZip.length
        && !filterByZip.includes(String(item.dataset.zip))
      ) {
        inFilter = false;
      }

      if (
        filterByCity.length
        && !filterByCity.includes(String(item.dataset.city))) {
        inFilter = false;
      }

      if (!inFilter) {
        $(item).hide();
      } else {
        $(item).show();
      }
    });
  };

  const processDropInfo = (container) => {
    const $container = $(container);

    if ($container.find('.driver-order').length === 0) {
      $container.addClass('empty');
    } else {
      $container.removeClass('empty');
    }
  };

  const processAllDropInfo = () => {
    $el.find('.driver-orders-list').each((i, item) => {
      processDropInfo(item);
    });
  };

  const onEnd = (e) => {
    const $item = $(e.item);
    const $driverCard = $item.closest('.driver-card');

    $el.removeClass('on-drag');

    processAllListsShowMore();
    processAllDropInfo();
    filterOnChange();

    const items = e.items.length ? e.items : [e.item];

    if (e.to.closest('.driver-orders-list-box')) {
      sortOrdersList();

      items.forEach((item) => {
        assignOrder(item, {
          order_id: item.dataset.orderId,
          driver_id: $driverCard?.data('driver-id') ?? null,
          shipping_order: 0,
        });
      });
    } else if ($driverCard) {
      syncOrdersByList(
        $driverCard.find('.driver-orders-list')[0],
        $driverCard.data('driverId')
      );
    }

    deselectOrders();
  };

  /**
   * @param {Node} orderCard
   * @param {{
   *   order_id: number,
   *   driver_id: ?number,
   *   shipping_order: number,
   * }} data
   */
  const assignOrder = (orderCard, data) => {
    const $item = $(orderCard);
    $item.addClass('loading');

    axios.post('/driver-order/assign', data).catch((err) => {
      toast(err.response?.data?.message ?? 'Error', 'critic', {duration: 2000});
    }).finally(() => {
      $item.removeClass('loading');
    });
  };

  const onStart = () => {
    $el.addClass('on-drag');
  };

  const assignToDriverOnClick = (driver, order) => {
    const $driverOrderList = $el.find(`.driver-card[data-driver-id=${driver.id}] .driver-orders-list`);

    if (!$driverOrderList.length) {
      return;
    }

    $driverOrderList.append(order);

    $el.find('.driver-order.selected').each((i, item) => {
      if (item !== order) {
        $driverOrderList.append(item);
      }
    });

    deselectOrders();
    syncOrdersByList($driverOrderList[0], driver.id);
    processAllListsShowMore();
    processAllDropInfo();
    filterOnChange();
  };

  /**
   * @param {HTMLElement} listEl
   * @param {?number} driverId
   */
  const syncOrdersByList = (listEl, driverId = null) => {
    listEl.querySelectorAll('.driver-order').forEach((order, i) => {
      assignOrder(order, {
        driver_id: driverId,
        order_id: order.dataset.orderId,
        shipping_order: i,
      });
    });
  }

  const deselectOrders = () => {
    $el.find('.selected').each((index, item) => {
      Sortable.utils.deselect(item);
    });
  }

  const driverOrdersToggleOnClick = () => {
    if (!$el.hasClass('drivers-shown')) {
      $el.addClass('drivers-shown');
    } else {
      $el.removeClass('drivers-shown');
    }
  };

  init();
}
