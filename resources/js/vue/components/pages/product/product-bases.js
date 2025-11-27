export const ProductDescription = {
  template: `
    <div class='description'>
      <h4 v-if="$slots['description-title']" class="text-color-secondary">
        <slot name="description-title" />
      </h4>
      
      <p v-if="$slots['description']" class="text-color-secondary-60">
        <slot name="description" />
      </p>
      <p v-else v-html="parsedDescription" class="text-color-secondary-60" />

      <p v-if="$slots['empty-description']" class="text-color-secondary-60">
        <slot name="empty-description" />
      </p>
    </div>
  `,
  props: {
    description: {
      type: String,
      default: '',
    }
  },
  computed: {
    parsedDescription() {
      return this.description?.split('&nbsp;').join(' ')
    }
  }

}

export const ProductPriceDiscount = {
  template: `
    <div class="d-flex align-items-center">
      <span v-if="$slots.price" class="text-color-faint-strong fw-medium td-through">
        <slot name="price" />
      </span>
      <span v-if="$slots.discount" class="label is-secondary is-filled ml-2">
        <slot name="discount" />
      </span>
    </div>
  `
}

export const ProductFinalPrice = {
  template: `
    <h3 class="m-0 lh-1 mt-3">
      <strong v-if="$slots.price" class="text-color-success">
        <slot name="price" />
      </strong>

      <small v-if="$slots.units" class="fz-small tooltip">
        <slot name="units" />
  
        <span v-if="$slots.tooltip" class="tooltiptext">
          <slot name="tooltip" />
        </span>
      </small>
    </h3>
  `
}