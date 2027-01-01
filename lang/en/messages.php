<?php

return [
    'brand_title' => 'Role Permissions',
    'brand_subtitle' => 'Manage roles & abilities',

    'nav' => [
        'roles' => 'Roles',
        'assign_users' => 'Assign users',
    ],

    'roles' => [
        'title' => 'Roles',
        'new' => 'New role',
        'create_title' => 'Create role',
        'edit_title' => 'Edit role',
        'edit_heading' => 'Edit role: :name',
        'empty' => 'No roles yet. Create the first role to assign abilities.',
        'name' => 'Name',
        'role_name' => 'Role name',
        'role_name_placeholder' => 'e.g. Editor',
        'abilities' => 'Abilities',
        'abilities_count' => ':count set',
        'abilities_help' => 'Choose Allow, Deny, or leave as Inherit (not stored).',
        'allow' => 'Allow',
        'deny' => 'Deny',
        'inherit' => 'Inherit',
        'no_abilities' => 'No abilities in :file. Add your catalog there first.',
        'confirm_delete' => 'Delete this role?',
        'created' => 'Role created successfully.',
        'updated' => 'Role updated successfully.',
        'deleted' => 'Role deleted successfully.',
    ],

    'users' => [
        'title' => 'Assign users',
        'heading' => 'Assign roles to users',
        'search_placeholder' => 'Search name or email',
        'empty' => 'No users found.',
        'user' => 'User',
        'roles' => 'Roles',
        'no_roles' => 'No roles yet',
        'updated' => 'User roles updated successfully.',
        'missing_trait' => 'User model must use the HasRoles trait.',
    ],

    'actions' => [
        'back' => 'Back',
        'cancel' => 'Cancel',
        'create' => 'Create role',
        'save' => 'Save',
        'save_changes' => 'Save changes',
        'edit' => 'Edit',
        'delete' => 'Delete',
        'search' => 'Search',
    ],
];
