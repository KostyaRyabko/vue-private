import { createRouter, createWebHistory, createWebHashHistory  } from 'vue-router'

import wishlistCategories from '~/views/wishlist/categories.vue';
import wishlistDetails    from '~/views/wishlist/category-details.vue';
import wishlistArchived   from '~/views/wishlist/archived-categories.vue';
import wishlistCreate     from '~/views/wishlist/create.vue';
import wishlistSettings   from '~/views/wishlist/setting.vue';
import wishlistShared     from '~/views/wishlist/shared-categories.vue';
import wishlistCart       from '~/views/wishlist/cart.vue';

const base = window.location.pathname.match(/.*\/(\w\w)\//)?.at(1) || '';
const origin = window.location.origin;
const langListElements = document.querySelectorAll('.dropdown-languages-list a');

const router = createRouter({
  //history: createWebHashHistory('wishlist'), // routes with Hash tag #
  history: createWebHistory(base), // routes by location
  routes: [
    {
      path: '/wishlist',
      name: 'wishlist',
      component: wishlistCategories
    },
    {
      path: '/wishlist/:id',
      name: 'wishlistDetails',
      component: wishlistDetails
    },
    {
      path: '/wishlist/:id/cart',
      name: 'wishlistCart',
      component: wishlistCart
    },
    {
      path: '/wishlist/archived',
      name: 'wishlistArchived',
      component: wishlistArchived
    },
    {
      path: '/wishlist/create',
      name: 'wishlistCreate',
      component: wishlistCreate
    },
    {
      path: '/wishlist/setting/:id',
      name: 'wishlistSetting',
      component: wishlistSettings
    },
    {
      path: '/wishlist/shared',
      name: 'wishlistShared',
      component: wishlistShared
    },
    {
      path: '/:pathMatch(.*)*',
      name: 'page-not-found',
      component: wishlistCategories
    }
  ]
});

router.beforeEach((to, from, next) => {
  Array.from(langListElements).forEach(el => {
    const res = el.href.match(/.*\/(\w\w)\//);
    const lang = res ? `/${res[1]}` : '';
    const restPath = to.href.replace(/.*(\/wishlist.*)/, '$1');

    el.href = origin + lang + restPath;
  })
  next();
})

export default router;
