<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
<<<<<<< HEAD
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

=======
    <title>{{ config('app.name', 'Laundry') }}</title>
>>>>>>> 9d87fa8afa8cd338d57b33f7d157794912857ca3
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
<<<<<<< HEAD
=======
        <div>
            <a href="/">
                <h1 class="text-2xl font-bold text-indigo-600">laundry sejahtera</h1>
            </a>
        </div>

>>>>>>> 9d87fa8afa8cd338d57b33f7d157794912857ca3
        <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
            {{ $slot }}
        </div>
    </div>
</body>
<<<<<<< HEAD
</html>
=======
</html> 
>>>>>>> 9d87fa8afa8cd338d57b33f7d157794912857ca3
