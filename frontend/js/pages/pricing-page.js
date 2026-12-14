const PricingPage = {
  init: function (root) {
    let alive = true;
    RestClient.get('pricing-list', function (items) {
      if (alive) root.querySelector('#pricing-list').innerHTML = Utils.pricingCards(items, false);
    });
    return function () { alive = false; };
  }
};
