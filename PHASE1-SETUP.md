# Phase 1 setup (run from the project root, in PowerShell)

## 1. Install packages

```powershell
composer require laravel/breeze --dev
php artisan breeze:install blade      # choose PHPUnit when asked about testing
composer require spatie/laravel-permission
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
npm install
```

## 2. Copy the Phase 1 files into the same paths in your project

(overwrite `routes/web.php` and `database/seeders/DatabaseSeeder.php` when asked)

## 3. Edit four existing files

### app/Models/User.php
- add `use Spatie\Permission\Traits\HasRoles;`
- add `HasRoles` to the `use HasFactory, Notifiable;` line inside the class
- add `'is_active'` to the fillable fields
- add `'is_active' => 'boolean'` to the casts

### bootstrap/app.php
Replace the empty `->withMiddleware(...)` callback body with:

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
        'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
        'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
    ]);

    $middleware->web(append: [
        \App\Http\Middleware\EnsureUserIsActive::class,
    ]);
})
```

### resources/views/layouts/navigation.blade.php
Right after the existing Dashboard `<x-nav-link>` (inside the same `<div>`), add:

```blade
@can('users.manage')
    <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
        {{ __('Users') }}
    </x-nav-link>
@endcan
```

### routes/auth.php (disable public sign-up; admins create accounts)
Delete or comment out the two `register` routes (`GET /register` and `POST /register`).
Then delete `tests/Feature/Auth/RegistrationTest.php`, since it tests those routes.

## 4. Migrate, seed, run

```powershell
php artisan migrate
php artisan db:seed
php artisan test
npm run dev          # keep this running in a second terminal
php artisan serve
```

Log in at http://127.0.0.1:8000/login with any of these (password: `password`):
admin@bnmams.test, editor@bnmams.test, reporter@bnmams.test, subeditor@bnmams.test, producer@bnmams.test

## 5. Commit

```powershell
git add .
git commit -m "feat: phase 1 auth, roles, per-role dashboards, admin user management"
git tag v0.1-auth
```
