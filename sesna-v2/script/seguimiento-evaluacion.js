/**
 * Seguimiento y Evaluación de la PNA (page-seguimiento-evaluacion.php):
 * - Acordeón de Criterios Fundamentales del SiSE
 * - Tabs interactivas de los 4 niveles de la Teoría de Cambio
 * - Homologación de alturas en tarjetas de Indicadores asociados al SiSE
 */
document.addEventListener('DOMContentLoaded', function () {
    // ── Acordeón de Criterios SiSE ──
    var accordion = document.getElementById('siseCriteriaAccordion');
    if (accordion) {
        var items = accordion.querySelectorAll('.sise-accordion-item');
        items.forEach(function (item) {
            var header = item.querySelector('.sise-accordion-header');
            if (!header) return;

            header.addEventListener('click', function () {
                var isOpen = item.classList.contains('is-open');

                items.forEach(function (otherItem) {
                    otherItem.classList.remove('is-open');
                    var btn = otherItem.querySelector('.sise-accordion-header');
                    var chevron = otherItem.querySelector('.fin-acc-chevron');
                    if (btn) btn.setAttribute('aria-expanded', 'false');
                    if (chevron) chevron.classList.remove('is-open');
                });

                if (!isOpen) {
                    item.classList.add('is-open');
                    header.setAttribute('aria-expanded', 'true');
                    var chevron = header.querySelector('.fin-acc-chevron');
                    if (chevron) chevron.classList.add('is-open');
                }
            });
        });
    }

    // ── Interacción Teoría de Cambio (Tabs / Cards Selectoras) ──
    var teoriaCards = Array.prototype.slice.call(document.querySelectorAll('.teoria-card'));
    var teoriaPanes = document.querySelectorAll('.teoria-detail-pane');
    var teoriaContainer = document.getElementById('teoriaDetailContainer');

    function selectTeoriaLevel(level, focusTab) {
        teoriaCards.forEach(function (card) {
            var cardLevel = card.getAttribute('data-level');
            var isActive = cardLevel === String(level);
            card.classList.toggle('is-active', isActive);
            card.setAttribute('aria-selected', isActive ? 'true' : 'false');
            card.setAttribute('tabindex', isActive ? '0' : '-1');
            if (isActive && focusTab) {
                card.focus();
            }
        });

        teoriaPanes.forEach(function (pane) {
            var paneId = pane.getAttribute('id');
            var isTarget = paneId === 'teoria-pane-' + level;
            pane.classList.toggle('is-active', isTarget);
        });

        if (window.innerWidth < 1024 && teoriaContainer) {
            teoriaContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    }

    teoriaCards.forEach(function (card, idx) {
        card.addEventListener('click', function () {
            selectTeoriaLevel(this.getAttribute('data-level'), false);
        });

        card.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                selectTeoriaLevel(this.getAttribute('data-level'), false);
            } else if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
                e.preventDefault();
                var next = teoriaCards[(idx + 1) % teoriaCards.length];
                selectTeoriaLevel(next.getAttribute('data-level'), true);
            } else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
                e.preventDefault();
                var prev = teoriaCards[(idx - 1 + teoriaCards.length) % teoriaCards.length];
                selectTeoriaLevel(prev.getAttribute('data-level'), true);
            }
        });
    });

    // ── Homologación de altura de statboxes, títulos y botones ──
    function equalizeGroup(selector) {
        var nodes = document.querySelectorAll(selector);
        if (!nodes.length) return;
        nodes.forEach(function (el) { el.style.minHeight = ''; });
        if (window.innerWidth < 640) return;
        var maxH = 0;
        nodes.forEach(function (el) {
            if (el.offsetHeight > maxH) maxH = el.offsetHeight;
        });
        if (maxH > 0) {
            nodes.forEach(function (el) { el.style.minHeight = maxH + 'px'; });
        }
    }

    function equalizeSiseElements() {
        equalizeGroup('.sise-indicador-statbox');
        equalizeGroup('.sise-indicador-title');
        equalizeGroup('.sise-indicador-card .boton__primario');
        equalizeGroup('#otras-herramientas .sesna-card__title');
    }

    equalizeSiseElements();
    window.addEventListener('load', equalizeSiseElements);
    window.addEventListener('resize', equalizeSiseElements);
    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(equalizeSiseElements);
    }
});
