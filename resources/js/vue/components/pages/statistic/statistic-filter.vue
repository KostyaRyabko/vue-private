<template>
  <btn-filter-mobile v-model="isSidebarVisible" />

  <prime-sidebar v-model:visible="isSidebarVisible" :blockScroll="true">
    <template #header>
      <span class="sidebar-header">
        {{ $t('common.filters') }}
      </span>
    </template>
    <form-filter class="mobile" v-bind="$attrs" @done="isSidebarVisible = false"/>
  </prime-sidebar>

  <div class="d-none d-sm-block">
    <form-filter v-bind="$attrs" />
  </div>
</template>

<script setup>
  import { ref }         from 'vue'
  import PrimeSidebar    from 'primevue/sidebar'
  import BtnFilterMobile from '~/components/ui/btn-filter-mobile'
  import FormFilter      from '~/components/pages/statistic/form-filter'

  const isSidebarVisible = ref(false)
</script>

<style lang="scss" scoped>
.sidebar-header {
  font-size: 20px;
  font-weight: 700;
}
</style>
