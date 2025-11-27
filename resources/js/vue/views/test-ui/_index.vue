<template>
  <page-wrapper :tabs="tabs" @select-tab="setActiveTab">
    <template #tabs="{tabName}">
      {{ tabName }}
    </template>

    <keep-alive>
      <component :is="tabs.selected" />
    </keep-alive>
  </page-wrapper>
</template>

<script>

const TABS = {
  list: {
    sites: 'Sites',
    archive: 'Archive',
  },
  selected: 'sites'
}

import { PageWrapper }          from '~/components/pages/page-base'
import { defineAsyncComponent } from 'vue'
import useTabs                  from '~/composable/useTabs'

export default {
  name: 'TestUI',

  components: {
    PageWrapper,
    Sites:   defineAsyncComponent(() => import('~/views/test-ui/sites')),
    Archive: defineAsyncComponent(() => import('~/views/test-ui/archives')),
  },

  setup() {
    return { ...useTabs(TABS) }
  }
}
</script>

