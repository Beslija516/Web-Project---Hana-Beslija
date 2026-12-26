// Requests for the logs (admin)
const LogService = {
  getLatest: function (file, onSuccess, onError) {
    RestClient.get('log-entries?file=' + encodeURIComponent(file), onSuccess, onError);
  }
};
