const PricingController = {
  init: function (root) {
    let alive = true;
    PricingService.getAll(function (items) {
      if (alive) root.querySelector('#pricing-list').innerHTML = Utils.pricingCards(items, false);
    });
    Utils.photoCollage(root);
    return function () { alive = false; };
  }
};
