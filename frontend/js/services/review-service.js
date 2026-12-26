// Requests for reviews
const ReviewService = {
  getAll: function (onSuccess, onError) {
    RestClient.get('reviews', onSuccess, onError);
  },
  getSummary: function (onSuccess, onError) {
    RestClient.get('reviews/summary', onSuccess, onError);
  },
  getMine: function (onSuccess, onError) {
    RestClient.get('reviews/mine', onSuccess, onError);
  },
  create: function (data, onSuccess, onError) {
    RestClient.post('reviews', data, onSuccess, onError);
  },
  update: function (id, data, onSuccess, onError) {
    RestClient.put('reviews/' + id, data, onSuccess, onError);
  },
  remove: function (id, onSuccess, onError) {
    RestClient.delete('reviews/' + id, onSuccess, onError);
  }
};
