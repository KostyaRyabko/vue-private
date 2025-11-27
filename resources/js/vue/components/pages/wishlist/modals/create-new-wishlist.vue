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
            <span v-if="isShowSubtitle" class="cot-modal-subtitle">{{ $t('wishlist.new_list_will_be_saved_in_draft') }}</span>
          </slot>
        </div>

        <div class="modal-body text-left">
          <slot name="body">
            <label>{{ $t('wishlist.list_name') }}<span class="text-color-danger">*</span></label>
            <input
              type="text"
              class="cot-input mb-3 mt-1"
              ref="input"
              :placeholder="$t('wishlist.enter_list_name')"
              :value="defaultValue"
              v-on:input="$emit('update:defaultValue', $event.target.value)"
              autocomplete="off"
              required
            />
          </slot>
        </div>

        <div class="modal-footer d-flex justify-content-end">
          <slot name="footer">
            <button class="cot-button gray" @click="closeModal">
              {{ $t('wishlist.cancel_button') }}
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
import i18n from '@js/lang/i18n-vue';

export default {
  props: {
    modelValue: {
      type: Boolean,
      required: true,
    },
    isShowSubtitle: {
      type: Boolean,
      required: false,
      default: false,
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
      default: i18n.global.t('wishlist.create_list'),
    },
    defaultValue: {
      type: String,
      required: false,
      default: '',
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
    },
  },

  methods: {
    handleOk() {
      this.$emit('ok', this.$refs.input.value);
      this.$emit('close');
    },
    closeModal() {
      this.showModal = false;
    }
  }
}
</script>
