import { exists } from '../helpers';
import { debounce } from 'lodash';

export const quantityAddControls = (control) => {
  if (control.classList.contains('initialized')) {
    return;
  }
  control.classList.add("initialized");

  const changeEvent = new Event('amount-change');
  const chooseCountEvent = new Event('choose-count');
  const els = {
    input: control.querySelector('[type="number"]'),
    plus: control.querySelector('button.add'),
    minus: control.querySelector('button.sub'),
  };
  let newValue = null;

  if(els.input.getAttribute('data-ignore-legacy')) {
    return;
  }

  const step = Number(els.input.getAttribute('data-step')) || 1;
  const min = Number(els.input.getAttribute('min')) || 1;

  if (min > 1 && step > 1) {
    els.input.setAttribute('readonly', true);
  }

  els.input.addEventListener(
    'input',
    debounce((e) => {
      const value = e.target.value;
      e.target.value = Number(value) <= 0 || isNaN(value) ? 1 : parseInt(value);
      if (newValue != e.target.value) {
        control.dispatchEvent(changeEvent);
        if (control.classList.contains('quantity-controls-product-item')) {
          control.dispatchEvent(chooseCountEvent);
        }
      }
      newValue = null;
    }, 3000),
  );

  els.input.addEventListener('keypress', (e) => {
    if (e.which == 10 || e.which == 13) {
      const value = Number(els.input.value);
      newValue = value;
      e.preventDefault();
      els.input.value = Number(value) <= 0 || isNaN(value) ? 1 : parseInt(value);
      control.dispatchEvent(changeEvent);
      if (control.classList.contains('quantity-controls-product-item')) {
        control.dispatchEvent(chooseCountEvent);
      }
    }
  });

  els.plus.addEventListener('click', () => {
    const value = Number(els.input.value);
    els.input.value = value + step;
    //els.input.onchange();
    control.dispatchEvent(changeEvent);
    if (control.classList.contains('quantity-controls-product-item')) {
      control.dispatchEvent(chooseCountEvent);
    }
  });

  els.minus.addEventListener('click', () => {
    const value = Number(els.input.value);
    const min = Number(els.input.getAttribute('min')) || 1;
    if (value <= step) {
      return false;
    }
    els.input.value = value - step;
    if (els.input.value < min) els.input.value = min;
    control.dispatchEvent(changeEvent);
    if (control.classList.contains('quantity-controls-product-item')) {
      control.dispatchEvent(chooseCountEvent);
    }
  });
};

$(function () {
  const quantityWithControls =
    document.querySelectorAll('.main-content .quantity-with-controls') || [];
  if (quantityWithControls.length) {
    quantityWithControls.forEach((control) => {
      quantityAddControls(control);
    });
  }

  // Quantity controls on product page
  const quantityControlsPageProduct = document.querySelector('#product-view .quantity-controls');
  if (exists(quantityControlsPageProduct)) {
    quantityAddControls(quantityControlsPageProduct);
  }

  const quantityControlsProductItem =
    document.querySelectorAll('.main-content .product-item .quantity-controls') || [];
  if (exists(quantityControlsProductItem)) {
    quantityControlsProductItem.forEach((control) => {
      quantityAddControls(control);
    });
  }
});
