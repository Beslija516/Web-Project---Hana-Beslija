// Requests for the price list
const PricingService = {
  getAll: function (onSuccess, onError) {
    RestClient.get('pricing-list', onSuccess, onError);
  },
  create: function (data, onSuccess, onError) {
    RestClient.post('pricing-list', data, onSuccess, onError);
  },
  update: function (id, data, onSuccess, onError) {
    RestClient.put('pricing-list/' + id, data, onSuccess, onError);
  },
  remove: function (id, onSuccess, onError) {
    RestClient.delete('pricing-list/' + id, onSuccess, onError);
  }
};
