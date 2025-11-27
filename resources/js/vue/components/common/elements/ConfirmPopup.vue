<template>
  <div class="modal-mask" v-show="showModal">
    <div class="modal-wrapper">
      <div class="modal-container">

        <div class="modal-header">
          <slot name="header">
            <div class="d-flex flex-row justify-content-between align-items-baseline">
              <span class="cot-modal-title">{{ headerText }}</span>
              <button class="cot-sidebar-close" @click="closeModal" />
            </div>
          </slot>
        </div>

        <div class="modal-body" v-html="bodyText" />

        <div class="modal-footer d-flex justify-content-center">
          <slot name="footer">
            <button class="cot-button gray" @click="closeModal">
              {{ cancelButtonText }}
            </button>
            <button class="cot-button ml-3" @click="handleOk">
              {{ okButtonText }}
            </button>
          </slot>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import i18n from "../../../../lang/i18n-vue";

export default {
  name: 'ConfirmPopup',

  props: {
    modelValue: {
      type: Boolean,
      required: true,
    },
    headerText: {
      type: String,
      default: 'Default Header',
    },
    bodyText: {
      type: String,
      default: 'Default Body',
    },
    okButtonText: {
      type: String,
      required: false,
      default: i18n.global.t('wishlist.delete_button'),
    },
    cancelButtonText: {
      type: String,
      required: false,
      default: i18n.global.t('wishlist.cancel_button'),
    },
  },
  computed: {
    showModal: {
      get() {
        return this.modelValue;
      },
      set(value) {
        this.$emit('update:modelValue', value);
      }
    }
  },
  methods: {
    handleOk() {
      this.$emit('ok');
      this.$emit('close');
    },
    closeModal() {
      this.showModal = false;
    }
  }
}
</script>
