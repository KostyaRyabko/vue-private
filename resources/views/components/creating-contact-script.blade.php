<script>
  $(function() {
    let contactsData = {!! json_encode($contacts); !!},
      isShopAdmin = {{ \App\Helpers\Helper::isShopAdmin() ? 1 : 0 }};

    $('#contact-modal-form').on('submit', function(e) {
      e.preventDefault();
      $('#contact-modal-form [name=email]').removeClass('has-error');
      let selector = $('#contact-modal-form [name = source-select]').val();
      $.post('{{ route(locale(). '.create-contact') }}', {
        '_token': "{{ csrf_token() }}",
        'name': $('#contact-modal-form [name = name]').val(),
        'email': $('#contact-modal-form [name = email]').val(),
        'phone': $('#contact-modal-form [name = phone]').val(),
        'type': $('#contact-modal-form [name = type]').val(),
        'user_role': $('#contact-modal-form [name = user_role]:checked').val()
      }).done(function(data) {
        $('.contacts-selector-list').append('<option autocomplete="off" data-name="' + data.name + '" ' +
          'data-email="' + data.email + '" ' +
          'data-phone="' + data.phone_number + '" ' +
          'data-type="' + data.type + '" ' +
          'data-user_role="' + data.user_role + '" ' +
          'value="' + data.primary_id + '">' + data.name + '</option>');

        if (selector != '') {
          contactsData.push({
            "id": data.id,
            "name": data.name,
            "email": data.email,
            "phone": data.phone_number,
            "type": data.type,
            "user_role": data.user_role,
            "primary_id": data.primary_id,
            "phone_number": data.phone_number
          });
          $('.' + selector + '-contact-selector').val(data.primary_id).trigger('change');
        }

        $('#contact-modal-form [name = source-select]').val('');
        $('#contact-modal-form').trigger('reset');
        MicroModal.close('modal-1-contact');
      }).fail(function() {
        $('#contact-modal-form [name=email]').addClass('has-error');
      }).always(function() {
        $('body .preloader').addClass('d-none');
      });
    });

    $('.close-object-button').on('click', function() {
      if (!confirm('{{ __('base.close_object ') }}')) {
        return;
      }
      let url = $(this).data('url');
      let token = $("meta[name=csrf-token]").attr("content");
      $('<form action="' + url + '" method="post"><input type="hidden" name="_token" value="' + token +
        '"></form>').appendTo('body').submit().remove();
    });

    $('.edit-site-button').on('click', function() {
      const modal = $('#modal-edit-site');
      let contactId = $(this).data('contact-id');
      let currentContact = $(this).data('currentContact');

      modal.find('#change-name').val($(this).data('name'));
      modal.find('#change-ort').val($(this).data('city'));
      modal.find('#change-address').val($(this).data('address'));
      modal.find('#change-postnummer').val($(this).data('zip'));

      let secondaryContactsList = $(this).data('secondary-contacts');
      let switchflag = false;
      secondaryContactsList.forEach((element) => {
        if (currentContact == element.id) {
          switchflag = true;
        }
      });
      if (currentContact == contactId) {
        switchflag = true;
      }

      modal.find('.hide-if-not-contact').hide(0);
      modal.find('#secondaryContactsTable tbody').empty();
      modal.find('#contact_id option').remove();
      contactsData.forEach(function(item) {
        if (!isShopAdmin && contactId !== item.id) {
          return;
        }
        let attrs = {
          value: item.id
        };
        if (contactId == item.id) {
          attrs.selected = 'selected';
        }
        modal.find('#contact_id')
          .append($("<option></option>")
            .attr(attrs)
            .text(item.name));
      });
      let secondaryTr = '';
      secondaryContactsList.forEach(function(item) {
        secondaryTr += '<tr class="secondary-contact" id="contact-' + item.id + '" data-id="' + item.id + '">' +
          '<td><input type="hidden" name="secondary_contact_add[]" value="' + item.id + '">' +
          item.name + '</td>' +
          '<td class="text-center">' +
          '<span style="cursor: pointer" class="remove-secondary-contact text-color-critic-strong" ' +
          'data-first="1" data-id="' + item.id + '"><img src="/assets/images/heroicons/outline/trash.svg" class="heroicon" alt="">' +
          '</td></tr>';
      });

      modal.find('#secondaryContactsTable tbody').append(secondaryTr);
      modal.find('#change_contact_object_id').val($(this).data('object-id'));
      modal.find('#change_secondary_contact_object_id').val($(this).data('object-id'));
      if (switchflag) {
        modal.find('.hide-if-not-contact').show(0);
      }
      MicroModal.show('modal-edit-site', {
        disableScroll: true,
        disableFocus: false,
      });

      setContactOptionsInUpdateModal();
    });

    $('#modal-edit-site').on('change', '#secondaryContacts', function() {
      const modal = $('#modal-edit-site');

      if ($(this).val() !== "-1") {
        let el = modal.find('#contact-' + $(this).val());
        if (!el.length) {
          let tr = '<tr class="secondary-contact" id="contact-' + $(this).val() + '" data-id="' + $(this).val() + '">' +
            '<td><input type="hidden" name="secondary_contact_add[]" value="' + $(this).val() + '">' +
            $(this).find(':selected').text().trim() + '</td>' +
            '<td class="text-center">' +
            '<span style="cursor: pointer" class="remove-secondary-contact text-color-critic-strong" ' +
            'data-id="' + $(this).val() + '"><img src="/assets/images/heroicons/outline/trash.svg" class="heroicon" alt=""></span>' +
            '</td></tr>';
          modal.find('#secondaryContactsTable tbody').append(tr);
        }
        let removeInput = modal.find('#remove-contact-' + $(this).val());
        if (removeInput.length) {
          removeInput.first().remove();
        }

        setContactOptionsInUpdateModal();
      }
    })
    $('#secondaryContactsTable').on('click', '.remove-secondary-contact', function() {
      if ($(this).data('first') == '1') {
        let el = $('#remove-contact-' + $(this).data('id'));
        if (!el.length) {
          let tr = '<tr style="display: none" id="remove-contact-' + $(this).data('id') + '"><td><input type="hidden" name="secondary_contact_remove[]" value="' + $(this).data('id') + '"></td><td></td></tr>';
          $('#secondaryContactsTable tbody').append(tr);
        }
        $(this).closest('tr').remove();
      }
      let addInput = $('#contact-' + $(this).data('id'));
      if (addInput.length) {
        addInput.first().remove();
      }

      setContactOptionsInUpdateModal();
    });

    $('.modal__close_one').on('click', function() {
      const modalId = $(this).closest('.modal').attr('id');
      const modal = document.getElementById(modalId);
      modal.classList.remove('is-open');
      modal.setAttribute('aria-hidden', 'true');
      $('body').css('overflow', '');
    });

    $('.modal__close').on('click', function() {
      const modalId = $(this).closest('.modal').attr('id');
      const modal = document.getElementById(modalId);
      modal.classList.remove('is-open');
      modal.setAttribute('aria-hidden', 'true');
      $('body').css('overflow', '');
    });

    $('#modal-form').submit((e) => {
      $('#modal-submit').attr('disabled', true);
    });

    const selectedContactsInCreateModal = [];

    $('#objectCreateSecondaryContacts').change(function(e) {
      e.preventDefault();

      if ($(this).val() == 'create') {
        MicroModal.show('modal-1-contact', {
          disableScroll: true,
          onClose: () => {
            $('body').css('overflow', '');
          }
        });
        $('#modal-1-contact input[name = source-select]').val('modal-secondary');
        $(this).val('');
      } else {
        const selectedContact = selectedContactsInCreateModal.find(function(item) {
          return parseInt(item.id) === parseInt(e.target.value);
        });

        if (!selectedContact) {
          const contact = contactsData.find(function(item) {
            return parseInt(item.id) === parseInt(e.target.value);
          });

          if (contact) {
            selectedContactsInCreateModal.push(contact);
            buildSecondContactTableInAddModal(selectedContactsInCreateModal);
          }
        }

        setContactOptionsInCreateModal();

        e.target.value = '';
      }
    });

    $('#contact_id').on('change', function(e) {
      const contactId = e.target.value;

      if (![null, undefined, ''].includes(contactId)) {
        $(`#secondaryContactsTable .remove-secondary-contact[data-id=${ contactId }]`).click();
      }
      setContactOptionsInUpdateModal();
    });

    $('#customer_contact_id').on('change', function(e) {
      const contactId = e.target.value;
      if (![null, undefined, ''].includes(contactId)) {
        $(`#objectCreateSecondaryContactsTable .add-modal-remove-second-contact[data-id=${ contactId }]`).click();
      }
      setContactOptionsInCreateModal();
    });

    function buildSecondContactTableInAddModal(data) {
      let html = '';

      if (data.length > 0) {
        $("#objectCreateSecondaryContactsTable").css('display', '');
      } else $("#objectCreateSecondaryContactsTable").css('display', 'none');

      data.forEach(function(item) {
        html += `
            <tr class="secondary-contact" id="add-modal-contact-${item.id}" data-id="${item.id}">
              <td>
                <input type="hidden" name="second_contacts_id[]" value="${item.id}">
                ${item.name}
              </td>
              <td class="text-center">
                <span
                  style="cursor: pointer"
                  class="text-color-critic-strong add-modal-remove-second-contact"
                  data-id="${item.id}">
                  <img src="/assets/images/heroicons/outline/trash.svg" class="heroicon" alt="">
                </span>
              </td>
            </tr>
          `
      });

      if (data.length > 0) {
        html += '</tbody>';
      }

      const tbody = document.querySelector('#objectCreateSecondaryContactsTable tbody');

      if (tbody) {
        tbody.innerHTML = html;
      }

      $('.add-modal-remove-second-contact').click(function() {
        const contactId = this.dataset.id;
        const arrIndex = selectedContactsInCreateModal.findIndex(function(item) {
          return parseInt(item.id) === parseInt(contactId);
        });

        if (arrIndex !== -1) {
          selectedContactsInCreateModal.splice(arrIndex, 1);
          buildSecondContactTableInAddModal(selectedContactsInCreateModal);
        }

        setContactOptionsInCreateModal();
      })
    }

    function setSecondContactOptions(select, mainContactId, secondaryContactTable) {
      const $el = $(select);
      const selectedContactsId = [];

      selectedContactsId.push(parseInt(mainContactId));
      $(secondaryContactTable).find('.secondary-contact').each((i, item) => {
        selectedContactsId.push(parseInt(item.dataset.id));
      });

      $el.find('option:not(:first)[value!="create"]').remove();

      const contacts = contactsData.filter((c) => !selectedContactsId.includes(c.id));

      contacts.forEach((c) => {
        $el.append(new Option(c.name, c.id));
      });
    }

    function setContactOptionsInUpdateModal() {
      setSecondContactOptions(
        $('#secondaryContacts'), $('#contact_id').val(), $('#secondaryContactsTable')
      );
    }

    function setContactOptionsInCreateModal() {
      setSecondContactOptions(
        $('#objectCreateSecondaryContacts'), $('#customer_contact_id').val(), $('#objectCreateSecondaryContactsTable')
      );
    }

    $(document).on('change', '.selectContact1', function(e) {
      e.preventDefault()
      if ($(this).val() === "create") {
        MicroModal.show('modal-1-contact', {
          disableScroll: true,
        });
        $('#modal-1-contact input[name = source-select]').val('modal-primary');
        $(this).val('')
      }
    });

    $(document).ready(function() {
      function closeAllCustomSelects() {
        $('.custom-select').removeClass('active-select');
        $('.options-list').hide();
      }

      function handleCustomSelectClick(event) {
        const target = $(event.target);
        if (
          !target.closest('.custom-select').length &&
          !target.closest('.options-list').length
        ) {
          $('.custom-select').removeClass('active-select');
          $('.options-list').hide();
        }
      }

      $('.select-header').click(function() {
        let customSelect = $(this).closest('.custom-select');
        let optionsList = customSelect.find('.options-list');

        if (optionsList.is(':hidden')) {
          closeAllCustomSelects();
          customSelect.addClass('active-select');
          optionsList.show();
        } else {
          customSelect.removeClass('active-select');
          optionsList.hide();
        }
      });

      $('.options-list li').click(function() {
        let selectedOption = $(this);
        let customSelect = selectedOption.closest('.custom-select');
        let radioInput = selectedOption.find('input[type="radio"]');
        let label = selectedOption.find('label').text();
        let selectOption = customSelect.find('.select-option');

        customSelect.find('.options-list li').removeClass('active');
        selectedOption.addClass('active');
        radioInput.prop('checked', true);
        selectOption.text(label);

        let optionText = $(this).find('label').text();
        $(this).closest('.custom-select').find('.selected-option').text(optionText);

        $(this).addClass('selected').siblings().removeClass('selected');
        $(this).closest('.options-list').hide();
      });

      $(document).on('click', '.modal', handleCustomSelectClick);

      $('.modal__container').on('click', handleCustomSelectClick);
    });

    // Duplicate contact button functionality
    $('.duplicate-site-button').on('click', function() {
      const modal = $('#modal-duplicate-site');

      modal.find('#duplicate-name').val('');
      modal.find('#duplicate-ort').val($(this).data('city'));
      modal.find('#duplicate-address').val($(this).data('address'));
      modal.find('#duplicate-postnummer').val($(this).data('zip'));

      let secondaryContactsList = $(this).data('secondary-contacts');
      let contactId = $(this).data('contact-id');
      modal.find('#duplicate-contact_id option').remove();
      contactsData.forEach(function(item) {
        if (!isShopAdmin && contactId !== item.id) {
          return;
        }

        let attrs = {
          value: item.id
        };
        if (contactId == item.id) {
          attrs.selected = 'selected';
        }
        modal.find('#duplicate-contact_id')
          .append($("<option></option>")
            .attr(attrs)
            .text(item.name));
      });

      let secondaryTr = '';
      secondaryContactsList.forEach(function(item) {
        secondaryTr += createSecondaryContactTr(item.id, item.name);
      });

      modal.find('.secondaryContactsTable tbody').html(secondaryTr);

      MicroModal.show('modal-duplicate-site', {
        disableScroll: true,
        disableFocus: false,
      });

      setContactOptionsInDuplicateModal();
    });

    // update contact options on duplicate modal
    function setContactOptionsInDuplicateModal() {
      setSecondContactOptions(
        $('#duplicate-secondary_contact_id'), $('#duplicate-contact_id').val(), $('#duplicate-secondaryContactsTable')
      );
    }

    const createSecondaryContactTr = function(id, name) {
      return '<tr class="secondary-contact table-contactId-' + id + '" data-id="' + id + '">' +
        '<td>' +
        '<input type="hidden" name="second_contacts_id[]" value="' + id + '">' +
        name +
        '</td>' +
        '<td class="text-center">' +
        '<span style="cursor: pointer" class="remove-secondary-contact text-color-critic-strong" data-id="' + id + '">' +
        '<img src="/assets/images/heroicons/outline/trash.svg" class="heroicon" alt="">' +
        '</td>' +
        '</tr>';
    }

    $('#modal-duplicate-site').on('change', 'select.modal-primary-contact-selector', function(e) {
      const modal = $(this).closest('.modal'),
        contactId = e.target.value;

      if (![null, undefined, ''].includes(contactId)) {
        modal.find(`.remove-secondary-contact[data-id=${ contactId }]`).click();
      }

      setContactOptionsInDuplicateModal();
    }).on('change', 'select.modal-secondary-contact-selector', function() {
      const modal = $(this).closest('.modal');

      if ($(this).val() !== "-1") {
        let addInput = modal.find('.table-contactId-' + $(this).val());
        if (!addInput.length) {
          let secondaryTr = createSecondaryContactTr($(this).val(), $(this).find(':selected').text().trim());

          modal.find('.secondaryContactsTable tbody').append(secondaryTr);
        }

        setContactOptionsInDuplicateModal();
      }
    }).find('table.secondaryContactsTable').on('click', '.remove-secondary-contact', function() {
      const row = $(this).closest('tr.secondary-contact');
      if (row.length) {
        row.remove();
      }

      setContactOptionsInDuplicateModal();
    });
  });
</script>
