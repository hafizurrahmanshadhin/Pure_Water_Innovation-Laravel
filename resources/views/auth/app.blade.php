<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
    <meta name="keywords" content="pure_water_innovation">

    <title>@yield('title')</title>
    @include('auth.partials.styles')
</head>

<body>
    <main>
        @yield('content')
    </main>
    @include('auth.partials.scripts')
</body>

</html>
