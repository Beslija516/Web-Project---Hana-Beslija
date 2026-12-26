// Requests for announcements
const AnnouncementService = {
  getActive: function (onSuccess, onError) {
    RestClient.get('announcements', onSuccess, onError);
  },
  getAll: function (onSuccess, onError) {
    RestClient.get('announcements/all', onSuccess, onError);
  },
  create: function (data, onSuccess, onError) {
    RestClient.post('announcements', data, onSuccess, onError);
  },
  update: function (id, data, onSuccess, onError) {
    RestClient.put('announcements/' + id, data, onSuccess, onError);
  },
  remove: function (id, onSuccess, onError) {
    RestClient.delete('announcements/' + id, onSuccess, onError);
  }
};
