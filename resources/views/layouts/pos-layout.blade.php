<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" 
      dir="{{ __('filament-panels::layout.direction') ?? 'ltr' }}"
      class="antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ config('app.name', 'Laravel') }} - POS</title>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    @filamentStyles
    @vite('resources/css/app.css')
</head>

<body class="antialiased bg-gray-100 dark:bg-gray-900">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-white dark:bg-gray-800 shadow-sm sticky top-0 z-10">
            <div class="px-4 py-3 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <a href="{{ route('filament.admin.pages.custom-dashboard') }}" 
                       class="flex items-center gap-2 text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span class="font-medium">Kembali ke Beranda</span>
                    </a>
                </div>
                
                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-600 dark:text-gray-400">
                        {{ now()->isoFormat('dddd, D MMMM YYYY') }}
                    </span>
                    <span class="text-sm font-medium text-gray-900 dark:text-gray-100">
                        {{ auth()->user()->name }}
                    </span>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="p-6">
            {{ $slot }}
        </main>
    </div>

    @filamentScripts
    @vite('resources/js/app.js')
    
    <script>
        // Notification handler
        window.addEventListener('notify', (event) => {
            const type = event.detail.type;
            const message = event.detail.message;
            
            // You can use Filament's notification or custom notification
            new FilamentNotification()
                .title(message)
                .status(type)
                .send();
        });
    </script>
</body>
</html>