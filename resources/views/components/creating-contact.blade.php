<div class="modal micromodal-slide" id="modal-1-contact" aria-hidden="true">
  <div class="modal__overlay" tabindex="-1">
    <div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="modal-1-contact-title">
      <header class="modal__header">
        <h2 class="modal__title" id="modal-1-contact-title">
          {{ __('customer.contacts.create_contact') }}
        </h2>
        <button class="modal__close_one" aria-label="Close modal" data-micromodal-close></button>
      </header>
      <form method="post" id="contact-modal-form" action="{{ route(locale() . '.create-contact', ['checkout' => true]) }}">
        @csrf
        <input type="hidden" name="source-select" value="">
        <main class="modal__content" id="modal-1-contact-content">
          <div class="">
            <div class="">
              <div class="">
                <div id="contact-create-loader" style="display:none" class="text-center">
                  <div class="lds-ellipsis" style="position: absolute;z-index: 3;top: 48%;left: 40%;">
                    <div style="background: #4ec4ff;"></div>
                    <div style="background: #4ec4ff;"></div>
                    <div style="background: #4ec4ff;"></div>
                    <div style="background: #4ec4ff;"></div>
                  </div>
                </div>
                @error('failed_contact')
                <div class="">
                  <div class="message is-critic">{{ __($message) }}</div>
                </div>
                @enderror
                <div class="form-field">
                  <label for="name">{{ __('customer.contacts.contact_name') }}</label>
                  <input id="name" autocomplete="off" data-micromodal-disable-close class="form-input @error('name') border-danger @enderror" name="name" value="{{ old('name', '') }}" required="required">
                </div>
                <div class="form-field">
                  <label for="email">{{ __('customer.contacts.contact_email') }}</label>
                  <input id="email" autocomplete="off" class="form-input @error('email') border-danger @enderror" name="email" value="{{ old('email', '') }}" required="required">
                </div>
                <div class="form-field">
                  <label for="phone">{{ __('customer.contacts.contact_phone') }}</label>
                  <input id="phone" autocomplete="off" class="form-input @error('phone') border-danger @enderror" name="phone" value="{{ old('phone', '') }}" required="required">
                </div>
                <div class="form-field">
                  <label for="type" class="sub-title">{{__('crm.contact_type')}}</label>
                  <div class="custom-select" data-box="type">
                    <div class="select-header">
                      <span class="selected-option">{{__('crm.select_title')}}</span>
                    </div>
                    <ul class="options-list">
                      @foreach( \App\Models\CRM\Contact::listTitles() as $id=>$title)
                        <li>
                          <input type="radio" id="{{$id}}" value="{{$id}}" name="type">
                          <label class="m-0 ml-2" for="{{$id}}">{{__('position.' . $title)}}</label>
                        </li>
                      @endforeach
                    </ul>
                  </div>
                </div>
                <div class="form-field">
                  <label for="user_role" class="sub-title">{{__('crm.user_rights')}}</label>
                  <div class="custom-select" data-box="user_role">
                    <div class="select-header">
                      <span class="selected-option">{{__('crm.select_user_rights')}}</span>
                    </div>
                    <ul class="options-list" style="max-height: 100px;">
                      @if(\App\Helpers\Helper::isShopAdmin())
                        @foreach(\App\Models\CRM\Contact::listUserRoles() as $id=>$title)
                          <li>
                            <input type="radio" id="{{$id}}" value="{{$id}}" name="user_role">
                            <label class="m-0 ml-2" for="{{$id}}">{{__('customer.' . $id) }}</label>
                          </li>
                        @endforeach
                      @else
                        @foreach(\App\Models\CRM\Contact::listUserRoles() as $id=>$title)
                          @if($id !== 'admin')
                            <li>
                              <input type="radio" id="{{$id}}" value="{{$id}}" name="user_role">
                              <label class="m-0 ml-2" for="{{$id}}">{{$title}}</label>
                            </li>
                          @endif
                        @endforeach
                      @endif
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </main>
        <footer class="modal__footer d-flex flex-column flex-sm-row justify-content-sm-end">
          <button type="button" class="button is-faint-weak is-small mr-sm-2 modal__close_one" data-micromodal-close aria-label="Close this dialog window">
            {{ __('customer.objects.close') }}
          </button>
          <button id="modal-submit" class="button is-primary is-small mt-2 mt-sm-0 sendCreateContact">
            {{ __('customer.objects.save') }}
          </button>
        </footer>
      </form>
    </div>
  </div>
</div>
