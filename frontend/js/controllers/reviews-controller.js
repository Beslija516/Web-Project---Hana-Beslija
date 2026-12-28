const ReviewsController = {
  init: function (root) {
    const e = Utils.escape;
    const form = root.querySelector('#rev-form');
    const scrollButton = root.querySelector('#rev-scroll');
    const formSection = root.querySelector('#rev-form-section');
    const guestSection = root.querySelector('#rev-guest');
    const TOP = 3;
    const STEP = 6;
    let reviews = [];
    let filter = 0;
    let shown = STEP;
    let alive = true;

    scrollButton.addEventListener('click', function () {
      (Auth.isLoggedIn() ? formSection : guestSection).scrollIntoView({ behavior: 'smooth', block: 'center' });
    });

    // who sees what: a guest a short note, a client the form, a client who already left a review only a link to it
    function showMine(hasReview) {
      formSection.classList.toggle('d-none', hasReview);
      scrollButton.classList.toggle('d-none', hasReview);
      root.querySelector('#rev-mine').classList.toggle('d-none', !hasReview);
    }

    function loadSummary() {
      ReviewService.getSummary(function (s) {
        if (!alive) return;
        root.querySelector('#rev-score').textContent = s.count > 0 ? String(s.average).replace('.', ',') : '—';
        root.querySelector('#rev-stars').innerHTML = Utils.stars(s.average);
        root.querySelector('#rev-count').textContent = s.count + (s.count % 10 >= 2 && s.count % 10 <= 4 && (s.count % 100 < 12 || s.count % 100 > 14) ? ' recenzije' : ' recenzija');
        root.querySelector('#rev-bars').innerHTML = [5, 4, 3, 2, 1].map(function (n) {
          const percent = s.count > 0 ? Math.round(s.distribution[n] / s.count * 100) : 0;
          return '<div class="d-flex align-items-center gap-3"><span class="mono text-dim">' + n + '</span>' +
            '<div class="rev-bar"><span data-width="' + percent + '"></span></div></div>';
        }).join('');
        root.querySelectorAll('[data-width]').forEach(function (bar) { bar.style.width = bar.getAttribute('data-width') + '%'; });
      });
    }

    function stars(r) {
      return '<span class="stars text-nowrap" aria-label="Ocjena ' + e(r.rating) + ' od 5">' + Utils.stars(r.rating) + '</span>';
    }

    function card(r) {
      return '<div class="col-md-6 col-lg-4"><article class="card-panel rev-card">' +
        '<div class="quote" aria-hidden="true">“</div>' + stars(r) +
        '<p class="text-soft mb-0">' + e(r.comment) + '</p>' +
        '<div class="who">' + Utils.avatar(r.user_name, r.user_avatar, 44) +
        '<div><div class="fw-bold">' + e(r.user_name) + '</div><span class="mono text-dim">' + e(Utils.formatDate(r.created_at)) + '</span></div></div>' +
        '</article></div>';
    }

    function row(r) {
      return '<article class="rev-row">' + Utils.avatar(r.user_name, r.user_avatar, 40) +
        '<div class="who-small"><div class="fw-bold">' + e(r.user_name) + '</div><span class="mono text-dim">' + e(Utils.formatDate(r.created_at)) + '</span></div>' +
        stars(r) + '<p class="text-soft mb-0">' + e(r.comment) + '</p></article>';
    }

    // the first 3 are big cards, the others are short rows, 6 at a time
    function render() {
      const sort = root.querySelector('#rev-sort').value;
      const list = reviews.filter(function (r) { return filter === 0 || Number(r.rating) === filter; });
      // reviews come from the backend newest first, so equal ratings stay newest first
      if (sort === 'best') list.sort(function (a, b) { return b.rating - a.rating; });
      if (sort === 'worst') list.sort(function (a, b) { return a.rating - b.rating; });
      const rows = list.slice(TOP, TOP + shown);
      const left = list.length - TOP - rows.length;

      root.querySelector('#rev-top').innerHTML = list.slice(0, TOP).map(card).join('') || '<p class="text-dim">Još nema recenzija.</p>';
      root.querySelector('#rev-rows').innerHTML = rows.map(row).join('');
      root.querySelector('#rev-rows').classList.toggle('d-none', rows.length === 0);
      root.querySelector('#rev-more-box').classList.toggle('d-none', left <= 0);
      root.querySelector('#rev-more').textContent = 'Prikaži još (' + left + ')';
      root.querySelector('#rev-tools').classList.toggle('d-none', reviews.length <= TOP);
      root.querySelector('#rev-filter').innerHTML = [0, 5, 4, 3, 2, 1].map(function (n) {
        const count = n === 0 ? reviews.length : reviews.filter(function (r) { return Number(r.rating) === n; }).length;
        return '<button type="button" class="chip' + (n === filter ? ' active' : '') + '" data-rating="' + n + '" aria-pressed="' + (n === filter) + '"' + (count === 0 ? ' disabled' : '') + '>' +
          (n === 0 ? 'Sve' : n + ' <i class="bi bi-star-fill" aria-label="zvjezdica"></i>') + ' <span class="count">' + count + '</span></button>';
      }).join('');
    }

    root.querySelector('#rev-filter').addEventListener('click', function (ev) {
      const chip = ev.target.closest('[data-rating]');
      if (!chip) return;
      filter = Number(chip.getAttribute('data-rating'));
      shown = STEP;
      render();
    });
    root.querySelector('#rev-sort').addEventListener('change', function () {
      shown = STEP;
      render();
    });
    root.querySelector('#rev-more').addEventListener('click', function () {
      shown += STEP;
      render();
    });

    function loadList() {
      ReviewService.getAll(function (list) {
        if (!alive) return;
        reviews = list;
        render();
      });
    }
    loadList();
    loadSummary();
    Utils.photoCollage(root);

    if (!Auth.isLoggedIn()) {
      guestSection.classList.remove('d-none');
    } else if (Auth.role() === Constants.ROLES.PHOTOGRAPHER) {
      scrollButton.classList.add('d-none');
    } else {
      ReviewService.getMine(function (mine) {
        if (alive) showMine(!!mine);
      });
    }

    form.addEventListener('submit', function (ev) {
      ev.preventDefault();
      if (!Utils.validate(form)) return;
      const button = form.querySelector('[type=submit]');
      Utils.busy(button, true);
      ReviewService.create(Utils.formData(form), function () {
        Utils.busy(button, false);
        Utils.toast('Hvala! Recenzija je objavljena.');
        showMine(true);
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