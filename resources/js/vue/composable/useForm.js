import { ref }  from 'vue'
import { lang } from '~/utils'
import i18n     from '@js/lang/i18n-vue'

const $t = i18n.global.t

export default function useForm(ctx) {
  const errors = ref({})

  // Use actions: [createSite, updateSite, duplicateSite] for site form
  // Use actions: [saveContact, updateContact] for contact form
  async function submit(action = '') {
    try {
      errors.value = {}
      return await ctx[action]?.call()
    }
    catch(err) {
      if (err.data?.errors) {
        errors.value = err.data?.errors
      }
      else {
        if (err.data?.message.indexOf('existerar hos samma kund') >= 0) {
          errors.value.name = [$t('customer.objects.already_exist')]
        }
        else {
          console.log(err)
          cot.toastError(
            i18n.global.t('notifications.failed.something_went_wrong')
          )
        }
      }
      throw err
    }
  }

  function getErrorMessage(fieldName = '') {
    return errors.value[fieldName]?.at(-1) || '' // get last error in array
  }

  return {
    errors,
    submit,
    getErrorMessage,
  }
}