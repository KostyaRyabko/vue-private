$(function () {
  const tabs = $('.tabs');
  const firstLogin = $('#tab-change-password') ? $('#tab-change-password').data('first-login') : false;

  if (tabs.length) {
    tabs.each(function () {
      const tabsName = $(this).data('tabs');
      const storageName = `${tabsName}-tabs-active`;
      const activeFromStorage = window.localStorage.getItem(storageName);
      const active = firstLogin ? 2 : (activeFromStorage ? Number(activeFromStorage) : 1);
      $(this).tabslet({
        animation: true,
        active,
        container: `#${tabsName}`,
      });
      $(this).on('_after', function (e) {
        const index = e.target.dataset.tabIndex;
        window.localStorage.setItem(storageName, index);
      });
    });
  }
});
