<template>
  <div class="input-password" :class="{'is-disabled': disabled, 'error': hasError}">
    <label v-if="label" :required="required">
      <span>{{ label }}</span>
    </label>
    <div class="input-wrapper" :class="{'is-empty': isEmpty}">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
        <path d="M13.75 8.75V5.625C13.75 3.55393 12.0711 1.875 10 1.875C7.92893 1.875 6.25 3.55393 6.25 5.625V8.75M5.625 18.125H14.375C15.4105 18.125 16.25 17.2855 16.25 16.25V10.625C16.25 9.58947 15.4105 8.75 14.375 8.75H5.625C4.58947 8.75 3.75 9.58947 3.75 10.625V16.25C3.75 17.2855 4.58947 18.125 5.625 18.125Z" stroke="#CEDADE" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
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
        minlength="6"
        @input="$emit('update:modelValue', $event.target.value)"
        autocomplete="do-not-autofill"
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
const types = ref(['password', 'text'])

//
// Computed
//
const isEmpty = computed(() => props.modelValue?.trim() === '')
const hasError = computed(() => !!props.errorMessage)
const inputType = computed(() => types.value[0])
const icon = computed(() => types.value[0] === 'password'
  ? '/assets/images/heroicons/solid/eye.svg'
  : '/assets/images/heroicons/solid/eye-slash.svg'
)

//
// Methods
//
function toggleVisible() {
  types.value = types.value.reverse()
}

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
    &:has(input[type="text"]:focus) {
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
  input[type="text"] {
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
