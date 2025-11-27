<template>
  <div class="not-found">
    <img src="/assets/images/match-not-found.png" alt="" />
    <span class="not-found__message">
      <slot>
        {{ $t('economy.not_found') }}
      </slot>
    </span>
  </div>
</template>

<style lang="scss" scoped>
.not-found {
  display: grid;
  justify-content: center;

  img {
    margin: auto;
  }

  &__message {
    font-size: 1.5rem;
    font-weight: 700;
    color: #CEDADE;
    text-align: center;
    margin-top: 24px;
  }
}
</style>