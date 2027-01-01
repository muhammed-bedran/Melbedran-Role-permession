<div class="rp-field">
    <label for="name">{{ __('role-permession::messages.roles.role_name') }}</label>
    <input
        id="name"
        type="text"
        name="name"
        value="{{ old('name', $role->name ?? '') }}"
        required
        maxlength="255"
        placeholder="{{ __('role-permession::messages.roles.role_name_placeholder') }}"
    >
</div>

<div class="rp-field">
    <label>{{ __('role-permession::messages.roles.abilities') }}</label>
    <p style="margin:0 0 12px;color:var(--rp-muted);font-size:0.92rem;">
        {{ __('role-permession::messages.roles.abilities_help') }}
    </p>

    @foreach ($grouped as $group => $abilities)
        <div class="rp-group">
            <div class="rp-group-title">{{ $group }}</div>
            @foreach ($abilities as $code => $label)
                @php
                    $current = old("abilities.$code", $selected[$code] ?? 'inherit');
                @endphp
                <div class="rp-ability">
                    <div>
                        <strong>{{ $label }}</strong>
                        <span class="rp-ability-code">{{ $code }}</span>
                    </div>
                    <label class="rp-choice">
                        <input type="radio" name="abilities[{{ $code }}]" value="allow" @checked($current === 'allow')>
                        {{ __('role-permession::messages.roles.allow') }}
                    </label>
                    <label class="rp-choice">
                        <input type="radio" name="abilities[{{ $code }}]" value="deny" @checked($current === 'deny')>
                        {{ __('role-permession::messages.roles.deny') }}
                    </label>
                    <label class="rp-choice">
                        <input type="radio" name="abilities[{{ $code }}]" value="inherit" @checked($current === 'inherit')>
                        {{ __('role-permession::messages.roles.inherit') }}
                    </label>
                </div>
            @endforeach
        </div>
    @endforeach

    @if (empty($grouped))
        <div class="rp-empty">
            {{ __('role-permession::messages.roles.no_abilities', ['file' => 'config/role-permession.php']) }}
        </div>
    @endif
</div>
