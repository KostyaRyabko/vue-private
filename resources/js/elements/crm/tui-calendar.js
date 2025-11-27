import Calendar from 'tui-calendar'; /* ES6 */
import "tui-calendar/dist/tui-calendar.css";
import axios from "axios";
import 'tui-date-picker/dist/tui-date-picker.css';
import 'tui-time-picker/dist/tui-time-picker.css';
import moment from "moment";
import MicroModal from "micromodal";
import toast from '../../components/toast';
import {hexToRGBA} from "../../helpers";
import timepicker from 'timepicker';
import jinplace from 'jinplace/js/jinplace.min';
import {
  availableRepetitionPeriods,
  changeDateOrTimeHandler,
  hideDateTimeBlock,
  setCurrentDateAndTime,
  showDateTimeBlock,
  formValidate,
  setDateAndTime
} from "./commonFunctions";

import TodoForm from "../../components/todo-form";
import CommentTodo from "../../components/comment-todo";
import Comments from "../../components/comments";

$('.timepicker').timepicker({
  step: 15,
  timeFormat: 'H:i',
  minTime: '00:00',
  maxTime: '23:59',
  scrollbar: true,
  dynamic: false,
  appendTo: function (item) {
    return item.parent();
  },
}).on('change', function (e) {
  let currentInputAttrName = $(this).attr('name');
  let curVal = $(this).val();
  if(currentInputAttrName === 'task_date_start_time'){
    let curEndTime = $('input[name="task_date_end_time"]').val()
    let startTime = moment({
      hour :curVal[0]+curVal[1],
      minute :curVal[3]+curVal[4],
    })
    let newEndTime = moment({
      hour :curEndTime[0]+curEndTime[1],
      minute :curEndTime[3]+curEndTime[4],
    })
    // console.log("newEndTime.diff(startTime)::", newEndTime.diff(startTime))
    // if(newEndTime.diff(startTime) < 3600000){
    $('input[name="task_date_end_time"]').val(startTime.add(60, 'minutes').format('HH:mm'))
    // }
  }
});

function setRenderRangeText() {
  var renderRange = document.getElementById('renderRange');
  var options = calendar.getOptions();
  var viewName = calendar.getViewName();
  var html = [];
  if (viewName === 'day') {
    html.push(moment(calendar.getDate().getTime()).format('YYYY.MM.DD'));
  } else if (viewName === 'month' &&
    (!options.month.visibleWeeksCount || options.month.visibleWeeksCount > 4)) {
    html.push(moment(calendar.getDate().getTime()).format('YYYY.MM'));
  } else {
    html.push(moment(calendar.getDateRangeStart().getTime()).format('YYYY.MM.DD'));
    html.push(' ~ ');
    html.push(moment(calendar.getDateRangeEnd().getTime()).format(' MM.DD'));
  }
  renderRange.innerHTML = html.join('');
}

if ($('[data-todo-calendar]').length != 0) {
  const calendarFilter = document.getElementById('calendarFilter');

  const filterComponent = new FilterComponent(calendarFilter, {
    csrf: calendarFilter.dataset.csrf
  });

  const wrapper = document.querySelector('div.wrapper[data-curr-user]'),
    currUser = JSON.parse(wrapper.dataset.currUser),
    holidays = JSON.parse(wrapper.dataset.holidays)

  let todos = document.getElementById('calendar').dataset.todos;
  todos = JSON.parse(todos);

  let todos365 = document.getElementById('calendar').dataset['todos-365'];
  todos365 = JSON.parse(todos365).original;

  let isDragAndDrop = false

  const locale = {}
  locale['task'] = document.getElementById('calendar').dataset.taskTranslate,
  locale['allDay'] = document.getElementById('calendar').dataset.allDayTranslate
  locale['week'] = document.querySelector('#view-period-select option[value="week"]').innerHTML

  moment.locale($('html').attr('lang'))

  const getLocaleDayNames = () => {
    const momentMonday = moment('2021-08-01'),
      daysLocale = [momentMonday.format('ddd')]

    for (let i = 1; i < 7; ++i) {
      daysLocale.push(momentMonday.add(1, 'days').format('ddd'))
    }

    return daysLocale
  }

  const isWeekendOrHoliday = (date) => {
    let isHoliday = holidays.find(holiday => {
      return holiday == date
    })

    date = new Date(date)

    const isWeekend = date.getDay() === 6 || date.getDay() === 0

    isHoliday =  typeof isHoliday != 'undefined'

    return (isHoliday || isWeekend)
  }

  Date.prototype.getWeek = function () {
    var target  = new Date(this.valueOf());
    var dayNr   = (this.getDay() + 6) % 7;
    target.setDate(target.getDate() - dayNr + 3);
    var firstThursday = target.valueOf();
    target.setMonth(0, 1);
    if (target.getDay() != 4) {
      target.setMonth(0, 1 + ((4 - target.getDay()) + 7) % 7);
    }
    return 1 + Math.ceil((firstThursday - target) / 604800000);
  }

  var calendar = new Calendar('#calendar', {
    defaultView: 'month',
    month: {
      daynames: getLocaleDayNames(),
      startDayOfWeek: 1,
      isAlways6Week: false
    },
    week: {
      daynames: getLocaleDayNames(),
      startDayOfWeek: 1,
    },
    day: {
      daynames: getLocaleDayNames()
    },
    taskView: true,
    template: {
      timegridDisplayPrimaryTime: function(time) {
        return `${time.hour}:00`;
      },

      milestoneTitle: function() {
        return '<span style="text-align: center; align-items: center; display: flex; height: inherit;">Milestone</span>';
      },

      taskTitle: function() {
        return `<div style="text-align: center; align-items: center; display: flex; height: inherit;">${locale.task}</div>`
      },
      alldayTitle: function() {
        return `<span style="text-align: center; align-items: center; display: flex; height: inherit;">${locale.allDay}</span>`;
      },
      time: function(schedule) {
        return  `<span style="color: ${schedule.color};"> ${schedule.title} </span>`
      },
      monthGridHeader: function(dayModel) {
        let date = parseInt(dayModel.date.split('-')[2], 10);
        let classNames = ['tui-full-calendar-weekday-grid-date '];

        if (dayModel.isToday) {
          classNames.push('tui-full-calendar-weekday-grid-date-decorator');
        }

        let styles = isWeekendOrHoliday(dayModel.date) ? 'color: #ff4040;' : ''
        return `<span style="${styles}" class="${classNames.join(' ')}">${date}</span>`;
      },

      monthGridFooter: function(dayModel) {
        const currentDate = new Date(dayModel.date)

        if (currentDate.getDay() == 1) {
          return locale['week'] + ' ' + currentDate.getWeek();
        }
      },
    }
  });

  calendar.setCalendarColor('1', {
    color: '#e8e8e8',
    bgColor: '#929292',
    borderColor: '#3681ab',
    dragBgColor: '#929292FF',
  });

  const showAcceptDeclineBtns = () => {
    document.getElementById('from-accept').classList.remove('d-none')
    document.getElementById('from-decline').classList.remove('d-none')
  }

  const showRemoveSubmitBtns = () => {
    document.getElementById('form-remove-todo').classList.remove('d-none')
    document.querySelector('[form="create-or-update-todo"]').classList.remove('d-none')
  }

  const hideAcceptDeclineBtns = () => {
    document.getElementById('from-accept').classList.add('d-none')
    document.getElementById('from-decline').classList.add('d-none')
  }

  const hideRemoveSubmitBtns = () => {
    document.getElementById('form-remove-todo').classList.add('d-none')
    document.querySelector('[form="create-or-update-todo"]').classList.add('d-none')
  }

  const getTextColor = (hex) => {
    let red = parseInt(hex.slice(1, 3), 16),
      green = parseInt(hex.slice(3, 5), 16),
      blue = parseInt(hex.slice(5, 7), 16);

    if (red + green + blue <= (0xff * 3) / 2) {
      return '#fff';
    } else {
      return  '#333';
    }
  }

  const hideTuiItemDot = (ms) => {
    setTimeout(() => {
      document.querySelectorAll('.tui-full-calendar-weekday-schedule-bullet').forEach(item => {
        if (item.style.background !='rgb(54, 129, 171)') {
          item.classList.add('d-none')
        }
      })
    }, ms)
  }

  const addSchedule = (todo) => {
    const textColor = getTextColor(todo.type.color),
      isOneDay = moment(todo.task_date_start).format('YYYY-MM-DD') == moment(todo.task_date_end).format('YYYY-MM-DD')

    let color = todo.type.color

    if (todo.sellers.length > 0) {

      // получаем текушего селлера если на наго заасайненая туду
      const isAssignOnCurrUsers = todo.sellers.find(seller => {
        return seller.id == currUser.id
      })

      // если селлер есть
      if (isAssignOnCurrUsers) {
        switch (isAssignOnCurrUsers.pivot.invite_status) {
          case null:
            color = hexToRGBA(color, .5)
            break
          case 'accept':

            break
          case 'decline':
            //if (parseInt(currUser.id) !== parseInt(todo.author_task_id)) {
              removeTodo(isAssignOnCurrUsers.id);
              return;
            //}
            break;
        }
      } else if (currUser.id != todo.author_task_id) {
        return;
      }


    } else if (currUser.id != todo.author_task_id) {
      return;
    }

    const scheduleData = {
      id: todo.id,
      calendarId: '1',
      title: todo.header,
      category: 'time',
      dueDateClass: '',
      start: todo.task_date_start,
      end: todo.task_date_end,

      customStyle: isOneDay ? `background-color: ${color}; border-left: 3px solid #3681ab; border-radius: 2px;` : '',
      color: textColor,
      bgColor: color,
      borderColor: isOneDay ? color : '#3681ab',
      dragBgColor: color,

    }
    //
    // if (addToTodos) {
    //   todos.push(todo)
    // }

    calendar.createSchedules([scheduleData])

    hideTuiItemDot(0)
  };

  const removeDuplicatesIfTheyExist = id => {
    while (calendar.getSchedule(id, '1')) {
      calendar.deleteSchedule(id, '1', true)
    }
  };

  const removeTodo = (id) => {

    const toReRender = todos.filter(todo => {
      if (todo.id != id) {
        return true
      } else {
        return false
      }
    });

    todos = toReRender;
    // calendar.deleteSchedule(id, '1', true)

    removeDuplicatesIfTheyExist(id);
    calendar.render();
  };

  const isStopRepetition = (currDate, limit) => {
    currDate = new Date(moment( new Date(currDate) ).format('YYYY-MM-DD'))
    limit = limit ? new Date(moment( new Date(limit) ).format('YYYY-MM-DD')) : false

    if (!limit) {
      return false
    }

    return moment(currDate).isAfter(limit) // moment(currDate).isSame(limit) ||
  }

  const addTodo = (todo, addToTodos = true) => {
    if (addToTodos) {
      todos.push(todo);

      console.log('ADD TODO: ', todos);
    }

    const exceptionDates = todo.exception_date ? Object.values(JSON.parse(todo.exception_date)) : []

    let bCounter = 0;

    if (todo.repeated_every_day) {

      for (let i = 0; ; ++i ) {
        bCounter++; if(bCounter>30) return;
        const taskDateStart = moment(todo.task_date_start).add(i, 'days')

        if (isStopRepetition(moment(todo.task_date_start).add(i, 'days').format('YYYY-MM-DD'), todo.repeat_to_date)) {
          return
        }

        const flag = exceptionDates.find(date => {
          return date == taskDateStart.format('YYYY-MM-DD')
        })

        if (flag == undefined) {
          addSchedule({
            ...todo,
            repeated_every_day: 0,
            task_date_start: taskDateStart.format('YYYY-MM-DD HH:mm:ss'),
            task_date_end: moment(todo.task_date_end).add(i, 'days').format('YYYY-MM-DD HH:mm:ss')
          })
        }
      }

    } else if (todo.repeated_every_week) {

      for (let i = 0; ; ++i) {
        bCounter++; if(bCounter>30) return;
        const searchingDay = moment(todo.task_date_start).add(i, 'weeks').format('YYYY-MM-DD')

        if (isStopRepetition(moment(todo.task_date_start).add(i, 'weeks').format('YYYY-MM-DD'), todo.repeat_to_date)) {
          return
        }

        const flag = exceptionDates.find(date => {
          return date == searchingDay
        })

        if (flag == undefined) {
          addSchedule({
            ...todo,
            repeated_every_week: 0,
            task_date_start: moment(todo.task_date_start).add(i, 'weeks').format('YYYY-MM-DD HH:mm:ss'),
            task_date_end: moment(todo.task_date_end).add(i, 'weeks').format('YYYY-MM-DD HH:mm:ss')
          })
        }
      }

    } else if (todo.repeated_every_month) {

      for (let i = 0; ; ++i ) {
        bCounter++; if(bCounter>30) return;
        const searchingDay = moment(todo.task_date_start).add(i, 'months').format('YYYY-MM-DD')

        if (isStopRepetition(moment(todo.task_date_start).add(i, 'months').format('YYYY-MM-DD'), todo.repeat_to_date)) {
          return
        }

        const flag = exceptionDates.find(date => {
          return date == searchingDay
        })

        if (flag == undefined) {
          addSchedule({
            ...todo,
            repeated_every_month: 0,
            task_date_start: moment(todo.task_date_start).add(i, 'months').format('YYYY-MM-DD HH:mm:ss'),
            task_date_end: moment(todo.task_date_end).add(i, 'months').format('YYYY-MM-DD HH:mm:ss')
          })
        }
      }

    } else if (todo.repeated_every_year) {

      for (let i = 0; ; ++i ) {
        bCounter++; if(bCounter>30) return;
        const searchingDay = moment(todo.task_date_start).add(i, 'years').format('YYYY-MM-DD')

        if (isStopRepetition(moment(todo.task_date_start).add(i, 'years').format('YYYY-MM-DD'), todo.repeat_to_date)) {
          return
        }

        const flag = exceptionDates.find(date => {
          return date == searchingDay
        })

        if (flag == undefined) {
          addSchedule({
            ...todo,
            repeated_every_year: 0,
            task_date_start: moment(todo.task_date_start).add(i, 'years').format('YYYY-MM-DD HH:mm:ss'),
            task_date_end: moment(todo.task_date_end).add(i, 'years').format('YYYY-MM-DD HH:mm:ss')
          })
        }
      }
    } else {
      addSchedule(todo)
    }
  }


  for (let i = 0; i < todos.length; i++) {
    addTodo(todos[i], false)
  }

    //hideTuiItemDot(1000)

  todos365.forEach(todo => {
    const scheduleData = {
      id: todo.id,
      calendarId: '1',
      title: moment(todo.startDay).format('HH:mm') + ' ' + todo.subject,
      category: 'time',
      dueDateClass: '',
      start: todo.startDay,
      end: todo.endDay,
      color: '#000',
      isReadOnly: true
    }

    calendar.createSchedules([scheduleData])
  });

  const updateFromComments = new Comments('#updateTodoComments');

  const onUpdateSubmitChangeTodo = ({todo, old_todo, need_to_change}) => {
    switch (need_to_change) {
      case 'all_tasks':
        removeTodo(todo.id);
        //removeChildTodosIfTheyExists(todo.id);
        addTodo(todo);
        break;

      case 'only_this':
      case 'this_features_tasks':
        removeTodo(old_todo.id);
        addTodo(old_todo);
        addTodo(todo);
        break;

      default:
        addTodo(todo);
    }
  };

  const updateFrom = new TodoForm('#updateForm', {
    withAcceptButtons: true,
    choosePeriodOnUpdate: true,

    onEntityChanged(entity) {
      updateFromComments.setEntity(entity);
    },

    onSubmit(res) {
      onUpdateSubmitChangeTodo(res);
      MicroModal.close('modal-create-to-do');
      filterComponent.filter();
    },

    onDeclined(todo) {
      removeTodo(todo.id);
      /*if (parseInt(currUser.id) === parseInt(todo.author_task_id)) {
        addTodo(todo);
      }*/
      MicroModal.close('modal-create-to-do');
    },

    onAccepted(todo) {
      removeTodo(todo.id);
      addTodo(todo);
    },
  });

  const onMoveUpdateFrom = new TodoForm('#onMoveUpdateFrom', {
    onSubmit(res) {
      onUpdateSubmitChangeTodo(res);
      MicroModal.close('modalMoveTodo');
    },
    onlyChoosePeriod: true,
    disableDateManualCheck: true,
  });

  calendar.on({
    // нажатие на соществующее событие
    'clickSchedule': function(e) {

      if (e.schedule.isReadOnly) {
        MicroModal.show('modal-delete-noedit-todo', {
          onShow: modal => {
            const title = document.getElementById('modal-create-to-do-title')
            title.innerText = e.schedule.title
            document.getElementById('form-remove-todo-outlook-btn').dataset.outlookId = e.schedule.id
          },
          onClose: modal => {

          }
        });
        return
      }
      window.currentDataTodo = moment(e.schedule.start._date).format('YYYY-MM-DD')

      hideDateTimeBlock()

      const title = document.getElementById('modal-create-to-do-title')
      title.innerText = title.dataset.edit

      // remove
      const formRemoveTodo = document.getElementById('form-remove-todo')

      let removeUrl = formRemoveTodo.getAttribute('action')
      removeUrl = removeUrl.split('/')
      removeUrl[removeUrl.length-1] = e.schedule.id
      removeUrl = removeUrl.join('/')

      formRemoveTodo.setAttribute('action', removeUrl)
      formRemoveTodo.setAttribute('data-id', e.schedule.id);
      formRemoveTodo.classList.remove('d-none')

      // update

      updateFrom.loadDataById(e.schedule.id, {
        task_date_start: moment(e.schedule.start._date).format('YYYY-MM-DD HH:mm'),
        task_date_end: moment(e.schedule.end._date).format('YYYY-MM-DD HH:mm'),
      });

      MicroModal.show('modal-create-to-do',{
        onShow: modal => {
          $('#todo-sellers-ids').trigger('change');
          $('#contact-comment-last-set-statuses-block').html('')
          $('#contact-comment-last-set-statuses-loader').removeClass('d-none')
          $('[name = task_date_start], [name = task_date_start_time], [name = task_date_end], [name = task_date_end_time]').addClass('reschedule-message-enabled');
        },
        onClose: modal => {
          $('.comment-block').addClass('d-none');
          document.getElementById('form-remove-todo').classList.add('d-none')
          // document.getElementById('create-or-update-todo').reset()
          hideDateTimeBlock()
          $('.reschedule-comment').addClass('d-none')
          $('[name = dates-change-comment-enabled]').val(0)
          $('[name = task_date_start], [name = task_date_start_time], [name = task_date_end], [name = task_date_end_time]').removeClass('reschedule-message-enabled');
        }
      })
    },

    // нажатие на пустую клетку
    'beforeCreateSchedule': function(e) {
      if (calendar.getViewName() !== 'day') {
        // open a creation popup

        calendar.setDate(e.start._date)
        //
        calendar.changeView('day', true);

        document.getElementById('view-period-select').value = 'day'

        setRenderRangeText()

        hideTuiItemDot(0)
      } else {
        $('.tui-full-calendar-time-guide-creation').remove();

        createTodoForm.setStartDate(e.start.toDate());
        createTodoForm.setEndDate(e.end.toDate());

        MicroModal.show('modalCreateTodo',{
          onClose: modal => {
            createTodoForm.reset();
          }
        });

      }

      // e.guide.clearGuideElement();
    },

    // при переносе на другую дату
    'beforeUpdateSchedule': function(e) {
      const todo = todos.find((item) => parseInt(e.schedule.id) === parseInt(item.id));

      e.schedule.isPending = true;
      $(`[data-schedule-id=${ e.schedule.id }]`).css('opacity', 0.5);

      let dateStart, dateEnd;

      if (calendar.getViewName() === 'month') {
        dateStart = `${moment(e.start._date).format('YYYY-MM-DD')} ${moment(todo.task_date_start).format('HH:mm:ss')}`
        dateEnd = `${moment(e.end._date).format('YYYY-MM-DD')} ${moment(todo.task_date_end).format('HH:mm:ss')}`
      } else if (calendar.getViewName() === 'day') {
        dateStart = moment(e.start._date).format('YYYY-MM-DD HH:mm:ss')
        dateEnd = moment(e.end._date).format('YYYY-MM-DD HH:mm:ss')
      } else if (calendar.getViewName() === 'week') {
        dateStart = moment(e.start._date).format('YYYY-MM-DD HH:mm:ss')
        dateEnd = moment(e.end._date).format('YYYY-MM-DD HH:mm:ss')
      }

      onMoveUpdateFrom.setTodoData(todo, {
        exception_date: e.schedule.start._date,
        task_date_start: dateStart,
        task_date_end : dateEnd,
      });

      if (onMoveUpdateFrom.getRepetitionPeriod() !== 'never') {
        console.log('Show modal');
        MicroModal.show('modalMoveTodo', {
          onClose: () => {
            e.schedule.isPending = false;
            $(`[data-schedule-id=${ e.schedule.id }]`).css('opacity', '');
          },
        });
      } else {
        onMoveUpdateFrom.setNeedToChange('only_this');
        onMoveUpdateFrom.submit();
      }
    },

    // пока не знаю
    'beforeDeleteSchedule': function(e) {
        calendar.deleteSchedule(e.schedule.id, e.schedule.calendarId);
    }
  });

  setRenderRangeText()

  const moveTo = () => {
    const btns = document.querySelectorAll('[data-action]')
    btns.forEach(btn => {
      btn.addEventListener('click', e => {
        const action = e.target.closest('button[data-action]')
          .getAttribute('data-action')

        switch (action) {
          case "move-today":
            calendar.today();
            break;
          case "move-prev":
            calendar.prev();
            break;
          case "move-next":
            calendar.next();
            break;
        }

        setRenderRangeText()
      })
    })
  }

  moveTo()

  $('#btn-back-to-month-view').on('click', e => {
    const btnBackToMonthView = e.target.closest('button')
    btnBackToMonthView.classList.add('d-none')

    calendar.changeView('month',true)

    setRenderRangeText()

    hideTuiItemDot(100)
  })

  const removeChildTodosIfTheyExists = id => {
    todos.forEach(todo => {
      if (todo.parent_id == id) {
        removeTodo(todo.id)
      }
    })
  }
  $('#form-remove-todo-outlook').on('submit', function (e) {
    e.preventDefault();
    const form = e.target;
    let url = form.getAttribute('action');
    let outlookId = $(this).find('button').data('outlookId');
    axios.post(url, {
      outlookId: outlookId
    })
    .then(function (response) {
      MicroModal.close('modal-delete-noedit-todo')
      $('body .preloader').removeClass('d-none');
      window.location.reload()
    })
    .catch(function (error) {
    })
  })
  $('#form-remove-todo').on('submit', function (e) {
    e.preventDefault()
    const form = e.target;
    let url = form.getAttribute('action');
    window.urlDelete = url;
    let scheduleId = url.split('/');
    scheduleId = Number(scheduleId[scheduleId.length-1]);

    const period = $('#updateForm [name=repetition_period]')?.val();

    let isHaveNotPeriod = null
    if (scheduleId) {
      const currTodo = todos.find(todo => parseInt(todo.id) === parseInt(scheduleId));
      isHaveNotPeriod =
        currTodo.repeated_every_day ||
        currTodo.repeated_every_week ||
        currTodo.repeated_every_month ||
        currTodo.repeated_every_year
    }
    const modalOpenCondition =
      (period && period !== 'never' && isHaveNotPeriod) // old condition
    if (modalOpenCondition) {
      MicroModal.close('modal-create-to-do')
      MicroModal.show('modal-choose-count-of-delete-todos')
      return
    } else {
      axios.post(form.getAttribute('action'))
        .then(function (response) {

          removeTodo(scheduleId)
          document.location.reload()
        })
        .catch(function (error) {
        })
        .then(function () {
          // always executed
          MicroModal.close('modal-create-to-do')
        });
    }
  })

  $('#form-need-to-delete').on('submit', e => {
    e.preventDefault()
    const formData = new FormData(e.target)
    chooseNeededUrlForDeleteForm(formData.get('need_to_change'))
    MicroModal.close('modal-choose-count-of-delete-todos')
    e.target.reset()
  })

  const chooseNeededUrlForDeleteForm = (needToChange) => {
   /* const updateFrom = document.getElementById('updateForm');*/
    const formData = new FormData(/*updateFrom.querySelector('.todo-form')*/);

    switch (needToChange) {
      case "only_this": // store
        formData.append('only_this', 1)
        formData.append('exception_date',  window.currentDataTodo)
        formData.append('this_features_tasks', 0)
        break;
      case "this_features_tasks": // store
        formData.append('only_this', 0)
        formData.append('exception_date',  window.currentDataTodo)
        formData.append('this_features_tasks', 1)
        break;
      default:
    }

    sendFormDeleteTodo(formData, window.urlDelete)
  }

  const sendFormDeleteTodo = (formData, url) => {
    const footer = document.querySelector('footer.modal__footer.d-flex.justify-content-end')
    footer.classList.add('disabled-block')
    axios.post(url, formData)
      .then(function (response) {
        document.location.reload();
      })
      .catch(function (error) {

      })
      .finally(function () {
        footer.classList.remove('disabled-block')
        // always executed
        if (!isDragAndDrop) {
          MicroModal.close('modal-create-to-do')
        }
      });

  }

  const fetchContacts = (companyId, isContactId = false) => {
    const form = document.getElementById('create-or-update-todo')
    window.isContactId = isContactId
    $.ajax({
      type: 'POST',
      url: form.dataset.getContacts,
      data: {
        _token: form.querySelector('input[name="_token"]').value,
        company_id: companyId,
      },
      success: function (data) {
        let contactsHTML = '<option value="0">' + form.querySelector('[name="contact_id"]').dataset.placeholder + '</option>';

        if (data.contacts) {
          data.contacts.forEach((item, i) => {
            contactsHTML += `<option value="${item.id}">${item.name}</option>`
          })
        }

        $('.contact-select').html(contactsHTML);
        // $('.contact-select').prop('disabled', false);

        if (window.isContactId) {
          const contactId = form.querySelector('[name="contact_id"]')
          contactId.value = window.isContactId
        } else {
          const contactId = form.querySelector('[name="contact_id"]')
          contactId.value = 0
        }
      }
    })
  }

  // $('.company-select').on('change', function (){
  //   fetchContacts($(this).val())
  // })

  const createTodoForm = new TodoForm('#createTodoForm', {
    onSubmit: function (data) {
      MicroModal.close('modalCreateTodo');
      addTodo(data);
      filterComponent.filter();
    },
  });

  $('#create-new-todo').on('click', e => {
    if (calendar.getViewName() === 'day') {
      const now = moment(Date.now());
      const startDate = moment(calendar.getDateRangeStart().toDate());

      startDate.set({
        hour: now.hour(),
        minute: now.minute(),
      });

      const endDate = startDate.add(1, 'hours');

      createTodoForm.setStartDate(startDate);
      createTodoForm.setEndDate(endDate);
    }

    MicroModal.show('modalCreateTodo',{
      onClose: modal => {
        createTodoForm.reset();
      }
    });
  });

  $('.select2-selection.select2-selection--single').css({
    // 'padding': '7px',
    'border': '1px solid #DFF8EB',
    'width': '100%',
    'background': '#F7FAFB'
  })

  filterComponent.onChanged = (data) => {
    calendar.clear();

    todos.forEach((todo) => {
      if (
        (data.companyId && parseInt(todo.company_id ?? todo.contact?.company_id) !== parseInt(data.companyId))
        || (data.contactId && parseInt(todo.contact_id) !== parseInt(data.contactId))
      ) {
        return;
      }

      addTodo(todo, false);
    });

    calendar.render();
  }
}

$('#view-period-select').on('change', e => {
  switch (e.target.value) {
    case 'month':
      calendar.changeView('month', true)
      break
    case 'week':
      calendar.changeView('week', true)
      // calendar.
      break
    case 'day':
      calendar.changeView('day', true)
      break
  }

  setRenderRangeText()
})

// Filter
/**
 * @param {string|object} root - query selector or DOM object
 * @param {{ csrf: string }} settings
 * @constructor
 */
function FilterComponent(root, settings = {}) {
  this.onChanged = null;

  this.filter = () => {
    console.log('FILTER');

    if (this.onChanged) {
      this.onChanged(data);
    }
  }

  const $root = $(root);

  const data = {
    companyId: null,
    contactId: null,
  }

  const els = {
    $companySelect: $root.find('.filter-company'),
    $contactSelect: $root.find('.filter-contact'),
    $contactSelectWrapper: $root.find('.filter-contact-wrapper'),
    $contactSelectLoader: $root.find('.filter-contact-loader'),
  };

  const init = () => {
    // Base initialization
    els.$companySelect.select2();
    els.$contactSelect.select2();

    // Listeners
    els.$companySelect.on('change', companySelectOnChange);
    els.$contactSelect.on('change', contactSelectOnChange);
  }

  const companySelectOnChange = () => {
    data.companyId = els.$companySelect.val();
    data.contactId = null;

    if (![null, '', undefined].includes(data.companyId)) {
      els.$contactSelect.prop('disabled', false);
      loadContacts();
    } else {
      els.$contactSelect.prop('disabled', true);
      setContacts([]);
    }

    this.filter();
  };

  const contactSelectOnChange = () => {
    data.contactId = els.$contactSelect.val() ?? null;
    this.filter();
  };

  const loadContacts = () => {
    els.$contactSelectWrapper.hide();
    els.$contactSelectLoader.show();

    axios.post('/crm/todo/get-contacts', {
      _token: settings.csrf,
      company_id: data.companyId,
    }).then(({data}) => {
      if (data?.contacts) {
        setContacts(data.contacts);
      } else {
        toast('Error', 'critic', {duration: 2000});
      }
    }).catch((error) => {
      if (error.response?.data?.message) {
        toast(error.response.data.message, 'critic', {duration: 2000});
      }
    }).finally(() => {
      els.$contactSelectWrapper.show();
      els.$contactSelectLoader.hide();
    });
  };

  const setContacts = (contacts) => {
    els.$contactSelect.find('option:not(.placeholder)').remove();

    contacts.forEach((contact) => {
      els.$contactSelect.append(new Option(contact.name, contact.id));
    });
  };

  init();
}
