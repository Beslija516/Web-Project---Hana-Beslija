// router.js - a tiny hash router. SPAPP


(function () {
  const app = document.getElementById('app');
  const DEFAULT_ROUTE = 'home';

  // sve rute koje imamo za sada
  const routes = {
    home:             { view: 'home',           title: 'Početna',           theme: 'koncerti' },
    about:            { view: 'about',          title: 'O Emiru',           theme: 'portreti' },
    galleries:        { view: 'galleries',      title: 'Galerije',          theme: 'koncerti' },
    booking:          { view: 'booking',        title: 'Naruči se',         theme: 'studio' },
    reviews:          { view: 'reviews',        title: 'Recenzije',         theme: 'portreti' },
    login:            { view: 'login',          title: 'Prijava',           theme: 'studio' },
    register:         { view: 'register',       title: 'Registracija',      theme: 'studio' },
    'reset-password': { view: 'reset-password', title: 'Nova lozinka',      theme: 'studio' },
    profile:          { view: 'profile',        title: 'Moj profil',        theme: 'portreti' },
    dashboard:        { view: 'dashboard',      title: 'Kontrolna ploča',   theme: 'dogadjaji' },
    admin:            { view: 'admin',          title: 'Admin panel',       theme: 'sport' },
    notfound:         { view: '404',            title: 'Stranica ne postoji', theme: 'studio' }
  };

  const cache = {};      // spasimo vrijeme i memoriju s vec loadanim rutama
  let cleanup = null;    // router poziva funkciju prije ucitavanja sljedece stranice
  let navCount = 0;      // sprjecava spam klikanje, ceka fetch da zavrsi

  // "#galleries/koncerti" -> { name: "galleries", param: "koncerti" }
  function parseHash() {
    const raw = location.hash.replace(/^#\/?/, '');
    const parts = raw.split('/');
    return { name: parts[0] || DEFAULT_ROUTE, param: parts[1] || null };
  }

  async function loadView(file) {
    if (cache[file]) return cache[file];
    const res = await fetch('views/' + file + '.html');
    if (!res.ok) throw new Error('View ' + file + ' returned ' + res.status);
    cache[file] = await res.text();
    return cache[file];
  }

  // prikazuje se kad dodje do greske (npr fajl ne postoji)
  function errorHtml(file) {
    return '<div class="container py-5"><div class="card-panel p-4 p-md-5">' +
      '<span class="kicker">Greška</span>' +
      '<h1 class="display-title fs-2 mt-2">Stranica se ne može učitati</h1>' +
      '<p class="text-soft mt-3 mb-0">Datoteka <code>views/' + file + '.html</code> ne postoji ili stranica nije otvorena preko lokalnog servera ' +
      '(<code>php -S localhost:8000 -t frontend</code>).</p>' +
      '<a class="btn btn-accent rounded-pill mt-4" href="#home">Nazad na početnu</a></div></div>';
  }

  function markActiveLink(name) {
    document.querySelectorAll('[data-route]').forEach(function (a) {
      const on = a.getAttribute('data-route') === name;
      a.classList.toggle('active', on);
      if (on) a.setAttribute('aria-current', 'page'); else a.removeAttribute('aria-current');
    });
  }

  async function render() {
    const parsed = parseHash();
    const known = routes[parsed.name];
    const route = known || routes.notfound;
    const thisNav = ++navCount;

    if (cleanup) { cleanup(); cleanup = null; }

    let html;
    try {
      html = await loadView(route.view);
    } catch (err) {
      html = errorHtml(route.view);
    }
    // sve ove funkcije ce se ponovo gledati u daljim milestonima
    if (thisNav !== navCount) return;

    app.innerHTML = html;
    document.title = route.title + ' | Emir Sijerčić';
    document.body.dataset.theme = route.theme;
    markActiveLink(known ? parsed.name : '');
    window.scrollTo({ top: 0, behavior: 'instant' });
    app.focus({ preventScroll: true });

    const init = window.Pages && window.Pages[route.view];
    if (typeof init === 'function') cleanup = init(app, parsed.param) || null;

    const nav = document.getElementById('mainNav');
    if (nav && nav.classList.contains('show')) bootstrap.Collapse.getOrCreateInstance(nav).hide();
  }

  window.addEventListener('hashchange', render);
  render();
})();