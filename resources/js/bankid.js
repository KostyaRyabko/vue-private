import i18n from "./lang/i18n-vue";

function BankIDService() {
  this.getLoginUrl = function () {
    if (!this.openLink) return '';
    return '<br><a target="_blank"  class="button button-medium button-cancel">' + i18n.global.t('sign.open_bank_id') + '</a>';
    return '<br><a href="#" onclick="BIS.stopPoll()" target="_blank" class="btn is-outline-dark is-s">' + i18n.global.t('sign.open_bank_id') + '</a>';
  }

  this.isMobile = function () {
    if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) || this.forcedMobile) {
      if (navigator.userAgent.match(/(iPod|iPhone|iPad)/)) {
        return 'ios';
      } else {
        return 'android';
      }
    }
    return null;
  }

  this.init = function (options) {
    this.openLink = '';
    this.forcedMobile = false;
    this.attempt = 0;

    this.options = options;

    if ($ !== undefined) {
      if (this.isMobile()) {
        $(this.options.loginWithOtherDevice).show();
        $(this.options.loginWithThisDevice).hide();

        if (this.options.bankid) {
          this.forceMobile();
          $(this.options.input).val(this.options.bankid);
        }

        if (this.options.orderRef) {
          $.post(this.options.pollUrl, {orderRef:this.options.orderRef}, answer => {
            if (!this.processComplete(answer)) {
              if (this.qrItnerval) clearInterval(this.qrItnerval);
              this.qrItnerval = setInterval(() => {
                $.post(this.options.pollUrl, {orderRef:this.options.orderRef}, answer => {
                  this.processComplete(answer);
                });
              }, 3000);
            }
          });
        }
      } else {
        $(this.options.loginWithOtherDevice).hide();
        $(this.options.loginWithThisDevice).show();
      }
    } else {
      setTimeout(() => {
        this.init()
      }, 100);
    }
  }

  this.stopPoll = function (e) {
    e.preventDefault();
    if (this.qrItnerval) clearInterval(this.qrItnerval);
    window.open(this.openLink);
  }

  this.renderQR = function (qrText) {
    $(this.options.bankIdStatus).html('<canvas id="qr-code"></canvas><br><br>' + i18n.global.t('sign.scan_qr_code_with_the_bank_id_app'));
    let qr = new QRious({
      element: document.getElementById('qr-code'),
      size: 160,
      value: qrText
    });
  }

  this.processComplete = function (answer) {
    if (answer.complete && answer.status != 'error' ) {
      $(this.options.bankIdStatus).html(this.options.sign ? i18n.global.t('sign.signing') : i18n.global.t('sign.login')).show();
      if (this.qrItnerval) clearInterval(this.qrItnerval);
      if(answer.link) {
        location.href = answer.link;
      } else {
        window.location.reload();
      }
      return true;
    }
    if (this.isMobile()) {
      if (answer.status == 'pending') {
        $(this.options.bankIdStatus).html(i18n.global.t('sign.please_login_with_bank_id_app') + this.getLoginUrl());
      }
    }
    if (answer.status == 'error' || answer.status == 'failed') {
      this.attempt = 100;
    }
    this.checkStopInterval();

    return false;
  }

  this.submitQR = function () {
    $(this.options.bankIdStatus).html(i18n.global.t('sign.initiating')).show();
    $.post(this.options.authUrl, {
      qr: 1
    }, answer => {
      if (answer.success) {
        this.renderQR(answer.qr);
        if (this.qrItnerval) clearInterval(this.qrItnerval);
        this.qrItnerval = setInterval(() => {
          $.post(this.options.pollUrl, {orderRef: answer.orderRef, qr:1}, answer => {
            if (!this.processComplete(answer)) {
              if(this.attempt<=30) this.renderQR(answer.qr);
            }
          });
        }, 3000);
      } else {
        this.errorQR();
      }
    });
  }

  this.submitMobile = function () {
    let bankid = '';
    if (this.forcedMobile) {
      bankid = $(this.options.input).val();
      if (!bankid) {
        alert(i18n.global.t('sign.enter_your_social_security_number'));
        return;
      }
    }
    if (this.options.forceToBankId) {
      bankid = this.options.forceToBankId;
    }

    $.post(this.options.authUrl, {}, answer => {
      if (answer.success) {
        let startPoll = true;

        if (!this.forcedMobile) {
          if (this.isMobile() != 'ios') startPoll = false;
          this.openLink = this.getOpenLink(answer.autostart, this.options.redirect + '?orderRef=' + answer.orderRef + '&bankid=' + bankid);
          this.openBankIdIfMobile();
          $(this.options.bankIdStatus).html(i18n.global.t('sign.please_login_with_bank_id_app') + this.getLoginUrl());
        }

        if (startPoll) {
          if (this.qrItnerval) clearInterval(this.qrItnerval);
          this.qrItnerval = setInterval(() => {
            $.post(this.options.pollUrl, {orderRef: answer.orderRef}, answer => {
              this.processComplete(answer);
            });
          }, 3000);
        }
      } else {
        $(this.options.bankIdStatus).html(i18n.global.t('sign.an_error_has_occurred') + ' ').show();
        try { if(this.resetFunc) this.resetFunc();}catch (e){}
      }
    });
  }

  this.getOpenLink = function (token, redirect) {
    if (this.isMobile() == 'android') {
      return 'https://app.bankid.com/?autostarttoken=' + token + '&redirect=' + encodeURIComponent(redirect);
    } else {
      return 'bankid:///?autostarttoken=' + token + '&redirect=null';
    }
  }

  this.openBankIdIfMobile = function (token, redirect) {
    if (this.openLink) {
      if (this.isMobile() == 'ios') {
        document.location = this.openLink;
      } else {
        window.open(this.openLink);
      }
    }
  }

  this.errorQR = function () {
    $(this.options.bankIdStatus).html(i18n.global.t('sign.an_error_has_occurred')
      + ' <BR><a href="javascript:BIS.forceMobile()">' + i18n.global.t('sign.try_enter_your_social_security_number') + '</a>').show();
    try { if(this.resetFunc) this.resetFunc();}catch (e){}
  };

  this.errorMobile = function () {
    $(this.options.bankIdStatus).html(i18n.global.t('sign.an_error_has_occurred')
      + ' ' + i18n.global.t('sign.please_verify_you_correct_social_security_number')).show();
    try { if(this.resetFunc) this.resetFunc();}catch (e){}
  };

  this.checkStopInterval = function () {
    this.attempt++;
    if (this.attempt > 30) {
      clearInterval(this.qrItnerval);
      if (this.isMobile()) {
        this.errorMobile();
      } else {
        this.errorQR();
      }
    }
  }

  this.forceMobile = function () {
    this.forcedMobile = true;
  }

  this.forceThisDevice = function () {
    this.submitMobile();
  }

  this.submit = function (resetFunc) {
    this.attempt = 0;
    this.resetFunc = resetFunc;
    $(this.options.bankIdStatus).html(i18n.global.t('sign.initiating')).show();
    if (this.isMobile()) {
      this.submitMobile();
    } else {
      this.submitQR();
    }
    return false;
  }

}

window.BIS = new BankIDService();
