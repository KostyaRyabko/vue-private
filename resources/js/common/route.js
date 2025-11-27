import i18n from "../lang/i18n-vue";

export default function (route) {
  const locale = i18n.global.locale;

  return (locale !== 'sv' ? '/' + locale : '') + '/' + route;
};
