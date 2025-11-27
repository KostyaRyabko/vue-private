<template>
  <div class="per-page-selector">
    <span>{{ $t('common.per_page_rows') }}</span>
    <prime-dropdown
      scrollHeight="150px"
      :autoOptionFocus="false"
      :options="rows"
      v-model="per_page"
    />
  </div>
</template>

<script setup>
  import { ref, computed } from 'vue'
  import PrimeDropdown     from 'primevue/dropdown'

  const props = defineProps({
    modelValue: {
      type: Number,
      default: 10
    }
  })
  const emit = defineEmits(['update:modelValue'])
  const rows = ref([10, 20, 30, 40, 50])

  const per_page = computed({
    get: ()    => props.modelValue,
    set: (val) => emit('update:modelValue', val)
  })
</script>

<style lang="scss" scoped>
.per-page-selector {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-left: auto;
}
</style>
