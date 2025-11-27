<template>
  <div class="confirm-message">
    <div>
      <slot />
    </div>
    <div class="controls">
      <prime-button class="link" @click="$emit('cancel')">
        {{ $t('product.dont_update') }}
      </prime-button>
      
      <prime-button class="secondary-alt" @click="$emit('confirm')">
        {{ $t('product.update') }}
      </prime-button>
    </div>
  </div>
</template>

<script setup>
  import PrimeButton from 'primevue/button'
</script>

<style lang="scss" scoped>
.confirm-message {
  font-size: 14px;
  background: #F5F8FA;
  border-radius: 4px;
  margin-top: 16px;
  padding: 8px 16px 12px;

  .controls {
    display: flex;
    justify-content: flex-end;
    margin-top: 16px;
  }
}
</style>
