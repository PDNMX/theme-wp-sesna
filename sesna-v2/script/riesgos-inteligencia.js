/**
 * Navegación del dashboard de Riesgos e Inteligencia Anticorrupción
 * (cards selectoras, hash de URL, paneles dinámicos y filtro de píldoras por subsección).
 *
 * Extraído de page-riesgos-inteligencia.php (Etapa 3.3 del plan SND v1.0.0).
 * Se carga con defer desde inc/enqueue.php.
 */
(function () {
    'use strict';

    function initRiesgosDashboard() {
        var triggers = Array.from(document.querySelectorAll('#ri-cards-grid .sna-tab-trigger'));
        var sections = Array.from(document.querySelectorAll('#dinamic-content-wrapper .dinamic-section'));
        var wrapper  = document.getElementById('dinamic-content-wrapper');

        var hashMap = {
            'contrataciones': 'sec-contrataciones',
            'sec-contrataciones': 'sec-contrataciones',
            'conflicto': 'sec-conflicto',
            'conflicto-de-interes': 'sec-conflicto',
            'sec-conflicto': 'sec-conflicto',
            'verificacion': 'sec-verificacion',
            'verificacion-patrimonial': 'sec-verificacion',
            'sec-verificacion': 'sec-verificacion',
            'deporte': 'sec-deporte',
            'sec-deporte': 'sec-deporte'
        };

        var canonicalHashes = {
            'sec-contrataciones': 'contrataciones',
            'sec-conflicto': 'conflicto',
            'sec-verificacion': 'verificacion',
            'sec-deporte': 'deporte'
        };

        function switchSection(targetSecId, shouldScroll, updateHash, scrollBehavior) {
            var targetSec = document.getElementById(targetSecId);
            if (!targetSec || !wrapper) return;

            // Mostrar wrapper principal
            wrapper.classList.remove('muestra--ninguno');

            // Actualizar visibilidad de paneles
            sections.forEach(function (sec) {
                if (sec.id === targetSecId) {
                    sec.classList.remove('muestra--ninguno');
                } else {
                    sec.classList.add('muestra--ninguno');
                }
            });

            // Actualizar estado activo en las cards selectoras
            triggers.forEach(function (t) {
                var isMatch = (t.getAttribute('data-target') === '#' + targetSecId);
                t.classList.toggle('active', isMatch);
                t.setAttribute('aria-selected', isMatch ? 'true' : 'false');
            });

            // Actualizar URL hash de forma limpia
            var canonicalHash = canonicalHashes[targetSecId];
            if (updateHash !== false && canonicalHash) {
                if (window.history && window.history.replaceState) {
                    window.history.replaceState(null, '', '#' + canonicalHash);
                } else {
                    window.location.hash = canonicalHash;
                }
            }

            // Scroll hacia el contenido: suave al hacer clic, inmediato al recargar con hash
            if (shouldScroll) {
                wrapper.scrollIntoView({ behavior: scrollBehavior || 'smooth', block: 'start' });
            }
        }

        triggers.forEach(function (trigger) {
            trigger.addEventListener('click', function (e) {
                e.preventDefault();
                var targetId = (this.getAttribute('data-target') || '').replace('#', '');
                switchSection(targetId, true, true, 'smooth');
            });
        });

        // Cargar sección si viene un hash en la URL
        function resolveFromHash(shouldScroll, scrollBehavior) {
            var rawHash = window.location.hash ? window.location.hash.replace('#', '').toLowerCase() : '';
            var targetSecId = hashMap[rawHash];
            if (targetSecId) {
                switchSection(targetSecId, shouldScroll, false, scrollBehavior);
            }
        }

        window.addEventListener('hashchange', function () {
            resolveFromHash(false);
        });

        resolveFromHash(true, 'auto');

        // Filtro por subsección (Píldoras SND v1.0.0) de "Recursos metodológicos"
        var filtros = document.getElementById('vp-metodologicos-filtros');
        var lista   = document.getElementById('vp-metodologicos-lista');
        if (filtros && lista) {
            var chips = Array.from(filtros.querySelectorAll('.cp-subsec-chip'));
            var items = Array.from(lista.querySelectorAll('[data-subseccion]'));

            var aplicarFiltro = function (filtro) {
                items.forEach(function (item) {
                    var coincide = !filtro || item.getAttribute('data-subseccion') === filtro;
                    item.classList.toggle('muestra--ninguno', !coincide);
                });
            };

            chips.forEach(function (chip) {
                chip.addEventListener('click', function () {
                    var yaActivo = this.classList.contains('is-active');
                    chips.forEach(function (c) {
                        c.classList.remove('is-active');
                        c.setAttribute('aria-pressed', 'false');
                    });

                    // Clic sobre la píldora ya activa = quitar filtro (mostrar todos)
                    var filtro = yaActivo ? '' : this.getAttribute('data-filter');
                    if (!yaActivo) {
                        this.classList.add('is-active');
                        this.setAttribute('aria-pressed', 'true');
                    }

                    // Sincronizar aria-pressed después del listener delegado de snd.js en document
                    setTimeout(function () {
                        chips.forEach(function (c) {
                            c.setAttribute('aria-pressed', c.classList.contains('is-active') ? 'true' : 'false');
                        });
                    }, 0);

                    aplicarFiltro(filtro);
                });
            });

            // Estado inicial: el primer chip viene marcado "is-active" desde PHP
            var chipActivoInicial = filtros.querySelector('.cp-subsec-chip.is-active');
            if (chipActivoInicial) {
                aplicarFiltro(chipActivoInicial.getAttribute('data-filter'));
            }
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initRiesgosDashboard);
    } else {
        initRiesgosDashboard();
    }
})();
