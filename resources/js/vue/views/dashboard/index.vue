<template>
  <page-wrapper>
    <page-title v-if="response.name">
      <span>{{ $t('crm.welcome') }} {{ response.name }}!</span>
    </page-title>

    <div v-if="response.blockedText" class="inline-notification critical">
      {{ response.blockedText }}
    </div>

    <div
      class="inline-notification"
      v-for="msg in response.shopMessages"
      :key="msg.id"
      :style="getNotificationColor(msg)"
    >
      {{ msg.name }}
    </div>

    <div class="dashboard-block dashboard-pages">
      <a class="dashboard-item dashboard-pages__item" href="objects">
        <icon-sites class="dashboard-pages__item-icon" />
        <span>{{ $t('dashboard.sites') }}</span>
      </a>
      <!--
      <router-link :to="{name: 'sites'}" class="dashboard-item dashboard-pages__item" href="objects">
        <icon-sites class="dashboard-pages__item-icon" />
        <span>{{ $t('dashboard.sites') }}</span>
      </router-link>
      -->
      <a class="dashboard-item dashboard-pages__item" href="wishlist">
        <icon-favorite class="dashboard-pages__item-icon" />
        <span>{{ $t('dashboard.favorite_lists') }}</span>
      </a>
      <a class="dashboard-item dashboard-pages__item" href="kategori/kampanj-outlet-paket">
        <icon-campaigns class="dashboard-pages__item-icon" />
        <span>{{ $t('dashboard.campaigns') }}</span>
      </a>
      <!--
      <a class="dashboard-item dashboard-pages__item" href="#">
        <icon-new class="dashboard-pages__item-icon" />
        <span>New products</span>
      </a>
      -->
    </div>

    <page-block-title v-if="categories.length">{{ $t('dashboard.most_popular_categories') }}</page-block-title>

    <div class="dashboard-categories">
      <a
        class="dashboard-item dashboard-categories__item"
        v-for="(item, index) in response.categories"
        :key="item.id"
        :href="item.url"
        :style="getCategoryItemStyle(item)"
        :class="[`zoom-${categoryItemZoom}`]"
      >
        <div class="dashboard-categories__item-img" :style="getCategoryItemImageStyles(item)" />
        <div class="dashboard-categories__item-title">
          <span>{{ item.name }}</span>
          <img src="/assets/images/heroicons/outline/arrow-long-right.svg" width="24" />
        </div>
      </a>
    </div>

    <teleport to="body">
      <spinner v-model="$isLoading.value" />
    </teleport>
  </page-wrapper>
</template>

<script>
// https://stackoverflow.com/questions/24933430/img-src-svg-changing-the-styles-with-css

import { IconSites, IconFavorite, IconCampaigns, IconNew } from '~/components/ui/svg-icons'
import { PageWrapper, PageTitle, PageBlockTitle }           from '~/components/pages/page-base'

export default {
  name: 'Dashboard',

  components: {
    PageWrapper,
    PageTitle,
    PageBlockTitle,
    IconSites,
    IconFavorite,
    IconCampaigns,
    IconNew,
  },

  data: () => ({
    response: {},
    categories: [],
    categoryBgColor: '',
  }),

  async created() {
    try {
      const { data } = await this.$api.getDashboard()
      this.response = data
      this.categories = data.categories
    }
    catch(err) {
      console.log(err)
    }
  },

  computed: {
    categoryItemZoom() {
      return cot.config.DASHBOARD_CATEGORY_ITEM_ZOOM
    }
  },

  methods: {
    getNotificationColor(msg = {}) {
      return {
        background: `#${msg.color}`
      }
    },

    getCategoryItemStyle(item = {}) {
      return {
        'background': !item.image ? '#e5e6eb' : '#ffffff'
      }
    },

    getCategoryItemImageStyles(item = {}) {
      const image = item.image || '/assets/images/default-product-img.png'
      // const image = item.image || '/assets/images/Bilder-Kategorier-hemsidan_page-0001.jpg'

      const styles = {
        'background': `url(${image}) no-repeat center center`,
        'background-size': 'contain',
      }
      return styles
    }
  }
}
</script>

<style lang="scss" scoped>
$main-pale-green: #DFF8EB;
$main-grey:       #4A6671;

.ellipsis-block {
  display: -webkit-box;
  -webkit-box-orient: vertical;
  -webkit-line-clamp: 2;
  overflow: hidden;
}

.page-title {
  text-align: center;
  justify-content: center;
}

.dashboard {
  &-pages {
    display: flex;
    flex-wrap: wrap;
    gap: 24px;

    &:not(:first-child) {
      margin-top: 32px;

      @media (max-width: 575px) {
        margin-top: 24px;
      }
    }

    &__item {
      $item: &;

      font-size: 1.5rem;
      font-weight: 700;
      color: $main-grey;
      background: $main-pale-green;
      border-radius: 12px;
      flex: 1 1 160px;
      height: 176px;
      display: flex;
      flex-direction: column;
      gap: 20px;
      justify-content: center;
      align-items: center;

      #{$item}-icon {
        fill: $main-grey;
      }

      &:hover {
        color: $main-pale-green;
        background: $main-grey;

        #{$item}-icon {
          fill: $main-pale-green;
        }
      }
    }
  }

  &-categories {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    grid-template-rows: 1fr;
    gap: 24px;
    margin-top: 24px;

    &__item {
      $item: &;

      background: #F5F8FA;
      box-shadow: 0 -1px 16px #00000010;
      display: block;
      height: 256px;
      position: relative;
      overflow: hidden;

      &-img {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 196px;
        position: relative;

        &:hover {
          &:after {
            content: '';
            background: #00000010;
            display: block;
            position: absolute;
            inset: 0;
          }
        }
      }

      &.zoom {
        &-outside {
          transition: scale 0.25s;
          &:hover { scale: 1.08; }
        }

        &-inside {
          #{$item}-img {
            transition: scale 0.25s;
            &:hover { scale: 1.1; }
          }
        }
      }

      &-title {
        font-size: 1.25rem;
        font-weight: 700;
        background: $main-pale-green;
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
        min-height: 60px;
        position: absolute;
        left: 0;
        bottom: 0;
        padding: 12px 16px;

        span {
          @extend .ellipsis-block;
        }
      }
    }
  }
}

.page-block-title {
  margin-top: 32px;

  @media (max-width: 575px) {
    margin-top: 24px;
  }
}

@media (max-width: 1279px) {
  .dashboard-categories {
    grid-template-columns: repeat(3, 1fr);
  }
}

@media (max-width: 767px) {
  .dashboard-categories {
    grid-template-columns: repeat(auto-fit, minmax(256px, 1fr));

    &__item-title {
      span {
        display: block;
        white-space: nowrap;
        text-overflow: ellipsis;
        overflow: hidden;
      }

      img {
        display: none;
      }
    }
  }
}

@media (max-width: 575px) {
  .dashboard {
    &-categories {
      grid-template-columns: repeat(auto-fit, minmax(224px, 1fr));

      &__item {
        height: 224px;

        &-img {
          height: 164px;
        }
      }
    }
  }
}

@media (max-width: 480px) {
  .dashboard-block {
    gap: 16px;
  }
  .dashboard-pages__item {
    font-size: 1.125rem;
    line-height: 1.5rem;
    flex: 1 1 140px;
    height: 150px;

    &-icon {
      width: 40px;
      height: 40px;
    }
  }

  .dashboard-categories {
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 16px;

    &__item {
      height: 210px;

      &-img {
        height: 162px;
      }

      &-title {
        font-size: 1rem;
        min-height: 48px;
      }
    }
  }
}
</style>
