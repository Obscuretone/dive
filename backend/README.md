# Dive Backend

Laravel API for tasks, subtasks, and Mistral-powered task splitting.

## Endpoints

- `GET /api/tasks`
- `POST /api/tasks`
- `GET /api/tasks/{taskId}`
- `PATCH /api/tasks/{taskId}`
- `DELETE /api/tasks/{taskId}`
- `POST /api/tasks/{taskId}/split`

## Development

Follow the [MariaDB setup in the project README](../README.md#backend-setup).
With `.env` configured for the local `dive` schema, run these commands here.

```bash
php artisan migrate
php artisan serve --host=127.0.0.1 --port=8080
```

## Tests

Set up the separate `dive_test` schema and user as described in the
[project README](../README.md#checks). Feature tests recreate tables in that
schema.

```bash
php artisan test
```
