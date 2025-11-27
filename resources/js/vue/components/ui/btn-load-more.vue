<template>
  <prime-button class="load-more secondary-alt d-sm-none">
    {{ $t('common.show_more') }}
  </prime-button>
</template>

<script setup>
  import PrimeButton from 'primevue/button'
</script>

<style lang="scss" scoped>
.load-more {
  margin: 16px auto 0;
}
</style>
