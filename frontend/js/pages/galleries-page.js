const GalleriesPage = {
  init: function (root, param) {
    const e = Utils.escape;
    const grid = root.querySelector('#gallery-grid');
    const countEl = root.querySelector('#gallery-count');
    const chipsBox = root.querySelector('#gallery-chips');

    const modalEl = root.querySelector('#lightbox');
    document.body.appendChild(modalEl);
    const modal = new bootstrap.Modal(modalEl);
    const lbImg = modalEl.querySelector('#lb-img');
    const lbMeta = modalEl.querySelector('#lb-meta');

    let themes = [];
    let photos = [];
    let visible = [];
    let current = 0;
    let alive = true;

    function setFilter(slug) {
      const theme = themes.find(function (t) { return t.slug === slug; });
      if (!theme) slug = 'all';
      visible = slug === 'all' ? photos : photos.filter(function (p) { return p.slug === slug; });

      chipsBox.querySelectorAll('[data-filter]').forEach(function (c) { c.classList.toggle('active', c.getAttribute('data-filter') === slug); });
      Utils.applyTheme(slug === 'all' ? 'studio' : slug, theme ? theme.color : null);
      countEl.textContent = visible.length + ' fotografija';

      grid.innerHTML = visible.map(function (p, i) {
        return '<div class="col-6 col-md-4 col-lg-3">' +
          '<button type="button" class="g-tile" data-i="' + i + '">' +
          '<img src="' + e(Utils.thumbPath(p.path)) + '" alt="' + e(p.title) + '" loading="lazy">' +
          '<span class="cap mono">' + e(p.title) + '</span>' +
          '</button></div>';
      }).join('') || '<p class="text-dim">U ovoj galeriji još nema fotografija.</p>';

      history.replaceState(null, '', slug === 'all' ? '#galleries' : '#galleries/' + encodeURIComponent(slug));
    }

    const commentList = modalEl.querySelector('#lb-comments');
    const commentForm = modalEl.querySelector('#lb-comment-form');
    const me = Auth.getUser();
    let comments = [];
    commentForm.classList.toggle('d-none', !me);
    modalEl.querySelector('#lb-comment-login').classList.toggle('d-none', !!me);

    function renderComments() {
      commentList.innerHTML = comments.map(function (c) {
        const mine = me && Number(c.user_id) === Number(me.id);
        const canDelete = mine || (me && Constants.STAFF.indexOf(me.role) !== -1);
        return '<li class="d-flex gap-3">' + Utils.avatar(c.user_name, c.user_avatar, 36) +
          '<div class="flex-grow-1"><div class="small"><strong>' + e(c.user_name) + '</strong> <span class="text-dim">' + e(Utils.formatDate(c.created_at)) + '</span></div>' +
          '<div class="text-soft">' + e(c.comment) + '</div></div>' +
          '<div class="text-nowrap">' +
          (mine ? '<button type="button" class="btn btn-sm btn-ghost rounded-pill" data-edit-comment="' + e(c.id) + '" aria-label="Uredi"><i class="bi bi-pencil"></i></button> ' : '') +
          (canDelete ? '<button type="button" class="btn btn-sm btn-danger-soft rounded-pill" data-delete-comment="' + e(c.id) + '" aria-label="Obriši"><i class="bi bi-trash"></i></button>' : '') +
          '</div></li>';
      }).join('') || '<li class="text-dim small">Još nema komentara.</li>';
    }

    function loadComments() {
      const photoId = visible[current].id;
      RestClient.get('photos/' + photoId + '/comments', function (list) {
        if (!alive || visible[current].id !== photoId) return;
        comments = list;
        renderComments();
      });
    }

    commentForm.addEventListener('submit', function (ev) {
      ev.preventDefault();
      if (!Utils.validate(commentForm)) return;
      const data = Utils.formData(commentForm);
      const done = function () {
        commentForm.reset();
        commentForm.classList.remove('was-validated');
        loadComments();
      };
      if (data.id) RestClient.put('comments/' + data.id, { comment: data.comment }, done);
      else RestClient.post('photos/' + visible[current].id + '/comments', { comment: data.comment }, done);
    });

    commentList.addEventListener('click', function (ev) {
      const edit = ev.target.closest('[data-edit-comment]');
      const del = ev.target.closest('[data-delete-comment]');
      if (edit) {
        const c = comments.find(function (x) { return String(x.id) === edit.getAttribute('data-edit-comment'); });
        Utils.fillForm(commentForm, { id: c.id, comment: c.comment });
        commentForm.querySelector('#lb-comment').focus();
      }
      if (del) {
        RestClient.delete('comments/' + del.getAttribute('data-delete-comment'), function () {
          Utils.toast('Komentar je obrisan.');
          loadComments();
        });
      }
    });

    function showPhoto() {
      const p = visible[current];
      lbImg.src = Utils.imagePath(p.path);
      lbImg.alt = p.title;
      lbMeta.textContent = p.category_name + '  ·  ' + p.title + (p.description ? ' – ' + p.description : '') + '  ·  ' + (current + 1) + ' / ' + visible.length;
      commentForm.reset();
      commentForm.querySelector('[name=id]').value = '';
      commentList.innerHTML = '';
      loadComments();
    }

    function step(delta) {
      current = (current + delta + visible.length) % visible.length;
      showPhoto();
    }

    chipsBox.addEventListener('click', function (ev) {
      const chip = ev.target.closest('[data-filter]');
      if (chip) setFilter(chip.getAttribute('data-filter'));
    });

    grid.addEventListener('click', function (ev) {
      const tile = ev.target.closest('[data-i]');
      if (!tile) return;
      current = Number(tile.getAttribute('data-i'));
      showPhoto();
      modal.show();
    });

    modalEl.querySelector('#lb-prev').addEventListener('click', function () { step(-1); });
    modalEl.querySelector('#lb-next').addEventListener('click', function () { step(1); });

    function onKey(ev) {
      if (!modalEl.classList.contains('show') || ev.target.closest('input, textarea')) return;
      if (ev.key === 'ArrowLeft') step(-1);
      if (ev.key === 'ArrowRight') step(1);
    }
    document.addEventListener('keydown', onKey);

    RestClient.get('themes', function (list) {
      if (!alive) return;
      themes = list;
      chipsBox.insertAdjacentHTML('beforeend', themes.map(function (t) {
        return '<button type="button" class="chip" data-filter="' + e(t.slug) + '">' + e(t.category_name) + '</button>';
      }).join(''));
      RestClient.get('photos', function (list2) {
        if (!alive) return;
        photos = list2;
        setFilter(param ? decodeURIComponent(param) : 'all');
      });
    });

    return function () {
      alive = false;
      document.removeEventListener('keydown', onKey);
      modal.dispose();
      modalEl.remove();
      document.querySelectorAll('.modal-backdrop').forEach(function (el) { el.remove(); });
      document.body.classList.remove('modal-open');
      document.body.style.removeProperty('overflow');
      document.body.style.removeProperty('padding-right');
    };
  }
};
