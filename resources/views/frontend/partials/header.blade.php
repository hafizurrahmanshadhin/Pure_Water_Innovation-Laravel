<header class="common-top-header">
    <div class="bi-header-routes">
        <a class="bi-route {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
            Home
            {{-- Heim --}}
        </a>
        @auth
            @if (Auth::user()->role === 'user')
                <a class="bi-route {{ request()->routeIs('shop') ? 'active' : '' }}" href="{{ route('shop') }}">
                    {{-- Shop --}}
                    Geschäft
                </a>
            @endif
        @endauth
        <a class="bi-route {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
            {{-- About --}}
            Über Uns
        </a>
        <a class="bi-route {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
            {{-- Contact us --}}
            Kontakt
        </a>
    </div>

    @auth
        @if (Auth::user()->role === 'admin')
            <a href="{{ route('dashboard') }}" class="auth-btn">
                Dashboard
                {{-- Armaturenbrett --}}
            </a>
        @else
            <a href="{{ route('profile') }}" class="auth-btn">
                Dashboard
                {{-- Armaturenbrett --}}
            </a>
        @endif
    @else
        <a href="{{ route('login') }}" class="auth-btn">
            {{-- Log In --}}
            Einloggen
        </a>
    @endauth

    <div class="header-for-mobile">
        <div class="bi-header-toggle-icon">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                <path fill="#0b57da"
                    d="M0 96C0 78.3 14.3 64 32 64l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 128C14.3 128 0 113.7 0 96zM64 256c0-17.7 14.3-32 32-32l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L96 288c-17.7 0-32-14.3-32-32zM448 416c0 17.7-14.3 32-32 32L32 448c-17.7 0-32-14.3-32-32s14.3-32 32-32l384 0c17.7 0 32 14.3 32 32z" />
            </svg>
        </div>
    </div>
</header>

{{-- mobile header --}}
<button id="open-mobile-header" class="mobile-header">
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
        <path d="M12 4.5H3" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
        <path d="M12 9.5H3" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
        <path d="M21 14.5H3" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
        <path d="M21 19.5H3" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
    </svg>
</button>

<div class="mobile-header-routes">
    <a class="bi-route {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
        {{-- Home --}}
        Heim
    </a>
    <a class="bi-route {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
        {{-- About --}}
        Über Uns
    </a>
    <a class="bi-route {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
        {{-- Contact us --}}
        Kontakt
    </a>
    <a class="bi-route {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Log In</a>
</div>
{{-- mobile header --}}
