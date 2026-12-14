```bash
set -a && source db/.env && set +a && mariadb -u "$DB_USER" -p"$DB_PASSWORD" "$DB_DATABASE" < db/db.sql
```