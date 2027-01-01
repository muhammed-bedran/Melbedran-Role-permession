@extends(config('role-permession.ui.layout', 'role-permession::layouts.ui'))

@if ($rpTitleSection = config('role-permession.ui.title_section', 'title'))
    @section($rpTitleSection, trim($__env->yieldContent('rp_title')))
@endif

@if (config('role-permession.ui.include_styles', true) && ($rpStylesStack = config('role-permession.ui.styles_stack')))
    @push($rpStylesStack)
        @include('role-permession::partials.styles')
    @endpush
@endif

@section(config('role-permession.ui.section', 'content'))
    @include('role-permession::partials.shell')
@endsection
