@extends(config('role-permession.ui.layout_type', 'extends') === 'component'
    ? 'role-permession::layouts.component-wrapper'
    : 'role-permession::layouts.extends-wrapper')

@section('rp_title', __('role-permession::messages.roles.edit_title'))

@section('rp_content')
    @php $namePrefix = config('role-permession.ui.route_name_prefix', 'role-permession.'); @endphp

    <div class="rp-card">
        <div class="rp-card-head">
            <h1>{{ __('role-permession::messages.roles.edit_heading', ['name' => $role->translatedName()]) }}</h1>
            <a class="rp-btn rp-btn-secondary" href="{{ route($namePrefix.'roles.index') }}">
                {{ __('role-permession::messages.actions.back') }}
            </a>
        </div>
        <div class="rp-card-body">
            <form method="POST" action="{{ route($namePrefix.'roles.update', $role) }}">
                @csrf
                @method('PUT')
                @include('role-permession::roles._form')
                <div class="rp-footer-actions">
                    <button type="submit" class="rp-btn rp-btn-primary">
                        {{ __('role-permession::messages.actions.save_changes') }}
                    </button>
                    <a class="rp-btn rp-btn-secondary" href="{{ route($namePrefix.'roles.index') }}">
                        {{ __('role-permession::messages.actions.cancel') }}
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
