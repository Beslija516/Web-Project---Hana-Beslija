const HomePage = {
  init: function (root) {
    const e = Utils.escape;
    const state = { alive: true, timer: null, index: 0, slides: [] };

    function show(n) {
      const slides = root.querySelectorAll('.hero-slide');
      const dots = root.querySelectorAll('[data-slide]');
      if (slides.length === 0) return;
      state.index = (n + slides.length) % slides.length;
      slides.forEach(function (s, i) { s.classList.toggle('active', i === state.index); });
      dots.forEach(function (d, i) { d.classList.toggle('active', i === state.index); });
      const slide = state.slides[state.index];
      Utils.applyTheme(slide.slug, slide.color);
    }

    function renderHero(slides) {
      state.slides = slides.slice(0, 4);
      root.querySelector('#hero-media').innerHTML = state.slides.map(function (s) {
        return '<img class="hero-slide" src="' + e(Utils.imagePath(s.path)) + '" alt="">';
      }).join('');
      root.querySelector('#hero-dock').innerHTML = state.slides.map(function (s, i) {
        return '<div class="col-6 col-md-3"><button type="button" data-slide="' + i + '" class="mono">' +
          String(i + 1).padStart(2, '0') + ' ' + e(s.category_name) + '</button></div>';
      }).join('');
      root.querySelectorAll('[data-slide]').forEach(function (d) {
        d.addEventListener('click', function () { show(Number(d.getAttribute('data-slide'))); });
      });
      show(0);
      if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches && state.slides.length > 1) {
        state.timer = setInterval(function () { show(state.index + 1); }, 6500);
      }
    }

    function renderThemes(themes) {
      root.querySelector('#home-themes').innerHTML = themes.map(function (t) {
        return '<div class="col-6 col-lg-3">' +
          '<a class="theme-card" href="#galleries/' + e(encodeURIComponent(t.slug)) + '" data-color="' + e(t.color) + '">' +
          '<span class="bar"></span>' +
          (t.cover_path ? '<img src="' + e(Utils.thumbPath(t.cover_path)) + '" alt="' + e(t.category_name) + '" loading="lazy">' : '') +
          '<span class="label"><strong>' + e(t.category_name) + '</strong><span class="mono">' + String(t.photo_count).padStart(2, '0') + '</span></span>' +
          '</a></div>';
      }).join('') || '<p class="text-dim">Još nema galerija.</p>';
      root.querySelectorAll('.theme-card[data-color]').forEach(function (card) {
        card.style.setProperty('--c', card.getAttribute('data-color'));
      });
      root.querySelector('#home-services').innerHTML = themes.filter(function (t) { return t.description; }).map(function (t) {
        return '<div class="col-md-6"><article class="card-panel service-card p-4 h-100">' + Utils.themeIcon(t.slug) +
          '<h3 class="fs-4">' + e(t.category_name) + '</h3>' +
          '<p class="text-soft mb-0">' + e(t.description) + '</p>' +
          '</article></div>';
      }).join('') || '<p class="text-dim">Usluge još nisu unesene.</p>';
    }

    RestClient.get('photos?featured=1', function (photos) {
      if (!state.alive) return;
      if (photos.length > 0) {
        renderHero(photos);
        return;
      }
      RestClient.get('themes', function (themes) {
        if (!state.alive) return;
        renderHero(themes.filter(function (t) { return t.cover_path; }).map(function (t) {
          return { path: t.cover_path, slug: t.slug, color: t.color, category_name: t.category_name };
        }));
      });
    });

    RestClient.get('themes', function (themes) {
      if (state.alive) renderThemes(themes);
    });

    RestClient.get('announcements', function (items) {
      if (!state.alive) return;
      root.querySelector('#home-news').innerHTML = items.slice(0, 6).map(function (a) {
        return '<div class="col-md-4"><article class="card-panel p-4 h-100">' +
          '<span class="mono text-dim">' + e(Utils.formatDate(a.created_at)) + '</span>' +
          '<h3 class="fs-4 mt-2">' + e(a.title) + '</h3>' +
          '<p class="text-soft mb-0">' + e(a.content) + '</p>' +
          '</article></div>';
      }).join('') || '<p class="text-dim">Trenutno nema najava.</p>';
    });

    RestClient.get('reviews/summary', function (summary) {
      if (!state.alive) return;
      root.querySelector('#home-rev-stars').innerHTML = Utils.stars(summary.average);
      root.querySelector('#home-rev-score').textContent = summary.count > 0
        ? String(summary.average).replace('.', ',') + ' / 5 (' + summary.count + ')'
        : 'još nema ocjena';
    });

    return function () {
      state.alive = false;
      if (state.timer) clearInterval(state.timer);
    };
  }
};