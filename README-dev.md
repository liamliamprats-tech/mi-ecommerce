# Development README

## Requisitos
- Docker
- Docker Compose

## Levantar el entorno

1. Copia `.env.example` a `.env` y ajusta variables si lo necesitas.

2. Levanta los contenedores:

```bash
docker compose up -d --build
```

3. Entrar al workspace (opcional) para ejecutar comandos composer/npm:

```bash
docker compose exec workspace bash
```

4. Instalar dependencias backend:

```bash
docker compose exec backend composer install
```

5. Generar APP_KEY:

```bash
docker compose exec backend php artisan key:generate
```

6. Migraciones y seeders (cuando existan):

```bash
docker compose exec backend php artisan migrate --seed
```

7. Frontend:

```bash
docker compose exec frontend npm install
# En dev:
docker compose exec frontend npm run dev
```

## Servicios
- Frontend: http://localhost:3000
- Backend: http://localhost:8000
- Mailpit: http://localhost:8025

