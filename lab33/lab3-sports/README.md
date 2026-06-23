# Лабораторна робота №3 — Варіант 10: Спортивний клуб
## Laravel 13 + Inertia.js + Vue.js

---

## Структура проєкту

```
app/
├── Contracts/
│   └── ScheduleConflictCheckerInterface.php   ← інтерфейс (Contract)
├── Services/
│   ├── ScheduleConflictChecker.php            ← реальна реалізація
│   └── MockScheduleConflictChecker.php        ← тестова реалізація
├── Providers/
│   └── SportServiceProvider.php               ← реєстрація в IoC
├── Http/
│   ├── Controllers/
│   │   ├── DashboardController.php
│   │   ├── MemberController.php
│   │   └── ScheduleController.php             ← DI через конструктор
│   └── Middleware/
│       ├── EnsureMembershipActive.php         ← before middleware
│       ├── LogRequestDuration.php             ← after middleware
│       └── HandleInertiaRequests.php          ← flash sharing
├── Events/
│   └── AttendanceRecorded.php
├── Listeners/
│   ├── LogAttendance.php                      ← sync (без ShouldQueue)
│   └── SendAttendanceNotification.php         ← async (ShouldQueue)
├── Jobs/
│   └── CalculateWeeklyStats.php               ← фонова задача
└── Models/
    ├── Sport.php
    ├── Coach.php
    ├── Member.php
    ├── Schedule.php
    └── Attendance.php

resources/js/pages/
├── dashboard.vue                              ← статистика
├── members/
│   ├── Index.vue   ← список + пошук debounce + пагінація
│   ├── Create.vue  ← форма useForm()
│   ├── Edit.vue    ← форма useForm() + PUT
│   └── Show.vue    ← деталі + відвідування
└── schedules/
    ├── Index.vue   ← список + пагінація
    ├── Create.vue  ← форма + повідомлення про перевірку конфліктів
    ├── Edit.vue    ← форма PUT
    └── Show.vue    ← форма запису відвідування
```

---

## Встановлення та запуск

### 1. Створити новий проєкт

```bash
laravel new lab3-sports
# Обрати: Vue starter kit, SQLite (або MySQL), Pest
cd lab3-sports
```

### 2. Скопіювати файли з цього архіву

Скопіювати всі файли у відповідні директорії нового проєкту
(вони замінять / доповнять стандартні файли Laravel).

### 3. Налаштувати .env

```dotenv
QUEUE_CONNECTION=database
DB_CONNECTION=sqlite
# або для MySQL:
# DB_CONNECTION=mysql
# DB_DATABASE=lab3_sports
# DB_USERNAME=root
# DB_PASSWORD=
```

### 4. Міграції та сідер

Скопіювати міграції з `database/migrations/all_migrations_reference.php`
у окремі файли (або створити через artisan):

```bash
php artisan make:migration create_sports_table
php artisan make:migration create_coaches_table
php artisan make:migration create_members_table
php artisan make:migration create_schedules_table
php artisan make:migration create_attendances_table
```

Потім вставити відповідний код з файлу-референсу.

```bash
php artisan migrate:fresh --seed
```

### 5. Зареєструвати провайдер

`bootstrap/providers.php`:
```php
return [
    App\Providers\AppServiceProvider::class,
    App\Providers\SportServiceProvider::class,
];
```

### 6. Зареєструвати middleware aliases

У `bootstrap/app.php` → `->withMiddleware(...)`:
```php
$middleware->alias([
    'membership.active' => \App\Http\Middleware\EnsureMembershipActive::class,
    'log.duration'      => \App\Http\Middleware\LogRequestDuration::class,
]);
```

### 7. Збірка фронтенду та запуск

```bash
npm install && npm run build
php artisan serve
# або в режимі розробки:
composer run dev  # запускає сервер + Vite одночасно
```

---

## Тестування компонентів

### Queue (черги)

```bash
# Переконатись, що job з'явився у таблиці jobs (зробити скріншот):
php artisan tinker
>>> \App\Jobs\CalculateWeeklyStats::dispatch(\App\Models\Member::first())->delay(now()->addMinutes(2));

# Запустити обробник черги:
php artisan queue:work --queue=stats,default
```

### Events

```bash
# Перевірити список зареєстрованих listeners:
php artisan event:list

# Вручну тригернути подію через Tinker:
php artisan tinker
>>> \App\Events\AttendanceRecorded::dispatch(
...     \App\Models\Attendance::first(),
...     \App\Models\Schedule::first(),
...     \App\Models\Member::first()
... );
```

### Middleware

```bash
# Деактивувати члена для тестування EnsureMembershipActive:
php artisan tinker
>>> \App\Models\Member::find(1)->update(['is_active' => false]);

# Переглянути логи LogRequestDuration:
tail -f storage/logs/laravel.log
```

### Підміна реалізації Contract

У `app/Providers/SportServiceProvider.php` змінити один рядок:
```php
// Реальна перевірка конфліктів:
ScheduleConflictChecker::class

// Тестова (завжди вільно):
MockScheduleConflictChecker::class
```

---

## Архітектурна схема

```
HTTP Request
     │
     ▼
[Middleware] LogRequestDuration (after — логує час)
     │
     ▼
[Middleware] EnsureMembershipActive (before — перевірка is_active)
     │
     ▼
[Controller] ScheduleController
     │  ← DI: ScheduleConflictCheckerInterface
     │         ↑
     │  [SportServiceProvider] → ScheduleConflictChecker
     │
     ├──► Inertia::render('schedules/Show', [...])
     │         └── Vue SPA (8 сторінок)
     │
     ├──► AttendanceRecorded::dispatch(...)
     │         ├── LogAttendance (sync → Log миттєво)
     │         └── SendAttendanceNotification (async → Queue)
     │
     └──► CalculateWeeklyStats::dispatch()->delay(1 min)
               ├── handle() → Log::info(weekly stats)
               └── failed() → Log::error(...)
```
