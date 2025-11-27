import { exists, getTrans } from './helpers';
import toast from './components/toast';
import MicroModal from 'micromodal';
import Sidebar from './vue/components/common/elements/Sidebar.vue';
MicroModal.init({
  onClose: () => {
    document.activeElement.blur();
  }
});
import { showOrHideTbTgBlock } from './helpers';
import {createApp} from "vue";
import i18n from "./lang/i18n-vue";
import pinia from './vue/store';

showOrHideTbTgBlock()

// Dropdown Languages
if (exists(document.querySelector('.dropdown-languages'))) {
  const state = {
    active: '',
    list: [],
  };

  const dropdown = document.querySelector('.dropdown-languages');
  const button = document.querySelector('.dropdown-languages button');
  const list = dropdown.querySelector('.dropdown-languages-list');
  state.active = document.documentElement.lang;
  const localesElemUl = dropdown.querySelector('ul');
  state.list = [...localesElemUl.querySelectorAll('li')].map(
    ({ dataset: { href, flag, locale } }) => {
      return { href, flag, locale };
    },
  );
  localesElemUl.remove();

  const current = {
    img: dropdown.querySelector('img'),
    span: dropdown.querySelector('span'),
    data: state.list.find(({ locale }) => locale === state.active),
  };

  current.img.setAttribute('src', current.data.flag);
  current.span.textContent = current.data.locale;

  const availableLocales = state.list.filter(({ locale }) => locale !== current.data.locale);

  availableLocales.forEach(({ flag, locale, href }) => {
    const a = document.createElement('a');
    const img = document.createElement('img');
    const span = document.createElement('span');
    a.setAttribute('href', href);
    a.setAttribute('data-locale', locale);
    img.setAttribute('src', flag);
    span.textContent = locale;
    a.append(img);
    a.append(span);
    list.append(a);
  });

  button.addEventListener('click', () => {
    list.classList.toggle('d-none');
    button.classList.toggle('rotate-up');
  });

  document.addEventListener('click', (e) => {
    if (!dropdown.contains(e.target)) {
      list.classList.add('d-none');
      button.classList.remove('rotate-up');
    }
  });
}

// Dropdown Languages mobile
if (exists(document.querySelector('.dropdown-languages-mobile'))) {
  const state = {
    active: '',
    list: [],
  };

  const dropdown = document.querySelector('.dropdown-languages-mobile');
  const button = document.querySelector('.dropdown-languages-mobile button');
  const list = dropdown.querySelector('.dropdown-languages-list-mobile');
  state.active = document.documentElement.lang;
  const localesElemUl = dropdown.querySelector('ul');
  state.list = [...localesElemUl.querySelectorAll('li')].map(
    ({ dataset: { href, flag, locale } }) => {
      return { href, flag, locale };
    },
  );
  localesElemUl.remove();

  const current = {
    img: dropdown.querySelector('img'),
    span: dropdown.querySelector('span'),
    data: state.list.find(({ locale }) => locale === state.active),
  };

  current.img.setAttribute('src', current.data.flag);
  current.span.textContent = current.data.locale;

  const availableLocales = state.list.filter(({ locale }) => locale !== current.data.locale);

  availableLocales.forEach(({ flag, locale, href }) => {
    const a = document.createElement('a');
    const img = document.createElement('img');
    const span = document.createElement('span');
    a.setAttribute('href', href);
    a.setAttribute('data-locale', locale);
    img.setAttribute('src', flag);
    span.textContent = locale;
    a.append(img);
    a.append(span);
    list.append(a);
  });

  button.addEventListener('click', () => {
    list.classList.toggle('d-none');
    button.classList.toggle('rotate-up');
  });

  document.addEventListener('click', (e) => {
    if (!dropdown.contains(e.target)) {
      list.classList.add('d-none');
      button.classList.remove('rotate-up');
    }
  });
}

// Dropdown Languages user
if (exists(document.querySelector('.dropdown-languages-user'))) {
  const state = {
    active: '',
    list: [],
  };

  const dropdown = document.querySelector('.dropdown-languages-user');
  const button = document.querySelector('.dropdown-languages-user button');
  const list = dropdown.querySelector('.dropdown-languages-list-user');
  state.active = document.documentElement.lang;
  const localesElemUl = dropdown.querySelector('ul');
  state.list = [...localesElemUl.querySelectorAll('li')].map(
    ({ dataset: { href, flag, locale } }) => {
      return { href, flag, locale };
    },
  );
  localesElemUl.remove();

  const current = {
    img: dropdown.querySelector('img'),
    span: dropdown.querySelector('span'),
    data: state.list.find(({ locale }) => locale === state.active),
  };

  current.img.setAttribute('src', current.data.flag);
  current.span.textContent = current.data.locale;

  const availableLocales = state.list.filter(({ locale }) => locale !== current.data.locale);

  availableLocales.forEach(({ flag, locale, href }) => {
    const a = document.createElement('a');
    const img = document.createElement('img');
    const span = document.createElement('span');
    a.setAttribute('href', href);
    a.setAttribute('data-locale', locale);
    img.setAttribute('src', flag);
    span.textContent = locale;
    a.append(img);
    a.append(span);
    list.append(a);
  });


  button.addEventListener('click', () => {
    list.classList.toggle('d-none');
    button.classList.toggle('rotate-up');
  });

  document.addEventListener('click', (e) => {
    if (!dropdown.contains(e.target)) {
      list.classList.add('d-none');
      button.classList.remove('rotate-up');
    }
  });
}


// Nav
const nav = $('.stellarnav');
const navLabels = {
  en: 'Menu',
  sv: 'Meny',
  pl: 'Menu',
  ru: 'Меню',
};

if (nav.length) {
  nav.stellarNav({
    openingSpeed: 10,
    closingDelay: 30,
    menuLabel: navLabels[document.documentElement.lang],
  });

  $(document).ready(function () {
    const firstLevelNavItems = $('.nav-item-parent > a');

    firstLevelNavItems.each(function () {
      const navItem = $(this);

      if (navItem.length) {
        navItem.on('click', function (event) {
          if ($(window).width() > 768) {
            return true;
          }
          event.preventDefault();

          const parentItem = navItem.parent();
          if (parentItem.hasClass('open')) {
            parentItem.removeClass('open');
            parentItem.find('> ul').hide();
          } else {
            parentItem.addClass('open');
            parentItem.find('> ul').show();
          }
        });
      }
    });
  });
}

// MatchHeight
const productItemLinks = $('.product-item-link');
if (productItemLinks.length) {
  productItemLinks.matchHeight();
}

const productItemUnit = $('.product-item-unit');
if (productItemUnit.length) {
  productItemUnit.matchHeight();
}

$(function () {
  $('form').on('focus', 'input[type=number]', function (e) {
    $(this).on('wheel.disableScroll', function (e) {
      e.preventDefault();
    });
  });
  $('form').on('blur', 'input[type=number]', function (e) {
    $(this).off('wheel.disableScroll');
  });
});

// Wishlist heart
$(function () {
  const $wishlistName = $("input[name='wishlist_name']");
  const $commentName = $("input[name='create_comment']");
  const $wishlistBtn = $('.create-wishlist-btn-modal');
  const $createWishlistBtn = $('.create-only-wishlist-btn-modal');
  const $createCommentBtn = $('.create-only-comment-btn-modal');
  const $select = $('#select-wishlists');
  const $token = $('meta[name=csrf-token]').attr('content');
  const $modalWishlist = $('#modal-wishlist');
  const $placeholder = $select.data('placeholder');
  $select.select2({
    dropdownParent: $modalWishlist,
    placeholder: $placeholder,
    width: '300px',
    ajax: {
      type: 'POST',
      url: $select.data('route'),
      dataType: 'json',
      delay: 250,
      data: function (params) {
        return {
          _token: $token,
          search: params.term, // search term
          product_primary_id: $("input[name='product-id']").val()
        };
      },
      processResults: function (wishlist) {
        return {
          results: $.map(wishlist, (obj) => {
            return {
              id: obj.id,
              text: obj.wishlist_name,
            };
          }),
        };
      },
      cache: true,
    },
  });
  const wishListHandler = (elem = null) => ({
    add: {
      handler: $(elem).data('add-handler'),
      message: getTrans('item_added_to_wishlist'),
      messageType: 'success',
    },
    remove: {
      handler: $(elem).data('remove-handler'),
      message: getTrans('item_removed_from_wishlist'),
      messageType: 'info',
    },
    createWishlist: {
      handler: $(elem).data('create-handler'),
      message: getTrans('create_wishlist'),
      messageType: 'success',
    },
    createComment: {
      handler: $(elem).data('create-handler'),
      message: getTrans('create_comment'),
      messageType: 'success',
    },
  });

  const sendWishlist = (url, data) => {
    $.post(url, data);
  };

  const changeHeartColor = (count = 0) => {
    let productId = $("input[name='product-id']").val();
    let icon = document.querySelector('[data-product-primary-id="'+productId+'"]').firstElementChild;
    if (count) {
      icon.classList.add('is-active');
    } else {
      icon.classList.remove('is-active');
    }
  };

  const heartClickHandler = (e) => {
    e.preventDefault();

    let wishlistSidebarAppMount = null;
    if (document.getElementById('wishlist-sidebar')) {
      const wishlistSidebarApp = createApp(Sidebar);
      wishlistSidebarApp
        .use(pinia)
        .use(i18n);
      wishlistSidebarAppMount = wishlistSidebarApp.mount('#wishlist-sidebar');
    }

    if (wishlistSidebarAppMount && typeof wishlistSidebarAppMount !== 'undefined') {
      const button = ((target) => {
        // return target.tagName.toLowerCase() === 'button' ? $(target) : $(target).parent();
        return $(target).closest('button')
      })(e.target);

      wishlistSidebarAppMount.changeOpen(true);
      wishlistSidebarAppMount.setProductId(button.data('product-primary-id'));
    }
  };

  const getCommentByCustomer = (data) => {
    let historyComment = $('#contact-comment-last-set-statuses-block')
    let historyCommentsListsCrm = $('#contact-to-do-block')
    let names = data.user_name.split(' ');
    let firstInicials = names[0][0] + names[0][1];
    let secondInicials = typeof names[1] != 'undefined' ?   names[1][0] + names[1][1]+ '.' : '';
    let inicials = firstInicials +'. ' +  secondInicials;
    let dateCraete = moment(data.created_at).format('DD-MM-YY');

    let newId = uuidv4()
    let contactId=$('[name="contact_id"]').val();
    let contactIdFromForms = $('#modal-contact-to-do').data('modal-contact-to-do_customer_id');
    let contact = contactId == 0 ? contactIdFromForms : contactId
    let dataComment = JSON.stringify({
      contact_id: contact,
      comment_id:data.id,
    });
    let url = $('#create-or-update-todo').data('update-comment');

    let commentBlock = ''

    if (data.comment && data.comment.length > 30) {
      commentBlock = `
        <div>
          <div
            id="comment${newId}"
            class="comment-block-ellipsis editor comment-text"
            data-length="${data.comment.length}"
            data-type="text"
            data-attribute= ${dataComment}
            data-url="${url}"
          >
            ${data.comment}
          </div>
          <div
            class='step-active'
            data-show-comment-block-ellipsis=''
            style='cursor: pointer;'
            id='btn${newId}'
            onclick="if ($('#comment${newId}').hasClass('comment-block-ellipsis')) {
                $('#comment${newId}').removeClass('comment-block-ellipsis'); $('#btn${newId}').text('Dölj');
              } else {
                $('#comment${newId}').addClass('comment-block-ellipsis'); $('#btn${newId}').text('Visa mer');
            }">Visa mer</div>
        </div>
      `;
    } else {
      commentBlock = `
        <div
          id="comment${newId}"
          class="comment-block-ellipsis editor"
          data-type="text"
          data-attribute= ${dataComment}
          data-url="${url}"
          data-length="${data.comment.length}"
        >
          ${data.comment || '-'}
        </div>
      `;
    }

    let newHTML = `<div class="pt-2" data-comment-id-deleted = "${data.id}">
                    <div class="row">
                        <div class="col-sm-5 comment-block">${commentBlock}</div>
                        <div class="col-sm-5">${inicials} ${dateCraete || '-'}</div>
                        <img class="delete-comment" data-comment-id = "${data.id}" src="/assets/images/delete_icon.svg" alt="delete">
                    </div>
                    <div class="row">
                      <div class="col-sm-1"></div>
                      <div class="col-sm-6"></div>
                      <div class="col-sm-5"></div>
                    </div>
                  </div>`

    if(historyCommentsListsCrm.length > 0) {
      historyCommentsListsCrm.prepend(newHTML)
    } else {
      historyComment.prepend(newHTML)
    }

    let selectorComment = $('#contact-comment-last-set-statuses-block').length == 1
      ? $('#contact-comment-last-set-statuses-block')
      : $('#contact-to-do-block');


    selectorComment.find(".editor").jinplace({
      submitFunction: function(opts, value) {
        $.ajax(opts.url, {
          type: "post",
          data: {
            item: opts.attribute,
            value: value
          },
          dataType: 'text',
        });

        return value;
      }
    }).on('jinplace:done', function(e, data) {
      if (data && data.length > 30) {
        e.target.classList.add('comment-block-ellipsis');

        if (!e.target.parentElement.querySelector('[data-show-comment-block-ellipsis]')) {
          $(`<div class="step-active" data-show-comment-block-ellipsis="" style="cursor: pointer;">Visa mer</div>`)
            .insertAfter($(e.target));

          toggleBlock();
        }
      } else {
        e.target.classList.remove('comment-block-ellipsis');
        e.target.parentElement.querySelector('[data-show-comment-block-ellipsis]')?.remove();
      }
    });


    selectorComment.find('.delete-comment').on('click', function(){
      let commentId = $(this).data('comment-id');
      $.ajax({
        type: 'POST',
        url: $('#create-or-update-todo').data('delete-comment'),
        data: {
          _token: $('meta[name="csrf-token"]').attr('content'),
          contact_id: $('#modal-contact-to-do').data('modal-contact-to-do_customer_id'),
          comment_id: commentId,
        },
        success: function () {
          $(`[data-comment-id-deleted="${commentId}"]`).remove()
        }
      })
    })
  }

  const getWishlistByProduct = () => {
    let productId = $("input[name='product-id']").val();
    $.post($('#wishlist-with-product').val(),
      {
        _token: $token,
        product_primary_id: productId
      },
      function (responce) {
        let list = '';
        for (let i = 0; i < responce.wishlists.length; i++) {
          list += '<div class="d-flex justify-content-between m-2">' + responce.wishlists[i].wishlist_name +
            '<button class="remove-from-wishlist btn-like-text text-danger" type="button" data-product-id="' + productId + '" data-wishlist-id="' +
            responce.wishlists[i].id + '"><img src="/assets/images/heroicons/outline/trash.svg" class="heroicon" alt=""></button></div>';
        }
        if (responce.shareLists.length !== 0) {
          list +='<div><p>' + getTrans('item_removed_from_wishlist') + '</p>';
          for (let i = 0; i < responce.shareLists.length; i++) {
            list += '<div class="d-flex justify-content-between m-2">' + responce.shareLists[i].wishlist_name + '</div>';
          }
          list += '</div>';
        }
        $('.list-of-wishlist .wishlist-box').html(list);
        changeHeartColor(responce.wishlists.length + responce.shareLists.length);
      }
      );
  };

  $('.modal__content').on('click', '.remove-from-wishlist', function() {
    $.post($('#remove-from-wishlist').val(), {
      _token: $token,
      product_primary_id: $(this).data('product-id'),
      wishlist_id: $(this).data('wishlist-id')
    });
    $(this).closest('div').remove();
    toast(getTrans('item_removed_from_wishlist'), 'success')
  })

  $createWishlistBtn.on('click', function(e) {
    e.stopPropagation();
    e.preventDefault();
    const obj = wishListHandler(e.target)['createWishlist'];
    if ($wishlistName.val().trim() !== '') {
      sendWishlist(obj.handler, {
        _token: $token,
        wishlist_name: $wishlistName.val().trim()
      });
      $wishlistName.val('');
      toast(obj.message, obj.messageType);
      getWishlistByProduct();
    }
  });
  const successInvite = {
    en: 'Invitation has been sent',
    sv: 'Inbjudan har skickats',
    pl: 'Zaproszenie wysłano',
    ru: 'Приглашение отправлено',
  };
  jQuery(document).ready(function($) {
    $('body').on('click', '.send_invite_to_contact', function (e) {
      $(this).blur();
      e.stopPropagation();
      e.preventDefault();
      const contactData = $(this).data('contact');
      const contactId = contactData.primary_id;
      const contactEmail = contactData.email;
      const dataUrl = $(this).data('url');

      $.ajax({
        type: 'POST',
        url: dataUrl,
        data: {
          _token: $token,
          contact_id: contactId,
          contact_email: contactEmail
        },
        error: function (jqXHR) {},
        success: function (data) {
          toast(successInvite[document.documentElement.lang], 'success');
        }
      })
    })
  })

  function uuidv4() {
    return ([1e7]+-1e3+-4e3+-8e3+-1e11).replace(/[018]/g, c =>
      (c ^ crypto.getRandomValues(new Uint8Array(1))[0] & 15 >> c / 4).toString(16)
    );
  }

  $createCommentBtn.on('click', function(e) {
    e.stopPropagation();
    e.preventDefault();
    let btnAddComment = document.querySelector('.create-only-comment-btn-modal')

    if (btnAddComment.getAttribute("disabled") === null) {
      btnAddComment.setAttribute("disabled", 'disabled')
      const obj = wishListHandler(e.target)['createComment'];

      // HOTFIX
      const commentInput = $(e.target).closest('form').find('[name=create_comment]');

      if (commentInput.val().trim() !== '') {
        $.post(obj.handler, {
          _token: $token,
          comment: commentInput.val().trim(),
          contact_id: document.querySelector("div[name='modal-contact-to-do']").getAttribute('data-modal-contact-to-do_customer_id'),
          entity: $("input[name='create_comment_entity']").val()
        }).done(function(data) {
          btnAddComment.removeAttribute("disabled")
          commentInput.val('');
          toast(obj.message, obj.messageType);
          getCommentByCustomer(data)
        })
      }
    }

  });

  $wishlistBtn.on('click', function (e) {
    if ($select.val().length === 0) {
      return false;
    }
    e.stopPropagation();
    e.preventDefault();
    const button = ((target) => {
      return target.tagName.toLowerCase() === 'button' ? $(target) : $(target).parent();
    })(e.target);
    const icon = button.find('.fa-heart');
    const status = icon.hasClass('is-active') ? 'remove' : 'add';
    const obj = wishListHandler(button)[status];
    const productId = $("input[name='product-id']").val();
    $('*[data-product-primary-id="' + productId + '"]').addClass('is-active');

    icon[status + 'Class']('is-active');
    sendWishlist(obj.handler, {
      _token: $token,
      product_primary_id: productId,
      wishlist_category_id: $select.val()
    });

    $wishlistName.val('');
    $select.val(null).trigger('change');
    MicroModal.close();
    toast(obj.message, obj.messageType);
    return false;
  });

  $('#products, .related-products-sidebar').on('click', '.product-item .heart', heartClickHandler);
  $('#product-view').on('click', '.product-item-buttons .heart', heartClickHandler);
  $('.product-grid').on('click', '.icon-favorite', heartClickHandler);
  //  Wishlist heart

  const sidebarToggleCategories = $('#sidebar-toggle-categories');
  const sidebarToggleFilters = $('#sidebar-toggle-filters');

  const sidebarCategories = $('#sidebar-categories');
  const sidebarFilters = $('#sidebar-filters');

  const sidebar = $('.sidebar');
  if (sidebar.length) {
    sidebarToggleCategories.on('click', () => {
      if (sidebarFilters.length) {
        sidebarFilters.slideUp();
      }
    });
    sidebarToggleFilters.on('click', () => {
      if (sidebarFilters.length) {
        sidebarFilters.slideToggle();
      }
    });
    $(window).on('resize', () => {
      if ($(window).width() > 576) {
        if (sidebarCategories.length) {
          sidebarCategories.removeAttr('style');
        }
        if (sidebarFilters.length) {
          sidebarFilters.removeAttr('style');
        }
      }
    });
  }

  // Record checked
  /*  const checkableRecords = $('.record-item.checkable');
  checkableRecords.each(function () {
    $(this).on('click', function () {
      $(this).toggleClass('is-checked');
    });
  });*/

  // Sync input
  const syncedInputs = $('.sync-input');
  syncedInputs.each(function () {
    const name = $(this).data('sync-input');
    $(this).on('input', function (e) {
      const value = e.target.value;
      const hiddenInput = $(`input[type="hidden"][name="${name}"]`);
      if (hiddenInput) {
        hiddenInput.val(value);
      }
      $(`.sync-input[data-sync-input="${name}"]`).val(value);
    });
  });

  const checkboxes = $('[type="checkbox"]');
  checkboxes.each(function () {
    $(this).on('change', function () {
      const id = $(this).attr('id');
      const anotherCheckbox = $(`[data-checkbox-id="${id}"]`);
      if (anotherCheckbox.length) {
        anotherCheckbox[this.checked ? 'addClass' : 'removeClass']('is-checked');
        if (document.getElementById('сhoose-all').checked && !this.checked) {
          document.getElementById('сhoose-all').checked = false
        }
      }
    });
  });
});
