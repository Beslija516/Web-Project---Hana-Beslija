const LoginPage = {
  init: function (root) {
    Utils.fillCollage(root);
    const form = root.querySelector('#login-form');
    const error = root.querySelector('#login-error');

    form.addEventListener('submit', function (ev) {
      ev.preventDefault();
      error.classList.add('d-none');
      if (!form.checkValidity()) {
        form.classList.add('was-validated');
        form.reportValidity();
        return;
      }
      form.classList.remove('was-validated');
      const button = form.querySelector('[type=submit]');
      Utils.busy(button, true);
      RestClient.post('auth/login', Utils.formData(form), function (response) {
        Utils.busy(button, false);
        Auth.saveToken(response.token);
        Auth.applyRole();
        Utils.toast('Dobrodošli, ' + response.user.name + '!');
        const back = sessionStorage.getItem('return_to');
        sessionStorage.removeItem('return_to');
        if (back && Router.canReturnTo(back)) {
          location.hash = '#' + back;
        } else {
          location.hash = Auth.isStaff() ? '#dashboard' : '#profile';
        }
      }, function (message) {
        Utils.busy(button, false);
        error.textContent = message;
        if (message.indexOf('ne postoji') !== -1) {
          const link = document.createElement('a');
          link.href = '#register';
          link.className = 'ms-1';
          link.textContent = 'Registracija';
          error.appendChild(link);
        }
        error.classList.remove('d-none');
      });
    });
  }
};