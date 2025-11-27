const createFormData = (obj) =>
  Object.keys(obj).reduce((formData, key) => {
    formData.append(key, obj[key]);
    return formData;
  }, new FormData());

const WebShop = {
  // Cart
  cart: {
    async get() {
      try {
        return await axios.get('cart/get-cart');
      } catch (error) {
        throw error;
      }
    },
    async addProduct(qty, ...data) {
      try {
        return await axios.post('cart/add-product', createFormData(...data, qty));
      } catch (error) {
        throw error;
      }
    },
    async addPackage(qty, ...data) {
      try {
        return await axios.post('cart/add-package', createFormData(...data, qty));
      } catch (error) {
        throw error;
      }
    },
    async remove(rowId) {
      try {
        return await axios.post('cart/remove-product', createFormData({ rowId }));
      } catch (error) {
        throw error;
      }
    },
    async update(rowId, qty) {
      try {
        return await axios.post('cart/change-amount-product', createFormData({ rowId, qty }));
      } catch (error) {
        throw error;
      }
    },
    async clear() {
      try {
        return await axios.post('cart/empty-cart');
      } catch (error) {
        throw error;
      }
    },
  },
};
window.WebShop = WebShop;
