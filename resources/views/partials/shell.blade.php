@include('role-permession::partials.frame-start')
@yield(config('role-permession.ui.section', 'content') ?: 'content')
@yield('rp_content')
@include('role-permession::partials.frame-end')
