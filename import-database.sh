#!/bin/bash

# GKnow Database Import Script
# Скрипт для импорта базы данных

echo "📥 GKnow Database Import Tool"
echo "================================"
echo ""

# Загрузка переменных из .env
if [ -f .env ]; then
    export $(cat .env | grep -v '^#' | xargs)
else
    echo "❌ Файл .env не найден!"
    exit 1
fi

DB_TYPE=$DB_CONNECTION

echo "📊 Тип БД: $DB_TYPE"
echo ""

# Выбор файла дампа
echo "Доступные дампы в database/dumps/:"
ls -lh database/dumps/*.sql 2>/dev/null | awk '{print $9, "("$5")"}'

echo ""
read -p "Введите путь к файлу дампа (или перетащите файл сюда): " DUMP_FILE

# Удаление кавычек если файл был перетащен
DUMP_FILE=$(echo $DUMP_FILE | tr -d "'\"")

if [ ! -f "$DUMP_FILE" ]; then
    echo "❌ Файл не найден: $DUMP_FILE"
    exit 1
fi

echo ""
echo "⚠️  ВНИМАНИЕ: Это удалит все текущие данные в базе!"
read -p "Вы уверены? (yes/no): " CONFIRM

if [ "$CONFIRM" != "yes" ]; then
    echo "❌ Импорт отменен"
    exit 0
fi

echo ""
echo "🔄 Импорт базы данных..."

# Импорт в зависимости от типа БД
if [ "$DB_TYPE" = "pgsql" ]; then
    # Сброс базы данных
    psql -U $DB_USERNAME -h $DB_HOST -p $DB_PORT -d $DB_DATABASE -c "DROP SCHEMA public CASCADE; CREATE SCHEMA public;"
    
    # Импорт дампа
    psql -U $DB_USERNAME -h $DB_HOST -p $DB_PORT -d $DB_DATABASE < $DUMP_FILE
    
elif [ "$DB_TYPE" = "mysql" ]; then
    # Импорт дампа
    mysql -u $DB_USERNAME -p$DB_PASSWORD -h $DB_HOST -P $DB_PORT $DB_DATABASE < $DUMP_FILE
else
    echo "❌ Неподдерживаемый тип базы данных: $DB_TYPE"
    exit 1
fi

if [ $? -eq 0 ]; then
    echo ""
    echo "✅ Импорт завершен успешно!"
    echo ""
    echo "🔄 Очистка кеша приложения..."
    php artisan optimize:clear
    echo ""
    echo "✨ Готово! База данных восстановлена."
else
    echo ""
    echo "❌ Ошибка при импорте базы данных!"
    exit 1
fi

