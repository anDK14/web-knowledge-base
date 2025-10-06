<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KelolaHR Knowledge Base</title>
    @vite(['resources/css/app.css', 'resources/css/faq.css'])
</head>
<body class="bg-gray-50 text-gray-900">

    {{-- Navbar --}}
    @include('layouts.navbar')

    {{-- Konten utama --}}
    <main class="container mx-auto px-4 py-6">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('layouts.footer')

    {{-- Main Scripts --}}
    @vite('resources/js/app.js')
    
    {{-- Search Handler Script --}}
    <script src="{{ asset('js/search-handler.js') }}"></script>
    
    {{-- Additional Scripts --}}
    @stack('scripts')
</body>
</html>
<!-- resources\views\layouts\app.blade.php -->