@php
    $systemSetting = App\Models\SystemSetting::first();
@endphp

{{-- FAVICON --}}
<link rel="shortcut icon" type="image/x-icon"
    href="{{ isset($systemSetting->favicon) && !empty($systemSetting->favicon) ? asset($systemSetting->favicon) : asset('frontend/images/favicon.png') }}" />

{{-- All Plugins CSS --}}
<link rel="stylesheet" href="{{ asset('frontend/css/plugins/bootstrap.min.css') }}" />
<link rel="stylesheet" href="{{ asset('frontend/css/plugins/aos.css') }}" />
<link rel="stylesheet" href="{{ asset('frontend/css/plugins/nice-select.min.css') }}" />
<link rel="stylesheet" href="{{ asset('frontend/css/plugins/owl.carousel.min.css') }}" />
<link rel="stylesheet" href="{{ asset('frontend/css/plugins/magnific-popup.css') }}" />
<link rel="stylesheet" href="{{ asset('frontend/css/plugins/magnific-popup.min.css') }}" />

{{-- Custom Css --}}
<link rel="stylesheet" href="{{ asset('frontend/css/custom/index.css') }}" />
<link rel="stylesheet" href="{{ asset('frontend/css/helper.css') }}" />
<link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}" />
<link rel="stylesheet" href="{{ asset('frontend/css/custom/loginSignUp.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/custom/companyInfo.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/responsive.css') }}" />

{{-- SweetAlert2 CSS --}}
<link rel="stylesheet" href="{{ asset('backend/custom_downloaded_file/sweetalert2.min.css') }}">

@stack('styles')
