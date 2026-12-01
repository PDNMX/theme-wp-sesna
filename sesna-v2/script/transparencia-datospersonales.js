/**
 * Datos Personales: filtros, búsqueda insensible a acentos, contador y
 * carga progresiva por scroll (SND v1.0.0 Loading MD 48x48px) del listado de documentos.
 *
 * Extraído de template-transparencia-datospersonales.php (Etapa 3.3 del plan SND v1.0.0).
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

    var body = document.getElementById('documentos-list-container');
    var filterAnio = document.getElementById('filter-anio');
    var filterTipo = document.getElementById('filter-tipo');
    var searchDp = document.getElementById('search-dp');
    var formSearchDp = document.getElementById('form-search-dp');
    var searchDpBox = searchDp ? searchDp.closest('.tx-comite-search-box') : null;
    var cards = Array.from(document.querySelectorAll('.tx-sesion-card'));
    var countStatus = document.getElementById('documentos-count-status');
    var emptyState = document.getElementById('documentos-empty-state');
    var btnReset = document.getElementById('documentos-btn-reset');
    var loaderSentinel = document.getElementById('documentos-load-more-container');

    cards.forEach(function (card) {
        var rawSearch = card.getAttribute('data-titulo') || '';
        card.dataset.normalizedSearch = normalizeSearchText(rawSearch);
    });

    var visibleLimit = getViewportBatchConfig().initial;
    var isLoadingBatch = false;
    var loadTimer = null;

    function matchesCard(card, anioSel, tipoSel, terminoNorm) {
        var cardAnio = card.getAttribute('data-anio') || '';
        var cardTipo = card.getAttribute('data-tipo') || '';
        var cardSearch = card.dataset.normalizedSearch || '';

        var matchAnio = (anioSel === 'Todos') || (cardAnio === anioSel);
        var matchTipo = (tipoSel === 'Todos') || (cardTipo === tipoSel);
        var matchSearch = !terminoNorm || (cardSearch.indexOf(terminoNorm) !== -1);

        return matchAnio && matchTipo && matchSearch;
    }

    function getMatchingCards() {
        var anioSel = filterAnio ? filterAnio.value : 'Todos';
        var tipoSel = filterTipo ? filterTipo.value : 'Todos';
        var terminoNorm = searchDp ? normalizeSearchText(searchDp.value) : '';
        return cards.filter(function (card) {
            return matchesCard(card, anioSel, tipoSel, terminoNorm);
        });
    }

    function render() {
        var anioSel = filterAnio ? filterAnio.value : 'Todos';
        var tipoSel = filterTipo ? filterTipo.value : 'Todos';
        var terminoNorm = searchDp ? normalizeSearchText(searchDp.value) : '';
        var hasActiveFilter = (anioSel !== 'Todos') || (tipoSel !== 'Todos') || (terminoNorm.length > 0);

        if (searchDpBox) {
            searchDpBox.classList.toggle('is-filled', terminoNorm.length > 0);
        }

        if (btnReset) {
            btnReset.classList.toggle('muestra--ninguno', !hasActiveFilter);
        }

        var matchingCards = cards.filter(function (card) {
            return matchesCard(card, anioSel, tipoSel, terminoNorm);
        });

        var limit = hasActiveFilter ? matchingCards.length : visibleLimit;
        var shownCount = 0;

        cards.forEach(function (card) {
            var match = matchesCard(card, anioSel, tipoSel, terminoNorm);
            var show = match && (shownCount < limit);
            card.classList.toggle('muestra--ninguno', !show);
            if (show) shownCount++;
        });

        if (countStatus) {
            var total = matchingCards.length;
            countStatus.textContent = total === 0
                ? '0 documentos encontrados'
                : 'Mostrando ' + shownCount + ' de ' + total + ' ' + (total === 1 ? 'documento' : 'documentos');
        }

        if (body) {
            body.classList.toggle('muestra--ninguno', matchingCards.length === 0);
        }

        if (emptyState) {
            emptyState.classList.toggle('muestra--ninguno', matchingCards.length > 0);
        }

        if (loaderSentinel) {
            var hasMore = !hasActiveFilter && (matchingCards.length > shownCount);
            loaderSentinel.classList.toggle('muestra--ninguno', !hasMore);
            loaderSentinel.setAttribute('aria-busy', hasMore && isLoadingBatch ? 'true' : 'false');
        }
    }

    function loadNextBatch() {
        if (isLoadingBatch) return;

        var anioSel = filterAnio ? filterAnio.value : 'Todos';
        var tipoSel = filterTipo ? filterTipo.value : 'Todos';
        var terminoNorm = searchDp ? normalizeSearchText(searchDp.value) : '';
        var hasActiveFilter = (anioSel !== 'Todos') || (tipoSel !== 'Todos') || (terminoNorm.length > 0);
        if (hasActiveFilter) return;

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
        if (!loaderSentinel || isLoadingBatch) return;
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
    if (searchDp) {
        searchDp.addEventListener('input', resetAndRender);
        searchDp.addEventListener('search', resetAndRender);
    }
    if (formSearchDp) {
        formSearchDp.addEventListener('submit', function (e) {
            e.preventDefault();
            render();
        });
    }
    if (btnReset) {
        btnReset.addEventListener('click', function () {
            if (filterAnio) filterAnio.value = 'Todos';
            if (filterTipo) filterTipo.value = 'Todos';
            if (searchDp) searchDp.value = '';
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
});
