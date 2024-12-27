document.addEventListener('DOMContentLoaded', function() {
    const faqItems = document.querySelectorAll('.faq-item');

    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        question.addEventListener('click', () => {
            const isActive = item.classList.contains('active');

            // Ferme toutes les réponses
            faqItems.forEach(faqItem => {
                faqItem.classList.remove('active');
            });

            // Ouvre la réponse cliquée si elle n'était pas déjà ouverte
            if (!isActive) {
                item.classList.add('active');
            }
        });
    });
});
