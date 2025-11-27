export const lang = location.pathname.replace(/(\/en|\/pl|\/ru)?\/?.*/, '$1')

export function breakpoint() {
  const w = window.innerWidth
  return {
    xsm: w  < 576,
    sm:  w >= 576,
    md:  w >= 768,
    lg:  w >= 992,
    xl:  w >= 1200,
    xxl: w >= 1400,
  }
}

export function delay(time = 1000) {
  return new Promise(resolve => setTimeout(resolve, time))
}

export function formatPrice(value = 0) {
  return value.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, " ")
}

export default {
  lang,
  breakpoint,
  delay,
  formatPrice,
}