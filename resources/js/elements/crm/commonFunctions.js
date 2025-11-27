import moment from "moment";
/*
let dateStart = $('input[name="task_date_start"]')
let dateEnd = $('input[name="task_date_end"]')

dateStart.on('change', function () {
  dateEnd.val(dateStart.val())
})

dateEnd.on('change', function () {
  dateStart.val(dateEnd.val())
})
*/

/** @deprecated */
export const showDateTimeBlock = () => {
  document.querySelector('.date-time-block').classList.add('crm-create-todo-show-date-time-block')
  //document.getElementById('date-time-block-hide-text').classList.remove('d-none')
}

/** @deprecated */
export const hideDateTimeBlock = () => {
  document.querySelector('.date-time-block').classList.remove('crm-create-todo-show-date-time-block')
  //document.getElementById('date-time-block-hide-text').classList.add('d-none')
}

const getRepeatedPeriod = value => {
  let period = ''

  switch (value) {
    case 'repeated_every_day':
      period = 'day'
      break
    case 'repeated_every_week':
      period = 'week'
      break
    case 'repeated_every_month':
      period = 'month'
      break
    case 'repeated_every_year':
      period = 'year'
      break
    case 'never':
      period = 'never'
      break
  }

  return period
}

export const setCurrentDateAndTime = (dateTimeEl = null) => {
  const date = new Date()

  const startDate = moment(date).format('YYYY-MM-DD'),
    startTime = moment(date).format('HH:mm'),
    endDate = moment(date).format('YYYY-MM-DD'),
    endTime = moment(date).add(60,'minute').format('HH:mm')

  const dateTimeBlock = document.getElementById('date-time-block')

  let stepArr = [15,30,45,60]
  let currentMinuteStart = moment(date).get('minute')
  let currentMinuteEnd = moment(date).add(60,'minute').get('minute')
  let minDifStart = 0
  let minDifEnd = 0
  for(let i = 0; i < stepArr.length; i++){
    if(stepArr[i] >= currentMinuteStart){
      minDifStart = stepArr[i] - currentMinuteStart
      break;
    }
  }
  for(let i = 0; i < stepArr.length; i++){
    if(stepArr[i] >= currentMinuteEnd){
      minDifEnd = stepArr[i] - currentMinuteEnd + 60
      break;
    }
  }
  let startDateTime = moment({hour :moment(date).get('hour'), minute :moment(date).get('minute')}).add(minDifStart, 'minutes').format('HH:mm');
  let endDateTime = moment({hour :moment(date).get('hour'), minute :moment(date).get('minute')}).add(minDifEnd, 'minutes').format('HH:mm');

  dateTimeBlock.querySelector('[name="task_date_start"]').value = startDate
  dateTimeBlock.querySelector('[name="task_date_start_time"]').value = startDateTime
  dateTimeBlock.querySelector('[name="task_date_end"]').value = endDate
  dateTimeBlock.querySelector('[name="task_date_end_time"]').value = endDateTime

  const repetitionPeriodSelect = dateTimeBlock.querySelector('[name="repetition_period"]')
  const period = repetitionPeriodSelect.querySelector(`option[value="${repetitionPeriodSelect.value}"]`).dataset.locale

  document.getElementById('date-range').innerHTML = startDate
  document.getElementById('time-range').innerHTML = `${startDateTime} - ${endDateTime}`
  // document.getElementById('repetition_period').innerHTML = getRepeatedPeriod(period)
  document.getElementById('repetition_period').innerHTML = period
}

export const setDateAndTime = (date) => {

  const startDate = moment(date.startDate).format('YYYY-MM-DD'),
    startTime = date.startTime,
    endDate = moment(date.endDate).format('YYYY-MM-DD'),
    endTime = date.endTime

  const dateTimeBlock = document.getElementById('date-time-block')

  dateTimeBlock.querySelector('[name="task_date_start"]').value = startDate
  dateTimeBlock.querySelector('[name="task_date_start_time"]').value = startTime
  dateTimeBlock.querySelector('[name="task_date_end"]').value = endDate
  dateTimeBlock.querySelector('[name="task_date_end_time"]').value = endTime
  const dataAppearance = startDate == endDate ? startDate : `${startDate} - ${endDate}`,
    // period = dateTimeBlock.querySelector('[name="repetition_period"]').value
      repetitionPeriodSelect = dateTimeBlock.querySelector('[name="repetition_period"]'),
      period = repetitionPeriodSelect.querySelector(`option[value="${repetitionPeriodSelect.value}"]`).dataset.locale

  document.getElementById('date-range').innerHTML = startDate
  document.getElementById('time-range').innerHTML = `${startTime} - ${endTime}`
  // document.getElementById('repetition_period').innerHTML = getRepeatedPeriod(period)
  document.getElementById('repetition_period').innerHTML = period
}

export const changeDateOrTimeHandler = () => {

  const dateTimeBlock = document.getElementById('date-time-block'),
    startDate = dateTimeBlock.querySelector('[name="task_date_start"]').value,
    startTime = dateTimeBlock.querySelector('[name="task_date_start_time"]').value,
    endDate = dateTimeBlock.querySelector('[name="task_date_end"]').value,
    endTime = dateTimeBlock.querySelector('[name="task_date_end_time"]').value

  const dataAppearance = startDate == endDate ? startDate : `${startDate} - ${endDate}`,
    // period = dateTimeBlock.querySelector('[name="repetition_period"]').value
    repetitionPeriodSelect = dateTimeBlock.querySelector('[name="repetition_period"]'),
    period = repetitionPeriodSelect.querySelector(`option[value="${repetitionPeriodSelect.value}"]`).dataset.locale

  document.getElementById('date-range').innerHTML = startDate
  document.getElementById('time-range').innerHTML = `${startTime} - ${endTime}`
  // document.getElementById('repetition_period').innerHTML = getRepeatedPeriod(period)
  document.getElementById('repetition_period').innerHTML = period
}

const showRepetitionPeriodOptions = options => {
  options.forEach(option => {
    option.classList.remove('d-none')
  })
}

const hideRepetitionPeriodOption = (options, period) => {
  const option = options.find(item => {
    return item.value == period
  })
  option.classList.add('d-none')
}

const amountOfTimeBetweenDates = dateTimeBlock => {
  const startDate = new Date(dateTimeBlock.querySelector('[name="task_date_start"]').value),
    endDate = new Date(dateTimeBlock.querySelector('[name="task_date_end"]').value)

  const oneDay = 1000*60*60*24,
    countOfDays = 1 + Math.ceil( (endDate.getTime() - startDate.getTime() ) / oneDay);

  let year1 = startDate.getFullYear(),
    year2 = endDate.getFullYear(),
    month1 = startDate.getMonth(),
    month2 = endDate.getMonth()

  if(month1===0){
    month1++;
    month2++;
  }

  const firstDay = Number.parseInt(moment(startDate).format('DD'))
  const lastDay = Number.parseInt(moment(endDate).format('DD'))

  const countOfMonths = lastDay >= firstDay ?
    (year2 - year1) * 12 + (month2 - month1) :
    (year2 - year1) * 12 + (month2 - month1) - 1


  const isShowDayRepetitionOption = countOfDays > 1,
    isShowWeekRepetitionOption = countOfDays > 7,
    isShowMonthRepetitionOption = countOfMonths > 0,
    isShowYearRepetitionOption = countOfMonths > 11

  return {isShowDayRepetitionOption, isShowWeekRepetitionOption, isShowMonthRepetitionOption, isShowYearRepetitionOption}
}

export const availableRepetitionPeriods = (dateTimeBlock) => {

  const options = Array.from(dateTimeBlock.querySelectorAll('select[name="repetition_period"] > option'))
  showRepetitionPeriodOptions(options)

  const {isShowDayRepetitionOption, isShowWeekRepetitionOption, isShowMonthRepetitionOption, isShowYearRepetitionOption} = amountOfTimeBetweenDates(dateTimeBlock)

  if (isShowDayRepetitionOption) {
    // повторение каждый день не доступно
    hideRepetitionPeriodOption(options, 'repeated_every_day')
  }

  if (isShowWeekRepetitionOption) {
    // повторение каждыую неделю не доступно
    hideRepetitionPeriodOption(options, 'repeated_every_week')
  }

  if (isShowMonthRepetitionOption) {
    // повторение каждый месяц не доступно
    hideRepetitionPeriodOption(options, 'repeated_every_month')
  }

  if (isShowYearRepetitionOption) {
    // повторение каждый год не доступно
    hideRepetitionPeriodOption(options, 'repeated_every_year')
  }
}

export const formValidate = (form) => {
  let isValid = true

  const header = form.querySelector('[name="header"]')
  const task_date_start = form.querySelector('[name="task_date_start"]'),
    task_date_end = form.querySelector('[name="task_date_end"]'),
    task_date_start_time = form.querySelector('[name="task_date_start_time"]'),
    task_date_end_time = form.querySelector('[name="task_date_end_time"]')
  const type = form.querySelector('[name="type_id"]')
  const company = form.querySelector('[name="company_id"]')
  const contact = form.querySelector('[name="contact_id"]')
  const hiddenContact = $('input[name="hidden_contact_id"]')
  const hiddenCompany = $('input[name="hidden_company_id"]')

  const startTime = task_date_start.value + ' ' + task_date_start_time.value,
    endTime = task_date_end.value + ' ' + task_date_end_time.value

  if (header.value.trim() == '') {
    header.classList.add('border-danger')
    isValid = false
  } else {
    header.classList.remove('border-danger')
  }

  if (moment(startTime).isAfter(moment(endTime))) {
    task_date_start.classList.add('border-danger')
    task_date_start_time.classList.add('border-danger')
    task_date_end.classList.add('border-danger')
    task_date_end_time.classList.add('border-danger')
    isValid = false
  }

  if (type.value == 0) {
    type.classList.add('border-danger')
    isValid = false
  } else {
    type.classList.remove('border-danger')
  }

  if(hiddenCompany.length == 0) {
    if (company.value == 0) {
      $('.todo-company-ids-validate .select2-selection.select2-selection--single').addClass('border-danger')
      isValid = false
    } else {
      $('.todo-company-ids-validate .select2-selection.select2-selection--single').removeClass('border-danger')
    }
  }

  if(hiddenContact.length == 0) {
    if (contact.value == 0) {
      contact.classList.add('border-danger')
      isValid = false
    } else {
      contact.classList.remove('border-danger')
    }
  }

  return isValid
}
