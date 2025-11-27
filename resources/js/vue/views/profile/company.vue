<template>
  <!-- @@@ @HTML@ -->
  <div class="profile__company">
    <page-title>
      <span>{{ storeProfile?.company?.name }}</span>

      <prime-button class="primary" v-if="!isEditMode && !storeProfile.isCustomer" @click="enterEdit">
        <span>{{ $t('common.edit') }}</span>
        <img src="/assets/images/heroicons/outline/pencil-square-white.svg" alt="" />
      </prime-button>
    </page-title>

    <page-subtitle>{{ storeProfile?.company?.org_number }}</page-subtitle>

    <!---
    ----- @@@ Company Info
    ---->
    <template v-if="!isEditMode">
      <panel :model-item="storeProfile.company.companyInfo">
        <template #title>
          {{ $t('profile.company_info') }}
        </template>
        
        <template #label="{ value }">
          {{ value.label }}:
        </template>

        <template #value="{ value }">
          {{ value.value }}
        </template>
      </panel>
    </template>
    
    <template v-else>
      <panel>
        <template #title>
          {{ $t('profile.company_info') }}
        </template>
        <div class="company-grid">
          <template v-for="(item, index) in storeProfile.company.companyInfo" :key="index">
            <input-text :label="item.label" v-model="item.value" />
          </template>
        </div>
      </panel>
    </template>

    <!---
    ----- @@@ Economic Info
    ---->
    <template v-if="!isEditMode">
      <panel :model-item="storeProfile.company.economicInfo">
        <template #title>
          {{ $t('profile.economic_info') }}
        </template>
        
        <template #label="{ value }">
          {{ value.label }}:
        </template>

        <template #value="{ value }">
          {{ value.value }}
        </template>
      </panel>
    </template>

    <template v-else>
      <panel>
        <template #title>
          {{ $t('profile.economic_info') }}
        </template>
        <div class="company-grid">
          <template v-for="(item, index) in storeProfile.company.economicInfo" :key="index">
            <input-text :label="item.label" v-model="item.value" :disabled="item.disabled"/>
          </template>
        </div>
      </panel>
    </template>

    <!---
    ----- @@@ Responsible Seller
    ---->
    <template v-if="!isEditMode">
      <panel :model-item="storeProfile.company.responsibleSeller">
        <template #title>
          {{ $t('profile.responsible_seller') }}
        </template>
        
        <template #label="{ value }">
          {{ value.label }}:
        </template>

        <template #value="{ value }">
          {{ value.value }}
        </template>
      </panel>
    </template>

    <template v-else>
      <panel>
        <template #title>
          {{ $t('profile.responsible_seller') }}
        </template>
        <div class="company-grid">
          <template v-for="(item, index) in storeProfile.company.responsibleSeller" :key="index">
            <input-text :label="item.label" v-model="item.value" disabled />
          </template>
        </div>
      </panel>
  
      <!---
      ----- @@@ Inline confirm
      ---->
      <inline-confirm
        @cancel="discard"
        @confirm="save"
      />

      <!---
      ----- @@@ Leave page confirm dialog
      ---->
      <discard-changes-dialog
        ref="discardChangesDialog"
        @discard="cancelEdit"
      />
    </template>
  </div>
</template>

<script>
// @@@ @js@
import Panel                       from '~/components/ui/panel'
import InlineConfirm               from '~/components/ui/inline-confirm'
import InputText                   from '~/components/ui/form/input-text'
import DiscardChangesDialog        from '~/components/ui/modal/discard-changes-dialog'
import useProfileStore             from '~/store/profile'
import { PageTitle, PageSubtitle } from '~/components/pages/page-base'

export default {
  name: 'Company',

  // @@@ Components registration
  components: {
    PageTitle,
    PageSubtitle,
    Panel,
    InputText,
    InlineConfirm,
    DiscardChangesDialog,
  },

  // @@@ Setup
  setup: () => ({
    storeProfile: useProfileStore()
  }),
  
  // @@@ data
  data: () => ({
    isEditMode: false,
  }),

  async activated() {
    // await this.storeProfile.getCompanyInfo()
  },

  // @@@ @methods@
  methods: {
    // ---------------------------------------------------------------------------------------------
    // [ Cancel edit mode ] @@@cancelEdit
    // ---------------------------------------------------------------------------------------------
    enterEdit() {
      this.isEditMode = true
      this.companyDataSnapshot = JSON.stringify(this.storeProfile.company)

      console.log(this.companySnapshot)
    },

    // ---------------------------------------------------------------------------------------------
    // [ Cancel edit mode ] @@@cancelEdit
    // ---------------------------------------------------------------------------------------------
    cancelEdit() {
      this.isEditMode = false
      window.scrollTo(0, 0)
    },

    // ---------------------------------------------------------------------------------------------
    // [ Discard ] @@@ discard
    // ---------------------------------------------------------------------------------------------
    async discard() {
      if (this.companyDataSnapshot === JSON.stringify(this.storeProfile.company)) {
        this.cancelEdit()
      }
      else {
        if (!await this.$refs.discardChangesDialog.show()) {
          this.storeProfile.company = JSON.parse(this.companyDataSnapshot)
        }
      }
    },

    // ---------------------------------------------------------------------------------------------
    // [ Update company info ] @@@ save
    // ---------------------------------------------------------------------------------------------
    save() {
      try {
        this.storeProfile.updateCompanyInfo()
        this.cancelEdit()
        cot.toastSuccess(this.$t('profile.data_saved'))
      }
      catch(err) {
        console.log(err)
        cot.toastError(err)
      }
    }
  }
}
</script>

<style lang="scss" scoped>
.company-grid {
  display: grid;
  gap: 24px;

  @media (min-width: 576px) {
    grid-template-columns: repeat(2, 1fr);
  }

  @media (min-width: 969px) {
    grid-template-columns: repeat(3, 1fr);
  }
}
</style>
