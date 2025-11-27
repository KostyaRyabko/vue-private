<template>
  <div class="pagination d-none d-sm-flex justify-content-between align-items-center mt-3">
    <div class="cot-vue-pagination mt-0">
      <vue-awesome-paginate
        v-model="currentPage"
        :total-items="modelValue.total"
        :items-per-page="modelValue.per_page"
        v-bind="$attrs"
      />
    </div>
    <per-page-selector v-model="perPage" />
  </div>
</template>

<script setup>
  import { computed }    from 'vue'
  import PerPageSelector from './per-page-selector'

  const props = defineProps({
    modelValue: {
      type: Object,
      default: () => ({})
    }
  })
  const emit = defineEmits(['update:modelValue', 'per-page-change'])

  const currentPage = computed({
    get: ()    => props.modelValue.current,
    set: (val) => emit('update:modelValue', { ...props.modelValue, current: val })
  })

  const perPage = computed({
    get: () => props.modelValue.per_page,
    
    set(val) {
      emit('update:modelValue', {...props.modelValue, current: 1, per_page: val})
      emit('per-page-change', 1) // always reset current page to value 1
    }
  })
</script>