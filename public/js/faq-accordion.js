// FAQ Accordion Functionality
document.addEventListener('DOMContentLoaded', function() {
    const faqItems = document.querySelectorAll('.faq-item');
    
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        const answer = item.querySelector('.faq-answer');
        const arrow = item.querySelector('.faq-arrow');
        
        question.addEventListener('click', () => {
            const isOpen = answer.classList.contains('hidden');
            
            // Close all other items
            faqItems.forEach(otherItem => {
                if (otherItem !== item) {
                    otherItem.querySelector('.faq-answer').classList.add('hidden');
                    otherItem.querySelector('.faq-arrow').classList.remove('rotate-180');
                    otherItem.classList.remove('bg-blue-50');
                }
            });
            
            // Toggle current item
            if (isOpen) {
                answer.classList.remove('hidden');
                arrow.classList.add('rotate-180');
                item.classList.add('bg-blue-50');
            } else {
                answer.classList.add('hidden');
                arrow.classList.remove('rotate-180');
                item.classList.remove('bg-blue-50');
            }
        });
    });
});