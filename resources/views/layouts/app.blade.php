<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KelolaHR Knowledge Base</title>
    @vite(['resources/css/app.css', 'resources/css/faq.css'])
    
    <!-- Fancybox CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
</head>

<body class="bg-gray-50 text-gray-900">

    {{-- Navbar --}}
    @include('layouts.navbar')

    {{-- Konten utama --}}
    {{-- Tambahkan padding top biar tidak ketutup navbar --}}
    <main class="container mx-auto px-4 py-6 pt-28">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('layouts.footer')

    {{-- Main Scripts --}}
    @vite('resources/js/app.js')

    <!-- Fancybox JS -->
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script>
        Fancybox.bind("[data-fancybox]", {
            // Custom options
        });
    </script>

    {{-- Flowbite Script --}}
    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
    
    {{-- Search Handler Script --}}
    <script src="{{ asset('js/search-handler.js') }}"></script>

    {{-- Navbar Scroll Behavior --}}
    <script>
        let lastScroll = 0;
        const navbar = document.getElementById('navbar');

        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;

            // Tambahkan bayangan halus saat mulai scroll
            if (currentScroll > 20) {
                navbar.classList.add('shadow-md');
            } else {
                navbar.classList.remove('shadow-md');
            }

            // Hilangkan navbar saat scroll ke bawah, munculkan saat scroll ke atas
            if (currentScroll > lastScroll && currentScroll > 80) {
                navbar.style.transform = 'translateY(-100%)'; // sembunyikan
            } else {
                navbar.style.transform = 'translateY(0)'; // tampilkan
            }

            lastScroll = currentScroll;
        });
    </script>
    
    {{-- Additional Scripts --}}
    @stack('scripts')

</body>
</html>
<!-- resources\views\layouts\app.blade.php -->