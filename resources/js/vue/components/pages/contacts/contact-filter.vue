<template>
  <btn-filter-mobile v-model="isSidebarVisible" />

  <prime-sidebar v-model:visible="isSidebarVisible" :blockScroll="true">
    <template #header>
      <span class="sidebar-header">
        {{ $t('common.filters') }}
      </span>
    </template>
    <form-filter v-bind="$attrs" @done="isSidebarVisible = false"/>
  </prime-sidebar>

  <div class="d-none d-sm-block">
    <btn-filter-desktop v-model="isFilterVisible" />
    <form-filter v-show="isFilterVisible" v-bind="$attrs" />
  </div>
</template>

<script setup>
  import { ref }          from 'vue'
  import PrimeSidebar     from 'primevue/sidebar'
  import BtnFilterDesktop from '~/components/ui/btn-filter-desktop'
  import BtnFilterMobile  from '~/components/ui/btn-filter-mobile'
  import FormFilter       from '~/components/pages/contacts/form-filter'

  const isFilterVisible = ref(false)
  const isSidebarVisible = ref(false)
</script>

<style lang="scss" scoped>
.sidebar-header {
  font-size: 20px;
  font-weight: 700;
}
</style>
