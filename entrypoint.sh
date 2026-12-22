#!/bin/sh
set -e
# Si .env no trae APP_KEY, se genera una vez y se comparte entre API y worker por un volumen.
if [ -z "$APP_KEY" ]; then
  [ -s /var/appkey/key ] || php -r 'echo "base64:".base64_encode(random_bytes(32));' > /var/appkey/key
  APP_KEY="$(cat /var/appkey/key)"
  export APP_KEY
fi
if [ "$RUN_MIGRATIONS" = "true" ]; then
  php artisan migrate --force
  php artisan db:seed --force
fi
exec "$@"
