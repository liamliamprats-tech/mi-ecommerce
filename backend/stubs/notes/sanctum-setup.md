Sanctum setup (development)

Follow these steps inside the workspace container (recommended) or on the host if you have Composer and PHP:

1) Install the package:

   docker compose exec workspace bash
   cd backend
   composer require laravel/sanctum

2) Publish and migrate:

   php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
   php artisan migrate

3) Configure environment variables (backend/.env.local):

   # Add the domains that should receive stateful authentication cookies
   SANCTUM_STATEFUL_DOMAINS=localhost:3000,127.0.0.1

   # Ensure session cookie settings are compatible with your frontend dev environment
   SESSION_DOMAIN=localhost
   SESSION_SECURE_COOKIE=false

4) Configure CORS (copy the provided config cors.php to config/cors.php or merge options):

   - Ensure 'paths' contains 'sanctum/csrf-cookie' and 'api/*'
   - Set 'allowed_origins' to include http://localhost:3000
   - Set 'supports_credentials' => true

   Example file is available at: backend/stubs/config/cors.php

5) Kernel middleware (recommended for SPA cookie-based auth)

   Open app/Http/Kernel.php and in the $middlewareGroups['api'] array add:

       \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,

   BEFORE other middleware that rely on authentication state.

6) Cookie-based login flow (Sanctum stateful SPA)

   From the frontend (Next.js) do:

   - GET /sanctum/csrf-cookie (this sets the XSRF-TOKEN cookie)
   - POST /login (or your login endpoint that uses session auth) with credentials and with credentials/cookies included
   - Subsequent API calls to routes protected by 'auth:sanctum' will use the session cookie automatically

   Note: Our current API controllers (backend/stubs) provide token-based auth endpoints (/api/auth/login) which return a personal access token. If you prefer cookie-based SPA auth, implement a web-route login that uses session-based authentication or adapt the AuthController.

7) Token-based alternative (personal access tokens)

   - Use the existing POST /api/auth/login which returns a bearer token created via $user->createToken(...)->plainTextToken
   - Include header Authorization: Bearer <token> in subsequent requests to protected routes (auth:sanctum works with tokens too)

8) After configuration, restart the containers (rebuild if necessary):

   docker compose up -d --build

9) Troubleshooting

   - If cookie auth doesn't work, confirm SANCTUM_STATEFUL_DOMAINS matches your frontend origin (no protocol)
   - Ensure config/cors.php allows credentials and the frontend origin
   - Check browser devtools to see cookies and XSRF-TOKEN

