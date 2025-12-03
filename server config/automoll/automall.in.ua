# ===============================================
# БЛОК 1: HTTP РЕДИРЕКТ (ПОРТ 80)
# Перенаправляет весь трафик на HTTPS
# ===============================================
server {
    listen 80;
    listen [::]:80;
    server_name automall.in.ua www.automall.in.ua;

    return 301 https://automall.in.ua$request_uri;
}

# ===============================================
# БЛОК 2: HTTPS КОНФИГУРАЦИЯ (ПОРТ 443)
# Основная логика сайта, PHP, Redis и SSL
# ===============================================
server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name automall.in.ua www.automall.in.ua;

    # --- SSL (от Certbot) ---
    ssl_certificate /etc/letsencrypt/live/automall.in.ua/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/automall.in.ua/privkey.pem;
    include /etc/letsencrypt/options-ssl-nginx.conf;
    ssl_dhparam /etc/letsencrypt/ssl-dhparams.pem;

    # Отключаем OCSP (сертификат не поддерживает)
    ssl_stapling off;
    ssl_stapling_verify off;

    # --- Безопасность ---
    add_header Strict-Transport-Security "max-age=63072000; includeSubDomains; preload" always;
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header Referrer-Policy "no-referrer-when-downgrade" always;

    # --- Пути и логи ---
    root /web/sites/automall.in.ua/www;
    index index.php index.html index.htm;
    access_log /web/sites/automall.in.ua/log/access.log;
    error_log /web/sites/automall.in.ua/log/error.log;

    # --- Redis кэш ---
    include /etc/nginx/conf.d/redis-caching.conf;

    # --- Контроль кэширования WordPress ---
    set $cache_zone "WORDPRESS";
    set $skip_cache 0;

    # Пропускать кэш для админки, AJAX, POST, авторизации
    if ($request_method = POST) {
        set $skip_cache 1;
    }
    if ($request_uri ~* "/wp-admin/|/wp-json/|/wp-login\.php|admin-ajax\.php") {
        set $skip_cache 1;
    }
    if ($http_cookie ~* "comment_author|wordpress_logged_in|wp-postpass") {
        set $skip_cache 1;
    }

    # ===============================================
    # SQUIRRLY SEO SITEMAP — ПОЛНОСТЬЮ ВОССТАНОВЛЕНО
    # ===============================================
    location ~ ([^/]*)sitemap(.*)\.xml$ {
        # Общие правила
        rewrite ^/sitemap\.xml$ /index.php?sq_feed=sitemap last;
        rewrite ^/sitemap-posts\.xml$ /index.php?sq_feed=sitemap-post last;
        rewrite ^/sitemap-posts\.xml\?page=([0-9]+)$ /index.php?sq_feed=sitemap-post&page=$1 last;
        rewrite ^/sitemap-pages\.xml$ /index.php?sq_feed=sitemap-page last;
        rewrite ^/sitemap-pages\.xml\?page=([0-9]+)$ /index.php?sq_feed=sitemap-page&page=$1 last;
        rewrite ^/sitemap-categories\.xml$ /index.php?sq_feed=sitemap-category last;
        rewrite ^/sitemap-tags\.xml$ /index.php?sq_feed=sitemap-tag last;
        rewrite ^/sitemap-archives\.xml$ /index.php?sq_feed=sitemap-archive last;
        rewrite ^/sitemap-archives\.xml\?type=([a-z]+)$ /index.php?sq_feed=sitemap-archive&type=$1 last;
        rewrite ^/sitemap-custom-taxonomies\.xml$ /index.php?sq_feed=sitemap-custom-tax last;
        rewrite ^/sitemap-custom-taxonomies\.xml\?page=([0-9]+)$ /index.php?sq_feed=sitemap-custom-post&page=$1 last;
        rewrite ^/sitemap-custom-taxonomies\.xml\?page=([0-9]+)&type=([a-z]+)$ /index.php?sq_feed=sitemap-custom-post&page=$1&type=$2 last;
        rewrite ^/sitemap-custom-posts\.xml$ /index.php?sq_feed=sitemap-custom-post last;
        rewrite ^/sitemap-custom-posts\.xml\?page=([0-9]+)$ /index.php?sq_feed=sitemap-custom-post&page=$1 last;
        rewrite ^/sitemap-custom-posts\.xml\?page=([0-9]+)&type=([a-z]+)$ /index.php?sq_feed=sitemap-custom-post&page=$1&type=$2 last;
        rewrite ^/sitemap-([a-z]+)\.xml$ /index.php?sq_feed=sitemap-$1 last;

        # Длинные таймауты для генерации sitemap
        try_files $uri =404;
        include fastcgi_params;
        fastcgi_pass unix:/var/run/php/php8.4-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;

        fastcgi_connect_timeout 900s;
        fastcgi_send_timeout 900s;
        fastcgi_read_timeout 900s;
        fastcgi_buffer_size 256k;
        fastcgi_buffers 16 256k;
        fastcgi_busy_buffers_size 512k;

        # Не кэшировать sitemap
        fastcgi_cache_bypass 1;
        fastcgi_no_cache 1;
    }

    # --- Обработка запросов ---
    location / {
        try_files $uri $uri/ /index.php?$args;
    }

    # --- Обработка PHP-файлов (ФИКС 502/504) ---
    location ~ \.php$ {
        try_files $uri =404;
        include fastcgi_params;
        fastcgi_pass unix:/var/run/php/php8.4-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;

        # Таймауты — 10 минут
        fastcgi_connect_timeout 600s;
        fastcgi_send_timeout 600s;
        fastcgi_read_timeout 600s;

        # Буферы — для больших ответов
        fastcgi_buffer_size 256k;
        fastcgi_buffers 16 256k;
        fastcgi_busy_buffers_size 512k;

        # Кэширование
        fastcgi_cache_bypass $skip_cache;
        fastcgi_no_cache $skip_cache;
        fastcgi_cache $cache_zone;
        fastcgi_cache_valid 200 301 302 30m;

        add_header X-Redis-Sessions "active";
        add_header X-FastCGI-Cache $upstream_cache_status;
    }

    # --- Безопасность ---
    location ~* (readme\.html|license\.txt|wp-config-sample\.php|\.php$) {
        deny all;
        access_log off;
        log_not_found off;
    }
    location ~ /\.ht {
        deny all;
    }
    location ~ /\.env {
        deny all;
    }

    # --- Кэширование статики ---
    location ~* \.(xml|rss|css|js|jpg|jpeg|png|gif|ico|svg|woff2?|ttf|eot)$ {
        expires 1h;
        add_header Cache-Control "public, must-revalidate, proxy-revalidate";
        access_log off;
    }
}