import MicroModal from 'micromodal';
import {getTrans} from "../helpers";
import toast from "../components/toast";

let createNewWishlistCustomerBlock = null
let modalList = null
let curCompany = {}
const locale = {
  chooseClient: '',
  chooseAll: ''
}

if (document.getElementById('customer-new-wrapper')) {
  const defaultCustomerBlock = document.getElementById('customer-new-wrapper');
  // curCompany.name = defaultCustomerBlock
  //   .querySelector('.customer-block')
  //   .querySelector('[data-customer-name]')
  //   .innerText
  curCompany.name = defaultCustomerBlock
    .querySelector('.customer-block')
    .dataset.customerName;

  curCompany.id = defaultCustomerBlock
    .querySelector('.customer-block')
    .dataset.newWishlistCompanyId

  createNewWishlistCustomerBlock = defaultCustomerBlock.innerHTML
  modalList = $('#customer-new-wrapper')

  locale.chooseClient = document.getElementById('modal-wishlist-attach-user').dataset.chooseClient
  locale.chooseAll = document.getElementById('modal-wishlist-attach-user').dataset.chooseAll
}

let $controlPanelWishlist = $('.control-panel-wishlist');
const createWishlist = (e) => {
  e.preventDefault();
  let $wishlistName = $("input[name='wishlist_name']");
  let url = $('.create-wishlist').attr('action');
  let contactsIds = [];
  let companyIds = [];
  $('#modal-wishlist').find('.contact-ids:checkbox:checked').each(function () {
    if (!isNaN(parseInt($(this).val()))) {
      contactsIds.push($(this).val());
      if(companyIds.indexOf($(this).data('company-id')) === -1) {
        companyIds.push($(this).data('company-id'));
      }
    }
  });
  let data = {
    'wishlist_name':$wishlistName.val(),
    'contacts': contactsIds,
    'companies': companyIds
  };
  axios.post(url, data).then((response) => {
    if(typeof response.data.status === 'undefined') {
      $('.sidebar-wishlist').append(
        "<div data-id='" + response.data.id + "' class=' col-sm-6 col-md-4 col-lg-4 sidebar-list-level-1 wishlist '>" +
        "   <span class='sidebar-link-wrapper'>" +
        "     <a class='sidebar-link' href='"+ response.data.route +"'>"+
        response.data.wishlist_name +
        "    </a>" +
        "<span class='control-panel-wishlist' data-id='"+ response.data.id +"'>" +
        " <i " +
        "   class='fas fa-users' " +
        "   data-micromodal-trigger='modal-wishlist-attach-user' " +
        "   data-contacts='" + JSON.stringify(response.data.contacts) + "' " +
        "   data-wishlist-id='" + response.data.id + "' " +
        " ></i> " +
        "   <i class='fas fa-edit edit-wishlist'" +
        "      data-micromodal-trigger='modal-edit'" +
        "      data-wishlist-name='"+ response.data.wishlist_name +"'" +
        "      data-wishlist-id='"+ response.data.id +"'></i>" +
        " <i class='fas fa-trash-alt delete-wishlist' " +
        "   data-route='"+ response.data.route_delete  +"'" +
        "   data-id='"+ response.data.id +"'></i>" +
        "</span>" +
        "</div>"
      );

      $controlPanelWishlist = $('.control-panel-wishlist');
      $controlPanelWishlist.on('click', '.delete-wishlist', deleteWishlist);
      $controlPanelWishlist.on('click', '.edit-wishlist', editWishList);

      refreshFormCreateNewWishlist()
    }
    userIconClickHandler()
    MicroModal.init({
      onClose: () => {
        document.activeElement.blur();
      }
    });

    $('#modal-wishlist').removeClass('is-open');
    document.activeElement.blur();
  });
};

const createOnlyWishlist = (e) => {
  e.preventDefault();
  let $wishlistName = $("input[name='wishlist_name']");
  let url = $('.create-wishlist').attr('action');
  let data = {
    'wishlist_name':$wishlistName.val()
  };
  axios.post(url, data).then((response) => {
    if(typeof response.data.status === 'undefined') {
      $('.sidebar-wishlist').append(
        "<div data-id='" + response.data.id + "' class=' col-sm-6 col-md-4 col-lg-4 sidebar-list-level-1 wishlist '>" +
        "   <span class='sidebar-link-wrapper'>" +
        "     <a class='sidebar-link' href='"+ response.data.route +"'>"+
        response.data.wishlist_name +
        "    </a>" +
        "<span class='control-panel-wishlist' data-id='"+ response.data.id +"'>" +
        "   <i class='fas fa-edit edit-wishlist'" +
        "      data-micromodal-trigger='modal-edit'" +
        "      data-wishlist-name='"+ response.data.wishlist_name +"'" +
        "      data-wishlist-id='"+ response.data.id +"'></i>" +
        " <i class='fas fa-trash-alt delete-wishlist' " +
        "   data-route='"+ response.data.route_delete  +"'" +
        "   data-id='"+ response.data.id +"'></i>" +
        "</span>" +
        "</div>"
      );
      $wishlistName.val('');
      $controlPanelWishlist = $('.control-panel-wishlist');
      $controlPanelWishlist.on('click', '.delete-wishlist', deleteWishlist);
      $controlPanelWishlist.on('click', '.edit-wishlist', editWishList);

    }
    userIconClickHandler()
    MicroModal.init({
      onClose: () => {
        document.activeElement.blur();
      }
    });

    $('#modal-wishlist').removeClass('is-open');
    document.activeElement.blur();
  });
};

const deleteWishlist = (e) => {
  if (!confirm(getTrans('confirm_remove_wishlist'))) {
    return false;
  }
  e.preventDefault();
  const targetClick = $(e.target);
  const currentIdCategory = window.location.pathname.split('/').pop();
  let data = {
    'id':targetClick.data('id')
  };
  let url = targetClick.data('route');

  axios.post(url, data).then((response) => {

    if(response.data.delete === 'success') {
      $('div[data-id=' + data.id + ']').remove();
    }

    if(Number(currentIdCategory) === data.id) {
      window.location.href = response.data.route_redirect
    }
  });
};

const editWishList = (e) => {
  e.preventDefault();
  $("input[name=edit_wishlist_name]").val($(e.target).attr('data-wishlist-name'));
  $("input[name=edit_wishlist_id]").val($(e.target).data('wishlist-id'));
};

const updateWishListName = (e) => {
  let $editWishlistName = $("input[name=edit_wishlist_name]");
  e.preventDefault();
  e.stopPropagation();
  let data = {
    'id':$("input[name=edit_wishlist_id]").val(),
    'wishlist_name': $editWishlistName.val()
  };
  let url = $('#update-wishlist').attr('action');

  axios.post(url, data).then((response) => {
    if(response.data.update === 'success') {
      $('div[data-id=' + data.id + '] a.sidebar-link').text(response.data.wishlist_name);
      $('.edit-wishlist[data-wishlist-id=' + data.id + ']').attr('data-wishlist-name', response.data.wishlist_name);
      $('.wishlist-name-header').text(response.data.wishlist_name);
    }
    MicroModal.close('modal-edit');
    document.activeElement.blur();
    $editWishlistName.val('');
  });
};

const submitUpdatedWishList = (e) => {
  e.preventDefault();

  const id = $('input[type="hidden"][name="id"]').val()
  const contactsIds = [];
  const companyIds = [];
  $('.contact-ids:checkbox:checked').each(function() {
    let id = parseInt($(this).val());
    if (!isNaN(id)) {
      contactsIds.push(id);
      if(companyIds.indexOf($(this).data('company-id')) === -1) {
        companyIds.push($(this).data('company-id'));
      }
    }
  })

  const url = e.target.getAttribute('action')

  axios.post(url, {
    'id': id,
    'contacts': contactsIds,
    'companies': companyIds
  }).then((response) => {
    // console.log(response.data.contacts);
    const iconUsers = document.querySelector(`.fas.fa-users[data-wishlist-id="${id}"]`);
    iconUsers.dataset.contacts = JSON.stringify(response.data.contacts);
    document.querySelector('#modal-wishlist-attach-user').classList.remove('is-open');
  })
}

$controlPanelWishlist.on('click', '.delete-wishlist', deleteWishlist);
$controlPanelWishlist.on('click', '.edit-wishlist', editWishList);
$('#modal-edit').on('click', '.update-wishlist-btn', updateWishListName);
$('.create-wishlist-btn').on('click', createWishlist);
$('.create-only-wishlist-btn').on('click', createOnlyWishlist);
$('#form-update-wishlist').on('submit', submitUpdatedWishList);

$('#toggle-create-wishlist').on('click', function (){
  $('.displayed-form').toggle('slow');
});

const cooseAllContactsInCustomer = () => {
  const chooseAllCbs =  document.querySelectorAll('[name="choose_all"]')
  chooseAllCbs.forEach(item => {
    item.addEventListener('click', () => {
      const customerBlock = item.closest('.customer-block')

      if (customerBlock) {
        const checkBoxses = customerBlock.querySelectorAll('input[type="checkbox"].contact-ids')
        checkBoxses.forEach(chb => {
          chb.checked = item.checked
        })
      }
    })
  });
}

const addAndChooseAllCompanies = (isNewList = true, e) => {
  const str = isNewList ? 'new' : 'existing'
  const customerWraper = $(`#customer-${str}-wrapper`)

  if (e.target.checked) {
    let customers = $(`#customer-search-in-${str}-wishlist option`)
    if (customers.length === 0) {
      return
    }

    document.getElementById(`wishlist-search-${str}`).classList.remove('d-none')

    customerWraper.find('[data-customer-name]')
    customerWraper.empty()

    for (let i = 1; i < customers.length; i++) {
      const block = HTMLAppearenceOfOneCompany($(customers[i]).data('customer'), [], str)
      customerWraper.append(block);
    }
    renderSearchDropdownOfExistingWishlist(isNewList)
  }

  const checkBoxses = customerWraper.find('input[type="checkbox"].contact-ids')
  for (let i = 0; i < checkBoxses.length; i++) {
    $(checkBoxses[i]).prop('checked', e.target.checked);
  }
  cooseAllContactsInCustomer()
}

$(function(){
  cooseAllContactsInCustomer()
  addCompanyToWishlist(true)
  addCompanyToWishlist(false)
  $('[name="choose_all_all_new"]').on('click', (e) => addAndChooseAllCompanies(true, e))
  $('[name="choose_all_all_existing"]').on('click', (e) => addAndChooseAllCompanies(false, e))
});

const addCompanyToWishlist = (isNewList) => {
  const str = isNewList ? 'new' : 'existing'

  $(`#add-customer-in-${str}-wishlist`).on('click', function() {
    let customer = $(`#customer-search-in-${str}-wishlist option:selected`).data('customer');
    if (!customer) {
      return
    }

    document.getElementById(`wishlist-search-${str}`).classList.remove('d-none')

    const customers = $(`#customer-${str}-wrapper`).find('[data-customer-name]')
    for (let i = 0; i < customers.length; i++) {
      if (customer.name === customers[i].innerText) {
        return
      }
    }

    addOptionToSearchDropdown({
      name: customer.company.name,
      id: customer.company_id},
      isNewList
      )

    $(`#customer-${str}-wrapper`).append(HTMLAppearenceOfOneCompany(customer, [], str));

    cooseAllContactsInCustomer()
  });
}

const renderSelectOptions = companies => {
  let options = `
    <option value="-1">
      ${locale.chooseClient}
    </option>`

  companies.forEach(company => {
    options +=
    `<option value="${company.id}">
      ${company.name}
    </option>`
  })
  return options
}

const renderSearchDropdown = (companies = [curCompany], isNewList = true) => {
  const str = isNewList ? 'new' : 'existing'
  const newWishlistSearch = document.getElementById(`${str}-wishlist-search`)

  $(newWishlistSearch).empty()
  $(newWishlistSearch).append(renderSelectOptions(companies))

  $(newWishlistSearch).select2({
    width: '100%'
  })
  $(newWishlistSearch).on('select2:select', function (e) {
    const companyInList = document.querySelector(`[data-${str}-wishlist-company-id="${$(newWishlistSearch).val()}"]`)
    companyInList.scrollIntoView();
  })
}

const addOptionToSearchDropdown = (company, isNewList = true) => {
  const str = isNewList ? 'new' : 'existing'
  const newWishlistSearch = document.getElementById(`${str}-wishlist-search`)

  var newOption = new Option(company.name, company.id, false, false);
  $(newWishlistSearch).append(newOption).trigger('change');

  $(newWishlistSearch).select2({
    width: '100%'
  })
  $(newWishlistSearch).on('select2:select', function (e) {
    const companyInList = document.querySelector(`[data-${str}-wishlist-company-id="${$(newWishlistSearch).val()}"]`)
    companyInList.scrollIntoView();
  })
}

const HTMLAppearenceOfOneCompany = (customer, users = [], str = 'new') => {
  let block =
    `<div class="customer-block mb-3" data-${str}-wishlist-company-id="${customer.company_id}">
        <div class="d-flex justify-content-between" style="background: #ebebeb;">
          <div class="m-0 p-1" data-customer-name>${customer.company.name}</div>
          <div class="d-flex p-1">
            <div class=" mr-2">${locale.chooseAll}</div>
            <div style="display: flex; align-items: center;">
              <input type="checkbox" class="contact-ids" name="choose_all">
            </div>
          </div>
        </div>
        <div class="">`

  customer.company.contacts.map(function(contact) {
    block +=
      `<div class="d-flex justify-content-between p-1 pl-2">
        <div>${contact.name}</div>
        <div>
          <input type="checkbox" data-company-id="${contact.company_id}" class="contact-ids" name="contact" value="${contact.id}" ${isChecked(contact.id, users)}>
        </div>
      </div>`
  });
  block += '</div></div>';

  return block;
}

const userIconClickHandler = () => {
  $('.fa-users').on('click', e => {
    $('input[type="hidden"][name="id"]').val(e.target.nextElementSibling.dataset.wishlistId)
    const attachedCustomers = JSON.parse(e.target.dataset.contacts)
    const allCustomers = JSON.parse(document.querySelector('[data-all-customers]').dataset.allCustomers)
    const companyIds = attachedCustomers.map(item => item.company_id).filter((value, index, self) => self.indexOf(value) === index);
    const listOfCompaniesWithAttachedCustomers = allCustomers.filter(company => {
      for (let i = 0; i < companyIds.length; i++) {
        if (company.company_id === companyIds[i]) {
          return true
        }
      }
      return false
    })
    renderExsistingModalForm(attachedCustomers, listOfCompaniesWithAttachedCustomers)
    renderSearchDropdownOfExistingWishlist(false)
  })
}

userIconClickHandler()

const isChecked = (curUserId, checkedUsers) => {
  for (let i = 0; i < checkedUsers.length; i++) {
    if (checkedUsers[i].id == curUserId) {
      return 'checked'
    }
  }
  return ''
}

const renderExsistingModalForm = (users, companies) => {
  const customerWraperJs = $('#customer-existing-wrapper')
  customerWraperJs.empty();

  let companiesHtml = ''
  companies.forEach(company => {
    console.log(123);
    const block = HTMLAppearenceOfOneCompany(company, users, 'existing')
    companiesHtml += block
  })
  customerWraperJs.append(companiesHtml)

  cooseAllContactsInCustomer()
}

const refreshFormCreateNewWishlist = (isNewList = true) => {
  const str = isNewList ? 'new' : 'existing'

  if (modalList) {
    modalList.empty();
    modalList.append(createNewWishlistCustomerBlock);
  }
  document.getElementById(`wishlist-search-${str}`).classList.add('d-none')
  $(`#customer-search-in-${str}-wishlist`).val('-1')
  $(`#customer-search-in-${str}-wishlist`).trigger('change');
  $('#wishlist_name').val('')

  renderSearchDropdown([curCompany], isNewList)
}

const renderSearchDropdownOfExistingWishlist = (isNewList = true) => {
  const str = isNewList ? 'new' : 'existing'

  const customerBlock = document.getElementById(`customer-${str}-wrapper`)
    .querySelectorAll(`.customer-block[data-${str}-wishlist-company-id]`)

  const companies = []
  customerBlock.forEach(item => {
    companies.push({
        name: item.querySelector('[data-customer-name]').innerText,
        id: item.dataset[`${str}WishlistCompanyId`]
      })
  })

  if (companies.length > 1) {
    document.getElementById(`wishlist-search-existing`).classList.remove('d-none')
  }
  renderSearchDropdown(companies, isNewList)
}

MicroModal.init({
  onShow: modal => {
    if (modal.id === 'modal-wishlist') {
      renderSearchDropdown([curCompany], true)
    } else if (modal.id === 'modal-wishlist-attach-user') {
      renderSearchDropdownOfExistingWishlist(false)
    }
    $('.modal__container').click(function(event) {
      event.stopPropagation();
    });
    $('.modal__close').click(function() {
      MicroModal.close(modal.id);
      document.activeElement.blur();
    });
  },
  onClose: (modal) => {
    if (modal.id === 'modal-wishlist') {
      // $('[name="choose_all_all_new"]').prop('checked', false);
      // refreshFormCreateNewWishlist(true)
      // cooseAllContactsInCustomer()
    } else if (modal.id === 'modal-wishlist-attach-user') {
      $('[name="choose_all_all_existing"]').prop('checked', false);
      refreshFormCreateNewWishlist(false)
    }
    document.activeElement.blur();
  }
});
$('.modal__close_one').on('click', function() {
  const modalId = $(this).closest('.modal').attr('id');
  const modal = document.getElementById(modalId);
  modal.classList.remove('is-open');
  modal.setAttribute('aria-hidden', 'true');
  document.activeElement.blur();
  $('body, html').css('overflow', '');
});
$('.modal__container').on('click', function(event) {
  event.stopPropagation();
});
$('.modal__container').on('touchstart', function(event) {
  event.stopPropagation();
});
