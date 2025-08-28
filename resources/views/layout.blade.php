<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    {{-- 
        Main Layout Template
        
        This layout provides the basic HTML structure for the CRUD application.
        It includes:
        - Meta tags and CSRF token for Laravel security
        - CSS and JavaScript file includes
        - Main content area with @yield directive
    --}}
    
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Custom CSS Files -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    
    <!-- Global JavaScript Configuration -->
    {{-- 
        Pass Laravel configuration to JavaScript
        This ensures API calls work correctly with subdirectory setup
    --}}
    <script>
        // Global configuration for JavaScript
        window.API_BASE_URL = '{{ url("/") }}';
        window.CSRF_TOKEN = '{{ csrf_token() }}';
        
        // Log configuration for debugging
        //console.log('API Base URL:', window.API_BASE_URL);
        //console.log('CSRF Token:', window.CSRF_TOKEN);
    </script>
</head>
<body>
    <!-- Main Content Area -->
    {{-- This section will be filled by child views using @section('content') --}}
    @yield('content')

    <!-- Custom JavaScript File -->
    {{-- Loaded with defer attribute for better performance --}}
    <script src="{{ asset('js/script.js') }}" defer></script>
</body>
</html>
