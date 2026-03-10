# Backend MVP – copy into Laravel backend

After `composer create-project laravel/laravel .` in `client-portal/backend/`, copy:

- `database/migrations/*.php` → `backend/database/migrations/`
- `app/Models/*.php` → `backend/app/Models/` (add `role` to User fillable)
- `app/Http/Controllers/Api/*.php` → `backend/app/Http/Controllers/Api/`
- `routes/api.php` → `backend/routes/api.php`
- In `backend/bootstrap/app.php` add `api: __DIR__.'/../routes/api.php'` in withRouting().

- In `backend/app/Models/User.php` add `'role'` to the `$fillable` array.

Then: `php artisan migrate`
