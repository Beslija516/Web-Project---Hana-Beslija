const RegisterPage = {
  init: function (root) {
    Utils.fillCollage(root);
    const form = root.querySelector('#register-form');
    const error = root.querySelector('#register-error');
    Utils.strongPassword(root.querySelector('#r-pass'));
    Utils.linkPasswordFields(root.querySelector('#r-pass'), root.querySelector('#r-pass2'));

    form.addEventListener('submit', function (ev) {
      ev.preventDefault();
      error.classList.add('d-none');
      if (!Utils.validate(form)) return;
      const button = form.querySelector('[type=submit]');
      Utils.busy(button, true);
      RestClient.post('auth/register', Utils.formData(form), function (response) {
        Utils.busy(button, false);
        Auth.saveToken(response.token);
        Auth.applyRole();
        Utils.toast('Račun je napravljen. Dobrodošli!');
        location.hash = '#profile';
      }, function (message) {
        Utils.busy(button, false);
        error.textContent = message;
        error.classList.remove('d-none');
      });
    });
  }
};
