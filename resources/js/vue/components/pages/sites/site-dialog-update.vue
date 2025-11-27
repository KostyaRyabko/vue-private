<template>
  <ModalDialog ref="dialogRef" :autoHide="false" no-footer>
    <template #header>
      <span v-if="isSiteFormActive">{{ $t('sites.dialog.edit_site') }}</span>
      <span v-if="isContactFormActive">{{ $t('sites.dialog.create_contact') }}</span>
    </template>

    <div class="form-wrapper">
      <div v-if="isSiteFormActive" class="site-form-wrapper">
        <form-site ref="formSite" @createContact="showContactForm" />
        <div class="form-footer">
          <prime-button class="secondary" @click="closeDialog">
            {{ $t('common.cancel') }}
          </prime-button>
          
          <prime-button class="primary-alt" :disabled="!isSiteFormReady" @click="updateSite($refs.formSite)">
            {{ $t('common.save') }}
          </prime-button>
        </div>
      </div>
      <div v-if="isContactFormActive" class="contact-form-wrapper">
        <form-contact ref="formContact" />
        <div class="form-footer flex-column-reverse flex-sm-row">
          <prime-button class="secondary" @click="hideContactForm">
            {{ $t('common.cancel') }}
          </prime-button>
          
          <prime-button class="primary-alt" :disabled="!isContactFormReady" @click="saveContact($refs.formContact)">
            {{ $t('contacts.create_contact') }}
          </prime-button>
        </div>
      </div>
    </div>
  </ModalDialog>
</template>

<script setup>
  // @@@ @js@
  import { ref }       from 'vue'
  import { toast }     from '~/plugins'
  import ModalDialog   from '~/components/ui/modal/prime-modal-dialog'
  import FormSite      from '~/components/pages/sites/form-site'
  import FormContact   from '~/components/pages/contacts/form-contact'
  import useSiteDialog from '~/composable/useSiteDialog'
  import i18n          from "@js/lang/i18n-vue"

  //
  // Data @@@ @data@
  //
  const {
    // data
      store, dialogRef, activeForm,
    // computed
      isSiteFormActive, isContactFormActive, isSiteFormReady, isContactFormReady,
    // methods
      closeDialog, showContactForm, hideContactForm, saveContact,
  
  } = useSiteDialog()
  
  //
  // Methods @@@ @methods@
  //
  defineExpose({ open })

  // ---------------------------------------------------------------------------------------------
  // [ Open dialog ] @@@ open
  // ---------------------------------------------------------------------------------------------
  async function open(siteItem = {}, updatePagingCallback = null) {
    const ids = siteItem.secondaryContacts?.map(el => el.id) || []
    const selectedSecondaryInitContacts = store.sites.secondaryContactList.filter(el => ids.includes(el.primary_id))

    store.sites.siteFormData = {
      name:                          siteItem.name,
      address:                       siteItem.address,
      postnummer:                    siteItem.zip,
      ort:                           siteItem.city,
      selectedPrimaryContact:        store.sites.primaryContactList.find(el => el.primary_id == siteItem.contact_id),
      selectedSecondaryInitContacts: selectedSecondaryInitContacts,
      selectedSecondaryContacts:     [...selectedSecondaryInitContacts],
      object_id:                     siteItem.id,
    }

    activeForm.value = 'siteForm'
    await dialogRef.value.show()
    updatePagingCallback?.call()
  }

  // ---------------------------------------------------------------------------------------------
  // [ Update site] @@@ updateSite
  // ---------------------------------------------------------------------------------------------
  async function updateSite(formSite) {
    try {
      await formSite.submit('updateSite')
      await closeDialog()
      
      toast.success(
        i18n.global.t('notifications.success.update_object')
      )
    }
    catch(err) {
      console.log('-- ERROR -- [ UPDATE SITE ] ->', err?.data?.message)
    }
  }
</script>

<style lang="scss" scoped>
.form-wrapper {
  padding-bottom: 4px;
}

.form-footer {
  display: flex;
  justify-content: flex-end;
  gap: 16px;
  margin-top: 40px;

  @media (max-width: 575px) {
    flex-direction: column-reverse;
  }
}
</style>
