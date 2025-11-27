<template>
  <button
    class="cot-button border-btn scroll-to-top"
    v-show="isButtonVisible"
    @click="scrollToTop">
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
      <path d="M3.75 13.125L10 6.875L16.25 13.125" stroke="white" stroke-width="1.5" stroke-linecap="round"
            stroke-linejoin="round" />
    </svg>
  </button>
</template>

<script>
import { debounce }      from "lodash";
export default {
  name: 'ScrollToTop',
  data() {
    return {
      isButtonVisible: false
    };
  },
  methods: {
    checkScroll() {
      this.isButtonVisible = window.scrollY > 100;
    },
    scrollToTop() {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }
  },
  mounted() {
    this.debouncedCheckScroll = debounce(this.checkScroll, 200);
    window.addEventListener('scroll', this.debouncedCheckScroll);
  },
  beforeDestroy() {
    window.removeEventListener('scroll', this.debouncedCheckScroll);
  }
};
</script>
