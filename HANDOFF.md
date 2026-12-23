# VibeStories handoff

The workspace started empty. The application runs on Laravel 13, Blade, MySQL, Tailwind CSS and Vite. The story editor loads TipTap on demand. Local development uses PHP 8.5 and MySQL 9.7. The layout uses self-hosted Source Serif 4 and DM Sans. WebP photos come from the supplied designs. At desktop sizes the small landing photos have limited resolution.

## Local preview

Open [VibeStories](http://127.0.0.1:8018/) or restart with `php artisan serve --host=127.0.0.1 --port=8018`. Register with your own email and a password of at least ten characters. The local mail driver writes verification and recovery links to the Laravel log. The seed account is reserved for editorial content. No shared login is required.

[Full editor](/submit-story) and [compact editor](/submit-story?simple=1) use the same draft system. Open a saved submission before reviewing it. Saving a published or pending story returns it to draft. Autosave is disabled on those versions until the author explicitly saves.

## Editorial decisions

Run `php artisan stories:moderate` to list pending work. Inspect the content and SEO with `php artisan stories:moderate ID`. Replace ID and N with the displayed story ID and revision.

- `php artisan stories:moderate ID publish --revision=N`
- `php artisan stories:moderate ID reject --revision=N`

Content screening is manual. Verified members who opted in receive queued decision emails. No admin panel is included.

## Release checklist

1. Use PHP 8.4 or later with DOM, PDO MySQL and Laravel’s required extensions. Install with `composer install --no-dev --optimize-autoloader` and build with `npm ci && npm run build`. Serve only `public/` over HTTPS. Allow writes to storage and bootstrap/cache.
2. Set a private environment file with a persistent application key, production URL, APP_ENV=production, APP_DEBUG=false, SESSION_SECURE_COOKIE=true, a dedicated MySQL user and SMTP settings. Generate a key only for a new installation. Never ship local credentials or development caches.
3. Run `php artisan migrate --force`. The current seeder includes the site catalog, policy drafts, sample packages and sample stories. Review and replace that content before seeding a new installation with `php artisan db:seed --force`. Keep the hero, editor and trend slots populated. Demo reading times, issue date, popularity and prices are illustrative. Do not use migrate:fresh on a live database.
4. Run `php artisan optimize` and supervise `php artisan queue:work`. Configure database backups, logging, the contact mailbox and mail delivery. Confirm the legal text and age requirements with the site owner. Age is self-attested.
5. Live purchases are disabled. Connect a gateway and verify its signed payment events, merchant account, currency, reference, status and amount before calling Checkout::settle. Local simulation uses the server package price and does not charge money. The sample USD packages offer 7 days, 30 days and lifetime access.
6. Google sign-in displays an integration notice. Add OAuth credentials and callbacks before offering it. Configure the HTTPS video destination in site_settings.video_url. Newsletter signup stores addresses only. Configure consent management, unsubscribe and delivery before sending campaigns. Reporting links to contact instructions. Blocking is not implemented.

## Verification

- Fresh migrations and seeding completed on the new vibestories database.
- `php artisan test` passed 9 tests and 86 assertions using vibestories_test. This database is disposable. Clear local cached configuration before testing.
- Vite production build, Laravel Pint and framework caches passed. Development caches were cleared afterward.
- Browser checks covered public pages, registration, autosave, review, submission confirmation and signed-in pages at desktop and mobile widths. The temporary QA user and submission were removed.

## Routes

| Method | URI | Handler |
|---|---|---|
| GET | `/` | LibraryController@home |
| POST | `/age` | LibraryController@age |
| GET | `/avatar` | AccountController@avatar |
| GET | `/categories` | LibraryController@categories |
| GET | `/categories/{slug}` | LibraryController@listing |
| POST | `/email/verification-notification` | AuthController@resend |
| GET | `/email/verify/{id}/{hash}` | AuthController@verify |
| GET | `/forgot-password` | AuthController@form |
| POST | `/forgot-password` | AuthController@forgot |
| GET | `/info/{slug}` | LibraryController@info |
| GET | `/login` | AuthController@form |
| POST | `/login` | AuthController@enter |
| POST | `/logout` | AuthController@logout |
| POST | `/newsletter` | LibraryController@subscribe |
| GET | `/premium` | PremiumController@index |
| POST | `/premium/{plan}` | PremiumController@purchase |
| GET | `/preview/{story}` | LibraryController@preview |
| GET | `/profile` | AccountController@profile |
| GET | `/recent` | LibraryController@listing |
| GET | `/register` | AuthController@form |
| POST | `/register` | AuthController@enter |
| POST | `/reset-password` | AuthController@reset |
| GET | `/reset-password/{token}` | AuthController@form |
| GET | `/review-story` | WritingController@review |
| POST | `/review-story` | WritingController@submit |
| POST | `/save/{story}` | LibraryController@save |
| GET | `/saved` | LibraryController@listing |
| GET | `/settings` | AccountController@settings |
| POST | `/settings/{section}` | AccountController@update |
| GET | `/sitemap.xml` | LibraryController@sitemap |
| GET | `/stories` | LibraryController@listing |
| GET | `/stories/{slug}` | LibraryController@show |
| GET | `/submissions` | WritingController@index |
| DELETE | `/submissions/{story}` | WritingController@destroy |
| GET | `/submit-story` | WritingController@write |
| POST | `/submit-story` | WritingController@store |
| GET | `/submitted` | WritingController@submitted |
| GET | `/video` | LibraryController@video |

## Migrations

- `database/migrations/0001_01_01_000000_create_users_table.php`
- `database/migrations/0001_01_01_000001_create_cache_table.php`
- `database/migrations/0001_01_01_000002_create_jobs_table.php`
- `database/migrations/2026_12_22_152814_create_notifications_table.php`
- `database/migrations/2026_12_22_152815_create_editorial_tables.php`

## File inventory

New scaffold and project source, including generated project guidance. Runtime storage, caches, browser logs, installed dependencies and compiled Vite outputs are excluded. Keep .env private.

```text
.agents/skills/deploying-to-cloud/SKILL.md
.agents/skills/deploying-to-cloud/reference/checklists.md
.agents/skills/infer-conventions/SKILL.md
.agents/skills/infer-conventions/references/checklist.md
.agents/skills/laravel-best-practices/SKILL.md
.agents/skills/laravel-best-practices/rules/advanced-queries.md
.agents/skills/laravel-best-practices/rules/architecture.md
.agents/skills/laravel-best-practices/rules/blade-views.md
.agents/skills/laravel-best-practices/rules/caching.md
.agents/skills/laravel-best-practices/rules/collections.md
.agents/skills/laravel-best-practices/rules/config.md
.agents/skills/laravel-best-practices/rules/db-performance.md
.agents/skills/laravel-best-practices/rules/eloquent.md
.agents/skills/laravel-best-practices/rules/error-handling.md
.agents/skills/laravel-best-practices/rules/events-notifications.md
.agents/skills/laravel-best-practices/rules/http-client.md
.agents/skills/laravel-best-practices/rules/mail.md
.agents/skills/laravel-best-practices/rules/migrations.md
.agents/skills/laravel-best-practices/rules/queue-jobs.md
.agents/skills/laravel-best-practices/rules/routing.md
.agents/skills/laravel-best-practices/rules/scheduling.md
.agents/skills/laravel-best-practices/rules/security.md
.agents/skills/laravel-best-practices/rules/style.md
.agents/skills/laravel-best-practices/rules/validation.md
.agents/skills/tailwindcss-development/SKILL.md
.agents/skills/testing-best-practices/SKILL.md
.agents/skills/testing-best-practices/rules/assertions.md
.agents/skills/testing-best-practices/rules/endpoint-tests.md
.agents/skills/testing-best-practices/rules/finding-features.md
.agents/skills/testing-best-practices/rules/isolation.md
.agents/skills/testing-best-practices/rules/naming.md
.agents/skills/testing-best-practices/rules/performance.md
.agents/skills/testing-best-practices/rules/review.md
.agents/skills/testing-best-practices/rules/security.md
.agents/skills/testing-best-practices/rules/test-data.md
.claude/skills/deploying-to-cloud/SKILL.md
.claude/skills/deploying-to-cloud/reference/checklists.md
.claude/skills/infer-conventions/SKILL.md
.claude/skills/infer-conventions/references/checklist.md
.claude/skills/laravel-best-practices/SKILL.md
.claude/skills/laravel-best-practices/rules/advanced-queries.md
.claude/skills/laravel-best-practices/rules/architecture.md
.claude/skills/laravel-best-practices/rules/blade-views.md
.claude/skills/laravel-best-practices/rules/caching.md
.claude/skills/laravel-best-practices/rules/collections.md
.claude/skills/laravel-best-practices/rules/config.md
.claude/skills/laravel-best-practices/rules/db-performance.md
.claude/skills/laravel-best-practices/rules/eloquent.md
.claude/skills/laravel-best-practices/rules/error-handling.md
.claude/skills/laravel-best-practices/rules/events-notifications.md
.claude/skills/laravel-best-practices/rules/http-client.md
.claude/skills/laravel-best-practices/rules/mail.md
.claude/skills/laravel-best-practices/rules/migrations.md
.claude/skills/laravel-best-practices/rules/queue-jobs.md
.claude/skills/laravel-best-practices/rules/routing.md
.claude/skills/laravel-best-practices/rules/scheduling.md
.claude/skills/laravel-best-practices/rules/security.md
.claude/skills/laravel-best-practices/rules/style.md
.claude/skills/laravel-best-practices/rules/validation.md
.claude/skills/tailwindcss-development/SKILL.md
.claude/skills/testing-best-practices/SKILL.md
.claude/skills/testing-best-practices/rules/assertions.md
.claude/skills/testing-best-practices/rules/endpoint-tests.md
.claude/skills/testing-best-practices/rules/finding-features.md
.claude/skills/testing-best-practices/rules/isolation.md
.claude/skills/testing-best-practices/rules/naming.md
.claude/skills/testing-best-practices/rules/performance.md
.claude/skills/testing-best-practices/rules/review.md
.claude/skills/testing-best-practices/rules/security.md
.claude/skills/testing-best-practices/rules/test-data.md
.codex/config.toml
.cursor/mcp.json
.cursor/skills/deploying-to-cloud/SKILL.md
.cursor/skills/deploying-to-cloud/reference/checklists.md
.cursor/skills/infer-conventions/SKILL.md
.cursor/skills/infer-conventions/references/checklist.md
.cursor/skills/laravel-best-practices/SKILL.md
.cursor/skills/laravel-best-practices/rules/advanced-queries.md
.cursor/skills/laravel-best-practices/rules/architecture.md
.cursor/skills/laravel-best-practices/rules/blade-views.md
.cursor/skills/laravel-best-practices/rules/caching.md
.cursor/skills/laravel-best-practices/rules/collections.md
.cursor/skills/laravel-best-practices/rules/config.md
.cursor/skills/laravel-best-practices/rules/db-performance.md
.cursor/skills/laravel-best-practices/rules/eloquent.md
.cursor/skills/laravel-best-practices/rules/error-handling.md
.cursor/skills/laravel-best-practices/rules/events-notifications.md
.cursor/skills/laravel-best-practices/rules/http-client.md
.cursor/skills/laravel-best-practices/rules/mail.md
.cursor/skills/laravel-best-practices/rules/migrations.md
.cursor/skills/laravel-best-practices/rules/queue-jobs.md
.cursor/skills/laravel-best-practices/rules/routing.md
.cursor/skills/laravel-best-practices/rules/scheduling.md
.cursor/skills/laravel-best-practices/rules/security.md
.cursor/skills/laravel-best-practices/rules/style.md
.cursor/skills/laravel-best-practices/rules/validation.md
.cursor/skills/tailwindcss-development/SKILL.md
.cursor/skills/testing-best-practices/SKILL.md
.cursor/skills/testing-best-practices/rules/assertions.md
.cursor/skills/testing-best-practices/rules/endpoint-tests.md
.cursor/skills/testing-best-practices/rules/finding-features.md
.cursor/skills/testing-best-practices/rules/isolation.md
.cursor/skills/testing-best-practices/rules/naming.md
.cursor/skills/testing-best-practices/rules/performance.md
.cursor/skills/testing-best-practices/rules/review.md
.cursor/skills/testing-best-practices/rules/security.md
.cursor/skills/testing-best-practices/rules/test-data.md
.editorconfig
.env
.env.example
.gitattributes
.gitignore
.grok/config.toml
.grok/skills/deploying-to-cloud/SKILL.md
.grok/skills/deploying-to-cloud/reference/checklists.md
.grok/skills/infer-conventions/SKILL.md
.grok/skills/infer-conventions/references/checklist.md
.grok/skills/laravel-best-practices/SKILL.md
.grok/skills/laravel-best-practices/rules/advanced-queries.md
.grok/skills/laravel-best-practices/rules/architecture.md
.grok/skills/laravel-best-practices/rules/blade-views.md
.grok/skills/laravel-best-practices/rules/caching.md
.grok/skills/laravel-best-practices/rules/collections.md
.grok/skills/laravel-best-practices/rules/config.md
.grok/skills/laravel-best-practices/rules/db-performance.md
.grok/skills/laravel-best-practices/rules/eloquent.md
.grok/skills/laravel-best-practices/rules/error-handling.md
.grok/skills/laravel-best-practices/rules/events-notifications.md
.grok/skills/laravel-best-practices/rules/http-client.md
.grok/skills/laravel-best-practices/rules/mail.md
.grok/skills/laravel-best-practices/rules/migrations.md
.grok/skills/laravel-best-practices/rules/queue-jobs.md
.grok/skills/laravel-best-practices/rules/routing.md
.grok/skills/laravel-best-practices/rules/scheduling.md
.grok/skills/laravel-best-practices/rules/security.md
.grok/skills/laravel-best-practices/rules/style.md
.grok/skills/laravel-best-practices/rules/validation.md
.grok/skills/tailwindcss-development/SKILL.md
.grok/skills/testing-best-practices/SKILL.md
.grok/skills/testing-best-practices/rules/assertions.md
.grok/skills/testing-best-practices/rules/endpoint-tests.md
.grok/skills/testing-best-practices/rules/finding-features.md
.grok/skills/testing-best-practices/rules/isolation.md
.grok/skills/testing-best-practices/rules/naming.md
.grok/skills/testing-best-practices/rules/performance.md
.grok/skills/testing-best-practices/rules/review.md
.grok/skills/testing-best-practices/rules/security.md
.grok/skills/testing-best-practices/rules/test-data.md
.mcp.json
.npmrc
AGENTS.md
CLAUDE.md
README.md
app/Console/Commands/ModerateStory.php
app/Http/Controllers/AccountController.php
app/Http/Controllers/AuthController.php
app/Http/Controllers/Controller.php
app/Http/Controllers/LibraryController.php
app/Http/Controllers/PremiumController.php
app/Http/Controllers/WritingController.php
app/Http/Requests/StoryRequest.php
app/Models/Category.php
app/Models/LegalPage.php
app/Models/Payment.php
app/Models/PremiumPackage.php
app/Models/Profile.php
app/Models/SavedStory.php
app/Models/SiteSetting.php
app/Models/Story.php
app/Models/StoryAccess.php
app/Models/StoryCategory.php
app/Models/StorySeo.php
app/Models/StoryView.php
app/Models/Submission.php
app/Models/Subscriber.php
app/Models/User.php
app/Models/UserPurchase.php
app/Notifications/StoryDecision.php
app/Policies/StoryPolicy.php
app/Providers/AppServiceProvider.php
app/Services/Checkout.php
artisan
boost.json
bootstrap/app.php
bootstrap/providers.php
composer.json
composer.lock
config/app.php
config/auth.php
config/cache.php
config/database.php
config/filesystems.php
config/logging.php
config/mail.php
config/queue.php
config/services.php
config/session.php
database/.gitignore
database/factories/StoryFactory.php
database/factories/UserFactory.php
database/migrations/0001_01_01_000000_create_users_table.php
database/migrations/0001_01_01_000001_create_cache_table.php
database/migrations/0001_01_01_000002_create_jobs_table.php
database/migrations/2026_12_22_152814_create_notifications_table.php
database/migrations/2026_12_22_152815_create_editorial_tables.php
database/seeders/DatabaseSeeder.php
package-lock.json
package.json
phpunit.xml
public/.htaccess
public/favicon.ico
public/index.php
public/photos/1.webp
public/photos/10.webp
public/photos/11.webp
public/photos/12.webp
public/photos/13.webp
public/photos/14.webp
public/photos/15.webp
public/photos/16.webp
public/photos/17.webp
public/photos/18.webp
public/photos/19.webp
public/photos/2.webp
public/photos/3.webp
public/photos/4.webp
public/photos/5.webp
public/photos/6.webp
public/photos/7.webp
public/photos/8.webp
public/photos/9.webp
public/photos/books-sm.webp
public/photos/books.webp
public/photos/c1-sm.webp
public/photos/c1.webp
public/photos/c2-sm.webp
public/photos/c2.webp
public/photos/c3-sm.webp
public/photos/c3.webp
public/photos/c4-sm.webp
public/photos/c4.webp
public/photos/c5-sm.webp
public/photos/c5.webp
public/photos/c6-sm.webp
public/photos/c6.webp
public/photos/connection.webp
public/photos/discovery.webp
public/photos/editor.webp
public/photos/elena.webp
public/photos/encounters.webp
public/photos/hero-sm.webp
public/photos/hero.webp
public/photos/journal.webp
public/photos/lake-sm.webp
public/photos/lake.webp
public/photos/marriage.webp
public/photos/portrait.webp
public/photos/relationships.webp
public/photos/romance.webp
public/robots.txt
resources/css/app.css
resources/js/app.js
resources/js/writer.js
resources/views/anonymous.blade.php
resources/views/auth.blade.php
resources/views/components/card.blade.php
resources/views/detail.blade.php
resources/views/home.blade.php
resources/views/identity.blade.php
resources/views/info.blade.php
resources/views/layout.blade.php
resources/views/premium.blade.php
resources/views/profile.blade.php
resources/views/review.blade.php
resources/views/settings.blade.php
resources/views/steps.blade.php
resources/views/stories.blade.php
resources/views/submissions.blade.php
resources/views/submitted.blade.php
resources/views/welcome.blade.php
resources/views/write.blade.php
routes/console.php
routes/web.php
tests/Feature/ExampleTest.php
tests/Feature/PlatformTest.php
tests/TestCase.php
tests/Unit/ExampleTest.php
vite.config.js
HANDOFF.md
```
