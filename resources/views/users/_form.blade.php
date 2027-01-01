@php
    $nameColumn = config('role-permession.user_fields.name', 'name');
    $emailColumn = config('role-permession.user_fields.email', 'email');
    $superAdminColumn = config('role-permession.super_admin_column');
    $selectedRoles = old('roles', $selectedRoles ?? []);
    $requirePassword = $requirePassword ?? false;
@endphp

<div class="rp-field">
    <label for="name">{{ __('role-permession::messages.users.name') }}</label>
    <input
        id="name"
        type="text"
        name="name"
        value="{{ old('name', $user?->{$nameColumn} ?? '') }}"
        required
        maxlength="255"
        placeholder="{{ __('role-permession::messages.users.name_placeholder') }}"
    >
</div>

<div class="rp-field">
    <label for="email">{{ __('role-permession::messages.users.email') }}</label>
    <input
        id="email"
        type="email"
        name="email"
        value="{{ old('email', $user?->{$emailColumn} ?? '') }}"
        required
        maxlength="255"
        placeholder="{{ __('role-permession::messages.users.email_placeholder') }}"
    >
</div>

<div class="rp-field">
    <label for="password">{{ __('role-permession::messages.users.password') }}</label>
    <input
        id="password"
        type="password"
        name="password"
        @required($requirePassword)
        minlength="8"
        autocomplete="new-password"
        placeholder="{{ $requirePassword ? __('role-permession::messages.users.password_placeholder') : __('role-permession::messages.users.password_optional') }}"
    >
</div>

<div class="rp-field">
    <label for="password_confirmation">{{ __('role-permession::messages.users.password_confirmation') }}</label>
    <input
        id="password_confirmation"
        type="password"
        name="password_confirmation"
        @required($requirePassword)
        minlength="8"
        autocomplete="new-password"
    >
</div>

@if ($showSuperAdmin ?? false)
    <div class="rp-field">
        <label class="rp-choice" style="justify-content:flex-start;max-width:420px;">
            <input type="hidden" name="super_admin" value="0">
            <input
                type="checkbox"
                name="super_admin"
                value="1"
                @checked((string) old('super_admin', $user?->{$superAdminColumn} ?? false) === '1' || old('super_admin', $user?->{$superAdminColumn} ?? false) === true || old('super_admin', $user?->{$superAdminColumn} ?? false) === 1)
            >
            {{ __('role-permession::messages.users.super_admin') }}
        </label>
    </div>
@endif

<div class="rp-field">
    <label>{{ __('role-permession::messages.users.roles') }}</label>
    <p style="margin:0 0 12px;color:var(--rp-muted);font-size:0.92rem;">
        {{ __('role-permession::messages.users.roles_help') }}
    </p>
    <div style="display:flex;flex-wrap:wrap;gap:8px;">
        @forelse ($roles as $role)
            <label class="rp-choice" style="padding:6px 10px;">
                <input
                    type="checkbox"
                    name="roles[]"
                    value="{{ $role->id }}"
                    @checked(collect($selectedRoles)->contains($role->id))
                >
                {{ $role->translatedName() }}
            </label>
        @empty
            <span class="rp-chip">{{ __('role-permession::messages.users.no_roles') }}</span>
        @endforelse
    </div>
</div>
