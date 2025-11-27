const whiteTextColor = '#FFF',
      blackTextColor = '#000',
      defaultBGColor = '#666';

const shippingColorMap = JSON.parse(document.getElementById('shippingColorMap').textContent);

/**
 * @param {int|string|null} shippingId
 */
export const getOrderBGColorByShippingId = (shippingId) => {
  if (shippingId && shippingColorMap[shippingId] !== undefined) {
    return shippingColorMap[shippingId].background;
  }

  return defaultBGColor;
};

/**
 * @param {int|string|null} shippingId
 */
export const getOrderTextColorByShippingId = (shippingId) => {
  if (shippingId && shippingColorMap[shippingId] !== undefined) {
    return shippingColorMap[shippingId].textColor;
  }

  return whiteTextColor;
};