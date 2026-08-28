up:
	docker compose up -d --build

down:
	docker compose down

logs:
	docker compose logs -f

composer-install:
	docker compose exec backend composer install

npm-install:
	docker compose exec frontend npm install

migrate:
	docker compose exec backend php artisan migrate --seed

