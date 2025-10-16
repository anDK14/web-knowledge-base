class SearchHandler {
    constructor(config) {
        this.searchInput = document.getElementById(config.inputId);
        this.closeSearch = document.getElementById(config.closeId);
        this.searchResults = document.getElementById(config.resultsId);
        this.debounceTimer = null;
        this.config = config;
        
        this.init();
    }

    init() {
        if (!this.searchInput || !this.searchResults) return;

        this.searchInput.addEventListener('input', (e) => this.handleSearch(e));
        
        if (this.closeSearch) {
            this.closeSearch.addEventListener('click', () => this.clearSearch());
        }
        
        this.searchInput.addEventListener('keydown', (e) => this.handleKeydown(e));
        
        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!this.searchInput.contains(e.target) && !this.searchResults.contains(e.target)) {
                this.hideResults();
            }
        });

        // Handle mobile specific behavior
        this.handleMobileBehavior();
    }

    handleMobileBehavior() {
        // Check if this is mobile search
        const isMobileSearch = this.searchInput.id === 'mobileNavbarSearchInput';
        
        if (isMobileSearch) {
            // Adjust results position for mobile
            this.searchResults.style.width = 'calc(100vw - 2rem)';
            this.searchResults.style.left = '0';
            this.searchResults.style.right = '0';
            this.searchResults.style.margin = '0.5rem 1rem';
        }
    }

    handleSearch(e) {
        const query = e.target.value.trim();
        
        this.toggleCloseButton(query.length > 0);

        clearTimeout(this.debounceTimer);
        
        if (query.length >= 2) {
            this.debounceTimer = setTimeout(() => {
                this.performSearch(query);
            }, 300);
        } else {
            this.hideResults();
        }
    }

    async performSearch(query) {
        try {
            this.showLoading();

            const response = await fetch(`/knowledge-base/search?q=${encodeURIComponent(query)}`);
            
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            
            const data = await response.json();

            this.displayResults(data, query);
        } catch (error) {
            console.error('Search error:', error);
            this.showError('Terjadi kesalahan saat mencari');
        }
    }

    displayResults(results, query) {
        if (!results || results.length === 0) {
            this.showNoResults(query);
            return;
        }

        const resultsHTML = `
            <div class="border-b border-gray-200 bg-gray-50 px-3 py-2">
                <p class="text-xs font-medium text-gray-600">
                    Ditemukan <span class="text-blue-600">${results.length}</span> hasil untuk "<span class="text-blue-600">${query}</span>"
                </p>
            </div>
            <div class="max-h-64 overflow-y-auto">
                ${results.map(result => this.createResultItem(result)).join('')}
            </div>
        `;

        this.searchResults.innerHTML = resultsHTML;
        this.showResults();
    }

    // public\js\search-handler.js - di method createResultItem()
createResultItem(result) {
    const moduleName = result.module_name.replace('Modul ', '');
    
    // Tentukan URL berdasarkan type
    const baseUrl = result.type === 'mobile' ? '/mobile' : '/website';
    const moduleSlug = result.type === 'mobile' ? result.module_slug : result.module_slug;
    const featureSlug = result.type === 'mobile' ? result.feature_slug : result.submodule_slug;

    // Warna custom berdasarkan type
    const websiteColor = '#045257';
    const mobileColor = '#FC9E49';
    
    const badgeBgColor = result.type === 'mobile' ? mobileColor : websiteColor;
    const badgeTextColor = '#FFFFFF'; // White text for better contrast

    return `
        <a href="${baseUrl}/${moduleSlug}/${featureSlug}" 
           class="flex items-center gap-3 p-3 hover:bg-gray-50 border-b border-gray-100 last:border-b-0 transition-colors group">
            <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 text-sm group-hover:text-blue-600 transition-colors">
                    ${result.name}
                </div>
                <div class="text-xs text-gray-500 mt-1">
                    ${moduleName}
                    <span class="px-1.5 py-0.5 text-xs rounded-full text-white font-medium" 
                          style="background-color: ${badgeBgColor}">
                        ${result.type === 'mobile' ? 'Mobile' : 'Website'}
                    </span>
                </div>
            </div>
            <svg class="w-4 h-4 text-gray-400 flex-shrink-0 group-hover:text-blue-600 transition-colors" 
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </a>
    `;
}

    showLoading() {
        this.searchResults.innerHTML = `
            <div class="p-4 text-center">
                <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-blue-600 mx-auto mb-2"></div>
                <p class="text-xs text-gray-600">Mencari...</p>
            </div>
        `;
        this.showResults();
    }

    showNoResults(query) {
        this.searchResults.innerHTML = `
            <div class="p-4 text-center">
                <div class="text-gray-400 text-lg mb-1"></div>
                <p class="text-sm text-gray-600">Tidak ada hasil untuk "<span class="text-blue-600">${query}</span>"</p>
                <p class="text-xs text-gray-500 mt-1">Coba kata kunci lain</p>
            </div>
        `;
        this.showResults();
    }

    showError(message) {
        this.searchResults.innerHTML = `
            <div class="p-4 text-center">
                <div class="text-red-500 text-lg mb-1">⚠️</div>
                <p class="text-sm text-gray-600">${message}</p>
            </div>
        `;
        this.showResults();
    }

    showResults() {
        this.searchResults.classList.remove('hidden');
    }

    hideResults() {
        this.searchResults.classList.add('hidden');
    }

    toggleCloseButton(show) {
        if (!this.closeSearch) return;
        
        if (show) {
            this.closeSearch.classList.remove('opacity-0', 'pointer-events-none');
            this.closeSearch.classList.add('opacity-100', 'pointer-events-auto');
        } else {
            this.closeSearch.classList.remove('opacity-100', 'pointer-events-auto');
            this.closeSearch.classList.add('opacity-0', 'pointer-events-none');
        }
    }

    clearSearch() {
        this.searchInput.value = '';
        this.searchInput.focus();
        this.toggleCloseButton(false);
        this.hideResults();
    }

    handleKeydown(e) {
        if (e.key === 'Escape') {
            this.clearSearch();
        }
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Initialize knowledge base search
    if (document.getElementById('searchInput')) {
        new SearchHandler({
            inputId: 'searchInput',
            resultsId: 'searchResults',
            closeId: 'closeSearch'
        });
    }
    
    // Initialize navbar desktop search
    if (document.getElementById('navbarSearchInput')) {
        new SearchHandler({
            inputId: 'navbarSearchInput',
            resultsId: 'navbarSearchResults',
            closeId: 'navbarCloseSearch'
        });
    }
    
    // Initialize navbar mobile search
    if (document.getElementById('mobileNavbarSearchInput')) {
        new SearchHandler({
            inputId: 'mobileNavbarSearchInput',
            resultsId: 'mobileNavbarSearchResults',
            closeId: 'mobileNavbarCloseSearch'
        });
    }
});
// public/js/search-handler.js