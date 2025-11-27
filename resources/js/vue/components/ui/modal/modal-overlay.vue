<template>
  <div class="lds" v-show="modelValue">
    <div class="lds-overlay" :class="{dark: isDark}" />
    <slot></slot>
  </div>
</template>

<script>
export default {
  props: {
    modelValue: {
      type: Boolean,
      default: true
    },
    lockScreen: {
      type: Boolean,
      default: true
    },
    isDark: {
      type: Boolean,
      default: false,
    },
    isLocal: {
      type: Boolean,
      default: false
    },
  },
  watch: {
    modelValue: {
      handler(val) {
        if (this.lockScreen && !this.isLocal) {
          // document.body.style.height   = val ? '100vh':'auto'
          document.body.style.overflow = val ? 'hidden':''
          // document.body.style.position = val ? 'fixed':'relative'
        }
      },
      immediate: true
    }
  },
  computed: {
    position() {
      return this.isLocal ? 'absolute':'fixed'
    }
  }
}
</script>

<style lang="scss" scoped>
.lds {
  display: flex;
  justify-content: center;
  align-items: center;
  position: v-bind(position);
  inset: 0;
  padding: 1.5rem;
  z-index: 9999;

  &-overlay {
    background: #ffffff80;
    position: absolute;
    inset: 0;
    backdrop-filter: blur(5px);

    &.dark {
      background: #00000080;
    }
  }
}
</style>