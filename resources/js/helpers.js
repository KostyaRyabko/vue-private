import moment from 'moment';

export const exists = (element) => {
  return typeof element !== 'undefined' && element !== null;
};

export const getTrans = (name) =>
  document.querySelector(`input[type="hidden"][name="__lang['${name}']"]`).value;

export const serialize = (form) => {
  const serialized = [];
  for (let i = 0; i < form.elements.length; i++) {
    const field = form.elements[i];
    if (
      !field.name ||
      field.disabled ||
      field.type === 'file' ||
      field.type === 'reset' ||
      field.type === 'submit' ||
      field.type === 'button'
    )
      continue;
    if (field.type === 'select-multiple') {
      for (let n = 0; n < field.options.length; n++) {
        if (!field.options[n].selected) continue;
        serialized.push(
          encodeURIComponent(field.name) + '=' + encodeURIComponent(field.options[n].value),
        );
      }
    } else if ((field.type !== 'checkbox' && field.type !== 'radio') || field.checked) {
      serialized.push(encodeURIComponent(field.name) + '=' + encodeURIComponent(field.value));
    }
  }

  return serialized.join('&');
};

const widthOfDate = () => {
  let width = 50
  switch($('html').attr('lang')) {
    case 'sv':
      width = 65
      break;
    case 'en':
      width = 90
      break;
    case 'pl':
      width = 95
      break;
    case 'ru':
      width = 100
      break;
  }
  return width;
}

export const dateFormat = (container, inputDate, countOfDates, format = 'dddd DD MMMM') => {
  moment.locale($('html').attr('lang'))
  inputDate = `${inputDate}-${moment().format('YYYY')}`
  let mobileFormat = moment(inputDate, 'MM-DD-YYYY').format('DD/MM')
  let monentDate = moment(inputDate, 'MM-DD-YYYY').format(format)
  monentDate = monentDate.split(' ')
    let day = monentDate[0].split('')
    day[0] = day[0].toUpperCase()
    monentDate[0] = day.join('')
  monentDate[1] = Number(monentDate[1])
  monentDate = `${monentDate[1]} ${monentDate[2]} \n ${monentDate[0]}`

  const totalLabelsWidth = Number(countOfDates) * widthOfDate()

  return container.offsetWidth < totalLabelsWidth ? mobileFormat : monentDate
}

export const сhooseAllChecboxes = () => {
  const сhooseAllChB = document.getElementById('сhoose-all')

  if (сhooseAllChB) {
    сhooseAllChB.addEventListener('input', () => {
      const checkboxes = document.querySelectorAll('input[type="checkbox"]') // .length = n
      const mobileLabels = document.querySelectorAll('[data-checkbox-id]')   // .length = n - 1
      const flag = сhooseAllChB.checked
      for (let i = 1; i < checkboxes.length; i++) {
        if (checkboxes[i].getAttribute("id") === "add-custom") {
          continue
        }
        checkboxes[i].checked = flag
        if (mobileLabels[i-1]) {
          mobileLabels[i-1].classList[flag ? 'add' : 'remove']('is-checked')
        }
      }
    })
  }
}

export const showOrHideTbTgBlock = () => {
  if(exists(document.getElementById('show-tb-tg'))) {
    const btnShowMore = document.getElementById('show-tb-tg')
    const tbTgBlock = document.getElementById('tb-tg')

    btnShowMore.addEventListener('click', () => {
      moreTbTgToggle(tbTgBlock)
    })
  }

  const moreTbTgToggle = container => {
    const btnShowMore = document.getElementById('show-tb-tg')
    if (!container.classList.contains('show-tb-tg')) {
      showTbTgBlock(container)
      btnShowMore.innerHTML = `${btnShowMore.dataset.hide} <img src="/assets/images/heroicons/outline/caret-up.svg" class="heroicon" alt="">`
    } else {
      hideTbTgBlock(container)
      btnShowMore.innerHTML = `${btnShowMore.dataset.showMore} <img src="/assets/images/heroicons/outline/caret-down.svg" class="heroicon" alt="">`
    }
  }

  const showTbTgBlock = (container) => {
    container.classList.add('show-tb-tg')
  }

  const hideTbTgBlock = (container) => {
    container.classList.remove('show-tb-tg')
  }
}

export function hexToRGBA(hex, alpha) {
  let r = parseInt(hex.slice(1, 3), 16),
    g = parseInt(hex.slice(3, 5), 16),
    b = parseInt(hex.slice(5, 7), 16);

  if (alpha) {
    return "rgba(" + r + ", " + g + ", " + b + ", " + alpha + ")";
  } else {
    return "rgb(" + r + ", " + g + ", " + b + ")";
  }
}


export function setModalDisabledOnSubmit(modalId, isMakeDisabled = true) {
  const modal = document.getElementById(modalId)

  const modalMainBlock = modal.querySelector('main'),
    modalFooterBlock = modal.querySelector('footer')

  if (isMakeDisabled) {
    modalMainBlock.classList.add('disabled-block')
    modalFooterBlock.classList.add('disabled-block')
  } else {
    modalMainBlock.classList.remove('disabled-block')
    modalFooterBlock.classList.remove('disabled-block')
  }

}
