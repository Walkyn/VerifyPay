<!doctype html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <meta name="color-scheme" content="light dark">
    <meta name="supported-color-schemes" content="light dark">
    <link rel="icon" type="image/png" sizes="32x32" href="/images/logo/sidebar-logo-dark.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/images/logo/sidebar-logo-dark.png">
    <link rel="apple-touch-icon" href="/images/logo/sidebar-logo-dark.png">
    <link rel="mask-icon" href="/images/logo/sidebar-logo-dark.png" color="#1f2937">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'VerifyPay - Sistema de Verificación de Pagos')">
    <meta property="og:description" content="Sistema profesional de verificación y gestión de pagos. Accede a tu cuenta para gestionar transacciones de forma segura.">
    <meta property="og:image" content="{{ asset('images/logo/sidebar-logo-dark.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:site_name" content="VerifyPay">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', 'VerifyPay - Sistema de Verificación de Pagos')">
    <meta property="twitter:description" content="Sistema profesional de verificación y gestión de pagos. Accede a tu cuenta para gestionar transacciones de forma segura.">
    <meta property="twitter:image" content="{{ asset('images/logo/sidebar-logo-dark.png') }}">

    <!-- Additional Meta Tags -->
    <meta name="description" content="Sistema profesional de verificación y gestión de pagos. Accede a tu cuenta para gestionar transacciones de forma segura.">
    <meta name="keywords" content="verifypay, pagos, verificación, transacciones, sistema de pagos">
    <meta name="author" content="VerifyPay">

    <!-- Google Fonts - Proxima Nova -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&display=swap"
        rel="stylesheet">

            <!-- PWA Meta Tags -->
    <meta name="theme-color" content="#1f2937">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="VerifyPay">
    <meta name="msapplication-TileColor" content="#1f2937">
    <meta name="msapplication-TileImage" content="/images/logo/sidebar-logo-dark.png">
    
    <!-- PWA Icons -->
    <link rel="icon" type="image/png" sizes="32x32" href="/images/logo/sidebar-logo-dark.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/images/logo/sidebar-logo-dark.png">
    <link rel="apple-touch-icon" href="/images/logo/sidebar-logo-dark.png">
    <link rel="apple-touch-icon" sizes="192x192" href="/images/logo/sidebar-logo-dark.png">
    <link rel="apple-touch-icon" sizes="384x384" href="/images/logo/sidebar-logo-dark.png">
    <link rel="apple-touch-icon" sizes="512x512" href="/images/logo/sidebar-logo-dark.png">
    <link rel="mask-icon" href="/images/logo/sidebar-logo-dark.png" color="#1f2937">
    
    <!-- PWA Manifest -->
    <link rel="manifest" href="/manifest.json">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body x-data="{ loaded: true, darkMode: JSON.parse(localStorage.getItem('darkMode')) || false }" x-init="$watch('darkMode', value => localStorage.setItem('darkMode', JSON.stringify(value)))" :class="{ 'dark bg-gray-900': darkMode }">

    <!-- ===== Preloader Start ===== -->
    @include('partials.preloader')
    <!-- ===== Preloader End ===== -->
    <!-- ===== Main Content Start ===== -->
    <main>
        @yield('content')
    </main>
    <!-- ===== Main Content End ===== -->

</body>

</html>
