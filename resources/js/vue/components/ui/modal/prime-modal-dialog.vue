<template>
  <modal-dialog
    class="modal-dialog"
    :class="[type]"
    :draggable="false"
    :position="position"
    :showHeader="!noHeader"
    v-model:visible="isVisible"
    modal
  >
    <template v-if="!noHeader" #header>
      <slot name="header">
        {{ config.title }}
      </slot>
    </template>
    
    <slot name="default">
      {{ config.text }}
    </slot>

    <template v-if="!noFooter" #footer class="modal-dialog__footer">
      <prime-button v-if="type !== 'alert'" class="secondary" @click="cancel">
        {{ config.cancelButtonText }}
      </prime-button>
      
      <prime-button class="primary-alt" :disabled="isConfirmDisabled" @click="confirm">
        {{ config.confirmButtonText }}
      </prime-button>
    </template>
  </modal-dialog>
</template>

<script setup>
  import { ref, reactive, computed } from 'vue'
  import ModalDialog from 'primevue/dialog'
  import PrimeButton from 'primevue/button'

  const props = defineProps({
    type: {
      type: String,
      default: 'dialog',
      validator(value) {
        return ['dialog', 'confirm', 'alert'].includes(value)
      }
    },
    isConfirmDisabled: {
      type: Boolean,
      default: false
    },
    noHeader: {
      type: Boolean,
      default: false,
    },
    noFooter: {
      type: Boolean,
      default: false,
    },
    autoHide: {
      type: Boolean,
      default: true
    }
  })
  
  const emit = defineEmits([
    'cancel',
    'confirm'
  ])
  defineExpose({init, show, hide})

  //
  // Reactive state
  //
  const isVisible = ref(false)

  const config = reactive({
    title: 'Title',
    text: 'Text',
    cancelButtonText: 'Cancel',
    confirmButtonText: 'Confirm',
    onConfirm: null,
    onCancel: null,
  })

  //
  // Not reactive state
  //
  let resolveAction = null

  //
  // Computed
  //
  const position = computed(() =>
    props.type === 'dialog' ? 'top' : 'center'
  )

  //
  // Methods
  //
  function init(_config = {}) {
    for (let key in _config) {
      config[key] = _config[key]
    }
  }
  
  async function show(_config = {}) {
    init(_config)

    isVisible.value = true

    return new Promise(resolve => {
      resolveAction = resolve
    })
  }
  
  function hide(result = false) {
    isVisible.value = false
    resolveAction(result)
  }
  
  function cancel() {
    hide(false)
    config.onCancel?.call()
    emit('cancel')
  }
  
  function confirm() {
    props.autoHide && hide(true)
    config.onConfirm?.call()
    emit('confirm')
  }
</script>

<style lang="scss" scoped>
.p-component-overlay {
  .modal-dialog {
    background: #ffffff;
    border-radius: 20px;
    flex: 0 1 384px;
    padding: 32px 24px;
    z-index: 1;

    &.dialog {
      flex: 0 1 512px;
    }
  }
}
</style>
