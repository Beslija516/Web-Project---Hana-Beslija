const AboutPage = {
  init: function (root) {
    let alive = true;
    RestClient.get('about', function (about) {
      if (!alive) return;
      root.querySelector('#about-bio').innerHTML = Utils.paragraphs(about.bio) || '<p class="text-dim">Biografija još nije unesena.</p>';
      root.querySelector('#about-years').textContent = about.years_experience;
      root.querySelector('#about-events').textContent = about.events_count;
      root.querySelector('#about-clients').textContent = about.clients_count;
      if (about.photo_path) {
        root.querySelector('#about-photo').innerHTML = '<img class="w-100 h-100 object-fit-cover" src="' +
          Utils.escape(Utils.imagePath(about.photo_path)) + '" alt="Emir Sijerčić">';
      }
    }, function (message) {
      root.querySelector('#about-bio').innerHTML = '<p class="text-dim">' + Utils.escape(message) + '</p>';
    });
    RestClient.get('themes', function (themes) {
      if (!alive) return;
      root.querySelector('#about-themes').innerHTML = themes.map(function (t) {
        return '<div class="col-sm-6 col-lg-3"><a class="card-panel p-4 h-100 d-block text-decoration-none" href="#galleries/' + Utils.escape(encodeURIComponent(t.slug)) + '">' +
          '<i class="bi bi-camera fs-2" data-color="' + Utils.escape(t.color) + '"></i>' +
          '<h3 class="fs-4 mt-3 text-white">' + Utils.escape(t.category_name) + '</h3>' +
          '<p class="text-soft mb-0">' + Utils.escape(t.description || '') + '</p></a></div>';
      }).join('');
      root.querySelectorAll('#about-themes [data-color]').forEach(function (icon) { icon.style.color = icon.getAttribute('data-color'); });
    });

    return function () { alive = false; };
  }
};
