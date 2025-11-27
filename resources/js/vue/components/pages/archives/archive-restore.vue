<template>
  <ModalDialog ref="dialog" type="confirm">
    <template #header>
      {{ $t('customer.objects.restore_site') }}
    </template>
    <template #default>
      {{ $t('customer.objects.restore_site_request') }} <br/> <span class="fw-700">{{ site.name }}</span>?
    </template>
  </ModalDialog>
</template>

<script setup>
  import { ref, reactive } from 'vue'
  import ModalDialog       from '~/components/ui/modal/prime-modal-dialog'
  import useArchivesStore  from '~/store/archives'
  import i18n              from "@js/lang/i18n-vue"

  defineExpose({ open })

  //
  // Data
  //
  const store  = useArchivesStore()
  const site   = ref(null)
  const dialog = ref(null)
  const refs   = reactive({ dialog })

  //
  // Methods
  //
  async function open(siteItem = {}, updatePagingCallback = null) {
    site.value = siteItem

    await refs.dialog.show({
      cancelButtonText:  i18n.global.t('common.cancel'),
      confirmButtonText: i18n.global.t('common.restore'),
      
      onConfirm: async () => {
        try {
          await store.restoreArchive(siteItem.id)
          updatePagingCallback?.call()
        }
        catch(err) {
          cot.toastError(err)
        }
      }
    })
  }
</script>
