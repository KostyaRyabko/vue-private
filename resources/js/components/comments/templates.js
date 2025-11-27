import moment from "moment";

export const commentsListTemplate = (data, text) => {
  let html = '';
  data.forEach((item) => {
    html += `${commentTemplate(item, text)}`;
  });

  return html;
};

export const commentTemplate = (item, text) => {
  const names = item.user_name.split(' ');
  const firstInitials = names[0][0] + names[0][1];
  const secondInitials = typeof names[1] != 'undefined' ?   names[1][0] + names[1][1]+ '.' : '';
  const initials = firstInitials +'. ' +  secondInitials;

  let commentTextHtml = '';

  const commentCropLength = 45;

  if (item.comment && item.comment.length > commentCropLength) {
    commentTextHtml = `
      <p class="mb-0 comment-text">
        <span class="cropped editor-trigger text-break">${ item.comment.slice(0, commentCropLength) }...</span>
        <span
            class="full editor text-break"
            data-length="${item.comment.length}"
            data-type="text"
            data-id='${item.id}'
            style="display: none">${ item.comment }</span>
      </p>
      <div class="mt-2">
        <small><strong><span class="show-more comment-toggle">${ text?.show_more ?? 'Visa mer' }</span></strong></small>
      </div>
    `
  } else {
    commentTextHtml = `
      <p class="mb-0 editor" data-type="text" data-length="${item.comment?.length ?? 0}" data-id='${item.id}'>
        ${item.comment || '-'}
      </p>
    `;
  }

  return `
    <div class="comment-card">
      <div class="mb-2 d-flex justify-content-between align-items-center">
        <div>
          <small><strong>${ text?.added ?? 'Added' }:</strong> ${ initials } ${ moment(item.updated_at).format('YYYY-MM-DD') }</small>
        </div>
        <img class="delete-comment" src="/assets/images/delete_icon.svg" data-comment-id="${item.id}">
      </div>
      ${ commentTextHtml }
    </div>
  `
};
