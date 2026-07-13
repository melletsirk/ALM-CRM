#!/bin/sh
set -e

echo "==> ALM CRM: Starting up..."

# Esperar a que la DB esté disponible (hasta 30 segundos)
echo "==> Waiting for database..."
timeout=30
while ! php -r "
    \$pdo = new PDO(
        'pgsql:host=${DB_HOST};port=${DB_PORT};dbname=${DB_DATABASE};sslmode=${DB_SSLMODE:-require}',
        '${DB_USERNAME}',
        '${DB_PASSWORD}'
    );
" 2>/dev/null; do
    timeout=$((timeout - 1))
    if [ "$timeout" -le 0 ]; then
        echo "==> ERROR: Database not reachable after 30s"
        exit 1
    fi
    echo "==> Waiting for DB... ($timeout)"
    sleep 1
done
echo "==> Database is ready!"

# Crea el symlink de storage si no existe
php artisan storage:link --force 2>/dev/null || true

# Cachea configuración, rutas y vistas para producción
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Corre migraciones
echo "==> Running migrations..."
php artisan migrate --force

# Corre seeders (usa firstOrCreate, seguro en redeploys)
echo "==> Running seeders..."
php artisan db:seed --force

echo "==> Starting Nginx + PHP-FPM via supervisord..."
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
