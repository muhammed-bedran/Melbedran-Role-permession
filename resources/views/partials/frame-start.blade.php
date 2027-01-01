@php
    $rpNamePrefix = config('role-permession.ui.route_name_prefix', 'role-permession.');
    $rpLocale = app()->getLocale();
    $rpIsRtl = in_array($rpLocale, config('role-permession.ui.rtl_locales', ['ar', 'fa', 'he', 'ur']), true);
    $rpIsStandalone = config('role-permession.ui.layout', 'role-permession::layouts.ui') === 'role-permession::layouts.ui';
    $rpRenderInlineStyles = config('role-permession.ui.include_styles', true)
        && (
            config('role-permession.ui.layout_type', 'extends') === 'component'
            || ! config('role-permession.ui.styles_stack')
        );
    $rpErrors = $errors ?? session('errors') ?? new \Illuminate\Support\ViewErrorBag;
@endphp

@if ($rpRenderInlineStyles)
    @include('role-permession::partials.styles')
@endif

<div class="rp-root" dir="{{ $rpIsRtl ? 'rtl' : 'ltr' }}">
    <div class="rp-shell {{ $rpIsStandalone ? 'rp-shell-standalone' : '' }}">
        @if (config('role-permession.ui.show_header', true))
            <header class="rp-top">
                <div class="rp-brand">
                    <strong>{{ __('role-permession::messages.brand_title') }}</strong>
                    <span>{{ __('role-permession::messages.brand_subtitle') }}</span>
                </div>
                <nav class="rp-nav">
                    <a href="{{ route($rpNamePrefix.'roles.index') }}"
                       class="{{ request()->routeIs($rpNamePrefix.'roles.*') ? 'is-active' : '' }}">
                        {{ __('role-permession::messages.nav.roles') }}
                    </a>
                    <a href="{{ route($rpNamePrefix.'users.index') }}"
                       class="{{ request()->routeIs($rpNamePrefix.'users.*') ? 'is-active' : '' }}">
                        {{ __('role-permession::messages.nav.users') }}
                    </a>
                </nav>
            </header>
        @endif

        @if (session('role_permession_success'))
            <div class="rp-alert">{{ session('role_permession_success') }}</div>
        @endif

        @if ($rpErrors->any())
            <div class="rp-errors">
                <ul>
                    @foreach ($rpErrors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
