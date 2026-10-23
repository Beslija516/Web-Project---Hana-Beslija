// pages.js - sav javascript na jednom mjestu. da ne pretrpavamo pojedinacne html stranice 
// Everything here is static for Milestone 1

window.Pages = window.Pages || {};

// ---------- helpers used by several pages ----------

// shows a small message in the corner (uses the bootstrap toast)
window.showToast = function (message) {
  const box = document.getElementById('toasts');
  const el = document.createElement('div');
  el.className = 'toast align-items-center border-0';
  el.setAttribute('role', 'status');
  el.innerHTML = '<div class="d-flex"><div class="toast-body"></div>' +
    '<button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Zatvori"></button></div>';
  el.querySelector('.toast-body').textContent = message;
  box.appendChild(el);
  el.addEventListener('hidden.bs.toast', function () { el.remove(); });
  new bootstrap.Toast(el, { delay: 3500 }).show();
};

// data-demo="text" - tekstovi koji jos ne postoje pa prikacuje primjer
document.addEventListener('click', function (e) {
  const el = e.target.closest('[data-demo]');
  if (!el) return;
  e.preventDefault();
  window.showToast(el.getAttribute('data-demo') || 'Ovo je statički prikaz. Radnja se povezuje s bazom kasnije.');
});

// data-demo-form - forme su jos staticne
document.addEventListener('submit', function (e) {
  const form = e.target.closest('[data-demo-form]');
  if (!form) return;
  e.preventDefault();
  if (!form.checkValidity()) {
    form.classList.add('was-validated');
    form.reportValidity();   // provjerava unos
    return;
  }
  window.showToast(form.getAttribute('data-demo-form') || 'Primjer prikaza. Forma se povezuje s bazom kasnije.');
});

// provjerava je li "unesi password ponovo" isti ko prvi password
function linkPasswordFields(first, second) {
  function check() {
    second.setCustomValidity(first.value === second.value ? '' : 'Lozinke se ne poklapaju.');
  }
  first.addEventListener('input', check);
  second.addEventListener('input', check);
}

// ---------- home page ----------

// promjena boje stranice kad se promijeni slika
Pages.home = function (root) {
  const slides = root.querySelectorAll('.hero-slide');
  const dots = root.querySelectorAll('[data-slide]');
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  let index = 0;

  function show(n) {
    index = (n + slides.length) % slides.length;
    slides.forEach(function (s, i) { s.classList.toggle('active', i === index); });
    dots.forEach(function (d, i) { d.classList.toggle('active', i === index); });
    document.body.dataset.theme = slides[index].getAttribute('data-theme');
  }

  dots.forEach(function (d, i) { d.addEventListener('click', function () { show(i); }); });
  show(0);

  const timer = reduceMotion ? null : setInterval(function () { show(index + 1); }, 6500);

  // runs when the user leaves the home page
  return function () { if (timer) clearInterval(timer); };
};

// ---------- galleries page ----------

// timer za slike koje se pomjeraju
Pages.galleries = function (root, param) {
  const THEMES = { koncerti: 'Koncerti', sport: 'Sport', portreti: 'Portreti', dogadjaji: 'Događaji' };
  const PHOTOS = [
    { id: 'koncerti-1', theme: 'koncerti' },
    { id: 'koncerti-2', theme: 'koncerti' },
    { id: 'koncerti-3', theme: 'koncerti' },
    { id: 'koncerti-4', theme: 'koncerti' },
    { id: 'koncerti-5', theme: 'koncerti' },
    { id: 'koncerti-6', theme: 'koncerti' },
    { id: 'sport-1', theme: 'sport' },
    { id: 'sport-2', theme: 'sport' },
    { id: 'sport-3', theme: 'sport' },
    { id: 'sport-4', theme: 'sport' },
    { id: 'portreti-1', theme: 'portreti' },
    { id: 'portreti-2', theme: 'portreti' },
    { id: 'portreti-3', theme: 'portreti' },
    { id: 'portreti-4', theme: 'portreti' },
    { id: 'portreti-5', theme: 'portreti' },
    { id: 'portreti-6', theme: 'portreti' },
    { id: 'dogadjaji-1', theme: 'dogadjaji' },
    { id: 'dogadjaji-2', theme: 'dogadjaji' },
    { id: 'dogadjaji-3', theme: 'dogadjaji' },
    { id: 'dogadjaji-4', theme: 'dogadjaji' }
  ];

  const grid = root.querySelector('#gallery-grid');
  const countEl = root.querySelector('#gallery-count');
  const chips = root.querySelectorAll('[data-filter]');

  // lightbox -  bootstrap modal. dopusta nam da kliknemo na male slike -> uvecaju se
  // appendChild prebacuje lightbox u body da se moze lakse loadat 
  const modalEl = root.querySelector('#lightbox');
  document.body.appendChild(modalEl);
  const modal = new bootstrap.Modal(modalEl);
  const lbImg = modalEl.querySelector('#lb-img');
  const lbMeta = modalEl.querySelector('#lb-meta');

  //bitno da ne moze skakat izmedju tema fotografija
  let visible = PHOTOS;   // slike u gridu trenutno
  let current = 0;        // index otvorene slike da se moze ici naprijed nazad

  function setFilter(name) {
    visible = name === 'all' ? PHOTOS : PHOTOS.filter(function (p) { return p.theme === name; });

    chips.forEach(function (c) { c.classList.toggle('active', c.getAttribute('data-filter') === name); });
    document.body.dataset.theme = name === 'all' ? 'studio' : name;
    countEl.textContent = visible.length + ' fotografija';

    grid.innerHTML = visible.map(function (p, i) {
      return '<div class="col-6 col-md-4 col-lg-3">' +
        '<button type="button" class="g-tile" data-i="' + i + '">' +
        '<img src="assets/img/' + p.id + '-s.jpg" alt="Fotografija: ' + THEMES[p.theme] + '" loading="lazy">' +
        '</button></div>';
    }).join('');

    history.replaceState(null, '', name === 'all' ? '#galleries' : '#galleries/' + name);
  }

  function showPhoto() {
    const p = visible[current];
    lbImg.src = 'assets/img/' + p.id + '-l.jpg';
    lbImg.alt = 'Fotografija: ' + THEMES[p.theme];
    lbMeta.textContent = THEMES[p.theme] + '  ·  ' + (current + 1) + ' / ' + visible.length;
  }

  function step(delta) {
    current = (current + delta + visible.length) % visible.length;
    showPhoto();
  }

  chips.forEach(function (c) {
    c.addEventListener('click', function () { setFilter(c.getAttribute('data-filter')); });
  });

  grid.addEventListener('click', function (e) {
    const tile = e.target.closest('[data-i]');
    if (!tile) return;
    current = Number(tile.getAttribute('data-i'));
    showPhoto();
    modal.show();
  });

  modalEl.querySelector('#lb-prev').addEventListener('click', function () { step(-1); });
  modalEl.querySelector('#lb-next').addEventListener('click', function () { step(1); });

  function onKey(e) {
    if (!modalEl.classList.contains('show')) return;
    if (e.key === 'ArrowLeft') step(-1);
    if (e.key === 'ArrowRight') step(1);
  }
  document.addEventListener('keydown', onKey);

  // selektovanje
  setFilter(THEMES[param] ? param : 'all');

  //pokrene se kad user napusti stranicu da se lightbox ne bi vrtio i na drugim stranicama
  return function () {
    document.removeEventListener('keydown', onKey);
    modal.dispose();
    modalEl.remove();
    document.querySelectorAll('.modal-backdrop').forEach(function (el) { el.remove(); });
    document.body.classList.remove('modal-open');
    document.body.style.removeProperty('overflow');
    document.body.style.removeProperty('padding-right');
  };
};

// ---------- reviews page ----------

//ne koristimo obicne linkove, jer mijenjju dio poslije #
//dugmad se sama brisu kad se izadje iz #app
Pages.reviews = function (root) {
  root.querySelectorAll('[data-scroll-to]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const target = root.querySelector('#' + btn.getAttribute('data-scroll-to'));
      if (target) target.scrollIntoView({ behavior: 'smooth' });
    });
  });
};

// ---------- register page ----------

Pages.register = function (root) {
  linkPasswordFields(root.querySelector('#r-pass'), root.querySelector('#r-pass2'));
};

// ---------- reset password page ----------

// resetovanje passwora
Pages['reset-password'] = function (root, token) {
  root.querySelector('#reset-request').hidden = !!token;
  root.querySelector('#reset-new').hidden = !token;
  linkPasswordFields(root.querySelector('#n-pass'), root.querySelector('#n-pass2'));
};