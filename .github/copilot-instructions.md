# Copilot instructions for App_Covoit

## Project snapshot
- Laravel 11 + Breeze app for military carpooling (`Blabladef`), mostly French UX/text.
- Core domain: `Trajet` (ride), `Reservation` (booking), `User`, `Commune`, `BaseMilitaire`, `Jours`.
- Default locale/timezone are French and Paris (`config/app.php`: `locale=fr`, `timezone=Europe/Paris`).

## Architecture and data flow
- HTTP flow is route/controller/view centric (no service layer yet): `routes/web.php` -> controllers in `app/Http/Controllers` -> Blade views in `resources/views`.
- Main user flows:
  - Search rides: `TrajetController@index/search` + `resources/views/dashboard.blade.php`.
  - Publish/manage rides: `TrajetController@store/update/delete/accept/refuse/remove` + `resources/views/trajets/*`.
  - Reserve/cancel rides: `ReservationController@store/cancel`.
- Notification/messages are file-based, not DB-based: JSON files in `storage/app/messages/{userId}.json` and unread counter in `{userId}_count.json` (used by `TrajetController`, `ReservationController`, `MessageController`).
- File import currently uploads only (no parsing pipeline in controller): `ImportController@store` writes to `storage/app/imports` and logs via `Log`.

## Domain constraints you must preserve
- `reservations` uses a **composite primary key** (`id_passager`, `id_trajet`) in migration/model; avoid assumptions of single `id` for updates/deletes.
- `trajets` capacity is tracked by accepted reservations (`nbr_places_occupe`, `qte_bagages_occupee`), recalculated in accept/remove/cancel flows.
- Regular trips create/use `Jours` rows (`id_jours`) and optional `date_depart` logic (`TrajetRequest`).
- Validation logic is centralized in FormRequests for user/trip creation (`UserRequest`, `TrajetRequest`, `TrajetUpdateRequest`) and custom PNIA rule (`ValidPNIANumber`).

## Frontend conventions (CRITICAL)
- The project is transitioning to a **PURE DSFR** (Système de Design de l'État) implementation. 
- **STRICT RULE:** For any new UI element or refactoring, EXCLUSIVELY use DSFR classes (`fr-btn`, `fr-grid-row`, etc.). 
- **DEPRECATION:** Bootstrap is present but should be replaced by DSFR equivalents whenever a file is edited. Avoid adding new Bootstrap classes.
- **NO TAILWIND:** Do not use Tailwind CSS or inline styles.
- **ACCESSIBILITY:** Always include mandatory DSFR ARIA attributes and respect the official HTML structure for components (e.g., specific nesting for headers and inputs).
- Use Alpine.js only for light client-side interactions (toggles, modals) as integrated in the current layouts.

## Developer workflows (Windows-friendly)
- Initial setup: `composer install` (or update), install JS deps (`npm install`), then `php artisan key:generate` and `php artisan migrate:fresh --seed`.
- Run app: `php artisan serve` and `npm run dev` in parallel terminals.
- `startApp.bat` exists but contains a hardcoded path from an old machine; update it before relying on it.
- Tests: `php artisan test`.
- Formatting: `./vendor/bin/pint`.

## High-value files to inspect before major edits
- Routing: `routes/web.php`, `routes/auth.php`
- Domain logic: `app/Http/Controllers/TrajetController.php`, `app/Http/Controllers/ReservationController.php`
- Persistence model details: `app/Models/Reservation.php`, `app/Models/Trajet.php`, migrations in `database/migrations`
- UI entry points: `resources/views/dashboard.blade.php`, `resources/views/trajets/vosTrajets.blade.php`, `resources/views/layouts/app.blade.php`
- Seed/dev data: `database/seeders/*`
