<template>
  <div class="profile__user-info">
    <page-title>
      <span>{{ $t('profile.user_info') }}</span>
      <prime-button class="primary" v-if="isInfoEditable && !isEditMode" @click="isEditMode=true">
        <span>{{ $t('common.edit') }}</span>
        <img src="/assets/images/heroicons/outline/pencil-square-white.svg" alt="" />
      </prime-button>
    </page-title>

    <template v-if="!isEditMode">
      <panel>
        <div class="panel-body__item row">
          <div class="col col-4 col-sm-6 col-md-5 col-lg-4 col-xl-3">
            {{ $t('profile.name') }}:
          </div>
          <div class="col col-8 col-sm-6 col-md-7 col-lg-8 col-xl-9">
            {{ formData.name }}
          </div>
        </div>
        
        <div class="panel-body__item row">
          <div class="col col-4 col-sm-6 col-md-5 col-lg-4 col-xl-3">
            {{ $t('profile.email') }}:
          </div>
          <div class="col col-8 col-sm-6 col-md-7 col-lg-8 col-xl-9">
            {{ formData.email }}
          </div>
        </div>

        <div class="panel-body__item row">
          <div class="col col-4 col-sm-6 col-md-5 col-lg-4 col-xl-3">
            {{ $t('profile.phone') }}:
          </div>
          <div class="col col-8 col-sm-6 col-md-7 col-lg-8 col-xl-9">
            {{ formData.phone }}
          </div>
        </div>

        <div v-if="!storeProfile.isSeller" class="panel-body__item row">
          <div class="col col-4 col-sm-6 col-md-5 col-lg-4 col-xl-3">
            {{ $t('profile.title') }}:
          </div>
          <div class="col col-8 col-sm-6 col-md-7 col-lg-8 col-xl-9">
            {{ formData.title?.label }}
          </div>
        </div>

        <div v-if="!storeProfile.isSeller" class="panel-body__item row">
          <div class="col col-4 col-sm-6 col-md-5 col-lg-4 col-xl-3">
            {{ $t('profile.user_rights') }}:
          </div>
          <div class="col col-8 col-sm-6 col-md-7 col-lg-8 col-xl-9">
            {{ formData.userRights?.label }}
          </div>
        </div>
      </panel>
    </template>

    <template v-else>
      <!---
      ----- @@@ Edit contact form
      ---->
      <panel>
        <div class="panel-body__item row">
          <div class="col col-12 col-sm-8 col-md-6 col-lg-6 col-xl-3">
            <form-contact
              ref="formContact"
              :isTypeVisible="!isInfoFormLimited"
              :isUserRightsVisible="!isInfoFormLimited"
            />
          </div>
        </div>
      </panel>
      
      <!---
      ----- @@@ Inline confirm
      ---->
      <inline-confirm
        :isConfirmDisabled="!isFormReady"
        @cancel="showDiscardChangesDialog"
        @confirm="submit"
      />
    </template>

    <!---
    ----- @@@ Discard changes dialog
    ---->
    <discard-changes-dialog ref="discardChangesDialog" @discard="discard" />
  </div>
</template>

<script>
// @@@ @js@
import { mapState }                from 'pinia'
import { PageTitle, PageSubtitle } from '~/components/pages/page-base'
import FormContact                 from '~/components/pages/contacts/form-contact'
import Panel                       from '~/components/ui/panel'
import InlineConfirm               from '~/components/ui/inline-confirm'
import DiscardChangesDialog        from '~/components/ui/modal/discard-changes-dialog'
import useContact                  from '~/composable/useContact'
import useProfileStore             from '~/store/profile'

export default {
  name: '',

  // @@@ Components registration
  components: {
    PageTitle,
    PageSubtitle,
    Panel,
    FormContact,
    InlineConfirm,
    DiscardChangesDialog,
  },

  // @@@ Setup
  setup: () => {
    const {
      // data
        formData, contactData,
      // computed
        hasFormChanged, isFormReady,
      // methods
        setForm, updateContact
    } = useContact()

    return {
      storeProfile:  useProfileStore(),
      formData,
      hasFormChanged,
      isFormReady,
      contactData,
      setForm,
      updateContact,
    }
  },

  // @@@ data
  data: () => ({
    isEditMode: false,
  }),

  // @@@ created
  async created() {
    this.isEditMode = this.storeProfile.origin === 'contacts'
  },

  // @@@ computed
  computed: {
    ...mapState(useProfileStore, [
      'isInfoEditable',
      'isInfoFormLimited',
      'referrer',
    ])
  },

  // @@@ @methods@
  methods: {
    // ---------------------------------------------------------------------------------------------
    // [ Cancel edit ] @@@ cancelEdit
    // ---------------------------------------------------------------------------------------------
    cancelEdit() {
      this.isEditMode = false
      window.scrollTo(0, 0)
    },

    // ---------------------------------------------------------------------------------------------
    // [ Submit changes ] @@@ submit
    // ---------------------------------------------------------------------------------------------
    async submit() {
      try {
        await this.$refs.formContact.submit('updateContact')
        await this.storeProfile.getUserInfo(this.contactData.id)
        this.cancelEdit()
        
        cot.toastSuccess(
          this.$t('notifications.success.edit_contact')
        )
      }
      catch(err) {
        console.log('-- ERROR -- [ UPDATE CONTACT ]', err?.data?.message)
      }
    },

    // ---------------------------------------------------------------------------------------------
    // [ Discard changes ] @@@ discard
    // ---------------------------------------------------------------------------------------------
    async discard() {
      this.setForm(this.contactData)
      this.cancelEdit()
    },

    // ---------------------------------------------------------------------------------------------
    // [ Discard changes dialog ] @@@ showDiscardChangesDialog
    // ---------------------------------------------------------------------------------------------
    async showDiscardChangesDialog() {
      console.log('hasFormChanged', this.hasFormChanged)

      this.hasFormChanged
        ? !await this.$refs.discardChangesDialog.show() && this.discard()
        : this.discard()
    }
  }
}
</script>

<style lang="scss" scoped>
.panel {
  &-body__item {
    font-size: 1rem;
    color: #4A6671;
    min-height: 40px;
    line-height: 1.5rem;
    display: flex;
    align-items: center;

    &:not(:first-child) {
      margin-top: 0.5rem;
    }

    & > div {
      font-size: 1rem;
      word-wrap: break-word;

      &:first-child {
        font-weight: 700;
      }
    }
  }
}
</style>
