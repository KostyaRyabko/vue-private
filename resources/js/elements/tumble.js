import { exists } from '../helpers';

if (exists(document.querySelectorAll('.tumble'))) {
  const tumbles = document.querySelectorAll('.tumble');

  tumbles.forEach((tumble) => {
    const trigger = tumble.querySelector('[data-tumble-trigger]');
    const list = document.querySelector(`[data-tumble-list='${trigger.dataset.tumbleTrigger}']`);
    trigger.addEventListener('click', (e) => {
      e.preventDefault();
    });
    trigger.addEventListener('focus', () => {
      list.style.display = 'flex';
    });
    trigger.addEventListener('blur', () => {
      setTimeout(() => {
        list.style.display = 'none';
      }, 300);
    });
  });
}
