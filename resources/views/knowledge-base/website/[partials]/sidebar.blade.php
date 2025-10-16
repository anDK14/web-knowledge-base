<!-- Sidebar Table of Contents -->
<div class="lg:w-1/4">
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm sticky top-8 overflow-hidden">
        <!-- Header -->
        <div class="p-5 border-b border-gray-200 bg-gradient-to-r from-[#045257] to-[#06756e]">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-white mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path>
                </svg>
                <h3 class="font-semibold text-white text-lg">Daftar Isi</h3>
            </div>
        </div>
        
        <!-- Table of Contents -->
        <nav class="p-4">
            <ul class="space-y-1" id="table-of-contents">
                <!-- Fitur Utama -->
                <li>
                    <a href="#fitur-utama" 
                       class="toc-item block py-3 px-4 text-gray-700 hover:text-[#045257] hover:bg-[#045257]/5 rounded-lg transition-all duration-200 border-l-2 border-transparent hover:border-[#045257] group flex items-center">
                        <div class="w-1.5 h-1.5 bg-gray-400 rounded-full mr-3 group-hover:bg-[#045257] transition-colors"></div>
                        <span class="font-medium">Fitur Utama</span>
                    </a>
                </li>
                
                <!-- Panduan Langkah -->
                <li>
                    <a href="#panduan-langkah" 
                       class="toc-item block py-3 px-4 text-gray-700 hover:text-[#045257] hover:bg-[#045257]/5 rounded-lg transition-all duration-200 border-l-2 border-transparent hover:border-[#045257] group flex items-center">
                        <div class="w-1.5 h-1.5 bg-gray-400 rounded-full mr-3 group-hover:bg-[#045257] transition-colors"></div>
                        <span class="font-medium">Panduan Langkah</span>
                    </a>
                </li>
                
                <!-- Contoh Tampilan -->
                <li>
                    <a href="#contoh-tampilan" 
                       class="toc-item block py-3 px-4 text-gray-700 hover:text-[#045257] hover:bg-[#045257]/5 rounded-lg transition-all duration-200 border-l-2 border-transparent hover:border-[#045257] group flex items-center">
                        <div class="w-1.5 h-1.5 bg-gray-400 rounded-full mr-3 group-hover:bg-[#045257] transition-colors"></div>
                        <span class="font-medium">Contoh Tampilan</span>
                    </a>
                </li>
                
                <!-- Sub-items akan ditambahkan secara dinamis oleh JavaScript -->
            </ul>
        </nav>

        <!-- Progress Indicator -->
        <div class="p-4 border-t border-gray-200 bg-gray-50">
            <div class="flex items-center justify-between text-sm text-gray-600 mb-2">
                <span>Progress Membaca</span>
                <span id="progress-percentage">0%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div id="progress-bar" class="bg-[#045257] h-2 rounded-full transition-all duration-500" style="width: 0%"></div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript untuk TOC yang Interaktif -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Update active TOC item berdasarkan scroll
    const sections = document.querySelectorAll('section[id]');
    const tocItems = document.querySelectorAll('.toc-item');
    const progressBar = document.getElementById('progress-bar');
    const progressPercentage = document.getElementById('progress-percentage');

    function updateActiveTOC() {
        let currentSection = '';
        let scrollPosition = window.scrollY + 100;

        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.clientHeight;
            
            if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
                currentSection = section.getAttribute('id');
            }
        });

        // Update active TOC item
        tocItems.forEach(item => {
            item.classList.remove('active');
            if (item.getAttribute('href') === `#${currentSection}`) {
                item.classList.add('active');
                item.classList.add('bg-[#045257]/10', 'text-[#045257]', 'border-[#045257]');
                item.classList.remove('text-gray-700', 'border-transparent');
                
                // Update dot color
                const dot = item.querySelector('div');
                dot.classList.add('bg-[#045257]');
                dot.classList.remove('bg-gray-400');
            } else {
                item.classList.remove('bg-[#045257]/10', 'text-[#045257]', 'border-[#045257]');
                item.classList.add('text-gray-700', 'border-transparent');
                
                // Reset dot color
                const dot = item.querySelector('div');
                dot.classList.remove('bg-[#045257]');
                dot.classList.add('bg-gray-400');
            }
        });

        // Update progress
        updateProgress();
    }

    function updateProgress() {
        const totalHeight = document.documentElement.scrollHeight - window.innerHeight;
        const progress = (window.scrollY / totalHeight) * 100;
        const percentage = Math.min(100, Math.max(0, progress));
        
        progressBar.style.width = `${percentage}%`;
        progressPercentage.textContent = `${Math.round(percentage)}%`;
    }

    // Smooth scroll untuk TOC items
    tocItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetSection = document.querySelector(targetId);
            
            if (targetSection) {
                window.scrollTo({
                    top: targetSection.offsetTop - 80,
                    behavior: 'smooth'
                });
            }
        });
    });

    // Generate sub-items secara dinamis (opsional)
    function generateSubTOC() {
        sections.forEach(section => {
            const headings = section.querySelectorAll('h3, h4');
            const sectionId = section.getAttribute('id');
            const tocItem = document.querySelector(`a[href="#${sectionId}"]`);
            
            if (headings.length > 0 && tocItem) {
                const subList = document.createElement('ul');
                subList.className = 'ml-6 mt-2 space-y-1';
                
                headings.forEach((heading, index) => {
                    if (!heading.id) {
                        heading.id = `${sectionId}-sub-${index}`;
                    }
                    
                    const listItem = document.createElement('li');
                    listItem.innerHTML = `
                        <a href="#${heading.id}" 
                           class="block py-1 px-3 text-sm text-gray-500 hover:text-[#045257] rounded transition-colors border-l border-gray-200 hover:border-[#045257]">
                            ${heading.textContent}
                        </a>
                    `;
                    subList.appendChild(listItem);
                });
                
                tocItem.parentNode.appendChild(subList);
            }
        });
    }

    // Panggil fungsi
    generateSubTOC();
    window.addEventListener('scroll', updateActiveTOC);
    updateActiveTOC();
});
</script>

<style>
.toc-item.active {
    background-color: rgba(4, 82, 87, 0.05);
    color: #045257;
    border-left-color: #045257 !important;
}

/* Smooth scrolling */
html {
    scroll-behavior: smooth;
}
</style>
<!-- resources\views\knowledge-base\website\[partials]\sidebar.blade.php -->