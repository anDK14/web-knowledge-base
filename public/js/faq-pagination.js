// public/js/faq-pagination.js

document.addEventListener('DOMContentLoaded', function() {
    initPaginationForAllTabs();
    
    // Handle window resize dengan debounce
    let resizeTimeout;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(() => {
            initPaginationForAllTabs();
        }, 250);
    });
    
    document.addEventListener('tabChanged', function() {
        setTimeout(() => {
            initPaginationForAllTabs();
        }, 100);
    });
});

function initPaginationForAllTabs() {
    document.querySelectorAll('.tab-pane').forEach(tabPane => {
        // Hapus pagination lama
        const oldPaginationTop = tabPane.querySelector('.faq-pagination-top');
        const oldPaginationBottom = tabPane.querySelector('.faq-pagination-bottom');
        if (oldPaginationTop) oldPaginationTop.remove();
        if (oldPaginationBottom) oldPaginationBottom.remove();
        
        const faqItems = tabPane.querySelectorAll('.faq-item');
        const perPage = getItemsPerPage(); // Fungsi responsive
        const totalItems = faqItems.length;
        
        if (totalItems <= perPage) {
            faqItems.forEach(item => {
                item.style.display = 'block';
            });
            return;
        }

        createPagination(tabPane, 'top');
        createPagination(tabPane, 'bottom');
        
        let currentPage = 1;
        const totalPages = Math.ceil(totalItems / perPage);

        // Fungsi untuk menentukan items per page berdasarkan screen size
        function getItemsPerPage() {
            const width = window.innerWidth;
            if (width < 640) return 5;    // Mobile: 5 items
            if (width < 768) return 7;    // Tablet kecil: 7 items
            if (width < 1024) return 8;   // Tablet: 8 items
            return 10;                    // Desktop: 10 items
        }

        function createPagination(container, position) {
            const paginationContainer = document.createElement('div');
            paginationContainer.classList.add(
                `faq-pagination-${position}`, 
                'my-4', 'md:my-6', 
                'py-3', 'md:py-4',
                'w-full'
            );
            
            if (position === 'top') {
                paginationContainer.classList.add('border-b', 'border-gray-200', 'pb-3', 'md:pb-6');
            } else {
                paginationContainer.classList.add('border-t', 'border-gray-200', 'pt-3', 'md:pt-6');
            }
            
            // Info container
            const infoContainer = document.createElement('div');
            infoContainer.classList.add(
                'pagination-info', 
                'text-center', 
                'text-xs', 'sm:text-sm', 
                'text-gray-600',
                'mb-3', 'md:mb-4',
                'px-2'
            );
            paginationContainer.appendChild(infoContainer);

            // Button container dengan styling responsive
            const buttonContainer = document.createElement('div');
            buttonContainer.classList.add(
                'pagination-buttons',
                'flex', 
                'justify-center', 
                'items-center', 
                'space-x-1', 'sm:space-x-2',
                'flex-wrap',
                'gap-1', 'sm:gap-2',
                'px-2'
            );
            paginationContainer.appendChild(buttonContainer);

            if (position === 'top') {
                container.insertBefore(paginationContainer, container.firstChild);
            } else {
                container.appendChild(paginationContainer);
            }

            return { infoContainer, buttonContainer };
        }

        function renderPagination() {
            const topPagination = tabPane.querySelector('.faq-pagination-top');
            const bottomPagination = tabPane.querySelector('.faq-pagination-bottom');
            
            if (!topPagination || !bottomPagination) return;
            
            const topInfo = topPagination.querySelector('.pagination-info');
            const topButtons = topPagination.querySelector('.pagination-buttons');
            const bottomInfo = bottomPagination.querySelector('.pagination-info');
            const bottomButtons = bottomPagination.querySelector('.pagination-buttons');
            
            updatePaginationInfo(topInfo);
            updatePaginationInfo(bottomInfo);
            
            renderPaginationButtons(topButtons);
            renderPaginationButtons(bottomButtons);
        }

        function renderPaginationButtons(buttonContainer) {
            if (!buttonContainer) return;
            
            buttonContainer.innerHTML = '';

            const maxVisiblePages = getMaxVisiblePages();

            // Tombol Previous
            const prevBtn = createPaginationButton('←', 'previous', currentPage === 1, () => changePage(currentPage - 1));
            buttonContainer.appendChild(prevBtn);

            // Tombol halaman
            let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
            let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);

            // Adjust start page
            if (endPage - startPage + 1 < maxVisiblePages) {
                startPage = Math.max(1, endPage - maxVisiblePages + 1);
            }

            // Tombol pertama dengan ellipsis
            if (startPage > 1) {
                const firstBtn = createPaginationButton('1', 'number', false, () => changePage(1));
                buttonContainer.appendChild(firstBtn);
                
                if (startPage > 2) {
                    const ellipsis = createEllipsis();
                    buttonContainer.appendChild(ellipsis);
                }
            }

            // Tombol halaman numerik
            for (let i = startPage; i <= endPage; i++) {
                const btn = createPaginationButton(i.toString(), 'number', i === currentPage, () => changePage(i));
                buttonContainer.appendChild(btn);
            }

            // Tombol terakhir dengan ellipsis
            if (endPage < totalPages) {
                if (endPage < totalPages - 1) {
                    const ellipsis = createEllipsis();
                    buttonContainer.appendChild(ellipsis);
                }
                const lastBtn = createPaginationButton(totalPages.toString(), 'number', false, () => changePage(totalPages));
                buttonContainer.appendChild(lastBtn);
            }

            // Tombol Next
            const nextBtn = createPaginationButton('→', 'next', currentPage === totalPages, () => changePage(currentPage + 1));
            buttonContainer.appendChild(nextBtn);
        }

        function createEllipsis() {
            const ellipsis = document.createElement('span');
            ellipsis.textContent = '...';
            ellipsis.className = 'px-1 sm:px-2 text-gray-400 text-xs sm:text-sm';
            return ellipsis;
        }

        function createPaginationButton(text, type, isActive, onClick) {
            const btn = document.createElement('button');
            btn.textContent = text;
            btn.type = 'button';
            
            // Base classes responsive
            let baseClasses = 'px-2 sm:px-3 py-2 rounded-md text-xs sm:text-sm font-medium border transition-all duration-200 min-w-[2rem] sm:min-w-[2.5rem] h-8 sm:h-10 focus:outline-none focus:ring-2 focus:ring-offset-1';
            
            if (isActive) {
                btn.className = baseClasses + ' bg-[#045257] text-white border-[#045257] shadow-sm focus:ring-[#045257]';
            } else {
                btn.className = baseClasses + ' bg-white text-gray-600 border-gray-300 hover:bg-gray-50 hover:border-gray-400 focus:ring-gray-300';
            }
            
            // Styling khusus untuk tombol previous/next
            if (type === 'previous' || type === 'next') {
                btn.classList.add('font-semibold');
            }
            
            // Handle disabled state
            if ((text === '←' && currentPage === 1) || (text === '→' && currentPage === totalPages)) {
                btn.disabled = true;
                btn.classList.add('opacity-50', 'cursor-not-allowed', 'hover:bg-white', 'hover:border-gray-300');
            } else {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    onClick();
                });
            }
            
            return btn;
        }

        function getMaxVisiblePages() {
            const width = window.innerWidth;
            if (width < 480) return 3;   // Very small mobile
            if (width < 640) return 4;   // Mobile
            if (width < 768) return 5;   // Small tablet
            return 7;                    // Tablet & Desktop
        }

        function updatePaginationInfo(infoContainer) {
            if (!infoContainer) return;
            const startItem = (currentPage - 1) * perPage + 1;
            const endItem = Math.min(currentPage * perPage, totalItems);
            infoContainer.textContent = `Menampilkan ${startItem}-${endItem} dari ${totalItems} FAQ`;
        }

        function changePage(page) {
            currentPage = Math.max(1, Math.min(page, totalPages));
            const newPerPage = getItemsPerPage();
            
            // Update jika perPage berubah karena resize
            if (newPerPage !== perPage) {
                initPaginationForAllTabs();
                return;
            }
            
            // Sembunyikan semua item
            faqItems.forEach(item => {
                item.style.display = 'none';
            });
            
            // Tampilkan item untuk halaman saat ini
            for (let i = (currentPage - 1) * perPage; i < currentPage * perPage && i < totalItems; i++) {
                if (faqItems[i]) {
                    faqItems[i].style.display = 'block';
                }
            }
            
            renderPagination();
            
            // Smooth scroll ke atas
            const topPagination = tabPane.querySelector('.faq-pagination-top');
            if (topPagination && currentPage > 1) {
                setTimeout(() => {
                    topPagination.scrollIntoView({ 
                        behavior: 'smooth', 
                        block: 'start'
                    });
                }, 100);
            }
        }

        // Inisialisasi
        changePage(1);
    });
}

// Fallback untuk browser lama
if (!Element.prototype.scrollIntoView) {
    Element.prototype.scrollIntoView = function() {
        window.scrollTo(0, this.offsetTop - 100);
    };
}