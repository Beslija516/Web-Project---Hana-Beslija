const GalleriesPage = {
  init: function (root, param) {
    const e = Utils.escape;
    const grid = root.querySelector('#gallery-grid');
    const countEl = root.querySelector('#gallery-count');
    const chipsBox = root.querySelector('#gallery-chips');

    const modalEl = root.querySelector('#lightbox');
    document.body.appendChild(modalEl);
    const modal = new bootstrap.Modal(modalEl);
    const lbImg = modalEl.querySelector('#lb-img');
    const lbMeta = modalEl.querySelector('#lb-meta');

    let themes = [];
    let photos = [];
    let visible = [];
    let current = 0;
    let alive = true;

    function setFilter(slug) {
      const theme = themes.find(function (t) { return t.slug === slug; });
      if (!theme) slug = 'all';
      visible = slug === 'all' ? photos : photos.filter(function (p) { return p.slug === slug; });

      chipsBox.querySelectorAll('[data-filter]').forEach(function (c) { c.classList.toggle('active', c.getAttribute('data-filter') === slug); });
      Utils.applyTheme(slug === 'all' ? 'studio' : slug, theme ? theme.color : null);
      countEl.textContent = visible.length + ' fotografija';

      grid.innerHTML = visible.map(function (p, i) {
        return '<div class="col-6 col-md-4 col-lg-3">' +
          '<button type="button" class="g-tile" data-i="' + i + '">' +
          '<img src="' + e(Utils.thumbPath(p.path)) + '" alt="' + e(p.title) + '" loading="lazy">' +
          '<span class="cap mono">' + e(p.title) + '</span>' +
          '</button></div>';
      }).join('') || '<p class="text-dim">U ovoj galeriji još nema fotografija.</p>';

      history.replaceState(null, '', slug === 'all' ? '#galleries' : '#galleries/' + encodeURIComponent(slug));
    }

    function showPhoto() {
      const p = visible[current];
      lbImg.src = Utils.imagePath(p.path);
      lbImg.alt = p.title;
      lbMeta.textContent = p.category_name + '  ·  ' + p.title + (p.description ? ' – ' + p.description : '') + '  ·  ' + (current + 1) + ' / ' + visible.length;
    }

    function step(delta) {
      current = (current + delta + visible.length) % visible.length;
      showPhoto();
    }

    chipsBox.addEventListener('click', function (ev) {
      const chip = ev.target.closest('[data-filter]');
      if (chip) setFilter(chip.getAttribute('data-filter'));
    });

    grid.addEventListener('click', function (ev) {
      const tile = ev.target.closest('[data-i]');
      if (!tile) return;
      current = Number(tile.getAttribute('data-i'));
      showPhoto();
      modal.show();
    });

    modalEl.querySelector('#lb-prev').addEventListener('click', function () { step(-1); });
    modalEl.querySelector('#lb-next').addEventListener('click', function () { step(1); });

    function onKey(ev) {
      if (!modalEl.classList.contains('show') || ev.target.closest('input, textarea')) return;
      if (ev.key === 'ArrowLeft') step(-1);
      if (ev.key === 'ArrowRight') step(1);
    }
    document.addEventListener('keydown', onKey);

    RestClient.get('themes', function (list) {
      if (!alive) return;
      themes = list;
      chipsBox.insertAdjacentHTML('beforeend', themes.map(function (t) {
        return '<button type="button" class="chip" data-filter="' + e(t.slug) + '">' + e(t.category_name) + '</button>';
      }).join(''));
      RestClient.get('photos', function (list2) {
        if (!alive) return;
        photos = list2;
        setFilter(param ? decodeURIComponent(param) : 'all');
      });
    });

    return function () {
      alive = false;
      document.removeEventListener('keydown', onKey);
      modal.dispose();
      modalEl.remove();
      document.querySelectorAll('.modal-backdrop').forEach(function (el) { el.remove(); });
      document.body.classList.remove('modal-open');
      document.body.style.removeProperty('overflow');
      document.body.style.removeProperty('padding-right');
    };
  }
};