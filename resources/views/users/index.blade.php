@php
    $rpPageTitle = __('role-permession::messages.users.title');
    $rpLayoutType = config('role-permession.ui.layout_type', 'extends');
    $rpLayout = $rpLayoutType === 'component'
        ? 'role-permession::layouts.component-wrapper'
        : config('role-permession.ui.layout', 'role-permession::layouts.ui');
    $rpSection = config('role-permession.ui.section', 'content') ?: 'content';
    $rpTitleSection = config('role-permession.ui.title_section', 'title');
    $namePrefix = config('role-permession.ui.route_name_prefix', 'role-permession.');
    $nameColumn = $nameColumn ?? 'name';
    $emailColumn = $emailColumn ?? 'email';
    $canCreateUsers = ($canCreate ?? false) || \Illuminate\Support\Facades\Route::has($namePrefix.'users.create');
@endphp

@extends($rpLayout)

@section('rp_title', $rpPageTitle)

@if ($rpLayoutType !== 'component' && $rpTitleSection)
    @section($rpTitleSection, $rpPageTitle)
@endif

@section($rpSection)
    @include('role-permession::partials.frame-start')

    <div class="rp-card">
        <div class="rp-card-head">
            <h1>{{ __('role-permession::messages.users.heading') }}</h1>
            <div class="rp-actions">
                <form method="GET" action="{{ route($namePrefix.'users.index') }}" class="rp-search">
                    <input
                        type="search"
                        name="q"
                        value="{{ $q }}"
                        placeholder="{{ __('role-permession::messages.users.search_placeholder') }}"
                    >
                    <button type="submit" class="rp-btn rp-btn-secondary">
                        {{ __('role-permession::messages.actions.search') }}
                    </button>
                </form>
                @if ($canCreateUsers)
                    <a class="rp-btn rp-btn-primary" href="{{ route($namePrefix.'users.create') }}">
                        {{ __('role-permession::messages.users.new') }}
                    </a>
                @endif
            </div>
        </div>

        @if ($users->isEmpty())
            <div class="rp-empty">{{ __('role-permession::messages.users.empty') }}</div>
        @else
            <table class="rp-table">
                <thead>
                    <tr>
                        <th>{{ __('role-permession::messages.users.user') }}</th>
                        <th>{{ __('role-permession::messages.users.roles') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>
                                <strong>{{ $user->{$nameColumn} ?? ('#'.$user->getKey()) }}</strong>
                                @if (! empty($user->{$emailColumn}))
                                    <div style="color:var(--rp-muted);font-size:0.85rem;">{{ $user->{$emailColumn} }}</div>
                                @endif
                            </td>
                            <td>
                                @forelse ($user->roles as $role)
                                    <span class="rp-chip">{{ $role->translatedName() }}</span>
                                @empty
                                    <span class="rp-chip">{{ __('role-permession::messages.users.no_roles') }}</span>
                                @endforelse
                            </td>
                            <td>
                                <div class="rp-actions">
                                    @if ($canUpdate ?? false)
                                        <a class="rp-btn rp-btn-secondary rp-btn-sm"
                                           href="{{ route($namePrefix.'users.edit', $user->getKey()) }}">
                                            {{ __('role-permession::messages.actions.edit') }}
                                        </a>
                                    @endif
                                    @if (($canDelete ?? false) && (string) auth()->id() !== (string) $user->getKey())
                                        <form method="POST"
                                              action="{{ route($namePrefix.'users.destroy', $user->getKey()) }}"
                                              onsubmit="return confirm({{ \Illuminate\Support\Js::from(__('role-permession::messages.users.confirm_delete')) }})">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rp-btn rp-btn-danger rp-btn-sm">
                                                {{ __('role-permession::messages.actions.delete') }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="padding:14px 20px;border-top:1px solid var(--rp-line);">
                {{ $users->links() }}
            </div>
        @endif
    </div>
    @include('role-permession::partials.frame-end')
@endsection
