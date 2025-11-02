# 🗄️ Настройка базы данных GKnow

## Быстрый старт

Этот документ содержит пошаговые инструкции по настройке базы данных для проекта GKnow.

---

## 📊 Вариант 1: Создание чистой базы данных (рекомендуется)

### PostgreSQL

#### Шаг 1: Установка PostgreSQL (если не установлен)

**Ubuntu/Debian:**
```bash
sudo apt update
sudo apt install postgresql postgresql-contrib
```

**MacOS:**
```bash
brew install postgresql@14
brew services start postgresql@14
```

#### Шаг 2: Создание базы данных

```bash
# Войдите в PostgreSQL
sudo -u postgres psql

# Выполните следующие команды в psql консоли:
```

```sql
-- Создать базу данных
CREATE DATABASE gknow;

-- Создать пользователя
CREATE USER gknow_user WITH PASSWORD 'YourSecurePassword123!';

-- Дать права пользователю
GRANT ALL PRIVILEGES ON DATABASE gknow TO gknow_user;

-- Для PostgreSQL 15+ нужно также:
\c gknow
GRANT ALL ON SCHEMA public TO gknow_user;

-- Выйти
\q
```

#### Шаг 3: Настройка .env

Откройте файл `.env` и обновите:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=gknow
DB_USERNAME=gknow_user
DB_PASSWORD=YourSecurePassword123!
```

#### Шаг 4: Запуск миграций

```bash
# Выполнить миграции
php artisan migrate

# Заполнить начальными данными
php artisan db:seed
```

---

### MySQL/MariaDB

#### Шаг 1: Установка MySQL (если не установлен)

**Ubuntu/Debian:**
```bash
sudo apt update
sudo apt install mysql-server
sudo mysql_secure_installation
```

**MacOS:**
```bash
brew install mysql
brew services start mysql
```

#### Шаг 2: Создание базы данных

```bash
# Войдите в MySQL
sudo mysql -u root -p

# Введите пароль root
```

```sql
-- Создать базу данных
CREATE DATABASE gknow CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Создать пользователя
CREATE USER 'gknow_user'@'localhost' IDENTIFIED BY 'YourSecurePassword123!';

-- Дать права
GRANT ALL PRIVILEGES ON gknow.* TO 'gknow_user'@'localhost';
FLUSH PRIVILEGES;

-- Выйти
EXIT;
```

#### Шаг 3: Настройка .env

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gknow
DB_USERNAME=gknow_user
DB_PASSWORD=YourSecurePassword123!
```

#### Шаг 4: Запуск миграций

```bash
php artisan migrate
php artisan db:seed
```

---

## 📥 Вариант 2: Экспорт и импорт дампа БД

### Создание дампа (для разработчика)

#### PostgreSQL:
```bash
# Экспорт всей базы
pg_dump -U gknow_user -h localhost gknow > database/dump.sql

# Экспорт только структуры (без данных)
pg_dump -U gknow_user -h localhost --schema-only gknow > database/schema.sql

# Экспорт только данных
pg_dump -U gknow_user -h localhost --data-only gknow > database/data.sql
```

#### MySQL:
```bash
# Экспорт всей базы
mysqldump -u gknow_user -p gknow > database/dump.sql

# Экспорт только структуры
mysqldump -u gknow_user -p --no-data gknow > database/schema.sql

# Экспорт только данных
mysqldump -u gknow_user -p --no-create-info gknow > database/data.sql
```

### Импорт дампа (для пользователя)

#### PostgreSQL:
```bash
# Импорт полного дампа
psql -U gknow_user -d gknow < database/dump.sql

# Импорт структуры
psql -U gknow_user -d gknow < database/schema.sql

# Импорт данных
psql -U gknow_user -d gknow < database/data.sql
```

#### MySQL:
```bash
# Импорт полного дампа
mysql -u gknow_user -p gknow < database/dump.sql

# Импорт структуры
mysql -u gknow_user -p gknow < database/schema.sql

# Импорт данных
mysql -u gknow_user -p gknow < database/data.sql
```

---

## 🏗️ Структура базы данных

### Основные таблицы:

#### Управление пользователями
- `users` - пользователи системы
- `roles` - роли (Super Admin, Manager и т.д.)
- `permissions` - разрешения
- `model_has_roles` - связь пользователей и ролей
- `model_has_permissions` - связь пользователей и разрешений
- `role_has_permissions` - связь ролей и разрешений

#### Проекты
- `projects` - проекты
- `project_statuses` - статусы проектов
- `project_users` - участники проектов
- `project_favorites` - избранные проекты
- `boards` - Kanban доски

#### Тикеты
- `tickets` - задачи/тикеты
- `ticket_statuses` - статусы тикетов
- `ticket_types` - типы тикетов (Bug, Feature и т.д.)
- `ticket_priorities` - приоритеты (Low, High и т.д.)
- `ticket_subscribers` - подписчики на тикеты
- `ticket_activities` - история изменений
- `ticket_hours` - учет времени

#### События
- `events` - календарные события
- `event_users` - участники событий

#### Система
- `media` - медиа файлы (Spatie Media Library)
- `notifications` - уведомления
- `sessions` - сессии пользователей
- `filament_comments` - комментарии
- `activities` - общие активности

---

## 🔄 Сброс базы данных

### ⚠️ ВНИМАНИЕ: Это удалит все данные!

```bash
# Откатить все миграции и запустить заново
php artisan migrate:fresh --seed

# Если нужно сбросить с конкретными сеялками
php artisan migrate:fresh
php artisan db:seed --class=PermissionsSeeder
php artisan db:seed --class=RolePermissionsSeeder
```

## 🔐 Создание первого администратора

### Через команду Filament:

```bash
php artisan make:filament-user
```

Введите данные:
```
Name: Admin
Email: admin@yourcompany.com
Password: ********
```

### Вручную через tinker:

```bash
php artisan tinker
```

```php
$user = App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => bcrypt('password'),
]);

$role = App\Models\Role::where('name', 'Super Admin')->first();
$user->assignRole($role);

exit
```

---

## 📊 Проверка состояния базы данных

### Просмотр информации о БД:

```bash
php artisan db:show
```

### Просмотр таблиц:

```bash
php artisan db:table users
php artisan db:table projects
php artisan db:table tickets
```

### Проверка подключения:

```bash
php artisan tinker
>>> DB::connection()->getPdo();
>>> exit
```

---

## 🔄 Миграции

### Список всех миграций:

```bash
php artisan migrate:status
```

### Откат последней миграции:

```bash
php artisan migrate:rollback
```

### Откат всех миграций:

```bash
php artisan migrate:reset
```

### Запуск конкретной миграции:

```bash
php artisan migrate --path=/database/migrations/2024_10_19_194946_create_projects_table.php
```

---

## 🎯 Начальные данные (Seeders)

Система включает следующие сеялки:

### PermissionsSeeder
Создает разрешения для всех модулей:
- Permission (List, View, Create, Update, Delete)
- Project
- Project Status
- Role
- Ticket
- Ticket Priority
- Ticket Status
- Ticket Type
- User
- Event

### RolePermissionsSeeder
Создает роли с назначенными разрешениями:
- Manage permissions
- Manage roles
- Manage users
- Manage projects
- Manage tickets
- Manage events
- И т.д.

### Запуск сеялок:

```bash
# Все сеялки
php artisan db:seed

# Конкретная сеялка
php artisan db:seed --class=PermissionsSeeder
php artisan db:seed --class=RolePermissionsSeeder
```

---

## 🔒 Безопасность

### Рекомендации:

1. **Используйте сложные пароли** для БД
2. **Не публикуйте** файл `.env` в Git
3. **Регулярно делайте бэкапы:**

```bash
# PostgreSQL автобэкап
pg_dump -U gknow_user gknow > backup_$(date +%Y%m%d_%H%M%S).sql

# MySQL автобэкап  
mysqldump -u gknow_user -p gknow > backup_$(date +%Y%m%d_%H%M%S).sql
```

4. **В продакшене используйте:**
```env
APP_ENV=production
APP_DEBUG=false
```

---

## 📝 Примеры использования

### Создание тестовых данных

```bash
php artisan tinker
```

```php
// Создать проект
$project = App\Models\Project::create([
    'name' => 'Test Project',
    'description' => 'This is a test project',
    'type' => 'simple',
    'status_type' => 'global',
    'owner_id' => 1,
    'ticket_prefix' => 'TST',
]);

// Создать доску
$board = App\Models\Board::create([
    'name' => 'Testing',
    'type' => 'kanban',
    'project_id' => $project->id,
]);

// Создать статус
$status = App\Models\TicketStatus::create([
    'name' => 'To Do',
    'order' => 1,
    'is_default' => true,
]);

exit
```

---

## ✅ Проверка готовности

После настройки проверьте:

- [ ] База данных создана
- [ ] Пользователь БД создан с правами
- [ ] Файл .env настроен
- [ ] Миграции выполнены (`php artisan migrate:status`)
- [ ] Сеялки выполнены
- [ ] Создан первый администратор
- [ ] Можно войти в систему

---

## 🆘 Помощь

**Проблемы с подключением к БД?**

1. Проверьте, что сервис запущен:
```bash
sudo systemctl status postgresql  # или mysql
```

2. Проверьте порт:
```bash
sudo netstat -plnt | grep postgres  # или mysql
```

3. Проверьте подключение:
```bash
php artisan db:show
```

4. Тестовый запрос:
```bash
php artisan tinker
>>> DB::select('SELECT 1');
```

---

Готово! Теперь ваша база данных настроена и готова к работе! 🎉

