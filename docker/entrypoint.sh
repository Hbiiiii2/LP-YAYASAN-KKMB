#!/usr/bin/env bash
set -euo pipefail

cd /var/www/html

# Ensure runtime writable and uploads folders exist with Apache permissions
mkdir -p writable/cache writable/logs writable/session writable/uploads writable/debugbar public/uploads/spmb
chown -R www-data:www-data writable public/uploads

# Optionally wait for MySQL to become reachable
if [ "${DB_WAIT:-false}" = "true" ]; then
  echo "[ykkmb] Waiting for MySQL database to be ready..."
  for i in $(seq 1 30); do
    if php -r '
      $h = getenv("database.default.hostname") ?: "db";
      $p = (int)(getenv("database.default.port") ?: 3306);
      $u = getenv("database.default.username") ?: "root";
      $pw = getenv("database.default.password") ?: "";
      $d = getenv("database.default.database") ?: "ykkmb_db";
      $m = @new mysqli($h, $u, $pw, $d, $p);
      if (!$m->connect_errno) { $m->close(); exit(0); }
      exit(1);
    '; then
      echo "[ykkmb] MySQL connection established."
      break
    fi
    sleep 2
  done
fi

# Optionally run migrations on container startup
if [ "${AUTO_MIGRATE:-false}" = "true" ]; then
  echo "[ykkmb] Running CodeIgniter 4 migrations..."
  php spark migrate --all || true
fi

exec "$@"
