<template>
  <ModalDialog ref="dialog" :isConfirmDisabled="!isFormReady" :autoHide="false">
    <template #header>
      {{ $t('contacts.create_contact') }}
    </template>
  
    <form-contact ref="form" />
  </ModalDialog>
</template>

<script setup>
  import { ref, reactive, computed } from 'vue'
  import PrimeButton                 from 'primevue/button'
  import ModalDialog                 from '~/components/ui/modal/prime-modal-dialog'
  import FormContact                 from '~/components/pages/contacts/form-contact'
  import useContact                  from '~/composable/useContact'
  import { delay }                   from '~/utils'
  import i18n                        from "@js/lang/i18n-vue"

  defineExpose({ open })

  //
  // Data
  //
  const dialog = ref(null)
  const form = ref(null)
  const refs = reactive({ dialog, form })
  const { isFormReady, resetForm } = useContact()

  //
  // Methods
  //
  async function open(updatePagingCallback = null) {
    resetForm()

    return await refs.dialog.show({
      cancelButtonText:  i18n.global.t('common.cancel'),
      confirmButtonText: i18n.global.t('common.create'),
      
      onConfirm: async () => {
        try {
          await refs.form.submit('createContact')
          await updatePagingCallback?.call()
          await refs.dialog.hide(true)
          await delay(400)

          cot.toastSuccess(
            i18n.global.t('notifications.success.new_contact')
          )
        }
        catch(err) {
          console.log('-- ERROR -- [ CREATE CONTACT ] ->', err?.data?.message)
          // cot.toastError(err?.data?.message)
        }
      }
    })
  }
</script>
