import { exists } from '../helpers';
import { english as English } from '../vendors/flatpickr/i10n/default.min.js';
import { Swedish } from '../vendors/flatpickr/i10n/sv.min.js';
import { Polish } from '../vendors/flatpickr/i10n/pl.js';
import { Russian } from '../vendors/flatpickr/i10n/ru.js';
import monthSelect from 'flatpickr/dist/plugins/monthSelect';
import weekSelect from 'flatpickr/dist/plugins/weekSelect/weekSelect';
import dayjs from 'dayjs';
import moment from 'moment';

const locales = {
  en: English,
  sv: Swedish,
  pl: Polish,
  ru: Russian,
};
locales.en.firstDayOfWeek = 1;
const options = {
  locale: locales[document.documentElement.getAttribute('lang')],
  dateFormat: 'Y-m-d',
  disableMobile: true,
};
if (exists(document.querySelectorAll('input.datepicker'))) {
  const datePickers = document.querySelectorAll('input.datepicker');
  datePickers.forEach((datePicker) => {
    flatpickr(datePicker, {
      ...options,
    });
  });
}
const minDate = () => {
  const date = dayjs();
  return date.hour() >= 16 ? date.add(1, 'day').format() : date.format();
};
if (exists(document.querySelectorAll('input.datepicker-delivery'))) {
  const datePickers = document.querySelectorAll('input.datepicker-delivery');
  datePickers.forEach((datePicker) => {
    flatpickr(datePicker, {
      ...options,
      minDate: minDate(),
      defaultDate: localStorage.getItem('delivery_date'),
      onOpen(selectedDates, dateStr, instance) {
        instance.set('minDate', minDate());
        instance.open();
      },
    });
  });
}
if (exists(document.querySelectorAll('input.datepicker-delivery-time'))) {
  const timePickerMinTime = '7:30';
  const timePickerMaxTime = '15:30';
  const timePickerFormat = 'H:i';
  const timePickers = document.querySelectorAll('input.datepicker-delivery-time');
  timePickers.forEach((timePickers) => {
    flatpickr(timePickers, {
      enableTime: true,
      noCalendar: true,
      dateFormat: timePickerFormat,
      time_24hr: true,
      minTime: timePickerMinTime,
      maxTime: timePickerMaxTime,
      disableMobile: true,
    });
  });
}

// for police datepicker
if (document.querySelectorAll('input.datepicker-police').length == 2 &&
    document.querySelectorAll('input.timepicker-police').length == 2   ) {
  const datePickers = document.querySelectorAll('input.datepicker-police');
  datePickers.forEach((datePicker) => {
    flatpickr(datePicker, {
      ...options,
      locale: locales[document.documentElement.getAttribute('lang')],
      maxDate: 'today',
      altInput: true,
      altFormat: 'Y-m-d',
      allowInput: true,
    });
  });

  const firstTime = $($('.timepicker-police')[0])
  const secondTime = $($('.timepicker-police')[1])
  const timePickersState = { firstTime: '', secondTime: '' }
  const timePickerFormat = 'H:i';

  const makeDefaultTimepickers = () => {
    firstTime.timepicker({
      timeFormat: timePickerFormat,
      step: 30,
      minTime: '6',
      maxTime: '16:30',
      dynamic: false,
      dropdown: true,
      scrollbar: true,
      appendTo: function (item) {
        return item.parent();
      },
    }).on('change', function (e) {
      const time = e.target.value;

      if (!time) {
        return
      }

      if (time !== timePickersState.firstTime) {
        firstTimeHendler(time)
        timePickersState.firstTime = time
      }
    });

    secondTime.timepicker({
      timeFormat: timePickerFormat,
      step: 30,
      minTime: '6',
      maxTime: '16:30',
      dynamic: false,
      dropdown: true,
      scrollbar: true,
      appendTo: function (item) {
        return item.parent();
      },
    }).on('change', function (e) {
      const time = e.target.value;
      if (!time) {
        return
      }
      if (time !== timePickersState.secondTime) {
        secondTimeHendler(time)
        timePickersState.secondTime = time
      }
    });
  }

  makeDefaultTimepickers()

  const firstTimeHendler = (time) => {
    if ( (datePickers[0].value === datePickers[1].value) &&
      (datePickers[0].value !== null && datePickers[0].value !== '' && datePickers[0].value !== 'undefined') ) {

      secondTime.timepicker('option', 'minTime', time);
    } else {
      secondTime.timepicker('option', 'minTime', '06:00')
      secondTime.timepicker('option', 'maxTime', '16:30')
    }
  }

  const secondTimeHendler = (time) => {
    if ( (datePickers[0].value === datePickers[1].value) &&
      (datePickers[0].value !== null && datePickers[0].value !== '' && datePickers[0].value !== 'undefined') ) {

      firstTime.timepicker('option', 'maxTime', time);
    } else {
      firstTime.timepicker('option', 'minTime', '06:00')
      firstTime.timepicker('option', 'maxTime', '16:30')
    }
  }

  const firstHandler = () => {
    const defaultDate = datePickers[1].value ? datePickers[1].value : 'today'

    flatpickr(datePickers[1], {
      locale: locales[document.documentElement.getAttribute('lang')],
      defaultDate: defaultDate,
      disableMobile: 'true',
      minDate: datePickers[0].value,
      maxDate: 'today',
      altInput: true,
      altFormat: 'Y-m-d',
      allowInput: true,
    })
  }

  const secondHandler = () => {
    flatpickr(datePickers[0], {
      locale: locales[document.documentElement.getAttribute('lang')],
      disableMobile: 'true',
      maxDate: datePickers[1].value,
      altInput: true,
      altFormat: 'Y-m-d',
      allowInput: true,
    })
  }

  datePickers[0].addEventListener('change', e => {
    firstHandler()
    firstTimeHendler()
    secondTimeHendler()
  })

  datePickers[1].addEventListener('change', e => {
    secondHandler()
    firstTimeHendler()
    secondTimeHendler()
  })
}


if (exists(document.querySelectorAll('input.meet-calendar'))) {
  const timePickers = document.querySelectorAll('input.meet-calendar');
  timePickers.forEach((timePickers) => {
    flatpickr(timePickers, {
      locale: locales[document.documentElement.getAttribute('lang')],
      dateFormat: 'Y-m-d',
      enableTime: true,
      minDate: '2021-08-01',
      disableMobile: 'true',
      maxDate: '2021-08-31',
      minTime: '7:30',
      maxTime: '17:30',
    });
  });
}


// day date filter

if (document.querySelectorAll('input.datepicker-seller-stats-day').length > 0) {
  const sellerDayPickers = document.querySelectorAll('input.datepicker-seller-stats-day');
  sellerDayPickers.forEach(item => {
    flatpickr(item, {
      locale: locales[document.documentElement.getAttribute('lang')],
      dateFormat: "Y-m-d",
      disableMobile: 'true',
      minDate: '2020-01-01',
      maxDate: 'today',
    });
  });

}

// month date filter

if (document.querySelectorAll('input.datepicker-seller-stats').length > 0) {
  console.log('a');
  const sellerMonthPickers = document.querySelectorAll('input.datepicker-seller-stats');
  sellerMonthPickers.forEach(item => {
    flatpickr(item, {
      locale: locales[document.documentElement.getAttribute('lang')],
      // plugins: [
      //   new monthSelect({
      //     shorthand: false,
      //     dateFormat: "Y-m-d"
      //   })
      // ],
      dateFormat: "Y-m",
      disableMobile: 'true',
      minDate: '2020-01-01',
      maxDate: 'today',
    });
  });

  const firstHandler = () => {
    const defaultDate = sellerMonthPickers[1].value ? sellerMonthPickers[1].value : 'today'

    flatpickr(sellerMonthPickers[1], {
      locale: locales[document.documentElement.getAttribute('lang')],
      // plugins: [
      //   new monthSelect({
      //     shorthand: true,
      //     dateFormat: "Y-m-d"
      //   })
      // ],
      dateFormat: "Y-m",
      defaultDate: defaultDate,
      disableMobile: 'true',
      minDate: sellerMonthPickers[0].value,
      maxDate: 'today',
    })
  }

  const secondHandler = () => {
    flatpickr(sellerMonthPickers[0], {
      locale: locales[document.documentElement.getAttribute('lang')],
      // plugins: [
      //   new monthSelect({
      //     shorthand: true,
      //     dateFormat: "Y-m-d"
      //   })
      // ],
      dateFormat: "Y-m",
      disableMobile: 'true',
      minDate: '2020-01-01',
      maxDate: sellerMonthPickers[1].value,
    })
  }

  sellerMonthPickers[0].addEventListener('change', e => {
    firstHandler()
  })

  sellerMonthPickers[1].addEventListener('change', e => {
    secondHandler()
  })

  const minus1 = document.getElementById('minus_1')
  const minus2 = document.getElementById('minus_2')
  const plus1 = document.getElementById('plus_1')
  const plus2 = document.getElementById('plus_2')

  minus1.addEventListener('click', () => {
    if (sellerMonthPickers[0].value) {
      const date = moment(sellerMonthPickers[0].value, 'YYYY-MM').subtract(1, 'months')

      if (!date.isBefore(moment('2020-01', 'YYYY-MM'))) {
        sellerMonthPickers[0].value = date.format('YYYY-MM')
        firstHandler()
      }
    } else {
      sellerMonthPickers[0].value = moment().format('YYYY-MM')
      sellerMonthPickers[1].value = moment().format('YYYY-MM')
    }
  })

  plus1.addEventListener('click', () => {
    if (sellerMonthPickers[0].value) {
      const date = moment(sellerMonthPickers[0].value, 'YYYY-MM').add(1, 'months')

      if (!date.isAfter(moment(sellerMonthPickers[1].value, 'YYYY-MM'))) {
        sellerMonthPickers[0].value = date.format('YYYY-MM')
        firstHandler()
      }
    } else {
      sellerMonthPickers[0].value = moment().format('YYYY-MM')
      sellerMonthPickers[1].value = moment().format('YYYY-MM')
    }
  })

  minus2.addEventListener('click', () => {
    if (sellerMonthPickers[1].value) {
      const date = moment(sellerMonthPickers[1].value, 'YYYY-MM').subtract(1, 'months')

      if (!date.isBefore(moment(sellerMonthPickers[0].value, 'YYYY-MM'))) {
        sellerMonthPickers[1].value = date.format('YYYY-MM')
        secondHandler()
      }
    } else {
      sellerMonthPickers[0].value = moment().format('YYYY-MM')
      sellerMonthPickers[1].value = moment().format('YYYY-MM')
    }
  })

  plus2.addEventListener('click', () => {
    if (sellerMonthPickers[1].value) {
      const date = moment(sellerMonthPickers[1].value, 'YYYY-MM').add(1, 'months')

      if (!date.isAfter(moment())) {
        sellerMonthPickers[1].value = date.format('YYYY-MM')
        secondHandler()
      }
    } else {
      sellerMonthPickers[0].value = moment().format('YYYY-MM')
      sellerMonthPickers[1].value = moment().format('YYYY-MM')
    }
  })
}

if (document.querySelectorAll('input.datepicker-seller-stats-week').length > 0) {
  const sellerMonthPickers = document.querySelectorAll('input.datepicker-seller-stats-week');
  sellerMonthPickers.forEach(item => {
    flatpickr(item, {
      locale: locales[document.documentElement.getAttribute('lang')],
      plugins: [
        new weekSelect({})
      ],
      disableMobile: 'true',
      minDate: '2020-01-01',
      maxDate: 'today',
    });
  });

  const firstHandler = () => {
    let defaultDate = sellerMonthPickers[1].value ? sellerMonthPickers[1].value : getCurFriday(moment().format('YYYY-MM-DD'))
      defaultDate = moment(defaultDate, 'YYYY-MM-DD').isAfter(moment()) ? 'today' : defaultDate

    flatpickr(sellerMonthPickers[1], {
      locale: locales[document.documentElement.getAttribute('lang')],
      plugins: [
        new weekSelect({})
      ],
      defaultDate: defaultDate,
      disableMobile: 'true',
      minDate: sellerMonthPickers[0].value,
      maxDate: 'today',
    })
  }

  const secondHandler = () => {
    flatpickr(sellerMonthPickers[0], {
      locale: locales[document.documentElement.getAttribute('lang')],
      plugins: [
        new weekSelect({})
      ],
      disableMobile: 'true',
      minDate: '2020-01-01',
      maxDate: sellerMonthPickers[1].value,
    })
  }

  const getCurMonday = (someDay) => {
    const date = new Date(someDay)
    const monday = date.getDay() !== 0 ?
      moment(someDay, 'YYYY-MM-DD').subtract(date.getDay() - 1, 'days') :
      moment(someDay, 'YYYY-MM-DD').subtract(6, 'days')
    return monday.isBefore('2020-01-01') ? '2020-01-01' : monday.format('YYYY-MM-DD')
  }

  const getCurFriday = (someDay) => {
    const date = new Date(someDay)
    let friday = ''
    if (date.getDay() > 5 || date.getDay() == 0) {
      const delta = (date.getDay() == 0) ? -2 : -1
      friday = moment(someDay, 'YYYY-MM-DD').add(delta, 'days').format('YYYY-MM-DD')
    } else if (date.getDay() < 5 && date.getDay() > 0) {
      const delta = 5 - date.getDay()
      friday = moment(someDay, 'YYYY-MM-DD').add(delta, 'days').format('YYYY-MM-DD')
    } else {
      friday = someDay
    }

    return friday
  }

  sellerMonthPickers[0].addEventListener('change', e => {
    sellerMonthPickers[0].value = getCurMonday(sellerMonthPickers[0].value)
    firstHandler()
  })

  sellerMonthPickers[1].addEventListener('change', e => {
    sellerMonthPickers[1].value = getCurFriday(sellerMonthPickers[1].value)
    secondHandler()
  })

  const minus1 = document.getElementById('week_minus_1')
  const minus2 = document.getElementById('week_minus_2')
  const plus1 = document.getElementById('week_plus_1')
  const plus2 = document.getElementById('week_plus_2')

  const fromatOfDate = 'YYYY-MM-DD'

  minus1.addEventListener('click', () => {
    if (sellerMonthPickers[0].value) {
      const date = moment(sellerMonthPickers[0].value, fromatOfDate).subtract(7, 'days')
      if (!date.isBefore(moment('2020-01-01', fromatOfDate))) {
        sellerMonthPickers[0].value = date.format(fromatOfDate)
        firstHandler()
      }
    } else {
      sellerMonthPickers[0].value = getCurMonday(moment().format(fromatOfDate))
      sellerMonthPickers[1].value = getCurFriday(moment().format(fromatOfDate))
    }
  })

  plus1.addEventListener('click', () => {
    if (sellerMonthPickers[0].value) {
      const date = moment(sellerMonthPickers[0].value, fromatOfDate).add(7, 'days')
      if (!date.isAfter(moment(sellerMonthPickers[1].value, fromatOfDate))) {
        sellerMonthPickers[0].value = date.format(fromatOfDate)
        firstHandler()
      }
    } else {
      sellerMonthPickers[0].value = getCurMonday(moment().format(fromatOfDate))
      sellerMonthPickers[1].value = getCurFriday(moment().format(fromatOfDate))
    }
  })

  minus2.addEventListener('click', () => {
    if (sellerMonthPickers[1].value) {
      const date = moment(sellerMonthPickers[1].value, fromatOfDate).subtract(7, 'days')
      if (!date.isBefore(moment(sellerMonthPickers[0].value, fromatOfDate))) {
        sellerMonthPickers[1].value = date.format(fromatOfDate)
        secondHandler()
      }
    } else {
      sellerMonthPickers[0].value = getCurMonday(moment().format(fromatOfDate))
      sellerMonthPickers[1].value = getCurFriday(moment().format(fromatOfDate))
    }
  })

  plus2.addEventListener('click', () => {
    if (sellerMonthPickers[1].value) {
      const date = moment(sellerMonthPickers[1].value, fromatOfDate).add(7, 'days')
      if (!date.isAfter(moment())) {
        sellerMonthPickers[1].value = date.format(fromatOfDate)
        secondHandler()
      }
    } else {
      sellerMonthPickers[0].value = getCurMonday(moment().format(fromatOfDate))
      sellerMonthPickers[1].value = getCurFriday(moment().format(fromatOfDate))
    }
  })
}

if (exists(document.querySelectorAll('input.crm-filter-datepicker'))) {
  const datePickers = document.querySelectorAll('input.crm-filter-datepicker');
  datePickers.forEach((datePicker) => {
    flatpickr(datePicker, {
      ...options,
    });
  });
}

if ($('[data-todo-calendar]').length != 0) {

}
