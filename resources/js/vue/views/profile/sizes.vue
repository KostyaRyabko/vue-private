﻿<template>
  <div class="contact-sizes">
    <page-title>
      <span>{{ $t('sizes.sizes') }}</span>
      <prime-button class="primary" v-if="!isEditMode" @click="edit">
        <span>{{ $t('common.edit') }}</span>
        <img src="/assets/images/heroicons/outline/pencil-square-white.svg" alt="" />
      </prime-button>
    </page-title>
    
    <page-subtitle>
      {{ storeProfile.profile?.name }}
    </page-subtitle>

    <!---
    ----- @@@ Sizes Read-only mode
    ---->
    <template v-if="!isEditMode">
      <template v-for="(group, index) in [lbGroup, ubGroup, otGroup]" :key="index">
        <panel :model-item="group?.attributes" class="panel-sizes">
          <template #title>
            {{ $t(`sizes.${group?.data?.name}`) }}
          </template>
          <template #label="{key, value: attr}">
            {{ attr?.name }}
          </template>
          <template #value="{value: attr}">
            {{ getSizeValue(attr) }}
          </template>
        </panel>
      </template>
    </template>

    <!---
    ----- @@@ Sizes edit mode
    ---->
    <template v-else>
      <template v-for="(group, index) in [lbGroup, ubGroup, otGroup]" :key="index">
        <panel :hide-on-mobile="isEditMode" class="panel-sizes">
          <template #title>
            {{ $t(`sizes.${group?.data?.name}`) }}
          </template>
          
          <div class="size-grid">
            <template v-for="(attr, key, index) in group?.attributes" :key="index">
              <div class="size-grid__item">
                <div>
                  {{ attr?.name }} <span v-if="attr.attribute.hasLabel" class="red">*</span>
                </div>
                <prime-dropdown
                  class="dropdown-category"
                  :placeholder="$t('sizes.select_size')"
                  optionLabel="name"
                  :autoOptionFocus="false"
                  :options="attr.values_list"
                  v-model="selectedSizes[key]"
                />
              </div>
            </template>
          </div>

          <div v-if="group?.data?.label" class="remark">
            <span class="red">*</span> - {{ $t(`sizes.${group?.data?.label}`) }}
          </div>
        </panel>
      </template>

      <!---
      ----- @@@ Inline confirm
      ---->
      <inline-confirm
        @cancel="$refs.discardChangesDialog.show()"
        @confirm="submit"
      />
    </template>

    <!---
    ----- @@@ No sizes modal dialog
    ---->
    <ModalDialog ref="alert-no-sizes" type="alert">
      <img src="/assets/images/sizes.svg" alt="sizes" />
      <div class="mt-3">{{ $t('sizes.missing_sizes_description')}}</div>
    </ModalDialog>

    <!---
    ----- @@@ Discard changes modal dialog
    ---->
    <discard-changes-dialog ref="discardChangesDialog" @discard="discard" />
  </div>
</template>

<script>
// @@@ @js@
import { mapState }         from 'pinia'
import PrimeDropdown        from 'primevue/dropdown'
import Panel                from '~/components/ui/panel'
import InlineConfirm        from '~/components/ui/inline-confirm'
import ModalDialog          from '~/components/ui/modal/prime-modal-dialog'
import DiscardChangesDialog from '~/components/ui/modal/discard-changes-dialog'
import useSizesStore        from '~/store/sizes'
import useProfileStore      from '~/store/profile'
import api                  from '~/api'
import {
  PageTitle,
  PageSubtitle
} from '~/components/pages/page-base'

export default {
  name: 'Sizes',

  // @@@ Components registration
  components: {
    PrimeDropdown,
    PageTitle,
    PageSubtitle,
    Panel,
    InlineConfirm,
    ModalDialog,
    DiscardChangesDialog,
  },

  // @@@ Setup
  setup: () => ({
    storeSizes:   useSizesStore(),
    storeProfile: useProfileStore(),
  }),

  // @@@ data
  data: () => ({
    isEditMode: false,
    isLoading: api.isLoading,
  }),

  // @@@ mounted
  async mounted() {
    try {
      const id = this.storeProfile.profile.id
      await this.storeSizes.getSizes(id)

      this.hasEmptySizes && setTimeout(this.showNoSizesPopup, 500)
    }
    catch(err) {
      console.log(err)
      cot.toastError('Data loading error')
    }
  },

  // @@@ computed
  computed: {
    ...mapState(useSizesStore, [
      'sizes',
      'contact',
      'selectedSizes',
      'lbGroup',
      'ubGroup',
      'otGroup',
      'getSize',
      'getSizeValue',
      'hasEmptySizes',
    ]),
  },

  // @@@ @methods@
  methods: {
    // ---------------------------------------------------------------------------------------------
    // [ Display No Size popup dialog ] @@@ showNoSizesPopup
    // ---------------------------------------------------------------------------------------------
    async showNoSizesPopup() {
      const res = await this.$refs['alert-no-sizes'].show({
        title: this.$t('sizes.missing_sizes'),
        confirmButtonText: this.$t('common.edit'),
      })

      res && this.edit()
    },

    // ---------------------------------------------------------------------------------------------
    // [ Edit mode ] @@@ edit
    // ---------------------------------------------------------------------------------------------
    edit() {
      this.storeSizes.setInitialSizes()
      this.isEditMode = true
    },

    // ---------------------------------------------------------------------------------------------
    // [ Cancel edit mode ] @@@ cancelEdit
    // ---------------------------------------------------------------------------------------------
    cancelEdit() {
      this.storeSizes.resetSelectedSizes()
      this.isEditMode = false

      window.scrollTo(0, 0)
    },

    // ---------------------------------------------------------------------------------------------
    // [ Discard changes ] @@@ cancel
    // ---------------------------------------------------------------------------------------------
    async discard() {
      this.storeSizes.setInitialSizes()
      this.cancelEdit()
    },

    // ---------------------------------------------------------------------------------------------
    // [ Submit changes ] @@@ submit
    // ---------------------------------------------------------------------------------------------
    async submit() {
      try {
        const id = this.storeProfile.profile.id
        const { data } = await this.storeSizes.saveSizes(id)

        if (data.success) {
          this.$toast.success(
            this.$t('product.sizes_changed_succesfully')
          )
          await this.storeSizes.getSizes(id)
        }
      }
      catch(err) {
        this.$toast.error(
          this.$t('product.something_went_wrong')
        )
      }
      finally {
        this.cancelEdit()
      }
    },
  }
}
</script>

<style lang="scss" scoped>
.panel-sizes {
  margin-top: 2rem;

}
.size-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  grid-gap: 1.5rem;

  &__item {
    font-size: 0.875rem;
    color: #4A6671;
    align-items: center;
  }

  .dropdown-category {
    width: 100%;
    margin-top: 0.25rem;
  }
}
span.red {
  color: #EC1C24;
}
.remark {
  margin-top: 2rem;
}
</style>
