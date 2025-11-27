<template>
  <div class="input-password" :class="{'is-disabled': disabled, 'error': hasError}">
    <label v-if="label" :required="required">
      <span>{{ label }}</span>
    </label>
    <div class="input-wrapper" :class="{'is-empty': isEmpty}">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
        <g clip-path="url(#clip0_15626_217)">
          <path d="M17.7761 3.33301H2.22049C1.9258 3.33301 1.64319 3.45007 1.43481 3.65844C1.22644 3.86682 1.10938 4.14943 1.10938 4.44412V15.5552C1.10938 15.8499 1.22644 16.1325 1.43481 16.3409C1.64319 16.5493 1.9258 16.6663 2.22049 16.6663H17.7761C18.0707 16.6663 18.3534 16.5493 18.5617 16.3409C18.7701 16.1325 18.8872 15.8499 18.8872 15.5552V4.44412C18.8872 4.14943 18.7701 3.86682 18.5617 3.65844C18.3534 3.45007 18.0707 3.33301 17.7761 3.33301ZM16.9205 15.5552H3.14271L7.0316 11.533L6.2316 10.7608L2.22049 14.9108V5.28856L9.12605 12.1608C9.33423 12.3677 9.61584 12.4839 9.90938 12.4839C10.2029 12.4839 10.4845 12.3677 10.6927 12.1608L17.7761 5.11634V14.8386L13.6872 10.7497L12.9038 11.533L16.9205 15.5552ZM2.94826 4.44412H16.876L9.90938 11.3719L2.94826 4.44412Z" fill="#CEDADE"/>
        </g>
        <defs>
          <clipPath id="clip0_15626_217">
            <rect width="20" height="20" fill="white"/>
          </clipPath>
        </defs>
      </svg>
      <input
        ref="pswInputRef"
        :id="id"
        :name="name"
        :type="inputType"
        :placeholder="placeholder"
        :class="{'error': hasError}"
        :disabled="disabled"
        :value="modelValue"
        @input="$emit('update:modelValue', $event.target.value)"
        :required="required"
        maxlength="255"
        tabindex="0"
      >
    </div>
    <small class="text-left" v-if="errorMessage">{{ errorMessage }}</small>
  </div>
</template>

<script setup>
// import PrimeInputText from 'primevue/inputtext';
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

props.focus && nextTick(() => pswInputRef.value.focus())

//
// Data
//
const pswInputRef = ref(null)
const types = ref(['password', 'email'])

//
// Computed
//
const isEmpty = computed(() => props.modelValue?.trim() === '')
const hasError = computed(() => !!props.errorMessage)
const inputType = computed(() => types.value[1])

</script>

<style lang="scss" scoped>

$color-default:  #4A6671;
$color-disabled: #CDCDCD;
$color-error:    #EC1C24;

$border-color-default: #CEDADE;
$border-color-hover:   #A2B0B4;
$border-color-focus:   #CCEBDB;

.input-password {
  background: transparent;
  display: grid;
  min-width: 300px;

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
    align-items: center;

    &:not(:first-child) {
      margin-top: 4px;
    }

    &:has(input[type="password"]:focus),
    &:has(input[type="email"]:focus) {
      border: 1px solid $border-color-focus;
      outline: 2px solid $border-color-focus;
    }

    img, svg {
      margin-left: 8px;
      z-index: 1;
      cursor: pointer;
      position: absolute;
    }
  }


  input[type="password"],
  input[type="email"] {
    font-family: inherit;
    font-size: 14px;
    color: $color-default;
    background: #fff;
    border: none;
    outline: none;
    width: 100%;
    height: 38px;
    padding: 0 12px 0 34px;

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
    .input-wrapper:has(input[type="password"]:not(:focus)) {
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

      &:has(input[type="email"]:focus) {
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
