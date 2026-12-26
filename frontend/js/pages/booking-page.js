const BookingPage = {
  init: function (root, param) {
    const e = Utils.escape;
    const form = root.querySelector('#booking-form');
    const packageSelect = root.querySelector('#b-package');
    const budgetInput = root.querySelector('#b-budget');
    const result = root.querySelector('#booking-result');
    let prices = {};
    let alive = true;

    const canBook = Auth.hasRole([Constants.ROLES.CLIENT, Constants.ROLES.ADMIN]);
    root.querySelector('#booking-guest').classList.toggle('d-none', Auth.isLoggedIn());
    root.querySelector('#booking-staff').classList.toggle('d-none', Auth.role() !== Constants.ROLES.PHOTOGRAPHER);
    form.querySelectorAll('input, select, textarea, button').forEach(function (el) { el.disabled = !canBook; });

    root.querySelector('#b-datetime').min = Utils.nowInputValue();
    root.querySelector('#b-datetime').max = Utils.maxInputValue();

    function fillBudget() {
      const price = prices[packageSelect.value];
      budgetInput.value = price !== undefined ? Math.round(Number(price)) : '';
    }
    packageSelect.addEventListener('change', fillBudget);

    RestClient.get('pricing-list', function (items) {
      if (!alive) return;
      items.forEach(function (p) { prices[p.id] = p.price; });
      packageSelect.insertAdjacentHTML('beforeend', items.map(function (p) {
        return '<option value="' + e(p.id) + '">' + e(p.service_name) + ' (' + e(Utils.money(p.price)) + ')</option>';
      }).join(''));
      if (param && prices[param] !== undefined) {
        packageSelect.value = param;
        fillBudget();
      }
    });

    form.addEventListener('submit', function (ev) {
      ev.preventDefault();
      if (!canBook || !Utils.validate(form)) return;
      const button = form.querySelector('[type=submit]');
      Utils.busy(button, true);
      RestClient.post('bookings', Utils.formData(form), function (booking) {
        Utils.busy(button, false);
        form.reset();
        form.classList.remove('was-validated');
        result.classList.remove('d-none');
        result.innerHTML = '<ul class="list-unstyled mb-0 d-grid gap-2">' +
          '<li><span class="tick"><i class="bi bi-check"></i></span>Zahtjev za ' + e(Utils.formatDateTime(booking.event_datetime)) + ' je poslan. Status: na čekanju.</li>' +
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

    return function () { alive = false; };
  }
};