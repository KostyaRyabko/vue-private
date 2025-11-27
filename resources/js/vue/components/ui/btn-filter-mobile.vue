<template>
    <prime-button
      class="btn-filter btn-filter-mobile primary-alt d-flex d-sm-none"
      @click="$emit('update:modelValue', !modelValue)"
    >
      <span>{{ $t('common.filters') }}</span>
      <img src="/assets/images/heroicons/solid/adjustments-horizontal.svg" width="24" />
    </prime-button>
</template>

<script setup>
  import PrimeButton from 'primevue/button'

  const props = defineProps({
    modelValue: {
      type: Boolean,
      default: false
    }
  })
  defineEmits(['update:modelValue'])
</script>

<style lang="scss" scoped>
.btn-filter-mobile {
  font-size: 1rem;
  justify-content: space-between;
  width: 100%;
  margin-top: 24px;
}
</style>
