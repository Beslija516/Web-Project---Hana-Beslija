const ReviewsPage = {
  init: function (root) {
    const e = Utils.escape;
    const form = root.querySelector('#rev-form');
    const note = root.querySelector('#rev-note');
    let alive = true;

    root.querySelector('#rev-scroll').addEventListener('click', function () {
      root.querySelector('#rev-form-section').scrollIntoView({ behavior: 'smooth' });
    });

    function showNote(html) {
      note.innerHTML = html;
      note.classList.remove('d-none');
      form.classList.add('d-none');
    }

    function loadSummary() {
      RestClient.get('reviews/summary', function (s) {
        if (!alive) return;
        root.querySelector('#rev-score').textContent = s.count > 0 ? String(s.average).replace('.', ',') : '—';
        root.querySelector('#rev-stars').innerHTML = Utils.stars(s.average);
        root.querySelector('#rev-count').textContent = s.count + ' recenzija';
        root.querySelector('#rev-bars').innerHTML = [5, 4, 3, 2, 1].map(function (n) {
          const percent = s.count > 0 ? Math.round(s.distribution[n] / s.count * 100) : 0;
          return '<div class="d-flex align-items-center gap-3"><span class="mono text-dim">' + n + '</span>' +
            '<div class="rev-bar"><span data-width="' + percent + '"></span></div></div>';
        }).join('');
        root.querySelectorAll('[data-width]').forEach(function (bar) { bar.style.width = bar.getAttribute('data-width') + '%'; });
      });
    }

    function loadList() {
      RestClient.get('reviews', function (reviews) {
        if (!alive) return;
        root.querySelector('#rev-list').innerHTML = reviews.map(function (r) {
          return '<div class="col-md-6 col-lg-4"><article class="card-panel rev-card">' +
            '<div class="quote" aria-hidden="true">“</div>' +
            '<span class="stars" aria-label="Ocjena ' + e(r.rating) + ' od 5">' + Utils.stars(r.rating) + '</span>' +
            '<p class="text-soft mb-0">' + e(r.comment) + '</p>' +
            '<div class="who">' + Utils.avatar(r.user_name, r.user_avatar, 44) +
            '<div><div class="fw-bold">' + e(r.user_name) + '</div><span class="mono text-dim">' + e(Utils.formatDate(r.created_at)) + '</span></div></div>' +
            '</article></div>';
        }).join('') || '<p class="text-dim">Još nema recenzija.</p>';
      });
    }
    loadList();
    loadSummary();

    if (!Auth.isLoggedIn()) {
      showNote('Za slanje recenzije moraš biti prijavljen. <a href="#login">Prijava</a> ili <a href="#register">registracija</a>.');
    } else if (Auth.role() === Constants.ROLES.PHOTOGRAPHER) {
      showNote('Recenzije ostavljaju klijenti.');
    } else {
      RestClient.get('reviews/mine', function (mine) {
        if (!alive) return;
        if (mine) {
          showNote('Već ste ostavili recenziju. Možete je urediti ili obrisati u svom <a href="#profile">profilu</a>.');
        } else {
          form.classList.remove('d-none');
        }
      });
    }

    form.addEventListener('submit', function (ev) {
      ev.preventDefault();
      if (!Utils.validate(form)) return;
      const button = form.querySelector('[type=submit]');
      Utils.busy(button, true);
      RestClient.post('reviews', Utils.formData(form), function () {
        Utils.busy(button, false);
        Utils.toast('Hvala! Recenzija je objavljena.');
        showNote('Hvala! Recenzija je objavljena. Možete je urediti ili obrisati u svom <a href="#profile">profilu</a>.');
        loadSummary();
        loadList();
      }, function (message) {
        Utils.busy(button, false);
        Utils.toast(message);
      });
    });

    return function () { alive = false; };
  }
};