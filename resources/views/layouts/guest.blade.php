<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>itrack</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased bg-gradient-to-br from-green-100 via-white to-green-200">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
          <div class="flex items-center space-x-3">
            <a href="/" wire:navigate class="flex items-center space-x-3 group">
                <img src="{{ asset('images/snowflake.png') }}" alt="Violation Photo" class="w-16 h-16 transform group-hover:rotate-12 transition duration-300">
<span class="relative text-4xl font-extrabold tracking-widest text-transparent bg-clip-text bg-gradient-to-r from-green-700 via-emerald-800 to-green-900 drop-shadow-md uppercase">
    ITRACK
    <span class="absolute inset-0 blur-sm opacity-20 bg-gradient-to-r from-green-900 via-emerald-700 to-green-600 bg-clip-text text-transparent">
        ITRACK
    </span>
</span>


            </a>
          </div>

          <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
              {{ $slot }}
          </div>
        </div>
    </body>
</html>
