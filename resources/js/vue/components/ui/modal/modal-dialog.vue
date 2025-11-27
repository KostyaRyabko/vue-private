<template>
  <modal-overlay v-bind="$attrs" v-model="isVisible" is-dark>
    <div class="modal-dialog" :class="[type]">
      <div class="modal-dialog__title">
        <span>
          <slot name="header">
            {{ config.title }}
          </slot>
        </span>
        <a href="#" class="btn-close" @click.prevent="cancel">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#4C6671" aria-hidden="true">
            <path fill-rule="evenodd" d="M5.47 5.47a.75.75 0 011.06 0L12 10.94l5.47-5.47a.75.75 0 111.06 1.06L13.06 12l5.47 5.47a.75.75 0 11-1.06 1.06L12 13.06l-5.47 5.47a.75.75 0 01-1.06-1.06L10.94 12 5.47 6.53a.75.75 0 010-1.06z" clip-rule="evenodd"/>
          </svg>
        </a>
      </div>
      <div class="modal-dialog__body" v-if="$slots.default">
        <slot name="default">
          {{ config.text }}
        </slot>
      </div>
      <div class="modal-dialog__footer">
        <slot name="footer">
          <prime-button v-show="type !== 'alert'" class="secondary" @click="cancel">
            {{ config.cancelButtonText }}
          </prime-button>
          
          <prime-button class="primary-alt" @click="confirm">
            {{ config.confirmButtonText }}
          </prime-button>
        </slot>
      </div>
    </div>
  </modal-overlay>
</template>

<script setup>
  import { ref, reactive } from 'vue'
  import ModalOverlay from './modal-overlay'
  import PrimeButton from 'primevue/button'

  const props = defineProps({
    type: {
      type: String,
      default: 'dialog',
      validator(value) {
        return ['dialog', 'confirm', 'alert'].includes(value)
      }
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
    title:             'Title',
    text:              'Text',
    cancelButtonText:  'Cancel',
    confirmButtonText: 'Confirm',
  })

  //
  // Not reactive state
  //
  let resolveAction = null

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
    emit('cancel')
  }
  function confirm() {
    hide(true)
    emit('confirm')
  }
</script>

<style lang="scss" scoped>
.modal-dialog {
  background: #ffffff;
  border-radius: 1.25rem;
  flex: 0 1 384px;
  padding: 2rem 1.5rem;
  z-index: 1;

  &.dialog {
    flex: 0 1 512px;
  }

  &__title {
    font-size: 1.25rem;
    font-weight: 700;
    line-height: 1.5rem;
    display: flex;
    justify-content: space-between;

    .btn-close {
      svg {
        width: 1.5rem;
        height: 1.5rem;
      }
    }
  }

  &__body {
    font-size: 1rem;
    text-align: center;
    margin-top: 2rem;
  }

  &__footer {
    display: flex;
    justify-content: center;
    gap: 1rem;
    margin-top: 2.5rem;

    button {
      flex: 1 1 auto;
    }
  }
}

@media (max-width: 480px) {
  .modal-dialog__footer {
    flex-wrap: wrap-reverse;

    button {
      white-space: nowrap;
      flex-wrap: nowrap;
      flex: 1;
    }
  }
}
</style>
