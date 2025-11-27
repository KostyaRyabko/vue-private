<template>
  <div class="object-list">
    <div class="object-list__buttons">
      <template v-for="(item, index) in objects" :key="index">
        <prime-button class="btn-object primary-alt small" @click.prevent="navigateToObject(item)">
          <img src="/assets/images/heroicons/outline/arrow-link.svg" width="16" />
          <span class="text-truncate">{{ item.name }}</span>
        </prime-button>
      </template>
    </div>

    <a
      v-if="rest"
      href="#"
      class="btn-more"
      :class="{'is-open': isOpen}"
      @click.prevent="isOpen = !isOpen"
    >
      <span>+ {{ rest }}</span>
      <img src="/assets/images/heroicons/solid/arrow-filled.svg" />
    </a>
  </div>
</template>

<script setup>
  import { ref, computed } from 'vue'
  import PrimeButton from 'primevue/button'

  const props = defineProps({
    items: {
      type: [Array, Object],
      default: []
    }
  })

  //
  // Data
  //
  const isOpen = ref(false)

  //
  // Computed
  //
  const objects = computed(() => {
    const items = Object.values(props.items)
    return isOpen.value ? items : [items[0]]
  })

  const rest = computed(() => {
    const items = Object.values(props.items)
    return items.length > 0 ? items.length - 1 : 0
  })

  //
  // Methods
  //
  function navigateToObject(object = {}) {
    const lang = location.pathname.replace(/(\/en|\/pl|\/ru)?\/.*/, '$1')
    window.location.href = `${lang}/objects/${object.id}`
  }
</script>

<style lang="scss" scoped>
.object-list {
  display: flex;
  align-items: flex-start;
  gap: 4px;

  .btn-object {
    justify-content: flex-start;
    width: 128px;
    padding: 0 16px;

    &:not(:first-child) {
      margin-top: 4px;
    }
  }

  .btn-more {
    color: #BDBDBD;
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 0 4px;
    width: 56px;
    height: 32px;

    img {
      scale: -1;
      margin-top: 2px;
    }

    &.is-open {
      span {
        visibility: hidden;
      }
      img {
        scale: 1;
      }
    }
  }
}
</style>
