import { ref } from 'vue'

export default function usePaging() {
  const pages = ref({
    current:  1,
    last:     0,
    total:    0,
    per_page: 10,
  })

  return pages
}
