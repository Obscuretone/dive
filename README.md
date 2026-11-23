# Dive

Dive is a todo app for turning vague work into smaller, doable next actions.

The backend stores tasks and subtasks. The frontend gives you a compact task list and detail view. The AI splitter uses Mistral to create practical subtasks, with shared cooldown handling for provider rate limits.

## Stack

- Laravel 12 API
- MariaDB for local development and feature tests
- React 18 with Vite
- Mistral chat completions for task splitting

## Layout

- `backend/` - Laravel API
- `frontend/` - React client

## Prerequisites

- PHP 8.2 or newer with `pdo_mysql`
- Composer
- A running local MariaDB server
- Node 26 or newer
- npm
- A Mistral API key if you use AI splitting

## Backend Setup

Connect to your local MariaDB server as an administrator and create the
development and test schemas. Choose a different local password for each user.

```sql
CREATE DATABASE dive CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE dive_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE USER 'dive'@'127.0.0.1' IDENTIFIED BY 'replace-with-development-password';
CREATE USER 'dive_test'@'127.0.0.1' IDENTIFIED BY 'replace-with-test-password';
GRANT ALL PRIVILEGES ON dive.* TO 'dive'@'127.0.0.1';
GRANT ALL PRIVILEGES ON dive_test.* TO 'dive_test'@'127.0.0.1';
```

Set up a fresh backend environment.

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
```

Set `DB_PASSWORD` in `backend/.env` to the development password. The other
database values already match the accounts above.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dive
DB_USERNAME=dive
DB_PASSWORD=replace-with-development-password
```

Set the Mistral values in `backend/.env` if you want to use AI splitting.

```bash
MISTRAL_API_KEY=
MISTRAL_MODEL=mistral-large-latest
MISTRAL_ENDPOINT=https://api.mistral.ai/v1/chat/completions
MISTRAL_TIMEOUT=30
```

Run migrations and start the API.

```bash
php artisan migrate
php artisan serve --host=127.0.0.1 --port=8080
```

The API will be available at `http://127.0.0.1:8080/api`.

## Frontend Setup

```bash
cd frontend
npm install
cp .env.example .env 2>/dev/null || printf 'VITE_DIVE_API=http://127.0.0.1:8080/api\n' > .env
npm start -- --port 3001
```

The frontend will be available at `http://localhost:3001`.

By default, the frontend expects the API at `http://127.0.0.1:8080/api`. Override it in `frontend/.env`:

```bash
VITE_DIVE_API=http://127.0.0.1:8080/api
```

## AI Splitting

Dive sends the selected task, its ancestors, and any existing subtasks to Mistral and expects a JSON response containing subtasks. The backend creates those subtasks in order and returns them to the frontend.

When Mistral returns `429`, Dive reads `Retry-After`, stores a local cooldown, and returns the retry window to the frontend. That keeps repeated split attempts from hammering the provider while the key is cooling down.

## API

```bash
GET    /api/tasks
POST   /api/tasks
GET    /api/tasks/{taskId}
PATCH  /api/tasks/{taskId}
DELETE /api/tasks/{taskId}
POST   /api/tasks/{taskId}/split
```

## Checks

For backend checks, create the test environment and set `DB_PASSWORD` in
`backend/.env.testing` to the test user's password. Laravel recreates tables in
the dedicated local `dive_test` schema during feature tests.

```bash
cd backend
cp .env.testing.example .env.testing
php artisan key:generate --env=testing
```

```bash
php artisan test
composer audit
```

Frontend:

```bash
cd frontend
npm test
npm run build
npm audit
```
