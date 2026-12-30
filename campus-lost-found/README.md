# Campus Lost & Found

Phase 1 — Web Applications Development II (902452)

## Project Overview

A university website for browsing lost and found notices and viewing item details.

This phase uses temporary sample arrays in the controller. The displayed notices do not represent real reports.

## Team

- Sail
- Doaa
- Shaimaa
- Burooj
- Layan

Individual contributions, student IDs and supporting evidence are documented separately in the submission report.

## Implemented Features

- Home page.
- Notice listing page.
- Item details page with a dynamic ID.
- Four named GET routes.
- Shared Blade layout with navigation and footer.
- Reusable notice card partial.
- Dynamic data displayed using Blade variables, conditions and loops.
- Responsive styling.
- A 404 response for an unknown item ID.

## Development Environment

| Tool | Version |
| --- | --- |
| PHP | 8.5.12 |
| Laravel | 13.43.0 |
| Composer | 2.11.1 |
| Laravel Herd for Windows | 2.1.1 |

## Installation on Another Computer

The following commands are for Windows PowerShell.

1. Install and start Laravel Herd.
2. Place the project folder inside your configured Herd directory.
   For the default directory, use:

   ```text
   C:\Users\YOUR_USERNAME\Herd\campus-lost-found
   ```

3. Open PowerShell and enter the project folder:

   ```powershell
   cd "$env:USERPROFILE\Herd\campus-lost-found"
   ```

4. Install the PHP dependencies from the included lock file:

   ```powershell
   composer install
   ```

5. For a fresh installation without an `.env` file, create it:

   ```powershell
   Copy-Item .env.example .env
   ```

   Do not overwrite an existing configured `.env` file.

6. Open `.env` and update the existing settings:

   ```dotenv
   APP_NAME="Campus Lost & Found"
   APP_ENV=local
   APP_URL=http://campus-lost-found.test

   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync
   ```

   Each setting should appear only once.

7. On the fresh installation, generate the application key:

   ```powershell
   php artisan key:generate
   ```

8. Clear cached configuration:

   ```powershell
   php artisan config:clear
   ```

9. Open the application:

   ```powershell
   herd open
   ```

Local URL:

http://campus-lost-found.test

The custom Phase 1 pages use CSS embedded in the shared layout.
They do not require an npm build or a running Vite server.

No database setup or migrations are required for the Phase 1 pages.

## Routes

| Method | URL | Route Name | Controller Action |
| --- | --- | --- | --- |
| GET | `/` | `home` | `ItemController@home` |
| GET | `/items` | `items.index` | `ItemController@index` |
| GET | `/notices` | `notices.index` | `ItemController@index` |
| GET | `/items/{id}` | `items.show` | `ItemController@show` |

The `/notices` route displays the same listing as `/items`, as planned in the proposal.

To inspect registered routes:

```powershell
php artisan route:list
```

## Main Project Files

| File | Purpose |
| --- | --- |
| `routes/web.php` | Defines the application routes |
| `app/Http/Controllers/ItemController.php` | Provides sample data and selects views |
| `resources/views/layouts/app.blade.php` | Shared layout and responsive CSS |
| `resources/views/home.blade.php` | Home page |
| `resources/views/items/index.blade.php` | Notice listing |
| `resources/views/items/show.blade.php` | Item details |
| `resources/views/items/partials/card.blade.php` | Reusable notice card |

## Request Flow and MVC

Example request: `/items/1`

1. The browser sends a GET request.
2. The route in `routes/web.php` calls `ItemController@show`.
3. The controller finds item 1 in the temporary sample array.
4. The controller passes the item to `items.show`.
5. Blade renders the details inside the shared layout.
6. Laravel returns the HTML response to the browser.

No application data model is used in this phase.
Temporary controller arrays stand in for the future data layer.
Database models will be added in Phase 2.

## Demonstration Steps

1. Open `/` and check the home page.
2. Select "Browse Notices" and verify that four notices appear.
3. Open "Black Backpack" and check its details.
4. Return to the list and open "Blue Water Bottle".
5. Verify that its status is "Returned".
6. Open `/notices` and verify that the notice list appears.
7. Open `/items/999` and verify that Laravel returns 404.
8. Narrow the browser window and check the responsive layout.
9. Use the navigation links to return to the home page.

These are manual demonstration steps, not an automated test suite.

## Deferred to Phase 2

- Database tables and Eloquent models.
- Registration, login and permissions.
- Creating, editing and deleting notices.
- Updating item status.
- Administrator review.
- Input validation and security features.
- APIs, automated testing and deployment, according to Phase 2 instructions.

## Submission Notes

Include the application source, `composer.json`, `composer.lock`,
`.env.example` and this README.

Do not include:

- `vendor/`
- `node_modules/`
- `.env`
- Passwords or other secrets
- Personal data or runtime logs

The report, contribution evidence and group video are separate deliverables.

## References and AI Assistance

- Course handouts for Laravel setup, routing, controllers and Blade.
- Laravel documentation: https://laravel.com/docs
- Laravel Herd: https://herd.laravel.com/windows

ChatGPT provided step-by-step setup guidance, generated the initial
custom controller, routes, Blade templates, styling and README text,
and assisted with troubleshooting.

The team must review and adapt this material, understand the code,
and accurately document each member's actual contribution.
