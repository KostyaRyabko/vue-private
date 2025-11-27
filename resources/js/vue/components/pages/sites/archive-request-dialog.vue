<template>
  <ModalDialog ref="dialog" type="confirm">
    <template #header>
      {{ $t('customer.objects.archive_header') }}
    </template>
    <template #default>
      <span v-html="$ts('sites.messages.are_you_sure_you_want_to_archive', {site_name: site.name})"></span>
    </template>
  </ModalDialog>
</template>

<script setup>
  import { ref, reactive } from 'vue'
  import ModalDialog       from '~/components/ui/modal/prime-modal-dialog'
  import useSitesStore     from '~/store/sites'
  import i18n              from "@js/lang/i18n-vue"

  defineExpose({ open })

  //
  // Data
  //
  const store  = useSitesStore()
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
      confirmButtonText: i18n.global.t('customer.objects.archive'),
      
      onConfirm: async () => {
        try {
          await store.archiveSite(siteItem.id)
          updatePagingCallback?.call()
        }
        catch(err) {
          console.log(err)
          cot.toastError(err)
        }
      }
    })
  }
</script>
