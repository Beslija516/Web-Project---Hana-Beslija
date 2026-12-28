const Auth = {
  saveToken: function (token) {
    localStorage.setItem(Constants.TOKEN_KEY, token);
  },

  getToken: function () {
    return localStorage.getItem(Constants.TOKEN_KEY);
  },

  getUser: function () {
    const token = Auth.getToken();
    if (!token) return null;
    try {
      const base64 = token.split('.')[1].replace(/-/g, '+').replace(/_/g, '/');
      const bytes = Uint8Array.from(atob(base64), function (c) { return c.charCodeAt(0); });
      const payload = JSON.parse(new TextDecoder().decode(bytes));
      if (!payload.exp || payload.exp * 1000 < Date.now()) {
        Auth.clear();
        return null;
      }
      return payload.user;
    } catch (e) {
      Auth.clear();
      return null;
    }
  },

  role: function () {
    const user = Auth.getUser();
    return user ? user.role : 'guest';
  },

  isLoggedIn: function () {
    return Auth.getUser() !== null;
  },

  hasRole: function (roles) {
    return roles.indexOf(Auth.role()) !== -1;
  },

  isStaff: function () {
    return Auth.hasRole(Constants.STAFF);
  },

  clear: function () {
    localStorage.removeItem(Constants.TOKEN_KEY);
    Auth.applyRole();
  },

  logout: function () {
    Auth.clear();
    Utils.toast('Odjava je uspjela.');
    window.location.hash = '#login';
  },

  applyRole: function () {
    const user = Auth.getUser();
    const role = user ? user.role : 'guest';

    document.querySelectorAll('[data-auth]').forEach(function (el) {
      el.classList.toggle('d-none', el.getAttribute('data-auth') !== (user ? 'user' : 'guest'));
    });
    document.querySelectorAll('[data-role]').forEach(function (el) {
      el.classList.toggle('d-none', el.getAttribute('data-role').split(' ').indexOf(role) === -1);
    });
    const name = document.getElementById('nav-user-name');
    if (name) name.textContent = user ? user.name.split(' ')[0] : 'Moj profil';
  }
};

document.getElementById('nav-logout').addEventListener('click', Auth.logout);
Auth.applyRole();
