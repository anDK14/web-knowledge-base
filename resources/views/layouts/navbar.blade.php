<nav class="bg-[#045257] shadow mb-6">
    <div class="container mx-auto flex justify-between items-center py-4 px-6">
        {{-- Logo --}}
        <a href="{{ url('/') }}" class="flex items-center">
            <img src="https://esdmvascomm.vasdev.co.id/logo/logo-type-white.png" 
                 alt="KelolaHR Logo" 
                 class="w-32 h-auto">
        </a>

        {{-- Menu Navigasi di Tengah --}}
        <ul class="flex space-x-6 text-white justify-center flex-1">
            <li><a href="{{ url('/') }}" class="hover:text-gray-200">Beranda</a></li>
            
            {{-- Dropdown Kategori --}}
            <li class="relative group">
                <button class="hover:text-gray-200">Kategori ▾</button>
                <ul class="absolute hidden group-hover:block bg-white shadow mt-2 py-2 w-40 text-gray-700">
                    <li><a href="{{ url('/website') }}" class="block px-4 py-2 hover:bg-gray-100">Website (Admin/HR)</a></li>
                    <li><a href="{{ url('/mobile') }}" class="block px-4 py-2 hover:bg-gray-100">Aplikasi Mobile</a></li>
                </ul>
            </li>

            <li><a href="{{ url('/kontak') }}" class="hover:text-gray-200">Kontak</a></li>
        </ul>

        {{-- Spacer agar menu tetap center --}}
        <div class="w-32"></div>
    </div>
</nav>
