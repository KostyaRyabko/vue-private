import { exists } from '../helpers';

if (exists(document.querySelectorAll('[data-match-width]'))) {
  const elements = document.querySelectorAll('[data-match-width]');
  const groups = [...elements].reduce((acc, element) => {
    const name = element.dataset.matchWidth;
    acc[name] = _.has(acc, name) ? [...acc[name], element] : [element];
    return acc;
  }, {});
  const widths = _.entries(groups).reduce((acc, group) => {
    acc[group[0]] = group[1].reduce((width, { clientWidth }) => {
      return width > clientWidth ? width : clientWidth;
    }, 0);
    return acc;
  }, {});
  Object.entries(widths).forEach(([name, width]) => {
    const elements = document.querySelectorAll(`[data-match-width="${name}"]`);
    elements.forEach((element) => {
      element.style.width = `${width + 1}px`;
    });
  });
}
