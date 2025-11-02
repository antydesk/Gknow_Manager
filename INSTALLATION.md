# GKnow - Пошаговая инструкция по установке

## 📋 Содержание
1. [Системные требования](#системные-требования)
2. [Установка](#установка)
3. [Настройка базы данных](#настройка-базы-данных)
4. [Первый запуск](#первый-запуск)
5. [Создание Kanban досок](#создание-kanban-досок)
6. [Решение проблем](#решение-проблем)

---

## 🖥️ Системные требования

### Обязательные компоненты:
- **PHP:** 8.1 или выше
- **Composer:** последняя версия
- **Node.js:** 16.x или выше
- **NPM:** 8.x или выше
- **База данных:** PostgreSQL 12+ или MySQL 8.0+
- **Расширения PHP:**
  - BCMath
  - Ctype
  - Fileinfo
  - JSON
  - Mbstring
  - OpenSSL
  - PDO
  - Tokenizer
  - XML
  - GD или Imagick (для обработки изображений)

### Проверка версий:
```bash
php -v
composer -V
node -v
npm -v
```

---

## 📦 Установка

### Шаг 1: Клонирование репозитория
```bash
git clone https://github.com/antydesk/GKnow.git
cd GKnow
```

### Шаг 2: Установка зависимостей PHP
```bash
composer install
```
**Примечание:** Эта команда может занять 3-5 минут в зависимости от скорости интернета.

### Шаг 3: Установка зависимостей Node.js
```bash
npm install
```

### Шаг 4: Настройка окружения
```bash
# Копируем файл конфигурации
cp .env.example .env

# Генерируем ключ приложения
php artisan key:generate
```

---

## 🗄️ Настройка базы данных

### Вариант 1: PostgreSQL (рекомендуется)

1. **Создайте базу данных:**
```bash
# Войдите в PostgreSQL
sudo -u postgres psql

# Создайте базу данных и пользователя
CREATE DATABASE gknow;
CREATE USER gknow_user WITH PASSWORD 'your_secure_password';
GRANT ALL PRIVILEGES ON DATABASE gknow TO gknow_user;
\q
```

2. **Настройте `.env` файл:**
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=gknow
DB_USERNAME=gknow_user
DB_PASSWORD=your_secure_password
```

### Вариант 2: MySQL

1. **Создайте базу данных:**
```bash
# Войдите в MySQL
mysql -u root -p

# Создайте базу данных и пользователя
CREATE DATABASE gknow CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'gknow_user'@'localhost' IDENTIFIED BY 'your_secure_password';
GRANT ALL PRIVILEGES ON gknow.* TO 'gknow_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

2. **Настройте `.env` файл:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gknow
DB_USERNAME=gknow_user
DB_PASSWORD=your_secure_password
```

### Вариант 3: Импорт готового дампа

Если у вас есть файл `database/dump.sql`:

**Для PostgreSQL:**
```bash
psql -U gknow_user -d gknow < database/dump.sql
```

**Для MySQL:**
```bash
mysql -u gknow_user -p gknow < database/dump.sql
```

### Миграции и начальные данные

Если вы НЕ импортировали дамп, выполните:
```bash
# Запустить миграции
php artisan migrate

# Заполнить базу начальными данными (роли, разрешения)
php artisan db:seed
```

---

## 🚀 Первый запуск

### Шаг 1: Сборка фронтенда
```bash
# Для разработки (с hot reload)
npm run dev

# ИЛИ для продакшена
npm run build
```

### Шаг 2: Создание символической ссылки для хранилища
```bash
php artisan storage:link
```

### Шаг 3: Оптимизация (опционально)
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Шаг 4: Запуск сервера разработки
```bash
php artisan serve
```

### Шаг 5: Доступ к приложению

Откройте браузер и перейдите по адресу:
```
http://localhost:8000/admin
```

---

## 👤 Первый вход

### Создание администратора

Если вы использовали сеялки (seeders), будет создан пользователь по умолчанию:
- **Email:** admin@example.com
- **Пароль:** password

**⚠️ ВАЖНО:** Сразу после первого входа измените пароль!

### Создание нового администратора вручную

```bash
php artisan make:filament-user
```

Следуйте инструкциям на экране.

---

## 📊 Создание Kanban досок

### Автоматическое создание через интерфейс

1. Войдите в систему
2. Перейдите в **Проекты**
3. Откройте существующий проект или создайте новый
4. Нажмите кнопку **"New Kanban Board"**
5. Введите название доски (например: `Development`)
   - **Важно:** Название должно быть одним словом с заглавной буквы
   - ✅ Правильно: `Development`, `Marketing`, `Design`
   - ❌ Неправильно: `my board`, `development`, `My Board`
6. Выберите тип доски
7. Нажмите **Создать**

Система автоматически:
- Создаст файл класса доски в `app/Filament/Pages/`
- Создаст последовательность для генерации кодов тикетов
- Зарегистрирует доску в системе

### Ручное создание через консоль

```bash
php artisan make:kanban-board {название} {модель} {модель_статуса} {id_проекта}
```

**Пример:**
```bash
php artisan make:kanban-board Development Ticket TicketStatus 1
```

### Структура файла доски

После создания в `app/Filament/Pages/Development.php` будет создан файл со следующей структурой:

```php
<?php

namespace App\Filament\Pages;

use App\Models\Ticket;
use App\Models\TicketStatus;
use Mokhosh\FilamentKanban\Pages\KanbanBoard;
// ... импорты

class Development extends KanbanBoard
{
    protected static string $model = Ticket::class;
    
    protected static array $baseData = [
        'project' => 1  // ID проекта
    ];
    
    // ... методы
}
```

---

## 🎨 Настройка приложения

### Логотип и брендинг

1. Разместите логотип в `public/storage/SiteLogo/`
2. Обновите путь в `app/Providers/Filament/AdminPanelProvider.php`:

```php
->brandLogo(asset('storage/SiteLogo/logo.svg'))
->brandName('Ваше название')
```

### Языки

Приложение поддерживает 3 языка:
- 🇬🇧 Английский (`en`)
- 🇷🇺 Русский (`ru`)
- 🇦🇲 Армянский (`hy`)

Переключение языка доступно в правом верхнем углу интерфейса.

---

## 🔧 Решение проблем

### Ошибка: "Unable to find component"

```bash
# Очистите весь кеш
php artisan optimize:clear

# Пересоберите компоненты
php artisan livewire:discover
```

### Ошибка прав доступа к storage

```bash
# Linux/Mac
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Или для локальной разработки
chmod -R 777 storage bootstrap/cache
```

### Ошибка при создании тикетов с файлами

Убедитесь, что создана символическая ссылка:
```bash
php artisan storage:link
```

### База данных не подключается

1. Проверьте, что сервис БД запущен:
```bash
# PostgreSQL
sudo systemctl status postgresql

# MySQL
sudo systemctl status mysql
```

2. Проверьте учетные данные в `.env`
3. Проверьте подключение:
```bash
php artisan db:show
```

### Ошибки при миграции

```bash
# Откатить все миграции и запустить заново
php artisan migrate:fresh --seed

# ⚠️ Это удалит все данные!
```

---

## 📚 Дополнительные команды

### Очистка кеша
```bash
# Все сразу
php artisan optimize:clear

# По отдельности
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Просмотр маршрутов
```bash
php artisan route:list
```

### Просмотр списка команд
```bash
php artisan list
```

---

## 🛠️ Режим разработки

### Включение debug режима

В `.env`:
```env
APP_ENV=local
APP_DEBUG=true
```

### Просмотр логов

```bash
tail -f storage/logs/laravel.log
```

---

## 🚀 Продакшн деплой

### Настройки для продакшена

В `.env`:
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com
```

### Оптимизация

```bash
# Установить зависимости без dev-пакетов
composer install --optimize-autoloader --no-dev

# Собрать фронтенд
npm run build

# Кеширование
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Оптимизация composer
composer dump-autoload --optimize
```

### Настройка веб-сервера

**Nginx пример:**
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/GKnow/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

---

## 📞 Поддержка

При возникновении проблем:
1. Проверьте логи: `storage/logs/laravel.log`
2. Откройте issue на GitHub
3. Проверьте документацию Filament: https://filamentphp.com

---

