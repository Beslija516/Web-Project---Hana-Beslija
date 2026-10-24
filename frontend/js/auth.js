// auth.js - sakriva dugmad u navbaru zavisno od toga ko je prijavljen
// za sada niko nije prijavljen (guest). u M4 uloga dolazi iz JWT tokena nakon prijave

(function () {
  function currentRole() {
    try { return localStorage.getItem('role') || 'guest'; } catch (e) { return 'guest'; }
  }

  function applyRole() {
    const role = currentRole();
    const loggedIn = role !== 'guest';

    // sta se vidi po ulogama
    document.querySelectorAll('[data-auth]').forEach(function (el) {
      const show = el.getAttribute('data-auth') === (loggedIn ? 'user' : 'guest');
      el.classList.toggle('d-none', !show);
    });

    document.querySelectorAll('[data-role]').forEach(function (el) {
      const allowed = el.getAttribute('data-role').split(' ');
      el.classList.toggle('d-none', allowed.indexOf(role) === -1);
    });
  }

  window.Auth = { currentRole: currentRole, applyRole: applyRole };
  applyRole();
})();