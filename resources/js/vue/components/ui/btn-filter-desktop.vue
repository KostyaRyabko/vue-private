<template>
  <prime-button
    class="btn-filter btn-filter-desktop primary-alt d-none d-sm-flex"
    :class="{'is-open': modelValue}"
    @click="$emit('update:modelValue', !modelValue)"
  >
    <span>{{ $t('common.filters') }}</span>
    <img src="/assets/images/heroicons/solid/arrow-filled.svg" />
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
.btn-filter {
  font-size: 1rem;
  margin-top: 16px;

  &-desktop {
    & img {
      scale: -1;
      margin-top: 4px;
    }
    &.is-open img {
      scale: 1;
      margin-top: 0;
    }
  }
}
</style>
