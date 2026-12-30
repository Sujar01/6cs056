# Training Institute Management System

Laravel coursework for Advanced Full Stack Development. This branch includes student and course CRUD, enrollment links, JSON APIs, live search, student pagination and responsive Tailwind views.

**Coursework status** — Workshop 4 is incomplete. Registration, login, roles and course ownership restrictions are absent. Workshop 5 course search therefore has no ownership filtering. Keep this as a local coursework prototype until those requirements are completed. See [the workshop report](docs/workshop-report.md).

## Run locally in Ubuntu

Use PHP 8.3 or newer compatible with Laravel 13, Composer, Node.js 22 and npm. PHP needs the database driver for the database you choose.

```bash
git clone --branch Workshop-6 https://github.com/Sujar01/6cs056.git
cd 6cs056
composer install
cp .env.example .env
php artisan key:generate
npm ci
npm run build
```

For the coursework MySQL setup, create a new database in your local MySQL instance. Set the matching connection, database name and your local database credentials in `.env`. Keep that file local. The example defaults to MySQL.

```bash
php artisan migrate
php artisan serve
```

Open http://127.0.0.1:8000. Use Students and Courses in the navigation. Create a course, then create or edit a student and select courses to enroll them. Use the search boxes and the student Previous and Next buttons to verify the lists.

For a quick SQLite-only local run, create a new empty file and change the two database settings in `.env` to `DB_CONNECTION=sqlite` and `DB_DATABASE` set to the absolute path printed below. Then run the same migration and serve commands.

```bash
touch database/database.sqlite
realpath database/database.sqlite
```

For live frontend development, run `npm run dev` in a second terminal while Laravel is running. Rebuild with `npm run build` when using compiled assets.

## Checks

```bash
php artisan route:list
php artisan migrate:status
php artisan test
php artisan optimize:clear
```

The automated database tests use an isolated in-memory SQLite connection. Migration status uses your configured local database. Review its configuration before migrating an existing database.

The JSON endpoints are `/api/students` and `/api/courses`. Both support listing, creation, viewing, updating and deletion. The report includes HTTP test evidence and responsive screenshots.

## Attribution

The workshop briefs and the [reference repository](https://github.com/np03cs4a240277-alt/6CS056-Workshop) informed the implementation. The existing project structure and field names were retained where practical. Confirm the course collaboration and attribution rules before submission.
