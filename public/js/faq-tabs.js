// public/js/faq-tabs.js
document.addEventListener('DOMContentLoaded', function() {
    // Tab functionality
    const tabButtons = document.querySelectorAll('.tab-button');
    const tabPanes = document.querySelectorAll('.tab-pane');
    
    // Set default active tab
    let activeTab = 'website';
    if (!document.querySelector('#website-tab') || document.querySelector('#website-tab').classList.contains('hidden')) {
        activeTab = 'mobile';
    }
    if (!document.querySelector('#mobile-tab') || document.querySelector('#mobile-tab').classList.contains('hidden')) {
        activeTab = 'all';
    }
    
    // Show initial tab
    showTab(activeTab);
    
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            if (this.disabled) return;
            
            const tabId = this.getAttribute('data-tab');
            showTab(tabId);
        });
    });
    
    function showTab(tabId) {
        // Hide all panes
        tabPanes.forEach(pane => {
            pane.classList.add('hidden');
            pane.classList.remove('active');
        });
        
        // Remove active styles from all buttons
        tabButtons.forEach(button => {
            button.classList.remove('border-[#045257]', 'text-[#045257]', 'border-[#FC9E49]', 'text-[#FC9E49]', 'border-[#6B7280]', 'text-[#6B7280]');
            button.classList.add('border-transparent', 'text-gray-500');
        });
        
        // Show selected pane
        const activePane = document.getElementById(`${tabId}-tab`);
        if (activePane) {
            activePane.classList.remove('hidden');
            activePane.classList.add('active');
        }
        
        // Add active styles to selected button
        const activeButton = document.querySelector(`[data-tab="${tabId}"]`);
        if (activeButton) {
            activeButton.classList.remove('border-transparent', 'text-gray-500');
            if (tabId === 'website') {
                activeButton.classList.add('border-[#045257]', 'text-[#045257]');
            } else if (tabId === 'mobile') {
                activeButton.classList.add('border-[#FC9E49]', 'text-[#FC9E49]');
            } else {
                activeButton.classList.add('border-[#6B7280]', 'text-[#6B7280]');
            }
        }
    }
});