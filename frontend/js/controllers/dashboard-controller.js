const DashboardController = {
  init: function (root) {
    const e = Utils.escape;
    const lists = { bookings: [], photos: [], themes: [], pricing: [], news: [], users: [] };
    let bookingStatus = '';
    let photoTheme = '';
    let alive = true;
    const isAdmin = Auth.role() === Constants.ROLES.ADMIN;
    const messageEl = root.querySelector('#message-modal');
    document.body.appendChild(messageEl);
    const messageModal = new bootstrap.Modal(messageEl);
    const messageForm = messageEl.querySelector('#message-form');

    function editableForm(form, service, addLabel, reload) {
      const saveButton = form.querySelector('[data-save]');
      const cancelButton = form.querySelector('[data-cancel-edit]');

      function reset() {
        form.reset();
        form.classList.remove('was-validated');
        form.querySelector('[name=id]').value = '';
        saveButton.textContent = addLabel;
        cancelButton.classList.add('d-none');
      }

      cancelButton.addEventListener('click', reset);

      form.addEventListener('submit', function (ev) {
        ev.preventDefault();
        if (!Utils.validate(form)) return;
        const data = Utils.formData(form);
        const id = data.id;
        delete data.id;
        const setBusy = function (isBusy) {
          Utils.busy(saveButton, isBusy);
          cancelButton.disabled = isBusy;
        };
        const done = function () {
          setBusy(false);
          Utils.toast(id ? 'Izmjene su sačuvane.' : 'Dodano.');
          reset();
          reload();
        };
        const failed = function (message) {
          setBusy(false);
          Utils.toast(message);
        };
        setBusy(true);
        if (id) service.update(id, data, done, failed);
        else service.create(data, done, failed);
      });

      return {
        edit: function (row) {
          Utils.fillForm(form, row);
          saveButton.textContent = 'Sačuvaj';
          cancelButton.classList.remove('d-none');
          form.scrollIntoView({ behavior: 'smooth', block: 'center' });
        },
        reset: reset
      };
    }

    function find(list, id) {
      return list.find(function (x) { return String(x.id) === String(id); });
    }

    function actions(id) {
      return '<td class="text-end text-nowrap">' +
        '<button class="btn btn-sm btn-ghost rounded-pill" data-edit="' + e(id) + '">Uredi</button> ' +
        '<button class="btn btn-sm btn-danger-soft rounded-pill" data-delete="' + e(id) + '">Obriši</button></td>';
    }

    function bindTable(tbody, list, editor, service, label, reload) {
      tbody.addEventListener('click', function (ev) {
        const edit = ev.target.closest('[data-edit]');
        const del = ev.target.closest('[data-delete]');
        if (edit) editor.edit(find(lists[list], edit.getAttribute('data-edit')));
        if (del) {
          Utils.confirm('Obrisati ' + label + '?', function () {
            service.remove(del.getAttribute('data-delete'), function (res) {
              Utils.toast(res.message);
              reload();
            });
          });
        }
      });
    }

    function loadBookings() {
      const showBookings = function (list) {
        if (!alive) return;
        lists.bookings = list;
        root.querySelector('#dash-bookings').innerHTML = list.map(function (b) {
          return '<tr><td>' + e(b.client_name) + '</td>' +
            '<td><a href="mailto:' + e(b.client_email) + '">' + e(b.client_email) + '</a><br><span class="text-dim small">' + e(b.client_phone || '') + '</span></td>' +
            '<td class="text-nowrap">' + e(Utils.formatDateTime(b.event_datetime)) + '<br><span class="text-dim small">' + Utils.hours(b.duration_hours) + '</span></td>' +
            '<td>' + e(b.service_name || '—') + '</td>' +
            '<td>' + e(b.location) + (b.requirements ? '<br><span class="text-dim small">' + e(b.requirements) + '</span>' : '') + '</td>' +
            '<td class="text-nowrap">' + e(Utils.money(b.budget)) + '</td>' +
            '<td>' + Utils.statusBadge(b.status) + '</td>' +
            '<td class="text-end text-nowrap">' +
            (b.status !== 'accepted' ? '<button class="btn btn-sm btn-accent rounded-pill" data-status-id="' + e(b.id) + '" data-to="accepted">Prihvati</button> ' : '') +
            (b.status !== 'rejected' ? '<button class="btn btn-sm btn-danger-soft rounded-pill" data-status-id="' + e(b.id) + '" data-to="rejected">Odbij</button> ' : '') +
            '<button class="btn btn-sm btn-ghost rounded-pill" data-email="' + e(b.id) + '" title="Pošalji poruku" aria-label="Pošalji poruku"><i class="bi bi-envelope"></i></button>' +
            (isAdmin ? ' <button class="btn btn-sm btn-danger-soft rounded-pill" data-delete-booking="' + e(b.id) + '" title="Obriši"><i class="bi bi-trash"></i></button>' : '') +
            '</td></tr>';
        }).join('') || Utils.empty(8, 'Nema zahtjeva.');
        Utils.labelCells(root.querySelector('#dash-bookings'));
      };
      if (bookingStatus) BookingService.getByStatus(bookingStatus, showBookings);
      else BookingService.getAll(showBookings);
      BookingService.getByStatus('pending', function (list) {
        if (alive) root.querySelector('#stat-pending').textContent = list.length;
      });
    }

    root.querySelector('#booking-filter').addEventListener('click', function (ev) {
      const chip = ev.target.closest('[data-status]');
      if (!chip) return;
      bookingStatus = chip.getAttribute('data-status');
      root.querySelectorAll('#booking-filter [data-status]').forEach(function (c) { c.classList.toggle('active', c === chip); });
      loadBookings();
    });

    root.querySelector('#dash-bookings').addEventListener('click', function (ev) {
      const statusButton = ev.target.closest('[data-status-id]');
      const emailButton = ev.target.closest('[data-email]');
      const deleteButton = ev.target.closest('[data-delete-booking]');
      if (deleteButton) {
        Utils.confirm('Trajno obrisati ovaj zahtjev?', function () {
          BookingService.remove(deleteButton.getAttribute('data-delete-booking'), function (res) {
            Utils.toast(res.message);
            loadBookings();
          });
        });
      }
      if (statusButton) {
        BookingService.changeStatus(statusButton.getAttribute('data-status-id'), statusButton.getAttribute('data-to'), function (b) {
          Utils.toast('Status: ' + Utils.STATUS[b.status][0] + '. ' + (b.email_sent ? 'Klijent je dobio email.' : 'Email nije poslan (Mailtrap nije dostupan).'));
          loadBookings();
        });
      }
      if (emailButton) {
        const booking = find(lists.bookings, emailButton.getAttribute('data-email'));
        messageForm.reset();
        messageForm.classList.remove('was-validated');
        messageForm.dataset.id = booking.id;
        messageForm.querySelector('#message-to').textContent = booking.client_name + ' (' + booking.client_email + ')';
        messageForm.querySelector('#message-booking').textContent = Utils.formatDateTime(booking.event_datetime) + ', ' + booking.location;
        messageModal.show();
      }
    });

    messageForm.addEventListener('submit', function (ev) {
      ev.preventDefault();
      if (!Utils.validate(messageForm)) return;
      const sendButton = messageForm.querySelector('[type=submit]');
      Utils.busy(sendButton, true);
      BookingService.sendEmail(messageForm.dataset.id, Utils.formData(messageForm).message, function (res) {
        Utils.busy(sendButton, false);
        messageModal.hide();
        Utils.toast('Email je poslan na ' + res.to + '.');
      }, function (message) {
        Utils.busy(sendButton, false);
        Utils.toast(message);
      });
    });

    function renderPhotos() {
      const visible = lists.photos.filter(function (p) { return !photoTheme || String(p.theme_id) === photoTheme; });
      root.querySelector('#dash-photos').innerHTML = visible.map(function (p) {
        const featured = Number(p.is_featured) === 1;
        return '<div class="col-6 col-md-4 col-lg-3"><div class="p-item' + (featured ? ' featured' : '') + '">' +
          '<button type="button" class="p-star" data-star="' + e(p.id) + '" title="Slideshow"><i class="bi bi-star' + (featured ? '-fill' : '') + '"></i></button>' +
          '<img src="' + e(Utils.thumbPath(p.path)) + '" alt="' + e(p.title) + '" loading="lazy">' +
          '<div class="p-body"><span class="small text-truncate">' + e(p.title) + ' <span class="text-dim">· ' + e(p.category_name) + '</span></span>' +
          '<span class="text-nowrap"><button class="btn btn-sm btn-ghost rounded-pill" data-edit="' + e(p.id) + '"><i class="bi bi-pencil"></i></button> ' +
          '<button class="btn btn-sm btn-danger-soft rounded-pill" data-delete="' + e(p.id) + '"><i class="bi bi-trash"></i></button></span></div>' +
          '</div></div>';
      }).join('') || '<p class="text-dim">Nema fotografija.</p>';
    }

    function loadPhotos() {
      PhotoService.getAll(function (list) {
        if (!alive) return;
        lists.photos = list;
        renderPhotos();
      });
    }

    const photoForm = root.querySelector('#photo-form');
    const photoFile = root.querySelector('#ph-file');
    const photoFolder = root.querySelector('#ph-folder');
    const photoSelected = root.querySelector('#ph-selected');
    const photoReport = root.querySelector('#ph-report');
    const photoSave = photoForm.querySelector('[data-save]');
    const photoCancel = photoForm.querySelector('[data-cancel-edit]');
    const IMAGE_TYPES = ['image/jpeg', 'image/png', 'image/webp'];
    const MAX_SIZE = 8 * 1024 * 1024;
    let selectedFiles = [];

    function chooseFiles(fileList, fromFolder) {
      const all = Array.prototype.slice.call(fileList);
      selectedFiles = all.filter(function (f) { return IMAGE_TYPES.indexOf(f.type) !== -1; });
      const skipped = all.length - selectedFiles.length;
      photoSelected.textContent = selectedFiles.length === 0 ? '' :
        'Izabrano fotografija: ' + selectedFiles.length +
        (skipped > 0 ? ' (preskočeno ' + skipped + ' fajlova koji nisu slike)' : '');
      if (fromFolder) photoFile.value = '';
      else photoFolder.value = '';
    }

    photoFile.addEventListener('change', function () { chooseFiles(photoFile.files, false); });
    photoFolder.addEventListener('change', function () { chooseFiles(photoFolder.files, true); });

    function resetPhotoForm() {
      photoForm.reset();
      photoForm.classList.remove('was-validated');
      photoForm.querySelector('[name=id]').value = '';
      photoFile.disabled = false;
      photoFolder.disabled = false;
      selectedFiles = [];
      photoSelected.textContent = '';
      photoSave.textContent = 'Dodaj';
      photoCancel.classList.add('d-none');
    }
    photoCancel.addEventListener('click', resetPhotoForm);

    function titleFromFile(name) {
      const title = name.replace(/\.[^.]+$/, '').replace(/[_-]+/g, ' ').trim();
      return (title || 'Fotografija').substring(0, 150);
    }

    function uploadAll(fields) {
      const files = selectedFiles.slice();
      const failed = [];
      photoReport.classList.add('d-none');

      function next(index) {
        if (index >= files.length) {
          Utils.busy(photoSave, false);
          const ok = files.length - failed.length;
          Utils.toast('Dodano ' + ok + ' od ' + files.length + ' fotografija.');
          if (failed.length > 0) {
            photoReport.innerHTML = '<strong>Nisu dodane:</strong><ul class="mb-0">' + failed.map(function (f) {
              return '<li>' + e(f.name) + ': ' + e(f.message) + '</li>';
            }).join('') + '</ul>';
            photoReport.classList.remove('d-none');
          }
          resetPhotoForm();
          loadPhotos();
          loadThemes();
          return;
        }
        const file = files[index];
        photoSave.innerHTML = '<span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>' + (index + 1) + '/' + files.length;
        if (file.size > MAX_SIZE) {
          failed.push({ name: file.name, message: 'prevelika (max 8 MB)' });
          next(index + 1);
          return;
        }
        const title = files.length === 1
          ? (fields.title || titleFromFile(file.name))
          : (fields.title ? fields.title + ' ' + (index + 1) : titleFromFile(file.name));
        const data = new FormData();
        data.append('photo', file);
        data.append('theme_id', fields.theme_id);
        data.append('title', title);
        data.append('is_featured', files.length === 1 ? fields.is_featured : 0);
        PhotoService.upload(data, function () {
          next(index + 1);
        }, function (message) {
          failed.push({ name: file.name, message: message });
          next(index + 1);
        });
      }

      photoSave.disabled = true;
      photoSave.dataset.label = 'Dodaj';
      next(0);
    }

    photoForm.addEventListener('submit', function (ev) {
      ev.preventDefault();
      const id = photoForm.querySelector('[name=id]').value;
      if (!Utils.validate(photoForm)) return;
      const fields = Utils.formData(photoForm);

      if (id) {
        if (!fields.title) {
          Utils.toast('Naslov je obavezan.');
          return;
        }
        fields.description = find(lists.photos, id).description;
        Utils.busy(photoSave, true);
        PhotoService.update(id, fields, function () {
          Utils.busy(photoSave, false);
          Utils.toast('Fotografija je izmijenjena.');
          resetPhotoForm();
          loadPhotos();
        }, function (message) {
          Utils.busy(photoSave, false);
          Utils.toast(message);
        });
        return;
      }

      if (selectedFiles.length === 0) {
        Utils.toast('Izaberi jednu ili više fotografija, ili cijeli folder.');
        return;
      }
      if (selectedFiles.length > 1 && fields.is_featured === 1) {
        Utils.toast('Slideshow se bira za jednu fotografiju. Ostale dodaj bez te opcije, pa klikni zvjezdicu.');
        return;
      }
      uploadAll(fields);
    });

    root.querySelector('#photo-filter').addEventListener('click', function (ev) {
      const chip = ev.target.closest('[data-theme-filter]');
      if (!chip) return;
      photoTheme = chip.getAttribute('data-theme-filter');
      root.querySelectorAll('#photo-filter [data-theme-filter]').forEach(function (c) { c.classList.toggle('active', c === chip); });
      renderPhotos();
    });

    root.querySelector('#dash-photos').addEventListener('click', function (ev) {
      const star = ev.target.closest('[data-star]');
      const edit = ev.target.closest('[data-edit]');
      const del = ev.target.closest('[data-delete]');
      if (star) {
        const p = find(lists.photos, star.getAttribute('data-star'));
        PhotoService.update(p.id, {
          theme_id: p.theme_id, title: p.title, description: p.description, is_featured: Number(p.is_featured) === 1 ? 0 : 1
        }, function () { loadPhotos(); });
      }
      if (edit) {
        const p = find(lists.photos, edit.getAttribute('data-edit'));
        Utils.fillForm(photoForm, { id: p.id, title: p.title, theme_id: p.theme_id, is_featured: p.is_featured });
        photoFile.disabled = true;
        photoFolder.disabled = true;
        photoSave.textContent = 'Sačuvaj';
        photoCancel.classList.remove('d-none');
        photoForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }
      if (del) {
        Utils.confirm('Obrisati ovu fotografiju?', function () {
          PhotoService.remove(del.getAttribute('data-delete'), function (res) {
            Utils.toast(res.message);
            loadPhotos();
            loadThemes();
          });
        });
      }
    });

    function loadThemes() {
      ThemeService.getAll(function (list) {
        if (!alive) return;
        lists.themes = list;
        root.querySelector('#dash-themes').innerHTML = list.map(function (t) {
          return '<tr><td>' + e(t.category_name) + '<br><span class="mono text-dim">#galleries/' + e(t.slug) + '</span></td>' +
            '<td>' + e(t.description || '') + '</td>' +
            '<td><span class="legend-dot" data-color="' + e(t.color) + '"></span> <span class="mono">' + e(t.color) + '</span></td>' +
            '<td>' + e(t.photo_count) + '</td>' + actions(t.id) + '</tr>';
        }).join('') || Utils.empty(5, 'Nema tema.');
        Utils.labelCells(root.querySelector('#dash-themes'));
        root.querySelectorAll('#dash-themes [data-color]').forEach(function (dot) { dot.style.background = dot.getAttribute('data-color'); });

        const select = root.querySelector('#ph-theme');
        const selected = select.value;
        select.innerHTML = '<option value="">Izaberi temu</option>' + list.map(function (t) {
          return '<option value="' + e(t.id) + '">' + e(t.category_name) + '</option>';
        }).join('');
        select.value = selected;

        root.querySelector('#photo-filter').querySelectorAll('[data-theme-filter]:not([data-theme-filter=""])').forEach(function (c) { c.remove(); });
        root.querySelector('#photo-filter [data-theme-filter=""]').insertAdjacentHTML('afterend', list.map(function (t) {
          return '<button class="chip' + (String(t.id) === photoTheme ? ' active' : '') + '" type="button" data-theme-filter="' + e(t.id) + '">' + e(t.category_name) + '</button>';
        }).join(''));
      });
    }

    function loadPricing() {
      PricingService.getAll(function (list) {
        if (!alive) return;
        lists.pricing = list;
        root.querySelector('#dash-pricing').innerHTML = list.map(function (p) {
          return '<tr><td>' + e(p.service_name) + '</td><td class="text-nowrap">' + e(Utils.money(p.price)) + '</td>' +
            '<td class="text-nowrap">' + Utils.hours(p.duration_hours) + '</td>' +
            '<td>' + e(p.description || '') + '</td><td>' + e(p.included_features || '') + '</td>' + actions(p.id) + '</tr>';
        }).join('') || Utils.empty(6, 'Cjenovnik je prazan.');
        Utils.labelCells(root.querySelector('#dash-pricing'));
      });
    }

    function loadNews() {
      AnnouncementService.getAll(function (list) {
        if (!alive) return;
        lists.news = list;
        root.querySelector('#dash-news').innerHTML = list.map(function (a) {
          return '<tr><td>' + e(a.title) + '</td><td>' + e(a.content) + '</td>' +
            '<td>' + (Number(a.is_active) === 1 ? '<span class="badge rounded-pill status-ok">Na početnoj</span>' : '<span class="badge rounded-pill status-wait">Skrivena</span>') + '</td>' +
            '<td class="text-nowrap">' + e(Utils.formatDate(a.created_at)) + '</td>' + actions(a.id) + '</tr>';
        }).join('') || Utils.empty(5, 'Nema najava.');
        Utils.labelCells(root.querySelector('#dash-news'));
      });
    }

    function loadAbout() {
      AboutService.get(function (about) {
        if (alive) Utils.fillForm(root.querySelector('#about-form'), about);
      });
    }

    const aboutForm = root.querySelector('#about-form');
    aboutForm.addEventListener('submit', function (ev) {
      ev.preventDefault();
      const fileInput = root.querySelector('#ab-photo');
      if (!Utils.validate(aboutForm) || !Utils.checkImage(fileInput)) return;
      const button = aboutForm.querySelector('[type=submit]');
      Utils.busy(button, true);
      AboutService.update(Utils.formData(aboutForm), function () {
        if (!fileInput.files[0]) {
          Utils.busy(button, false);
          Utils.toast('Stranica O meni je sačuvana.');
          return;
        }
        const data = new FormData();
        data.append('photo', fileInput.files[0]);
        AboutService.uploadPhoto(data, function () {
          Utils.busy(button, false);
          fileInput.value = '';
          Utils.toast('Tekst i fotografija su sačuvani.');
        }, function (message) {
          Utils.busy(button, false);
          Utils.toast(message);
        });
      }, function (message) {
        Utils.busy(button, false);
        Utils.toast(message);
      });
    });

    function loadUsers() {
      UserService.getClients(function (list) {
        if (!alive) return;
        lists.users = list;
        root.querySelector('#stat-users').textContent = list.length;
        root.querySelector('#dash-users').innerHTML = list.map(function (u) {
          const banned = u.status === 'banned';
          return '<tr><td>' + e(u.name) + '</td><td>' + e(u.email) + '</td><td>' + e(u.phone || '—') + '</td>' +
            '<td>' + e(Utils.formatDate(u.created_at)) + '</td><td>' + Utils.statusBadge(u.status) + '</td>' +
            '<td class="text-end"><button class="btn btn-sm ' + (banned ? 'btn-ghost' : 'btn-danger-soft') + ' rounded-pill" data-ban="' + e(u.id) + '" data-to="' + (banned ? 'active' : 'banned') + '">' +
            (banned ? 'Odblokiraj' : 'Blokiraj') + '</button></td></tr>';
        }).join('') || Utils.empty(6, 'Nema klijenata.');
        Utils.labelCells(root.querySelector('#dash-users'));
      });
    }

    root.querySelector('#dash-users').addEventListener('click', function (ev) {
      const button = ev.target.closest('[data-ban]');
      if (!button) return;
      UserService.changeStatus(button.getAttribute('data-ban'), button.getAttribute('data-to'), function (u) {
        Utils.toast(u.name + ': ' + Utils.STATUS[u.status][0]);
        loadUsers();
      });
    });

    const themeEditor = editableForm(root.querySelector('#theme-form'), ThemeService, 'Dodaj', function () { loadThemes(); loadPhotos(); });
    const pricingEditor = editableForm(root.querySelector('#pricing-form'), PricingService, 'Dodaj', loadPricing);
    const newsEditor = editableForm(root.querySelector('#news-form'), AnnouncementService, 'Objavi', loadNews);
    bindTable(root.querySelector('#dash-themes'), 'themes', themeEditor, ThemeService, 'ovu temu', loadThemes);
    bindTable(root.querySelector('#dash-pricing'), 'pricing', pricingEditor, PricingService, 'ovaj paket', loadPricing);
    bindTable(root.querySelector('#dash-news'), 'news', newsEditor, AnnouncementService, 'ovu najavu', loadNews);

    loadBookings();
    loadThemes();
    loadPhotos();
    loadPricing();
    loadNews();
    loadAbout();
    loadUsers();

    return function () {
      alive = false;
      messageModal.dispose();
      messageEl.remove();
      document.querySelectorAll('.modal-backdrop').forEach(function (el) { el.remove(); });
      document.body.classList.remove('modal-open');
    };
  }
};