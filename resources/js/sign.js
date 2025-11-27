import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
// import _ from 'lodash';
import validator from 'validator';

window.Alpine = Alpine;
// window._ = _;
window.validator = validator;

Alpine.plugin(collapse);

// Preloader
window.addEventListener('load', () => {
  const DURATION = 400;
  const preloader = document.getElementById('preloader');
  if (preloader) {
    setTimeout(() => {
      document.body.classList.remove('overflow-hidden');
      preloader.style.transition = `${DURATION}ms`;
      preloader.style.opacity = '0';
      preloader.style.visibility = 'hidden';
      setTimeout(() => {
        preloader.style.display = 'none';
      }, DURATION);
    }, DURATION);
  }
});
