const ResetPasswordPage = {
  init: function (root, param) {
    Utils.fillCollage(root);
    const token = /^[a-f0-9]{64}$/.test(param || '') ? param : null;
    const requestForm = root.querySelector('#reset-request');
    const newForm = root.querySelector('#reset-new');
    requestForm.hidden = !!token;
    newForm.hidden = !token;
    if (token) history.replaceState(null, '', '#reset-password');

    Utils.strongPassword(root.querySelector('#n-pass'));
    Utils.linkPasswordFields(root.querySelector('#n-pass'), root.querySelector('#n-pass2'));

    requestForm.addEventListener('submit', function (ev) {
      ev.preventDefault();
      if (!Utils.validate(requestForm)) return;
      const button = requestForm.querySelector('[type=submit]');
      Utils.busy(button, true);
      RestClient.post('auth/forgot-password', Utils.formData(requestForm), function (response) {
        Utils.busy(button, false);
        const sent = root.querySelector('#reset-sent');
        sent.textContent = response.message;
        sent.classList.remove('d-none');
      }, function (message) {
        Utils.busy(button, false);
        Utils.toast(message);
      });
    });

    newForm.addEventListener('submit', function (ev) {
      ev.preventDefault();
      if (!Utils.validate(newForm)) return;
      const data = Utils.formData(newForm);
      data.token = token;
      const button = newForm.querySelector('[type=submit]');
      Utils.busy(button, true);
      RestClient.post('auth/reset-password', data, function (response) {
        Utils.busy(button, false);
        Utils.toast(response.message);
        location.hash = '#login';
      }, function (message) {
        Utils.busy(button, false);
        Utils.toast(message);
      });
    });
  }
};
