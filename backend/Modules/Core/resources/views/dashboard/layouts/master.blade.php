<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Daily Desher Mati" name="description" />
    <meta content="Desher Mati" name="author" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- App favicon -->
    <link rel="icon" type="image/png" href="{{ asset('assets/images/uh-favicon.png') }}">
    {{-- <link rel="shortcut icon" href=""> --}}

    <!-- Theme Config Js -->
    <script src="{{ asset('assets') }}/js/config.js"></script>

    <!-- Vendor css -->
    <link href="{{ asset('assets') }}/css/vendor.min.css" rel="stylesheet" type="text/css" />

    <!-- App css -->
    <link href="{{ asset('assets') }}/css/app.min.css" rel="stylesheet" type="text/css" id="app-style" />

    @routes
    <!-- Ziggy + QMS Inertia -->

    @vite('Modules/Core/resources/assets/js/app.js')

    @inertiaHead

</head>
<body>
    
    @inertia

    <!-- Vendor js -->
    <script src="{{ asset('assets') }}/js/vendor.min.js"></script>
    <!-- App js -->
    <script src="{{ asset('assets') }}/js/app.js"></script>

</body>
</html>
