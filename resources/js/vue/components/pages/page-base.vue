<script>
import Dropdown from 'primevue/dropdown'

export const PageWrapper = {
  name: 'PageWrapper',
  components: {
    Dropdown,
  },
  template: `
    <div v-if="$slots.back" class="wrapper">
      <router-link :to="backTo" class="route-back">
        <img src="/assets/images/heroicons/outline/arrow-left.svg" width="24" />
        <span>
          <slot name="back">Back</slot>
        </span>
      </router-link>
    </div>

    <div v-if="$slots.tabs" class="wrapper tabs d-none d-sm-flex">
      <div
        class="tab-button"
        v-for="(tabName, key) in tabs.list"
        :key="key"
        :class="{'is-active': tabs.selected === key}"
        @click="$emit('selectTab', key)"
      >
        <slot name="tabs" :tabName="tabName" />
      </div>
    </div>

    <div v-if="$slots.tabs" class="wrapper d-flex d-sm-none pb-3">
      <dropdown
        class="w-100"
        optionLabel="value"
        :options="mobileTabs"
        v-model="selectedTab"
        @change="selectTab"
      >
        <template #value>
          <img src="/assets/images/heroicons/outline/bars-3-bottom-left.svg" width="24" />
          <span class="ml-2">
            {{ selectedTab?.value }}
          </span>
        </template>
      </dropdown>
    </div>

    <div class="wrapper">
      <div class="box">
        <slot />
      </div>
    </div>
  `,
  props: {
    backTo: {
      type: [String, Object],
      default: '/'
    },
    tabs: {
      type: Object,
      default: () => ({})
    },
  },
  data: () => ({
    selectedTab: null
  }),
  emits: [
    'selectTab'
  ],
  created() {
    this.selectedTab = this.mobileTabs?.find(el => el.key === this.tabs.selected) || null
  },
  computed: {
    mobileTabs() {
      return this.tabs.list
        ? Object.keys(this.tabs?.list).map(key => ({key, value: this.tabs?.list[key]}))
        : []
    }
  },
  methods: {
    selectTab(e) {
      this.$emit('selectTab', e.value.key)
    }
  }
}

export const PageTitle = {
  name: 'PageTitle',
  template: `
    <div class="page-title">
      <slot/>
    </div>
  `
}

export const PageSubtitle = {
  name: 'PageSubtitle',
  template: `
    <div class="page-subtitle">
      <slot/>
    </div>
  `
}

export const PageBlockTitle = {
  name: 'PageBlockTitle',
  template: `
    <div class="page-block-title">
      <slot/>
    </div>
  `
}

export default PageWrapper
</script>

<style lang="scss" scoped>
.route-back {
  display: flex;
  align-items: center;
  gap: 16px;
  padding-bottom: 24px;

  span {
    font-size: 1.125rem;
    font-weight: 700;
    line-height: 1.5rem;

  }
}

.tabs {
  display: flex;
  justify-content: flex-start;

  .tab-button {
    font-size: 0.75rem;
    font-weight: 700;
    color: #4A6671;
    border-radius: 4px 4px 0 0;
    display: flex;
    align-items: center;
    height: 40px;
    padding: 0.75rem 1rem;
    cursor: pointer;

    &.is-active {
      background: #fff;
    }
  }
}

:deep .page {
  &-title {
    font-size: 1.875rem;
    font-weight: 700;
    color: #4A6671;
    line-height: 40px;
    min-height: 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  &-subtitle {
    font-size: 1.125rem;
    margin-top: 0.75rem;
  }

  &-block-title {
    font-size: 1.5rem;
    font-weight: 700;
    line-height: 2rem;
    display: flex;
    justify-content: space-between;
  }
}

@media (max-width: 479px) {
  /*
  .wrapper {
    padding-left: 0;
    padding-right: 0;
  }
  */
}

@media (min-width: 576px) {
  .box {
    padding: 24px 32px;
  }
}
</style>