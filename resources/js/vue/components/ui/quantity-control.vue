<template>
  <div class="counter align-items-center" v-wheel="mouseWheelHandler">
    <prime-button class="btn btn-sub secondary-alt" @click="decrease" :disabled="isDecreaseBtnDisabled || isDisabled">
      <img src="/assets/images/heroicons/solid/minus.svg" alt="" />
    </prime-button>
    <input
      class="form-input-default qty-input"
      type="number"
      min="1"
      aria-label="Count"
      :value="modelValue"
      :readonly="isLocked"
      :disabled="isDisabled"
      required
      @change="dispatchModelValue($event.target.value)"
    >
    <prime-button class="btn btn-add secondary-alt" @click="increase" :disabled="isIncreaseBtnDisabled || isDisabled">
      <img src="/assets/images/heroicons/solid/plus.svg" alt="" />
    </prime-button>
  </div>
</template>

<script setup>
  import { computed }  from 'vue'
  import PrimeButton from 'primevue/button'
  import { vWheel, useMouseWheel } from '~/composable/useMouseWheel'
  
  const props = defineProps({
    modelValue: {
      type: Number,
      default: 1,
      required: true,
    },

    step: {
      type: Number,
      default: 1
    },

    minValue: {
      type: Number,
      default: 1
    },

    maxValue: {
      type: Number,
      default: 0
    },

    isLocked: {
      type: Boolean,
      default: false
    },

    isDisabled: {
      type: Boolean,
      default: false
    }
  })

  const emit = defineEmits(['update:modelValue'])
  const mouseWheelHandler = useMouseWheel(increase, decrease)

  //
  // Computed
  //
  const isDecreaseBtnDisabled = computed(() => props.modelValue <= props.minValue)
  const isIncreaseBtnDisabled = computed(() => props.maxValue && props.modelValue >= props.maxValue)

  //
  // Methods
  //
  function decrease() {
    if (props.modelValue - props.step <= props.minValue) {
      return dispatchModelValue(props.minValue)
    }
    dispatchModelValue(props.modelValue - props.step)
  }
  
  function increase() {
    if (props.modelValue + props.step >= props.maxValue && props.maxValue) {
      return dispatchModelValue(props.maxValue)
    }
    dispatchModelValue(props.modelValue + props.step)
  }

  function dispatchModelValue(val = 1) {
    emit('update:modelValue', +val)
  }
</script>

<style lang="scss" scoped>
$btn-border: 1px solid rgba(76, 102, 113, 0.35);

.counter {
  display: flex;
  
  .btn {
    border: $btn-border;
    border-radius: 4px;
    display: flex;
    justify-content: center;
    align-items: center;
    width: 32px;
    height: 32px;
    padding: 0;

    img {
      width: 16px;
    }

    &:active, &:focus {
      border: $btn-border;
      outline: none;
      box-shadow: none;
    }
  }

  [type="number"] {
    height: 32px;
    margin: 0 8px;
    padding: 0 4px;

    &[disabled] {
      color: #CDCDCD;
    }
  }
}
</style>
