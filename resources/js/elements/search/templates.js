const lang = $('html').attr('lang')

const viewItemButtonText = {
  en: 'View item ',
  sv: 'Visa produkt',
  ru: 'Посмотреть товар',
  pl: 'Wyświetl pozycję',
};

export const addProductToCartTemplate = (product, formAction) => {
  const showUserPrice = product.show_only_user_price && product.belstroj_price !== null;

  return addToCartFormWrapper(product, formAction, `
    <input type="hidden" name="id" value="${ product.id }">
    <input type="hidden" name="article_number" value="${ product.article_number }">
    <input type="hidden" name="primary_id" value="${ product.primary_id }">
    <input type="hidden" name="name" value="${ product.name }">
    <input type="hidden" name="quantity_per_package" value="${ product.quantity_per_package }">
    <input type="hidden" name="sell_as" value="${ product.sell_as }">
    <input type="hidden" name="unit" value="${ product.unit }">
    <input type="hidden" name="cost_price" value="${ product.cost_price }">
    <input type="hidden" name="price" value="${ showUserPrice ? product.user_price : product.price }">
    <input type="hidden" name="discount" value="${ showUserPrice ? 0 : product.discount }">
  `);
};

export const addPackageToCartTemplate = (product, formAction) => {
  let formInputsHtml = '';

  product.elements.forEach((element, i) => {
    const showUserPrice = element.show_only_user_price && element.belstroj_price !== null;

    formInputsHtml += `
      <input type="hidden" name="package[${ i }][id]" value="${ element.id }">
      <input type="hidden" name="package[${ i }][article_number]" value="${ element.article_number }">
      <input type="hidden" name="package[${ i }][primary_id]" value="${ element.primary_id }">
      <input type="hidden" name="package[${ i }][price]" value="${ element.price }">
      <input type="hidden" name="package[${ i }][name]" value="${ element.name }">
      <input type="hidden" name="package[${ i }][cost_price]" value="${ element.cost_price }">
      <input type="hidden" name="package[${ i }][discount]" value="${ element.discount ? element.discount : 0 }">
      <input type="hidden" name="package[${ i }][quantity_per_package]" value="${ element.quantity_per_package }">
      <input type="hidden" name="package[${ i }][sell_as]" value="${ element.sell_as }">
      <input type="hidden" name="package[${ i }][unit]" value="${ element.unit }">
      <input type="hidden" name="package[${ i }][amount]" value="${ element.amount }">
    `
  });

  return addToCartFormWrapper(product, formAction, formInputsHtml);
};

const addToCartFormWrapper = (product, action, inputsHtml) => {
  if (product.type == 'Clothes') {
    return `<a href="${ product.product_url }" class="button is-extra-small is-success fz-extra-small ml-2" style="text-align: center;display: block;max-width: 180px;">${ viewItemButtonText[lang] }</a>`;
  } else {
    return `
      <form
        class="d-flex flex-column flex-sm-row align-items-sm-center add-product-to-cart-form ml-0 ml-lg-4 mt-1 mt-lg-0"
        action="${ action }"
      >
        ${ inputsHtml }

        <div class="d-flex align-items-center">
          <div class="d-flex align-items-center quantity-controls">
            <button type="button" class="sub button is-accent-weak is-extra-small fz-extra-small">-</button>
            <input
              class="form-input qty-input mx-2 is-extra-small fz-extra-small"
              name="qty"
              type="number"
              min="1"
              value="${ product.sell_as ? 1 : product.quantity_per_package }"
              data-step="${ product.sell_as ? 1 : product.quantity_per_package }"
              aria-label="Count"
              ${ product.sell_as_locked ? 'readonly' : '' }
              autocapitalize="off"
              autocomplete="off"
              required
            >
            <button type="button" class="add button is-accent-weak is-extra-small fz-extra-small">+</button>
          </div>
          <button type="submit" class="button is-extra-small is-success fz-extra-small ml-2">
            <i class="far fa-shopping-cart"></i>
          </button>
        </div>
      </form>
    `;
  }
};
