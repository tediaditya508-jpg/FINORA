#!/bin/sh
set -eu

log() {
    printf '%s\n' "$*" >&2
}

# ---------------------------------------------------------------------------
# FINORA production entrypoint
# ---------------------------------------------------------------------------

# Railway variables are sometimes pasted with wrapping quotes or trailing
# whitespace/newlines. Normalise the key without changing its value. The key
# itself is never printed.
if [ -n "${APP_KEY:-}" ]; then
    APP_KEY="$(printf '%s' "$APP_KEY" \
        | tr -d '\r\n' \
        | sed -e 's/^[[:space:]]*//' -e 's/[[:space:]]*$//' -e 's/^"//' -e 's/"$//' -e "s/^'//" -e "s/'\$//")"
    export APP_KEY
fi

if [ -z "${APP_KEY:-}" ]; then
    log "FATAL: APP_KEY is not set."
    log "Add APP_KEY to the Railway service variables. Generate one with: php artisan key:generate --show"
    exit 1
fi

# Laravel's default cipher is AES-256-CBC and requires a 32-byte key. Accept
# both the standard base64:... format and a raw 32-character key.
if ! php -r '
    $key = getenv("APP_KEY") ?: "";
    if (str_starts_with($key, "base64:")) {
        $decoded = base64_decode(substr($key, 7), true);
        $key = $decoded === false ? "" : $decoded;
    }
    exit(strlen($key) === 32 ? 0 : 1);
'; then
    log "FATAL: APP_KEY is invalid. Laravel needs a 32-byte key, usually in base64:... format."
    log "Generate a valid key with: php artisan key:generate --show (never commit or log it)."
    exit 1
fi

# Send application exceptions to stderr by default so Railway captures them.
# An explicit LOG_CHANNEL configuration still takes precedence.
if [ -z "${LOG_CHANNEL:-}" ]; then
    LOG_CHANNEL="stderr"
    export LOG_CHANNEL
fi

if [ "${APP_DEBUG:-false}" = "true" ]; then
    log "WARNING: APP_DEBUG=true in production. Set APP_DEBUG=false."
fi

log "FINORA boot: APP_ENV=${APP_ENV:-unset} APP_DEBUG=${APP_DEBUG:-unset} DB_CONNECTION=${DB_CONNECTION:-unset} SESSION_DRIVER=${SESSION_DRIVER:-unset} CACHE_STORE=${CACHE_STORE:-unset} LOG_CHANNEL=${LOG_CHANNEL:-unset} APP_URL=${APP_URL:-unset}"

# Ensure Laravel writable directories exist even when a volume is mounted over
# storage/app/public (the named volume starts empty and is owned by root).
mkdir -p \
    storage/app/public \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache

if [ ! -L public/storage ]; then
    rm -rf public/storage
    php artisan storage:link || true
    chown -h www-data:www-data public/storage || true
fi

# Railway injects environment variables at runtime. Remove configuration and
# route caches that may have been compiled into an older image so the app never
# serves a stale APP_URL or stale proxy settings. This only removes cache files.
gosu www-data php artisan config:clear || true
gosu www-data php artisan route:clear || true

# Run pending migrations (idempotent and never destructive). This guarantees
# users, password_reset_tokens, sessions, cache, jobs, and FINORA tables exist
# on a brand-new Railway database. Set RUN_MIGRATIONS=false to skip.
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    attempt=1

    while :; do
        if gosu www-data php artisan migrate --force --no-interaction; then
            break
        fi

        if [ "$attempt" -ge 5 ]; then
            log "FATAL: database migrations failed after ${attempt} attempts. Check the DB_* variables and that the Railway database is reachable."
            exit 1
        fi

        log "Migration attempt ${attempt} failed; retrying in 5s..."
        attempt=$((attempt + 1))
        sleep 5
    done
fi

# Remove stale compiled Blade views from a previous image or volume. This is
# cache maintenance only and never touches application or user data.
gosu www-data php artisan view:clear || true

exec gosu www-data "$@"
