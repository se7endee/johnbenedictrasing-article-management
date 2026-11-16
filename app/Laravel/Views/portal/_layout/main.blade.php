<!DOCTYPE html>
<html lang="en">

<head>
    @include('portal._components.metas')
    @include('portal._components.styles')
    @yield('page-styles')
</head>

<body class="
{{-- container --}}
 min-vh-100 d-flex flex-column gap-4
">
    {{-- @include('portal._components.topbar') --}}

    @yield('content')

    @include('portal._components.scripts')
    @yield('page-scripts')
</body>

</html>
