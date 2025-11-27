const mix = require('laravel-mix');
const path = require('path');

mix
  .js('resources/js/main.js', 'public/assets/js/main.dist.js')
  .js('resources/js/bankid.js', 'public/js')
  // Vue components
  .js('resources/js/vue/components/orders-assign/index.js', 'public/assets/js/components/orders-assign.js')
  .js('resources/js/vue/components/driver-orders/index.js', 'public/assets/js/components/driver-orders.js')
  .js('resources/js/vue/pages/wishlist.js', 'public/assets/js/pages/wishlist.js')
  .js('resources/js/vue/pages/product.js', 'public/assets/js/pages/product.js')
  .js('resources/js/vue/main.js', 'public/assets/js/vue-main.js')
  .vue({ version: 3 })

  .scripts(
    [
      'resources/js/vendors/jquery.min.js',
      'resources/js/vendors/jquery.maskedinput.min.js',
      'resources/js/vendors/ion.rangeSlider.min.js',
      'resources/js/vendors/jquery.matchHeight-min.js',
      'resources/js/vendors/stellarnav.js',
      // 'resources/js/vendors/lodash.js',
      'resources/js/vendors/fotorama.js',
      'resources/js/vendors/toastify.js',
      'resources/js/vendors/moment.min.js',
      'resources/js/vendors/flatpickr/flatpickr.min.js',
      'resources/js/vendors/jquery.tabslet.min.js',
      'resources/js/vendors/select2/select2.js',
      'resources/js/vendors/select2/en.min.js',
      'resources/js/vendors/select2/sv.min.js',
      'resources/js/vendors/tablesorter/jquery.tablesorter.min.js',
      'node_modules/timepicker/jquery.timepicker.min.js',
      'resources/js/vendors/bootstrap/util.js',
      'resources/js/vendors/bootstrap/tab.js',
    ],
    'public/assets/js/vendors.js',
  )
  .sass('resources/scss/main.scss', 'public/assets/css/main.dist.css')
  .sass('resources/scss/pdf.scss', 'public/assets/css/pdf.css')
  // Sign
  .sass('resources/scss/sign.scss', 'public/assets/css/sign.css')
  .js('resources/js/sign.js', 'public/assets/js/sign.js')
  // End Sign
  .disableSuccessNotifications()
  .options({
    processCssUrls: false,
    autoprefixer: { remove: false },
    terser: {
      extractComments: false,
    },
    hmrOptions: {
      host: 'cot-portal.test',
    }
  })
  .webpackConfig({
    resolve: {
      alias: {
        '@root':    path.resolve(__dirname),
        '@js':      path.resolve(__dirname, './resources/js/'),
        '~':        path.resolve(__dirname, './resources/js/vue/'),
        '~@ui':     path.resolve(__dirname, './resources/js/vue/components/ui'),
        '~@modals': path.resolve(__dirname, './resources/js/vue/components/ui/modals'),
        '~@pages':  path.resolve(__dirname, './resources/js/vue/components/pages'),
      },
      mainFiles: ['index', '_index'],
      extensions: ['*', '.js', '.vue', '.json'],
    }
  })
  .version();

if (!mix.inProduction()) {
  mix.sourceMaps().webpackConfig({ devtool: 'inline-source-map' });
}
