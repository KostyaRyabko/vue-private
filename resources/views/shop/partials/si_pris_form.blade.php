<div class="modal micromodal-slide" id="contact-with-company" aria-hidden="true">
  <div class="modal__overlay" tabindex="-1">
    <div class="modal__container top-fixed" role="dialog" aria-modal="true" aria-labelledby="contact-with-company-title">
      <header class="modal__header">
        <h2 class="modal__title" id="contact-with-company-title">
          {{__('product.un_auth_user.modal_title')}}
        </h2>
        <button class="modal__close_one" aria-label="Close modal" data-micromodal-close></button>
      </header>
      <main class="modal__content" id="contact-with-company-content">
        <p>
          {{__('product.un_auth_user.modal_content_text')}}
        </p>

        <form id="contact-with-company-form" action="{{ route(locale(). '.order-from-not-auth-user') }}">
          <label class="form-label" for="phone_number">
            {{ __('checkout.contact_phone') }}
            <span class="text-color-danger">*</span>
          </label>
          <input
            id="phone_number"
            class="form-input"
            name="phone_number"
            type="text"
            inputmode="tel"
            value="07"
            placeholder="{{__('product.un_auth_user.modal_num_input_placeholder')}}"
          >
          <input name="product_id" type="hidden">
          <input name="article_number" type="hidden">
        </form>
      </main>
      <footer class="modal__footer d-flex flex-md-row justify-content-between flex-column-reverse">
        <a
          href="{{ Route::has(locale(). '.sign.index') ? route(locale(). '.sign.index') : '#' }}"
          class="button d-flex mt-2 mt-md-0 header-controls-item d-inline-block justify-content-center align-items-center bankId-btn"
        >
          <span class="text-overflowed">{{ __('base.Become a client') }}</span>
          <svg class="ml-md-0 ml-1 size-svg-bank" width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M5.98742 9.1991L6.723 4.50554C6.4227 4.50554 5.91994 4.50554 5.91994 4.50554C5.55214 4.50554 5.06963 4.30646 4.91779 3.9218C4.86717 3.78683 4.76595 3.33806 5.38681 2.90278C5.60276 2.75094 5.7546 2.5856 5.77147 2.45063C5.80521 2.31567 5.77147 2.20094 5.67024 2.09971C5.55214 1.98162 5.28558 1.90063 4.95153 1.90063C4.38466 1.90063 3.98313 2.23468 3.94938 2.46751C3.91564 2.64971 4.06748 2.78468 4.18221 2.86904C4.53313 3.1356 4.61748 3.52027 4.39816 3.88806C4.16533 4.25585 3.67944 4.50554 3.16319 4.50554C3.16319 4.50554 2.64693 4.50554 2.34325 4.50554C2.27576 4.95769 1.17239 11.9727 1.09141 12.5227H5.5049C5.52178 12.2899 5.72086 10.9537 5.98742 9.1991Z" fill="currentColor"/>
            <path d="M11.8856 0.395691H7.40797L6.80736 4.18833H7.57668C7.99509 4.18833 8.39662 4.00612 8.56196 3.71931C8.61257 3.63495 8.64631 3.5506 8.64631 3.48649C8.64631 3.33465 8.54509 3.20305 8.43036 3.13557C8.13006 2.91962 8.07944 2.68342 8.07944 2.51808C8.07944 2.48434 8.07944 2.4506 8.07944 2.43373C8.14693 2.03219 8.68006 1.59692 9.39877 1.59692C9.83404 1.59692 10.1512 1.69814 10.3503 1.88035C10.519 2.04907 10.6 2.28189 10.5494 2.51471C10.4819 2.79815 10.1985 3.03097 10.0331 3.14907C9.59785 3.44937 9.64846 3.71594 9.6822 3.80029C9.76656 4.03311 10.1175 4.18495 10.384 4.18495H11.5549C13.1408 4.20183 13.9945 4.92054 13.711 6.62453C13.4613 8.19354 12.2567 8.87851 10.8227 8.89538L10.2221 12.5193H11.0589C14.6153 12.5193 17.5071 10.2316 18.0908 6.63802C18.7994 2.18403 15.9617 0.395691 11.8856 0.395691Z" fill="currentColor"/>
            <path d="M0.845089 14.1423H2.6503C3.41963 14.1423 3.60184 14.527 3.55122 14.8948C3.50061 15.1782 3.3184 15.3975 2.96748 15.5291C3.40276 15.6979 3.5681 15.9475 3.50061 16.3491C3.41625 16.8518 2.98435 17.2163 2.41411 17.2163H0.3592L0.845089 14.1423ZM2.02944 15.4279C2.38037 15.4279 2.5457 15.2457 2.57945 15.0264C2.61319 14.7936 2.51196 14.6248 2.16104 14.6248H1.84386L1.70889 15.4279H2.02944ZM1.83037 16.7641C2.19816 16.7641 2.39724 16.6123 2.44785 16.312C2.48159 16.0623 2.34662 15.8936 1.9957 15.8936H1.64478L1.50981 16.7607H1.83037V16.7641Z" fill="currentColor"/>
            <path d="M6.00429 17.25C5.53527 17.2838 5.30245 17.2331 5.20122 17.0341C4.95153 17.1859 4.68497 17.2669 4.38129 17.2669C3.84816 17.2669 3.66257 17.0003 3.71319 16.6831C3.73006 16.5313 3.81441 16.3997 3.96288 16.2816C4.24632 16.0319 4.9819 15.9982 5.26533 15.7957C5.28221 15.5798 5.19785 15.4954 4.93129 15.4954C4.61411 15.4954 4.36441 15.5966 3.91227 15.897L4.01349 15.1951C4.39816 14.9117 4.76595 14.7936 5.19785 14.7936C5.74785 14.7936 6.23374 15.0095 6.13251 15.6135L6.03129 16.2985C5.99754 16.5313 5.99754 16.6157 6.26411 16.6157L6.00429 17.25ZM5.2046 16.1973C4.95491 16.3491 4.48589 16.3322 4.43527 16.6494C4.4184 16.8012 4.50276 16.916 4.65122 16.916C4.79969 16.916 4.98527 16.8485 5.12024 16.7473C5.10337 16.6966 5.12024 16.6292 5.13711 16.5313L5.2046 16.1973Z" fill="currentColor"/>
            <path d="M6.89171 14.8442H7.82637L7.77576 15.1613C8.07607 14.9117 8.29202 14.8104 8.5957 14.8104C9.11196 14.8104 9.36502 15.1276 9.28067 15.6607L9.0276 17.2331H8.09294L8.29202 15.9307C8.32576 15.6978 8.25828 15.5797 8.07607 15.5797C7.92423 15.5797 7.79263 15.6641 7.65766 15.8294L7.44171 17.2163H6.50705L6.89171 14.8442Z" fill="currentColor"/>
            <path d="M10.0129 14.1423H10.9509L10.7181 15.6607L11.619 14.8408H12.773L11.619 15.8598L12.5368 17.2331H11.3524L10.6337 16.1298H10.6169L10.4482 17.2331H9.51349L10.0129 14.1423Z" fill="currentColor"/>
            <path d="M0.845089 14.1423H2.6503C3.41963 14.1423 3.60184 14.527 3.55122 14.8948C3.50061 15.1782 3.3184 15.3975 2.96748 15.5291C3.40276 15.6979 3.5681 15.9475 3.50061 16.3491C3.41625 16.8518 2.98435 17.2163 2.41411 17.2163H0.3592L0.845089 14.1423ZM2.02944 15.4279C2.38037 15.4279 2.5457 15.2457 2.57945 15.0264C2.61319 14.7936 2.51196 14.6248 2.16104 14.6248H1.84386L1.70889 15.4279H2.02944ZM1.83037 16.7641C2.19816 16.7641 2.39724 16.6123 2.44785 16.312C2.48159 16.0623 2.34662 15.8936 1.9957 15.8936H1.64478L1.50981 16.7607H1.83037V16.7641Z" fill="currentColor"/>
            <path d="M6.00429 17.25C5.53527 17.2838 5.30245 17.2331 5.20122 17.0341C4.95153 17.1859 4.68497 17.2669 4.38129 17.2669C3.84816 17.2669 3.66257 17.0003 3.71319 16.6831C3.73006 16.5313 3.81441 16.3997 3.96288 16.2816C4.24632 16.0319 4.9819 15.9982 5.26533 15.7957C5.28221 15.5798 5.19785 15.4954 4.93129 15.4954C4.61411 15.4954 4.36441 15.5966 3.91227 15.897L4.01349 15.1951C4.39816 14.9117 4.76595 14.7936 5.19785 14.7936C5.74785 14.7936 6.23374 15.0095 6.13251 15.6135L6.03129 16.2985C5.99754 16.5313 5.99754 16.6157 6.26411 16.6157L6.00429 17.25ZM5.2046 16.1973C4.95491 16.3491 4.48589 16.3322 4.43527 16.6494C4.4184 16.8012 4.50276 16.916 4.65122 16.916C4.79969 16.916 4.98527 16.8485 5.12024 16.7473C5.10337 16.6966 5.12024 16.6292 5.13711 16.5313L5.2046 16.1973Z" fill="currentColor"/>
            <path d="M6.89171 14.8442H7.82637L7.77576 15.1613C8.07607 14.9117 8.29202 14.8104 8.5957 14.8104C9.11196 14.8104 9.36502 15.1276 9.28067 15.6607L9.0276 17.2331H8.09294L8.29202 15.9307C8.32576 15.6978 8.25828 15.5797 8.07607 15.5797C7.92423 15.5797 7.79263 15.6641 7.65766 15.8294L7.44171 17.2163H6.50705L6.89171 14.8442Z" fill="currentColor"/>
            <path d="M10.0129 14.1423H10.9509L10.7181 15.6607L11.619 14.8408H12.773L11.619 15.8598L12.5368 17.2331H11.3524L10.6337 16.1298H10.6169L10.4482 17.2331H9.51349L10.0129 14.1423Z" fill="currentColor"/>
            <path d="M13.323 14.1423H14.4095L13.9236 17.2163H12.8371L13.323 14.1423Z" fill="currentColor"/>
            <path d="M14.9258 14.1423H16.461C17.6454 14.1423 17.9963 15.0095 17.8816 15.7282C17.7804 16.4301 17.2135 17.2331 16.1776 17.2331H14.4567L14.9258 14.1423ZM15.9279 16.4975C16.4442 16.4975 16.7478 16.2479 16.8288 15.6945C16.8963 15.2929 16.7613 14.8914 16.1945 14.8914H15.8942L15.6445 16.511L15.9279 16.4975Z" fill="currentColor"/>
          </svg>
        </a>
        <div class="flex-column-reverse flex-md-row d-flex d-md-block">
          <button class="button is-faint-weak is-small mt-2 ml-md-0 mt-md-0 si-pris-btn modal__close_one" data-micromodal-close aria-label="Close this dialog window">
            {{__('crm.cancel')}}
          </button>
          <button class="button is-primary is-small si-pris-btn" form="contact-with-company-form">
            {{__('sidebar.submit')}}
          </button>
        </div>
      </footer>
    </div>
  </div>
</div>

@push('scripts')
  <script>
    const phoneNumberInput = document.getElementById('phone_number');
    phoneNumberInput.addEventListener('focus', function() {
      const valueLength = phoneNumberInput.value.length;
      phoneNumberInput.setSelectionRange(valueLength, valueLength);
    });
    document.getElementById('contact-with-company-form').addEventListener('submit', e => {
      e.preventDefault()

      const phoneNumber = document.querySelector('[name="phone_number"]'),
        productId = document.querySelector('[name="product_id"]'),
        articleNumber = document.querySelector('[name="article_number"]')

      const phone = phoneNumber.value

      if (phone.length < 10) {
        phoneNumber.classList.add('border-danger')
        return
      }

      phoneNumber.classList.remove('border-danger')

      axios.post(e.target.getAttribute('action'), {
        product_id: productId.value,
        article_number: articleNumber.value,
        phone
      })
        .then(res => {
          if (res.data == 'ok') {
            MicroModal.close('contact-with-company')
          } else {
            phoneNumber.classList.add('border-danger')
          }
        })
        .catch(err => {
          phoneNumber.classList.add('border-danger')
        })
    })
  </script>
@endpush
