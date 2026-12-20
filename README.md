# NASA Space Explorer

Laravel, Inertia.js, React, and PostgreSQL (`todo_list`) single-page app for browsing NASA media and managing bookmarks.

## Setup
1. Install PHP and Node dependencies (`composer install`, `npm install`).
2. Configure `.env` for PostgreSQL (`todo_list`) and generate the app key (`php artisan key:generate`).
3. Run migrations (`php artisan migrate`).
4. Build assets (`npm run build`).
5. Start the server (`php artisan serve`).

## Auth & Routes
- `/login` — Sign in and registration (`AuthController`).
- `/space` — Main explorer and bookmark UI (`BookmarkController@index`), protected by `auth` middleware.
- `/bookmarks` — Create, update, and delete user bookmarks (`BookmarkController`).
- `/logout` — POST logout that invalidates the session and redirects to `/login`.