# Laravel Base

A Laravel 12 starter with:

- **URL mapping**: `/{module}/{controller}/{action}/{key}/{value}` resolves to a controller method, no route entry needed
- **Data grids**: [Livewire Tables](https://rappasoft.com/docs/laravel-livewire-tables) with sorting, search, bulk and row actions
- **Forms**: [Filament Forms](https://filamentphp.com/docs/3.x/forms)
- **Roles**: [spatie/laravel-permission](https://spatie.be/docs/laravel-permission)
- **Auth**: login, password reset, profile (no public registration)
- **Users admin** as a working example of all of the above

## Setup

Needs PHP 8.2+, Composer and Node.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm run build
php artisan serve
```

The seeder creates `ADMIN_EMAIL` with `ADMIN_PASSWORD` from `.env`. If the password is empty, it prints a random one.

## URL mapping

`/admin/users/edit/user_id/5` calls `App\Http\Controllers\Admin\UsersController@edit` with `$user_id = 5`.

- Missing parts default to `index`.
- A module is reachable only when it is listed in `config/modules.php`, where you also set its middleware. All modules require login.
- Only public methods declared in the controller itself can be called.
- Both GET and POST are mapped. Laravel checks CSRF on POST only, so do not change data in a GET action.

## Adding a section

1. Controller in `app/Http/Controllers/Admin/`.
2. Grid: a `DataTableComponent` like `app/Livewire/Users/Table.php`.
3. Form: a Livewire component like `app/Livewire/Users/UserForm.php`.
4. Views like `resources/views/admin/users/`, and a link in `resources/views/layouts/navigation.blade.php`.

Livewire components are not covered by the module middleware once rendered, so only render admin components on admin pages.

## Tests

```bash
php artisan test
```
