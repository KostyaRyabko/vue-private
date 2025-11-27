<template>
  <page-wrapper :backTo="{name: 'contacts'}" :tabs="tabs" @select-tab="setActiveTab">
    <template #back v-if="isBackBtnVisible">
      Contacts
    </template>

    <template #tabs="{tabName}">
      {{ tabName }}
    </template>

    <keep-alive>
      <component :is="tabs?.selected" />
    </keep-alive>

    <!---
    ----- Spinner section
    ---->
    <teleport to="body">
      <spinner v-model="$isLoading.value" />
    </teleport>
  </page-wrapper>
</template>

<script>
// @@@ @js@

// @@@ Tabs
const tabList = [
  {
    key: 'info',
    label: i18n.global.t('profile.user_info'),
    referrer: {
      menu:     ['seller', 'admin', 'customer'], // tab is available for listed roles
      contacts: ['seller', 'admin', 'customer'], // tab is available for listed roles
    }
  },
  {
    key: 'password',
    label: i18n.global.t('profile.password'),
    referrer: {
      menu:     ['admin', 'customer'],
      contacts: [],
    }
  },
  {
    key: 'sizes',
    label: i18n.global.t('sizes.sizes'),
    referrer: {
      menu:     ['admin', 'customer'],
      contacts: ['seller', 'admin', 'customer'],
    }
  },
  {
    key: 'company',
    label: i18n.global.t('profile.my_company'),
    referrer: {
      menu:     ['seller', 'admin', 'customer'],
      contacts: [],
    }
  },
]

const TABS = {
  list: {
    // info: 'User Info',
    // password: 'Password',
    // sizes: 'Sizes',
    // company: 'My Company',
  },
  selected: 'info'
}

// @@@ Imports
import { reactive, defineAsyncComponent } from 'vue'
import { useRouter, useRoute }  from 'vue-router'
import PageWrapper              from '~/components/pages/page-base'
import useTabs                  from '~/composable/useTabs'
import useProfileStore          from '~/store/profile'
import i18n                     from '@js/lang/i18n-vue'

export default {
  name: 'Profile',

  // @@@ Components registration
  components: {
    PageWrapper,
    Info:     defineAsyncComponent(() => import('./info')),
    Password: defineAsyncComponent(() => import('./password')),
    Sizes:    defineAsyncComponent(() => import('./sizes')),
    Company:  defineAsyncComponent(() => import('./company')),
  },

  // @@@ Setup
  setup: async () => {
    const route = useRoute()
    const storeProfile = useProfileStore()
    
    const id = route.params?.id
    const origin = !!id ? 'contacts' : 'menu'

    storeProfile.routeParams = route.params

    try {
      const data = await storeProfile.getUserInfo(id)

      if (window.location.hash) {
        TABS.selected = (route.hash || window.location.hash).replace('#', '')
      }

      TABS.list = tabList.reduce((acc, el) => {
        return el.referrer[origin]?.includes(storeProfile.role)
          ? { ...acc, [el.key]: el.label }
          : { ...acc }
      }, {})

      return {
        ...useTabs(TABS),
        storeProfile,
      }
    }
    catch(err) {
      cot.toastError(
        i18n.global.t('notifications.failed.something_went_wrong')
      )
      console.log(err)
    }
  },

  // @@@ computed
  computed: {
    isBackBtnVisible() {
      // return this.storeProfile.origin === 'contacts'
      return !!this.$route.params?.id
    }
  },

  // @@@ @methods@
  methods: {
    // ---------------------------------------------------------------------------------------------
    // [ Get user info ] @@@ getUserInfo
    // ---------------------------------------------------------------------------------------------
    async getUserInfo(id) {
      try {
        const id = this.$route.params?.id
        const data = await this.storeProfile.getUserInfo(id)
      }
      catch(err) {
        console.log(err)
        cot.toastError(err)
      }
    },
  }
}
</script>
