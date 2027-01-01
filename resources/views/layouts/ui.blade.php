@php
    $rpLocale = app()->getLocale();
    $rpIsRtl = in_array($rpLocale, config('role-permession.ui.rtl_locales', ['ar', 'fa', 'he', 'ur']), true);
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $rpLocale) }}" dir="{{ $rpIsRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('role-permession::messages.roles.title')) — {{ __('role-permession::messages.brand_title') }}</title>
    <style>
        body {
            margin: 0;
            background:
                radial-gradient(1200px 500px at 10% -10%, #d9efe9 0%, transparent 55%),
                radial-gradient(900px 400px at 100% 0%, #e8eef5 0%, transparent 50%),
                #f3f5f7;
            min-height: 100vh;
        }
    </style>
    @stack('styles')
</head>
<body>
    @yield('content')
</body>
</html>
