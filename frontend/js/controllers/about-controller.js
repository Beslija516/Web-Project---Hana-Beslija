const AboutController = {
  init: function (root) {
    let alive = true;

    function yearsLabel(n) {
      const lastTwo = n % 100;
      const last = n % 10;
      return last >= 2 && last <= 4 && (lastTwo < 12 || lastTwo > 14) ? 'godine iskustva' : 'godina iskustva';
    }

    AboutService.get(function (about) {
      if (!alive) return;
      const years = Number(about.years_experience);
      root.querySelector('#about-bio').innerHTML = Utils.paragraphs(about.bio) || '<p class="text-dim">Biografija još nije unesena.</p>';
      root.querySelector('#about-years').textContent = years;
      root.querySelector('#about-years-label').textContent = yearsLabel(years);
      if (about.photo_path) {
        root.querySelector('#about-photo').innerHTML = '<img class="w-100 h-100 object-fit-cover" src="' +
          Utils.escape(Utils.imagePath(about.photo_path)) + '" alt="Emir Sijerčić, fotograf iz Sarajeva">';
      }
    }, function (message) {
      root.querySelector('#about-bio').innerHTML = '<p class="text-dim">' + Utils.escape(message) + '</p>';
    });

    Utils.photoCollage(root);
    return function () { alive = false; };
  }
};