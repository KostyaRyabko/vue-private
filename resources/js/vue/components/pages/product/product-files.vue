<template>
  <div class="mt-5">
    <h2 class='title-mobile'>{{ $t('product.files') }}</h2>

    <div class="files">
      <div class="files-item" v-for="(item, index) in store.product.files" :key="index">
        <div class="files-item__name">{{ item.name }}</div>
        <a class="files-item__download" :href="getDownloadLink(item)" target="blank">
          <img src="/assets/images/heroicons/outline/arrow-down-tray.svg" class="heroicon" alt="">
          <span class="d-none d-md-inline-block">{{ $t('product.download') }}</span>
        </a>
      </div>
    </div>
  </div>
</template>

<script setup>
  import useProductStore from '~/store/product'
  const store = useProductStore()

  function getDownloadLink(file = {}) {
    return `${location.origin}/download/${file.token}`
  }
</script>

<style lang="scss" scoped>
.files {
  &-item {
    border-bottom: 1px solid rgba(76, 102, 113, 0.15);
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;

    &__download {
      font-size: 0.875rem;
      display: flex;
      align-items: center;
      gap: 4px;
    }
  }
}
</style>
