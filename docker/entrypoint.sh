#!/bin/sh
set -eu

mkdir -p \
    storage/app/private \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    public/uploads/vivencias

if [ "${DB_CONNECTION:-pgsql}" = "sqlite" ] && [ "${DB_DATABASE:-}" != ":memory:" ]; then
    sqlite_path="${DB_DATABASE:-storage/app/database.sqlite}"
    mkdir -p "$(dirname "$sqlite_path")"
    touch "$sqlite_path"
fi

if [ ! -L public/storage ] && [ ! -e public/storage ]; then
    php artisan storage:link --no-interaction || true
fi

chown -R www-data:www-data storage bootstrap/cache public/uploads

if [ -z "${APP_KEY:-}" ]; then
    key_file=storage/app/laravel.key
    if [ ! -s "$key_file" ]; then
        php artisan key:generate --show --no-ansi > "$key_file"
        chown www-data:www-data "$key_file"
    fi
    APP_KEY="$(cat "$key_file")"
    export APP_KEY
fi

if [ "${DB_CONNECTION:-pgsql}" = "pgsql" ]; then
    echo "Waiting for PostgreSQL at ${DB_HOST:-db}:${DB_PORT:-5432}..."
    php -r '
        $host = getenv("DB_HOST") ?: "db";
        $port = getenv("DB_PORT") ?: "5432";
        $db   = getenv("DB_DATABASE") ?: "gestao_capoeira";
        $user = getenv("DB_USERNAME") ?: "capoeira";
        $pass = getenv("DB_PASSWORD") ?: "capoeira";
        $dsn  = "pgsql:host={$host};port={$port};dbname={$db}";
        $lastError = "";
        for ($i = 0; $i < 30; $i++) {
            try {
                new PDO($dsn, $user, $pass, [PDO::ATTR_TIMEOUT => 2]);
                exit(0);
            } catch (Throwable $e) {
                $lastError = $e->getMessage();
                sleep(1);
            }
        }
        fwrite(STDERR, "PostgreSQL did not become ready in time: {$lastError}\n");
        exit(1);
    '
fi

if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force --no-interaction
fi

if [ "${DB_SEED_ON_EMPTY:-true}" = "true" ]; then
    user_count="$(php -r '
        require "vendor/autoload.php";
        $app = require "bootstrap/app.php";
        $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        echo \App\Models\User::count();
    ' 2>/dev/null || echo "0")"

    if [ "$user_count" = "0" ]; then
        php artisan db:seed --force --no-interaction
    fi
fi

exec "$@"
