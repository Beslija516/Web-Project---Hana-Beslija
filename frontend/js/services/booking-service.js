// Requests for bookings
const BookingService = {
  getAll: function (onSuccess, onError) {
    RestClient.get('bookings', onSuccess, onError);
  },
  getByStatus: function (status, onSuccess, onError) {
    RestClient.get('bookings?status=' + encodeURIComponent(status), onSuccess, onError);
  },
  create: function (data, onSuccess, onError) {
    RestClient.post('bookings', data, onSuccess, onError);
  },
  update: function (id, data, onSuccess, onError) {
    RestClient.put('bookings/' + id, data, onSuccess, onError);
  },
  remove: function (id, onSuccess, onError) {
    RestClient.delete('bookings/' + id, onSuccess, onError);
  },
  changeStatus: function (id, status, onSuccess, onError) {
    RestClient.patch('bookings/' + id + '/status', { status: status }, onSuccess, onError);
  },
  sendEmail: function (id, message, onSuccess, onError) {
    RestClient.post('bookings/' + id + '/email', { message: message }, onSuccess, onError);
  }
};
