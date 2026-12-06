const ProfilePage = {
  init: function (root) {
    const e = Utils.escape;
    const me = Auth.getUser();
    const editForm = root.querySelector('#pf-edit-form');
    const passForm = root.querySelector('#pf-pass-form');
    const reviewForm = root.querySelector('#pf-review-form');
    const reviewBox = root.querySelector('#pf-review');
    const modalEl = root.querySelector('#pf-booking-modal');
    document.body.appendChild(modalEl);
    const modal = new bootstrap.Modal(modalEl);
    const bookingForm = modalEl.querySelector('#pf-booking-form');
    let bookings = [];
    let review = null;
    let alive = true;

    function renderUser(user) {
      root.querySelector('#pf-avatar').innerHTML = Utils.avatar(user.name, user.avatar_path, 112);
      root.querySelector('#pf-name').textContent = user.name;
      root.querySelector('#pf-role').textContent = Utils.ROLE_NAMES[user.role] || user.role;
      root.querySelector('#pf-since').textContent = 'Član od ' + Utils.formatDate(user.created_at);
      root.querySelector('#pf-email').textContent = user.email;
      root.querySelector('#pf-phone').textContent = user.phone || '—';
      Utils.fillForm(editForm, { name: user.name, email: user.email, phone: user.phone });
      document.getElementById('nav-user-name').textContent = user.name.split(' ')[0];
    }

    function loadUser() {
      RestClient.get('auth/me', function (user) {
        if (alive) renderUser(user);
      });
    }

    function loadBookings() {
      if (!Auth.hasRole([Constants.ROLES.CLIENT, Constants.ROLES.ADMIN])) return;
      RestClient.get('bookings', function (list) {
        if (!alive) return;
        bookings = list.filter(function (b) { return Number(b.user_id) === Number(me.id); });
        root.querySelector('#pf-bookings').innerHTML = bookings.map(function (b) {
          const pending = b.status === 'pending';
          return '<tr><td>' + e(Utils.formatDateTime(b.event_datetime)) + '</td>' +
            '<td>' + e(b.service_name || '—') + '</td>' +
            '<td>' + e(b.location) + '</td>' +
            '<td>' + e(Utils.money(b.budget)) + '</td>' +
            '<td>' + Utils.statusBadge(b.status) + '</td>' +
            '<td class="text-end text-nowrap">' + (pending
              ? '<button class="btn btn-sm btn-ghost rounded-pill" data-edit="' + e(b.id) + '">Uredi</button> ' +
                '<button class="btn btn-sm btn-danger-soft rounded-pill" data-cancel="' + e(b.id) + '">Otkaži</button>'
              : '') + '</td></tr>';
        }).join('') || Utils.empty(6, 'Još nemaš zahtjeva.');
      });
    }

    function loadReview() {
      if (!Auth.hasRole([Constants.ROLES.CLIENT, Constants.ROLES.ADMIN])) return;
      RestClient.get('reviews/mine', function (mine) {
        if (!alive) return;
        review = mine;
        reviewBox.classList.toggle('d-none', !mine);
        reviewForm.classList.toggle('d-none', !!mine);
        reviewForm.reset();
        reviewForm.querySelector('[name=id]').value = '';
        if (mine) {
          root.querySelector('#pf-review-stars').innerHTML = Utils.stars(mine.rating);
          root.querySelector('#pf-review-status').innerHTML = Utils.statusBadge(mine.status);
          root.querySelector('#pf-review-text').textContent = mine.comment;
        }
      });
    }

    RestClient.get('pricing-list', function (items) {
      if (!alive) return;
      modalEl.querySelector('#pb-package').insertAdjacentHTML('beforeend', items.map(function (p) {
        return '<option value="' + e(p.id) + '">' + e(p.service_name) + ' (' + e(Utils.money(p.price)) + ')</option>';
      }).join(''));
    });

    root.querySelector('#pf-logout').addEventListener('click', Auth.logout);

    editForm.addEventListener('submit', function (ev) {
      ev.preventDefault();
      const fileInput = root.querySelector('#pf-photo');
      if (!Utils.validate(editForm) || !Utils.checkImage(fileInput)) return;
      const button = editForm.querySelector('[type=submit]');
      Utils.busy(button, true);
      RestClient.put('users/' + me.id, Utils.formData(editForm), function (user) {
        if (!fileInput.files[0]) {
          Utils.busy(button, false);
          renderUser(user);
          Utils.toast('Profil je sačuvan.');
          return;
        }
        const data = new FormData();
        data.append('avatar', fileInput.files[0]);
        RestClient.upload('users/' + me.id + '/avatar', data, function (updated) {
          Utils.busy(button, false);
          fileInput.value = '';
          renderUser(updated);
          Utils.toast('Profil i slika su sačuvani.');
        }, function (message) {
          Utils.busy(button, false);
          renderUser(user);
          Utils.toast(message);
        });
      }, function (message) {
        Utils.busy(button, false);
        Utils.toast(message);
      });
    });

    Utils.strongPassword(root.querySelector('#pf-new'));
    Utils.linkPasswordFields(root.querySelector('#pf-new'), root.querySelector('#pf-new2'));
    passForm.addEventListener('submit', function (ev) {
      ev.preventDefault();
      if (!Utils.validate(passForm)) return;
      const button = passForm.querySelector('[type=submit]');
      Utils.busy(button, true);
      RestClient.put('auth/password', Utils.formData(passForm), function () {
        Utils.busy(button, false);
        passForm.reset();
        passForm.classList.remove('was-validated');
        Utils.toast('Lozinka je promijenjena.');
      }, function (message) {
        Utils.busy(button, false);
        Utils.toast(message);
      });
    });

    root.querySelector('#pf-delete-yes').addEventListener('click', function () {
      RestClient.delete('users/' + me.id, function () {
        Auth.clear();
        Utils.toast('Vaš profil je obrisan.');
        location.hash = '#home';
      });
    });

    root.querySelector('#pf-bookings').addEventListener('click', function (ev) {
      const edit = ev.target.closest('[data-edit]');
      const cancel = ev.target.closest('[data-cancel]');
      if (edit) {
        const b = bookings.find(function (x) { return String(x.id) === edit.getAttribute('data-edit'); });
        bookingForm.classList.remove('was-validated');
        Utils.fillForm(bookingForm, {
          id: b.id, pricing_id: b.pricing_id, event_datetime: Utils.toInputDateTime(b.event_datetime),
          budget: b.budget, location: b.location, requirements: b.requirements
        });
        bookingForm.querySelector('[name=event_datetime]').min = Utils.nowInputValue();
        modal.show();
      }
      if (cancel) {
        Utils.confirm('Otkazati ovaj zahtjev?', function () {
          RestClient.delete('bookings/' + cancel.getAttribute('data-cancel'), function () {
            Utils.toast('Zahtjev je otkazan.');
            loadBookings();
          });
        });
      }
    });

    bookingForm.addEventListener('submit', function (ev) {
      ev.preventDefault();
      if (!Utils.validate(bookingForm)) return;
      const data = Utils.formData(bookingForm);
      RestClient.put('bookings/' + data.id, data, function () {
        modal.hide();
        Utils.toast('Zahtjev je izmijenjen.');
        loadBookings();
      }, function (message) {
        Utils.toast(message);
      });
    });

    root.querySelector('#pf-review-edit').addEventListener('click', function () {
      Utils.fillForm(reviewForm, { id: review.id, rating: review.rating, comment: review.comment });
      reviewBox.classList.add('d-none');
      reviewForm.classList.remove('d-none');
    });

    root.querySelector('#pf-review-delete').addEventListener('click', function () {
      Utils.confirm('Obrisati vašu recenziju?', function () {
        RestClient.delete('reviews/' + review.id, function () {
          Utils.toast('Recenzija je obrisana.');
          loadReview();
        });
      });
    });

    reviewForm.addEventListener('submit', function (ev) {
      ev.preventDefault();
      if (!Utils.validate(reviewForm)) return;
      const data = Utils.formData(reviewForm);
      const done = function () {
        Utils.toast('Recenzija je poslana na provjeru.');
        reviewForm.classList.remove('was-validated');
        loadReview();
      };
      if (data.id) RestClient.put('reviews/' + data.id, data, done);
      else RestClient.post('reviews', data, done);
    });

    loadUser();
    loadBookings();
    loadReview();

    return function () {
      alive = false;
      modal.dispose();
      modalEl.remove();
      document.querySelectorAll('.modal-backdrop').forEach(function (el) { el.remove(); });
      document.body.classList.remove('modal-open');
      document.body.style.removeProperty('overflow');
      document.body.style.removeProperty('padding-right');
    };
  }
};
