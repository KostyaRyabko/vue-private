export default {
  path: '/welcome/:token',
  name: 'welcome',
  component: () => import('~/views/welcome')
}