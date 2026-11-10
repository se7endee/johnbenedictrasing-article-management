<!DOCTYPE html>
<html lang="en">

<head>
    @include('web._components.metas')
    @include('web._components.styles')
</head>

@include('web._components.topbar')
<body class="bg-light min-vh-100 d-flex flex-column">

    @yield('content')

    @include('web._components.scripts')
</body>

</html>
