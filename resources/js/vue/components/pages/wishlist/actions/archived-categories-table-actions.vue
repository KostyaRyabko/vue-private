<template>
  <div>
  <v-popper
    :hover="true"
    placement="top"
    :content="$t('wishlist.actions_restore')"
  >
    <a
      href="#"
      v-on:click="restoreAction"
    >
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M20.25 7.5L19.6246 18.1321C19.5546 19.3214 18.5698 20.25 17.3785 20.25H6.62154C5.43022 20.25 4.44538 19.3214 4.37542 18.1321L3.75 7.5M11.999 17.2499V10.4999M11.999 10.4999L14.999 13.4999M11.999 10.4999L8.99902 13.4999M3.375 7.5H20.625C21.2463 7.5 21.75 6.99632 21.75 6.375V4.875C21.75 4.25368 21.2463 3.75 20.625 3.75H3.375C2.75368 3.75 2.25 4.25368 2.25 4.875V6.375C2.25 6.99632 2.75368 7.5 3.375 7.5Z" stroke="#4A6671" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </a>
  </v-popper>

  <ConfirmPopup
    v-model="showConfirmModal"
    :header-text="$t('wishlist.actions_restore')"
    :body-text="restoreBodyText"
    @ok="unArchiveCategory"
    :okButtonText="$t('wishlist.restore_button')"
  />
  </div>
</template>

<script>
import axios        from "@js/common/axios";
import toast        from "@js/components/toast";
import i18n         from "@js/lang/i18n-vue";

import ConfirmPopup from "~/components/common/elements/ConfirmPopup.vue";

export default {
  name: 'ArchivedCategoryTableActions',

  components: {
    ConfirmPopup,
  },

  props: {
    category: {
      type: Object,
      required: true,
    },
    updateAction: {
      type: Function,
      required: false,
      default: () => {},
    },
  },

  data() {
    return {
      showConfirmModal: false,
    }
  },

  computed: {
    restoreBodyText() {
      return i18n.global.t('wishlist.popup_restore', { ListName: this.category.name });
    }
  },

  methods: {
    restoreAction() {
      this.showConfirmModal = true;
    },

    unArchiveCategory() {
      axios.post(
        '/ajax/wishlist-category/archive',
        {
          id: this.category.id,
        }
      ).then((res) => {
        this.showConfirmModal = false;
        if (res.data?.success) {
          toast(
            i18n.global.t('wishlist.favorite_list_was_successfully_restored', { ListName: this.category.name }),
            'success',
            { duration: 2000 }
          );
          this.updateAction();
        } else {
          let errorText = 'Error';
          toast(errorText, 'critic', { duration: 2000 });
        }
      });
    },
  },
};
</script>
