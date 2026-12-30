# Workshop comparison and test report

## Scope and sources

The six supplied workshop briefs define the requirements below. The reference repository has branches named `workshop1`, `workshop2`, `workshop3`, `workshop4`, `workshop5` and `Workshop6`. The starting point for this repository was `Workshop-2`. The reference is [6CS056-Workshop](https://github.com/np03cs4a240277-alt/6CS056-Workshop). Its branches informed the implementation. The course collaboration rules were not supplied.

Both projects use Laravel 13 and require PHP ^8.3. The starting repository used MySQL settings in its environment example, with SQLite supported by Laravel. Its existing schema uses singular view directories `student` and `course` and plural resource routes. Course descriptions are nullable in the starting repository, so the implementation retains that behavior.

## Workshop 1

- **Brief** — MySQL-backed student and course CRUD, migrations, models, forms and validation. The wider scenario also describes a many-to-many relationship.
- **Reference** — Independent student and course models, migrations and Blade CRUD views.
- **Starting project** — Both models, tables and CRUD views were already present, with date casting and an age accessor.
- **Changes** — Preserved the existing fields and CRUD. Added the course_student pivot, both Eloquent relationships, enrollment selection on the student form and enrolled records on detail pages. The brief defers the relationship without specifying a later implementation, so this UI is an adaptation.
- **Verification** — Web CRUD, validation and enrollment tests passed using SQLite. MySQL execution and the separate student-server deployment were not verified.

## Workshop 2

- **Brief** — Resource controllers and routes, named links, route model binding, shared layout and reusable Blade components.
- **Reference** — Separate controllers, resource routes and components for forms, navigation, alerts and deletion.
- **Starting project** — Already had the controller methods, named routes, model binding, shared layout and components.
- **Changes** — Retained the MVC structure and reusable views. Shared validation moved into the FormRequest classes for Workshop 3.
- **Verification** — Web pages, redirects, validation and missing-record responses passed automated tests.

## Workshop 3

- **Brief** — Separate student and course REST controllers, API routes, form requests, JSON resources and appropriate response codes.
- **Reference** — Separate API controllers, request classes, resources and Laravel API component setup.
- **Starting project** — No API routes, API controllers, resources or form request classes.
- **Changes** — Added separate API controllers and resources, shared request validation and registered the API routes in the application bootstrap. The Laravel API component and token-related additions from the reference were not installed.
- **Verification** — Both resources passed list, create, show, update, delete and invalid-input tests. Actual local HTTP results are shown in the [student evidence](screenshots/students-api-http-results.png) and [course evidence](screenshots/courses-api-http-results.png).

## Workshop 4

- **Brief** — Registration, login and logout, user roles, course ownership and administrator access, with shared student records.
- **Reference** — Authentication pages and controller, role and ownership migrations, model relationships and access rules.
- **Starting project** — No application authentication, roles or course ownership.
- **Status** — Incomplete. These features and their required checks were not implemented. Do not treat this branch as a complete Workshop 4 submission or deploy it for real student records.

## Workshop 5

- **Brief** — Fetch-based course search and student search with ten records per page, previous/next controls, debouncing, cancellation and error handling.
- **Reference** — Separate search and data endpoints with JavaScript-driven tables.
- **Starting project** — Static lists of all records.
- **Changes** — Added named endpoints before the resource routes, a shared list script, search and student pagination. Browser rows use Blade templates and text content. Course results are not restricted by ownership because Workshop 4 is incomplete.
- **Verification** — Automated endpoint tests cover matching, empty results and pagination. Browser evidence appears in [course search](screenshots/course-search-desktop.png) and [student list](screenshots/students-desktop.png).

## Workshop 6

- **Brief** — Tailwind v4 and Vite, responsive navigation, forms, tables, detail pages, alerts and authentication pages.
- **Reference** — Tailwind integration and utility-styled Blade views.
- **Starting project** — Tailwind and Vite dependencies existed, while application views loaded a traditional public stylesheet.
- **Changes** — Enabled the Vite entry points, styled the shared layout and CRUD views with responsive utilities, and generated an npm lockfile. Authentication views remain absent with Workshop 4.
- **Verification** — Production build passed. Browser screenshots cover [mobile](screenshots/students-mobile.png), [tablet](screenshots/students-tablet.png), [desktop](screenshots/students-desktop.png) and the [student form](screenshots/student-form-desktop.png).

## Test results

- PHP syntax checks passed for application, bootstrap, configuration, migration, route and test PHP files.
- `php artisan route:list --except-vendor` listed 27 routes.
- `php artisan migrate` and `php artisan migrate:status` passed on a new SQLite database. All seven migrations were marked as run.
- `php artisan optimize:clear` passed with an isolated SQLite connection and array cache.
- `php artisan test` passed 9 tests with 112 assertions using SQLite in memory.
- `npm run build` passed with Vite 8.
- Playwright exercised search, pagination, both JSON CRUD flows, and layouts at 390, 768 and 1280 pixels against a separate SQLite demo database. Screenshots contain fictional sample data.

## Remaining work

Workshop 4 is incomplete, including the ownership behavior required by Workshop 5 and the authentication views required by Workshop 6. The MySQL connection, course collaboration rules and student-server deployment still need verification. The briefs request reports and screenshots for submission through the university portal. This report contains the available evidence. No portal submission was made.

See [the changed-file list](changed-files.md) for the repository changes.
