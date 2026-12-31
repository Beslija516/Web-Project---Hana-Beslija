// Requests for the about page
const AboutService = {
  get: function (onSuccess, onError) {
    RestClient.get('about', onSuccess, onError);
  },
  update: function (data, onSuccess, onError) {
    RestClient.put('about', data, onSuccess, onError);
  },
  uploadPhoto: function (formData, onSuccess, onError) {
    RestClient.upload('about/photo', formData, onSuccess, onError);
  }
};
