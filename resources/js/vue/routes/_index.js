import { createRouter, createWebHistory, createWebHashHistory  } from 'vue-router'
import { lang }                                                  from '~/utils'

import Archives       from './archives'
import Categories     from './categories'
import Contacts       from './contacts'
import Dashboard      from './dashboard'
import Economy        from './economy'
import ForgotPassword from './forgot-password'
import Login          from './login'
import ManageGroups   from './manage-groups'
import MovingTools    from './moving-tools'
import Order          from './order'
import Profile        from './profile'
import Sites          from './sites'
import Statistics     from './statistics'
import Welcome        from './welcome'
//------------------------------------
import TestUI         from './test-ui'
//------------------------------------

const langListElements = document.querySelectorAll('.dropdown-languages-list a');
const langListElementsUser = document.querySelectorAll('.dropdown-languages-list-user a');
const langListElementsMobile = document.querySelectorAll('.dropdown-languages-list-mobile a');

const router = createRouter({
  history: createWebHistory(lang), // routes by location
  routes: [
    Archives,
    Categories,
    Contacts,
    Dashboard,
    Economy,
    ForgotPassword,
    Login,
    ManageGroups,
    MovingTools,
    Order,
    Profile,
    Sites,
    Statistics,
    Welcome,
    // TestUI,
  ]
})

function setHREF(el, path) {
  const locale = el.dataset.locale === 'sv'
    ? ''
    : `/${el.dataset.locale}`

  el.href = `${location.origin}${locale}${path}`
}

router.beforeEach((to, from) => {
  langListElements.forEach(el => setHREF(el, to.fullPath))
  langListElementsUser.forEach(el => setHREF(el, to.fullPath))
  langListElementsMobile.forEach(el => setHREF(el, to.fullPath))
})
export default router;
