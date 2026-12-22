// Lapisan akses API: semua request fetch ke Laravel lewat sini.
(function () {
  const TOKEN_KEY = 'tm_token';
  const listeners = [];

  const getToken = () => sessionStorage.getItem(TOKEN_KEY);
  const setToken = (t) => sessionStorage.setItem(TOKEN_KEY, t);
  const clearToken = () => sessionStorage.removeItem(TOKEN_KEY);

  // Dipakai UI untuk menampilkan log request (bukti demo GET/POST/PUT/DELETE/JWT/CORS).
  const onLog = (fn) => listeners.push(fn);
  const log = (entry) => listeners.forEach((fn) => fn(entry));

  class ApiError extends Error {
    constructor(message, status, errors) {
      super(message);
      this.status = status;
      this.errors = errors || null;
    }
  }

  async function request(method, path, { body, auth = true } = {}) {
    const headers = { Accept: 'application/json' };
    const options = { method, headers };

    if (auth) {
      const token = getToken();
      if (token) headers.Authorization = `Bearer ${token}`;
    }

    if (body instanceof FormData) {
      // JANGAN set Content-Type: browser mengisi multipart + boundary otomatis.
      options.body = body;
    } else if (body !== undefined) {
      headers['Content-Type'] = 'application/json';
      options.body = JSON.stringify(body);
    }

    let response;
    try {
      response = await fetch(`${window.APP_CONFIG.API_BASE}${path}`, options);
    } catch (err) {
      // fetch menolak (reject) saat jaringan gagal ATAU browser memblokir karena CORS.
      log({ method, path, status: 'ERR', note: 'Gagal terhubung / diblokir CORS' });
      throw new ApiError('Tidak dapat terhubung ke API. Pastikan server Laravel berjalan di ' + window.APP_CONFIG.API_BASE + ' dan CORS mengizinkan origin ini.', 0);
    }

    let data = null;
    try { data = await response.json(); } catch (_) { /* respons tanpa body JSON */ }

    log({ method, path, status: response.status, note: data && data.message ? data.message : '' });

    if (!response.ok) {
      throw new ApiError(
        (data && data.message) || `Request gagal (HTTP ${response.status}).`,
        response.status,
        data && data.errors,
      );
    }
    return data;
  }

  window.Api = {
    getToken, clearToken, onLog, ApiError,
    login: async (email, password) => {
      const data = await request('POST', '/api/login', { body: { email, password }, auth: false });
      setToken(data.access_token);
      return data;
    },
    logout: async () => {
      try { await request('POST', '/api/logout'); } finally { clearToken(); }
    },
    me: () => request('GET', '/api/me'),
    list: () => request('GET', '/api/programs'),
    create: (formData) => request('POST', '/api/programs', { body: formData }),
    // PHP tidak mem-parse multipart pada method PUT, jadi kirim POST + _method=PUT (method spoofing Laravel).
    update: (id, formData) => {
      formData.append('_method', 'PUT');
      return request('POST', `/api/programs/${id}`, { body: formData });
    },
    remove: (id) => request('DELETE', `/api/programs/${id}`),
  };
})();
