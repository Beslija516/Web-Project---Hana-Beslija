const Utils = {
  escape: function (value) {
    return String(value === null || value === undefined ? '' : value)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  },

  imagePath: function (path) {
    return /^assets\/[A-Za-z0-9_\/.-]+\.(jpe?g|png|webp)$/.test(path || '') && path.indexOf('..') === -1 ? path : 'assets/img/portreti-1-s.jpg';
  },

  thumbPath: function (path) {
    return Utils.imagePath(path).replace(/-l\.jpg$/, '-s.jpg');
  },

  photoAlt: function (photo) {
    return photo.description || photo.title;
  },

  setHead: function (title, description) {
    document.title = title;
    if (description) document.querySelector('meta[name="description"]').setAttribute('content', description);
  },

  toast: function (message) {
    const box = document.getElementById('toasts');
    const el = document.createElement('div');
    el.className = 'toast align-items-center border-0';
    el.setAttribute('role', 'status');
    el.innerHTML = '<div class="d-flex"><div class="toast-body"></div>' +
      '<button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Zatvori"></button></div>';
    el.querySelector('.toast-body').textContent = message;
    box.appendChild(el);
    el.addEventListener('hidden.bs.toast', function () { el.remove(); });
    new bootstrap.Toast(el, { delay: 4000 }).show();
  },

  confirm: function (message, onYes) {
    const modalEl = document.getElementById('confirm-modal');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    document.getElementById('confirm-text').textContent = message;
    const oldButton = document.getElementById('confirm-yes');
    const button = oldButton.cloneNode(true);
    oldButton.replaceWith(button);
    button.addEventListener('click', function () {
      modal.hide();
      onYes();
    });
    modal.show();
  },

  formData: function (form) {
    const data = {};
    new FormData(form).forEach(function (value, key) {
      if (!(value instanceof File)) data[key] = value;
    });
    form.querySelectorAll('input[type=checkbox][name]').forEach(function (box) {
      data[box.name] = box.checked ? 1 : 0;
    });
    return data;
  },

  fillForm: function (form, data) {
    Object.keys(data).forEach(function (key) {
      const field = form.querySelector('[name="' + key + '"]');
      if (!field) return;
      if (field.type === 'checkbox') field.checked = Number(data[key]) === 1;
      else if (field.type !== 'file') field.value = data[key] === null || data[key] === undefined ? '' : data[key];
    });
  },

  fieldError: function (input) {
    const value = input.type === 'password' ? input.value : input.value.trim();
    const state = input.validity;

    if (state.badInput) return 'Unesi ispravan broj.';
    if (input.required && value === '') return input.tagName === 'SELECT' ? 'Izaberi jednu opciju.' : 'Ovo polje je obavezno.';
    if (value === '') return '';

    if (input.type === 'email' && (state.typeMismatch || !/@[^\s@]+\.[^\s@.]{2,}$/.test(value))) return 'Unesi ispravan email, npr. ime@primjer.com.';
    if (input.type === 'tel' && (state.patternMismatch || value.replace(/\D/g, '').length < 6)) return 'Unesi ispravan broj telefona, najmanje 6 cifara.';
    if (input.dataset.strong && !(/[A-Za-z]/.test(value) && /\d/.test(value) && value.length >= 8)) return 'Lozinka mora imati najmanje 8 znakova, barem jedno slovo i jedan broj.';
    if (input.dataset.sameAs && value !== document.getElementById(input.dataset.sameAs).value) return 'Lozinke se ne poklapaju.';
    if (input.minLength > 0 && value.length < input.minLength) return 'Unesi najmanje ' + input.minLength + ' znakova.';
    if (input.maxLength > 0 && value.length > input.maxLength) return 'Unesi najviše ' + input.maxLength + ' znakova.';

    if (input.dataset.date) {
      const day = Utils.parseDate(value);
      if (!day) return 'Unesi datum kao dan.mjesec.godina, npr. 20.02.2027.';
      if (day < Utils.today()) return 'Izaberi datum u budućnosti.';
      if (day > Utils.lastBookingDay()) return 'Izaberi datum najviše 2 godine unaprijed.';
    }
    if (input.dataset.timeFor) {
      const start = Utils.parseDate(document.getElementById(input.dataset.timeFor).value);
      if (start) start.setHours(Number(value.substring(0, 2)), Number(value.substring(3, 5)));
      if (start && start <= new Date() && start >= Utils.today()) return 'To vrijeme je danas već prošlo.';
    }
    if (state.rangeUnderflow) return 'Najmanja vrijednost je ' + input.min + '.';
    if (state.rangeOverflow) return 'Najveća vrijednost je ' + input.max + '.';
    if (state.stepMismatch) return input.step === '0.01' ? 'Unesi najviše dvije decimale.' : 'Unesi cijeli broj.';
    return '';
  },

  checkFields: function (form) {
    Array.prototype.forEach.call(form.elements, function (input) {
      if (input.willValidate && input.tagName !== 'BUTTON') input.setCustomValidity(Utils.fieldError(input));
    });
  },

  validate: function (form) {
    if (!form.dataset.watched) {
      form.dataset.watched = '1';
      form.addEventListener('input', function () { Utils.checkFields(form); });
    }
    Utils.checkFields(form);
    form.classList.add('was-validated');
    if (!form.checkValidity()) {
      form.reportValidity();
      return false;
    }
    return true;
  },

  busy: function (button, isBusy) {
    if (!button) return;
    button.disabled = isBusy;
    if (isBusy) {
      button.dataset.label = button.innerHTML;
      button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
    } else if (button.dataset.label) {
      button.innerHTML = button.dataset.label;
    }
  },

  checkImage: function (input) {
    const file = input.files[0];
    if (!file) return true;
    if (['image/jpeg', 'image/png', 'image/webp'].indexOf(file.type) === -1) {
      Utils.toast('Fotografija mora biti JPG, PNG ili WEBP.');
      return false;
    }
    if (file.size > 8 * 1024 * 1024) {
      Utils.toast('Fotografija je prevelika (max 8 MB).');
      return false;
    }
    return true;
  },

  linkPasswordFields: function (first, second) {
    second.dataset.sameAs = first.id;
  },

  strongPassword: function (input) {
    input.dataset.strong = '1';
  },

  toDate: function (value) {
    return new Date(String(value).replace(' ', 'T'));
  },

  pad: function (n) {
    return String(n).padStart(2, '0');
  },

  formatDate: function (value) {
    if (!value) return '—';
    const d = Utils.toDate(String(value).length === 10 ? value + ' 00:00:00' : value);
    return Utils.pad(d.getDate()) + '.' + Utils.pad(d.getMonth() + 1) + '.' + d.getFullYear() + '.';
  },

  formatDateTime: function (value) {
    if (!value) return '—';
    const d = Utils.toDate(value);
    return Utils.formatDate(value) + ' u ' + Utils.pad(d.getHours()) + ':' + Utils.pad(d.getMinutes());
  },

  // "20.02.2027" -> Date, or null if there is no such day
  parseDate: function (text) {
    const m = /^(\d{1,2})\.\s*(\d{1,2})\.\s*(\d{4})\.?$/.exec(String(text).trim());
    if (!m) return null;
    const d = new Date(Number(m[3]), Number(m[2]) - 1, Number(m[1]));
    return d.getMonth() === Number(m[2]) - 1 && d.getDate() === Number(m[1]) ? d : null;
  },

  today: function () {
    const d = new Date();
    d.setHours(0, 0, 0, 0);
    return d;
  },

  lastBookingDay: function () {
    const d = Utils.today();
    d.setFullYear(d.getFullYear() + 2);
    return d;
  },

  // Date (day.month.year with a calendar) and time (every half hour, 08:00 to 23:30) in a booking form
  dateTimeFields: function (form) {
    const dateInput = form.querySelector('[name=event_date]');
    const timeInput = form.querySelector('[name=event_time]');
    let options = '';
    for (let minutes = 8 * 60; minutes < 24 * 60; minutes += 30) {
      const time = Utils.pad(Math.floor(minutes / 60)) + ':' + Utils.pad(minutes % 60);
      options += '<option value="' + time + '">' + time + '</option>';
    }
    timeInput.insertAdjacentHTML('beforeend', options);
    const calendar = flatpickr(dateInput, {
      dateFormat: 'd.m.Y', locale: 'bs', allowInput: true, disableMobile: true, monthSelectorType: 'static',
      minDate: Utils.today(), maxDate: Utils.lastBookingDay()
    });
    return {
      // "2027-02-20 18:00:00" from the database -> both fields
      set: function (value) {
        calendar.setDate(value ? Utils.toDate(value) : null);
        timeInput.value = value ? String(value).substring(11, 16) : '';
      },
      // both fields -> "2027-02-20T18:00" for the backend
      get: function () {
        const d = Utils.parseDate(dateInput.value);
        return d.getFullYear() + '-' + Utils.pad(d.getMonth() + 1) + '-' + Utils.pad(d.getDate()) + 'T' + timeInput.value;
      },
      destroy: function () { calendar.destroy(); }
    };
  },

  hours: function (n) {
    return n + (Number(n) === 1 ? ' sat' : Number(n) < 5 ? ' sata' : ' sati');
  },

  // A package has its own duration. Without a package the client picks it.
  fillDuration: function (form, packages, canEdit) {
    const select = form.querySelector('[name=duration_hours]');
    if (select.options.length === 1) {
      for (let n = 1; n <= 12; n++) select.add(new Option(Utils.hours(n), n));
    }
    const id = form.querySelector('[name=pricing_id]').value;
    const chosen = packages.find(function (p) { return String(p.id) === id; });
    if (chosen) select.value = chosen.duration_hours;
    select.disabled = !canEdit || !!chosen;
  },

  money: function (value) {
    return value === null || value === undefined || value === '' ? '—' : Utils.number(value) + ' KM';
  },

  number: function (value) {
    const n = Number(value);
    return (Number.isInteger(n) ? String(n) : n.toFixed(2).replace('.', ',')).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  },

  stars: function (rating) {
    let html = '';
    for (let i = 1; i <= 5; i++) {
      if (rating >= i) html += '<i class="bi bi-star-fill"></i>';
      else if (rating >= i - 0.5) html += '<i class="bi bi-star-half"></i>';
      else html += '<i class="bi bi-star"></i>';
    }
    return html;
  },

  initials: function (name) {
    return String(name || '?').split(' ').map(function (p) { return p.charAt(0); }).join('').substring(0, 2).toUpperCase();
  },

  avatar: function (name, path, size) {
    const style = size ? ' style="width: ' + size + 'px; height: ' + size + 'px; font-size: ' + Math.round(size / 2.6) + 'px;"' : '';
    if (path) {
      return '<img class="avatar object-fit-cover"' + style + ' src="' + Utils.escape(Utils.imagePath(path)) + '" alt="">';
    }
    return '<div class="avatar"' + style + '>' + Utils.escape(Utils.initials(name)) + '</div>';
  },

  STATUS: {
    pending: ['Na čekanju', 'status-wait'],
    accepted: ['Prihvaćen', 'status-ok'],
    rejected: ['Odbijen', 'status-bad'],
    active: ['Aktivan', 'status-ok'],
    banned: ['Blokiran', 'status-bad']
  },

  statusBadge: function (status) {
    const s = Utils.STATUS[status] || [status, 'badge-soft'];
    return '<span class="badge rounded-pill ' + s[1] + '">' + Utils.escape(s[0]) + '</span>';
  },

  ROLE_NAMES: { admin: 'Admin', photographer: 'Fotograf', client: 'Klijent' },

  KNOWN_THEMES: ['koncerti', 'sport', 'portreti', 'dogadjaji', 'studio', 'emir', 'admin'],

  THEME_ICONS: { koncerti: 'bi-music-note-beamed', sport: 'bi-football', portreti: 'bi-person-bounding-box', dogadjaji: 'bi-calendar-event' },

  themeIcon: function (slug) {
    return '<i class="bi ' + (Utils.THEME_ICONS[slug] || 'bi-camera') + '" aria-hidden="true"></i>';
  },

  applyTheme: function (slug, color) {
    const known = Utils.KNOWN_THEMES.indexOf(slug) !== -1;
    document.body.dataset.theme = known ? slug : 'studio';
    if (!known && /^#[0-9a-fA-F]{6}$/.test(color || '')) {
      document.body.style.setProperty('--accent', color);
      document.body.style.setProperty('--picked', color);
    } else {
      document.body.style.removeProperty('--accent');
      document.body.style.removeProperty('--picked');
    }
  },

  paragraphs: function (text) {
    return String(text || '').split(/\n\s*\n/).filter(function (p) { return p.trim() !== ''; })
      .map(function (p) { return '<p class="text-soft">' + Utils.escape(p.trim()) + '</p>'; }).join('');
  },

  pricingCards: function (items) {
    const e = Utils.escape;
    return items.map(function (p) {
      const features = (p.included_features || '').split(',').filter(function (f) { return f.trim() !== ''; });
      return '<div class="col-md-6 col-lg-4"><div class="card-panel plan">' +
        '<span class="kicker">' + e(p.service_name) + '</span>' +
        '<div class="price">' + e(Utils.number(p.price)) + '<small>KM</small></div>' +
        (p.description ? '<p class="text-soft mb-0">' + e(p.description) + '</p>' : '') +
        '<ul>' + features.map(function (f) { return '<li>' + e(f.trim()) + '</li>'; }).join('') + '</ul>' +
        '<a class="btn btn-accent rounded-pill py-2 mt-auto" href="#booking/' + e(p.id) + '">Naruči ovaj paket</a>' +
        '</div></div>';
    }).join('') || '<p class="text-dim">Cjenovnik još nije unesen.</p>';
  },

  // Small photos in the background of a page. Every page has the same photos in the same order,
  // the order changes once an hour. The photos have a fixed size, a longer page only gets more rows.
  photoCollage: function (root) {
    const box = root.querySelector('.photo-collage');
    PhotoService.getAll(function (photos) {
      if (!box.isConnected || photos.length === 0) return;
      // only photos that have a small version, so the background loads fast
      const small = photos.filter(function (p) { return /-l\.jpg$/.test(p.path); });
      const list = (small.length > 0 ? small : photos).slice();
      let seed = Math.floor(Date.now() / 3600000) % 233280;
      for (let i = list.length - 1; i > 0; i--) {
        seed = (seed * 9301 + 49297) % 233280;
        const j = Math.floor(seed / 233280 * (i + 1));
        [list[i], list[j]] = [list[j], list[i]];
      }

      function fill() {
        if (!box.isConnected) {
          observer.disconnect();
          return;
        }
        const columns = getComputedStyle(box).gridTemplateColumns.split(' ').length;
        const rows = Math.ceil(box.clientHeight / (box.clientWidth / columns * 0.9));
        while (box.children.length < columns * rows) {
          const img = document.createElement('img');
          img.alt = '';
          img.src = Utils.thumbPath(list[box.children.length % list.length].path);
          box.appendChild(img);
        }
      }
      const observer = new ResizeObserver(fill);
      observer.observe(box);
    });
  },

  empty: function (colspan, text) {
    return '<tr><td colspan="' + colspan + '" class="text-dim text-center py-4">' + Utils.escape(text) + '</td></tr>';
  }
};