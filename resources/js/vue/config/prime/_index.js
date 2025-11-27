import component from './component.js'
import buttons from './buttons.js'
import dropdown from './dropdown.js'
import multiselect from './multiselect.js'
import checkbox from './checkbox.js'
import radio from './radio.js'
import dialog from './dialog.js'
import inputs from './inputs.js'
import menu from './menu.js'
import table from './table.js'
import tooltip from './tooltip.js'
import sidebar from './sidebar.js'
import paginator from './paginator.js'

const css = [
  component,
  buttons,
  dropdown,
  multiselect,
  checkbox,
  radio,
  dialog,
  inputs,
  menu,
  table,
  tooltip,
  sidebar,
  paginator
]
.join('')

export default {
  // unstyled: true,	
  pt: {
    global: { css }
  }
}