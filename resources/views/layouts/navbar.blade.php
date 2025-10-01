<nav class="bg-white shadow mb-6">
    <div class="container mx-auto flex justify-between items-center py-4 px-6">
        {{-- Logo & Nama --}}
        <a href="{{ url('/') }}" class="text-xl font-bold text-blue-600">KelolaHR</a>

        {{-- Menu Navigasi --}}
        <ul class="flex space-x-6">
            <li><a href="{{ url('/') }}" class="hover:text-blue-500">Beranda</a></li>
            
            {{-- Dropdown Kategori --}}
            <li class="relative group">
                <button class="hover:text-blue-500">Kategori ▾</button>
                <ul class="absolute hidden group-hover:block bg-white shadow mt-2 py-2 w-40">
                    <li><a href="{{ url('/knowledge-base/website') }}" class="block px-4 py-2 hover:bg-gray-100">Website (Admin/HR)</a></li>
                    <li><a href="{{ url('/knowledge-base/mobile') }}" class="block px-4 py-2 hover:bg-gray-100">Aplikasi Mobile</a></li>
                </ul>
            </li>

            <li><a href="{{ url('/kontak') }}" class="hover:text-blue-500">Kontak</a></li>
        </ul>
    </div>
</nav>
