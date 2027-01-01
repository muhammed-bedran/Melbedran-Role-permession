# Melbedran-Role-permession

Composer: **`melbedran/role-permession`**

Laravel package for **roles & abilities** (Gates + Blade + Vue/Inertia) with a built-in, translatable admin UI that plugs into any dashboard layout.

Packagist: https://packagist.org/packages/melbedran/role-permession

**Requirements:** PHP `^8.2` · Laravel `11` or `12`

---

## تعليمات التشغيل

هذه الخطوات تُنفَّذ داخل **مشروع Laravel** الذي تريد استخدام الباكج فيه، وليس داخل مجلد الباكج نفسه.

### 1) تثبيت الباكج

```bash
composer require melbedran/role-permession
php artisan melbedran-role-permession:install --migrate
```

أثناء التثبيت سيُطلب منك اختيار الـ layout الخاص بلوحة التحكم. اضغط Enter لاستخدام الواجهة الجاهزة، أو حدّد الـ layout مباشرة:

```bash
# لوحة تحكم تستخدم @extends مثل AdminLTE أو layout مخصص
php artisan melbedran-role-permession:install --migrate --layout=layouts.dashboard.index --section=content --title-section=title

# لوحة تحكم تستخدم Blade Component مثل Breeze / Jetstream
php artisan melbedran-role-permession:install --migrate --layout=app-layout --layout-type=component --header-slot=header
```

بعد ضبط `ui.layout` تأخذ كل صفحات الأدوار والمستخدمين هذا الـ layout تلقائياً.

### 2) تجهيز موديل المستخدم

أضف `HasRoles` إلى موديل `User`، وأبقِ `super_admin` ضمن الحقول القابلة للتعبئة:

```php
use Melbedran\RolePermession\Concerns\HasRoles;

class User extends Authenticatable
{
    use HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'super_admin',
    ];
}
```

### 3) عمود المدير العام

أضف عمود `super_admin` من نوع boolean إلى جدول `users` إذا لم يكن موجوداً (أو غيّر الاسم من `super_admin_column` في الإعدادات):

```php
Schema::table('users', function (Blueprint $table) {
    $table->boolean('super_admin')->default(false);
});
```

ثم:

```bash
php artisan migrate
```

اجعل مستخدمك الأول `super_admin = 1` حتى يستطيع فتح صفحات الإدارة.

### 4) الـ layout

الصفحات تقرأ الـ layout من `config/role-permession.php`:

```php
'ui' => [
    'layout' => 'layouts.dashboard.index',
    'layout_type' => 'extends',
    'section' => 'content',
    'title_section' => 'title',
],
```

إذا نشرت ملفات Blade وأردت تحديد الـ layout يدوياً، استخدم نفس أسماء الـ sections التي يعرضها layout لوحة التحكم:

```blade
@extends('layouts.dashboard.index')

@section('title', __('role-permession::messages.roles.title'))

@section('content')
    {{-- محتوى الصفحة --}}
@endsection
```

ضع محتوى الصفحة داخل `@section('content')` إذا كان الـ layout يعرض `@yield('content')`.

### 5) إعداد الصلاحيات

عدّل قائمة الصلاحيات في `config/role-permession.php`:

```php
'abilities' => [
    'posts.view' => ['en' => 'View Posts', 'ar' => 'عرض المقالات'],
    'posts.create' => ['en' => 'Create Posts', 'ar' => 'إنشاء المقالات'],
    'posts.update' => ['en' => 'Update Posts', 'ar' => 'تعديل المقالات'],
    'posts.delete' => ['en' => 'Delete Posts', 'ar' => 'حذف المقالات'],
],
```

أبقِ صلاحيات إدارة الأدوار والمستخدمين كما هي إن أردت استخدام الواجهة:

- `roles.view` / `roles.create` / `roles.update` / `roles.delete`
- `users.view` / `users.create` / `users.update` / `users.delete`

### 6) تشغيل الصفحات

بعد تسجيل الدخول:

| الصفحة | الرابط | اسم الراوت |
|---|---|---|
| الأدوار | `/admin/roles` | `role-permession.roles.index` |
| إنشاء دور | `/admin/roles/create` | `role-permession.roles.create` |
| المستخدمون | `/admin/roles/users` | `role-permession.users.index` |
| إضافة مستخدم | `/admin/roles/users/create` | `role-permession.users.create` |
| تعديل مستخدم | `/admin/roles/users/{user}/edit` | `role-permession.users.edit` |

من صفحة المستخدمين يظهر زر **مستخدم جديد**. يمكن إنشاء مستخدم، تعديله، حذفه، وتعيين أدواره.

الصفحات تتبع لغة المشروع الحالية (`app()->getLocale()`)، وتدعم العربية والإنجليزية.

### 7) الملفات التي تُنشر داخل المشروع

- `config/role-permession.php`
- `routes/role-permession.php`
- `app/Http/Controllers/RolePermession/*`
- `resources/views/vendor/role-permession/*`
- `lang/vendor/role-permession/*`
- `resources/js/vendor/melbedran-role-permession/*`
- `database/migrations/*mrp_*`

### 8) التحديث لاحقاً

```bash
composer update melbedran/role-permession
php artisan view:clear
```

استخدم الأمر التالي فقط إذا أردت استبدال الملفات المنشورة:

```bash
php artisan melbedran-role-permession:install --force
```

---

## Installation

Run these commands in your Laravel project root:

```bash
composer require melbedran/role-permession
php artisan melbedran-role-permession:install --migrate
```

During interactive install, the command asks which Blade layout you want to wrap the UI in (or press Enter to use the built-in layout). You can also pass layout flags directly:

```bash
# Traditional @extends dashboard layout (AdminLTE, Metronic, Bootstrap, custom)
php artisan melbedran-role-permession:install --migrate --layout=layouts.dashboard.index --section=content --title-section=title

# Blade component layout (Breeze / Jetstream <x-app-layout>)
php artisan melbedran-role-permession:install --migrate --layout=app-layout --layout-type=component --header-slot=header
```

After `ui.layout` is set, every roles and users page extends that layout automatically.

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

1. Add `HasRoles` to your User model and keep `super_admin` fillable:

```php
use Melbedran\RolePermession\Concerns\HasRoles;

class User extends Authenticatable
{
    use HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'super_admin',
    ];
}
```

2. Add a `super_admin` boolean column on `users` if it does not exist (or change `super_admin_column` in config).
3. Set the first admin user to `super_admin = 1`.
4. Edit abilities and UI layout in `config/role-permession.php`.
5. Open the UI: **`/admin/roles`**
6. Manage users: **`/admin/roles/users`**
7. Create a user: **`/admin/roles/users/create`**

### Update

```bash
composer update melbedran/role-permession
php artisan view:clear
```

Overwrite published files only when you intend to replace local customizations:

```bash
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
- **Users CRUD:** `/admin/roles/users`
- **Create user:** `/admin/roles/users/create`

Requires `auth` + `super_admin`, or abilities: `roles.view`, `roles.create`, `roles.update`, `roles.delete`, `users.view`, `users.create`, `users.update`, `users.delete`.

Set `ui.layout` and every admin page extends that layout automatically, then fills `@section('content')` and `@section('title')` by default.

If you publish the Blade views and want to point a page at your dashboard yourself, use the same section names your layout yields:

```blade
@extends('layouts.dashboard.index')

@section('title', __('role-permession::messages.roles.title'))

@section('content')
    {{-- page body --}}
@endsection
```

You can change the layout at any time in `config/role-permession.php`:

```php
'ui' => [
    'enabled' => true,
    'prefix' => 'admin/roles',
    'middleware' => ['web', 'auth'],
    'route_name_prefix' => 'role-permession.',
    'layout' => 'layouts.dashboard.index', // Any @extends view or Blade component
    'layout_type' => 'extends',            // 'extends' or 'component'
    'section' => 'content',                // @section name in your dashboard layout
    'title_section' => 'title',            // Title @section name (null to disable)
    'header_slot' => null,                 // Optional slot name for component layouts
    'styles_stack' => null,                // Optional @push stack name (e.g. 'styles')
    'include_styles' => true,              // Scoped .rp-root styles (set false to use your own CSS)
    'show_header' => true,                 // Show/hide top nav bar (Roles / Users)
    'rtl_locales' => ['ar', 'fa', 'he', 'ur'],
],
```

### Route names

| Action | Route name |
|---|---|
| Roles list | `role-permession.roles.index` |
| Create role | `role-permession.roles.create` |
| Store role | `role-permession.roles.store` |
| Edit role | `role-permession.roles.edit` |
| Update role | `role-permession.roles.update` |
| Delete role | `role-permession.roles.destroy` |
| Users list | `role-permession.users.index` |
| Create user | `role-permession.users.create` |
| Store user | `role-permession.users.store` |
| Edit user | `role-permession.users.edit` |
| Update user | `role-permession.users.update` |
| Delete user | `role-permession.users.destroy` |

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
