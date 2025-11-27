import { defineStore } from 'pinia'
import api             from '~/api'
import useContact      from '~/composable/useContact'
import i18n            from '@js/lang/i18n-vue'

const $t = i18n.global.t
const contact = useContact()

function getRole(profile) {
  if (profile.is_superadmin) {
    return 'seller'
  }
  return profile.is_shop_admin ? 'admin' : 'customer'
}

export const useProfileStore = defineStore('profile', {
  state: () => ({
    role: '', // seller // admin // customer
    origin: '', // contacts // undefined
    routeParams: {},

    profile: {},
    customer: {},
    company: {},

    old_password: '',
    password: '',
    password_confirmation: '',
    
  }),

  // @@@ @getters@
  getters: {
    isInfoEditable(state) {
      return !(this.isSeller && !state.routeParams.id)
    },

    isInfoFormLimited(state) {
      return (this.isSeller && !state.routeParams.id) || this.isCustomer
    },

    isUpdatePasswordButtonEnabled(state) {
      return !!state.old_password && !!state.password && !!state.password_confirmation
    },
        
    isSeller:   (state) => cot.user.is_superadmin,
    isAdmin:    (state) => cot.user.has_account && cot.user.is_shop_admin,
    isCustomer: (state) => cot.user.has_account && !cot.user.is_shop_admin,
    /*	
    isSeller:   (state) => false,
    isAdmin:    (state) => true,
    isCustomer: (state) => false,
    */
  },

  // @@@ @actions@
  actions: {
    // ---------------------------------------------------------------------------------------------
    // [ Get user info ] @@@ getUserInfo
    // ---------------------------------------------------------------------------------------------
    async getUserInfo(id) {
      try {
        const { data } = id
          ? await api.getContactById(id)
          : await api.getUserInfo()

        this.role = getRole(data?.profile) // seller // admin // customer
        // this.role = 'customer'
        this.profile = {...data.profile}
        this.customer = data.customer
        this.company = data.company

        this.setCompanyInfo()

        contact.setTitles(data.titles)
        contact.setContact(data.profile)

        return data.profile
      }
      catch(err) {
        throw err
      }
    },

    // ---------------------------------------------------------------------------------------------
    // [ Update user password ] @@@ updatePassword
    // ---------------------------------------------------------------------------------------------
    async updatePassword() {
      await api.updatePassword({
        old_password:          this.old_password,
        password:              this.password,
        password_confirmation: this.password_confirmation,
      })
    },

    // ---------------------------------------------------------------------------------------------
    // [ Reset password form ] @@@ resetPasswordForm
    // ---------------------------------------------------------------------------------------------
    resetPasswordForm() {
      this.old_password = ''
      this.password = ''
      this.password_confirmation = ''
    },

    // ---------------------------------------------------------------------------------------------
    // [ Set company info ] @@@ setCompanyInfo
    // ---------------------------------------------------------------------------------------------
    async setCompanyInfo() {
      this.company = {
        id:         this.company.id,
        name:       this.company.name,
        org_number: this.company.org_number,
        
        companyInfo: {
          address: {
            label: $t('profile.address'),
            value: this.company.utd_adress,
          },
          postal_code: {
            label: $t('profile.postal_code'),
            value: this.company.postnr_utd_adress,
          },
          city: {
            label: $t('profile.city'),
            value: this.company.postort_utd_adress,
          },
          email: {
            label: $t('profile.email'),
            value: this.company.email,
          },
        },

        economicInfo: {
          vat_number: {
            label: $t('profile.vat_registration_number'),
            value: this.company.vat_number,
            disabled: !this.isSeller
          },
          billing_email: {
            label: $t('profile.billing_email'),
            value: this.company.fakturamail
          },
          extra_billing_email: {
            label: $t('profile.extra_billing_email'),
            value: this.company.extra_fakturamail
          },
        },

        responsibleSeller: {
          name: {
            label: $t('profile.name'),
            value: this.customer.primary_contact,
          },
          email: {
            label: $t('profile.email'),
            value: this.customer.customer_mail_contact,
          },
        }
      }
    },

    // ---------------------------------------------------------------------------------------------
    // [ Update company info ] @@@ updateCompanyInfo
    // ---------------------------------------------------------------------------------------------
    async updateCompanyInfo() {
      const formData = {
        id:                          this.company.id,
        name:                        this.company.name || '',
        org_number:                  this.company.org_number || '',
        email:                       this.company.companyInfo.email.value || '',
        phone:                       this.company.companyInfo.phone?.value || '',
        utd_adress:                  this.company.companyInfo.address?.value || '',
        postnr_utd_adress:           this.company.companyInfo.postal_code.value || '',
        postort_utd_adress:          this.company.companyInfo.city.value || '',
        vat_number:                  this.company.economicInfo.vat_number?.value || '',
        company_invoice_email:       this.company.economicInfo.billing_email?.value || '',
        company_invoice_extra_email: this.company.economicInfo.extra_billing_email?.value || '',
      }

      try {
        await api.updateCompanyInfo(formData)
        await api.getCompanyInfo()
      }
      catch(err) {
        console.log(err)
      }
    },
  },
})

export default useProfileStore