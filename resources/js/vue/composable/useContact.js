// ------------+---------------+--------------+------------
// has_account | is_shop_admin | account_type |
// ------------+---------------+--------------+------------
//           0 |             0 |            0 | No account
//           1 |             0 |            1 | Buyer
//           1 |             0 |            2 | User
//           1 |             1 |            3 | Admin

import { ref, computed } from 'vue'
import api               from '~/api'
import i18n              from '@js/lang/i18n-vue'

const formData = ref(resetFormData())
const prevFormData = ref({})
const contactData = ref({})

const titles = ref([])
const userRights = [
  { role: 'no_account', label: i18n.global.t('customer.no_account'), has_account: 0, is_shop_admin: 0, account_type: 0 },
  { role: 'buyer_role', label: i18n.global.t('customer.buyer_role'), has_account: 1, is_shop_admin: 0, account_type: 1 },
  { role: 'user',       label: i18n.global.t('customer.user'),       has_account: 1, is_shop_admin: 0, account_type: 2 },
  { role: 'admin',      label: i18n.global.t('customer.admin'),      has_account: 1, is_shop_admin: 1, account_type: 3 },
]

// ---------------------------------------------------------------------------------------------
// @@@ setTitles
// ---------------------------------------------------------------------------------------------
function setTitles(data = {}) {
  titles.value = []

  for (let type in data) {
    titles.value.push({
      type,
      value: data[type],
      label: i18n.global.t(`position.${data[type]}`)
    })
  }
}

// ---------------------------------------------------------------------------------------------
// @@@ getTitle
// ---------------------------------------------------------------------------------------------
function getTitle(type = 0) {
  return titles.value?.find(el => el.type == type)
}

// ---------------------------------------------------------------------------------------------
// @@@ getUserRight
// ---------------------------------------------------------------------------------------------
function getRole(contactItem = {}) {
  /*
  return userRights.find(el => {
    const isAdmin    = contactItem.is_shop_admin ?? contactItem.store_admin ?? 0
    const hasAccount = contactItem.has_account || 0

    return el.has_account == hasAccount && el.is_shop_admin == isAdmin
  })
  */
  return userRights.find(el => {
    const hasAccount  = contactItem.has_account || 0
    const isAdmin     = contactItem.is_shop_admin ?? contactItem.store_admin ?? 0
    const accountType = contactItem.account_type

    return el.has_account == hasAccount && el.is_shop_admin == isAdmin && el.account_type == accountType
    // return el.has_account == hasAccount && el.is_shop_admin == isAdmin
  })
}

// ---------------------------------------------------------------------------------------------
// @@@ getObjects
// ---------------------------------------------------------------------------------------------
function getObjects(contactItem = {}) {
  return Object.values(contactItem.objects || [])
}

// ---------------------------------------------------------------------------------------------
// @@@ setContact
// ---------------------------------------------------------------------------------------------
function setContact(contactItem = {}) {
  contactData.value = contactItem
  setForm(contactItem)
}

// ---------------------------------------------------------------------------------------------
// @@@ setForm
// ---------------------------------------------------------------------------------------------
function setForm(contactItem = {}) {
  formData.value = {
    name:       contactItem.name,
    email:      contactItem.email,
    phone:      contactItem.phone || contactItem.phone_number,
    title:      getTitle(contactItem.type),
    userRights: getRole(contactItem),
  }
  prevFormData.value = JSON.parse(JSON.stringify(formData.value))
}

// ---------------------------------------------------------------------------------------------
// @@@ resetForm
// ---------------------------------------------------------------------------------------------
function resetForm() {
  formData.value = resetFormData()
}

// ---------------------------------------------------------------------------------------------
// @@@ resetFormData
// ---------------------------------------------------------------------------------------------
function resetFormData() {
  return {
    name: '',
    email: '',
    phone: '',
    title: null,
    userRights: null,
  }
}

// @@@ @useContact@
export default function useContact() {

  // @@@ hasFormChanged
  const hasFormChanged = computed(() => {
    return Object.entries(formData.value).some(([key, value]) => {
      if (key === 'title') {
        return value?.type !== prevFormData.value[key]?.type
      }
      if (key === 'userRights') {
        return value?.role !== prevFormData.value[key]?.role
      }
      return value !== prevFormData.value[key]
    })
  })

  // @@@ isFormReady
  const isFormReady = computed(() => {
    return hasFormChanged.value && Object.values(formData.value).every(el => !!el) || false
  })

  return {
    titles,
    userRights,
    
    setTitles,
    getTitle,
    getRole,
    getObjects,
    
    formData,
    hasFormChanged,
    isFormReady,
    resetForm,
    setForm,

    contactData,
    setContact,

    //
    // @@@ @CRUD@
    //
    // ---------------------------------------------------------------------------------------------
    // [ Create new contact ] @@@ createContact
    // ---------------------------------------------------------------------------------------------
    async createContact() {
      return await api.postContact({
        name:          formData.value.name,
        email:         formData.value.email,
        phone_number:  formData.value.phone,
        type:          formData.value.title?.type,
        has_account:   formData.value.userRights?.has_account,
        is_shop_admin: formData.value.userRights?.is_shop_admin,
        account_type:  formData.value.userRights?.account_type,
      })
    },

    // ---------------------------------------------------------------------------------------------
    // [ Edit contact ] @@@ updateContact
    // ---------------------------------------------------------------------------------------------
    async updateContact() {
      return await api.patchContact({
        name:          formData.value?.name,
        email:         formData.value?.email,
        phone_number:  formData.value?.phone,
        type:          formData.value.title?.type,
        has_account:   formData.value.userRights?.has_account,
        is_shop_admin: formData.value.userRights?.is_shop_admin,
        account_type:  formData.value.userRights?.account_type,
        id:            contactData.value?.id,
        primary_id:    contactData.value?.id,
      })
    },

    // ---------------------------------------------------------------------------------------------
    // [ Delete contact ] @@@ deleteContact
    // ---------------------------------------------------------------------------------------------
    async deleteContact({ primary_id } = {}) {
      return await api.deleteContact(primary_id)
    },
  }
}