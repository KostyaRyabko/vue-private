$(function () {
  const sortedTables = $('.tablesorter');
  if (sortedTables.length) {
    sortedTables.each(function () {
      const tableEl = $(this);
      tableEl.tablesorter({
        theme: 'cot',
        textExtraction: (node) => $(node).attr('data-sort-value') || $(node).text(),
      });
    });
  }
});
