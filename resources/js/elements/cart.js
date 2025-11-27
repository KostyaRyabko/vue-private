import toast from '../components/toast';
import {getTrans, exists} from '../helpers';
import {quantityAddControls} from './quantity-with-controls';
import nunjucks from 'nunjucks';
import i18n from "@js/lang/i18n-vue"

const miniCart = document.getElementById('mini-cart');

// Checkout
const currency = (value) => {
  return new Intl.NumberFormat('sv-SE', {style: 'currency', currency: 'SEK'}).format(value);
};

const checkoutPricesEls = {
  rent: document.getElementById('total-price-rent'),
  material: document.getElementById('total-price-material'),
  all: document.getElementById('total-price-all'),
  allTB: document.getElementById('total-tb-all'),
  allTG: document.getElementById('total-tg-all'),
};

const checkoutWrappers = {
  rent: document.getElementById('wrapper-rent'),
  material: document.getElementById('wrapper-material'),
  all: document.getElementById('wrapper-all'),
  empty: document.getElementById('wrapper-empty'),
};

const writeTotalPrices = ({data}) => {
  const total = {};
  const rentItems = data.filter((p) => p.type === 'tool');
  const materialItems = data.filter((p) => p.type === 'material');

  total.rent = rentItems.reduce((acc, item) => acc + item.subtotal, 0);
  total.material = materialItems.reduce((acc, item) => acc + item.subtotal, 0);
  total.all = total.rent + total.material;

  if (exists(checkoutWrappers.rent) && rentItems.length === 0) {
    checkoutWrappers.rent.style.display = 'none';
  }

  if (exists(checkoutWrappers.material) && materialItems.length === 0) {
    checkoutWrappers.material.style.display = 'none';
  }

  if (data.length === 0) {
    if (checkoutWrappers?.all?.style.display) {
      checkoutWrappers.all.style.display = 'none';
    }

    if (checkoutWrappers?.empty?.style.display) {
      checkoutWrappers.empty.style.display = 'block';
    }
  }

  if (exists(checkoutPricesEls.rent)) {
    checkoutPricesEls.rent.textContent = currency(total.rent);
  }

  if (exists(checkoutPricesEls.material)) {
    checkoutPricesEls.material.textContent = currency(total.material);
  }

  if (checkoutPricesEls?.all) {
    checkoutPricesEls.all.textContent = currency(total.all);
  }

  const device = window.innerWidth >= 992 ? 'desktop' : 'mobile'
  const hyraAndMaterial = [document.getElementById(device + '-hyra'), document.getElementById(device + '-material')]
  let totalCostPrice = 0

  for (let i = 0; i < hyraAndMaterial.length; i++) {
    if (hyraAndMaterial[i]) {
      const list = hyraAndMaterial[i].querySelectorAll('[data-cost]')
      list.forEach(item => {
        totalCostPrice += Number(item.value) * Number(item.dataset.cost)
      })
    }
  }

  const TB = total.all - totalCostPrice
  const TG = TB / total.all * 100

  if (checkoutPricesEls?.allTB) {
    checkoutPricesEls.allTB.textContent = currency(TB);
  }

  if (checkoutPricesEls?.allTG) {
    checkoutPricesEls.allTG.textContent = `${ TG.toFixed(2) } %`;
  }
};

// Fetch products in cart
const state = {
  products: [],
  total: 0,
  count: 0,
};

const miniCartEls = {
  popup: document.getElementById('mini-cart-popup'),
  close: document.getElementById('mini-cart-popup-close'),
  wrapper: document.getElementById('mini-cart-wrapper'),
  total: document.getElementById('mini-cart-popup-footer-total'),
  count: document.getElementById('mini-cart-popup-header-count'),
  list: document.getElementById('mini-cart-popup-main-list'),
  items: document.getElementById('mini-cart-popup-main-items'),
  empty: document.getElementById('mini-cart-popup-main-empty'),
  template: document.getElementById('mini-cart-popup-main-item-template'),
  cartLabel: document.querySelector('.header-cart-count'),
  miniCartMobile: document.getElementById('mini-cart-mobile'),
};

// $(miniCartEls.popup).fadeIn(100);

const miniCartMobileEls = {
  popup: document.getElementById('mini-cart-mobile-popup'),
  close: document.getElementById('mini-cart-mobile-popup-close'),
  wrapper: document.getElementById('mini-cart-mobile-wrapper'),
  total: document.getElementById('mini-cart-mobile-popup-footer-total'),
  count: document.getElementById('mini-cart-mobile-popup-header-count'),
  list: document.getElementById('mini-cart-mobile-popup-main-list'),
  items: document.getElementById('mini-cart-mobile-popup-main-items'),
  empty: document.getElementById('mini-cart-mobile-popup-main-empty'),
  template: document.getElementById('mini-cart-mobile-popup-main-item-template'),
  miniCartMobile: document.getElementById('mini-cart-mobile'),
};

let template;
let templateMobile;
if (miniCart) {
  template = miniCartEls?.template?.innerHTML;
  templateMobile = miniCartMobileEls?.template?.innerHTML;
}

const renderMiniCart = (state, els, templateElement) => {
  els.total.textContent = currency(state.total);
  // els.count.textContent = state.count;
  miniCartEls.cartLabel.textContent = state.count;
  els.items.innerHTML = '';
  if (state.products.length >= 1) {
    els.popup.classList.remove('is-empty');
    els.list.style.display = 'block';
    els.empty.style.display = 'none';
    let calcTotal = 0;
    const itemsHtml = state.products.map((product) => {
      product.subtotal = calcPrice(product);
      calcTotal += product.subtotal;
      return nunjucks?.renderString(templateElement, product);
    });
    els.total.textContent = currency(calcTotal);
    els.items.innerHTML = itemsHtml.join('\n');
    const quantityElements = els.items.querySelectorAll('.quantity-with-controls');
    quantityElements.forEach((control) => {
      quantityAddControls(control);
      control.addEventListener('amount-change', onAmountChange);
    });
    const removeForms = els.items.querySelectorAll('.remove-product-form');
    removeForms.forEach((form) => {
      form.addEventListener('submit', onRemoveProduct);
    });
  } else {
    els.popup.classList.add('is-empty');
    els.list.style.display = 'none';
    if(els.empty.id === 'mini-cart-popup-main-empty') els.empty.style.display = 'block';
    else els.empty.style.display = 'flex';
  }
  document.querySelectorAll('.cart-basket').forEach((cart) => {
    cart.textContent = state.count;
  });

};

export const fetchProductsInCart = async () => {
  miniCartEls.popup.classList.add('is-loading');
  miniCartMobileEls.popup.classList.add('is-loading');
  const fetchUrl = miniCartEls.wrapper.dataset.cartFetchUrl;
  axios.get(fetchUrl)
    .then(({data}) => {
      if (typeof data !== 'string') {
        state.products = data.data;
        state.total = data.total_price;
        // state.count = data.countRows;
        state.count = data.data.length;
      } else {
        state.products = [];
        state.total = 0;
        state.count = 0;
      }
    })
    .finally(() => {
      if (template || templateMobile) {
        renderMiniCart(state, miniCartEls, template);
        renderMiniCart(state, miniCartMobileEls, templateMobile);
      }
      miniCartEls.popup.classList.remove('is-loading');
      miniCartMobileEls.popup.classList.remove('is-loading');

      $(window).trigger('cart.update', state)
    })
};

window.fetchProductsInCart = fetchProductsInCart;

if (miniCart) {
  fetchProductsInCart();
}

// Change amount form
const places = {
  changeAmount: {
    checkout: (response, data) => {
      writeTotalPrices(response.data);
      const pricesEls = document.querySelectorAll(`[data-product-row-id="${data.rowId}"]`);
      const newPrice = response.data.data.find((product) => product.rowId === data.rowId).subtotal;
      pricesEls.forEach((elem) => {
        const totalPriceElem = elem.querySelector('.total_price');
        totalPriceElem.textContent = currency(newPrice);
        totalPriceElem.parentNode.dataset.sortValue = newPrice;
        $('.tablesorter').trigger('updateCell', [$(totalPriceElem.parentNode), false]);
      });
    },
    miniCart: () => {
      fetchProductsInCart();
    },
  },
  removeProduct: {
    checkout: (response, data) => {
      writeTotalPrices(response.data);
      const productRows = document.querySelectorAll(`[data-product-row-id="${data.rowId}"]`);
      productRows.forEach((row) => row.remove());
      $('.tablesorter').trigger('update');
      if ($('#shipping').data('has-special-shipping') != response.data.hasSpecialShipping) {
        $('#shipping').data('has-special-shipping', response.data.hasSpecialShipping);
        $('#delivery_date').val('');
        $('#shipping option:not(:first)').remove();
      }
    },
    miniCart: () => {
      fetchProductsInCart();
    },
  },
};

function onAmountChange(e) {
  console.log('onAmountChange', e)

  const {place} = e.target.dataset;
  const url = e.target.getAttribute('action');
  const data = new FormData(e.target);

  const inputs = e.target.querySelectorAll('input');
  const buttons = e.target.querySelectorAll('button');
  inputs.forEach((input) => input.setAttribute('readonly', 'readonly'));
  buttons.forEach((button) => button.setAttribute('disabled', 'disabled'));
  const dataObj = Object.fromEntries(data);
  axios.post(url, data).then((response) => {
    document.querySelectorAll('.header-cart-count').forEach((label) => {
      // label.textContent = response.data.countRows;
      label.textContent = response.data.data.length;
    });
    places.changeAmount[place](response, dataObj);
    inputs.forEach((input) => {
      const min = Number(input.getAttribute('min')) || 1;
      if (min === 1) {
        input.removeAttribute('readonly');
      }
    });
    buttons.forEach((button) => button.removeAttribute('disabled'));
  });
}

function onRemoveProduct(e) {
  e.preventDefault();

  if (confirm(getTrans('confirm'))) {
    const {place} = e.target.dataset;
    const url = e.target.getAttribute('action');
    const data = new FormData(e.target);
    const dataObj = Object.fromEntries(data);
    e.target.parentNode.className += ' disabled'
    
    axios.post(url, data).then((response) => {
      if (dataObj.rowId) {
        localStorage.removeItem('changed_price_id_' + dataObj.rowId);
        localStorage.removeItem('changed_discount_id_' + dataObj.rowId);
      } else {
        removeChangedPrices();
      }
      places.removeProduct[place](response, dataObj);
      writeTotalPrices(response.data)
    });
  }
}

document.querySelectorAll('#remove-all-products-form').forEach(form =>
  form.addEventListener('submit', async (e) => {
    e.preventDefault()

    try {
      if (confirm(getTrans('confirm'))) {
        await axios.post(e.target.action)
        
        state.products = []
        state.count = 0
        state.total = 0

        renderMiniCart(state, miniCartEls, template);
        renderMiniCart(state, miniCartMobileEls, templateMobile);
        
        cot.toastSuccess(i18n.global.t('cart.cart_is_empty'), {duration: 2000})
      }
    }
    catch(err) {
      cot.toastError('Error', {duration: 2000})
    }
  })
)

function calcPrice(item) {
  let new_list_price = localStorage.getItem('changed_price_id_' + item.rowId);
  let new_discount = localStorage.getItem('changed_discount_id_' + item.rowId);
  if (new_list_price || new_discount) {
    let price = new_list_price ?? item.price;
    let discount = new_discount ?? item.discount;
    let calcPrice = price * (1 - (Number(discount) / 100)) * item.qty;
    return Number(calcPrice.toFixed(2));
  } else {
    return item.subtotal;
  }
}

const changeAmountProductForms = document.querySelectorAll('.change-amount-product-form') || [];
if (changeAmountProductForms.length) {
  changeAmountProductForms.forEach((form) => {
    form.addEventListener('amount-change', onAmountChange);
  });
}

/*
const removeProductForms = document.querySelectorAll('.remove-product-form') || [];
if (removeProductForms.length) {
  removeProductForms.forEach((form) => {
    form.addEventListener('submit', onRemoveProduct);
  });
}
*/
if (exists(document.getElementById('cart-page-wrapper')) === false) {
  $(miniCartEls.wrapper).on('mouseenter', () => {
    if ($(window).width() > 768) {
      $(miniCartEls.popup).fadeIn(100);
    }
  });

  $(miniCartEls.wrapper).on('mouseleave', () => {
    if ($(window).width() > 768) {
      $(miniCartEls.popup).fadeOut(100);
    }
  });

  $(miniCartEls.miniCartMobile).on('click', (e) => {
    e.preventDefault();
    
    if ($(miniCartMobileEls.popup).css('display') !== 'none') {
      return;
    }
    $(miniCartMobileEls.popup).fadeToggle(100);
  });

  $(window).on('click', (e) => {
    if ($(window).width() < 768 && $(miniCartMobileEls.popup).is(':visible')) {
      if (
        e.target.getAttribute('id') === 'mini-cart-mobile' ||
        e.target.closest('#mini-cart-mobile')
      ) {
        $("body, html").css('overflow', 'hidden');
        return true;
      }
      if (!e.target.closest('.mini-cart-mobile-popup')) {
        $(miniCartMobileEls.popup).fadeOut(100);
        $("body, html").css('overflow', '');
      }
    }
  });

  $(miniCartMobileEls.close).on('click', () => {
    $(miniCartMobileEls.popup).fadeOut(100);
    $("body, html").css('overflow', '');
  });
}

const onAddToCart = (e) => {
  e.preventDefault();
  const url = e.target.getAttribute('action');
  const data = new FormData(e.target);
  const button = e.target.querySelector('button[type="submit"]');
  button.classList.add('is-loading');
  const buttons = e.target.parentNode.querySelectorAll('button[type="submit"]');
  buttons.forEach((btn) => btn.setAttribute('disabled', 'disabled'));

  axios.post(url, data).then(({data}) => {
    fetchProductsInCart();
    toast(getTrans('item_added_to_cart'), 'success', {
      onClick() {
        window.location.replace(document.querySelector('.header-cart').getAttribute('href'));
      },
    });
    buttons.forEach((btn) => btn.removeAttribute('disabled'));
    button.classList.remove('is-loading');

    document.querySelectorAll('.remove-product-form').forEach((form) => {
      form.parentElement.classList.remove('disabled');
    });

    // update cart data on the checkout page
    if (typeof app !== 'undefined' && typeof app.updateCart !== 'undefined') {
      app.updateCart();
    }
  });
};

const onBuy = (e) => {
  e.preventDefault();
  const url = e.target.getAttribute('action');
  const data = new FormData(e.target);
  const button = e.target.querySelector('button[type="submit"]');
  button.classList.add('is-loading');
  const buttons = e.target.parentNode.querySelectorAll('button[type="submit"]');
  buttons.forEach((btn) => btn.setAttribute('disabled', 'disabled'));
  axios.post(url, data).then(() => {
    fetchProductsInCart();
    window.location.replace(document.querySelector('.header-cart').getAttribute('href'));
  });
};

// Add to cart form
const addProductToCartForms = document.querySelectorAll('.add-product-to-cart-form') || [];
if (addProductToCartForms.length) {
  addProductToCartForms.forEach((form) => {
    form.addEventListener('submit', onAddToCart);
  });
}

// Buy and go to cart form
const BuyAndGoToCartForms = document.querySelectorAll('.buy-and-go-to-cart-form') || [];
if (BuyAndGoToCartForms.length) {
  BuyAndGoToCartForms.forEach((form) => {
    form.addEventListener('submit', onBuy);
  });
}

export {onAddToCart, onBuy};
