// public/js/faq-pagination.js

document.addEventListener('DOMContentLoaded', function() {
    // Inisialisasi pagination untuk semua tab
    initPaginationForAllTabs();
    
    // Tambahkan event listener untuk tab changes
    document.addEventListener('tabChanged', function() {
        // Re-initialize pagination ketika tab berubah
        setTimeout(() => {
            initPaginationForAllTabs();
        }, 100);
    });

    // Handle window resize untuk responsive behavior
    let resizeTimeout;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(() => {
            initPaginationForAllTabs();
        }, 250);
    });
});

function initPaginationForAllTabs() {
    document.querySelectorAll('.tab-pane').forEach(tabPane => {
        // Hapus pagination lama jika ada
        const oldPagination = tabPane.querySelector('.faq-pagination');
        if (oldPagination) {
            oldPagination.remove();
        }
        
        const faqItems = tabPane.querySelectorAll('.faq-item');
        const perPage = getPerPageBasedOnScreenSize(); // Responsive per page
        const totalItems = faqItems.length;
        
        if (totalItems <= perPage) {
            // Tampilkan semua item jika kurang dari perPage
            faqItems.forEach(item => {
                item.style.display = 'block';
            });
            return;
        }

        const paginationContainer = document.createElement('div');
        paginationContainer.classList.add('faq-pagination', 'mt-4', 'md:mt-8', 'py-4', 'px-2');
        
        // Container untuk info pagination
        const infoContainer = document.createElement('div');
        infoContainer.classList.add('pagination-info', 'text-center', 'text-xs', 'sm:text-sm', 'text-gray-600', 'mb-3', 'sm:mb-4');
        paginationContainer.appendChild(infoContainer);

        // Container untuk tombol pagination
        const buttonContainer = document.createElement('div');
        buttonContainer.classList.add('flex', 'justify-center', 'items-center', 'flex-wrap', 'gap-1', 'sm:gap-2');
        paginationContainer.appendChild(buttonContainer);

        tabPane.appendChild(paginationContainer);

        let currentPage = 1;
        const totalPages = Math.ceil(totalItems / perPage);

        function renderPagination() {
            buttonContainer.innerHTML = '';
            updatePaginationInfo();

            const maxVisiblePages = getMaxVisiblePages();
            
            // Tombol Previous
            const prevBtn = createPaginationButton('←', currentPage === 1, () => changePage(currentPage - 1), 'prev');
            if (currentPage === 1) {
                prevBtn.classList.add('opacity-50', 'cursor-not-allowed');
            }
            buttonContainer.appendChild(prevBtn);

            // Tombol halaman
            let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
            let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);

            // Adjust start page jika end page mencapai batas
            if (endPage - startPage + 1 < maxVisiblePages) {
                startPage = Math.max(1, endPage - maxVisiblePages + 1);
            }

            // Tombol pertama dengan ellipsis jika perlu
            if (startPage > 1) {
                const firstBtn = createPaginationButton('1', false, () => changePage(1));
                buttonContainer.appendChild(firstBtn);
                
                if (startPage > 2) {
                    const ellipsis = createEllipsis();
                    buttonContainer.appendChild(ellipsis);
                }
            }

            // Tombol halaman numerik
            for (let i = startPage; i <= endPage; i++) {
                const btn = createPaginationButton(i.toString(), i === currentPage, () => changePage(i));
                buttonContainer.appendChild(btn);
            }

            // Tombol terakhir dengan ellipsis jika perlu
            if (endPage < totalPages) {
                if (endPage < totalPages - 1) {
                    const ellipsis = createEllipsis();
                    buttonContainer.appendChild(ellipsis);
                }
                const lastBtn = createPaginationButton(totalPages.toString(), false, () => changePage(totalPages));
                buttonContainer.appendChild(lastBtn);
            }

            // Tombol Next
            const nextBtn = createPaginationButton('→', currentPage === totalPages, () => changePage(currentPage + 1), 'next');
            if (currentPage === totalPages) {
                nextBtn.classList.add('opacity-50', 'cursor-not-allowed');
            }
            buttonContainer.appendChild(nextBtn);
        }

        function createPaginationButton(text, isActive, onClick, type = 'number') {
            const btn = document.createElement('button');
            btn.textContent = text;
            btn.type = 'button';
            
            // Base classes responsive
            let baseClasses = 'px-2 py-1 sm:px-3 sm:py-2 rounded text-xs sm:text-sm font-medium border transition-all duration-200 min-w-[32px] sm:min-w-[40px] focus:outline-none focus:ring-1 sm:focus:ring-2 focus:ring-offset-1';
            
            // Styling berdasarkan type dan state
            if (isActive) {
                btn.className = baseClasses + ' bg-[#045257] text-white border-[#045257] shadow-sm focus:ring-[#045257]';
            } else {
                btn.className = baseClasses + ' bg-white text-gray-600 border-gray-300 hover:bg-gray-50 hover:border-gray-400 focus:ring-gray-300';
            }
            
            // Style khusus untuk tombol navigasi (prev/next)
            if (type === 'prev' || type === 'next') {
                btn.classList.add('font-semibold');
            }
            
            // Handle disabled state
            if ((text === '←' && currentPage === 1) || (text === '→' && currentPage === totalPages)) {
                btn.disabled = true;
                btn.classList.add('opacity-50', 'cursor-not-allowed');
            } else {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    onClick();
                });
            }
            
            return btn;
        }

        function createEllipsis() {
            const ellipsis = document.createElement('span');
            ellipsis.textContent = '...';
            ellipsis.className = 'px-1 sm:px-2 text-gray-400 text-xs sm:text-sm';
            return ellipsis;
        }

        function updatePaginationInfo() {
            const startItem = (currentPage - 1) * perPage + 1;
            const endItem = Math.min(currentPage * perPage, totalItems);
            infoContainer.textContent = `Menampilkan ${startItem}-${endItem} dari ${totalItems} FAQ`;
        }

        function changePage(page) {
            currentPage = Math.max(1, Math.min(page, totalPages));
            
            // Sembunyikan semua item terlebih dahulu
            faqItems.forEach(item => {
                item.style.display = 'none';
            });
            
            // Tampilkan hanya item untuk halaman saat ini
            for (let i = (currentPage - 1) * perPage; i < currentPage * perPage && i < totalItems; i++) {
                if (faqItems[i]) {
                    faqItems[i].style.display = 'block';
                }
            }
            
            renderPagination();
            
            // Scroll ke atas dengan offset untuk mobile
            const scrollOffset = window.innerWidth < 768 ? 80 : 120;
            const firstVisibleItem = tabPane.querySelector('.faq-item[style="display: block"]');
            if (firstVisibleItem) {
                setTimeout(() => {
                    const elementPosition = firstVisibleItem.getBoundingClientRect().top + window.pageYOffset;
                    window.scrollTo({
                        top: elementPosition - scrollOffset,
                        behavior: 'smooth'
                    });
                }, 100);
            }
        }

        // Inisialisasi pertama
        changePage(1);
    });
}

// Fungsi untuk menentukan jumlah item per halaman berdasarkan ukuran layar
function getPerPageBasedOnScreenSize() {
    const width = window.innerWidth;
    if (width < 640) { // Mobile
        return 10;
    } else if (width < 1024) { // Tablet
        return 8;
    } else { // Desktop
        return 10;
    }
}

// Fungsi untuk menentukan jumlah halaman yang terlihat berdasarkan ukuran layar
function getMaxVisiblePages() {
    const width = window.innerWidth;
    if (width < 640) { // Mobile
        return 3;
    } else if (width < 768) { // Small tablet
        return 4;
    } else { // Desktop
        return 5;
    }
}

// Fallback untuk browser lama
if (!Element.prototype.scrollIntoView) {
    Element.prototype.scrollIntoView = function() {
        window.scrollTo(0, this.offsetTop - 100);
    };
}