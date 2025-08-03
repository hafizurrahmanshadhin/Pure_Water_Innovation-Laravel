@extends('auth.app')

@section('title', 'Sign Up')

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
                        <h2 class="signIn--signUp--header">Get Started Now</h2>
                        <p class="signIn--signUp--pera">Enter your credential to access your account </p>
                    </div>

                    <div class="nr--logIn--with--wrapper">
                        <div class="log--in--with--google">
                            <div class="nr--login--And--text">
                                <div class="log--in--with--google--svg">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none">
                                        <g clip-path="url(#clip0_5982_5140)">
                                            <mask id="mask0_5982_5140" style="mask-type:luminance"
                                                maskUnits="userSpaceOnUse" x="4" y="3" width="16" height="17">
                                                <path
                                                    d="M19.6892 10.4316H12.2006V13.5319H16.5111C16.1093 15.5015 14.4289 16.6322 12.2006 16.6322C9.57046 16.6322 7.45173 14.5167 7.45173 11.8905C7.45173 9.26439 9.57046 7.14889 12.2006 7.14889C13.333 7.14889 14.3558 7.55011 15.1595 8.20665L17.4974 5.87229C16.0727 4.63217 14.2463 3.86621 12.2006 3.86621C7.74397 3.86621 4.16406 7.44068 4.16406 11.8905C4.16406 16.3404 7.74397 19.9148 12.2006 19.9148C16.2189 19.9148 19.8718 16.9969 19.8718 11.8905C19.8718 11.4164 19.7988 10.9057 19.6892 10.4316Z"
                                                    fill="white" />
                                            </mask>
                                            <g mask="url(#mask0_5982_5140)">
                                                <path d="M3.4375 16.6317V7.14844L9.64755 11.8901L3.4375 16.6317Z"
                                                    fill="#FBBC05" />
                                            </g>
                                            <mask id="mask1_5982_5140" style="mask-type:luminance"
                                                maskUnits="userSpaceOnUse" x="4" y="3" width="16" height="17">
                                                <path
                                                    d="M19.6892 10.4316H12.2006V13.5319H16.5111C16.1093 15.5015 14.4289 16.6322 12.2006 16.6322C9.57046 16.6322 7.45173 14.5167 7.45173 11.8905C7.45173 9.26439 9.57046 7.14889 12.2006 7.14889C13.333 7.14889 14.3558 7.55011 15.1595 8.20665L17.4974 5.87229C16.0727 4.63217 14.2463 3.86621 12.2006 3.86621C7.74397 3.86621 4.16406 7.44068 4.16406 11.8905C4.16406 16.3404 7.74397 19.9148 12.2006 19.9148C16.2189 19.9148 19.8718 16.9969 19.8718 11.8905C19.8718 11.4164 19.7988 10.9057 19.6892 10.4316Z"
                                                    fill="white" />
                                            </mask>
                                            <g mask="url(#mask1_5982_5140)">
                                                <path
                                                    d="M3.42969 7.14888L9.63973 11.8905L12.1968 9.6656L20.9639 8.2431V3.13672H3.42969V7.14888Z"
                                                    fill="#EA4335" />
                                            </g>
                                            <mask id="mask2_5982_5140" style="mask-type:luminance"
                                                maskUnits="userSpaceOnUse" x="4" y="3" width="16" height="17">
                                                <path
                                                    d="M19.6892 10.4316H12.2006V13.5319H16.5111C16.1093 15.5015 14.4289 16.6322 12.2006 16.6322C9.57046 16.6322 7.45173 14.5167 7.45173 11.8905C7.45173 9.26439 9.57046 7.14889 12.2006 7.14889C13.333 7.14889 14.3558 7.55011 15.1595 8.20665L17.4974 5.87229C16.0727 4.63217 14.2463 3.86621 12.2006 3.86621C7.74397 3.86621 4.16406 7.44068 4.16406 11.8905C4.16406 16.3404 7.74397 19.9148 12.2006 19.9148C16.2189 19.9148 19.8718 16.9969 19.8718 11.8905C19.8718 11.4164 19.7988 10.9057 19.6892 10.4316Z"
                                                    fill="white" />
                                            </mask>
                                            <g mask="url(#mask2_5982_5140)">
                                                <path
                                                    d="M3.42969 16.6322L14.3886 8.2431L17.2744 8.60784L20.9639 3.13672V20.6443H3.42969V16.6322Z"
                                                    fill="#34A853" />
                                            </g>
                                            <mask id="mask3_5982_5140" style="mask-type:luminance"
                                                maskUnits="userSpaceOnUse" x="4" y="3" width="16" height="17">
                                                <path
                                                    d="M19.6892 10.4316H12.2006V13.5319H16.5111C16.1093 15.5015 14.4289 16.6322 12.2006 16.6322C9.57046 16.6322 7.45173 14.5167 7.45173 11.8905C7.45173 9.26439 9.57046 7.14889 12.2006 7.14889C13.333 7.14889 14.3558 7.55011 15.1595 8.20665L17.4974 5.87229C16.0727 4.63217 14.2463 3.86621 12.2006 3.86621C7.74397 3.86621 4.16406 7.44068 4.16406 11.8905C4.16406 16.3404 7.74397 19.9148 12.2006 19.9148C16.2189 19.9148 19.8718 16.9969 19.8718 11.8905C19.8718 11.4164 19.7988 10.9057 19.6892 10.4316Z"
                                                    fill="white" />
                                            </mask>
                                            <g mask="url(#mask3_5982_5140)">
                                                <path
                                                    d="M20.9729 20.6439L9.64869 11.8901L8.1875 10.7959L20.9729 7.14844V20.6439Z"
                                                    fill="#4285F4" />
                                            </g>
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_5982_5140">
                                                <rect width="24" height="24" fill="white" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </div>
                                <div class="log--in--with--google--text">
                                    <a class="nr--LogIn--with--commonText" href="{{ route('google-login') }}">Log in With
                                        google</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="nr--or"><span class="nr--LogIn--with--commonText">Or</span></div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="nr--email--and--password--wrapper">
                            <div class="nr--email--input--main">
                                <label for="name"><span class="input--lebel--text">Username</span></label>
                                <div class="nr--email--input">
                                    <input required type="text" id="name" name="name"
                                        placeholder="Enter username" value="{{ old('name') }}"
                                        class="{{ $errors->has('name') ? 'is-invalid' : '' }}">
                                    @if ($errors->has('name'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('name') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="nr--email--input--main">
                                <label for="email"><span class="input--lebel--text">Email Address</span></label>
                                <div class="nr--email--input">
                                    <input required type="email" id="email" name="email" placeholder="Enter email"
                                        value="{{ old('email') }}" class="{{ $errors->has('email') ? 'is-invalid' : '' }}">
                                    @if ($errors->has('email'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('email') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="nr--email--input--main">
                                <label for="password">
                                    <span class="input--lebel--text">Password</span>
                                </label>

                                <div class="nr--email--input">
                                    <input required
                                        class="passWordHideSHow {{ $errors->has('password') ? 'is-invalid' : '' }}"
                                        type="password" id="password" name="password" placeholder="Enter password">
                                    @if ($errors->has('password'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('password') }}</strong>
                                        </span>
                                    @endif
                                    <div class="forget--pass--icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none">
                                            <path
                                                d="M15.5799 12C15.5799 13.98 13.9799 15.58 11.9999 15.58C10.0199 15.58 8.41992 13.98 8.41992 12C8.41992 10.02 10.0199 8.42001 11.9999 8.42001C13.9799 8.42001 15.5799 10.02 15.5799 12Z"
                                                stroke="#637381" stroke-linecap="round" stroke-linejoin="round" />
                                            <path
                                                d="M11.9998 20.27C15.5298 20.27 18.8198 18.19 21.1098 14.59C22.0098 13.18 22.0098 10.81 21.1098 9.4C18.8198 5.8 15.5298 3.72 11.9998 3.72C8.46984 3.72 5.17984 5.8 2.88984 9.4C1.98984 10.81 1.98984 13.18 2.88984 14.59C5.17984 18.19 8.46984 20.27 11.9998 20.27Z"
                                                stroke="#637381" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <div class="nr--email--input--main">
                                <label for="password_confirmation">
                                    <span class="input--lebel--text">Confirm password</span>
                                </label>

                                <div class="nr--email--input">
                                    <input required
                                        class="passWordHideSHow {{ $errors->has('password_confirmation') ? 'is-invalid' : '' }}"
                                        type="password" id="password_confirmation" name="password_confirmation"
                                        placeholder="Enter password again">
                                    @if ($errors->has('password_confirmation'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('password_confirmation') }}</strong>
                                        </span>
                                    @endif
                                    <div class="forget--pass--icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none">
                                            <path
                                                d="M15.5799 12C15.5799 13.98 13.9799 15.58 11.9999 15.58C10.0199 15.58 8.41992 13.98 8.41992 12C8.41992 10.02 10.0199 8.42001 11.9999 8.42001C13.9799 8.42001 15.5799 10.02 15.5799 12Z"
                                                stroke="#637381" stroke-linecap="round" stroke-linejoin="round" />
                                            <path
                                                d="M11.9998 20.27C15.5298 20.27 18.8198 18.19 21.1098 14.59C22.0098 13.18 22.0098 10.81 21.1098 9.4C18.8198 5.8 15.5298 3.72 11.9998 3.72C8.46984 3.72 5.17984 5.8 2.88984 9.4C1.98984 10.81 1.98984 13.18 2.88984 14.59C5.17984 18.19 8.46984 20.27 11.9998 20.27Z"
                                                stroke="#637381" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="nr--sign--in--checkbox">
                            <input required class="checkbox {{ $errors->has('terms_and_policy') ? 'is-invalid' : '' }}"
                                type="checkbox" id="terms_and_policy" name="terms_and_policy" value="1">
                            <label for="terms_and_policy">
                                <span class="nr--LogIn--with--commonText">I have agree to the terms & policy</span>
                            </label>
                            @if ($errors->has('terms_and_policy'))
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $errors->first('terms_and_policy') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="signIn--btn">
                            <button type="submit" class="loginSubmit--btn">Sign Up</button>
                        </div>
                    </form>

                    <div class="nr--dont--account">
                        <a class="nr--dont--account--text" href="{{ route('login') }}">Have an account!! <span>Sign
                                In</span></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
