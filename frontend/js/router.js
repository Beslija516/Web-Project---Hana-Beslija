(function () {
  const app = document.getElementById('app');
  const DEFAULT_ROUTE = 'home';
  const STAFF = Constants.STAFF;

  const routes = {
    home:             { view: 'home',           title: 'Početna',           theme: 'koncerti', controller: HomeController,
                        metaTitle: 'Fotograf Sarajevo: koncerti, sport i događaji | Emir Sijerčić',
                        metaDescription: 'Emir Sijerčić, fotograf iz Sarajeva. Fotografisanje koncerata, klubova, utakmica, događaja i portreta. Obrađene fotografije u roku od 3 dana. Pogledaj galerije i pošalji zahtjev za termin.' },
    about:            { view: 'about',          title: 'O Emiru',           theme: 'portreti', controller: AboutController,
                        metaTitle: 'O Emiru: fotograf iz Sarajeva | Emir Sijerčić',
                        metaDescription: 'Upoznaj Emira Sijerčića, fotografa iz Sarajeva: iskustvo, oprema i način rada na koncertima, utakmicama i događajima.' },
    galleries:        { view: 'galleries',      title: 'Galerije',          theme: 'koncerti', controller: GalleriesController,
                        metaTitle: 'Galerije: koncerti, sport, portreti i događaji | Emir Sijerčić',
                        metaDescription: 'Fotografije koncerata, utakmica, portreta i događaja koje je snimio Emir Sijerčić, fotograf iz Sarajeva.' },
    pricing:          { view: 'pricing',        title: 'Cjenovnik',         theme: 'dogadjaji', controller: PricingController,
                        metaTitle: 'Cijene fotografisanja u Sarajevu | Emir Sijerčić',
                        metaDescription: 'Paketi i cijene za fotografisanje utakmica, koncerata, klubova i događaja u Sarajevu, s brojem sati i obrađenih fotografija.' },
    booking:          { view: 'booking',        title: 'Naruči se',         theme: 'sport',    controller: BookingController,
                        metaTitle: 'Naruči fotografa u Sarajevu | Emir Sijerčić',
                        metaDescription: 'Pošalji zahtjev za termin: izaberi paket, datum i lokaciju. Potvrda stiže na email.' },
    reviews:          { view: 'reviews',        title: 'Recenzije',         theme: 'portreti', controller: ReviewsController,
                        metaTitle: 'Recenzije klijenata | Emir Sijerčić',
                        metaDescription: 'Ocjene i komentari klijenata koje je fotografisao Emir Sijerčić.' },
    login:            { view: 'login',          title: 'Prijava',           theme: 'studio',   controller: LoginController, guest: true },
    register:         { view: 'register',       title: 'Registracija',      theme: 'studio',   controller: RegisterController, guest: true },
    'reset-password': { view: 'reset-password', title: 'Nova lozinka',      theme: 'studio',   controller: ResetPasswordController, guest: true },
    profile:          { view: 'profile',        title: 'Moj profil',        theme: 'portreti', controller: ProfileController, roles: ['admin', 'photographer', 'client'] },
    dashboard:        { view: 'dashboard',      title: 'Kontrolna ploča',   theme: 'emir',     controller: DashboardController, roles: STAFF },
    admin:            { view: 'admin',          title: 'Admin panel',       theme: 'admin',    controller: AdminController, roles: ['admin'] },
    notfound:         { view: '404',            title: 'Stranica ne postoji', theme: 'studio' }
  };

  const cache = {};
  let cleanup = null;
  let navCount = 0;

  function parseHash() {
    const raw = location.hash.replace(/^#\/?/, '');
    const parts = raw.split('/');
    return { name: parts[0] || DEFAULT_ROUTE, param: parts[1] || null };
  }

  async function loadView(file) {
    if (cache[file]) return cache[file];
    const res = await fetch('views/' + file + '.html', { cache: 'no-cache' });
    if (!res.ok) throw new Error('View ' + file + ' returned ' + res.status);
    cache[file] = await res.text();
    return cache[file];
  }

  function errorHtml(file) {
    return '<div class="container py-5"><div class="card-panel p-4 p-md-5">' +
      '<span class="kicker">Greška</span>' +
      '<h1 class="display-title fs-2 mt-2">Stranica se ne može učitati</h1>' +
      '<p class="text-soft mt-3 mb-0">Datoteka <code>views/' + Utils.escape(file) + '.html</code> ne postoji ili stranica nije otvorena preko servera.</p>' +
      '<a class="btn btn-accent rounded-pill mt-4" href="#home">Nazad na početnu</a></div></div>';
  }

  function markActiveLink(name) {
    document.querySelectorAll('[data-route]').forEach(function (a) {
      const on = a.getAttribute('data-route') === name;
      a.classList.toggle('active', on);
      if (on) a.setAttribute('aria-current', 'page'); else a.removeAttribute('aria-current');
    });
  }

  function canOpen(name, route) {
    if (route.guest && Auth.isLoggedIn()) {
      location.hash = Auth.isStaff() ? '#dashboard' : '#profile';
      return false;
    }
    if (route.roles && !Auth.isLoggedIn()) {
      sessionStorage.setItem('return_to', name);
      Utils.toast('Prijavite se da biste otvorili ovu stranicu.');
      location.hash = '#login';
      return false;
    }
    if (route.roles && !Auth.hasRole(route.roles)) {
      Utils.toast('Nemate dozvolu za ovu stranicu.');
      location.hash = '#home';
      return false;
    }
    return true;
  }

  async function render() {
    const parsed = parseHash();
    const known = routes[parsed.name];
    const route = known || routes.notfound;
    const thisNav = ++navCount;

    if (cleanup) { cleanup(); cleanup = null; }
    Auth.applyRole();
    if (!canOpen(parsed.name, route)) return;

    let html;
    try {
      html = await loadView(route.view);
    } catch (err) {
      html = errorHtml(route.view);
    }
    if (thisNav !== navCount) return;

    app.innerHTML = html;
    Auth.applyRole();
    Utils.setHead(route.metaTitle || route.title + ' | Emir Sijerčić', route.metaDescription);
    Utils.applyTheme(route.theme);
    markActiveLink(known ? parsed.name : '');
    window.scrollTo({ top: 0, behavior: 'instant' });
    app.focus({ preventScroll: true });

    if (route.controller && typeof route.controller.init === 'function') {
      cleanup = route.controller.init(app, parsed.param) || null;
    }

    const nav = document.getElementById('mainNav');
    if (nav && nav.classList.contains('show')) bootstrap.Collapse.getOrCreateInstance(nav).hide();
  }

  window.Router = {
    canReturnTo: function (name) {
      const route = Object.prototype.hasOwnProperty.call(routes, name) && name !== 'notfound' ? routes[name] : null;
      return route !== null && !route.guest && (!route.roles || Auth.hasRole(route.roles));
    }
  };

  window.addEventListener('hashchange', render);
  render();
})();