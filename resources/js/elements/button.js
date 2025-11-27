const buttons = {
  once: document.querySelectorAll('[data-once]') || [],
};

if (buttons.once.length) {
  const { once } = buttons;
  once.forEach((button) => {
    function handleForm() {
      button.classList.add('is-loading');
      button.setAttribute('disabled', true);
    }
    button.closest('form').addEventListener('submit', handleForm);
    button.closest('form').addEventListener('reset', handleForm);
  });
}

const select = (e) => document.querySelector(e);

const dropdown = select('.dropdown-auth');
const authLoginButton = select('#authLogin');
const mobileAuthLoginButton = select('#mobile_auth');
// const secondaryContactField = select('#secondary_contact_field');
const secondaryContactsList = select('#second_contacts_list');
const dropdownUser = document.querySelector('.dropdown-user-list');
const userButton = document.querySelector('#dropdown_user');
const sidemenuUser = select('.overlay-sidemenu-user');
const closeSidemenu = select('.close-sidemenu');
const sidemenuUserButton = select('#open_menu_user');

// secondaryContactField &&
//   secondaryContactField.addEventListener('click', () =>
//     secondaryContactsList.classList.toggle('open'),
//   );

userButton &&
userButton.addEventListener('click', () => {
  dropdownUser.classList.toggle('open');
  userButton.classList.toggle('rotate-up');
});

sidemenuUserButton &&
sidemenuUserButton.addEventListener('click', () => sidemenuUser.classList.toggle('open'));

closeSidemenu &&
closeSidemenu.addEventListener('click', () => sidemenuUser.classList.toggle('open'));

authLoginButton &&
  authLoginButton.addEventListener('click', () => dropdown.classList.toggle('open'));

mobileAuthLoginButton &&
  mobileAuthLoginButton.addEventListener('click', () => dropdown.classList.toggle('open'));

export const useClickOutside = (parent, child, trigger) => {
  parent &&
  document.addEventListener('click', (e) => {
      if (!parent.contains(e.target) && !trigger.contains(e.target)) {
        child.classList.remove('open');
        userButton?.classList?.remove('rotate-up');
      }}, true);
};


useClickOutside(dropdown, dropdown, authLoginButton);
useClickOutside(dropdownUser, dropdownUser, userButton);
// useClickOutside(secondaryContactField, secondaryContactsList);


