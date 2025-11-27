<template>
  <div class="text-field" :class="{'is-disabled': disabled, 'error': hasError}">
    <label v-if="label" :required="required">
      <span>{{ label }}</span>
    </label>
    <div class="input-wrapper" :class="{'is-empty': isEmpty}">
      <slot />
      <input type="text"
        ref="textInputRef"
        :id="id"
        :name="name"
        :placeholder="placeholder"
        :class="{'error': hasError}"
        :disabled="disabled"
        :value="modelValue"
        @input="$emit('update:modelValue', $event.target.value)"
        autocomplete="do-not-autofill"
        maxlength="255"
        tabindex="0"
      >
    </div>
    <small v-if="errorMessage">{{ errorMessage }}</small>
  </div>
</template>

<script setup>
  import PrimeInputText from 'primevue/inputtext';
  import { ref, computed, nextTick } from 'vue'

  const props = defineProps({
    modelValue: {
      type: String,
      default: '',
    },
    id: {
      type: String,
      default: '',
    },
    name: {
      type: String,
      default: '',
    },
    label: {
      type: String,
      default: '',
    },
    placeholder: {
      type: String,
      default: '',
    },
    disabled: {
      type: Boolean,
      default: false,
    },
    required: {
      type: Boolean,
      default: false,
    },
    errorMessage: {
      type: String,
      default: ''
    },
    focus: {
      type: Boolean,
      default: false
    }
  })

  const emit = defineEmits(['update:modelValue'])
  const textInputRef = ref(null)
  const isEmpty = computed(() => props.modelValue?.trim() === '')
  const hasError = computed(() => !!props.errorMessage)

  props.focus && nextTick(() => textInputRef.value.focus())

</script>

<style lang="scss" scoped>

$color-default:  #4A6671;
$color-disabled: #CDCDCD;
$color-error:    #EC1C24;

$border-color-default: #CEDADE;
$border-color-hover:   #A2B0B4;
$border-color-focus:   #CCEBDB;

.text-field {
  background: transparent;
  display: grid;

  label {
    font-size: 0.875rem;
    color: $color-default;
    text-align: left;
    line-height: 1.5rem;
    margin: 0;
    padding: 0;

    &[required="true"] span {
      position: relative;

      &:after {
        content: '*';
        color: #ff0000;
        position: absolute;
        right: -10px;
      }
    }
  }

  .input-wrapper {
    border: 1px solid $border-color-default;
    box-sizing: border-box;
    border-radius: 4px;
    display: flex;

    &:not(:first-child) {
      margin-top: 4px;
    }
    
    &:has(input[type="text"]:focus) {
      border: 1px solid $border-color-focus;
      outline: 2px solid $border-color-focus;
    }
    
    :slotted(img) {
      margin-left: 8px;
      z-index: 1;
    }
  }

  input[type="text"] {
    font-family: inherit;
    font-size: 14px;
    color: $color-default;
    background: #fff;
    border: none;
    outline: none;
    width: 100%;
    height: 38px;
    padding: 0 12px;

    &:not(:first-child) {
      margin-left: -28px;
      padding: 0 12px 0 32px;
    }

    &::placeholder {
      color: $border-color-default;
    }
  }

  small {
    font-size: 12px;
    font-weight: 400;
    color: $color-error;
    line-height: 16px;
    margin-top: 4px;
    display: none;
  }

  &:not(.is-disabled):not(.error):hover {
    .input-wrapper:has(input[type="text"]:not(:focus)) {
      border: 1px solid $border-color-hover;
    }
  }

  &.is-disabled {
    label {
      color: $color-disabled;
    }

    .input-wrapper {
      border: 1px solid $color-disabled;
    }
  }

  &.error {
    .input-wrapper {
      border: 1px solid $color-error;

      &:has(input[type="text"]:focus) {
        border: 1px solid $color-error;
        outline: none;
      }
    }
    small {
      display: block;
    }
  }
}
</style>
