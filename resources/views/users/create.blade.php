@php
    $rpPageTitle = __('role-permession::messages.users.create_title');
    $rpLayoutType = config('role-permession.ui.layout_type', 'extends');
    $rpLayout = $rpLayoutType === 'component'
        ? 'role-permession::layouts.component-wrapper'
        : config('role-permession.ui.layout', 'role-permession::layouts.ui');
    $rpSection = config('role-permession.ui.section', 'content') ?: 'content';
    $rpTitleSection = config('role-permession.ui.title_section', 'title');
@endphp

@extends($rpLayout)

@section('rp_title', $rpPageTitle)

@if ($rpLayoutType !== 'component' && $rpTitleSection)
    @section($rpTitleSection, $rpPageTitle)
@endif

@section($rpSection)
    @include('role-permession::partials.frame-start')
    @php $namePrefix = config('role-permession.ui.route_name_prefix', 'role-permession.'); @endphp

    <div class="rp-card">
        <div class="rp-card-head">
            <h1>{{ __('role-permession::messages.users.create_title') }}</h1>
            <a class="rp-btn rp-btn-secondary" href="{{ route($namePrefix.'users.index') }}">
                {{ __('role-permession::messages.actions.back') }}
            </a>
        </div>
        <div class="rp-card-body">
            <form method="POST" action="{{ route($namePrefix.'users.store') }}">
                @csrf
                @include('role-permession::users._form', ['requirePassword' => true])
                <div class="rp-footer-actions">
                    <button type="submit" class="rp-btn rp-btn-primary">
                        {{ __('role-permession::messages.users.create_button') }}
                    </button>
                    <a class="rp-btn rp-btn-secondary" href="{{ route($namePrefix.'users.index') }}">
                        {{ __('role-permession::messages.actions.cancel') }}
                    </a>
                </div>
            </form>
        </div>
    </div>
    @include('role-permession::partials.frame-end')
@endsection
