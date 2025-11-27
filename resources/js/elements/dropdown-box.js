document.addEventListener('DOMContentLoaded', function(){
  const cotDropdownBoxes = document.getElementsByClassName('cot-dropdown-box');
  if (cotDropdownBoxes) {
    Array.prototype.forEach.call(
      cotDropdownBoxes,
      function (dropdown) {
        dropdown.querySelector('.cot-dropdown-heading').addEventListener('click', () => {
          dropdown.classList.toggle("active");
        });
      }
    );

    document.body.addEventListener('click', (event) => {
      if (!event.target.closest(`.cot-dropdown-box.active`)) {
        let dropDown = document.querySelector('.cot-dropdown-box.active');
        if (dropDown) {
          dropDown.classList.remove("active");
        }
      }
    }, true);
  }
});
