<template>
  <div class="datatable-wrapper">
    <table class="datatable-table">
      <thead v-if="$slots.thead">
        <tr>
          <slot name="thead" />
        </tr>
      </thead>
      <tbody>
        <template v-for="(item, index) in items" :key="index">
          <tr :class="{error: item.error}">
            <slot name="tbody" :item="item" :index="index" />
          </tr>
        </template>
      </tbody>
      <tfoot v-if="$slots.tfoot">
        <tr>
          <slot name="tfoot" />
        </tr>
      </tfoot>
    </table>
  </div>
</template>

<script setup>
  const props = defineProps({
    items: {
      type: Array,
      default: () => ([])
    }
  })
</script>

<style lang="scss" scoped>
$header-background: #F5F8FA;
$border-color: #CEDADE;

.datatable {
  &-wrapper {
    border: 1px solid $border-color;
    border-radius: 6px;
    width: 100%;
    display: inline-block;
    overflow: auto;
  }

  &-table {
    border-collapse: collapse;
    border-radius: 6px;
    width: 100%;

    tr {
      border-bottom: 1px solid $border-color;

      &.error {
        background: rgba(255, 220, 221, 0.20);
        /*outline: 1px solid #EC1C24;*/
        outline-offset: -1px;
      }
    }

    :slotted(th) {
      font-size: 1.125rem;
      background: $header-background;
      line-height: 24px;
      height: 56px;
      text-align: left;
      padding: 12px 16px;
    }

    :slotted(td) {
      font-size: 1rem;
      border-bottom: 1px solid $border-color;
      line-height: 1.5rem;
      padding: 12px 16px;
    }

    tfoot tr {
      font-size: 1.125rem;
      background: $header-background;
      line-height: 24px;
      text-align: right;
      height: 48px;
      padding: 12px 16px;
    }
  }
}
</style>