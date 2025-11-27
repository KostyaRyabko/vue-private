(function() {
  const currPage = document.querySelector('div.crm-container[data-page]')
  if (currPage) {
    document.getElementById(currPage.dataset.page).style.color = '#668A98'
  }
} ())

if (document.getElementById('crm-desktop-table') && document.getElementById('crm-mobile-table') ) {
  let device = 'desktop'
  const filter = document.getElementById('filter'),
    filterToggle = document.getElementById('filter-toggle'),
    leftPartCallListToggle = document.getElementById('left-part-call-list-toggle')

  filterToggle.onclick = () => {
    const filter = document.getElementById('filter')

    if (filter.classList.contains('d-none') ) {
      filterToggle.innerHTML = 'Dölj filter <img src="/assets/images/heroicons/outline/chevron-up.svg" class="heroicon" alt="">'
      filter.classList.remove('d-none')
      filterToggle.classList.add('mb-3')
    } else {
      filterToggle.innerHTML = 'Visa filter <img src="/assets/images/heroicons/outline/chevron-down.svg" class="heroicon" alt="">'
      filter.classList.add('d-none')
      filterToggle.classList.remove('mb-3')
    }
  }

  if (leftPartCallListToggle) {
    leftPartCallListToggle.onclick = () => {
      const callLists = document.getElementById('call-lists')

      if (callLists.classList.contains('d-none')) {
        leftPartCallListToggle.innerHTML = 'Dölj ringlista <img src="/assets/images/heroicons/outline/chevron-up.svg" class="heroicon" alt="">'
        callLists.classList.remove('d-none')
      } else {
        leftPartCallListToggle.innerHTML = 'Visa ringlista <img src="/assets/images/heroicons/outline/chevron-down.svg" class="heroicon" alt="">'
        callLists.classList.add('d-none')
      }
    }
  }

  const showMoreFilterSettingsToggle = document.getElementById('show-more-filter-settings-toggle')
  const moreFilterSettings = document.getElementById('more-filter-settings')

  showMoreFilterSettingsToggle.addEventListener('click', () => {
    if (moreFilterSettings.classList.contains('d-none')) {
      showMoreFilterSettingsToggle.innerHTML = 'Dölj filter <img src="/assets/images/heroicons/outline/chevron-up.svg" class="heroicon" alt="">' //translate truble
      moreFilterSettings.classList.remove('d-none')
    } else {
      showMoreFilterSettingsToggle.innerHTML = 'Visa filter <img src="/assets/images/heroicons/outline/chevron-down.svg" class="heroicon" alt="">' //translate truble
      moreFilterSettings.classList.add('d-none')
    }
  })
}
