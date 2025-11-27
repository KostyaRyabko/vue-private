import { reactive } from 'vue'

export default function useTabs(config = {}) {
  const tabs = reactive(config)

  function setActiveTab(selectedTab) {
    tabs.selected = tabs.list[selectedTab]
      ? selectedTab
      : Object.keys(tabs.list)[0]

    window.location.hash = tabs.selected
  }

  setActiveTab(tabs.selected)

  return { tabs, setActiveTab }
}