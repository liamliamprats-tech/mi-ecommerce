// Simple API client helper
const API_BASE = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000/api';

async function request(path: string, options: RequestInit = {}) {
  const url = `${API_BASE}${path}`;
  const res = await fetch(url, { credentials: 'include', headers: { 'Content-Type': 'application/json' }, ...options });
  const data = await res.json().catch(() => ({}));
  if (!res.ok) throw data;
  return data;
}

// Token-based auth (personal access token)
export async function loginWithToken(email: string, password: string) {
  const res = await request('/auth/login', {
    method: 'POST',
    body: JSON.stringify({ email, password }),
  });
  // res.data.token contains the plainTextToken
  return res.data;
}

export function setAuthToken(token: string) {
  localStorage.setItem('auth_token', token);
}

export function getAuthToken() {
  return localStorage.getItem('auth_token');
}

// Example of using bearer token for protected calls
export async function getMeWithToken() {
  const token = getAuthToken();
  if (!token) throw new Error('No token');
  const res = await fetch(`${API_BASE}/me`, { headers: { Authorization: `Bearer ${token}` } });
  return res.json();
}

// Cookie-based flow (Sanctum stateful SPA)
export async function getCsrfCookie() {
  // This endpoint is provided by Laravel Sanctum
  await fetch('http://localhost:8000/sanctum/csrf-cookie', { credentials: 'include' });
}

export async function loginWithCookies(email: string, password: string) {
  await getCsrfCookie();
  const res = await fetch('http://localhost:8000/login', {
    method: 'POST',
    credentials: 'include',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ email, password }),
  });
  return await res.json();
}
