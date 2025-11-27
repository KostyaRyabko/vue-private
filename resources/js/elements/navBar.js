// адаптация зависиь от выбранного языка
(function() {
  const getBreakpoint = () => {
    let breakpoint = null
    switch($('html').attr('lang')) {
      case 'en':
        breakpoint = 768
        break;
      case 'sv':
        breakpoint = 793
        break;
      case 'pl':
        breakpoint = 1010
        break;
      case 'ru':
        breakpoint = 1085
        break;
    }
    return breakpoint;
  }

  const breakpoint = getBreakpoint()
  const navItems = document.getElementById('nav-items')

  const adaptive = () => {
    if (window.innerWidth < breakpoint) {
      navItems?.classList.add('justify-content-start');
    } else {
      navItems?.classList.remove('justify-content-start')
    }
  }

  adaptive()

  window.addEventListener('resize', () => {
    adaptive()
  })
}())
