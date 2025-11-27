<template>
  <ModalDialog ref="dialog" :isConfirmDisabled="!isFormReady" :autoHide="false">
    <template #header>
      {{ $t('contacts.edit_contact') }}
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
  const { isFormReady, resetForm, setContact } = useContact()

  //
  // Methods
  //
  async function open(contactItem = {}, updatePagingCallback = null) {
    setContact(contactItem)

    return await refs.dialog.show({
      cancelButtonText:  i18n.global.t('common.cancel'),
      confirmButtonText: i18n.global.t('common.save'),
      
      onConfirm: async () => {
        try {
          await refs.form.submit('updateContact')
          await updatePagingCallback?.call()
          await refs.dialog.hide(true)
          await delay(400)

          cot.toastSuccess(
            i18n.global.t('notifications.success.edit_contact')
          )
        }
        catch(err) {
          console.log('-- ERROR -- [ UPDATE CONTACT ] ->', err?.data?.message)
          // cot.toastError(err?.data?.message)
        }
      }
    })
  }
</script>
