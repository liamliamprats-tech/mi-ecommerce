Auth usage examples

This file documents two authentication approaches supported by the backend scaffold:

1) Token-based authentication (personal access tokens)
   - Use endpoint POST /api/auth/login which returns a token (our AuthController in backend/stubs uses createToken())
   - Store the token securely in memory or localStorage (note: localStorage is vulnerable to XSS; consider HttpOnly cookies for production)
   - Include Authorization: Bearer <token> in requests to protected endpoints

2) Cookie-based authentication (Laravel Sanctum stateful SPA)
   - Requires configuring Sanctum and CORS as documented in backend/stubs/notes/sanctum-setup.md
   - Flow:
     a) GET /sanctum/csrf-cookie (sets XSRF-TOKEN cookie)
     b) POST /login (session-based login) with credentials and credentials included
     c) Subsequent requests include cookies automatically (credentials: 'include' on fetch)

Examples and helper functions are available in frontend/services/auth.service.ts

Security notes
- For SPAs, cookie-based auth with HttpOnly cookies + CSRF protection is recommended for better security.
- For third-party clients (mobile apps), token-based auth (personal access token or OAuth) is appropriate.
