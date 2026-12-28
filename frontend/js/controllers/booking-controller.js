const BookingController = {
  init: function (root, param) {
    const e = Utils.escape;
    const form = root.querySelector('#booking-form');
    const packageSelect = root.querySelector('#b-package');
    const budgetInput = root.querySelector('#b-budget');
    const result = root.querySelector('#booking-result');
    let packages = [];
    let alive = true;

    const canBook = Auth.hasRole([Constants.ROLES.CLIENT, Constants.ROLES.ADMIN]);
    root.querySelector('#booking-guest').classList.toggle('d-none', Auth.isLoggedIn());
    root.querySelector('#booking-staff').classList.toggle('d-none', Auth.role() !== Constants.ROLES.PHOTOGRAPHER);
    form.querySelectorAll('input, select, textarea, button').forEach(function (el) { el.disabled = !canBook; });

    const dateTime = Utils.dateTimeFields(form);

    function packageChanged() {
      const chosen = packages.find(function (p) { return String(p.id) === packageSelect.value; });
      budgetInput.value = chosen ? Math.round(Number(chosen.price)) : '';
      Utils.fillDuration(form, packages, canBook);
    }
    packageSelect.addEventListener('change', packageChanged);
    packageChanged();

    PricingService.getAll(function (items) {
      if (!alive) return;
      packages = items;
      packageSelect.insertAdjacentHTML('beforeend', items.map(function (p) {
        return '<option value="' + e(p.id) + '">' + e(p.service_name) + ' (' + e(Utils.money(p.price)) + ')</option>';
      }).join(''));
      if (param && items.some(function (p) { return String(p.id) === param; })) {
        packageSelect.value = param;
        packageChanged();
      }
    });

    form.addEventListener('submit', function (ev) {
      ev.preventDefault();
      if (!canBook || !Utils.validate(form)) return;
      const button = form.querySelector('[type=submit]');
      Utils.busy(button, true);
      const data = Utils.formData(form);
      data.event_datetime = dateTime.get();
      BookingService.create(data, function (booking) {
        Utils.busy(button, false);
        form.reset();
        dateTime.set(null);
        packageChanged();
        form.classList.remove('was-validated');
        result.classList.remove('d-none');
        result.innerHTML = '<ul class="list-unstyled mb-0 d-grid gap-2">' +
          '<li><span class="tick"><i class="bi bi-check"></i></span>Zahtjev za ' + e(Utils.formatDateTime(booking.event_datetime)) + ' (' + Utils.hours(booking.duration_hours) + ') je poslan. Status: na čekanju.</li>' +
          (booking.email_sent
            ? '<li><span class="tick"><i class="bi bi-envelope"></i></span>Potvrda je poslana na ' + e(booking.client_email) + '.</li>'
            : '<li><span class="tick"><i class="bi bi-exclamation"></i></span>Zahtjev je spašen, ali email trenutno nije moguće poslati.</li>') +
          '<li><a href="#profile">Pogledaj svoje zahtjeve</a></li></ul>';
        Utils.toast('Zahtjev je poslan.');
      }, function (message) {
        Utils.busy(button, false);
        Utils.toast(message);
      });
    });

    Utils.photoCollage(root);
    return function () {
      alive = false;
      dateTime.destroy();
    };
  }
};