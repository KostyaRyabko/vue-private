import Alpine from 'alpinejs';
import _ from 'lodash';
import collapse from '@alpinejs/collapse';
import Splide from '@splidejs/splide';

import './http';
import './services';
import './elements';
import './layout';
import './components';

window.Alpine = Alpine;
window._ = _;
window.Splide = Splide;

Alpine.plugin(collapse);

window.addEventListener('load', () => {
  const { body } = document;
  if (body.classList.contains('is-loading')) {
    const preloader = document.querySelector('.preloader');
    setTimeout(() => {
      preloader.classList.add('d-none');
      body.classList.remove('is-loading');
    }, 50);
  }
});
