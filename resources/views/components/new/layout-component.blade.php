<!DOCTYPE html><!-- Handled by Exflow.site -->
<html data-wf-page="693310ec12ccb07495272b21" data-wf-site="693310ec12ccb07495272b22" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<x-new.head-component />

<body>

     @include('sweetalert::alert')

    {{-- Header --}}
    <x-new.navbar-component />

    {{-- Body --}}
    {{ $body }}

    {{-- Footer --}}
    <x-new.footbar-component />

    {{-- Scripts --}}
    <x-new.script-component />
</body>

</html>