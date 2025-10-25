@props([
    'companyName' => 'KelolaHR',
    'logo' => 'https://www.kelolahr.id/wp-content/uploads/2023/09/new-logo-khr-white.png',
    'description' => 'Software & Aplikasi HRIS (Human Resource Information Systems) buatan Vascomm yang dirancang untuk mengelola sumber daya manusia perusahaan secara optimal.',
    'links' => [],
    'contacts' => [],
    'language' => 'Indonesian',
    'copyright' => '© 2024 PT Vascomm Solusi Teknologi. All Rights Reserved.',
    'productsText' => 'Lihat Semua Produk Vascomm',
    'productsLink' => '#',
    'backgroundColor' => 'bg-[#04565A]'
])

<footer class="{{ $backgroundColor }} text-white py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">
        <!-- Top Section - Brand & Links -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-8">
            <!-- Brand Section - Kiri -->
            <div class="lg:col-span-4">
                <img src="{{ $logo }}" width="200" height="130" class="attachment-medium size-medium" alt="{{ $companyName }} Logo">
                <p class="text-gray-300 leading-relaxed max-w-2xl mt-4">
                    {{ $description }}
                </p>
            </div>
            
            <!-- Links & Contact Section - Kanan -->
            <div class="lg:col-span-6 grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Links Section -->
                <div>
                    <h3 class="font-semibold mb-4 text-lg">Link</h3>
                    <ul class="space-y-2">
                        @forelse($links as $link)
                            @if(($link['active'] ?? true) === true)
                                <li>
                                    <a href="{{ $link['url'] }}" 
                                       class="text-gray-300 hover:text-blue-400 transition-colors"
                                       @if(($link['type'] ?? 'internal') === 'external') 
                                           target="_blank" 
                                           rel="noopener noreferrer"
                                       @endif>
                                        {{ $link['name'] }}
                                    </a>
                                </li>
                            @endif
                        @empty
                            <!-- Default links fallback -->
                            <li><a href="https://www.kelolahr.id/features/" class="text-gray-300 hover:text-blue-400 transition-colors" target="_blank">Fitur Website</a></li>
                            <li><a href="#" class="text-gray-300 hover:text-blue-400 transition-colors">Fitur Mobile</a></li>
                            <li><a href="{{ url('/faq') }}" class="text-gray-300 hover:text-blue-400 transition-colors">FAQ</a></li>
                            <li><a href="https://vascomm.co.id" class="text-gray-300 hover:text-blue-400 transition-colors" target="_blank" rel="noopener noreferrer">Website Vascomm</a></li>
                        @endforelse
                    </ul>
                </div>
                
                <!-- Contact Section -->
                <div>
                    <h3 class="font-semibold mb-4 text-lg">Hubungi Kami</h3>
                    <div class="space-y-2 text-gray-300">
                        @forelse($contacts as $contact)
                            <div>{{ $contact }}</div>
                        @empty
                            <!-- Default contacts fallback -->
                            <div>+62 8113304455</div>
                            <div>+62 3185581830</div>
                            <div>hello@vascomm.co.id</div>
                            <div class="mt-4">Perkantoran Delta Fortuna No. 46, Sidoarjo, Indonesia 61256</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- First Divider -->
        <div class="border-t border-gray-700 my-6"></div>

        <!-- Middle Section - Language -->
        <div class="text-center mb-6">
            <span class="text-gray-300">{{ $language }}</span>
        </div>

        <!-- Second Divider -->
        <div class="border-t border-gray-700 my-6"></div>

        <!-- Bottom Section - Copyright & Products -->
        <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
            <!-- Copyright -->
            <div class="text-gray-300 text-sm text-center md:text-left">
                <p>{{ $copyright }}</p>
            </div>
            
            <!-- Products Link -->
            <div>
                <a href="{{ $productsLink }}" class="text-white hover:text-blue-300 font-medium transition-colors text-sm">
                    {{ $productsText }}
                </a>
            </div>
        </div>

        <!-- DEBUG: Tampilkan data links -->
        <div style="display: none; color: red; background: yellow; padding: 10px;">
            <strong>DEBUG INFO:</strong><br>
            Links Count: {{ count($links) }}<br>
            @foreach($links as $index => $link)
                Link {{ $index }}: {{ $link['name'] }} -> {{ $link['url'] }} ({{ $link['type'] ?? 'no type' }})<br>
            @endforeach
        </div>
    </div>
</footer>