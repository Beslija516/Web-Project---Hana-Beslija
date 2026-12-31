// Requests for photos
const PhotoService = {
  getAll: function (onSuccess, onError) {
    RestClient.get('photos', onSuccess, onError);
  },
  getFeatured: function (onSuccess, onError) {
    RestClient.get('photos?featured=1', onSuccess, onError);
  },
  upload: function (formData, onSuccess, onError) {
    RestClient.upload('photos', formData, onSuccess, onError);
  },
  update: function (id, data, onSuccess, onError) {
    RestClient.put('photos/' + id, data, onSuccess, onError);
  },
  remove: function (id, onSuccess, onError) {
    RestClient.delete('photos/' + id, onSuccess, onError);
  }
};
