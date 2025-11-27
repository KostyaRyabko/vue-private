import { reactive } from 'vue'

window.cot = window.cot || {}

const config = window.cot.config = reactive({
  DASHBOARD_CATEGORY_ITEM_ZOOM: 'outside',
  LANG: document.querySelector('html').lang,
  SHOW_LEGACY_CATEGORY_GRID: false,
})

export default config