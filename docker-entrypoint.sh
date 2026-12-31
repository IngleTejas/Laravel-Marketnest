#!/usr/bin/env sh
set -e

mkdir -p /tmp/views /tmp/storage/app/public/listings /tmp/storage/framework/sessions /tmp/storage/framework/views /tmp/storage/framework/cache/data /tmp/storage/logs
chmod -R 1777 /tmp/views /tmp/storage

if [ -n "$PORT" ] && [ "$PORT" != "80" ]; then
    sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
    sed -ri "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/*.conf
fi

MIGRATE_URL="${DATABASE_URL_UNPOOLED:-${DB_URL:-${DATABASE_URL:-}}}"
if [ -n "$MIGRATE_URL" ] || [ -n "$DB_HOST" ]; then
    DB_URL="$MIGRATE_URL" php -r '
        $url = getenv("DB_URL");
        $pdo = null;
        if ($url && str_starts_with($url, "postgres")) {
            $u = parse_url($url);
            $host = $u["host"] ?? "";
            $port = $u["port"] ?? 5432;
            $db = ltrim($u["path"] ?? "", "/");
            $user = $u["user"] ?? "";
            $pass = $u["pass"] ?? "";
            $dsn = "pgsql:host=" . $host . ";port=" . $port . ";dbname=" . $db . ";sslmode=require";
            try {
                $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
                $pdo->exec("SELECT pg_advisory_lock(947201)");
            } catch (Throwable $e) {
                fwrite(STDERR, "Advisory lock skipped: " . $e->getMessage() . PHP_EOL);
                $pdo = null;
            }
        }
        passthru("php artisan migrate --force --no-interaction", $code);
        if ($pdo) {
            try { $pdo->exec("SELECT pg_advisory_unlock(947201)"); } catch (Throwable $e) {}
        }
    ' || echo "Warning: startup DB bootstrap encountered an issue"
fi

exec apache2-foreground
