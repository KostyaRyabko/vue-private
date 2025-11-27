import nunjucks from 'nunjucks';
import { exists } from '../helpers';
import { onAddToCart, onBuy, onChooseCount } from './cart';
import { quantityAddControls } from './quantity-with-controls';

nunjucks.configure({ autoescape: true });

const isCategory = document.querySelector('[data-category-ajax-route]');
const ajaxRoute = isCategory ? isCategory : document.querySelector('[data-search-ajax-route]');

// const categoryAjaxRoute = document.querySelector('[data-category-ajax-route]');

if (ajaxRoute) {
  const productsParent = document.getElementById('products');
  const paginationParent = document.getElementById('pagination');
  const sortSelect = document.querySelector('select[name="sort"]');
  const route = isCategory ? ajaxRoute.dataset.categoryAjaxRoute : ajaxRoute.value
  const form = document.getElementById('filter-form');
  const productExample = document.querySelector('.product-template');
  const template = productExample.innerHTML;
  productExample.remove();

  // Loading setter
  const setLoading = (isLoading) => {
    $('.product-grid').toggleClass('is-loading', isLoading)
  };

  // State
  const forCategory = {
    products: [],
    sort: {
      order: 'name',
      dir: 'asc',
    },
    current_page: 1,
    total_pages: 1,
    params: {},
    default_params: {},
  };

  const forSearch = {
    fc:{},
    search: '',
  }

  const state = isCategory ? forCategory : {...forCategory, ...forSearch}

  // Render
  const render = (state) => {
    productsParent.innerHTML = '';
    paginationParent.innerHTML = '';

    const productsHtml = state.products.map((product) => {
      const productPrepared = nunjucks.renderString(template, product);
      return productPrepared
        .replace(/###ID###/g, product.slug)
        .replace(/src=""/g, `src="${product.image}"`);
    });

    productsParent.innerHTML = productsHtml.join('\n');

    const addProductToCartForms =
      productsParent.querySelectorAll('.add-product-to-cart-form') || [];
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

    $('.product-item-link').matchHeight();
    $('.product-item-unit').matchHeight();

    if (state.total_pages > 1) {
      const ul = document.createElement('ul');
      ul.classList.add('pagination');

      const lis = new Array(state.total_pages).fill('').map((u, idx) => {
        const number = idx + 1;
        const buildLi = (number) => ({
          active: `<li class="page-item active"><span class="page-link">${number}</span></li>`,
          normal: `<li class="page-item"><a href="${number}" class="page-link">${number}</a></li>`,
        });
        return buildLi(number)[number === state.current_page ? 'active' : 'normal'];
      });

      ul.innerHTML = lis.join('\n');
      paginationParent.append(ul);
    }
  };

  // On pagination click
  paginationParent.addEventListener('click', (e) => {
    if (e.target.tagName.toLowerCase() === 'a') {
      e.preventDefault();
      state.current_page = Number(e.target.getAttribute('href'));
      fetchAndRenderProducts(true);
    }
  });

  // Serialize from object
  const serializeFromObject = (obj) => {
    return Object.entries(obj)
      .map(([key, value]) => {
        return `${key}=${value}`;
      }, '')
      .join('&');
  };

  // Fetch and render products
  const fetchAndRenderProducts = (scrolled = false) => {
    // Set loading true
    if (scrolled) {
      $('html, body').animate(
        {
          scrollTop: $('#products').offset().top - 150,
        },
        500,
      );
    }

    setLoading(true);

    // тут правки
    let required = null

    if (isCategory) {
      var { category_id, _token, ...params } = Object.fromEntries(new FormData(form))
      required = serializeFromObject({
        category_id,
        _token,
        ...state.sort,
        page: state.current_page,
      });
    } else {
      var {search ,_token, params } = Object.fromEntries(new FormData(form));
      required = serializeFromObject({
        search,
        _token,
        ...state.sort,
        page: state.current_page,
      });
    }

    if (_.isEmpty(state.default_params)) {
      state.default_params = { ...params };
    }

    //const serializedParams = serializeFromObject(params);
    const serializedParams = serializeFromObject(state.params);

    const requestOptions = _.isEqual(state.default_params, params)
      ? required
      : `${required}${'&' + serializedParams}`;
    // const requestOptions = `${required}${'&' + serializedParams}`;
    console.log(requestOptions);
    
    // @@@ get products endpoint call
    $.post(route, requestOptions).done(function (response) {
      state.current_page = response.meta.current_page;
      state.total_pages = response.meta.last_page;
      state.products = response.data;

      $(window).trigger('product.grid', {products: state.products})
      $(window).on('view-price', showContactWithCompany)

      render(state);
      console.log(state, 'state')

      // for unauth
      $('body').on('click', '[data-micromodal-trigger="contact-with-company"]', e => {
        showContactWithCompany(e)
      })

      setLoading(false);
    });
  };

  const showContactWithCompany = (e, data) => {
    const btn = data?.target || e.target
    console.log(btn.dataset, 'btn')

    const contactWithCompanyForm = document.getElementById('contact-with-company-form'),
      productId = contactWithCompanyForm.querySelector('[name="product_id"]'),
      articleNumber = contactWithCompanyForm.querySelector('[name="article_number"]')

    productId.value = btn.dataset.productPrimaryId
    articleNumber.value = btn.dataset.articleNumberId

    MicroModal.show('contact-with-company', {
      disableFocus: true,
      onShow: () => {
        const phoneNumberInput = document.getElementById('phone_number');
        phoneNumberInput.type = "text";
        phoneNumberInput.focus();
        phoneNumberInput.setSelectionRange(phoneNumberInput.value.length, phoneNumberInput.value.length);
        phoneNumberInput.type = "number";
      },
      onClose: e => {
        document.getElementById('contact-with-company-form')
          .querySelector('input[name="phone_number"]')
          .value = '07'
        document.activeElement.blur();
      }
    })
  };

  // Form change
  const detectFieldTypeAndSetParams = (predicate, target, parentHiddenInput) => {
    if (predicate) {
      state.params = { ...state.params, [target.name]: target.value };
    } else {
      //  ..._.omit(state.params, [target.name, parentHiddenInput.name]),
      state.params = {
        ..._.omit(state.params, [target.name]),
      };
    }
  };

  form.addEventListener('change', (e) => {
    e.preventDefault();
    const { target } = e;
    const parentHiddenInput = target.closest('.box').querySelector('input[type="hidden"]');
    state.params = { ...state.params, [parentHiddenInput.name]: parentHiddenInput.value };

    if (target.type === 'checkbox') {
      detectFieldTypeAndSetParams(target.checked, target, parentHiddenInput);
    }
    if (target.type === 'text') {
      detectFieldTypeAndSetParams(target.value, target, parentHiddenInput);
    }
    if (target.tagName.toLowerCase() === 'select') {
      detectFieldTypeAndSetParams(target.value, target, parentHiddenInput);
    }

    fetchAndRenderProducts(false);
  });

  // Range
  const rangeFilters = $('.js-range-filter');
  if (rangeFilters.length) {
    rangeFilters.each(function () {
      const parent = $(this).parent();
      $(this).ionRangeSlider({
        skin: 'round',
        type: 'double',
        grid: true,
        step: '0.1',
        onFinish: _.debounce(function (e) {
          const minHidden = parent.find('[data-filter-range="min"]');
          const maxHidden = parent.find('[data-filter-range="max"]');
          minHidden.val(e.from);
          maxHidden.val(e.to);
          const parentHiddenInput = parent.find('input[type="hidden"]');
          if (e.from === e.min && e.to === e.max) {
            state.params = {
              ..._.omit(state.params, [
                parentHiddenInput.attr('name'),
                minHidden.attr('name'),
                maxHidden.attr('name'),
              ]),
            };
          } else {
            state.params = {
              ...state.params,
              [parentHiddenInput.attr('name')]: parentHiddenInput.val(),
              [minHidden.attr('name')]: e.from,
              [maxHidden.attr('name')]: e.to,
            };
          }
          fetchAndRenderProducts(false);
        }, 1000),
        onUpdate: function (e) {
          parent.find('[data-filter-range="min"]').val(e.from);
          parent.find('[data-filter-range="max"]').val(e.to);
        },
      });
    });
  }

  // Reset
  const resetButton = document.querySelector('button[type="reset"]');
  if (exists(resetButton)) {
    resetButton.addEventListener('click', () => {
      form.reset();
      rangeFilters.each(function () {
        $(this).data('ionRangeSlider').reset();
      });
      fetchAndRenderProducts(false);
    });
  }

  // Sort change
  sortSelect.addEventListener('change', () => {
    state.sort = JSON.parse(sortSelect.value);
    fetchAndRenderProducts(false);
  });

  // On load
  $(function() {
    fetchAndRenderProducts(false);
  })
}
