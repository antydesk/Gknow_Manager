# 📦 Дампы базы данных

Эта директория предназначена для хранения дампов базы данных.

## 📤 Создание дампа

### PostgreSQL (полный дамп)
```bash
pg_dump -U gknow_user -h localhost gknow > database/dumps/gknow_$(date +%Y%m%d).sql
```

### PostgreSQL (только структура)
```bash
pg_dump -U gknow_user -h localhost --schema-only gknow > database/dumps/schema_$(date +%Y%m%d).sql
```

### MySQL (полный дамп)
```bash
mysqldump -u gknow_user -p gknow > database/dumps/gknow_$(date +%Y%m%d).sql
```

### MySQL (только структура)
```bash
mysqldump -u gknow_user -p --no-data gknow > database/dumps/schema_$(date +%Y%m%d).sql
```

## 📥 Импорт дампа

### PostgreSQL
```bash
psql -U gknow_user -d gknow < database/dumps/your_dump.sql
```

### MySQL
```bash
mysql -u gknow_user -p gknow < database/dumps/your_dump.sql
```

## 📝 Примечания

- Дампы не включаются в Git (см. .gitignore)
- Регулярно создавайте бэкапы в продакшене
- Храните дампы в безопасном месте
- Не включайте в дампы чувствительные данные для публичных репозиториев

