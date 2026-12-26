// Requests for themes (galleries)
const ThemeService = {
  getAll: function (onSuccess, onError) {
    RestClient.get('themes', onSuccess, onError);
  },
  create: function (data, onSuccess, onError) {
    RestClient.post('themes', data, onSuccess, onError);
  },
  update: function (id, data, onSuccess, onError) {
    RestClient.put('themes/' + id, data, onSuccess, onError);
  },
  remove: function (id, onSuccess, onError) {
    RestClient.delete('themes/' + id, onSuccess, onError);
  }
};
