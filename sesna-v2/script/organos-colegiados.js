/**
 * Órganos Colegiados: pestañas horizontales + drawer móvil, panel desplegable de anexos,
 * filtros con búsqueda insensible a acentos y carga progresiva por scroll (SND v1.0.0).
 */
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    function normalizeSearchText(str) {
        if (!str) return '';
        var lower = String(str).toLowerCase().trim();
        return typeof lower.normalize === 'function'
            ? lower.normalize('NFD').replace(/[\u0300-\u036f]/g, '')
            : lower;
    }

    function getViewportBatchConfig() {
        var vw = window.innerWidth || document.documentElement.clientWidth || 1024;
        var vh = window.innerHeight || document.documentElement.clientHeight || 768;

        var estimatedCardHeight = vw < 640 ? 220 : 140;
        var cardsInViewport = Math.max(4, Math.ceil(vh / estimatedCardHeight));

        if (vw < 640) {
            return {
                initial: Math.min(5, cardsInViewport),
                step: 4
            };
        }
        if (vw < 1024) {
            return {
                initial: Math.max(5, Math.min(7, cardsInViewport)),
                step: 5
            };
        }
        return {
            initial: Math.max(6, Math.min(8, cardsInViewport + 1)),
            step: 6
        };
    }

    // Delegación para el botón "Anexos (N)" dentro de cada tarjeta de sesión
    document.addEventListener('click', function (e) {
        var toggle = e.target.closest('.tx-oc-anexos-toggle');
        if (!toggle) return;

        var panelId = toggle.getAttribute('aria-controls');
        if (!panelId) return;

        var panel = document.getElementById(panelId);
        if (!panel) return;

        panel.classList.toggle('muestra--ninguno');
        toggle.setAttribute('aria-expanded', panel.classList.contains('muestra--ninguno') ? 'false' : 'true');
    });

    var activePanels = [];

    function initSesionSeccion(sufijo) {
        var filterAnio = document.getElementById('filter-anio-' + sufijo);
        var filterTipo = document.getElementById('filter-tipo-' + sufijo);
        var searchInput = document.getElementById('search-sesion-' + sufijo);
        var searchForm = document.getElementById('form-search-' + sufijo);
        var searchBox = searchInput ? searchInput.closest('.tx-comite-search-box') : null;
        var countStatus = document.getElementById('sesiones-count-' + sufijo);
        var resetBtn = document.getElementById('sesiones-reset-' + sufijo);
        var emptyMsg = document.getElementById('sesiones-empty-' + sufijo);
        var lista = document.getElementById('sesiones-list-' + sufijo);
        var loaderSentinel = document.getElementById('sesiones-vermas-wrap-' + sufijo);

        if (!lista) return;

        var cards = Array.prototype.slice.call(lista.querySelectorAll('.tx-sesion-card'));
        cards.forEach(function (card) {
            var rawSearch = card.getAttribute('data-titulo') || card.textContent || '';
            card.dataset.normalizedSearch = normalizeSearchText(rawSearch);
        });

        var visibleLimit = getViewportBatchConfig().initial;
        var isLoadingBatch = false;
        var loadTimer = null;

        function isPanelVisible() {
            return lista.offsetParent !== null || (loaderSentinel && loaderSentinel.offsetParent !== null);
        }

        function matchesCard(card, anio, tipo, terminoNorm) {
            var matchAnio = (anio === 'Todos') || (card.getAttribute('data-anio') === anio);
            var matchTipo = (tipo === 'Todas') || (card.getAttribute('data-tipo') === tipo);
            var cardSearch = card.dataset.normalizedSearch || '';
            var matchSearch = !terminoNorm || (cardSearch.indexOf(terminoNorm) !== -1);
            return matchAnio && matchTipo && matchSearch;
        }

        function getMatchingCards() {
            var anio = filterAnio ? filterAnio.value : 'Todos';
            var tipo = filterTipo ? filterTipo.value : 'Todas';
            var terminoNorm = searchInput ? normalizeSearchText(searchInput.value) : '';
            return cards.filter(function (card) {
                return matchesCard(card, anio, tipo, terminoNorm);
            });
        }

        function render() {
            var anio = filterAnio ? filterAnio.value : 'Todos';
            var tipo = filterTipo ? filterTipo.value : 'Todas';
            var terminoNorm = searchInput ? normalizeSearchText(searchInput.value) : '';
            var hasActiveFilters = (anio !== 'Todos') || (tipo !== 'Todas') || (terminoNorm.length > 0);

            if (searchBox) {
                searchBox.classList.toggle('is-filled', terminoNorm.length > 0);
            }

            if (resetBtn) {
                resetBtn.classList.toggle('muestra--ninguno', !hasActiveFilters);
            }

            var coincidencias = cards.filter(function (card) {
                return matchesCard(card, anio, tipo, terminoNorm);
            });

            var limite = hasActiveFilters ? coincidencias.length : visibleLimit;
            var visibles = 0;

            cards.forEach(function (card) {
                var coincide = matchesCard(card, anio, tipo, terminoNorm);
                var mostrar = coincide && (visibles < limite);
                card.classList.toggle('muestra--ninguno', !mostrar);
                if (mostrar) visibles++;
            });

            if (countStatus) {
                var total = coincidencias.length;
                var noun = total === 1 ? 'sesión' : 'sesiones';
                countStatus.textContent = total === 0
                    ? '0 sesiones encontradas'
                    : 'Mostrando ' + visibles + ' de ' + total + ' ' + noun;
            }

            lista.classList.toggle('muestra--ninguno', coincidencias.length === 0);

            if (emptyMsg) {
                emptyMsg.classList.toggle('muestra--ninguno', coincidencias.length !== 0);
            }

            if (loaderSentinel) {
                var hayMas = !hasActiveFilters && (coincidencias.length > visibles);
                loaderSentinel.classList.toggle('muestra--ninguno', !hayMas);
                loaderSentinel.setAttribute('aria-busy', hayMas && isLoadingBatch ? 'true' : 'false');
            }
        }

        function loadNextBatch() {
            if (isLoadingBatch || !isPanelVisible()) return;

            var anio = filterAnio ? filterAnio.value : 'Todos';
            var tipo = filterTipo ? filterTipo.value : 'Todas';
            var terminoNorm = searchInput ? normalizeSearchText(searchInput.value) : '';
            var hasActiveFilters = (anio !== 'Todos') || (tipo !== 'Todas') || (terminoNorm.length > 0);
            if (hasActiveFilters) return;

            var coincidencias = getMatchingCards();
            if (visibleLimit >= coincidencias.length) return;

            isLoadingBatch = true;
            if (loaderSentinel) {
                loaderSentinel.setAttribute('aria-busy', 'true');
            }

            clearTimeout(loadTimer);
            loadTimer = setTimeout(function () {
                var step = getViewportBatchConfig().step;
                visibleLimit = Math.min(coincidencias.length, visibleLimit + step);
                isLoadingBatch = false;
                render();
                checkSentinelInView();
            }, 260);
        }

        function checkSentinelInView() {
            if (!loaderSentinel || isLoadingBatch || !isPanelVisible()) return;
            if (loaderSentinel.classList.contains('muestra--ninguno')) return;

            var rect = loaderSentinel.getBoundingClientRect();
            var vh = window.innerHeight || document.documentElement.clientHeight || 768;
            if (rect.top <= vh + 140) {
                loadNextBatch();
            }
        }

        function resetAndRender() {
            clearTimeout(loadTimer);
            isLoadingBatch = false;
            visibleLimit = getViewportBatchConfig().initial;
            render();
            checkSentinelInView();
        }

        if (filterAnio) filterAnio.addEventListener('change', resetAndRender);
        if (filterTipo) filterTipo.addEventListener('change', resetAndRender);
        if (searchInput) {
            searchInput.addEventListener('input', resetAndRender);
            searchInput.addEventListener('search', resetAndRender);
        }
        if (searchForm) {
            searchForm.addEventListener('submit', function (e) {
                e.preventDefault();
                render();
            });
        }
        if (resetBtn) {
            resetBtn.addEventListener('click', function () {
                if (filterAnio) filterAnio.value = 'Todos';
                if (filterTipo) filterTipo.value = 'Todas';
                if (searchInput) searchInput.value = '';
                resetAndRender();
            });
        }

        if (loaderSentinel && 'IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        loadNextBatch();
                    }
                });
            }, {
                root: null,
                rootMargin: '0px 0px 140px 0px',
                threshold: 0.05
            });
            observer.observe(loaderSentinel);
        }

        window.addEventListener('scroll', checkSentinelInView, { passive: true });
        window.addEventListener('resize', function () {
            var minInitial = getViewportBatchConfig().initial;
            if (visibleLimit < minInitial) {
                visibleLimit = minInitial;
                render();
            }
            checkSentinelInView();
        }, { passive: true });

        render();
        checkSentinelInView();

        activePanels.push({
            refreshOnTabShow: function () {
                var minInitial = getViewportBatchConfig().initial;
                if (visibleLimit < minInitial) {
                    visibleLimit = minInitial;
                }
                render();
                checkSentinelInView();
            }
        });
    }

    ['comite', 'comision', 'organo'].forEach(initSesionSeccion);

    // Lógica de Tabs horizontales SND + Drawer móvil — Órganos Colegiados
    var tabLinks = Array.from(document.querySelectorAll('.js-tab-link'));
    var rovingTabLinks = Array.from(document.querySelectorAll('[role="tab"].js-tab-link'));
    var sections = {
        'comite': document.getElementById('sec-comite'),
        'comision': document.getElementById('sec-comision'),
        'organo': document.getElementById('sec-organo'),
        'recomendaciones': document.getElementById('sec-recomendaciones'),
        'exhortos': document.getElementById('sec-exhortos')
    };
    var activeLabelEl = document.getElementById('ocnActiveTabLabel');

    function activateTab(tab) {
        var target = tab.getAttribute('data-target');
        if (!target) return;

        tabLinks.forEach(function (l) {
            var isMatch = (l.getAttribute('data-target') === target);
            l.classList.toggle('active', isMatch);
            l.setAttribute('aria-selected', isMatch ? 'true' : 'false');
        });
        rovingTabLinks.forEach(function (l) {
            var isMatch = (l.getAttribute('data-target') === target);
            l.setAttribute('tabindex', isMatch ? '0' : '-1');
        });

        Object.keys(sections).forEach(function (key) {
            if (sections[key]) {
                sections[key].classList.toggle('muestra--ninguno', key !== target);
            }
        });

        if (activeLabelEl) {
            activeLabelEl.textContent = (tab.querySelector('span') || tab).textContent.trim();
        }

        activePanels.forEach(function (panel) {
            panel.refreshOnTabShow();
        });

        var tabsNav = document.querySelector('.tx-comite-tabs-container, .ocn-tabs-nav');
        if (tabsNav && window.innerWidth < 1024) {
            window.scrollTo({ top: tabsNav.offsetTop - 80, behavior: 'smooth' });
        }
    }

    tabLinks.forEach(function (link) {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            activateTab(this);
            this.focus();

            if (this.closest('#ocnDrawer') && typeof window.ocnCloseDrawer === 'function') {
                window.ocnCloseDrawer();
            }
        });

        if (link.getAttribute('role') === 'tab') {
            link.addEventListener('keydown', function (e) {
                var idx = rovingTabLinks.indexOf(this);
                if (e.key === 'ArrowRight') {
                    e.preventDefault();
                    var next = rovingTabLinks[(idx + 1) % rovingTabLinks.length];
                    activateTab(next);
                    next.focus();
                } else if (e.key === 'ArrowLeft') {
                    e.preventDefault();
                    var prev = rovingTabLinks[(idx - 1 + rovingTabLinks.length) % rovingTabLinks.length];
                    activateTab(prev);
                    prev.focus();
                } else if (e.key === 'Home') {
                    e.preventDefault();
                    activateTab(rovingTabLinks[0]);
                    rovingTabLinks[0].focus();
                } else if (e.key === 'End') {
                    e.preventDefault();
                    activateTab(rovingTabLinks[rovingTabLinks.length - 1]);
                    rovingTabLinks[rovingTabLinks.length - 1].focus();
                }
            });
        }
    });
});
