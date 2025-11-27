//import moment from moment;
const url = window.location.pathname
const divider = window.location.pathname.lastIndexOf('/')
const location = url.substring(divider)

let delivery_date = null,
  shipping = null
if (location === '/return-order') {
  delivery_date = 'r_delivery_date'
  shipping = 'r_shipping_kod'
} else {
  delivery_date = 'c_delivery_date'
  shipping = 'c_shipping_kod'
}

(function isPastTime() {
  const ls_Date = new Date(localStorage.getItem(delivery_date)),
    curDate = Date.now()

  if(ls_Date < curDate) {
    localStorage.setItem(delivery_date, '')
  }
}) ()

const shippingLogic = document.querySelector('[data-shipping-logic]');
const list = document.getElementById('shipping');

let holidays = list ? JSON.parse($('#shipping').attr('holidays')) : [];

// if is today and today is holiday day => next day is for limited delivery packages

const isMobile = () => window.innerWidth < 480;

if (isMobile) {
  let shippingTimePicker = $(
    '.form-input.datepicker-delivery-time.flatpickr-input.flatpickr-mobile',
  );

  console.log(shippingTimePicker, 'mobile picker wha');

  shippingTimePicker.attr('disabled', false);
}

const formatDate = (date) => new Intl.DateTimeFormat('en-US').format(date);

const getCurrentDate = () => {
  let currentDate = new Date();
  return moment(currentDate);
};

if (shippingLogic) {
  const LEVANL = 'LEVANL';
  const LEVDIR = 'LEVDIR';
  const LEVFRI = 'LEVFRI';
  const LEVTMWM = 'LEVTMWM';
  const LEVEXP = 'LEVEXP';
  const LEVSTOCK = 'LEVSTOCK';
  const LEVTID = 'LEVTID';
  const LEVSMART = 'LEVSMART';

  const RETANL = 'RETANL';
  const RETDIR = 'RETDIR';
  const RETFRI = 'RETFRI';
  const RETEXP = 'RETEXP';
  const RETTID = 'RETTID';
  const RETSMART = 'RETSMART';
  const LEVBYTE = 'LEVBYTE';

  const isSpecialShipping = () => $('#shipping').data('has-special-shipping') === 1;
  const holidaysMapped = holidays.map((date) => formatDate(new Date(date)));

  const onlyDate = (date) => {
    return moment(moment(date).format('YYYY-MM-DD'));
  };

  const isBeforeHour = (hour) => {
    return parseInt(getCurrentDate().format('HH')) < hour;
  };

  const isAfterHour = (hour) => {
    return parseInt(getCurrentDate().format('HH')) >= hour;
  };

  const isBetween = (hour1, hour2) => {
    return isAfterHour(hour1) && isBeforeHour(hour2);
  };

  const isToday = (deliveryDate) => {
    return onlyDate(deliveryDate).isSame(onlyDate(getCurrentDate()));
  };

  const isTomorrow = (deliveryDate) => {
    let tomorrow = getCurrentDate().add(1, 'days');
    return onlyDate(tomorrow).isSame(onlyDate(deliveryDate));
  };

  const isFirstWorkingDay = (deliveryDate) => {
    if (!isWeekendOrHoliday(getCurrentDate()) && isBeforeHour(16)) {
      return false;
    }

    for (let i = 1; i < 10; i++) {
      let countDay = moment(getCurrentDate()).add(i, 'days');
      if (onlyDate(countDay).isSame(onlyDate(deliveryDate))) {
        break;
      }
      if (!isWeekendOrHoliday(countDay)) {
        return false;
      }
    }
    return true;
  };

  const isWeekendOrHoliday = (deliveryDate) => {
    let delivery = onlyDate(deliveryDate);
    let day = delivery.weekday();
    let isWeekendDay = day === 6 || day === 0;
    const isFound = holidaysMapped.find((value) => value === formatDate(delivery));
    return isWeekendDay || isFound !== undefined;
  };

  function renderShippingOption(deliveryDate = '', selectedValue = '') {
    let shippingCallback;

    deliveryDate = deliveryDate === '' ? new Date() : new Date(deliveryDate);

    let shippingList = JSON.parse($('#shipping').attr('list'));
    let addOption = (item, selectedValue = '') => {
      let attrs = { value: item.id };
      let text = item.name;
          if (item.thekod != "LEVBYTE2") {
        if (item.thekod.indexOf(LEVFRI) >= 0 || item.thekod.indexOf(RETFRI) >= 0 ) {
          text = '0 kr - ' + text;
        } else {
          if (!isSpecialShipping()) {
            text = Number(item.price).toFixed() + ' kr - ' + text;
          }
        }
        if (selectedValue === item.id) {
          attrs.selected = 'selected';
        }
        $('#shipping').append($('<option></option>').attr(attrs).text(text));
      };
    }
    // Exit on weekend
    if (isWeekendOrHoliday(deliveryDate)) {
      return;
    }

    if ($('#is_buyer').val() == 1) {
        shippingCallback = (item) => {
            if (item.thekod.indexOf(LEVFRI) >= 0) {
                addOption(item, selectedValue);

            }
        }
    } else {
        if (isSpecialShipping()) {
            if (isToday(deliveryDate)) {
                shippingCallback = (item) => {
                    if (
                        (item.thekod.indexOf(LEVANL) >= 0 || item.thekod.indexOf(RETANL) >= 0) &&
                        isBeforeHour(14)
                    ) {
                        addOption(item, selectedValue);
                    }

                    if (window.currentSeller != "not_seller") {
                        if (item.thekod.indexOf(LEVBYTE) >= 0) {
                            addOption(item, selectedValue);
                        }
                    }
                };
            } else {
                shippingCallback = (item) => {
                    if (item.thekod.indexOf(LEVANL) >= 0 || item.thekod.indexOf(RETANL) >= 0) {
                        addOption(item, selectedValue);
                    }

                    if (window.currentSeller != "not_seller") {
                        if (item.thekod.indexOf(LEVBYTE) >= 0) {
                            addOption(item, selectedValue);
                        }
                    }
                };
            }

            shippingList.forEach(shippingCallback);
            return;
        }

        if (isFirstWorkingDay(deliveryDate)) {
            console.log('RED RULE!');

            shippingCallback = (item) => {
                if (isSpecialShipping()) {
                    if (item.thekod.indexOf(LEVANL) >= 0 || item.thekod.indexOf(RETANL) >= 0) {
                        addOption(item, selectedValue);
                    }
                } else {
                    if (item.thekod.indexOf(LEVDIR) >= 0 || item.thekod.indexOf(RETDIR) >= 0 || item.thekod.indexOf(LEVSMART) >= 0 || item.thekod.indexOf(RETSMART) >= 0) {
                        addOption(item, selectedValue);
                    } else if (item.thekod.indexOf(LEVEXP) >= 0 || item.thekod.indexOf(RETEXP) >= 0) {
                        addOption(item, selectedValue);
                    } else if (item.thekod.indexOf(LEVSTOCK) >= 0) {
                        addOption(item, selectedValue);
                    }
                }

                if (window.currentSeller != "not_seller") {
                    if (item.thekod.indexOf(LEVBYTE) >= 0) {
                        addOption(item, selectedValue);
                    }
                }
            };
            shippingList.forEach(shippingCallback);
            return;
        }

        if (isToday(deliveryDate)) {
            /// TODAY FOR TODAY
            shippingCallback = (item) => {
                if (item.thekod.indexOf(LEVDIR) >= 0 || item.thekod.indexOf(RETDIR) >= 0 || item.thekod.indexOf(LEVSMART) >= 0 || item.thekod.indexOf(RETSMART) >= 0) {
                    if (isBeforeHour(10)) {
                        addOption(item, selectedValue);
                    }
                } else if (item.thekod.indexOf(LEVEXP) >= 0 || item.thekod.indexOf(RETEXP) >= 0) {
                    if (isBeforeHour(14)) {
                        addOption(item, selectedValue);
                    }
                } else if (item.thekod.indexOf(LEVSTOCK) >= 0) {
                    if (isBeforeHour(16)) {
                        addOption(item, selectedValue);
                    }
                }

                if (window.currentSeller != "not_seller") {
                    if (item.thekod.indexOf(LEVBYTE) >= 0) {
                        addOption(item, selectedValue);
                    }
                }
            };
        } else if (isTomorrow(deliveryDate)) {
            shippingCallback = (item) => {

                if (item.thekod.indexOf(LEVFRI) >= 0 || item.thekod.indexOf(LEVSMART) >= 0) {
                    if (isBeforeHour(16)) {
                        addOption(item, selectedValue);
                    }
                } else if (item.thekod.indexOf(LEVDIR) >= 0) {
                    if (isAfterHour(16)) {
                        addOption(item, selectedValue);
                    }
                } else if (item.thekod.indexOf(LEVEXP) >= 0) {
                    if (isAfterHour(16)) {
                        addOption(item, selectedValue);
                    }
                } else if (item.thekod.indexOf(LEVTMWM) >= 0) {
                    if (isBeforeHour(16)) {
                        addOption(item, selectedValue);
                    }
                } else if (item.thekod.indexOf(LEVSTOCK) >= 0) {
                    addOption(item, selectedValue);
                } else if (item.thekod.indexOf(RETDIR) >= 0) {
                    if (isAfterHour(16)) {
                        addOption(item, selectedValue);
                    }
                } else if (item.thekod.indexOf(RETFRI) >= 0 || item.thekod.indexOf(RETSMART) >= 0) {
                    if (isBeforeHour(16)) {
                        addOption(item, selectedValue);
                    }
                } else if (item.thekod.indexOf(RETEXP) >= 0) {
                    if (isAfterHour(16)) {
                        addOption(item, selectedValue);
                    }
                } else if (item.thekod.indexOf(RETTID) >= 0 || item.thekod.indexOf(LEVTID) >= 0) {
                    if (isBeforeHour(16)) {
                        addOption(item, selectedValue);
                    }
                }

                if (window.currentSeller != "not_seller") {
                    if (item.thekod.indexOf(LEVBYTE) >= 0) {
                        addOption(item, selectedValue);
                    }
                }
            };
        } else {
            shippingCallback = (item) => {
                if (
                    item.thekod.indexOf(LEVFRI) >= 0 ||
                    item.thekod.indexOf(RETFRI) >= 0 ||
                    item.thekod.indexOf(RETTID) >= 0 ||
                    item.thekod.indexOf(LEVTID) >= 0 ||
                    item.thekod.indexOf(LEVSMART) >= 0 ||
                    item.thekod.indexOf(RETSMART) >= 0
                ) {
                    addOption(item, selectedValue);
                } else if (item.thekod.indexOf(LEVTMWM) >= 0) {
                    addOption(item, selectedValue);
                } else if (item.thekod.indexOf(LEVSTOCK) >= 0) {
                    addOption(item, selectedValue);
                }

                if (window.currentSeller != "not_seller") {
                    if (item.thekod.indexOf(LEVBYTE) >= 0) {
                        addOption(item, selectedValue);
                    }
                }
            };
        }
    }
    shippingList.forEach(shippingCallback);
  }

  let pollDate = localStorage.getItem(delivery_date) || null;
  function testDateChanged(isFirstCall = false) {
    let date = $('#delivery_date').val();
    localStorage.setItem(delivery_date, date)
    if (!date) {
      $('.choose_working_day').removeClass('d-none');
      $('#shipping').attr('disabled', 'disabled');
    }
    if (isFirstCall) {
      let selectedValue = $('#shipping').find(':selected').val();
      $('#shipping option:not(:first)').remove();
      renderShippingOption(date, selectedValue);
      pollDate = date;
      if ($('#shipping option').length === 1) {
        $('.choose_working_day').removeClass('d-none');
        $('#shipping').attr('disabled', 'disabled');
      } else {
        $('.choose_working_day').addClass('d-none');
        $('#shipping').removeAttr('disabled');
      }
    }
  }
  // вызов после загрузки страницы
  setTimeout(() => {
    // установка даты при загрузке
    $('#delivery_date').val(pollDate);
    // обновляет дату и перерендеривает список вариантов доставки
    testDateChanged(true)
    // устанавливает значение доставки
    if (findListItem(localStorage.getItem(shipping))) {
      $('#shipping').val(localStorage.getItem(shipping));
    }
    // console.log(isExist);
  },300)

  // нужно внести изменения
  function findListItem(shippingKod) {
    let shippingList = JSON.parse($('#shipping').attr('list'));
    let shippingItem = shippingList.find((item) => {
      return item.id === shippingKod;
    });
    return shippingItem
  }

  // нужно внести изменения
  function fixedTimeNotice() {
    let shippingKod = $('#shipping').val();
    let shippingItem = findListItem(shippingKod)

    localStorage.setItem(shipping, shippingKod)

    const handleSubmit = (e) => {
      const shipping_time_elem = $('#shipping_time');

      if (shipping_time_elem.val().length === 0 && (shippingItem.thekod.indexOf(RETTID) >= 0 || shippingItem.thekod.indexOf(LEVTID) >= 0)) {
        // e.preventDefault();
        shipping_time_elem.addClass('border-danger');
        return (e.returnValue = false);
      }
      shipping_time_elem.removeClass('border-danger');

      $('#submit-form').prop('disabled', true);
      return (e.returnValue = true);
    };

    try {
      if (shippingItem.thekod.indexOf(RETTID) >= 0 || shippingItem.thekod.indexOf(LEVTID) >= 0) {
        $('#checkout-form').on('submit', handleSubmit);
        $('.fixed_time_shipping').toggleClass('d-none');
        $('#shipping_time').removeAttr('disabled');
      } else {
        $('#checkout-form').off('submit', handleSubmit);
        $('.fixed_time_shipping').addClass('d-none');
        $('#shipping_time').attr('disabled', true);
      }
    } catch {console.log('delivery not selected');}
  }
  //setInterval(testDateChanged, 300);
  $('#delivery_date').change(testDateChanged);
  $('#shipping').change(fixedTimeNotice);
}
