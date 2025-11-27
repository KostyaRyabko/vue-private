import { watchEffect } from 'vue';
// import { createI18n } from 'vue-i18n';
import { createI18n } from 'vue-i18n/dist/vue-i18n.esm-bundler.js';
import config from '~/config';

import sv from './_index.sv';
import en from './_index.en';
import pl from './_index.pl';
import ru from './_index.ru';

const i18n = createI18n({
  locale: document.documentElement?.lang ?? 'sv',
  messages: {
    sv,
    en,
    pl,
    ru,
  },
});

watchEffect(() => i18n.global.locale = config.LANG)

export default i18n;
