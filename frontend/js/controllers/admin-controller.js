const AdminController = {
  init: function (root) {
    const e = Utils.escape;
    const me = Auth.getUser();
    let alive = true;

    function loadUsers() {
      UserService.getAll(function (users) {
        if (!alive) return;
        root.querySelector('#stat-users').textContent = users.length;
        root.querySelector('#admin-users').innerHTML = users.map(function (u) {
          const isAdmin = u.role === Constants.ROLES.ADMIN;
          const banned = u.status === 'banned';
          const role = isAdmin
            ? '<span class="role-badge">Admin</span>'
            : '<select class="form-select form-select-sm" data-role-id="' + e(u.id) + '" aria-label="Uloga">' +
              ['client', 'photographer'].map(function (r) {
                return '<option value="' + r + '"' + (u.role === r ? ' selected' : '') + '>' + Utils.ROLE_NAMES[r] + '</option>';
              }).join('') + '</select>';
          return '<tr><td>' + e(u.name) + (Number(u.id) === Number(me.id) ? ' <span class="text-dim">(ti)</span>' : '') + '</td>' +
            '<td>' + e(u.email) + '</td><td>' + role + '</td>' +
            '<td>' + e(Utils.formatDate(u.created_at)) + '</td><td>' + Utils.statusBadge(u.status) + '</td>' +
            '<td class="text-end text-nowrap">' + (isAdmin ? '' :
              '<button class="btn btn-sm btn-ghost rounded-pill" data-ban="' + e(u.id) + '" data-to="' + (banned ? 'active' : 'banned') + '">' + (banned ? 'Odblokiraj' : 'Blokiraj') + '</button> ' +
              '<button class="btn btn-sm btn-danger-soft rounded-pill" data-delete-user="' + e(u.id) + '" data-name="' + e(u.name) + '"><i class="bi bi-trash"></i></button>') +
            '</td></tr>';
        }).join('') || Utils.empty(6, 'Nema korisnika.');
        Utils.labelCells(root.querySelector('#admin-users'));
      });
    }

    function loadReviews() {
      ReviewService.getAll(function (reviews) {
        if (!alive) return;
        root.querySelector('#stat-reviews').textContent = reviews.length;
        root.querySelector('#admin-reviews').innerHTML = reviews.map(function (r) {
          return '<tr><td>' + e(r.user_name) + '</td>' +
            '<td class="text-nowrap"><span class="stars">' + Utils.stars(r.rating) + '</span></td>' +
            '<td>' + e(r.comment) + '</td>' +
            '<td class="text-nowrap">' + e(Utils.formatDate(r.created_at)) + '</td>' +
            '<td class="text-end text-nowrap">' +
            '<button class="btn btn-sm btn-danger-soft rounded-pill" data-delete-review="' + e(r.id) + '"><i class="bi bi-trash"></i></button>' +
            '</td></tr>';
        }).join('') || Utils.empty(5, 'Nema recenzija.');
        Utils.labelCells(root.querySelector('#admin-reviews'));
      });
    }

    function loadLogs() {
      const file = root.querySelector('#log-file').value;
      LogService.getLatest(file, function (entries) {
        if (!alive) return;
        root.querySelector('#admin-logs').innerHTML = entries.map(function (entry) {
          const m = entry.message.match(/^(GET|POST|PUT|PATCH|DELETE|OPTIONS|HEAD) (\S+) (\d{3}) user=(\S+) role=(\S+) ?(.*)$/);
          const cells = m ? [m[1], m[2], m[3], m[4] + ' / ' + m[5], m[6]] : ['', '', '', '', entry.message];
          return '<tr><td class="text-nowrap mono">' + e(entry.time) + '</td><td>' +
            '<span class="badge rounded-pill ' + (entry.level === 'ERROR' ? 'status-bad' : 'status-ok') + '">' + e(entry.level) + '</span></td>' +
            cells.map(function (c) { return '<td class="small">' + e(c) + '</td>'; }).join('') + '</tr>';
        }).join('') || Utils.empty(7, 'Log je prazan.');
      });
    }

    root.querySelector('#admin-users').addEventListener('change', function (ev) {
      const select = ev.target.closest('[data-role-id]');
      if (!select) return;
      UserService.changeRole(select.getAttribute('data-role-id'), select.value, function (u) {
        Utils.toast(u.name + ' je sada: ' + Utils.ROLE_NAMES[u.role]);
        loadUsers();
      }, function (message) {
        Utils.toast(message);
        loadUsers();
      });
    });

    root.querySelector('#admin-users').addEventListener('click', function (ev) {
      const ban = ev.target.closest('[data-ban]');
      const del = ev.target.closest('[data-delete-user]');
      if (ban) {
        UserService.changeStatus(ban.getAttribute('data-ban'), ban.getAttribute('data-to'), function (u) {
          Utils.toast(u.name + ': ' + Utils.STATUS[u.status][0]);
          loadUsers();
        });
      }
      if (del) {
        Utils.confirm('Trajno obrisati korisnika ' + del.getAttribute('data-name') + '? Brišu se i njegovi zahtjevi i recenzija.', function () {
          UserService.remove(del.getAttribute('data-delete-user'), function (res) {
            Utils.toast(res.message);
            loadUsers();
            loadReviews();
          });
        });
      }
    });

    root.querySelector('#admin-reviews').addEventListener('click', function (ev) {
      const del = ev.target.closest('[data-delete-review]');
      if (del) {
        Utils.confirm('Obrisati ovu recenziju?', function () {
          ReviewService.remove(del.getAttribute('data-delete-review'), function (res) {
            Utils.toast(res.message);
            loadReviews();
          });
        });
      }
    });

    const userForm = root.querySelector('#admin-user-form');
    Utils.strongPassword(root.querySelector('#au-pass'));
    userForm.addEventListener('submit', function (ev) {
      ev.preventDefault();
      if (!Utils.validate(userForm)) return;
      const button = userForm.querySelector('[type=submit]');
      Utils.busy(button, true);
      UserService.create(Utils.formData(userForm), function (u) {
        Utils.busy(button, false);
        Utils.toast('Korisnik ' + u.name + ' je dodan.');
        userForm.reset();
        userForm.classList.remove('was-validated');
        loadUsers();
      }, function (message) {
        Utils.busy(button, false);
        Utils.toast(message);
      });
    });

    root.querySelector('#log-file').addEventListener('change', loadLogs);
    root.querySelector('#log-refresh').addEventListener('click', loadLogs);

    loadUsers();
    loadReviews();
    loadLogs();

    return function () { alive = false; };
  }
};