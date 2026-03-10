import { ref, computed } from 'vue';

const token = ref(localStorage.getItem('portal_token') || '');
const user = ref(null);

const apiBase = import.meta.env.VITE_API_BASE_URL || 'http://localhost:8001/api';

export function useAuth() {
  const isLoggedIn = computed(() => !!token.value);
  const isManager = computed(() => user.value?.role === 'manager');

  function setAuth(newToken, newUser) {
    token.value = newToken;
    user.value = newUser;
    if (newToken) {
      localStorage.setItem('portal_token', newToken);
      if (newUser) localStorage.setItem('portal_user', JSON.stringify(newUser));
    } else {
      localStorage.removeItem('portal_token');
      localStorage.removeItem('portal_user');
      user.value = null;
    }
  }

  function getAuthHeaders() {
    const t = token.value;
    const headers = { Accept: 'application/json' };
    if (t) headers.Authorization = `Bearer ${t}`;
    return headers;
  }

  async function fetchUser() {
    if (!token.value) return null;
    try {
      const r = await fetch(`${apiBase}/user`, { headers: getAuthHeaders() });
      if (!r.ok) {
        setAuth('', null);
        return null;
      }
      const u = await r.json();
      user.value = u;
      localStorage.setItem('portal_user', JSON.stringify(u));
      return u;
    } catch {
      setAuth('', null);
      return null;
    }
  }

  function loadStoredUser() {
    const stored = localStorage.getItem('portal_user');
    if (stored) {
      try {
        user.value = JSON.parse(stored);
      } catch (_) {
        user.value = null;
      }
    }
    return user.value;
  }

  async function login(email, password) {
    const r = await fetch(`${apiBase}/login`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify({ email, password }),
    });
    if (!r.ok) {
      const err = await r.json().catch(() => ({}));
      throw new Error(err.message || err.errors?.email?.[0] || 'Login failed');
    }
    const data = await r.json();
    setAuth(data.token, data.user);
    return data.user;
  }

  async function logout() {
    try {
      await fetch(`${apiBase}/logout`, { method: 'POST', headers: getAuthHeaders() });
    } catch (_) {}
    setAuth('', null);
  }

  return {
    token,
    user,
    isLoggedIn,
    isManager,
    setAuth,
    getAuthHeaders,
    fetchUser,
    loadStoredUser,
    login,
    logout,
  };
}
