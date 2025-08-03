<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
    <meta name="keywords" content="pure_water_innovation">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title')</title>
    @include('frontend.partials.styles')
</head>

<body>
    @if (Route::is('home') || Route::is('about') || Route::is('contact'))
        @include('frontend.partials.header')
    @else
        @if (!Route::is('partner-details'))
            @auth
                @include('frontend.partials.auth-header')
            @endauth

            @guest
                @include('frontend.partials.header')
            @endguest
        @endif
    @endif

    <main>
        @yield('content')

        @include('frontend.partials.cart-modal')
    </main>

    @if (!Route::is('partner-details'))
        @include('frontend.partials.footer')
    @endif
    @include('frontend.partials.scripts')
</body>

</html>
