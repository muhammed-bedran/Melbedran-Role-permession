@php
    $rpPageTitle = __('role-permession::messages.roles.title');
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
            <h1>{{ __('role-permession::messages.roles.title') }}</h1>
            @canAbility('roles.create')
                <a class="rp-btn rp-btn-primary" href="{{ route($namePrefix.'roles.create') }}">
                    {{ __('role-permession::messages.roles.new') }}
                </a>
            @endcanAbility
        </div>

        @if ($roles->isEmpty())
            <div class="rp-empty">{{ __('role-permession::messages.roles.empty') }}</div>
        @else
            <table class="rp-table">
                <thead>
                    <tr>
                        <th>{{ __('role-permession::messages.roles.name') }}</th>
                        <th>{{ __('role-permession::messages.roles.abilities') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($roles as $role)
                        <tr>
                            <td><strong>{{ $role->translatedName() }}</strong></td>
                            <td>{{ __('role-permession::messages.roles.abilities_count', ['count' => $role->abilities_count]) }}</td>
                            <td>
                                <div class="rp-actions">
                                    @canAbility('roles.update')
                                        <a class="rp-btn rp-btn-secondary rp-btn-sm"
                                           href="{{ route($namePrefix.'roles.edit', $role) }}">
                                            {{ __('role-permession::messages.actions.edit') }}
                                        </a>
                                    @endcanAbility
                                    @canAbility('roles.delete')
                                        <form method="POST"
                                              action="{{ route($namePrefix.'roles.destroy', $role) }}"
                                              onsubmit="return confirm({{ \Illuminate\Support\Js::from(__('role-permession::messages.roles.confirm_delete')) }})">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rp-btn rp-btn-danger rp-btn-sm">
                                                {{ __('role-permession::messages.actions.delete') }}
                                            </button>
                                        </form>
                                    @endcanAbility
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
    @include('role-permession::partials.frame-end')
@endsection
