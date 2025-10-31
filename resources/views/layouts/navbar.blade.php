<nav id="navbar"
     class="bg-gradient-to-r from-[#045257] to-[#06756e] fixed w-full z-20 top-0 start-0 transition-transform duration-300">

  <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">

    <!-- Logo -->
    <a href="{{ url('/') }}" class="flex items-center space-x-3 rtl:space-x-reverse">
      <img src="https://esdmvascomm.vasdev.co.id/logo/logo-type-white.png" class="h-8" alt="Logo" />
    </a>

    <!-- Right Section (Search + Menu Button) -->
    <div class="flex md:order-2">
      <!-- Search Bar (Desktop) -->
      @if(!request()->is('/') && !request()->is('faq'))
      <div class="hidden md:flex justify-end">
        <div class="w-80 relative">
          <div class="relative">
            <input 
              type="text" 
              placeholder="Cari sub-modul..."
              class="w-full px-4 py-2 pl-10 pr-8 rounded-lg focus:outline-none focus:shadow transition-all bg-white bg-opacity-90 text-gray-800 text-sm"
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
          
          <div id="navbarSearchResults" class="hidden absolute top-full left-0 right-0 mt-1 bg-white bg-opacity-90 rounded-lg shadow-lg z-50 max-h-80 overflow-y-auto">
            <!-- Results will be populated here -->
          </div>
        </div>
      </div>
      @endif

      <!-- Hamburger Menu (mobile) -->
      <button data-collapse-toggle="navbar-search"
              type="button"
              class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500
                     rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2
                     focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-[#03393d]
                     dark:focus:ring-[#03393d] @if(!request()->is('/') && !request()->is('faq')) ml-2 @endif"
              aria-controls="navbar-search"
              aria-expanded="false"
              id="hamburger-button">
        <span class="sr-only">Open main menu</span>
        
        <!-- Single SVG Icon dengan animasi transform -->
        <svg class="w-5 h-5 transition-transform duration-300" 
             id="hamburger-icon"
             aria-hidden="true" 
             xmlns="http://www.w3.org/2000/svg"
             fill="none" 
             viewBox="0 0 17 14">
          <path stroke="currentColor" 
                stroke-linecap="round"
                stroke-linejoin="round" 
                stroke-width="2"
                d="M1 1h15M1 7h15M1 13h15" />
        </svg>
      </button>
    </div>

    <!-- Navbar Links -->
    <div class="items-center justify-between hidden w-full md:flex md:w-auto @if(request()->is('/') || request()->is('faq')) md:order-2 @else md:order-1 @endif"
         id="navbar-search">

      <ul class="flex flex-col p-4 md:p-0 mt-4 font-medium 
                 bg-transparent md:space-x-8 rtl:space-x-reverse md:flex-row md:mt-0 md:bg-transparent dark:bg-transparent w-full
                 @if(request()->is('/') || request()->is('faq')) justify-end @endif">

        <!-- Home -->
        <li>
          <a href="{{ url('/') }}"
             class="block py-2 px-3
                    {{ request()->is('/') 
                      ? 'text-[#FC9E49] dark:text-[#FC9E49]'
                      : 'text-gray-900 dark:text-white hover:text-[#FC9E49]' }}">
            Home
          </a>
        </li>

        <!-- Dropdown: Kategori -->
        @php
          $isCategoryActive = request()->is('website*') || request()->is('mobile*');
        @endphp
        <li class="relative group">
          <button id="navbarCategoryButton"
                  class="flex items-center justify-between w-full md:w-auto py-2 px-3
                         {{ $isCategoryActive
                            ? 'text-[#FC9E49] dark:text-[#FC9E49]'
                            : 'text-gray-900 dark:text-white hover:text-[#FC9E49]' }}
                         focus:outline-none"
                  onclick="toggleDropdown(event)">
            Kategori
            <svg class="w-4 h-4 ms-2 transition-transform duration-200 group-hover:rotate-180"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 9l-7 7-7-7"></path>
            </svg>
          </button>

          <ul id="navbarCategoryMenu"
              class="hidden md:group-hover:block md:absolute md:top-full md:left-0
                     bg-gradient-to-r from-[#045257] to-[#06756e] shadow-lg rounded-lg p-2
                     md:min-w-[180px] space-y-1">
            <li>
              <a href="{{ url('/website') }}"
                 class="block py-2 px-4 rounded-md
                        {{ request()->is('website*') 
                          ? 'text-[#FC9E49] dark:text-[#FC9E49]' 
                          : 'text-gray-700 dark:text-gray-200 hover:bg-gray-100/20 dark:hover:bg-[#057a7d]/20' }}">
                Website Admin
              </a>
            </li>
            <li>
              <a href="{{ url('/mobile') }}"
                 class="block py-2 px-4 rounded-md
                        {{ request()->is('mobile*') 
                          ? 'text-[#FC9E49] dark:text-[#FC9E49]' 
                          : 'text-gray-700 dark:text-gray-200 hover:bg-gray-100/20 dark:hover:bg-[#057a7d]/20' }}">
                Mobile Karyawan
              </a>
            </li>
          </ul>
        </li>

        <!-- FAQ -->
        <li>
          <a href="{{ url('/faq') }}"
             class="block py-2 px-3
                    {{ request()->is('faq')
                      ? 'text-[#FC9E49] dark:text-[#FC9E49]'
                      : 'text-gray-900 dark:text-white hover:text-[#FC9E49]' }}">
            FAQ
          </a>
        </li>

        <!-- Mobile Searchbar: di bawah FAQ, tanpa border -->
        @if(!request()->is('/') && !request()->is('faq'))
        <li class="md:hidden w-full mt-2">
          <div class="relative">
            <input 
              type="text" 
              placeholder="Cari sub-modul..."
              class="w-full px-4 py-2 pl-10 pr-8 rounded-lg focus:outline-none focus:shadow transition-all bg-white bg-opacity-90 text-gray-800 text-sm"
              id="mobileNavbarSearchInput"
            >
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="h-4 w-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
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

          <div id="mobileNavbarSearchResults" class="hidden absolute top-full left-0 right-0 mt-1 bg-white bg-opacity-90 rounded-lg shadow-lg z-50 max-h-80 overflow-y-auto">
            <!-- Results will be populated here -->
          </div>
        </li>
        @endif

      </ul>
    </div>
  </div>
</nav>

<!-- Dropdown Script -->
<script>
  function toggleDropdown(event) {
    const menu = event.currentTarget.nextElementSibling;
    if (window.innerWidth < 768) {
      menu.classList.toggle('hidden');
    }
  }

  // Hamburger menu toggle functionality dengan animasi rotasi
  document.addEventListener('DOMContentLoaded', function() {
    const hamburgerButton = document.getElementById('hamburger-button');
    const navbarMenu = document.getElementById('navbar-search');
    const hamburgerIcon = document.getElementById('hamburger-icon');

    hamburgerButton.addEventListener('click', function() {
      // Toggle menu visibility
      const isOpening = navbarMenu.classList.contains('hidden');
      navbarMenu.classList.toggle('hidden');
      
      // Animasi rotasi seperti FAQ accordion
      if (isOpening) {
        // Menu dibuka - rotasi menjadi silang
        hamburgerIcon.classList.add('rotate-90');
        // Ganti path menjadi silang setelah rotasi dimulai
        setTimeout(() => {
          hamburgerIcon.innerHTML = '<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1l6 6m0 0l6 6M7 7l6-6M7 7l-6 6"/>';
          hamburgerIcon.setAttribute('viewBox', '0 0 14 14');
        }, 150);
      } else {
        // Menu ditutup - rotasi kembali ke hamburger
        hamburgerIcon.classList.remove('rotate-90');
        // Ganti path kembali ke hamburger setelah rotasi dimulai
        setTimeout(() => {
          hamburgerIcon.innerHTML = '<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15"/>';
          hamburgerIcon.setAttribute('viewBox', '0 0 17 14');
        }, 150);
      }
    });
  });

  if (document.getElementById('mobileNavbarSearchInput')) {
    new SearchHandler({
      inputId: 'mobileNavbarSearchInput',
      resultsId: 'mobileNavbarSearchResults',
      closeId: 'mobileNavbarCloseSearch'
    });
  }
</script>