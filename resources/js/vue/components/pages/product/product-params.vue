<template>
  <div class="mt-5">
    <h2 class='title-mobile'>{{ $t('product.parameters') }}</h2>

    <div class="row">
      <div class="col-lg-6">
        <template v-for="(params, index) in store.params" :key="`${index}-l`">
          <div v-if="!(index & 1)" class="param-row d-flex justify-content-between py-1 mb-3 flex-wrap">
            <span class="fz-small text-color-secondary-60">{{ params.name }}</span>
            <strong class="fz-small">{{ params.value }}</strong>
          </div>
        </template>
      </div>
      <div class="col-lg-6">
        <template v-for="(params, index) in store.params" :key="`${index}-r`">
          <div v-if="index & 1" class="param-row d-flex justify-content-between py-1 mb-3 flex-wrap">
            <span class="fz-small text-color-secondary-60">{{ params.name }}</span>
            <strong class="fz-small">{{ params.value }}</strong>
          </div>
        </template>
      </div>
    </div>
  </div>
</template>

<script setup>
  import useProductStore from '~/store/product'
  const store = useProductStore()
</script>
