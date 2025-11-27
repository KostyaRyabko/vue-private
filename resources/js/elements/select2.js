(function() {
  const select1 = $('#customerSelect');
  const select2 = $('#customerSelect2');
  const selectCrmAssignSeller = $('#crm-assign-seller');
  const crmCallLists = $('#crm-call-lists');
  const crmAssignSellers = $('#crm-assign-sellers');
  const crmChooseCompanyStatus = $('#crm-choose-company-status');
  const customerSearch = $('#customer-search-in-new-wishlist');
  const customerSearchOnExistingWishlist = $('#customer-search-in-existing-wishlist');
  const crmDocumentationUploadFilesChooseFolder = $('#crm-documentation-upload-files-choose-folder');
  const crmDocumentationCreateFolder = $('#crm-documentation-create-folder');

  const makeAsSearch = (customerSelect, flag = true) => {
    if (customerSelect.length) {
      customerSelect.select2({
        language: $('html').attr('lang'),
        width: '100%',
      });

      if (flag) {
        customerSelect.on('change', () => {
          window.location.href = customerSelect.val();
          localStorage.removeItem('checkout_info');
          localStorage.removeItem('return_info');
        });
      }
    }
  }

  makeAsSearch(select1)
  makeAsSearch(select2)
  makeAsSearch(selectCrmAssignSeller, false)
  makeAsSearch(crmCallLists, false)
  makeAsSearch(crmAssignSellers, false)
  makeAsSearch(crmChooseCompanyStatus, false)
  makeAsSearch(customerSearch, false)
  makeAsSearch(customerSearchOnExistingWishlist, false)
  makeAsSearch(crmDocumentationUploadFilesChooseFolder, false)
  makeAsSearch(crmDocumentationCreateFolder, false)

  if (selectCrmAssignSeller.length || crmCallLists.length || crmAssignSellers.length) {
    $('.select2-selection.select2-selection--multiple')
    .css({'padding': '7px 7px 7px 35px', 'border' : '1px solid rgba(196, 196, 196, 0.6', 'width': '100%'})
  }

  const selectContainer = select2.parent()
  selectContainer.on('click', () => {
    const open = $('.select2-container.select2-container--default.select2-container--open')
    if (!$('#modal-add-new-list').hasClass('is-open')) {
      open.css('z-index', 1)
    }
  })

  $('#without-client').prev().removeClass('mr-xl-4')
  $('#select2-customerSelect2-container').addClass('search')
  $('#crm-assign-seller-search-icon').addClass('search-icon')
  $('#crm-call-lists-search-icon').addClass('search-icon')
  $('#crm-assign-sellers-search-icon').addClass('search-icon')
  $('#crm-choose-company-status-search-icon').addClass('search-icon')
  $('select2-selection select2-selection--single').css('outline', 'none')
} ())
