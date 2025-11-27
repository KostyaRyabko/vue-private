import { exists } from '../helpers';

if (exists(document.querySelectorAll('.table.mobile'))) {
  const tableHandler = (table) => {
    const classHandler = (table) => {
      const breakpoint = Number(table.dataset.mobileBreakpoint || 768);
      window.innerWidth < breakpoint
        ? table.classList.add('mobile-view')
        : table.classList.remove('mobile-view');
    };
    window.addEventListener('resize', () => {
      classHandler(table);
    });
    classHandler(table);
  };

  const tables = document.querySelectorAll('.table.mobile');
  tables.forEach((table) => {
    tableHandler(table);
  });
}
