@php
    $rpLayout = config('role-permession.ui.layout', 'role-permession::layouts.ui');
    $rpSection = config('role-permession.ui.section', 'content') ?: 'content';
    $rpTitleSection = config('role-permession.ui.title_section', 'title');
    $rpPageTitle = trim($__env->yieldContent('rp_title'));
@endphp

@extends($rpLayout)

@if ($rpTitleSection)
    @section($rpTitleSection, $rpPageTitle)
@endif

@if (config('role-permession.ui.include_styles', true) && ($rpStylesStack = config('role-permession.ui.styles_stack')))
    @push($rpStylesStack)
        @include('role-permession::partials.styles')
    @endpush
@endif

@section($rpSection)
    @include('role-permession::partials.shell')
@endsection
