const PricingController = {
  init: function (root) {
    let alive = true;
    PricingService.getAll(function (items) {
      if (alive) root.querySelector('#pricing-list').innerHTML = Utils.pricingCards(items, false);
    });
    // 24 small photos behind the packages, in a different order every time
    PhotoService.getAll(function (photos) {
      if (!alive || photos.length === 0) return;
      // only photos that have a small version, so the background loads fast
      const small = photos.filter(function (p) { return /-l\.jpg$/.test(p.path); });
      const shuffled = (small.length > 0 ? small : photos).slice().sort(function () { return Math.random() - 0.5; });
      let tiles = '';
      for (let i = 0; i < 24; i++) {
        tiles += '<img src="' + Utils.escape(Utils.thumbPath(shuffled[i % shuffled.length].path)) + '" alt="">';
      }
      root.querySelector('#pricing-collage').innerHTML = tiles;
    });
    return function () { alive = false; };
  }
};
