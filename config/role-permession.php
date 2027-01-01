<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Abilities catalog (code => label or code => ['en' => ..., 'ar' => ...])
    |--------------------------------------------------------------------------
    |
    | Each label can be:
    |  - A plain string:      'posts.create' => 'Create Posts'
    |  - A per-locale array:  'posts.create' => ['en' => 'Create Posts', 'ar' => 'إنشاء مقال']
    |  - A translation key:   'posts.create' => 'permissions.posts_create'
    |
    | You can also translate abilities in lang/{locale}/vendor/role-permession/abilities.php.
    |
    */
    'abilities' => [
        'roles.view' => 'View Roles',
        'roles.create' => 'Create Roles',
        'roles.update' => 'Update Roles',
        'roles.delete' => 'Delete Roles',
        'users.view' => 'View Users',
        'users.create' => 'Create Users',
        'users.update' => 'Update Users',
        'users.delete' => 'Delete Users',
    ],

    /*
    |--------------------------------------------------------------------------
    | User model columns used by the users CRUD screens
    |--------------------------------------------------------------------------
    */
    'user_fields' => [
        'name' => 'name',
        'email' => 'email',
        'password' => 'password',
    ],

    /*
    |--------------------------------------------------------------------------
    | Optional ability group labels (prefix => label or ['en' => ..., 'ar' => ...])
    |--------------------------------------------------------------------------
    */
    'ability_groups' => [
        // 'posts' => ['en' => 'Posts', 'ar' => 'المقالات'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Super-admin column on the user model (null = disabled)
    |--------------------------------------------------------------------------
    */
    'super_admin_column' => 'super_admin',

    'models' => [
        'role' => Melbedran\RolePermession\Models\Role::class,
        'role_ability' => Melbedran\RolePermession\Models\RoleAbility::class,
    ],

    'tables' => [
        'roles' => 'roles',
        'role_abilities' => 'role_abilities',
        'role_user' => 'role_user',
    ],

    'morph' => 'authorizable',

    'register_gates' => true,

    /*
    |--------------------------------------------------------------------------
    | Load package migrations automatically
    |--------------------------------------------------------------------------
    */
    'load_migrations' => true,

    'blade' => [
        'enabled' => true,
        'can' => 'canAbility',
        'cannot' => 'cannotAbility',
        'canAny' => 'canAnyAbility',
        'canAll' => 'canAllAbility',
    ],

    /*
    |--------------------------------------------------------------------------
    | Built-in admin UI (Blade)
    |--------------------------------------------------------------------------
    |
    | Plug the UI into any dashboard layout in your project:
    |
    | Set ui.layout and the pages will extend it automatically.
    | If you publish the Blade files, you can also write:
    |    @extends('layouts.dashboard.index')
    |    @section('title', '...')
    |    @section('content') ... @endsection
    |
    | 1) Traditional Blade @extends layout (AdminLTE, Metronic, Bootstrap, custom):
    |    'layout' => 'layouts.dashboard.index',
    |    'layout_type' => 'extends',
    |    'section' => 'content',
    |    'title_section' => 'title',
    |
    | 2) Blade component layout (Breeze / Jetstream <x-app-layout>):
    |    'layout' => 'app-layout',
    |    'layout_type' => 'component',
    |    'header_slot' => 'header',
    |
    */
    'ui' => [
        'enabled' => true,
        'prefix' => 'admin/roles',
        'middleware' => ['web', 'auth'],
        'route_name_prefix' => 'role-permession.',
        'layout' => 'role-permession::layouts.ui',
        'layout_type' => 'extends',
        'section' => 'content',
        'title_section' => 'title',
        'header_slot' => null,
        'styles_stack' => null,
        'include_styles' => true,
        'show_header' => true,
        'rtl_locales' => ['ar', 'fa', 'he', 'ur'],
    ],

];
