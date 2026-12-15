<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'GAMA MART | Belanja Produk Pilihan & Affiliate')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#F8FAFC] text-[#18181B] antialiased">
    <x-navbar />

    <main class="flex-1">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            <x-flash-message />
        </div>

        @yield('content')
    </main>

    <x-footer />

    <x-scroll-to-top />
    <x-chatbot-widget />

    @stack('scripts')
</body>
</html>
