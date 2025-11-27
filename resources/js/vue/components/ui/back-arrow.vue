<template>
  <div class="back-arrow mb-3">
    <div class="wrapper">
      <router-link :to="link" class="arrow-link">
        <img
          src="/assets/images/heroicons/outline/arrow-left.svg"
          class="heroicon mr-3"
          :alt="text"
        >
        <span>{{ text }}</span>
      </router-link>
    </div>
  </div>
</template>

<script>
export default {
  name: 'BackArrow',

  props: {
    link: {
      type: String,
      required: true,
    },
    text: {
      type: String,
      required: true,
    },
  },
};
</script>
