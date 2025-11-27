import toast from "../toast";
import {commentsListTemplate} from "./templates";
import axios from "axios";
import LoaderTemplate from "../common/loader-template";

/**
 *
 * @param {string|object} el - wrapper selector
 * @param {{}} settings
 */
export default function (el, settings = {}) {
  const $el = jQuery(el);
  const $commentsList = $el.find('.comments-list');

  const init = () => {
    $el.find('.form-add-comment').on('submit', handlers.formAddCommentOnSend).addClass('disabled');

    this._meta = $el.find('.form-add-comment')?.data('meta');
  }

  const handlers = {
    formAddCommentOnSend: (e) => {
      e.preventDefault();

      if (!e.target.classList.contains('disabled')) {
        e.target.classList.add('disabled');

        this._startegy.addComment(e.target.querySelector('[name=comment]')?.value)
          .then(() => {
            e.target.reset();
            if (settings.text?.commentAdded) {
              toast(settings.text.commentAdded, 'success', {duration: 2000});
            }
            this.loadComments();
          })
          .catch((error) => {
            if (error.response?.data.message) {
              toast(error.response.data?.message, 'critic', {duration: 2000});
            }
          })
          .finally(() => {
            e.target.classList.remove('disabled');
          })
      }
    },

    commentDeleteOnClick: (e) => {
      $commentsList.html(LoaderTemplate());
      this._startegy.deleteComment(e.target.dataset.commentId)
        .catch((error) => {
          if (error.response?.data.message) {
            toast(error.response.data.message, 'critic', {duration: 2000});
          }
        })
        .finally(() => {
          this.loadComments();
        })
    },

    commentToggleOnClick: (e) => {
      const comment = e.target.closest('.comment-card').querySelector('.comment-text');

      if (!comment) return;

      const cropped = comment.querySelector('.cropped');
      const full = comment.querySelector('.full');

      if (!comment.classList.contains('expanded')) {
        cropped.style.display = 'none';
        full.style.display = 'inline';
        e.target.innerHTML = this._meta?.text.hide_more ?? 'Dölj';

        comment.classList.add('expanded');
      } else {
        cropped.style.display = 'inline';
        full.style.display = 'none';
        e.target.innerHTML = this._meta?.text.show_more ?? 'Visa mer';

        comment.classList.remove('expanded');
      }
    },

    commentEditSubmit: (opts, value) => {
      const commentId = opts.activator[0]?.dataset.id;
      if (commentId === '' || commentId === undefined || commentId === null) return;

      this._startegy.liveCommentEdit({commentId, comment: value});

      return value;
    },

    commentEditorTriggerOnClick: (e) => {
      const commentText = e.target.closest('.comment-card');
      commentText.querySelector('.cropped').style.display = 'none';

      jQuery(commentText).find('.full.editor').show().trigger('click');
    }
  }

  const strategies = {
    company: {
      getComments: async () => {
        const { data } = await axios.get(`/crm/company-comments/${this._entity.id}`);
        return data;
      },
      addComment: async (comment) => {
        $('.form-add-comment .form-input-new').removeClass('has-error')
        if (!comment) {
          $('.form-add-comment .form-input-new').addClass('has-error');
        }
        return axios.post('/crm/add-new-comment', {
          company_id: this._entity.id,
          entity: 'company',
          _token: settings.csrf,
          comment
        });
      },
      deleteComment: async (id) => {
        return axios.post('/crm/remove-comment', {
          comment_id: id,
          company_id: this._entity.id,
        });
      },
      liveCommentEdit: async ({commentId, comment}) => {
        return axios.post('/crm/edit-comment', {
          company_id: this._entity.id,
          comment_id: commentId,
          comment,
        });
      },
    },

    contact: {
      getComments: async () => {
        return axios.get('/crm/last-contact-comment', {
          params: {
            contact_id: this._entity.id
          }
        });
      },
      addComment: async (comment) => {
        return axios.post('/crm/add-new-comment', {
          contact_id: this._entity.id,
          entity: 'contact',
          _token: settings.csrf,
          comment
        });
      },
      deleteComment: async (id) => {
        return axios.post('/crm/remove-comment', {
          comment_id: id,
          contact_id: this._entity.id,
        });
      },
      liveCommentEdit: async ({commentId, comment}) => {
        return axios.post('/crm/live-edit-comment', {
          item: JSON.stringify({contact_id: this._entity.id, comment_id: commentId}),
          value: comment
        });
      },
    }
  }

  /**
   * @param {{ type: string, id: (int|string) }} entity
   */
  this.setEntity = (entity) => {
    this._entity = entity;
    this._startegy = strategies[entity.type];

    if (!this._startegy) {
      $el.find('.form-add-comment').addClass('disabled');
    } else {
      $el.find('.form-add-comment').removeClass('disabled');
    }

    this.loadComments();
  }

  this.loadComments = () => {
    if (this._startegy) {
      $commentsList.html(LoaderTemplate());

      this._startegy.getComments()
        .then(({data}) => {
          if (data.length === 0) {
            $commentsList.html('');
          } else {
            $commentsList.html(commentsListTemplate(data, this._meta?.text));

            $commentsList.find('.delete-comment').click(handlers.commentDeleteOnClick);
            $commentsList.find('.comment-toggle').click(handlers.commentToggleOnClick);
            $commentsList.find('.editor-trigger').click(handlers.commentEditorTriggerOnClick);
            $commentsList.find('.editor').jinplace({
              submitFunction: handlers.commentEditSubmit,
            }).on('jinplace:done', () => {
              this.loadComments();
            });
          }
        })
        .catch((error) => {
          if (error.response?.data?.message) {
            toast(error.response.data.message, 'critic', {duration: 2000});
          }

          $commentsList.html('');
        });
    } else {
      $commentsList.html('');
    }
  };

  init();
}
