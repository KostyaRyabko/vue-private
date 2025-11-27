export default {
  path: '/profile/:id(\\d+)?',
  name: 'profile',
  component: () => import('~/views/profile'),
}