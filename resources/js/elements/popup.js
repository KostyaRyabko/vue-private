import nunjucks from "nunjucks";
import {onAddToCart, onBuy} from "./cart";
import {quantityAddControls} from "./quantity-with-controls";

$(function () {

  $(document).on('click', '.modal__close', function () {
    $('.product_model__overlay').css({
      'display': 'none'
    });
  });
  $(document).on('click', '.show-product-popup', function () {
    let lang = $('html').attr('lang') === 'sv' ? '' : '/' + $('html').attr('lang');
    let cid = $(this).data('cid') ? $(this).data('cid') : 0;
    let cname = $(this).data('cname') ? $(this).data('cname') : 'company';

    $(window).trigger('product.popup', {
      contact_id:   cid,
      contact_name: cname,
      primaryId:    $(this).data('product-primary-id'),
      orderId:      $(this).data('order-id')
    })
  });

  function renderPopup(product) {
    const popupExample = document.querySelector('.product-popup-example');
    const template = popupExample.innerHTML;

    const productRendered = nunjucks.renderString(template, product)
      .replace(/src=""/g, `src="${product.image}"`);

    $('.product-popup').html('').append(productRendered);
    const addProductToCartForms =
      document.querySelectorAll('.add-product-to-cart-form') || [];
    if (addProductToCartForms.length) {
      addProductToCartForms.forEach((form) => {
        form.addEventListener('submit', onAddToCart);
      });
    }

    const BuyAndGoToCartForms = document.querySelectorAll('.buy-and-go-to-cart-form') || [];
    if (BuyAndGoToCartForms.length) {
      BuyAndGoToCartForms.forEach((form) => {
        form.addEventListener('submit', onBuy);
      });
    }

    const quantityControlsProductItem =
      document.querySelectorAll('.main-content .product-item .quantity-controls') || [];
    if (quantityControlsProductItem.length) {
      quantityControlsProductItem.forEach((control) => {
        quantityAddControls(control);
      });
    }
  }
  return true;
});
