// Requests for login, registration and the own account
const AuthService = {
  login: function (data, onSuccess, onError) {
    RestClient.post('auth/login', data, onSuccess, onError);
  },
  register: function (data, onSuccess, onError) {
    RestClient.post('auth/register', data, onSuccess, onError);
  },
  forgotPassword: function (data, onSuccess, onError) {
    RestClient.post('auth/forgot-password', data, onSuccess, onError);
  },
  resetPassword: function (data, onSuccess, onError) {
    RestClient.post('auth/reset-password', data, onSuccess, onError);
  },
  me: function (onSuccess, onError) {
    RestClient.get('auth/me', onSuccess, onError);
  },
  changePassword: function (data, onSuccess, onError) {
    RestClient.put('auth/password', data, onSuccess, onError);
  }
};
