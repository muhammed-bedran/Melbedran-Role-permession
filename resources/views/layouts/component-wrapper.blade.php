@php
    $rpLayoutComponent = config('role-permession.ui.layout');
    $rpPageTitle = trim($__env->yieldContent('rp_title'));
    $rpHeaderSlot = config('role-permession.ui.header_slot');
@endphp

<x-dynamic-component :component="$rpLayoutComponent" :title="$rpPageTitle">
    @if ($rpHeaderSlot)
        <x-slot :name="is_string($rpHeaderSlot) ? $rpHeaderSlot : 'header'">
            <h2 class="font-semibold text-xl leading-tight">{{ $rpPageTitle }}</h2>
        </x-slot>
    @endif

    @include('role-permession::partials.shell')
</x-dynamic-component>
