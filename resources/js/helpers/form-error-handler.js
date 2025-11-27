/**
 * @param {string|object} form - selector or DOM object
 * @param {object} errorList
 */
export function setFormErrors(form, errorList) {
  const $form = jQuery(form);

  Object.keys(errorList).forEach((key) => {
    const $input = $form.find(`[name=${key}]`);

    $input.addClass('has-error');

    // TODO: add translations for validation and uncomment
    /*$input.after(`<div class="form-input-error text-danger"><small>${errorList[key].join(' ')}</small></div>`);*/
  });
}

/**
 * @param {string|object} form - selector or DOM object
 */
export function flushFormErrors(form) {
  const $form = jQuery(form);

  $form.find('.has-error').removeClass('has-error');
  $form.find('.form-input-error').remove();
}
