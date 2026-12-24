<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Hostinger GitHub deployment

This repository is a Laravel 13 application with a Vite-built frontend. Apache/PHP serves Laravel through `public/index.php`; it is not a standalone Node.js app. In Hostinger Git integration, connect `hamzamaqbool712/flirtablenew`, select branch `main`, source directory `./`, and deployment root `public_html`.

### Exact Hostinger configuration

- Framework/runtime: Laravel 13, PHP 8.4+, Composer 2, Apache with `mod_rewrite`.
- Document root: the Laravel `public` directory. If the plan cannot set it, keep `public_html` and use the rewrite below.
- Build command: `composer install --no-dev --prefer-dist --optimize-autoloader && npm ci && npm run build`.
- Frontend output directory: `public/build`.
- Start command: none; Apache/PHP serves the application.
- Release commands: `php artisan migrate --force`, `php artisan storage:link`, `php artisan optimize`.

When `public_html` is the document root, create `public_html/.htaccess`:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

### Production `.env`

Create this in Hostinger; never commit it. Replace every placeholder with the real production value:

```dotenv
APP_NAME=VibeStories
APP_ENV=production
APP_KEY=base64:GENERATE_WITH_php_artisan_key_generate_show
APP_DEBUG=false
APP_URL=https://your-domain.example
LOG_CHANNEL=stack
LOG_STACK=single
LOG_LEVEL=warning
DB_CONNECTION=mysql
DB_HOST=HOSTINGER_MYSQL_HOST
DB_PORT=3306
DB_DATABASE=HOSTINGER_DATABASE
DB_USERNAME=HOSTINGER_DATABASE_USER
DB_PASSWORD=HOSTINGER_DATABASE_PASSWORD
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=true
CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=local
MAIL_MAILER=smtp
MAIL_HOST=SMTP_HOST
MAIL_PORT=587
MAIL_USERNAME=SMTP_USERNAME
MAIL_PASSWORD=SMTP_PASSWORD
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=no-reply@your-domain.example
MAIL_FROM_NAME="${APP_NAME}"
VITE_APP_NAME="${APP_NAME}"
```

Keep `APP_KEY`, database, SMTP, Stripe, and social-link values private. `AWS_*` variables are only needed if storage is moved to S3-compatible object storage.

### Deployment steps

1. Create the Hostinger MySQL database and user.
2. In **Websites → Manage → Advanced → Git**, connect GitHub and deploy `hamzamaqbool712/flirtablenew`, branch `main`, source `./`, root `public_html`.
3. Select PHP 8.4+ and enable `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `dom`, `ctype`, `json`, `tokenizer`, `xml`, and `curl`.
4. Add the production `.env` values, then run `composer install --no-dev --prefer-dist --optimize-autoloader`, `npm ci`, and `npm run build` over SSH if the Git deployment does not run build hooks.
5. Run `php artisan migrate --force`, `php artisan storage:link`, and `php artisan optimize`.
6. Import `database/vibestories.sql` only when restoring the supplied database snapshot. For a new database, use `php artisan migrate --force` followed by `php artisan db:seed --force`; do not do both against the same populated database.
7. Make `storage` and `bootstrap/cache` writable, then verify `/up` and the home page.

There is no separate API server or `routes/api.php` contract in this repository. The production backend/API base URL is the same origin: `https://your-domain.example`; Laravel routes in `routes/web.php` handle the application requests.
