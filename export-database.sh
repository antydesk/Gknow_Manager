#!/bin/bash

# GKnow Database Export Script
# Скрипт для экспорта базы данных

echo "🗄️  GKnow Database Export Tool"
echo "================================"
echo ""

# Загрузка переменных из .env
if [ -f .env ]; then
    export $(cat .env | grep -v '^#' | xargs)
else
    echo "❌ Файл .env не найден!"
    exit 1
fi

# Определение типа базы данных
DB_TYPE=$DB_CONNECTION
DUMP_DIR="database/dumps"
TIMESTAMP=$(date +%Y%m%d_%H%M%S)

# Создание директории если не существует
mkdir -p $DUMP_DIR

echo "📊 Тип БД: $DB_TYPE"
echo "📁 Директория дампов: $DUMP_DIR"
echo ""

# Выбор типа дампа
echo "Выберите тип дампа:"
echo "1) Полный дамп (структура + данные)"
echo "2) Только структура"
echo "3) Только данные"
read -p "Ваш выбор (1-3): " DUMP_TYPE

case $DUMP_TYPE in
    1)
        DUMP_FILE="$DUMP_DIR/full_dump_$TIMESTAMP.sql"
        ;;
    2)
        DUMP_FILE="$DUMP_DIR/schema_$TIMESTAMP.sql"
        ;;
    3)
        DUMP_FILE="$DUMP_DIR/data_$TIMESTAMP.sql"
        ;;
    *)
        echo "❌ Неверный выбор!"
        exit 1
        ;;
esac

# Экспорт в зависимости от типа БД
if [ "$DB_TYPE" = "pgsql" ]; then
    echo "🔄 Экспорт PostgreSQL базы данных..."
    
    case $DUMP_TYPE in
        1)
            pg_dump -U $DB_USERNAME -h $DB_HOST -p $DB_PORT $DB_DATABASE > $DUMP_FILE
            ;;
        2)
            pg_dump -U $DB_USERNAME -h $DB_HOST -p $DB_PORT --schema-only $DB_DATABASE > $DUMP_FILE
            ;;
        3)
            pg_dump -U $DB_USERNAME -h $DB_HOST -p $DB_PORT --data-only $DB_DATABASE > $DUMP_FILE
            ;;
    esac
    
elif [ "$DB_TYPE" = "mysql" ]; then
    echo "🔄 Экспорт MySQL базы данных..."
    
    case $DUMP_TYPE in
        1)
            mysqldump -u $DB_USERNAME -p$DB_PASSWORD -h $DB_HOST -P $DB_PORT $DB_DATABASE > $DUMP_FILE
            ;;
        2)
            mysqldump -u $DB_USERNAME -p$DB_PASSWORD -h $DB_HOST -P $DB_PORT --no-data $DB_DATABASE > $DUMP_FILE
            ;;
        3)
            mysqldump -u $DB_USERNAME -p$DB_PASSWORD -h $DB_HOST -P $DB_PORT --no-create-info $DB_DATABASE > $DUMP_FILE
            ;;
    esac
else
    echo "❌ Неподдерживаемый тип базы данных: $DB_TYPE"
    exit 1
fi

if [ $? -eq 0 ]; then
    echo ""
    echo "✅ Экспорт завершен успешно!"
    echo "📄 Файл сохранен: $DUMP_FILE"
    
    # Показать размер файла
    SIZE=$(ls -lh $DUMP_FILE | awk '{print $5}')
    echo "📦 Размер файла: $SIZE"
else
    echo ""
    echo "❌ Ошибка при экспорте базы данных!"
    exit 1
fi

echo ""
echo "💡 Совет: Для импорта используйте:"
if [ "$DB_TYPE" = "pgsql" ]; then
    echo "   psql -U $DB_USERNAME -d $DB_DATABASE < $DUMP_FILE"
else
    echo "   mysql -u $DB_USERNAME -p $DB_DATABASE < $DUMP_FILE"
fi

