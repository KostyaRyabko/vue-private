import axios from "axios";
import {
  availableRepetitionPeriods,
  changeDateOrTimeHandler,
  formValidate,
  hideDateTimeBlock,
  setCurrentDateAndTime,
  showDateTimeBlock,
} from "./commonFunctions";

import {setModalDisabledOnSubmit} from "../../helpers";
import timepicker from 'timepicker'

/** @deprecated */
const changeData = () => {
  /*let dateStart = $('input[name="task_date_start"]')
  let dateEnd = $('input[name="task_date_end"]')

  dateStart.on('change', function () {
    dateEnd.val(dateStart.val())
  })

  dateEnd.on('change', function () {
    dateStart.val(dateEnd.val())
  })*/
}

changeData();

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
});

if($('#create-or-update-todo').length != 0) {

  let assignedSellers = []

  setCurrentDateAndTime()

  $('#date-time').on('click', e => {
    if (!document.getElementById('date-time-block').classList.contains('crm-create-todo-show-date-time-block')) {
      showDateTimeBlock()
    } else {
      hideDateTimeBlock()
    }
  })

  $('#date-time-block-hide-text').on('click', e => {
    hideDateTimeBlock()
  })

  $(function() {
    const dateTimeBlock = document.getElementById('date-time-block'),
      inputs = dateTimeBlock.querySelectorAll('input, select')

    inputs.forEach(input => {
      const type = input.tagName == 'select' ? 'change' : 'input'
      input.addEventListener(type, e => {
        changeDateOrTimeHandler()
        availableRepetitionPeriods(dateTimeBlock)
      })
    })
  } ())

  // const fetchContacts = (companyId, isContactId = false) => {
  //   const form = document.getElementById('create-or-update-todo')
  //
  //   $.ajax({
  //     type: 'POST',
  //     url: form.dataset.getContacts,
  //     data: {
  //       _token: form.querySelector('input[name="_token"]').value,
  //       company_id: companyId,
  //     },
  //     success: function (data) {
  //       let contactsHTML = '<option value="0">Select contact</option>';
  //
  //       console.log(data, 'data.contacts')
  //
  //       if (data.contacts) {
  //         data.contacts.forEach((item, i) => {
  //           console.log(item)
  //           contactsHTML += `<option value="${item.id}">${item.name}</option>`
  //         })
  //       }
  //
  //       $('.contact-select').html(contactsHTML);
  //       // $('.contact-select').prop('disabled', false);
  //
  //       if (isContactId) {
  //         const contactId = form.querySelector('[name="contact_id"]')
  //         contactId.value = isContactId
  //       } else {
  //         const contactId = form.querySelector('[name="contact_id"]')
  //         contactId.value = 0
  //       }
  //     }
  //   })
  // }

  // select 2
  $(function () {
    $('#todo-sellers-ids').select2({
      language: $('html').attr('lang'),
      placeholder: $('#todo-sellers-ids').attr('data-placeholder'),
      allowClear: true
    });

    $('.select2.select2-container.select2-container--default').css({'width': '100%'})
    $('.select2-selection.select2-selection--multiple').css({
      // 'padding': '7px',
      'border' : '1px solid #DFF8EB',
      'width': '100%',
      'color': '#4A6671',
      'background' : '#F7FAFB'
    })

    $('#todo-sellers-ids').on('change', e => {
      const chooseAllSeller = document.getElementById('choose_all_seller'),
        countOfOption = e.target.querySelectorAll('option').length,
        countOfSelectedOption = $(e.target).val().length

      if (chooseAllSeller.checked && countOfOption > countOfSelectedOption) {
        chooseAllSeller.checked = false
      }
    })

  }())

  $('#choose_all_seller').on('input', e => {
    const sellerSelect = document.querySelector('select[name="sellers_id[]"]')

    if (e.target.checked) {
      assignedSellers = $(sellerSelect).val()

      const options = Array.from(sellerSelect.querySelectorAll('option'))
      const selectedIds = options.map(option => {
        return option.value
      })

      $(sellerSelect).val(selectedIds).trigger('change')
    } else {

      if (assignedSellers.length > 0) {
        $(sellerSelect).val(assignedSellers).trigger('change')
      } else {
        $(sellerSelect).val(null).trigger('change')
      }
    }
  })

  // этот код для страницы на которой нет календаря
  if ($('[data-todo-calendar]').length == 0) {

    $('#create-or-update-todo').on('submit', e => {
      e.preventDefault();

      const modalId = e.target.dataset.modalId;

      if (formValidate(e.target)) {
        setModalDisabledOnSubmit(modalId)

        const url = e.target.getAttribute('action'),
          formData = new FormData(e.target)

        axios.post(url, formData)
          .then(res => {
            console.log(res, 'res')
            MicroModal.close(modalId)
            setCurrentDateAndTime()
            e.target.reset()
            $(e.target).trigger('submitted');
          })
          .catch(err => {
            console.log(err, 'err')
          })
          .finally(() => {
            setModalDisabledOnSubmit(modalId, false)
          })


      }
    })
  }

}
