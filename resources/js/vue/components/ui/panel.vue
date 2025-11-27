<template>
  <div class="panel">
    <div class="panel-title" v-if="$slots.title">
      <slot name="title">Panel Title</slot>
    </div>

    <div class="panel-body" :class="{'hide-on-mobile': hideOnMobile}">
      <template v-if="isModelDefined">
        <template v-for="(value, key, index) in modelItem" :key="index">
          <div v-if="$slots.label || $slots.value" class="panel-body__item row">
            <div class="col col-6 col-sm-6 col-md-5 col-lg-4 col-xl-3">
              <slot name="label" :key="key" :value="value" />
            </div>
            <div class="col col-6 col-sm-6 col-md-7 col-lg-8 col-xl-9">
              <slot name="value" :key="key" :value="value" />
            </div>
          </div>
        </template>
      </template>

      <slot v-if="$slots.default" />
    </div>
  </div>
</template>

<script>
export default {
  name: 'Panel',

  props: {
    modelItem: {
      type: Object,
      default: () => ({})
    },
    hideOnMobile: {
      type: Boolean,
      default: false
    }
  },

  computed: {
    isModelDefined() {
      return Object.keys(this.modelItem).length > 0
    }
  }
}
</script>

<style lang="scss" scoped>
.panel {
  margin-top: 24px;

  &-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #4A6671;
    line-height: 1.5rem;
  }
  
  &-body {
    border: 1px solid #D2DEEF;
    border-radius: 0.5rem;
    padding: 1rem 1.5rem;

    &:not(:first-child) {
      margin-top: 1rem;
    }

    &__item {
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
}

@media (max-width: 480px) {
  .panel-body {
    &.hide-on-mobile {
      border: none;
      padding: 0;
    }
  }
}
</style>
