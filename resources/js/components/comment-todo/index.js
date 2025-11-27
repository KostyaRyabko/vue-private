import {
  todoListTemplate
} from "./templates";
import toast from "../toast";
import axios from "axios";
import TodoForm from "../todo-form";
import Comments from "../comments";
import LoaderTemplate from "../common/loader-template";

/**
 * @param {string|object} el - component selector or DOM
 * @param {{
 *  csrf: string,
 *  [entity]: {
 *    type: string,
 *    id: (int|string)
 *  },
 *  [text]: {
 *    commentAdded: string,
 *    todoCreated: string,
 *    todoUpdated: string,
 *  },
 *  currentUser: {
 *    id: (int|string)
 *  },
 * }} settings
 * @constructor
 */
export default function (el, settings = {}) {
  const $el = jQuery(el);
  if (!$el.length) return false;

  const $todoList = $el.find('.todo-list');
  const $createTodoForm = $el.find('.create-todo-form');
  const $updateTodoForm = $el.find('.update-todo-form');
  const $comments = $el.find('.comments');

  const init = () => {
    $el.find('.form-add-comment').on('submit', handlers.formAddCommentOnSend);
    $el.find('[data-tab]').on('click', handlers.tabOnClick);

    const commonTodoFormSettings = {
      csrf: settings.csrf,
      text: {
        todoCreated: settings.text?.todoCreated,
        todoUpdated: settings.text?.todoUpdated,
      },
    }

    this._createTodoForm = new TodoForm($createTodoForm, {
      ...commonTodoFormSettings,
      onSubmit: handlers.createTodoFormOnSubmitted,
    });

    this._updateTodoForm = new TodoForm($updateTodoForm, {
      ...commonTodoFormSettings,
      onCancel: handlers.updateTodoFormOnCancel,
      showCancelBtn: true,
      onSubmit: handlers.updateFormOnSubmitted,
    });

    this._comments = new Comments($comments);

    if (settings.entity) {
      this.setEntity(settings.entity);
    }
  }

  /**
   * @param {{ type: string, id: (int|string) }} entity
   */
  this.setEntity = (entity) => {
    this._entity = entity;
    this._startegy = strategies[entity.type];

    $el.find('[data-tab-panel]').each((i, item) => {
      hideTab(item.dataset.tabPanel);
    });

    showTab('todo-list');

    this._createTodoForm.setEntity(entity);
    this._createTodoForm.reset();

    this._updateTodoForm.setEntity(entity);
    this._updateTodoForm.reset();

    this._comments.setEntity(entity);

    this.loadTodo();
  }

  this.loadTodo = () => {
    $todoList.html(LoaderTemplate());

    this._startegy.getTodo()
      .then(({ data }) => {
        this._todoListData = data.data;

        $todoList.html(todoListTemplate(this._todoListData));
        $todoList.find('.todo-edit').on('click', handlers.todoEditOnClick);
      })
      .catch((error) => {
        if (error.response?.data?.message) {
          toast(error.response.data.message, 'critic', {duration: 2000});
        }

        $todoList.html('');
      });
  };

  const handlers = {
    tabOnClick: (e) => {
      e.preventDefault();

      if (e.target.classList.contains('active')) {
        hideTab(e.target.dataset.tab);
      } else {
        showTab(e.target.dataset.tab);
      }
    },

    createTodoFormOnSubmitted: () => {
      if (this._entity) {
        this.loadTodo();
      }
    },

    updateFormOnSubmitted: () => {
      if (this._entity) {
        this.loadTodo();
        showTab('todo-list')
      }
    },

    todoEditOnClick: (e) => {
      this._updateTodoForm.loadDataById(e.target.dataset.todoId);
      showTab('todo-update-form');
    },

    updateTodoFormOnCancel: () => {
      showTab('todo-list');
    }
  }

  const strategies = {
    company: {
      getTodo: async () => axios.get(`/crm/company-todos/${this._entity.id}`),
    },

    contact: {
      getTodo: async () => axios.get(`/crm/contact/${this._entity.id}/todo`),
    }
  }

  const showTab = (name) => {
    const $tab = $el.find(`[data-tab=${name}]`);
    const $tabPanel = $el.find(`[data-tab-panel=${name}]`);
    let $tabsWrapper = $tab?.closest('.tabs-wrapper');

    if (!$tabsWrapper.length) {
      $tabsWrapper = $tabPanel?.closest('.tabs-wrapper');
    }

    $tabsWrapper.find('[data-tab]').removeClass('active');
    $tabsWrapper.find('[data-tab-panel]').removeClass('active show');

    $tab.trigger('show.tab');
    $tab.addClass('active');
    $tabPanel.addClass('active show');
    $tab.trigger('activated.tab');
  };

  const hideTab = (name) => {
    const $tab = $el.find(`[data-tab=${name}]`);
    const $tabPanel = $el.find(`[data-tab-panel=${name}]`);

    $tab?.trigger('hide.tab');
    $tab?.removeClass('active');
    $tabPanel?.removeClass('active show');
    $tab?.trigger('hidden.tab');
  };

  init();
}
