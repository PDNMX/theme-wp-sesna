/**
 * Diseño de la PNA (page-diseno-pna.php):
 * Selector de Ejes (rueda + tarjetas), selector de Etapas del Bloque 3,
 * mapa interactivo de México con sincronización de foros y acordeón de anexos.
 */
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    // -------------------------------------------------------------
    // 1. Selector de Ejes (Rueda Donut & Pestañas de Objetivos)
    // -------------------------------------------------------------
    var ejeButtons = Array.from(document.querySelectorAll('.pna-eje-btn, .pna-wheel-slice'));
    var ejeContents = Array.from(document.querySelectorAll('.pna-eje-content'));
    var activeEjeId = null;

    function deselectEje() {
        activeEjeId = null;
        ejeButtons.forEach(function (el) {
            el.classList.remove('active', 'pna-eje-inactive');
            el.setAttribute('aria-pressed', 'false');
        });
        ejeContents.forEach(function (content) {
            content.classList.remove('active');
            content.classList.add('muestra--ninguno');
        });
    }

    function selectEje(ejeId) {
        if (activeEjeId === ejeId) {
            deselectEje();
            return;
        }
        activeEjeId = ejeId;

        ejeButtons.forEach(function (el) {
            var isActive = el.getAttribute('data-eje') === ejeId;
            el.classList.toggle('active', isActive);
            el.classList.toggle('pna-eje-inactive', !isActive);
            el.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        });

        ejeContents.forEach(function (content) {
            var isMatch = content.id === 'content-eje-' + ejeId;
            content.classList.toggle('muestra--ninguno', !isMatch);
            content.classList.toggle('active', isMatch);
        });
    }

    ejeButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var ejeId = this.getAttribute('data-eje');
            if (ejeId) selectEje(ejeId);
        });
        btn.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                var ejeId = this.getAttribute('data-eje');
                if (ejeId) selectEje(ejeId);
            }
        });
    });

    // Estado inicial: Eje 1 activo por defecto, el resto atenuado
    var initialActive = document.querySelector('.pna-eje-btn.active, .pna-wheel-slice.active');
    if (initialActive) selectEje(initialActive.getAttribute('data-eje'));

    // -------------------------------------------------------------
    // 1.5 Selector de Etapas del Bloque 3 (Interacción 1 sola etapa a la vez)
    // -------------------------------------------------------------
    var stageBtns = Array.from(document.querySelectorAll('.pna-stage-btn'));
    var stageCards = Array.from(document.querySelectorAll('[data-stage-card]'));
    var activeStageId = null;

    function deselectStage() {
        activeStageId = null;
        stageBtns.forEach(function (b) {
            b.classList.remove('active');
            b.setAttribute('aria-pressed', 'false');
        });
        stageCards.forEach(function (card) {
            card.classList.add('muestra--ninguno');
        });
    }

    function selectStage(stageId) {
        if (activeStageId === stageId) {
            deselectStage();
            return;
        }
        activeStageId = stageId;

        stageBtns.forEach(function (b) {
            var isMatch = b.getAttribute('data-stage') === stageId;
            b.classList.toggle('active', isMatch);
            b.setAttribute('aria-pressed', isMatch ? 'true' : 'false');
        });

        stageCards.forEach(function (card) {
            card.classList.toggle('muestra--ninguno', card.getAttribute('data-stage-card') !== stageId);
        });
    }

    stageBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var stageId = this.getAttribute('data-stage');
            if (stageId) selectStage(stageId);
        });
        btn.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                var stageId = this.getAttribute('data-stage');
                if (stageId) selectStage(stageId);
            }
        });
    });

    // Estado inicial: Etapa 1 activa por defecto (coincide con el marcado HTML)
    var initialStage = document.querySelector('.pna-stage-btn.active');
    if (initialStage) activeStageId = initialStage.getAttribute('data-stage');

    // -------------------------------------------------------------
    // 2. Mapa Interactivo de México (Hover/Clic/Teclado & Sincronización)
    // -------------------------------------------------------------
    var forumsData = {
        '1': { city: 'Guadalajara, Jalisco', date: '23 Oct 2018', forum: 'Foro Regional 1', url: '#' },
        '2': { city: 'Zacatecas, Zacatecas', date: '25 Oct 2018', forum: 'Foro Regional 2', url: '#' },
        '3': { city: 'Saltillo, Coahuila', date: '30 Oct 2018', forum: 'Foro Regional 3', url: '#' },
        '4': { city: 'Oaxaca, Oaxaca', date: '8 Nov 2018', forum: 'Foro Regional 4', url: '#' },
        '5': { city: 'Querétaro, Querétaro', date: '12 Nov 2018', forum: 'Foro Regional 5', url: '#' },
        '6': { city: 'Hermosillo, Sonora', date: '20 Nov 2018', forum: 'Foro Regional 6', url: '#' },
        '7': { city: 'Cancún, Quintana Roo', date: '22 Nov 2018', forum: 'Foro Regional 7', url: '#' },
        '8': { city: 'Ciudad de México, CDMX', date: '29 Nov 2018', forum: 'Foro Regional 8', url: '#' }
    };

    var mapPins = Array.from(document.querySelectorAll('.sede-pin, .estado-mapa'));
    var foroItems = Array.from(document.querySelectorAll('.pna-foro-item'));
    var tooltip = document.getElementById('mapTooltip');
    var tooltipCity = document.getElementById('tooltipCity');
    var tooltipDate = document.getElementById('tooltipDate');
    var tooltipForum = document.getElementById('tooltipForum');
    var tooltipLink = tooltip ? tooltip.querySelector('a') : null;

    function highlightSede(sedeId, showTip, event) {
        document.querySelectorAll('.sede-pin circle:nth-child(2)').forEach(function (c) {
            c.setAttribute('fill', '#D97706');
            c.setAttribute('r', '9');
        });
        document.querySelectorAll('.estado-mapa').forEach(function (e) {
            e.setAttribute('fill', '#E5E7EB');
        });
        foroItems.forEach(function (item) {
            item.classList.remove('pna-foro-item--active');
        });

        var targetPin = document.querySelector('.sede-pin[data-sede="' + sedeId + '"] circle:nth-child(2)');
        var targetState = document.querySelector('.estado-mapa[data-sede="' + sedeId + '"]');
        if (targetPin) {
            targetPin.setAttribute('fill', '#691C32');
            targetPin.setAttribute('r', '12');
        }
        if (targetState) {
            targetState.setAttribute('fill', '#FCD34D');
        }

        var targetItem = document.querySelector('.pna-foro-item[data-sede="' + sedeId + '"]');
        if (targetItem) {
            targetItem.classList.add('pna-foro-item--active');
            if (showTip) {
                targetItem.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }

        if (showTip && tooltip && forumsData[sedeId]) {
            var data = forumsData[sedeId];
            if (tooltipCity) tooltipCity.textContent = data.city;
            if (tooltipDate) tooltipDate.textContent = data.date;
            if (tooltipForum) tooltipForum.textContent = data.forum;
            if (tooltipLink) tooltipLink.href = data.url;

            tooltip.classList.remove('muestra--ninguno');

            var wrapper = document.querySelector('.svg-map-wrapper');
            if (wrapper) {
                var rect = wrapper.getBoundingClientRect();
                var x = 100;
                var y = 100;
                if (event && event.clientX) {
                    x = event.clientX - rect.left - 110;
                    y = event.clientY - rect.top - 140;
                } else if (targetPin) {
                    var pinRect = targetPin.getBoundingClientRect();
                    x = pinRect.left - rect.left - 90;
                    y = pinRect.top - rect.top - 130;
                }
                if (x < 10) x = 10;
                if (y < 10) y = 10;
                tooltip.style.left = x + 'px';
                tooltip.style.top = y + 'px';
            }
        }
    }

    function hideTooltip() {
        if (tooltip) tooltip.classList.add('muestra--ninguno');
        document.querySelectorAll('.sede-pin circle:nth-child(2)').forEach(function (c) {
            c.setAttribute('fill', '#D97706');
            c.setAttribute('r', '9');
        });
        document.querySelectorAll('.estado-mapa').forEach(function (e) {
            e.setAttribute('fill', '#E5E7EB');
        });
        foroItems.forEach(function (item) {
            item.classList.remove('pna-foro-item--active');
        });
    }

    mapPins.forEach(function (pin) {
        pin.addEventListener('mouseenter', function (e) {
            var sedeId = this.getAttribute('data-sede');
            if (sedeId) highlightSede(sedeId, true, e);
        });
        pin.addEventListener('click', function (e) {
            var sedeId = this.getAttribute('data-sede');
            if (sedeId) highlightSede(sedeId, true, e);
        });
        if (pin.classList.contains('sede-pin')) {
            pin.addEventListener('focus', function () {
                var sedeId = this.getAttribute('data-sede');
                if (sedeId) highlightSede(sedeId, true, null);
            });
            pin.addEventListener('blur', hideTooltip);
            pin.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    var sedeId = this.getAttribute('data-sede');
                    if (sedeId) highlightSede(sedeId, true, null);
                }
            });
        }
    });

    var mapWrapper = document.querySelector('.svg-map-wrapper');
    if (mapWrapper) {
        mapWrapper.addEventListener('mouseleave', hideTooltip);
    }

    foroItems.forEach(function (item) {
        item.addEventListener('mouseenter', function () {
            var sedeId = this.getAttribute('data-sede');
            if (sedeId) highlightSede(sedeId, false, null);
        });
        item.addEventListener('mouseleave', hideTooltip);
    });

    // -------------------------------------------------------------
    // 4. Auto-contraer acordeón de Anexos al abrir otro documento
    // -------------------------------------------------------------
    document.querySelectorAll('.pna-doc-card-compact:not(.pna-accordion-card)').forEach(function (card) {
        card.addEventListener('click', function () {
            document.querySelectorAll('details.pna-accordion-card[open]').forEach(function (openAccordion) {
                openAccordion.removeAttribute('open');
            });
        });
    });
});
