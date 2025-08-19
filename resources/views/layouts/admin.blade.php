<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="relative bg-gray-100 dark:bg-gray-900">
            <div class="flex min-h-screen">
                <div class="w-1/4">
                    @include('layouts.admin-nav')
                </div>
                

                <!-- Page Content -->
                <main class="w-3/4">
                    {{ $slot }}

                    <!-- Session Success or Fail -->
                    @if ($message = Session::get('success'))
                        <div 
                            x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
                            x-transition.duration.500ms
                            class="absolute bottom-0 w-full p-4 text-green-700 bg-green-100 border-l-4 border-green-500 lg:top-24 lg:right-0 lg:bottom-auto lg:w-1/3" role="alert">
                            <p class="font-bold text-gray-800">
                                {{ $message }}
                            </p>
                        </div>
                    @endif

                    @if ($message = Session::get('error'))
                        <div 
                            x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
                            x-transition.duration.500ms
                            class="absolute bottom-0 w-full p-4 text-red-700 bg-red-100 border-l-4 border-red-500 lg:top-24 lg:right-0 lg:bottom-auto lg:w-1/3" role="alert">
                            <p class="font-bold text-gray-800">
                                {{ $message }}
                            </p>
                        </div>
                    @endif
                </main>
            </div>
        </div>
    </body>
</html>
