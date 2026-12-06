const BookingPage = {
  init: function (root, param) {
    const e = Utils.escape;
    const form = root.querySelector('#booking-form');
    const dateInput = root.querySelector('#b-datetime');
    const result = root.querySelector('#booking-result');
    let busyDays = [];
    let alive = true;

    const canBook = Auth.hasRole([Constants.ROLES.CLIENT, Constants.ROLES.ADMIN]);
    root.querySelector('#booking-guest').classList.toggle('d-none', Auth.isLoggedIn());
    root.querySelector('#booking-staff').classList.toggle('d-none', Auth.role() !== Constants.ROLES.PHOTOGRAPHER);
    form.querySelectorAll('input, select, textarea, button').forEach(function (el) { el.disabled = !canBook; });

    dateInput.min = Utils.nowInputValue();
    dateInput.addEventListener('input', function () {
      const day = dateInput.value.substring(0, 10);
      dateInput.setCustomValidity(busyDays.indexOf(day) !== -1 ? 'Emir je već zauzet tog dana.' : '');
    });

    RestClient.get('pricing-list', function (items) {
      if (!alive) return;
      root.querySelector('#booking-prices').innerHTML = Utils.pricingCards(items, true);
      root.querySelector('#b-package').insertAdjacentHTML('beforeend', items.map(function (p) {
        return '<option value="' + e(p.id) + '">' + e(p.service_name) + ' (' + e(Utils.money(p.price)) + ')</option>';
      }).join(''));
      if (param && items.some(function (p) { return String(p.id) === param; })) {
        root.querySelector('#b-package').value = param;
      }
    });

    root.querySelector('#booking-prices').addEventListener('click', function (ev) {
      const button = ev.target.closest('[data-pick]');
      if (!button) return;
      root.querySelector('#b-package').value = button.getAttribute('data-pick');
      form.scrollIntoView({ behavior: 'smooth' });
    });

    const MONTHS = ['Januar', 'Februar', 'Mart', 'April', 'Maj', 'Juni', 'Juli', 'August', 'Septembar', 'Oktobar', 'Novembar', 'Decembar'];
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    let shown = new Date(today.getFullYear(), today.getMonth(), 1);

    function isoDay(d) {
      return d.getFullYear() + '-' + Utils.pad(d.getMonth() + 1) + '-' + Utils.pad(d.getDate());
    }

    function renderCalendar() {
      const selected = dateInput.value.substring(0, 10);
      root.querySelector('#cal-title').textContent = MONTHS[shown.getMonth()] + ' ' + shown.getFullYear();
      root.querySelector('#cal-prev').disabled = shown <= new Date(today.getFullYear(), today.getMonth(), 1);
      const offset = (shown.getDay() + 6) % 7;
      const daysInMonth = new Date(shown.getFullYear(), shown.getMonth() + 1, 0).getDate();
      let html = '';
      for (let i = 0; i < offset; i++) html += '<span></span>';
      for (let n = 1; n <= daysInMonth; n++) {
        const d = new Date(shown.getFullYear(), shown.getMonth(), n);
        const iso = isoDay(d);
        const past = d <= today;
        const taken = busyDays.indexOf(iso) !== -1;
        const cls = ['cal-day', taken ? 'taken' : (!past ? 'free' : ''), iso === selected ? 'sel' : '', d.getTime() === today.getTime() ? 'today' : ''].join(' ');
        html += '<button type="button" class="' + cls + '" data-day="' + iso + '"' + (past || taken || !canBook ? ' disabled' : '') +
          ' aria-label="' + n + '. ' + MONTHS[shown.getMonth()] + (taken ? ', zauzeto' : '') + '">' + n + '</button>';
      }
      root.querySelector('#cal-days').innerHTML = html;
    }

    root.querySelector('#cal-prev').addEventListener('click', function () {
      shown = new Date(shown.getFullYear(), shown.getMonth() - 1, 1);
      renderCalendar();
    });
    root.querySelector('#cal-next').addEventListener('click', function () {
      shown = new Date(shown.getFullYear(), shown.getMonth() + 1, 1);
      renderCalendar();
    });
    root.querySelector('#cal-days').addEventListener('click', function (ev) {
      const day = ev.target.closest('[data-day]');
      if (!day) return;
      const time = dateInput.value.length === 16 ? dateInput.value.substring(11) : '10:00';
      dateInput.value = day.getAttribute('data-day') + 'T' + time;
      dateInput.dispatchEvent(new Event('input'));
      renderCalendar();
    });
    dateInput.addEventListener('change', renderCalendar);

    function loadBusyDays() {
      RestClient.get('bookings/busy-days', function (days) {
        if (!alive) return;
        busyDays = days;
        renderCalendar();
      });
    }
    loadBusyDays();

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
