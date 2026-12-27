<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Ticket Tracker'))</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-body-tertiary">

    <div class="min-vh-100 d-flex flex-column justify-content-center align-items-center py-4">

        <div class="w-100" style="max-width: 450px;">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    @yield('content')
                </div>
            </div>
        </div>

    </div>

</body>
</html>