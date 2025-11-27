<template>
  <ModalDialog
    ref="dialog"
    type="confirm"
    @cancel="$emit('discard')"
    @confirm="$emit('keep')"
  >
    <template #header>
      {{ $t('discardChanges.unsaved_changes') }}
    </template>
  
    <template #default>
      {{ $t('discardChanges.do_you_want_to_discard') }}
    </template>
  </ModalDialog>
</template>

<script setup>
  import { ref }     from 'vue'
  import i18n        from "@js/lang/i18n-vue"
  import ModalDialog from '~/components/ui/modal/prime-modal-dialog'

  const emit   = defineEmits(['discard', 'keep'])
  const dialog = ref(null)

  defineExpose({ show })

  async function show() {
    return dialog.value.show({
      cancelButtonText:  i18n.global.t('discardChanges.discard'),
      confirmButtonText: i18n.global.t('discardChanges.keep_editing'),
    })
  }
</script>
