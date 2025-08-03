@extends('auth.app')

@section('title', 'Forgot Password')

@push('styles')
    <style>
        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
        }

        .alert-success svg {
            margin-right: 10px;
        }

        .alert-success button {
            background: transparent;
            border: none;
            font-size: 18px;
            margin-left: auto;
            cursor: pointer;
        }
    </style>
@endpush

@section('content')
    <section class="sign--in--wrapper">
        <div class="sign--in--inner">
            <div class="sign--in--left">
                <div class="sign--in--image">
                    <img src="{{ asset('frontend/images/signInPhoto.png') }}" alt="not found">
                </div>
            </div>

            <div class="nr--signIn--right">
                <div class="nr--signIn--inputBox">
                    <div class="nr--signIn--inputBox--heading">
                        <h2 class="signIn--signUp--header">
                            {{-- Forgot Password --}}
                            Passwort vergessen
                        </h2>
                        <p class="signIn--signUp--pera">
                            {{-- Enter your email address to reset your password. --}}
                            Geben Sie Ihre E-Mail-Adresse ein, um Ihr Passwort zurückzusetzen.
                        </p>
                    </div>

                    {{-- Success Message after password reset link is sent --}}
                    @if (session('status'))
                        <div class="alert-success">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path d="M9 11l3 3L22 4M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20z" />
                            </svg>
                            {{ session('status') }}
                            <button type="button" onclick="this.parentElement.style.display='none';">&times;</button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf
                        <div class="nr--email--and--password--wrapper">
                            <div class="nr--email--input--main">
                                <label for="email">
                                    <span class="input--lebel--text">
                                        {{-- Email --}}
                                        E-Mail
                                    </span>
                                </label>
                                <div class="nr--email--input">
                                    <input type="email" id="email" name="email" required autofocus
                                        placeholder="Bitte geben Sie Ihre E-Mail-Adresse ein">
                                    @error('email')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="signIn--btn">
                            <button type="submit" class="loginSubmit--btn">
                                {{-- Send Password Reset Link --}}
                                Link zum Zurücksetzen des Passworts senden
                            </button>
                        </div>
                    </form>

                    <div class="nr--dont--account">
                        <a class="nr--dont--account--text" href="{{ route('login') }}">
                            {{-- Back to Sign In --}}
                            Zurück zur Anmeldung
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
