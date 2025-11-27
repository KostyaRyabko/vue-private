export default {
  path: '/order/:id(\\d+)?',
  name: 'order',
  component: () => import('~/views/crm/order'),
}