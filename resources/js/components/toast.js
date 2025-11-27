window.cot = window.cot || {};

const toast = window.cot.toast = (text, type = 'info', options = {}) => {
  const colors = {
    success: '#EEFCF5',
    critic: '#FFDCDD',
    info: '#E0EEFF',
    warning: '#FFF6D3',
  };
  Toastify({
    text,
    position: 'right',
    backgroundColor: colors[type],
    duration: 1000,
    close: true,
    ...options,
  }).showToast();
};

export const toastSuccess = window.cot.toastSuccess = (text = '', options = {}) => {
  toast(text, 'success', {duration: 8000, ...options});
}

export const toastCritic = window.cot.toastCritic = (text = '', options = {}) => {
  toast(text, 'critic', {duration: 4000, ...options});
}

export const toastError = window.cot.toastError = (text = '', options = {}) => {
  toast(text, 'critic', {duration: 4000, ...options});
}

export const toastInfo = window.cot.toastInfo = (text = '', options = {}) => {
  toast(text, 'info', {duration: 4000, ...options});
}

export const toastWarning = window.cot.toastWarning = (text = '', options = {}) => {
  toast(text, 'warning', {duration: 4000, ...options});
}

export default toast;

