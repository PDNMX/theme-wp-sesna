/**
 * Comité de Transparencia: filtros, búsqueda insensible a acentos, contador y
 * carga progresiva por scroll (SND v1.0.0 Loading MD 48x48px) de sesiones y resoluciones.
 *
 * Extraído de template-transparencia-comite.php (Etapa 3.3 del plan SND v1.0.0).
 * Se carga con defer desde inc/enqueue.php.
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

        var estimatedCardHeight = vw < 640 ? 180 : 120;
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

    var activePanels = [];

    function setupComitePanel(config) {
        var body = document.getElementById(config.bodyId);
        if (!body) return;

        var cards = Array.from(body.querySelectorAll(config.cardSelector));
        var filterAnio = document.getElementById(config.filterAnioId);
        var filterTipo = document.getElementById(config.filterTipoId);
        var searchInput = document.getElementById(config.searchInputId);
        var searchForm = document.getElementById(config.searchFormId);
        var searchBox = searchInput ? searchInput.closest('.tx-comite-search-box') : null;
        var countStatus = document.getElementById(config.countId);
        var resetBtn = document.getElementById(config.resetBtnId);
        var emptyMsg = document.getElementById(config.emptyId);
        var loaderSentinel = document.getElementById(config.loaderId);

        cards.forEach(function (card) {
            var rawSearch = card.getAttribute('data-titulo') || '';
            card.dataset.normalizedSearch = normalizeSearchText(rawSearch);
        });

        var batchCfg = getViewportBatchConfig();
        var visibleLimit = batchCfg.initial;
        var isLoadingBatch = false;
        var loadTimer = null;

        function isPanelVisible() {
            return body.offsetParent !== null || (loaderSentinel && loaderSentinel.offsetParent !== null);
        }

        function matchesCard(card, anioSel, tipoSel, terminoNorm) {
            var cardAnio = card.getAttribute('data-anio') || '';
            var cardTipo = (card.getAttribute('data-tipo') || '').toLowerCase();
            var cardSearch = card.dataset.normalizedSearch || '';

            var matchAnio = (anioSel === 'Todos') || (cardAnio === anioSel);
            var matchTipo = (tipoSel === 'Todas') || (cardTipo === tipoSel.toLowerCase());
            var matchSearch = !terminoNorm || (cardSearch.indexOf(terminoNorm) !== -1);

            return matchAnio && matchTipo && matchSearch;
        }

        function getMatchingCards() {
            var anioSel = filterAnio ? filterAnio.value : 'Todos';
            var tipoSel = filterTipo ? filterTipo.value : 'Todas';
            var terminoNorm = searchInput ? normalizeSearchText(searchInput.value) : '';
            return cards.filter(function (card) {
                return matchesCard(card, anioSel, tipoSel, terminoNorm);
            });
        }

        function render() {
            var anioSel = filterAnio ? filterAnio.value : 'Todos';
            var tipoSel = filterTipo ? filterTipo.value : 'Todas';
            var terminoNorm = searchInput ? normalizeSearchText(searchInput.value) : '';
            var hasActiveFilters = (anioSel !== 'Todos') || (tipoSel !== 'Todas') || (terminoNorm.length > 0);

            if (searchBox) {
                searchBox.classList.toggle('is-filled', terminoNorm.length > 0);
            }

            if (resetBtn) {
                resetBtn.classList.toggle('muestra--ninguno', !hasActiveFilters);
            }

            var matchingCards = cards.filter(function (card) {
                return matchesCard(card, anioSel, tipoSel, terminoNorm);
            });

            var limit = hasActiveFilters ? matchingCards.length : visibleLimit;
            var shownCount = 0;

            cards.forEach(function (card) {
                var match = matchesCard(card, anioSel, tipoSel, terminoNorm);
                var show = match && (shownCount < limit);
                card.classList.toggle('muestra--ninguno', !show);
                if (show) shownCount++;
            });

            if (countStatus) {
                var total = matchingCards.length;
                if (total === 0) {
                    countStatus.textContent = '0 ' + config.nounPlural + ' ' + config.foundPlural;
                } else {
                    var noun = total === 1 ? config.nounSingular : config.nounPlural;
                    countStatus.textContent = 'Mostrando ' + shownCount + ' de ' + total + ' ' + noun;
                }
            }

            if (body) {
                body.classList.toggle('muestra--ninguno', matchingCards.length === 0);
            }

            if (emptyMsg) {
                emptyMsg.classList.toggle('muestra--ninguno', matchingCards.length !== 0);
            }

            if (loaderSentinel) {
                var hasMore = !hasActiveFilters && (matchingCards.length > shownCount);
                loaderSentinel.classList.toggle('muestra--ninguno', !hasMore);
                loaderSentinel.setAttribute('aria-busy', hasMore && isLoadingBatch ? 'true' : 'false');
            }
        }

        function loadNextBatch() {
            if (isLoadingBatch || !isPanelVisible()) return;

            var anioSel = filterAnio ? filterAnio.value : 'Todos';
            var tipoSel = filterTipo ? filterTipo.value : 'Todas';
            var terminoNorm = searchInput ? normalizeSearchText(searchInput.value) : '';
            var hasActiveFilters = (anioSel !== 'Todos') || (tipoSel !== 'Todas') || (terminoNorm.length > 0);
            if (hasActiveFilters) return;

            var matchingCards = getMatchingCards();
            if (visibleLimit >= matchingCards.length) return;

            isLoadingBatch = true;
            if (loaderSentinel) {
                loaderSentinel.setAttribute('aria-busy', 'true');
            }

            clearTimeout(loadTimer);
            loadTimer = setTimeout(function () {
                var step = getViewportBatchConfig().step;
                visibleLimit = Math.min(matchingCards.length, visibleLimit + step);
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

    setupComitePanel({
        bodyId: 'sesiones-list-container',
        cardSelector: '.tx-sesion-card',
        filterAnioId: 'filter-anio',
        filterTipoId: 'filter-tipo',
        searchInputId: 'search-sesion',
        searchFormId: 'form-search-sesion',
        countId: 'sesiones-count-status',
        resetBtnId: 'sesiones-btn-reset',
        emptyId: 'sesiones-empty-state',
        loaderId: 'sesiones-load-more-container',
        nounSingular: 'acta',
        nounPlural: 'actas',
        foundPlural: 'encontradas'
    });

    setupComitePanel({
        bodyId: 'resoluciones-list-container',
        cardSelector: '.tx-resolucion-card',
        filterAnioId: 'filter-anio-res',
        filterTipoId: 'filter-tipo-res',
        searchInputId: 'search-res',
        searchFormId: 'form-search-res',
        countId: 'resoluciones-count-status',
        resetBtnId: 'resoluciones-btn-reset',
        emptyId: 'resoluciones-empty-state',
        loaderId: 'resoluciones-load-more-container',
        nounSingular: 'resolución',
        nounPlural: 'resoluciones',
        foundPlural: 'encontradas'
    });

    // Controlador nativo de pestañas SND v1.0.0
    var comiteTabs = Array.from(document.querySelectorAll('#comiteTabs [role="tab"]'));
    function activateComiteTab(tab) {
        var targetId = tab.getAttribute('data-tab-target');
        if (!targetId) return;

        comiteTabs.forEach(function (t) {
            t.setAttribute('aria-selected', 'false');
        });
        tab.setAttribute('aria-selected', 'true');

        document.querySelectorAll('#comiteTabsContent [role="tabpanel"]').forEach(function (pane) {
            pane.classList.add('muestra--ninguno');
        });
        var targetPane = document.querySelector(targetId);
        if (targetPane) {
            targetPane.classList.remove('muestra--ninguno');
        }

        activePanels.forEach(function (panel) {
            panel.refreshOnTabShow();
        });
    }

    comiteTabs.forEach(function (tab, idx) {
        tab.addEventListener('click', function () {
            activateComiteTab(tab);
        });
        tab.addEventListener('keydown', function (e) {
            var nextIdx = null;
            if (e.key === 'ArrowRight') nextIdx = (idx + 1) % comiteTabs.length;
            else if (e.key === 'ArrowLeft') nextIdx = (idx - 1 + comiteTabs.length) % comiteTabs.length;
            if (nextIdx !== null) {
                e.preventDefault();
                comiteTabs[nextIdx].focus();
                activateComiteTab(comiteTabs[nextIdx]);
            }
        });
    });
});
