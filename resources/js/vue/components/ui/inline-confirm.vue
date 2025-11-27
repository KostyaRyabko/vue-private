<template>
  <div class="inline-confirm">
    <prime-button
      class="secondary"
      :disabled="isCancelDisabled"
      @click="$emit('cancel')"
    >
      {{ cancelText }}
    </prime-button>

    <prime-button
      class="primary"
      :disabled="isConfirmDisabled"
      @click="$emit('confirm')"
    >
      {{ confirmText }}
    </prime-button>
  </div>
</template>

<script setup>
  import i18n from "@js/lang/i18n-vue"

  defineProps({
    cancelText: {
      type: String,
      default: i18n.global.t('common.cancel'),
    },
    confirmText: {
      type: String,
      default: i18n.global.t('common.save'),
    },
    isCancelDisabled: {
      type: Boolean,
      default: false
    },
    isConfirmDisabled: {
      type: Boolean,
      default: false
    },
  })

  defineEmits(['cancel', 'confirm'])
</script>

<style lang="scss" scoped>
.inline-confirm {
  display: flex;
  justify-content: flex-end;
  gap: 24px;
  margin-top: 24px;
}
@media (max-width: 480px) {
  button {
    width: 100%;
  }
}
</style>
