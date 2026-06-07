# example-project.net

Laravel + Vue 3 SSR assessment codebase. Mirrors the **Marketing Mindset** local dev setup: Apache proxies frontend traffic to Node/Vite SSR; Laravel serves `/api/*`.

> **Candidates:** see [`ASSESSMENT.md`](./ASSESSMENT.md) for the practical task.

## Stack

| Layer | Tech |
|---|---|
| Backend | PHP 8.2+, Laravel 11, Layer Frame 2 |
| Frontend | Vue 3, Vite, TypeScript, Pinia |
| SSR dev server | Express on port **8088** (`FrontEnd/Server/`) |
| Data | MySQL |

## Repo layout

```
app/Modules/     Laravel domain modules (User, Role, Auth, …)
app/Http/        API controllers
routes/          api/public, api/user, api/admin route files
FrontEnd/        Vue app, SSR entry, Node dev server
database/        Migrations and seeders
Generators/      LF2 module generators (app + frontend)
public/          Laravel web root
public-cdn/      Static CDN vhost root
```

## Prerequisites

- PHP 8.2+, Composer
- Node.js LTS, npm
- MySQL 8+
- Apache (recommended on Windows) or nginx with reverse proxy

## Setup

### 1. Backend

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Create MySQL database `example_project` and set credentials in `.env`.

```bash
php artisan migrate
php artisan db:seed --class=Database\Seeders\FirstDatabaseSeeder
```

### 2. Frontend

```bash
cd FrontEnd
cp .env.example .env
npm install
npm run dev
```

Dev SSR runs at `http://local.example-project.net:8088`.

### 3. Hosts file

```
127.0.0.1   local.example-project.net
127.0.0.1   cdn.local.example-project.net
```

### 4. Apache virtual host

Adjust paths to your local clone (example uses `E:/Sync/www1/other/example-project`).

**`httpd-vhosts.conf`**

```apache
<VirtualHost *:80>
    ServerName local.example-project.net

    ProxyPass /css http://local.example-project.net:8088/css
    ProxyPassReverse /css http://local.example-project.net:8088/css

    # Proxy everything except /api/* to the Node.js SSR server
    ProxyPassMatch ^/(?!api/).* http://local.example-project.net:8088
    ProxyPassReverse / http://local.example-project.net:8088

    # Laravel serves /api/*
    DocumentRoot "E:/Sync/www1/other/example-project/public"

    <Directory "E:/Sync/www1/other/example-project/public">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    RewriteEngine On
    RewriteCond %{REQUEST_URI} ^/api/
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^/api/(.*)$ /index.php [L]

    ErrorLog logs/example-project-error.log
    CustomLog logs/example-project.log common
</VirtualHost>

<VirtualHost *:80>
    DocumentRoot "E:/Sync/www1/other/example-project/public-cdn"
    ServerName cdn.local.example-project.net

    <Directory "E:/Sync/www1/other/example-project/public-cdn">
        Options All
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Restart Apache after editing vhosts.

### 5. Verify

| Check | URL |
|---|---|
| Health | `http://local.example-project.net/api/public/health-check` |
| App | `http://local.example-project.net` |
| Admin (after login) | `http://local.example-project.net/admin/users` |

**Seed login:** `admin@example-project.net` / `admin`

## Architecture notes (vs production MM)

This repo uses **Laravel 11** and **central route files** (`routes/admin.php`, etc.). Production Marketing Mindset uses **Laravel 13** and auto-discovers routes from `app/Modules/*/Routes/`. Module and Layer Frame patterns are the same.

Local runtime matches MM:

```
Browser → Apache (local.example-project.net)
           ├─ /api/*  → Laravel (public/)
           └─ /*      → Node SSR (:8088)
```

## Testing

```bash
php artisan test
```

## Generators

LF2 scaffolds for new modules:

```bash
cd Generators/generator-lf2/app && npm install
node index.js

cd Generators/generator-lf2/fe && npm install
node index.js
```

## Security

If you discover security issues in this assessment repo, email info@cyberma.net.
