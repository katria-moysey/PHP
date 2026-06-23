# Лабораторна робота №2 — Варіант 10: Спортивний клуб
## Laravel + MySQL/MariaDB

---

## 🚀 Швидкий старт

### 1. Створити новий Laravel-проєкт і скопіювати файли

```bash
composer create-project laravel/laravel:^11.0 lab2-sports
cd lab2-sports
```

Скопіюйте файли з цього архіву поверх відповідних папок проєкту:

```
app/Http/Controllers/   ← QueryBuilderController.php
                           EloquentController.php
                           RelationshipController.php

app/Models/             ← Sport.php, Coach.php, Member.php,
                           Schedule.php, Attendance.php

database/migrations/    ← всі 5 файлів міграцій
database/factories/     ← всі 5 фабрик
database/seeders/       ← DatabaseSeeder.php

routes/                 ← web.php
```

---

### 2. Налаштувати .env

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sports_club
DB_USERNAME=root
DB_PASSWORD=your_password
```

Створити базу даних в MySQL:
```sql
CREATE DATABASE sports_club CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

---

### 3. Запустити міграції та сидер

```bash
php artisan migrate:fresh --seed
```

Очікуваний вивід:
```
Seeded: 5 sports, 10 coaches, 50 members, 30 schedules, 200 attendances.
```

---

### 4. Запустити сервер

```bash
php artisan serve
```

Сервер буде доступний на http://127.0.0.1:8000

---

## 📋 Список маршрутів

### Raw SQL
| Метод | URL | Опис |
|-------|-----|------|
| GET | /raw-demo | Демонстрація всіх raw SQL операцій |

### Query Builder (/qb/*)
| Метод | URL | Опис |
|-------|-----|------|
| GET | /qb/all | Всі члени клубу |
| GET | /qb/filter | Фільтрація (where, whereIn, whereBetween) |
| GET | /qb/selected-columns | Вибрані колонки з аліасами |
| GET | /qb/paginated | Пагінація (по 10 записів) |
| GET | /qb/aggregates | count, avg, min, max, sum |
| GET | /qb/join-inner | INNER JOIN трьох таблиць |
| GET | /qb/join-left | LEFT JOIN (члени без відвідувань) |
| GET | /qb/join-right | RIGHT JOIN (види спорту + кількість тренерів) |
| GET | /qb/insert-update-delete | INSERT → UPDATE → DELETE |

### Eloquent (/eq/*)
| Метод | URL | Опис |
|-------|-----|------|
| GET | /eq/index | all() та фільтрований список |
| GET | /eq/show/{id} | findOrFail($id) |
| POST | /eq/store | Створення члена (JSON body) |
| PUT | /eq/update/{id} | Оновлення |
| DELETE | /eq/destroy/{id} | Видалення (soft delete) |
| GET | /eq/stats | Агрегати по моделі |
| GET | /eq/big-data | Порівняння chunk/cursor/lazy |

### Relationships (/rel/*)
| Метод | URL | Опис |
|-------|-----|------|
| GET | /rel/coach-sport/{id} | Тренер + вид спорту (belongsTo) |
| GET | /rel/sport-coaches/{id} | Вид спорту + тренери (hasMany) |
| GET | /rel/member-schedules/{id} | Член + тренування (belongsToMany) |
| GET | /rel/eager-loading | Eager loading кількох зв'язків |
| GET | /rel/has-attendances | Члени з відвідуваннями (has) |
| GET | /rel/sport-filter/{sport_name} | whereHas фільтрація |
| GET | /rel/with-count | withCount для всіх моделей |
| GET | /rel/all-sports | Всі дані вкладеним eager loading |
| POST | /rel/add-attendance/{mid}/{sid} | Додати відвідування |

---

## 🧪 Тестування через Tinker

```bash
php artisan tinker

# Перевірити зв'язки
>>> Member::with('sport')->first()
>>> Sport::withCount('coaches')->get()
>>> Schedule::with(['coach','sport','attendances'])->first()

# Перевірити кількість записів
>>> Member::count()    // 50+
>>> Coach::count()     // 10
>>> Schedule::count()  // 30
>>> Attendance::count() // ~200
```

---

## 📝 Приклад тіла запиту для POST /eq/store

```json
{
    "sport_id": 1,
    "name": "Олег Іваненко",
    "email": "oleg@example.com",
    "age": 25,
    "phone": "+380991234567"
}
```
