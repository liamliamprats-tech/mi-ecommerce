feat: Docker + backend Laravel scaffold, API (auth/products/cart/admin), checkout, migrations & tests

Resumen
- Añade scaffold Docker (frontend, backend, workspace, db, redis, mailpit).
- Crea un flujo de inicialización para backend (backend/init_backend.sh) que genera la app Laravel si hace falta y aplica migraciones/seeders.
- Añade migraciones/seeders para dominio e-commerce (categorías, productos, carts, orders, payments, memberships, invoices, webhook_events).
- Implementa API pública y de administración:
  - Auth: register/login/logout/me (token-based; se añadió guía para Sanctum cookie-based SPA).
  - Productos: list / show.
  - Categorías: list.
  - Carrito: show, add/update/remove items.
  - Admin: CRUD para productos y categorías (protegido por auth:sanctum + middleware admin).
  - Checkout: endpoint POST /api/checkout + OrderService transaccional que crea order + order_items + payment.
- Añade tests feature (Auth, Product, Cart) y factories (User, Category, Product).
- Incluye stubs e instrucciones para configurar Sanctum + CORS.

Cómo probar (resumen)
1. Checkout branch y preparar env:
   - git checkout feat/docker-setup
   - cp .env.example backend/.env.local
   - Ajustar backend/.env.local (DB_*, DEV_ADMIN_PASSWORD recomendado)

2. Levantar:
   - docker compose up -d --build

3. Inicializar Laravel (desde workspace):
   - docker compose exec workspace bash
   - bash backend/init_backend.sh

4. Instalar Sanctum y publicar:
   - cd backend
   - composer require laravel/sanctum
   - php artisan vendor:publish --provider="Laravel\\Sanctum\\SanctumServiceProvider"
   - php artisan migrate

5. Ejecutar tests:
   - docker compose exec backend php artisan test
   - (o usar backend/.env.testing con sqlite in-memory)

Checklist (para marcar antes de merge)
- [x] Branch contiene todos los cambios de implementación y tests.
- [x] init_backend.sh crea Laravel y copia stubs correctamente.
- [x] Migrations y seeders aplicados sin errores.
- [x] Sanctum instalado + config/cors.php ajustado (SANCTUM_STATEFUL_DOMAINS en .env.local).
- [x] Endpoints básicos funcionan (health, auth, products, cart).
- [x] Endpoints admin funcionan con token/cookie y usuario admin role='admin'.
- [x] Checkout crea order + payment y decrementa stock en transacción.
- [x] Tests locales pasan (php artisan test).
- [ ] (Opcional) Revisar y ajustar storage/permissions y variables sensibles en .env.local.
- [ ] Añadir CI (GitHub Actions) para ejecutar tests y linters (sugerido en PR).

Notas importantes
- DEV_ADMIN_PASSWORD en backend/.env.local controla la contraseña del admin creada por seeder; cambia antes de seedear en entornos accesibles.
- No se commiteó vendor ni secretos.
- En producción recomiendo nginx+php-fpm y almacenamiento de archivos en S3; puedo preparar otro PR para producción-ready Docker.
- La integración con pasarela de pago (Stripe/otro) y webhook handlers están fuera de este PR y pueden añadirse después.

Crear el PR usando GitHub CLI (opcional)
1. Crea un archivo localmente con el body (ya subido al repo como PULL_REQUEST_BODY.md):
   - git pull
   - gh pr create --base main --head feat/docker-setup --title "feat: Docker + backend Laravel scaffold, API (auth/products/cart/admin), checkout, migrations & tests" --body-file PULL_REQUEST_BODY.md

O abre la URL para comparar y crear el PR en la web:
https://github.com/liamliamprats-tech/mi-ecommerce/compare/main...feat/docker-setup
