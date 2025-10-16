<nav class="bg-[#045257] shadow mb-6">
    <div class="container mx-auto py-4 px-4 sm:px-6">
        {{-- Layout untuk desktop --}}
        <div class="hidden md:grid md:grid-cols-3 items-center">
            {{-- Logo --}}
            <a href="{{ url('/') }}" class="flex items-center justify-start">
                <img src="https://esdmvascomm.vasdev.co.id/logo/logo-type-white.png" 
                     alt="KelolaHR Logo" 
                     class="w-32 h-auto">
            </a>

            {{-- Menu Navigasi di Tengah --}}
            <div class="flex justify-center">
                <ul class="flex space-x-6 text-white">
                    <li><a href="{{ url('/') }}" class="hover:text-gray-200">Beranda</a></li>
                    
                    {{-- Dropdown Kategori --}}
                    <li class="relative group">
                        <button class="hover:text-gray-200 flex items-center">Kategori ▾</button>
                        <ul class="absolute hidden group-hover:block bg-white shadow mt-2 py-2 w-40 text-gray-700 z-50">
                            <li><a href="{{ url('/website') }}" class="block px-4 py-2 hover:bg-gray-100">Website Admin</a></li>
                            <li><a href="{{ url('/mobile') }}" class="block px-4 py-2 hover:bg-gray-100">Mobile Karyawan</a></li>
                        </ul>
                    </li>

                    <li><a href="{{ url('/kontak') }}" class="hover:text-gray-200">Kontak</a></li>
                </ul>
            </div>

            {{-- Search Bar di Kanan --}}
            <div class="flex justify-end">
                <div class="w-80 relative @if(request()->is('/')) invisible @endif">
                    <div class="relative">
                        <input 
                            type="text" 
                            placeholder="Cari sub-modul..."
                            class="w-full px-4 py-2 pl-10 pr-8 border border-gray-300 rounded-lg focus:outline-none focus:shadow transition-all bg-white bg-opacity-90 text-gray-800 text-sm"
                            id="navbarSearchInput"
                        >
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <button 
                            class="absolute inset-y-0 right-0 pr-2 flex items-center opacity-0 pointer-events-none transition-opacity"
                            id="navbarCloseSearch"
                        >
                            <svg class="h-4 w-4 text-gray-500 hover:text-gray-700 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    
                    {{-- Dropdown Search Results --}}
                    <div id="navbarSearchResults" class="hidden absolute top-full left-0 right-0 mt-1 bg-white border border-gray-200 rounded-lg shadow-lg z-50 max-h-80 overflow-y-auto">
                        <!-- Results will be populated here -->
                    </div>
                </div>
            </div>
        </div>

        {{-- Layout untuk mobile --}}
        <div class="md:hidden flex flex-col space-y-4">
            {{-- Baris 1: Logo dan Menu Icon --}}
            <div class="flex justify-between items-center">
                <a href="{{ url('/') }}" class="flex items-center">
                    <img src="https://esdmvascomm.vasdev.co.id/logo/logo-type-white.png" 
                         alt="KelolaHR Logo" 
                         class="w-28 h-auto">
                </a>
                
                {{-- Mobile Menu Button --}}
                <button id="mobileMenuButton" class="text-white p-2">
                    {{-- Icon Menu (default) --}}
                    <svg id="menuIcon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                    {{-- Icon Close (hidden by default) --}}
                    <svg id="closeIcon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            {{-- Mobile Menu Items --}}
            <div id="mobileMenu" class="hidden bg-[#045257] rounded-lg mt-2 py-2">
                {{-- Search Bar dalam Mobile Menu --}}
                @if (!request()->is('/'))
                <div class="px-4 mb-4">
                    <div class="relative">
                        <input 
                            type="text" 
                            placeholder="Cari sub-modul..."
                            class="w-full px-4 py-2 pl-10 pr-8 border border-gray-300 rounded-lg focus:outline-none focus:shadow transition-all bg-white bg-opacity-90 text-gray-800 text-sm"
                            id="mobileNavbarSearchInput"
                        >
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <button 
                            class="absolute inset-y-0 right-0 pr-2 flex items-center opacity-0 pointer-events-none transition-opacity"
                            id="mobileNavbarCloseSearch"
                        >
                            <svg class="h-4 w-4 text-gray-500 hover:text-gray-700 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    
                    {{-- Dropdown Search Results Mobile --}}
                    <div id="mobileNavbarSearchResults" class="hidden absolute left-4 right-4 mt-1 bg-white border border-gray-200 rounded-lg shadow-lg z-50 max-h-80 overflow-y-auto">
                        <!-- Results will be populated here -->
                    </div>
                </div>
                @endif

                <ul class="flex flex-col space-y-2 text-white px-4">
                    <li><a href="{{ url('/') }}" class="block py-2 hover:text-gray-200">Beranda</a></li>
                    
                    <li class="relative">
                        <button class="w-full text-left py-2 hover:text-gray-200 flex justify-between items-center" id="mobileCategoryButton">
                            Kategori
                            <svg class="w-4 h-4 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <ul id="mobileCategoryMenu" class="hidden pl-4 mt-2 space-y-2 border-l-2 border-gray-400">
                            <li><a href="{{ url('/website') }}" class="block py-1 hover:text-gray-200">Website (Admin/HR)</a></li>
                            <li><a href="{{ url('/mobile') }}" class="block py-1 hover:text-gray-200">Aplikasi Mobile</a></li>
                        </ul>
                    </li>

                    <li><a href="{{ url('/kontak') }}" class="block py-2 hover:text-gray-200">Kontak</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>

{{-- JavaScript untuk Mobile Menu dan Search --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuButton = document.getElementById('mobileMenuButton');
    const mobileMenu = document.getElementById('mobileMenu');
    const mobileCategoryButton = document.getElementById('mobileCategoryButton');
    const mobileCategoryMenu = document.getElementById('mobileCategoryMenu');
    const categoryArrow = mobileCategoryButton.querySelector('svg');
    const menuIcon = document.getElementById('menuIcon');
    const closeIcon = document.getElementById('closeIcon');

    // Toggle mobile menu
    mobileMenuButton.addEventListener('click', function() {
        const isMenuOpen = !mobileMenu.classList.contains('hidden');
        
        if (isMenuOpen) {
            // Close menu
            mobileMenu.classList.add('hidden');
            menuIcon.classList.remove('hidden');
            closeIcon.classList.add('hidden');
            // Also close category menu if open
            mobileCategoryMenu.classList.add('hidden');
            categoryArrow.classList.remove('rotate-180');
        } else {
            // Open menu
            mobileMenu.classList.remove('hidden');
            menuIcon.classList.add('hidden');
            closeIcon.classList.remove('hidden');
        }
    });

    // Toggle category dropdown
    mobileCategoryButton.addEventListener('click', function() {
        mobileCategoryMenu.classList.toggle('hidden');
        categoryArrow.classList.toggle('rotate-180');
    });

    // Close menu when clicking outside
    document.addEventListener('click', function(event) {
        if (!mobileMenu.contains(event.target) && !mobileMenuButton.contains(event.target)) {
            mobileMenu.classList.add('hidden');
            mobileCategoryMenu.classList.add('hidden');
            categoryArrow.classList.remove('rotate-180');
            // Reset menu button icon
            menuIcon.classList.remove('hidden');
            closeIcon.classList.add('hidden');
        }
    });

    // Initialize mobile search handler
    if (document.getElementById('mobileNavbarSearchInput')) {
        new SearchHandler({
            inputId: 'mobileNavbarSearchInput',
            resultsId: 'mobileNavbarSearchResults',
            closeId: 'mobileNavbarCloseSearch'
        });
    }
});
</script>
<!-- resources\views\layouts\navbar.blade.php -->