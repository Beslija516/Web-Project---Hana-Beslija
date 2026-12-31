// Requests for users
const UserService = {
  getAll: function (onSuccess, onError) {
    RestClient.get('users', onSuccess, onError);
  },
  getClients: function (onSuccess, onError) {
    RestClient.get('users?role=client', onSuccess, onError);
  },
  create: function (data, onSuccess, onError) {
    RestClient.post('users', data, onSuccess, onError);
  },
  update: function (id, data, onSuccess, onError) {
    RestClient.put('users/' + id, data, onSuccess, onError);
  },
  remove: function (id, onSuccess, onError) {
    RestClient.delete('users/' + id, onSuccess, onError);
  },
  uploadAvatar: function (id, formData, onSuccess, onError) {
    RestClient.upload('users/' + id + '/avatar', formData, onSuccess, onError);
  },
  changeStatus: function (id, status, onSuccess, onError) {
    RestClient.patch('users/' + id + '/status', { status: status }, onSuccess, onError);
  },
  changeRole: function (id, role, onSuccess, onError) {
    RestClient.patch('users/' + id + '/role', { role: role }, onSuccess, onError);
  }
};
