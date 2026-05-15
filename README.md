# Laravel Monolithic Boilerplate

A production-minded **Laravel modular monolith** boilerplate. It deploys as one Laravel application, but the code is organized by feature module so the project can grow without becoming a large unstructured app.

## Stack

- PHP 8.3+
- Laravel 13.x
- PHPUnit 12
- Laravel Pint
- Docker-ready local development

## Architecture

```txt
route → controller → form request → service → repository
```

The current `Users` module uses an in-memory repository so the app runs immediately. Replace it with Eloquent, PostgreSQL, MySQL, SQLite, MongoDB, or another persistence layer when the project needs real storage.

## Structure

```txt
app/
├─ Common/
│  ├─ Api/
│  └─ Exceptions/
├─ Http/
│  └─ Middleware/
├─ Modules/
│  ├─ Health/
│  ├─ Root/
│  └─ Users/
│     ├─ Http/
│     │  ├─ Controllers/
│     │  ├─ Requests/
│     │  └─ Resources/
│     ├─ Models/
│     ├─ Repositories/
│     └─ Services/
└─ Providers/
```

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve --host=0.0.0.0 --port=8000
```

Open:

```txt
http://localhost:8000
http://localhost:8000/health
http://localhost:8000/api/v1/health
http://localhost:8000/api/v1/users
```

## API routes

```txt
GET    /                         Root metadata
GET    /health                   Health check
GET    /api/v1/health            API health check
GET    /api/v1/users             List users
POST   /api/v1/users             Create user
GET    /api/v1/users/{id}        Get user by ID
PATCH  /api/v1/users/{id}        Update user
DELETE /api/v1/users/{id}        Delete user
GET    /up                       Laravel app health route
```

## Example request

```bash
curl -X POST http://localhost:8000/api/v1/users \
  -H "content-type: application/json" \
  -H "accept: application/json" \
  -d '{"name":"Ada Lovelace","email":"ada@example.com"}'
```

## Response format

Success:

```json
{
  "ok": true,
  "data": {},
  "requestId": "..."
}
```

Error:

```json
{
  "ok": false,
  "error": {
    "code": "NOT_FOUND",
    "message": "The requested endpoint was not found."
  },
  "requestId": "..."
}
```

## Test

```bash
php artisan test
```

## Format

```bash
vendor/bin/pint
```

## Docker

```bash
docker compose up --build
```

## Environment notes

Do not commit `.env`. Commit `.env.example` only.

Use Laravel secrets / environment variables for sensitive values such as API keys, database passwords, private tokens, and encryption keys.

## Replacing the in-memory repository

Keep the `UserRepository` interface and replace `InMemoryUserRepository` with a real implementation:

```txt
App\Modules\Users\Repositories\EloquentUserRepository
App\Modules\Users\Repositories\PostgresUserRepository
App\Modules\Users\Repositories\MongoUserRepository
```

Then update the binding in `app/Providers/AppServiceProvider.php`.
