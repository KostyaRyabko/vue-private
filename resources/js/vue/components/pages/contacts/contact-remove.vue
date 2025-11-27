<template>
  <ModalDialog ref="dialog" type="confirm" :autoHide="false">
    <template #header>
      {{ $t('contacts.remove_contact') }}
    </template>

    {{ $t('contacts.remove_contact_request') }} <br/><span class="fw-700">{{ contact.name }}?</span>
  </ModalDialog>
</template>

<script setup>
  import { ref, reactive } from 'vue'
  import ModalDialog       from '~/components/ui/modal/prime-modal-dialog'
  import useContact        from '~/composable/useContact'
  import { delay }         from '~/utils'
  import i18n              from "@js/lang/i18n-vue"

  defineExpose({ open })

  //
  // Data
  //
  const contact = ref(null)
  const dialog = ref(null)
  const refs = reactive({ dialog })

  //
  // Methods
  //
  const { deleteContact } = useContact()

  async function open(contactItem = {}, updatePagingCallback = null) {
    contact.value = contactItem

    return await refs.dialog.show({
      cancelButtonText:  i18n.global.t('common.cancel'),
      confirmButtonText: i18n.global.t('common.remove'),

      onConfirm: async () => {
        try {
          await deleteContact(contactItem)
          await updatePagingCallback?.call()
          await refs.dialog.hide(true)
          await delay(400)
          
          cot.toastSuccess(
            i18n.global.t('notifications.success.remove_contact')
          )
        }
        catch(err) {
          console.log('-- ERROR -- [ DELETE CONTACT ] ->', err?.data?.message)
          // cot.toastError(err?.data?.message)
        }
      }
    })
  }
</script>

