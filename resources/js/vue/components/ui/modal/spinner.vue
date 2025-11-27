<template>
  <modal-overlay v-bind="$attrs">
    <div class="lds-ellipsis">
      <div class="dot"></div>
      <div class="dot"></div>
      <div class="dot"></div>
      <div class="dot"></div>
    </div>
  </modal-overlay>
</template>

<script>
import ModalOverlay from './modal-overlay'
export default {
  name: 'Spinner',

  components: {
    ModalOverlay,
  }
}
</script>

<style lang="scss" scoped>
.lds-ellipsis {
  position: absolute;
  left: 50%;
  top: 50%;
  transform: translate(-50%, -50%);

  .dot {
    background: #4A6671;
  }
}
</style>