# ---------- Stage 0: validate the PHP runtime ----------
FROM php:8.4-fpm-alpine AS php-platform
RUN php -r 'if (version_compare(PHP_VERSION, "8.4.1", "<")) { fwrite(STDERR, "PHP 8.4.1 or newer is required; detected ".PHP_VERSION.PHP_EOL); exit(1); }' \
 && touch /tmp/php-version-verified

# ---------- Stage 1: build front-end assets (Vite) ----------
FROM node:22-alpine AS assets
WORKDIR /app
COPY --from=php-platform /tmp/php-version-verified /tmp/php-version-verified
COPY . .
RUN mkdir -p public/build
RUN npm ci \
 && npm run build \
 && test -s public/build/manifest.json \
 && node -e 'const fs=require("fs"); const path=require("path"); const root="public/build"; const manifest=JSON.parse(fs.readFileSync(`${root}/manifest.json`, "utf8")); const expected=["resources/css/app.css","resources/js/app.js"]; for (const key of expected) { const entry=manifest[key]; if (!entry || typeof entry.file !== "string" || entry.file.length === 0) { throw new Error(`Missing expected Vite entry: ${key}`); } } for (const [key, entry] of Object.entries(manifest)) { for (const asset of [entry.file, ...(entry.css || []), ...(entry.assets || [])]) { if (asset && !fs.existsSync(path.resolve(root, asset))) { throw new Error(`Missing compiled Vite asset referenced by: ${key}`); } } }'

# ---------- Stage 2: PHP + Nginx app image ----------
FROM php-platform AS app

WORKDIR /var/www/html

RUN rm -f /tmp/php-version-verified \
 && apk add --no-cache ca-certificates nginx supervisor git unzip \
 && docker-php-ext-install pdo_mysql bcmath opcache \
 && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

RUN php -r '$required = ["ctype", "dom", "fileinfo", "filter", "hash", "iconv", "json", "libxml", "mbstring", "openssl", "pcre", "session", "tokenizer", "PDO", "pdo_mysql", "bcmath", "Zend OPcache"]; $missing = array_values(array_filter($required, static fn (string $extension): bool => ! extension_loaded($extension))); if ($missing !== []) { fwrite(STDERR, "Missing required production PHP extensions: ".implode(", ", $missing).PHP_EOL); exit(1); } echo "Required production PHP extensions are loaded.".PHP_EOL;'

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Install PHP packages first (cached unless composer files change)
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction --prefer-dist

# App source + built assets
COPY . .
COPY --from=assets /app/public/build ./public/build

RUN composer dump-autoload --optimize --no-dev --no-scripts \
 && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
 && test -s storage/certs/isrgrootx1.pem \
 && chmod 0644 storage/certs/isrgrootx1.pem \
 && chown -R www-data:www-data storage bootstrap/cache

COPY docker/nginx.conf /etc/nginx/http.d/default.conf
COPY docker/supervisord.conf /etc/supervisord.conf
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh && chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 80 10000
ENTRYPOINT ["entrypoint.sh"]
CMD ["supervisord", "-c", "/etc/supervisord.conf"]

