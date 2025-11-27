import moment from "moment";
import { cloneDeep } from "lodash";
import axios from "axios";
import toast from "../toast";
import {flushFormErrors, setFormErrors} from "../../helpers/form-error-handler";

/**
 * @param {string|object} el - query selector or DOM object
 * @param {{
 *   csrf: string,
 *   [entity]: {
 *     type: string,
 *     id: int|string,
 *   },
 *   [text]: {
 *     todoCreated: string,
 *     todoUpdated: string,
 *   },
 *   [onSubmit]: function,
 *   [todoData]: object,
 *   [showCancelBtn]: bool,
 *   [onCancel]: function,
 *   [onEntityChanged]: function,
 *   [withAcceptButtons]: boolean,
 *   [onAccepted]: function,
 *   [onDeclined]: function,
 *   [choosePeriodOnUpdate]: boolean,
 *   [onlyChoosePeriod]: boolean,
 *   [disableDateManualCheck]: boolean,
 * }} settings
 */
export default function (el, settings = {}) {
  const $el = jQuery(el);
  if (!$el.length) return false;

  const init = () => {
    if (settings.entity) {
      this.setEntity(settings.entity);
    }

    if (settings.todoData) {
      this.setTodoData(settings.todoData);
    }

    if (settings.showCancelBtn) {
      $el.find('.cancel-btn').show();
    }

    settings.csrf = settings.csrf ?? $el.find('[name=_token]')?.val();

    setDefaultDate();

    this._currentUser = JSON.parse($el.find('.todo-form').data('currentUser'));

    this._refs = {
      $sellersSelect: $el.find('.sellers-select'),
      $companySelect: $el.find('.company-select'),
      $contactSelect: $el.find('.contact-select'),
    }

    this._refs.$sellersSelect.select2({
      templateSelection: (state, $selectedEl) => {
        if (this._originalData) {
          const originalSeller = this._originalData.sellers.find(
            (item) => parseInt(item.id) === parseInt(state.id)
          );

          if (originalSeller) {
            switch (originalSeller.pivot?.invite_status) {
              case 'accept':
                $selectedEl.css('background', '#B7E18A');
                break;
              case 'decline':
                $selectedEl.css('background', '#F77878');
                break;
            }
          }
        }

        return state.text;
      }
    });
    this._refs.$companySelect.select2();
    this._refs.$contactSelect.select2();

    if (settings.onlyChoosePeriod) {
      $el.find('.main-form-section').hide();
      $el.find('.period-form-section').show();
      $el.find('.period-form-section-wrapper').removeClass('hide-on-disabled');
    }

    $el.find('.date-time, .date-time-block-hide').on('click', handlers.dateTimeBlockTriggerOnClick);
    $el.find('[name=task_date_start]').on('change', handlers.startDateOnChange);
    $el.find('[name=task_date_start_time]').on('change', handlers.startTimeOnChange);
    $el.find('[name=task_date_end]').on('change', handlers.endDateOnChange);
    $el.find('[name=task_date_end_time]').on('change', handlers.endTimeOnChange);
    $el.find('[name=repetition_period]').on('change', handlers.repetitionPeriodOnChange);
    $el.find('.choose-all-seller').on('click', handlers.chooseAllSellersOnClick);
    $el.find('.todo-form').on('submit', handlers.todoFormOnSubmit);
    $el.find('.cancel-btn').on('click', handlers.cancelBtnOnClick);
    this._refs.$companySelect.on('change', handlers.onCompanySelectChange);
    this._refs.$contactSelect.on('change', handlers.onContactSelectChange);
    $el.find('.accept-btn').on('click', handlers.onAcceptBtnClick);
    $el.find('.decline-btn').on('click', handlers.onDeclineBtnClick);
    $el.on('change', '.reschedule-message-enabled', handlers.processDatesChangingNotice);
    $el.find('.sellers-select').on('change', handlers.validateSelectAllCheckmark);

    this._datesChangedManually = false;
    this._timeChangedManually = false;
  };

  const handlers = {

    validateSelectAllCheckmark: (e) => {
      let totalAmount = this._refs.$sellersSelect.find('option').length
      let selectedAmount = this._refs.$sellersSelect.find('option:selected').length
      if (selectedAmount != totalAmount) {
        $el.find('.choose-all-seller').prop('checked', false);
      } else {
        $el.find('.choose-all-seller').prop('checked', true);
      }
    },

    dateTimeBlockTriggerOnClick: (e) => {
      const $dateTimeBlock = $el.find('.date-time-block');
      const $hideButton = $el.find('.date-time-block-hide');

      if ($dateTimeBlock) {
        if ($dateTimeBlock.hasClass('crm-create-todo-show-date-time-block')) {
          $dateTimeBlock.removeClass('crm-create-todo-show-date-time-block');
          $hideButton.addClass('d-none');
        } else {
          $dateTimeBlock.addClass('crm-create-todo-show-date-time-block');
          $hideButton.removeClass('d-none');
        }
      }
    },

    startDateOnChange: (e) => {
      const data = getDateData(e.target.value);

      this._startDatetime.set(data);
      this._endDatetime.set(data);

      this._endDatetime = getEndDateByStart(this._startDatetime);

      this._datesChangedManually = true;

      updateDateInputs();
    },

    switchActivityPublic: (e) => {
      if (e.target.checked) {
        $el.find('.hide-on-private').addClass('d-none');
        $el.find('.type-options-list').removeClass('required');
      } else {
        $el.find('.hide-on-private').removeClass('d-none')
        $el.find('.type-options-list').addClass('required');
      }
    },

    processDatesChangingNotice: (e) => {
      if ($el.find('.reschedule-comment').hasClass('d-none')) {
        $el.find('.reschedule-comment').removeClass('d-none');
        $el.find('[name = dates-change-comment-enabled]').val(1)
      }
    },

    endDateOnChange: (e) => {
      this._endDatetime.set(
        getDateData(e.target.value)
      );

      changeStartDateIfEndDateBefore();

      this._datesChangedManually = true;

      updateDateInputs();
    },

    startTimeOnChange: (e) => {
      this._startDatetime.set(
        getTimeData(e.target.value)
      );

      this._endDatetime = getEndDateByStart(this._startDatetime);

      this._timeChangedManually = true;

      updateDateInputs();
    },

    endTimeOnChange: (e) => {
      this._endDatetime.set(
        getTimeData(e.target.value)
      );

      changeStartDateIfEndDateBefore();

      this._timeChangedManually = true;

      updateDateInputs();
    },

    repetitionPeriodOnChange: (e) => {
      updateTimeTitle();

      const $repeatToDate = $el.find('[name=repeat_to_date]');

      if (e.target.value !== 'never') {
        $repeatToDate.removeClass('d-none');
      } else {
        $repeatToDate.addClass('d-none');
      }
    },

    chooseAllSellersOnClick: (e) => {
      if (e.target.checked) {
        this._refs.$sellersSelect.find('option').prop('selected', true);
      } else {
        this._refs.$sellersSelect.find('option').prop('selected', false);
      }

      this._refs.$sellersSelect.trigger('change');
    },

    todoFormOnSubmit: (e) => {
      e.preventDefault();

      const $ref = jQuery(e.target);

      flushFormErrors($ref);

      let repeatToDate = $ref.find('[name=repeat_to_date]').val()
        ? moment($ref.find('[name=repeat_to_date]').val())
        : null;

      let startDate = $ref.find('[name=task_date_start]').val();

      if (
        repeatToDate?.isBefore(moment(startDate))
      ) {
        repeatToDate = moment(startDate);
      }

      const data = {
        author_task_id: $ref.find('[name=author_task_id]').val(),
        header: $ref.find('[name=header]').val(),
        type_id: $ref.find('[name=type_id]').val(),
        task_date_start: startDate,
        task_date_start_time: $ref.find('[name=task_date_start_time]').val(),
        task_date_end: $ref.find('[name=task_date_end]').val(),
        task_date_end_time: $ref.find('[name=task_date_end_time]').val(),
        repeat_to_date: repeatToDate?.format('YYYY-MM-DD'),
        repetition_period: $ref.find('[name=repetition_period]').val(),
        description: $ref.find('[name=description]').val(),
        sellers_id: this._refs.$sellersSelect.val(),
        privacy_status: ($ref.find('[name=company_id]').val() == 'private') ? true : false,
        invitesEnabled: $ref.find('[name=enable_attenders]:checked').val(),
        is_comment_required: $ref.find('[name=dates-change-comment-enabled]').val(),
        reschedule_notice: $ref.find('[name=reschedule_notice]').val(),
        _token: settings.csrf,
      }


      switch (this._entity?.type) {
        case 'company':
          data['company_id'] = this._entity.id;
          break;
        case 'contact':
          data['contact_id'] = this._entity.id;
          break;
      }

      let url;
      let update_comment = false;
      if (!this.isUpdate()) {
        url = '/crm/todo/store';
      } else if (data.repetition_period === 'never' || !data.repetition_period) {
        url = `/crm/todo/update/${this._todoId}`;
        if ($('#modal-create-to-do').hasClass('is-open')) {
          update_comment = true;
        } else {
          data.is_comment_required = 1;
        }
      } else {
        if ($('#modal-create-to-do').hasClass('is-open')) {
          update_comment = true;
        } else {
          data.is_comment_required = 1;
        }

        const exceptionDate = moment(this._exceptionDate
          ? this._exceptionDate
          : this._originalData.task_date_start
        ).format('YYYY-MM-DD');

        switch ($ref.find('[name=need_to_change]:checked')?.val()) {
          case 'only_this':
            data['id'] = this._todoId;
            data['only_this'] = true;
            data['this_features_tasks'] = false;
            data['exception_date'] = exceptionDate;
            url = '/crm/todo/store';
            break;

          case 'this_features_tasks':
            data['id'] = this._todoId;
            data['only_this'] = false;
            data['this_features_tasks'] = true;
            data['exception_date'] = exceptionDate;
            url = '/crm/todo/store';
            break;

          default:
            if (
              !settings.disableDateManualCheck
              && (!this._datesChangedManually
                || (
                  getOriginalStartDate()?.isSame(this._startDatetime, 'date')
                  && getOriginalEndDate()?.isSame(this._endDatetime, 'date')
                )
              )
            ) {
              if (this._timeChangedManually) {
                data['change_date_strategy'] = 'time';
              } else {
                data['change_date_strategy'] = 'none';
              }
            }

            url = `/crm/todo/update/${this._todoId}`;
            break;
        }
      }

      data.update_comment = update_comment;

      showFromLoader();

      axios.post(url, data)
        .then((res) => {
          const text = this.isUpdate() ? settings.text?.todoCreated : settings.text?.todoCreated;

          if (text) {
            toast(text, 'success', {duration: 2000});
          }

          if (settings.onSubmit) {
            settings.onSubmit(res.data);
          }

          if (!this.isUpdate()) {
            this.reset();
          }

        })
        .catch((error) => {
          if (error.response?.data?.errors) {
            setFormErrors($ref, error.response.data.errors);
          } else if (error.response?.data?.message) {
            toast(error.response.data.message, 'critic', {duration: 2000});
          }
        })
        .finally(() => {
          hideFromLoader();
          if (this.isUpdate() && update_comment == false) {
            let url = '/crm/todo/add-contact-notice';
            if (this._entity) {
              let commentData = {
                comment: 'Default notice',
                contactId: this._entity.id
              };
              MicroModal.show('add-message-after-transfer', {
                onShow: () => {
                  $('#form-todo-separate-comment [name=contact_id]').val(this._entity.id)
                  $('#after-transfer-reschedule-notice').val('');
                  $('#after-transfer-reschedule-notice').removeClass('has-error');
                  $('#form-todo-separate-comment [name = triggered_status]').val(0)
                },
                onClose: () => {
                  if ($('#form-todo-separate-comment [name = triggered_status]').val() == 0) {
                    axios.post(url, commentData);
                  }
                },
              })
            }
          }
        });
    },

    cancelBtnOnClick: (e) => {
      this.reset();

      if (settings.onCancel) {
        settings.onCancel();
      }
    },

    onCompanySelectChange: (e) => {
      const companyId = e.target.value;

      if (!this.isUpdate()) {
        $el.find('[name=header]').val(e.target.options[e.target.selectedIndex]?.text);
      }

      if (!['', undefined, null].includes(companyId) && companyId != 'private') {
        loadContactsByCompanyId(companyId);
        $('.hide-on-private').removeClass('d-none')
        if (this._entity?.type !== 'contact') {
          this.setEntity({
            type: 'company',
            id: companyId,
          });
        }
      } else if(companyId == 'private') {
        $('.hide-on-private').addClass('d-none')
      }
    },

    onContactSelectChange: (e) => {
      const contactId = e.target.value;
      const companyId = this._refs.$companySelect.val();

      if (!this.isUpdate()) {
        let headerText = '';

        if (![null, '', undefined].includes(companyId)) {
          const companyName = this._refs.$companySelect.find(`option[value=${ companyId }]`)?.text();

          if (companyName) {
            headerText = `${companyName} `;
          }
        }

        headerText += e.target.options[e.target.selectedIndex]?.text;

        $el.find('[name=header]').val(headerText);
      }

      if (!['', undefined, null].includes(contactId)) {
        this.setEntity({
          type: 'contact',
          id: contactId,
        });
      } else if (!['', undefined, null].includes(companyId)) {
        this.setEntity({
          type: 'company',
          id: companyId
        });
      } else {
        this.setEntity({
          type: null,
          id: null,
        })
      }
    },

    onAcceptBtnClick: () => {
      if (!this._todoId) return;

      showFromLoader();

      axios.post('/crm/todo/accept', { id: this._todoId })
        .then(({data}) => {
          this.allowSubmit();
          $el.find('.accept-buttons').hide();

          this.loadDataById(this._todoId, {
            task_date_start: this._startDatetime.format('YYYY-MM-DD HH:mm'),
            task_date_end: this._endDatetime.format('YYYY-MM-DD HH:mm'),
          });

          if (settings.onAccepted) {
            settings.onAccepted(data);
          }
        })
        .catch((err) => {
          console.error(err);
          toast(err.response?.data?.message ?? 'Error', 'critic', {duration: 2000});
        })
        .finally(() => {
          hideFromLoader();
        });
    },

    onDeclineBtnClick: () => {
      if (!this._todoId) return;

      showFromLoader();

      axios.post('/crm/todo/decline', { id: this._todoId })
        .then(({data}) => {
          this.disallowSubmit();
          $el.find('.accept-buttons').hide();

          if (settings.onDeclined) {
            settings.onDeclined(data);
          }
        })
        .catch((err) => {
          console.error(err);
          toast(err.response?.data?.message ?? 'Error', 'critic', {duration: 2000});
        })
        .finally(() => {
          hideFromLoader();
        });
    },
  }; // end of handlers

  /**
   * @param {{type: string, id: (int|string)}} entity
   */
  this.setEntity = (entity) => {
    if (this._entity?.type !== entity.type || this._entity?.id !== entity.id) {
      this._entity = entity;

      if (settings.onEntityChanged) {
        settings.onEntityChanged(entity);
      }
    }
  };

  this.loadDataById = (todoId, presetData) => {
    showFromLoader();

    axios.get(`/crm/todo/${todoId}`)
      .then((res) => {
        this.setTodoData(res.data.data, presetData);

        hideFromLoader();
      })
      .catch((error) => {
        console.error(error);

        if (error.response?.data?.message) {
          toast(error.response.data.message, 'critic', {duration: 2000});
        }
      });
  };

  this.setTodoData = (data, presetData) => {
    this._baseTodoStartDatetime = data.task_date_start ? moment(data.task_date_start) : null;
    this._baseTodoEndDatetime = data.task_date_end ? moment(data.task_date_end) : null;

    data = {...data, ...presetData};

    this._originalData = data;

    if (data.id) {
      this._todoId = data.id;
    } else {
      this._todoId = null;
    }

    const authorId = data.author_task?.id ?? data.author_task_id ?? data.author?.id;

    if (data.company_id && !data.company?.id) {
      data.company = {
        ...data.company,
        id: data.company_id,
      }
    }

    if (data.is_private == 1) {
      $el.find('[name = company_id]').val('private').trigger('change');
      $el.find('.hide-on-private').hide(0);
      $('#modal-create-to-do .modal-messages-content').addClass('d-none')
      $('#modal-create-to-do .modal-main-content').addClass('col-md-12')
    } else {
      $el.find('.hide-on-private').show(0);
      $el.find('[name = company_id]').val(data.company_id).trigger('change');
      $('#modal-create-to-do .modal-messages-content').removeClass('d-none')
      $('#modal-create-to-do .modal-main-content').removeClass('col-md-12')
    }

    if (data.contact_id && !data.contact?.id) {
      data.contact = {
        ...data.contact,
        id: data.contact_id,
      }
    }

    $el.find('[name=author_task_id]').val(authorId);
    $el.find('[name=header]').val(data.header);
    $el.find('[name=type_id]').val(data.type.id);
    $el.find('[name=description]').val(data.description);
    this._refs.$sellersSelect.val(data.sellers.map((item) => item.id)).trigger('change');

    if (data.repeat_to_date) {
      $el.find('[name=repeat_to_date]').val(moment(data.repeat_to_date).format('YYYY-MM-DD'));
    }

    let companyId = null;

    if (!['', undefined, null].includes(data.company?.id)) {
        companyId = data.company.id;
    }

    if (!['', undefined, null].includes(data.contact?.id)) {
      this.setEntity({
        type: 'contact',
        id: data.contact.id,
      });

      if (!['', undefined, null].includes(data.contact.company?.id) && companyId === null) {
        companyId = data.contact.company.id;
      }
    }

    if (companyId !== null && this._refs.$companySelect.length && !data.is_private) {
      this._refs.$companySelect.val(companyId).trigger('change');
    }

    $el.find('.hidden-company')?.val(companyId);
    $el.find('.hidden-contact')?.val(data.contact?.id);

    if (data.task_date_start) {
      this._startDatetime = moment(data.task_date_start);
    }

    if (data.task_date_end) {
      this._endDatetime = moment(data.task_date_end);
    }

    let repetitionPeriod;

    if (parseInt(data.repeated_every_day)) {
      repetitionPeriod = 'repeated_every_day';
    } else if (parseInt(data.repeated_every_week)) {
      repetitionPeriod = 'repeated_every_week';
    } else if (parseInt(data.repeated_every_month)) {
      repetitionPeriod = 'repeated_every_month';
    } else if (parseInt(data.repeated_every_year)) {
      repetitionPeriod = 'repeated_every_year';
    } else {
      repetitionPeriod = 'never';
    }

    if (repetitionPeriod) {
      $el.find('[name=repetition_period]').val(repetitionPeriod);
    }
console.log('current user: ' + this._currentUser.id);
    if (data.id && settings.withAcceptButtons && data.sellers.length) {
      const isAssignOnCurrUsers = data.sellers.find(seller => seller.id === this._currentUser.id);

      if (isAssignOnCurrUsers) {
        switch (isAssignOnCurrUsers.pivot.invite_status) {
          case 'accept':
            this.allowSubmit();
            $el.find('.accept-buttons').hide();
            break;
          case null:
            if (
              [null, undefined, ''].includes(this._currentUser?.id)
              || parseInt(data.author_task.id) !== parseInt(this._currentUser.id)
            ) {
              this.disallowSubmit();
              $el.find('.accept-buttons').show();
            }
            break;
          default:
            this.allowSubmit();
            break;
        }
      } else {
        this.allowSubmit();
        $el.find('.accept-buttons').hide();
      }
    }

    if (settings.onlyChoosePeriod) {
      $el.find('.period-form-section').show();
    } else {
      $el.find('.period-form-section').hide();
    }

    this.setNeedToChange('all_tasks');

    if (data.repeated_every_day || data.repeated_every_month
      || data.repeated_every_week || data.repeated_every_year) {

      $el.find('[name=repeat_to_date]').removeClass('d-none');

      if (settings.choosePeriodOnUpdate || settings.onlyChoosePeriod) {
        $el.find('.period-form-section').show();
      }
    }

    if (data.exception_date) {
      this._exceptionDate = data.exception_date;
    }

    updateDateInputs();

    this._datesChangedManually = false;
    this._timeChangedManually = false;
  }

  this.reset = () => {
    const $authorIdInput = $el.find('[name=author_task_id]');
    const oldAuthorId = $authorIdInput.val();

    this._todoId = null;
    $el.find('.todo-form').trigger('reset');

    this._refs.$companySelect.trigger('change');
    this._refs.$sellersSelect.trigger('change');
    this._refs.$contactSelect.trigger('change');

    this._startDatetime = null;
    this._endDatetime = null;

    setDefaultDate();

    $authorIdInput.val(oldAuthorId);
  };

  this.disallowSubmit = () => {
    $el.find('button[type=submit], .hide-on-disabled').hide();
    $el.find('.main-form-section').addClass('disabled');
  };

  this.allowSubmit = () => {
    $el.find('button[type=submit], .hide-on-disabled').show();
    $el.find('.main-form-section').removeClass('disabled');
  };

  this.isUpdate = () => {
    return Boolean(this._todoId);
  };

  this.submit = () => {
    $el.find('.todo-form').trigger('submit');
  };

  this.getRepetitionPeriod = () => {
    return $el.find('[name=repetition_period]').val();
  };

  this.setNeedToChange = (val) => {
    $el.find('[name=need_to_change]').each((i, item) => {
      item.checked = item.value === val;
    });
  };

  this.setStartDate = (date) => {
    this._startDatetime = roundDate(moment(date));
    updateDateInputs();
  }

  this.setEndDate = (date) => {
    this._endDatetime = roundDate(moment(date));
    updateDateInputs();
  }

  const setDefaultDate = () => {
    this._startDatetime = roundDate(moment(Date.now()));
    this._endDatetime = getEndDateByStart(this._startDatetime);

    updateDateInputs();
  };

  const updateTimeTitle = () => {
    let date = this._startDatetime.format('YYYY-MM-DD');
    const endDate = this._endDatetime.format('YYYY-MM-DD');
    const time = `${this._startDatetime.format('HH:mm')} - ${this._endDatetime.format('HH:mm')}`;

    if (date !== endDate) {
      date += ` - ${endDate}`;
    }

    const repetitionPeriod = $el.find('[name=repetition_period] :selected').first()?.data('locale');

    $el.find('.date-time .date-range').html(date)
    $el.find('.date-time .time-range').html(time);
    $el.find('.date-time .repetition-period').html(repetitionPeriod);
  };

  const updateDateInputs = () => {
    $el.find('[name=task_date_start]').val(this._startDatetime.format('YYYY-MM-DD'));
    $el.find('[name=task_date_start_time]').val(this._startDatetime.format('HH:mm'));

    $el.find('[name=task_date_end]').val(this._endDatetime.format('YYYY-MM-DD'));
    $el.find('[name=task_date_end_time]').val(this._endDatetime.format('HH:mm'));

    setMinRepetitionPeriod();

    updateTimeTitle();
  };

  const loadContactsByCompanyId = (id) => {
    const $ref = this._refs.$contactSelect;
    const $wrapperRef = $el.find('.contact-select-wrapper')
    const $loaderRef = $el.find('.contact-select-loader');

    if ($ref.length) {
      $wrapperRef.hide();
      $loaderRef.show();

      axios.post('/crm/todo/get-contacts', {
        _token: settings.csrf,
        company_id: id,
      }).then(({data}) => {
        $ref.find('option').remove();

        if (data?.contacts) {
          $ref.append(new Option());

          data.contacts.forEach((contact) => {
            const isSelected = this._entity.type === 'contact' && contact.id === this._entity.id;

            $ref.append(new Option(contact.name, contact.id, isSelected, isSelected));
          });

          $ref.prop('disabled', false);
          $ref.trigger('change');
        } else {
          toast('Error', 'critic', {duration: 2000});
        }
      }).catch((error) => {
        if (error.response?.data?.message) {
          toast(error.response.data.message, 'critic', {duration: 2000});
        }
      }).finally(() => {
        $wrapperRef.show();
        $loaderRef.hide();
      })
    }
  };

  const showFromLoader = () => {
    $el.find('.todo-form').hide();
    $el.find('.todo-form-loader').show();
  };

  const hideFromLoader = () => {
    $el.find('.todo-form').show();
    $el.find('.todo-form-loader').hide();
  };

  const changeStartDateIfEndDateBefore = () => {
    if (this._startDatetime.isAfter(this._endDatetime)) {
      const newStartDate = getStartDateByEnd(this._endDatetime);

      this._startDatetime.set({
        date: newStartDate.date(),
        month: newStartDate.month(),
        year: newStartDate.year(),
        hour: newStartDate.hour(),
        minute: newStartDate.minute(),
      });

      /*if (this._startDatetime.isAfter(this._endDatetime)) {
        this._startDatetime.set({
          hour: newStartDate.hour(),
          minute: newStartDate.minute(),
        })
      }*/
    }
  };

  const setMinRepetitionPeriod = () => {
    const $ref = $el.find('[name=repeat_to_date]');

    const startDatetime = this._baseTodoStartDatetime ?? this._startDatetime;

    if (startDatetime) {
      $el.find('[name=repeat_to_date]')?.attr('min', startDatetime.format('YYYY-MM-DD'));

      if ($ref.val() && moment($ref.val()).isBefore(startDatetime)) {
        $ref.val(startDatetime.format('YYYY-MM-DD'));
      }
    }
  };

  init();

  /**
   * @returns {moment.Moment|null}
   */
  const getOriginalStartDate = () => {
    return this._originalData?.task_date_start ? moment(this._originalData?.task_date_start) : null;
  }

  /**
   * @returns {moment.Moment|null}
   */
  const getOriginalEndDate = () => {
    return this._originalData?.task_date_end ? moment(this._originalData?.task_date_end) : null;
  }
};

/**
 * @param {Moment} startDate
 */
const getEndDateByStart = (startDate) => {
  return cloneDeep(startDate).add(1, 'hours');
}

/**
 * @param {Moment} endDate
 * @returns {*}
 */
const getStartDateByEnd = (endDate) => {
  return cloneDeep(endDate).subtract(1, 'hours');
}

/**
 * @param {moment.Moment} date
 * @param {int} roundToMinutes
 */
const roundDate = (date, roundToMinutes = 15) => {
  if (date.minute() % roundToMinutes) {
    const minutes = roundToMinutes - (date.minute() % roundToMinutes);
    date.add(minutes, 'minutes');
  }

  return date;
}

/**
 * @param {string} date
 */
const getDateData = (date) => {
  const momentDate = moment(date);

  return {
    date: momentDate.date(),
    month: momentDate.month(),
    year: momentDate.year(),
  };
};

/**
 * @param {string} time
 */
const getTimeData = (time) => {
  const timeData = time.split(':');

  return {
    hour: timeData[0],
    minute: timeData[1],
  }
}

$(document).ready(function() {
  $('body').on('submit', '#form-todo-separate-comment', function(e) {
    e.preventDefault();
    console.log('submit triggered')
    if ($('#after-transfer-reschedule-notice').val() != '') {
      let url = '/crm/todo/add-contact-notice';
      let data = {
        comment: $('#after-transfer-reschedule-notice').val(),
        contactId: $('#form-todo-separate-comment [name=contact_id]').val()
      };
      axios.post(url, data)
        .then((res) => {
          MicroModal.close('add-message-after-transfer');
          $('#form-todo-separate-comment').trigger('reset');
          $('#form-todo-separate-comment [name = triggered_status]').val(1)
        });
    } else {
      $('#after-transfer-reschedule-notice').addClass('has-error');
    }
  });
})
