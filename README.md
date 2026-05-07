# Laravel Data Collector

Laravel 13 проект с DDD-структурой (Domain/Application/Infrastructure/Interfaces), загрузкой шуток по расписанию, API записей, трекингом визитов и дашбордом аналитики.

## Что реализовано

- Консольная команда `data-collector:fetch-joke` (HTTP client + retry + logging).
- Scheduler: запуск команды **каждую минуту**.
- API:
  - `GET /api/records` (pagination, sorting, filter `type`)
  - `POST /api/track` (IP/UA на сервере, город из JSON)
- Уникальные визиты: `ip_address + hour_bucket`.
- Дашборд с авторизацией (Breeze):
  - график визитов по часам
  - круговая (doughnut) диаграмма по городам
- Standalone JS:
  - `public/js/field-type-filter.js`
  - `public/js/visit-tracker.js`
- Docker Compose (php, nginx, mysql, scheduler, optional node).

## Быстрый старт (Docker)

1. Скопировать окружение:

```powershell
copy .env.example .env
```

2. Убедиться, что в `.env`:

```env
APP_URL=http://localhost:8080
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=laravel
DB_PASSWORD=secret
```

3. Установить PHP-зависимости:

```powershell
docker run --rm -v "${PWD}:/app" -w /app composer:latest install
```

4. Поднять контейнеры:

```powershell
docker compose up -d --build
```

5. Ключ и миграции:

```powershell
docker compose exec php php artisan key:generate
docker compose exec php php artisan migrate
```

После миграций создаётся дефолтный пользователь:
- email: `admin@example.com`
- password: `admin`

6. Сборка фронта:

- Вариант A (локально):

```powershell
npm install
npm run build
```

- Вариант B (через Docker node):

```powershell
docker compose --profile frontend run --rm node npm install
docker compose --profile frontend run --rm node npm run build
```

## Проверки

Все команды smoke-проверок собраны в файле `SMOKE_CHECKS.md`.

## Тесты

```powershell
docker compose exec php php artisan test
```

## Лицензия

MIT
