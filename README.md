# Nail Studio — система керування манікюрним салоном

Навчальний масштабний проєкт для дисципліни **«Сучасні фреймворки вебпрограмування»**. Реалізований на **Laravel 12**, PHP 8.2+, MySQL та JWT.

## Реалізовані вимоги

- 14 предметних таблиць БД + службова `migrations`.
- CRUD API для всіх 14 сутностей.
- Пошук/фільтрація та пагінація у CRUD API.
- 3 ролі: `admin`, `master`, `client`.
- JWT: login, me, refresh, logout; роль додається до claims токена.
- Власні сервіси: `FilterService`, `AppointmentService`.
- Cron/Scheduler: `appointments:remind` щодня о 09:00.
- Web UI: публічна сторінка, JWT-вхід, адмін-панель, кабінет майстра, кабінет клієнта.
- Клієнт може створювати запис; майстер — переглядати та змінювати статус власних записів; адміністратор — керувати всіма сутностями.

## Сутності / таблиці

`roles`, `users`, `clients`, `masters`, `service_categories`, `services`, `appointments`, `appointment_services`, `work_schedules`, `reviews`, `promotions`, `materials`, `material_movements`, `notifications`.

## Встановлення на macOS

```bash
brew install php@8.3 composer mysql node
brew services start mysql
mysql -u root
```

У MySQL:

```sql
CREATE DATABASE nail_studio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
exit;
```

У папці проєкту:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate:fresh --seed
php artisan serve
```

У `.env` для локального Homebrew MySQL без пароля:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nail_studio
DB_USERNAME=root
DB_PASSWORD=
```

Відкрити `http://127.0.0.1:8000`.

## Тестові акаунти

| Роль | Email | Пароль |
|---|---|---|
| Admin | admin@nailstudio.test | Admin123! |
| Master | master@nailstudio.test | Master123! |
| Client | client@nailstudio.test | Client123! |

## JWT API

`POST /api/login` повертає bearer token. Захищені маршрути використовують `Authorization: Bearer <token>`.

Основні маршрути: `GET /api/me`, `POST /api/refresh`, `POST /api/logout`, `/api/admin/*`, `/api/client/appointments`, `/api/master/appointments`.

## Cron / Scheduler

Команда:

```bash
php artisan appointments:remind
```

Перевірка розкладу:

```bash
php artisan schedule:list
```

Для реального cron Laravel достатньо запускати `php artisan schedule:run` щохвилини. Для демонстрації викладачу можна вручну виконати `php artisan appointments:remind`.

## Сценарій демонстрації викладачу

1. `php artisan migrate:status` — показати 14 міграцій.
2. `php artisan route:list` — показати CRUD та JWT маршрути.
3. Увійти як Admin — показати всі 14 вкладок, пошук, пагінацію, створення/редагування/видалення.
4. Увійти як Client — створити онлайн-запис із вибором майстра та кількох послуг.
5. Увійти як Master — знайти цей запис і змінити його статус.
6. Показати `app/Services/FilterService.php` і `app/Services/AppointmentService.php`.
7. `php artisan schedule:list` та `php artisan appointments:remind` — продемонструвати cron-операцію.
8. JWT: виконати login через UI або curl та показати bearer token (сам токен не потрібно зберігати у звіті).

## Корисні команди перевірки

```bash
php artisan --version
php artisan migrate:status
php artisan route:list
php artisan schedule:list
php artisan test
```

> `.env` не входить у фінальний архів. Створюйте його з `.env.example`, щоб не передавати `APP_KEY` і `JWT_SECRET`.

## Premium frontend update
Головна сторінка оформлена як premium nail atelier: 18 послуг у 4 категоріях, ціни у гривнях, 3 майстри, акції, відгуки, FAQ, gallery, SPA та блок стандартів сервісу. Після оновлення seed-даних виконайте `php artisan migrate:fresh --seed`.
