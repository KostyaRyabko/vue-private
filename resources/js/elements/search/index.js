import { debounce } from 'lodash';
import WatchJS from 'melanke-watchjs';
import { exists } from '../../helpers';
import { quantityAddControls } from '../quantity-with-controls';
import { onAddToCart } from '../cart';
import { addPackageToCartTemplate, addProductToCartTemplate } from './templates';

const watch = WatchJS.watch;

if (exists(document.getElementById('search-form'))) {
  const els = {
    form: document.getElementById('search-form'),
    autocomplete: document.getElementById('search-autocomplete'),
    showMore: document.getElementById('search-autocomplete-show-more'),
    result: document.getElementById('search-autocomplete-result'),
    input: document.getElementById('search-input'),
    empty: document.getElementById('search-autocomplete-empty'),
  };

  const windowOnClickHideResults = (e) => {
    if (!e.target.closest('.search-box') && !e.target.closest('#open-search-bar')) {
      hideAutocomplete();
    }
  };

  const hideAutocomplete = () => {
    els.autocomplete.style.display = 'none';
    window.removeEventListener('click', windowOnClickHideResults);
  };

  const showAutocomplete = () => {
    els.autocomplete.style.dispaly = 'block';
    window.addEventListener('click', windowOnClickHideResults);
  };

  const state = {
    loading: false,
    value: '',
    result: { products: [], categories: [] },
    resultCount: 0,
    showItems: 6,
  };

  els.input.addEventListener('focus', () => {
    render(state);
  });

  function allIndexesOf(searchStr, str, caseSensitive) {
    const searchStrLen = searchStr.length;
    if (searchStrLen === 0) {
      return [];
    }
    let startIndex = 0;
    let index;
    const indices = [];
    if (!caseSensitive) {
      str = str.toLowerCase();
      searchStr = searchStr.toLowerCase();
    }
    while ((index = str.indexOf(searchStr, startIndex)) > -1) {
      indices.push(index);
      startIndex = index + searchStrLen;
    }
    return indices;
  }

  const markText = (str, length, indexes) => {
    let marked = str;
    String.prototype.splice = function (idx, rem, str) {
      return this.slice(0, idx) + str + this.slice(idx + Math.abs(rem));
    };
    indexes.reverse().forEach((idx) => {
      marked = marked.splice(idx + length, 0, '</mark>').splice(idx, 0, '<mark>');
    });
    return marked;
  };

  const render = (state) => {
    if (state.value) {
      showAutocomplete();
    } else {
      hideAutocomplete();
    }

    els.autocomplete.style.display = state.value ? 'block' : 'none';
    els.showMore.querySelector('span').textContent = ` (${state.resultCount})`;
    els.showMore.style.display = state.resultCount > state.showItems ? 'block' : 'none';
    els.empty.style.display = state.value && state.resultCount === 0 ? 'block' : 'none';
    els.result.innerHTML = '';

    const user = els.result.dataset.user ? JSON.parse(els.result.dataset.user) : null;
    const customerId = els.result.dataset.customerId;

    let productsHTML = [];

    if (state.result.products.length) {
      productsHTML = state.result.products.slice(0, state.showItems).map((item) => {
        const link = `${els.form.dataset.productPageRoute}/${item.slug ? item.slug : item.id}`;
        const markedName = markText(item.name, state.value.length, allIndexesOf(state.value, item.name));

        let priceAndCartHtml = '';

        if (
          item.authUser &&
          (user.role !== 'seller' || !['', undefined, null].includes(customerId)) &&
          customerId != -1
        ) {
          if (!item.is_package) {
            let tooltipText = item.is_tool ? `<span class="tooltiptext">kr/${item.price_display_tooltip}</span>` : '';
            priceAndCartHtml = `<strong class="tooltip">${item.user_price} kr/${item.price_display}`
                + tooltipText + `</strong>`;
            priceAndCartHtml += addProductToCartTemplate(item, els.result.dataset.addProductToCartUrl);
          } else {
            let price = 0;

            item.elements.forEach((p) => {
              price += parseFloat(p.user_price.replace(',', '.')) * parseFloat(p.amount);
            });

            price = new Intl.NumberFormat('sv-SE', { maximumFractionDigits: 2, minimumFractionDigits: 2 }).format(
              price,
            );

            priceAndCartHtml = `
              <strong>
                ${price} kr/${item.elements[0]?.price_display ?? item.price_display}
              </strong>
            `;

            priceAndCartHtml += addPackageToCartTemplate(item, els.result.dataset.addPackageToCartUrl);
          }
        }

        let quantityHtml = item.quantity_per_package > 1 ? `<span class="item-quantity_per_package">${item.quantity_per_package} st/fp</span>` : '';

        return `
          <li>
            <a href="${link}">
              <img src="${item.image}" alt="">
              <span>${markedName}</span>
              ${quantityHtml}
            </a>
            ${priceAndCartHtml}
          </li>
        `;
      });
    }

    let categoriesHTML = [];
    if (state.result.categories.length) {
      categoriesHTML = state.result.categories.slice(0, 4).map((item) => {
        const link = `${els.form.dataset.categoryRoute}/${item.slug ? item.slug : item.id}`;
        const markedName = markText(item.name, state.value.length, allIndexesOf(state.value, item.name));

        return `<li><a href="${link}"><img src="${item.image}" alt="${item.name}"><span>${markedName}</span></a>`;
      });
    }

    productsHTML =
      productsHTML.length > 0
        ? `<li class="search-autocomplete-result-divider"> ${els.result.dataset.products} </li>` + productsHTML.join('')
        : '';

    categoriesHTML =
      categoriesHTML.length > 0
        ? `<li class="search-autocomplete-result-divider"> ${els.result.dataset.categories} </li>` +
          categoriesHTML.join('')
        : '';

    els.result.innerHTML = productsHTML + categoriesHTML;

    els.result.querySelectorAll('.add-product-to-cart-form').forEach((item) => {
      item.addEventListener('submit', onAddToCart);
      quantityAddControls(item.querySelector('.quantity-controls'));
    });
  };

  watch(state, 'loading', () => {
    els.autocomplete.classList[state.loading ? 'add' : 'remove']('is-loading');
  });

  watch(state, 'result', () => {});

  const onInput = () => {
    state.value = els.input.value;
    if (state.value) {
      state.loading = true;

      render(state);
      const lang = $('html').attr('lang');
      const url = lang === 'sv' ?  '/ajax-search' : '/' + lang + '/ajax-search';
      axios
        .post(url, {
          search: state.value,
        })
        .then((response) => {
          state.result.categories = state.value ? response.data.categories : [];
          state.result.products = state.value ? response.data.products : [];
          state.resultCount = state.value ? Number(response.data.products.length) : 0;
          render(state);
          state.loading = false;
        });
    } else {
      state.result.categories = [];
      state.result.products = [];
      state.resultCount = 0;

      render(state);
      state.loading = false;
    }
  };

  els.input.addEventListener('input', debounce(onInput, 500));
  const openOverlay = $('#searchBar');
  if (openOverlay.hasClass('overlay-none')) {
    $('#open-search-bar').click(() => {
      openOverlay.removeClass('overlay-none');
      openOverlay.addClass('active');
      openOverlay.addClass('overlay');
      render(state);
      $('#search-input').focus();
      if ($('#search-input').val()) {
        debounce(onInput, 500);
      }
    });
  }
  if ($(window).width() < 587) {
    setTimeout(function () {
      document.getElementById('search-input').focus();
    }, 2000);
  }
  $('#searchOff').click(() => {
    openOverlay.removeClass('overlay');
    openOverlay.addClass('overlay-none');
    render(state);
  });

  $(document).click(function (e) {
    if ($('.searchform-overlay').hasClass('header-search-active')) {
      if (!$('#search-form').is(e.target) && !$('input').is(e.target) && !$('#open').is(e.target)) {
        $('.searchform-overlay').removeClass('header-search-active');
      }
    }
  });
  $('#searchBar').click(function (e) {
    var clicked = $(e.target);
    if (
      !clicked.is('#search-input') &&
      !clicked.parents().is('.search-autocomplete-form') &&
      !clicked.parents().is('#search-autocomplete')
    ) {
      openOverlay.removeClass('overlay');
      openOverlay.addClass('overlay-none');
    }
  });
}
