#!/bin/sh
set -e
cd /var/www/html

PORT="${PORT:-80}"
case "$PORT" in
  ''|*[!0-9]*)
    echo "ERROR: PORT must be a numeric value from 1 to 65535."
    exit 1
    ;;
esac

PORT_NUMBER=$(printf '%s' "$PORT" | sed 's/^0*//')
if [ -z "$PORT_NUMBER" ]; then
  PORT_NUMBER=0
fi

if [ "${#PORT_NUMBER}" -gt 5 ] || [ "$PORT_NUMBER" -lt 1 ] || [ "$PORT_NUMBER" -gt 65535 ]; then
  echo "ERROR: PORT must be a numeric value from 1 to 65535."
  exit 1
fi

PORT="$PORT_NUMBER"
sed -i "s/listen 0.0.0.0:80;/listen 0.0.0.0:${PORT};/" /etc/nginx/http.d/default.conf

if ! grep -q "listen 0.0.0.0:${PORT};" /etc/nginx/http.d/default.conf; then
  echo "ERROR: Nginx port configuration could not be applied."
  exit 1
fi

if [ -z "$APP_KEY" ]; then
  echo "ERROR: APP_KEY is empty. Run 'php artisan key:generate --show' and put it in .env.docker"
  exit 1
fi

mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

php artisan package:discover --ansi || true
php artisan storage:link --force || true

# Note: route:cache is NOT used because routes/web.php has closure routes
php artisan config:cache
php artisan view:cache

exec "$@"
