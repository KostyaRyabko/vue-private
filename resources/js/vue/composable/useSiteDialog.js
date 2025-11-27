import { ref, reactive, computed } from 'vue'
import useSitesStore     from '~/store/sites'
import useContact        from '~/composable/useContact'
import * as api          from '~/api/contacts'

// @@@ @useSiteDialog@
export default function useSiteDialog() {
  //
  // Data
  //
  const store = {
    sites: useSitesStore(),
  }

  const {
    setTitles,
    isFormReady,
    resetForm: resetContactForm,
  } = useContact()
  
  const dialogRef  = ref(null)
  const activeForm = ref('siteForm') // siteForm // contactForm

  //
  // Computed
  //
  const isSiteFormActive    = computed(() => activeForm.value === 'siteForm')
  const isContactFormActive = computed(() => activeForm.value === 'contactForm')
  const isSiteFormReady     = computed(() => store.sites.isSiteFormReady)

  //
  // Methods @@@ @methods@
  //

  // ---------------------------------------------------------------------------------------------
  // [ Close dialog ] @@@ closeDialog
  // ---------------------------------------------------------------------------------------------
  async function closeDialog() {
    return dialogRef.value.hide()
  }

  // ---------------------------------------------------------------------------------------------
  // [ Switch to Contact form] @@@ showContactForm
  // ---------------------------------------------------------------------------------------------
   function showContactForm() {
    resetContactForm()
    activeForm.value = 'contactForm'
  }

  // ---------------------------------------------------------------------------------------------
  // [ Hide Contact form and switch back to Site form ] @@@ hideContactForm
  // ---------------------------------------------------------------------------------------------
   function hideContactForm() {
    activeForm.value = 'siteForm'
  }

  // ---------------------------------------------------------------------------------------------
  // [ Fetch all contacts ] @@@ fetchContacts
  // ---------------------------------------------------------------------------------------------
  async function fetchContacts() {
    try {
      const { data } = await api.getAllContacts()
      store.sites.primaryContactList = data.contacts
      store.sites.secondaryContactList = data.contacts
      setTitles(data?.titles)

      return data
    }
    catch(err) {
      consle.log(err)
      cot.toastError(err)
    }
  }

  // ---------------------------------------------------------------------------------------------
  // [ Save contact ] @@@ saveContact
  // ---------------------------------------------------------------------------------------------
  async function saveContact(formContact) {
    console.log('saveContact', formContact)			
    try {
      await formContact.submit('createContact')
      await fetchContacts()
      hideContactForm()
    }
    catch(err) {
      console.log(err)
    }
  }

  // @@@ @return@
  return {
    // data
      store, dialogRef, activeForm, isSiteFormActive,
    // computed
      isContactFormActive, isSiteFormReady, isContactFormReady: isFormReady,
    // methods
      closeDialog, showContactForm, hideContactForm, fetchContacts, saveContact,
  }
}