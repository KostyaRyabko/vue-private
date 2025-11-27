export default {
  path: '/kategori/:name+',
  name: 'categories',
  component: () => import('~/views/categories'),
}