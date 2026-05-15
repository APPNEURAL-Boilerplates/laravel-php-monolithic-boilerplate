.PHONY: install dev test format check docker-up docker-build

install:
	composer install
	cp -n .env.example .env || true
	php artisan key:generate --ansi

dev:
	php artisan serve --host=0.0.0.0 --port=8000

test:
	php artisan test

format:
	vendor/bin/pint

check:
	php artisan test

docker-up:
	docker compose up

docker-build:
	docker compose up --build
