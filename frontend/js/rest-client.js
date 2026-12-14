const RestClient = {
  PUBLIC_URLS: ['auth/login', 'auth/register', 'auth/forgot-password', 'auth/reset-password'],

  request: function (method, url, data, onSuccess, onError) {
    RestClient.send({
      url: Constants.API_BASE_URL + url,
      type: method,
      contentType: 'application/json',
      data: data ? JSON.stringify(data) : undefined
    }, url, onSuccess, onError);
  },

  upload: function (url, formData, onSuccess, onError) {
    RestClient.send({
      url: Constants.API_BASE_URL + url,
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false
    }, url, onSuccess, onError);
  },

  send: function (options, url, onSuccess, onError) {
    options.dataType = 'json';
    options.timeout = 20000;
    options.beforeSend = function (xhr) {
      const token = Auth.getToken();
      if (token) xhr.setRequestHeader('Authorization', 'Bearer ' + token);
    };
    options.success = function (response) {
      if (onSuccess) onSuccess(response);
    };
    options.error = function (xhr) {
      RestClient.handleError(xhr, url, onError);
    };
    $.ajax(options);
  },

  get: function (url, onSuccess, onError) {
    RestClient.request('GET', url, null, onSuccess, onError);
  },
  post: function (url, data, onSuccess, onError) {
    RestClient.request('POST', url, data, onSuccess, onError);
  },
  put: function (url, data, onSuccess, onError) {
    RestClient.request('PUT', url, data, onSuccess, onError);
  },
  patch: function (url, data, onSuccess, onError) {
    RestClient.request('PATCH', url, data, onSuccess, onError);
  },
  delete: function (url, onSuccess, onError) {
    RestClient.request('DELETE', url, null, onSuccess, onError);
  },

  handleError: function (xhr, url, onError) {
    const message = (xhr.responseJSON && xhr.responseJSON.error)
      || (xhr.status === 0 ? 'Server nije dostupan. Da li je backend pokrenut?' : 'Neočekivana greška (' + xhr.status + ').');

    if (xhr.status === 401 && RestClient.PUBLIC_URLS.indexOf(url) === -1) {
      Auth.clear();
      Utils.toast('Sesija je istekla. Prijavite se ponovo.');
      sessionStorage.setItem('return_to', location.hash.replace(/^#\/?/, '').split('/')[0]);
      window.location.hash = '#login';
      return;
    }
    if (xhr.status === 403) {
      Utils.toast(message || 'Nemate dozvolu za ovu radnju.');
      if (message === 'Vaš račun je blokiran.') {
        Auth.clear();
        window.location.hash = '#login';
      }
      if (onError) onError(message, xhr);
      return;
    }
    if (onError) {
      onError(message, xhr);
    } else {
      Utils.toast(message);
    }
  }
};
