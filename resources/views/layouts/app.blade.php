<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>

    {{-- Vite styles --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Livewire styles (if you are using Livewire/Volt) --}}
    @livewireStyles
</head>
<body class="flex bg-gray-100 text-gray-900">
    {{-- Sidebar --}}
    @include('layouts.sidebar')

    {{-- Page Content --}}
    <main class="flex-1 p-6">
        @yield('content')
    </main>

    {{-- Livewire scripts (if you are using Livewire/Volt) --}}
    @livewireScripts
</body>
</html>
