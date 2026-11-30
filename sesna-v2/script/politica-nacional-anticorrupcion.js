/**
 * Política Nacional Anticorrupción (page-politica-nacional-anticorrupcion.php):
 * Animación de entrada por IntersectionObserver para el diagrama del Ciclo PNA.
 */
(function () {
    'use strict';

    function initPnaCiclo() {
        var section = document.querySelector('.pna-ciclo-section');
        if (!section || !('IntersectionObserver' in window)) return;
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        section.classList.add('pna-ciclo-pre');
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    section.classList.add('pna-ciclo-visible');
                    io.unobserve(section);
                }
            });
        }, { threshold: 0.2 });
        io.observe(section);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initPnaCiclo);
    } else {
        initPnaCiclo();
    }
})();
