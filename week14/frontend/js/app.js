(function () {
  const $ = (sel) => document.querySelector(sel);

  const el = {
    loginView: $('#login-view'), appView: $('#app-view'),
    loginForm: $('#login-form'), loginError: $('#login-error'),
    userInfo: $('#user-info'), logoutBtn: $('#logout-btn'),
    list: $('#program-list'), status: $('#list-status'), count: $('#program-count'),
    form: $('#program-form'), formTitle: $('#form-title'), formId: $('#program-id'),
    formError: $('#form-error'), cancelBtn: $('#cancel-edit'), submitBtn: $('#submit-btn'),
    imageInput: $('#image'), imageHint: $('#image-hint'),
    logBody: $('#log-body'), toast: $('#toast'),
  };

  let programs = [];

  /* ---------- util UI ---------- */
  function toast(message, type = 'ok') {
    el.toast.textContent = message;
    el.toast.className = `toast show ${type}`;
    clearTimeout(toast.t);
    toast.t = setTimeout(() => { el.toast.className = 'toast'; }, 3500);
  }

  function showView(loggedIn) {
    el.loginView.hidden = loggedIn;
    el.appView.hidden = !loggedIn;
  }

  function errorText(err) {
    if (err.errors) return Object.values(err.errors).flat().join(' ');
    return err.message;
  }

  // Log request (bukti demo: method, endpoint, status)
  Api.onLog(({ method, path, status, note }) => {
    const tr = document.createElement('tr');
    const cls = status === 'ERR' || status >= 400 ? 'bad' : 'good';
    [method, path, String(status), note || ''].forEach((text, i) => {
      const td = document.createElement('td');
      td.textContent = text;
      if (i === 2) td.className = cls;
      tr.appendChild(td);
    });
    el.logBody.prepend(tr);
    while (el.logBody.children.length > 12) el.logBody.lastChild.remove();
  });

  /* ---------- render ---------- */
  function renderPrograms() {
    el.list.replaceChildren();
    el.count.textContent = `${programs.length} program`;

    if (!programs.length) {
      el.status.textContent = 'Belum ada program. Tambahkan lewat formulir.';
      el.status.className = 'status';
      return;
    }
    el.status.textContent = '';

    programs.forEach((p) => {
      const card = document.createElement('article');
      card.className = 'card';

      if (p.image_url) {
        const img = document.createElement('img');
        img.src = p.image_url;
        img.alt = `Gambar program ${p.name} Toko Madura`;
        img.width = 640;
        img.height = 480;
        img.loading = 'lazy';
        img.decoding = 'async';
        card.appendChild(img);
      } else {
        const ph = document.createElement('div');
        ph.className = 'noimg';
        ph.textContent = 'Belum ada gambar';
        card.appendChild(ph);
      }

      const body = document.createElement('div');
      body.className = 'card-body';
      const h = document.createElement('h3');
      h.textContent = p.name;
      const d = document.createElement('p');
      d.textContent = p.description || 'Tidak ada deskripsi.';
      const actions = document.createElement('div');
      actions.className = 'actions';

      const edit = document.createElement('button');
      edit.className = 'btn small blue';
      edit.textContent = 'Edit';
      edit.addEventListener('click', () => startEdit(p));

      const del = document.createElement('button');
      del.className = 'btn small red';
      del.textContent = 'Hapus';
      del.addEventListener('click', () => removeProgram(p));

      actions.append(edit, del);
      body.append(h, d, actions);
      card.appendChild(body);
      el.list.appendChild(card);
    });
  }

  /* ---------- GET ---------- */
  async function loadPrograms() {
    el.status.textContent = 'Memuat program…';
    el.status.className = 'status';
    el.list.replaceChildren();
    try {
      const res = await Api.list();
      programs = res.data;
      renderPrograms();
    } catch (err) {
      if (err.status === 401) return handleUnauthorized();
      el.status.textContent = err.message;
      el.status.className = 'status error';
    }
  }

  function handleUnauthorized() {
    Api.clearToken();
    showView(false);
    el.loginError.textContent = 'Sesi berakhir atau token tidak valid. Silakan login lagi.';
  }

  /* ---------- CREATE / UPDATE ---------- */
  function resetForm() {
    el.form.reset();
    el.formId.value = '';
    el.formTitle.textContent = 'Tambah Program';
    el.submitBtn.textContent = 'Simpan Program';
    el.cancelBtn.hidden = true;
    el.imageHint.textContent = 'Wajib untuk program baru. JPG/PNG/WEBP, maks. 2 MB.';
    el.formError.textContent = '';
  }

  function startEdit(p) {
    el.formId.value = p.id;
    $('#name').value = p.name;
    $('#description').value = p.description || '';
    el.imageInput.value = '';
    el.formTitle.textContent = `Edit Program #${p.id}`;
    el.submitBtn.textContent = 'Simpan Perubahan';
    el.cancelBtn.hidden = false;
    el.imageHint.textContent = 'Kosongkan jika tidak ingin mengganti gambar.';
    el.formError.textContent = '';
    el.form.scrollIntoView({ behavior: 'smooth', block: 'center' });
    $('#name').focus();
  }

  el.cancelBtn.addEventListener('click', resetForm);

  el.form.addEventListener('submit', async (e) => {
    e.preventDefault();
    el.formError.textContent = '';
    const id = el.formId.value;
    const fd = new FormData(el.form);
    fd.delete('id');
    if (!fd.get('image') || !fd.get('image').size) fd.delete('image'); // jangan kirim file kosong

    el.submitBtn.disabled = true;
    try {
      const res = id ? await Api.update(id, fd) : await Api.create(fd);
      toast(res.message || 'Berhasil disimpan.');
      resetForm();
      await loadPrograms();
    } catch (err) {
      if (err.status === 401) return handleUnauthorized();
      el.formError.textContent = errorText(err); // contoh: validasi 422 dari Laravel
    } finally {
      el.submitBtn.disabled = false;
    }
  });

  /* ---------- DELETE ---------- */
  async function removeProgram(p) {
    if (!confirm(`Hapus program "${p.name}"?`)) return;
    try {
      const res = await Api.remove(p.id);
      toast(res.message || 'Program dihapus.');
      if (el.formId.value === String(p.id)) resetForm();
      await loadPrograms();
    } catch (err) {
      if (err.status === 401) return handleUnauthorized();
      toast(err.message, 'bad');
    }
  }

  /* ---------- LOGIN / LOGOUT (JWT) ---------- */
  el.loginForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    el.loginError.textContent = '';
    const btn = el.loginForm.querySelector('button');
    btn.disabled = true;
    try {
      await Api.login($('#email').value, $('#password').value);
      await enterApp();
    } catch (err) {
      el.loginError.textContent = errorText(err);
    } finally {
      btn.disabled = false;
    }
  });

  el.logoutBtn.addEventListener('click', async () => {
    try { await Api.logout(); } catch (_) { /* token tetap dihapus di api.js */ }
    resetForm();
    showView(false);
    toast('Berhasil logout.');
  });

  async function enterApp() {
    showView(true);
    try {
      const me = await Api.me();
      el.userInfo.textContent = me.data.email;
    } catch (err) {
      if (err.status === 401) return handleUnauthorized();
    }
    await loadPrograms();
  }

  /* ---------- init ---------- */
  resetForm();
  if (Api.getToken()) enterApp(); else showView(false);
})();
