export const todoTemplate = (item) => {
  return `
    <div class="todo-item mt-3 d-flex justify-content-between">
      <div>
        <p class="mb-0">${item.header}</p>
        <small class="text-secondary">${item.type.name}, ${item.task_date_start}</small>
      </div>
      <img src="/assets/images/pencil_icon.svg" style="cursor: pointer" class="todo-edit mr-4 heroicon" alt="edit" data-todo-id="${item.id}">
    </div>
  `;
}

export const todoListTemplate = (data) => {
  let html = '';

  data.forEach(item => {
    html += todoTemplate(item);
  });

  return html;
}
