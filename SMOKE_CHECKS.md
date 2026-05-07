# Smoke Checks

Быстрые команды для ручной проверки проекта после запуска.

## 0) Поднять сервисы

```powershell
docker compose up -d
docker compose exec php php artisan migrate
```

## 1) Проверить, что API жив

```powershell
curl.exe -s "http://localhost:8080/up"
```

Ожидаемо: JSON/текст без ошибки 5xx.

## 2) Получить записи шуток

```powershell
curl.exe -s "http://localhost:8080/api/records?per_page=5&sort_by=created_at&sort_dir=desc"
```

Ожидаемо: JSON с ключами `data` и `meta`.

## 3) Фильтр + сортировка

```powershell
curl.exe -s "http://localhost:8080/api/records?type=general&sort_by=external_id&sort_dir=asc"
```

Ожидаемо: только `type=general`.

## 4) Отправить визит (город)

```powershell
curl.exe -s -w "`nHTTP_CODE:%{http_code}`n" -X POST "http://localhost:8080/api/track" -H "Content-Type: application/json" -d '{"city":"Moscow"}'
```

Ожидаемо:
- первый визит за час с вашего IP: `recorded=true`, `HTTP_CODE:201`;
- повторный в тот же час: `recorded=false`, `HTTP_CODE:200`.

## 5) Форсировать загрузку шутки

```powershell
docker compose exec php php artisan data-collector:fetch-joke
```

Ожидаемо: `Stored joke external_id=...` или сообщение про дубликат.

## 6) Проверить расписание

```powershell
docker compose exec php php artisan schedule:list
```

Ожидаемо: `data-collector:fetch-joke` с интервалом `* * * * *` (каждую минуту).

## 7) Проверить пользователей

```powershell
docker compose exec mysql mysql -u laravel -psecret laravel -e "SELECT id, name, email FROM users;"
```

Ожидаемо: хотя бы `admin@example.com` (создаётся миграцией).

## 8) Прогнать тесты

```powershell
docker compose exec php php artisan test
```

Ожидаемо: все тесты PASS.
