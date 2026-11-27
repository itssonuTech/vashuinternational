/* VashuInternationalhotel Manage — vanilla JS helpers (no dependencies) */
(function () {
  'use strict';

  var body = document.body;
  var manageBase = body.getAttribute('data-manage-base') || '';
  var csrfToken = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';

  function qs(sel, root) { return (root || document).querySelector(sel); }
  function qsa(sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); }
  function url(path) { return manageBase + '/' + path.replace(/^\//, ''); }

  /* ---------- Mobile nav toggle ---------- */
  var navToggle = qs('.nav-toggle');
  if (navToggle) {
    navToggle.addEventListener('click', function () {
      var open = body.classList.toggle('nav-open');
      navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  /* ---------- Sidebar collapse (logo click) ---------- */
  var shell = qs('.app-shell');
  var brandToggle = qs('[data-sidebar-toggle]');
  var SIDEBAR_KEY = 'gl-sidebar-collapsed';
  function isMobileNav() { return window.matchMedia('(max-width: 800px)').matches; }
  function setSidebarCollapsed(on) {
    if (!shell || !brandToggle) return;
    shell.classList.toggle('sidebar-collapsed', on);
    brandToggle.setAttribute('aria-expanded', on ? 'false' : 'true');
    brandToggle.setAttribute('title', on ? 'Expand sidebar' : 'Collapse sidebar');
    try { localStorage.setItem(SIDEBAR_KEY, on ? '1' : '0'); } catch (e) {}
  }
  if (shell && brandToggle) {
    if (!isMobileNav()) {
      try {
        if (localStorage.getItem(SIDEBAR_KEY) === '1') setSidebarCollapsed(true);
      } catch (e) {}
    }
    brandToggle.addEventListener('click', function () {
      if (isMobileNav()) {
        var open = body.classList.toggle('nav-open');
        if (navToggle) navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        return;
      }
      setSidebarCollapsed(!shell.classList.contains('sidebar-collapsed'));
    });
  }

  /* ---------- User menu ---------- */
  var userMenu = qs('[data-user-menu]');
  if (userMenu) {
    var toggle = qs('[data-user-toggle]', userMenu);
    var pop = qs('.user-pop', userMenu);
    function closeUser() {
      if (pop) pop.hidden = true;
      if (toggle) toggle.setAttribute('aria-expanded', 'false');
    }
    if (toggle && pop) {
      toggle.addEventListener('click', function (e) {
        e.stopPropagation();
        var open = pop.hidden;
        pop.hidden = !open;
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
      document.addEventListener('click', function (e) {
        if (!userMenu.contains(e.target)) closeUser();
      });
    }
  }

  /* ---------- Confirmations ---------- */
  document.addEventListener('submit', function (ev) {
    var form = ev.target;
    var msg = form.getAttribute('data-confirm');
    if (form.id === 'bulk-form') {
      var op = qs('select[name="op"]', form);
      var any = qsa('input[name="ids[]"]:checked', form).length;
      if (!any) { ev.preventDefault(); alert('Select at least one post.'); return; }
      if (op && op.value === 'delete') { msg = form.getAttribute('data-confirm-delete'); } else { msg = null; }
    }
    if (msg && !window.confirm(msg)) { ev.preventDefault(); }
  }, true);
  document.addEventListener('click', function (ev) {
    var btn = ev.target.closest('button[data-confirm]');
    if (btn && !window.confirm(btn.getAttribute('data-confirm'))) { ev.preventDefault(); }
  }, true);

  /* ---------- Select all ---------- */
  var checkAll = qs('[data-check-all]');
  if (checkAll) {
    checkAll.addEventListener('change', function () {
      qsa('input[name="ids[]"]').forEach(function (c) { c.checked = checkAll.checked; });
    });
  }

  /* ---------- Slug auto-fill ---------- */
  var slugSource = qs('[data-slug-source]');
  var slugTarget = qs('[data-slug-target]');
  var slugPreview = qs('[data-slug-preview]');
  function slugify(v) {
    return v.toLowerCase().normalize('NFKD').replace(/[\u0300-\u036f]/g, '')
      .replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').replace(/-{2,}/g, '-').slice(0, 180);
  }
  if (slugSource && slugTarget) {
    var manual = slugTarget.hasAttribute('data-slug-locked') || slugTarget.value !== '';
    slugTarget.addEventListener('input', function () { manual = slugTarget.value !== ''; if (slugPreview) slugPreview.textContent = slugTarget.value; });
    slugSource.addEventListener('input', function () {
      if (!manual) { slugTarget.value = slugify(slugSource.value); if (slugPreview) slugPreview.textContent = slugTarget.value; }
    });
  }

  /* ---------- Price preview ---------- */
  var priceInput = qs('[data-price-input]');
  var pricePreview = qs('[data-price-preview]');
  if (priceInput && pricePreview) {
    priceInput.addEventListener('input', function () { pricePreview.textContent = priceInput.value || '0'; });
  }

  /* ---------- Rich text editor ---------- */
  qsa('[data-editor]').forEach(function (ed) {
    var area = qs('[data-editor-area]', ed);
    var source = qs('[data-editor-source]', ed);
    var form = ed.closest('form');
    var sourceMode = false;

    function sync() { if (!sourceMode) { source.value = area.innerHTML; } }
    area.addEventListener('input', sync);
    area.addEventListener('blur', sync);
    if (form) { form.addEventListener('submit', function () { if (!sourceMode) sync(); }); }

    qsa('.editor-toolbar button', ed).forEach(function (btn) {
      btn.addEventListener('mousedown', function (e) { e.preventDefault(); });
      btn.addEventListener('click', function () {
        if (btn.hasAttribute('data-toggle-source')) {
          sourceMode = !sourceMode;
          if (sourceMode) { source.value = area.innerHTML; source.hidden = false; area.hidden = true; btn.classList.add('on'); }
          else { area.innerHTML = source.value; source.hidden = true; area.hidden = false; btn.classList.remove('on'); }
          return;
        }
        if (sourceMode) return;
        area.focus();
        if (btn.hasAttribute('data-cmd')) { document.execCommand(btn.getAttribute('data-cmd'), false, null); }
        else if (btn.hasAttribute('data-block')) { document.execCommand('formatBlock', false, btn.getAttribute('data-block')); }
        else if (btn.hasAttribute('data-link')) {
          var href = window.prompt('Link URL (https://…)');
          if (href && /^(https?:\/\/|\/|mailto:|tel:)/i.test(href)) { document.execCommand('createLink', false, href); }
        } else if (btn.hasAttribute('data-insert-image')) {
          openPicker('blogs', function (item) {
            area.focus();
            document.execCommand('insertHTML', false, '<img src="' + item.url + '" alt="' + (item.alt || '').replace(/"/g, '&quot;') + '">');
            sync();
          });
          return;
        }
        sync();
      });
    });
    sync();
  });

  /* ---------- Image fields ---------- */
  qsa('[data-image-field]').forEach(function (field) {
    var input = qs('[data-image-input]', field);
    var preview = qs('[data-image-preview]', field);
    var folder = field.getAttribute('data-folder') || 'site';
    qs('[data-pick-image]', field).addEventListener('click', function () {
      openPicker(folder, function (item) {
        input.value = item.path;
        preview.innerHTML = '<img src="' + item.url + '" alt="">';
      });
    });
    qs('[data-clear-image]', field).addEventListener('click', function () {
      input.value = '';
      preview.innerHTML = '<span class="muted">No image selected</span>';
    });
  });

  /* ---------- Media picker modal ---------- */
  var modal = qs('#media-picker');
  var grid = qs('#picker-grid');
  var status = qs('#picker-status');
  var uploadInput = qs('#picker-upload');
  var pickerCallback = null;
  var pickerFolder = 'site';

  function openPicker(folder, cb) {
    if (!modal) return;
    pickerCallback = cb;
    pickerFolder = folder;
    modal.hidden = false;
    body.classList.add('modal-open');
    loadPicker();
  }
  function closePicker() { if (!modal) return; modal.hidden = true; body.classList.remove('modal-open'); pickerCallback = null; }
  function loadPicker() {
    grid.innerHTML = '<p class="muted">Loading…</p>';
    status.textContent = '';
    fetch(url('media/picker.json?folder=' + encodeURIComponent(pickerFolder)), { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
      .then(function (r) { return r.json(); })
      .then(function (data) {
        if (!data.ok) { grid.innerHTML = '<p class="muted">Could not load media.</p>'; return; }
        if (!data.items.length) { grid.innerHTML = '<p class="muted">No images in “' + pickerFolder + '” yet. Use “Upload new”.</p>'; return; }
        grid.innerHTML = '';
        data.items.forEach(function (item) {
          var tile = document.createElement('button');
          tile.type = 'button';
          tile.className = 'picker-tile';
          tile.innerHTML = '<img src="' + item.thumb + '" alt="' + (item.alt || '').replace(/"/g, '&quot;') + '" loading="lazy"><span>' + item.width + '×' + item.height + '</span>';
          tile.addEventListener('click', function () { if (pickerCallback) pickerCallback(item); closePicker(); });
          grid.appendChild(tile);
        });
      })
      .catch(function () { grid.innerHTML = '<p class="muted">Could not load media.</p>'; });
  }
  if (modal) {
    qsa('[data-close]', modal).forEach(function (el) { el.addEventListener('click', closePicker); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !modal.hidden) closePicker(); });
    uploadInput.addEventListener('change', function () {
      if (!uploadInput.files.length) return;
      var fd = new FormData();
      fd.append('file', uploadInput.files[0]);
      fd.append('folder', pickerFolder);
      fd.append('_csrf', csrfToken);
      status.textContent = 'Uploading…';
      fetch(url('media/upload'), { method: 'POST', body: fd, headers: { 'Accept': 'application/json', 'X-CSRF-Token': csrfToken }, credentials: 'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (data) {
          uploadInput.value = '';
          if (!data.ok) { status.textContent = data.errors ? Object.keys(data.errors).map(function (k) { return data.errors[k]; }).join(' ') : (data.error || 'Upload failed'); return; }
          status.textContent = 'Uploaded.';
          if (pickerCallback) { pickerCallback(data.item); closePicker(); } else { loadPicker(); }
        })
        .catch(function () { status.textContent = 'Upload failed.'; });
    });
  }

  /* ---------- User module toggles (role as preset) ---------- */
  qsa('[data-user-access]').forEach(function (form) {
    var select = qs('[data-role-preset]', form);
    var note = qs('.super-lock-note', form);
    var map = {};
    try { map = JSON.parse(form.getAttribute('data-role-modules') || '{}') || {}; } catch (err) { map = {}; }
    function applyRole(slug) {
      var lock = slug === 'super_admin' || slug === 'owner';
      var keys = lock ? null : (map[slug] || []);
      qsa('[data-module-toggle]', form).forEach(function (el) {
        el.checked = lock || keys.indexOf(el.value) !== -1;
        el.disabled = lock;
      });
      form.classList.toggle('is-super-role', lock);
      if (note) note.hidden = !lock;
    }
    if (select) {
      select.addEventListener('change', function () { applyRole(select.value); });
      if (!form.hasAttribute('data-edit')) {
        applyRole(select.value);
      }
    }
    form.addEventListener('submit', function () {
      qsa('[data-module-toggle]', form).forEach(function (el) { el.disabled = false; });
    });
  });

  /* ---------- Drag-and-drop reorder (rooms) ---------- */
  var sortable = qs('[data-sortable]');
  if (sortable) {
    var tbody = qs('tbody', sortable);
    var dragging = null;
    var statusEl = qs('[data-reorder-status]');
    tbody.addEventListener('dragstart', function (e) {
      var row = e.target.closest('tr'); if (!row) return;
      dragging = row; row.classList.add('dragging');
      e.dataTransfer.effectAllowed = 'move';
      try { e.dataTransfer.setData('text/plain', row.getAttribute('data-id')); } catch (err) {}
    });
    tbody.addEventListener('dragover', function (e) {
      e.preventDefault();
      var row = e.target.closest('tr'); if (!row || row === dragging) return;
      var rect = row.getBoundingClientRect();
      var after = (e.clientY - rect.top) > rect.height / 2;
      tbody.insertBefore(dragging, after ? row.nextSibling : row);
    });
    tbody.addEventListener('drop', function (e) { e.preventDefault(); });
    tbody.addEventListener('dragend', function () {
      if (!dragging) return;
      dragging.classList.remove('dragging'); dragging = null;
      var ids = qsa('tr', tbody).map(function (r) { return r.getAttribute('data-id'); });
      if (statusEl) statusEl.textContent = 'Saving order…';
      fetch(sortable.getAttribute('data-reorder-url'), {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-Token': csrfToken },
        credentials: 'same-origin',
        body: JSON.stringify({ ids: ids })
      }).then(function (r) { return r.json(); })
        .then(function (d) { if (statusEl) statusEl.textContent = d.ok ? 'Order saved.' : 'Could not save order.'; if (d.ok) setTimeout(function () { window.location.reload(); }, 400); })
        .catch(function () { if (statusEl) statusEl.textContent = 'Could not save order.'; });
    });
  }

  /* ---------- Password visibility toggle ---------- */
  var eyeOpenSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
  var eyeClosedSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

  qsa('input[type="password"]').forEach(function (input) {
    if (input.closest('.password-field-wrapper')) return;

    var wrapper = document.createElement('div');
    wrapper.className = 'password-field-wrapper';
    input.parentNode.insertBefore(wrapper, input);
    wrapper.appendChild(input);

    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'password-toggle-btn';
    btn.setAttribute('aria-label', 'Toggle password visibility');
    btn.setAttribute('title', 'Show password');
    btn.tabIndex = -1;
    btn.innerHTML = eyeOpenSvg;

    btn.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      var isPassword = input.type === 'password';
      input.type = isPassword ? 'text' : 'password';
      btn.innerHTML = isPassword ? eyeClosedSvg : eyeOpenSvg;
      btn.setAttribute('title', isPassword ? 'Hide password' : 'Show password');
      btn.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
      input.focus();
    });

    wrapper.appendChild(btn);
  });
})();
