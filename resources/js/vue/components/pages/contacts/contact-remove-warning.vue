<template>
  <ModalDialog ref="dialog" type="alert">
    <template #header>
      {{ $t('contacts.remove_contact') }}
    </template>
    <div>
      {{ $t('contacts.add_new_primary_contact') }}
    </div>
    <div class="alert-objects">
      <div class="alert-objects__item text-truncate" v-for="object in contact.objects" :key="object.id">
        {{ object.name }}
      </div>
    </div>
  </ModalDialog>
</template>

<script setup>
  import { ref, reactive }   from 'vue'
  import PrimeButton         from 'primevue/button'
  import ModalDialog         from '~/components/ui/modal/prime-modal-dialog'
  import useContactListStore from '~/store/contacts'
  import i18n                from "@js/lang/i18n-vue"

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
  async function open(contactItem = {}) {
    contact.value = contactItem
    await refs.dialog.show({ confirmButtonText: 'Ok' })
  }
</script>

<style lang="scss" scoped>
.alert-objects {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(80px, 1fr));
  gap: 8px;
  margin-top: 24px;

  &__item {
    background: #F5F8FA;
    border-radius: 4px;
    padding: 4px 8px;
    cursor: default;
  }
}
</style>
