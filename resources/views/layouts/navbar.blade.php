<nav class="bg-[#045257] shadow mb-6">
    <div class="container mx-auto py-4 px-6">
        <div class="grid grid-cols-3 items-center">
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
                            <li><a href="{{ url('/website') }}" class="block px-4 py-2 hover:bg-gray-100">Website (Admin/HR)</a></li>
                            <li><a href="{{ url('/mobile') }}" class="block px-4 py-2 hover:bg-gray-100">Aplikasi Mobile</a></li>
                        </ul>
                    </li>

                    <li><a href="{{ url('/kontak') }}" class="hover:text-gray-200">Kontak</a></li>
                </ul>
            </div>

            {{-- Search Bar di Kanan --}}
            <div class="flex justify-end">
                <div class="w-80 relative">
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
    </div>
</nav>
<!-- resources\views\layouts\navbar.blade.php -->