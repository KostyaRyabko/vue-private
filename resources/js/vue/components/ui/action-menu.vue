<template>
  <div class="action-menu">
    <a href="#" @click.prevent="toggleActionMenu">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M12 6.75C11.5858 6.75 11.25 6.41421 11.25 6C11.25 5.58579 11.5858 5.25 12 5.25C12.4142 5.25 12.75 5.58579 12.75 6C12.75 6.41421 12.4142 6.75 12 6.75Z" fill="#4A6671"/>
        <path d="M12 12.75C11.5858 12.75 11.25 12.4142 11.25 12C11.25 11.5858 11.5858 11.25 12 11.25C12.4142 11.25 12.75 11.5858 12.75 12C12.75 12.4142 12.4142 12.75 12 12.75Z" fill="#4A6671"/>
        <path d="M12 18.75C11.5858 18.75 11.25 18.4142 11.25 18C11.25 17.5858 11.5858 17.25 12 17.25C12.4142 17.25 12.75 17.5858 12.75 18C12.75 18.4142 12.4142 18.75 12 18.75Z" fill="#4A6671"/>
        <path d="M12 6.75C11.5858 6.75 11.25 6.41421 11.25 6C11.25 5.58579 11.5858 5.25 12 5.25C12.4142 5.25 12.75 5.58579 12.75 6C12.75 6.41421 12.4142 6.75 12 6.75Z" stroke="#4A6671" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M12 12.75C11.5858 12.75 11.25 12.4142 11.25 12C11.25 11.5858 11.5858 11.25 12 11.25C12.4142 11.25 12.75 11.5858 12.75 12C12.75 12.4142 12.4142 12.75 12 12.75Z" stroke="#4A6671" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M12 18.75C11.5858 18.75 11.25 18.4142 11.25 18C11.25 17.5858 11.5858 17.25 12 17.25C12.4142 17.25 12.75 17.5858 12.75 18C12.75 18.4142 12.4142 18.75 12 18.75Z" stroke="#4A6671" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </a>
    <prime-menu ref="actionMenuRef" :model="items" :popup="true" :autoOptionFocus="false">
      <template #item="{item}">
        <router-link v-if="item.route" v-slot="{ href, navigate }" :to="item.route" custom>
          <a :href="href" @click="navigate">
            <img :src="item.icon" width="24" />
            <span>{{ item.label }}</span>
          </a>
        </router-link>
        <a v-else :href="item.url" :target="item.target">
          <img :src="item.icon" width="24" />
          <span>{{ item.label }}</span>
        </a>
      </template>
    </prime-menu>
  </div>
</template>

<script setup>
  import { ref } from 'vue'
  import PrimeMenu from 'primevue/menu';

  const props = defineProps({
    items: {
      type: Array,
      default: []
    }
  })

  const actionMenuRef = ref(null)
  const toggleActionMenu = (e) => actionMenuRef.value.toggle(e)
</script>
