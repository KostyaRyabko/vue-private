<template>
  <div class="box auth-box">
    <div class="auth-logo">
      <img src="/assets/images/logo2.png" alt="">
    </div>

    <slot></slot>
  </div>
</template>

<script>
export default {
  name: 'AuthContainer',
}
</script>
