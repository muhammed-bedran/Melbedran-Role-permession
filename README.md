# Melbedran-Role-permession

Composer: **`melbedran/role-permession`**

Laravel package for **roles & abilities** (Gates + Blade + Vue/Inertia) with a built-in, translatable admin UI that plugs into any dashboard layout.

**Requirements:** PHP `^8.2` · Laravel `11` or `12`

---

## Installation

Run these commands in your Laravel project root:

```bash
composer config repositories.melbedran-role-permession vcs https://github.com/muhammed-bedran/Melbedran-Role-permession.git
composer require melbedran/role-permession:^1.2
php artisan melbedran-role-permession:install --migrate
```

During interactive install, the command asks which Blade layout you want to wrap the UI in (or press Enter to use the built-in layout). You can also pass layout flags directly:

```bash
# Traditional @extends dashboard layout (AdminLTE, Metronic, Bootstrap, custom)
php artisan melbedran-role-permession:install --migrate --layout=layouts.admin --section=content --title-section=title

# Blade component layout (Breeze / Jetstream <x-app-layout>)
php artisan melbedran-role-permession:install --migrate --layout=app-layout --layout-type=component --header-slot=header
```

### What gets published

| Path |
|------|
| `config/role-permession.php` |
| `routes/role-permession.php` |
| `app/Http/Controllers/RolePermession/*` |
| `database/migrations/*mrp_*` |
| `resources/views/vendor/role-permession/*` |
| `lang/vendor/role-permession/*` |
| `resources/js/vendor/melbedran-role-permession/*` |

### After install

1. Add `HasRoles` to your User model:

```php
use Melbedran\RolePermession\Concerns\HasRoles;

class User extends Authenticatable
{
    use HasRoles;
}
```

2. Add a `super_admin` boolean column on `users` (or change `super_admin_column` in config).
3. Edit abilities and UI layout in `config/role-permession.php`.
4. Open the UI: **`/admin/roles`**

### Update

```bash
composer update melbedran/role-permession
php artisan melbedran-role-permession:install --force
```

### Uninstall

```bash
php artisan melbedran-role-permession:uninstall --force
composer remove melbedran/role-permession
```

---

## Admin UI & Custom Dashboard Layout

- **Roles:** `/admin/roles`
- **Assign users:** `/admin/roles/users`

Requires `auth` + `super_admin`, or abilities: `roles.view`, `roles.create`, `roles.update`, `roles.delete`.

You can change the layout at any time in `config/role-permession.php`:

```php
'ui' => [
    'enabled' => true,
    'prefix' => 'admin/roles',
    'middleware' => ['web', 'auth'],
    'route_name_prefix' => 'role-permession.',
    'layout' => 'layouts.admin',       // Any @extends view or Blade component
    'layout_type' => 'extends',        // 'extends' or 'component'
    'section' => 'content',            // @section name in your dashboard layout
    'title_section' => 'title',        // Title @section name (null to disable)
    'header_slot' => null,             // Optional slot name for component layouts
    'styles_stack' => null,            // Optional @push stack name (e.g. 'styles')
    'include_styles' => true,          // Scoped .rp-root styles (set false to use your own CSS)
    'show_header' => true,             // Show/hide top nav bar (Roles / Assign users)
    'rtl_locales' => ['ar', 'fa', 'he', 'ur'],
],
```

---

## Translations (English & Arabic + Custom Locales)

All Role & Permission UI pages, alerts, and built-in abilities ship with **English (`en`)** and **Arabic (`ar`)** translations (with automatic RTL direction) and automatically follow Laravel's `app()->getLocale()`.

Published translation files live in:
- `lang/vendor/role-permession/{locale}/messages.php` — UI pages, buttons, tables, flash messages
- `lang/vendor/role-permession/{locale}/abilities.php` — Ability labels & group titles
- `lang/vendor/role-permession/{locale}/roles.php` — Optional role name translations

You can also define multilingual ability labels directly in `config/role-permession.php`:

```php
'abilities' => [
    'posts.view' => ['en' => 'View Posts', 'ar' => 'عرض المقالات'],
    'posts.create' => ['en' => 'Create Posts', 'ar' => 'إنشاء المقالات'],
],

'ability_groups' => [
    'posts' => ['en' => 'Posts', 'ar' => 'المقالات'],
],
```

---

## Usage

### Backend

```php
$user->hasAbility('users.view');
Gate::authorize('users.view');

use Melbedran\RolePermession\Models\Role;
Role::createWithAbilities($request);

use Melbedran\RolePermession\Facades\RolePermession;
RolePermession::label('posts.view');          // Translated label for current locale
RolePermession::translatedCatalog();          // All abilities translated
RolePermession::resolveForUser($request->user());
RolePermession::inertiaAuth($request, fn ($u) => [
    'id' => $u->id,
    'name' => $u->name,
    'super_admin' => $u->super_admin,
]);
```

### Blade

```blade
@canAbility('users.view') ... @endcanAbility

<x-role-permession::can ability="users.delete">
    <button>Delete</button>
</x-role-permession::can>
```

### Vue / Inertia

```js
import { createRolePermessionPlugin } from '@/vendor/melbedran-role-permession/plugin.js'

app.use(createRolePermessionPlugin({
  pageProps: () => props.initialPage.props,
}))
```

```vue
<button v-if="$can('users.create')">Add</button>
```
