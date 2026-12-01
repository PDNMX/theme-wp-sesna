/**
 * derechos-humanos.js
 * Modal dinámica para Campañas de Sensibilización (CPT: dh_campania), Lightbox de galería y
 * filtros + carga progresiva por scroll para Sesiones del Comité de Igualdad de Género.
 */
(function () {
    'use strict';

    /* ── Helpers ────────────────────────────────────────────────── */

    function escHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;').replace(/"/g, '&quot;')
            .replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    /** Detecta YouTube/Vimeo y retorna URL embed. null si es video local. */
    function getEmbedUrl(url) {
        if (!url) return null;
        var yt = url.match(/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/);
        if (yt) return 'https://www.youtube.com/embed/' + yt[1] + '?enablejsapi=1';
        var vm = url.match(/vimeo\.com\/(\d+)/);
        if (vm) return 'https://player.vimeo.com/video/' + vm[1] + '?api=1';
        return null;
    }

    /** Verdadero solo si hay una URL de video utilizable (ignora vacíos y "#"). */
    function hasUsableVideo(videoUrl) {
        return !!videoUrl && videoUrl !== '#';
    }

    /** Construye el bloque de video (iframe o <video>) */
    function buildVideoBlock(videoUrl) {
        var embedUrl = getEmbedUrl(videoUrl);
        var html = '<div class="dh-modal-video-wrap">';
        if (embedUrl) {
            html += '<iframe id="dh-modal-iframe" src="' + escHtml(embedUrl) + '"' +
                ' title="Video campaña" frameborder="0"' +
                ' allow="autoplay; encrypted-media" allowfullscreen></iframe>';
        } else {
            html += '<video id="dh-modal-video" controls preload="metadata">' +
                '<source src="' + escHtml(videoUrl) + '" type="video/mp4">' +
                'Tu navegador no soporta la reproducción de este video.</video>';
        }
        html += '</div>';
        return html;
    }

    /** Construye el grid de evidencias (2 o 3 columnas según cantidad) */
    function buildGaleriaGrid(galeria) {
        if (!galeria || galeria.length === 0) return '';
        var cols = galeria.length <= 2 ? 'columna__6' : 'columna__4';
        var sizeMod = galeria.length <= 2 ? 'dh-galeria-item--2col' : 'dh-galeria-item--3col';
        var html = '<div class="reticulaGrid__12 mt--4">';
        for (var i = 0; i < galeria.length; i++) {
            html += '<div class="' + cols + '">' +
                '<div class="dh-galeria-item ' + sizeMod + '">' +
                '<img src="' + escHtml(galeria[i].url) + '" data-lb-full="' + escHtml(galeria[i].full) + '" class="dh-lb-img dh-lb-img--contain" alt="Evidencia ' + (i + 1) + '">' +
                '</div></div>';
        }
        html += '</div>';
        return html;
    }

    /* ── Constructor principal del modal body ───────────────────── */
    function buildModalContent(data) {
        var titulo     = data.titulo     || '';
        var icono      = data.icono      || 'snd-star';
        var color      = data.color      || '#9d2449';
        var contenido  = data.contenido  || '';
        var infografia = data.infografia || [];
        var galeria    = data.galeria    || [];
        var videoUrl   = data.video      || '';
        var banner     = data.banner     || '';

        var hasInfo  = infografia.length > 0;
        var hasVideo = hasUsableVideo(videoUrl);
        var hasGal   = galeria.length > 0;

        // CASO A: sin medios
        var soloTexto  = !hasInfo && !hasVideo && !hasGal;
        // CASO B: solo una imagen (infografia), sin video ni galería
        var soloImagen = hasInfo && !hasVideo && !hasGal;
        // CASO D: solo video sin imágenes
        var soloVideo  = hasVideo && !hasInfo && !hasGal;

        var textoHtml =
            '<div class="dh-modal-icon-row">' +
                '<i class="snd__icono ' + escHtml(icono) + ' icono--32" style="color:' + escHtml(color) + ';"></i>' +
            '</div>' +
            '<h3 class="sh0b mb--12 sna-programas-title" style="color:' + escHtml(color) + ';">' + escHtml(titulo) + '</h3>' +
            '<div class="dh-modal-divider" style="background-color:' + escHtml(color) + ';"></div>' +
            '<div class="b1r color--neutro700 dh-modal-contenido">' + contenido + '</div>';

        var leftHtml, rightHtml;

        if (soloTexto) {
            leftHtml  = '<div class="columna__12 muestra--flex flex-direction-column">' + textoHtml + '</div>';
            rightHtml = '';
        } else if (soloImagen) {
            leftHtml =
                '<div class="columna__12 columna__6--lg muestra--flex flex-direction-column">' + textoHtml + '</div>';
            rightHtml =
                '<div class="columna__12 columna__6--lg muestra--flex flex-direction-column">' +
                    '<div class="dh-modal-spacer"></div>' +
                    '<p class="dh-modal-label">Infografía</p>';
            for (var i = 0; i < infografia.length; i++) {
                rightHtml +=
                    '<div class="dh-modal-img-wrap">' +
                        '<img src="' + escHtml(infografia[i].url) + '" data-lb-full="' + escHtml(infografia[i].full) + '" alt="' + escHtml(titulo) + '"' +
                        ' class="dh-lb-img dh-lb-img--cover">' +
                    '</div>';
            }
            rightHtml += '</div>';
        } else if (soloVideo) {
            leftHtml =
                '<div class="columna__12 columna__6--lg muestra--flex flex-direction-column">' + textoHtml + '</div>';
            rightHtml =
                '<div class="columna__12 columna__6--lg muestra--flex flex-direction-column">' +
                    '<div class="dh-modal-spacer"></div>' +
                    buildVideoBlock(videoUrl) +
                '</div>';
        } else {
            var videoSection = '';
            if (hasVideo) {
                videoSection =
                    '<p class="dh-modal-label mt--16">Video</p>' +
                    buildVideoBlock(videoUrl);
            }
            leftHtml =
                '<div class="columna__12 columna__6--lg muestra--flex flex-direction-column">' +
                    textoHtml + videoSection +
                '</div>';

            var rightInner = '';
            if (hasInfo || hasGal) {
                rightInner += '<div class="dh-modal-spacer"></div>';
            }
            if (hasInfo) {
                rightInner += '<p class="dh-modal-label">Infografía</p>';
                for (var j = 0; j < infografia.length; j++) {
                    rightInner +=
                        '<div class="dh-modal-img-wrap dh-modal-img-wrap--compact">' +
                            '<img src="' + escHtml(infografia[j].url) + '" data-lb-full="' + escHtml(infografia[j].full) + '" alt="Infografía ' + escHtml(titulo) + '"' +
                            ' class="dh-lb-img dh-lb-img--contain">' +
                        '</div>';
                }
            }
            if (hasGal) {
                rightInner +=
                    '<p class="dh-modal-label mt--16 mb--0">Evidencias de la campaña</p>' +
                    buildGaleriaGrid(galeria);
            }
            rightHtml =
                '<div class="columna__12 columna__6--lg muestra--flex flex-direction-column">' + rightInner + '</div>';
        }

        var bannerHtml = '';
        if (banner && banner.trim().length > 0) {
            bannerHtml =
                '<div class="dh-modal-banner">' +
                    '<svg class="snd__icono snd-favorite flex-shrink-0 icono--24" data-snd-procesado="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true"' +
                    '   style="color:' + escHtml(color) + ';"><path d="M22.45,6a5.47,5.47,0,0,1,3.91,1.64,5.7,5.7,0,0,1,0,8L16,26.13,5.64,15.64a5.7,5.7,0,0,1,0-8,5.48,5.48,0,0,1,7.82,0L16,10.24l2.53-2.58A5.44,5.44,0,0,1,22.45,6m0-2a7.47,7.47,0,0,0-5.34,2.24L16,7.36,14.89,6.24a7.49,7.49,0,0,0-10.68,0,7.72,7.72,0,0,0,0,10.82L16,29,27.79,17.06a7.72,7.72,0,0,0,0,10.82A7.49,7.49,0,0,0,22.45,4Z"/></svg>' +
                    '<p class="b1r color--neutro700 mb--0">' + escHtml(banner) + '</p>' +
                '</div>';
        }

        return '<div class="reticulaGrid__12 align-items-stretch">' + leftHtml + rightHtml + '</div>' + bannerHtml;
    }

    function openCampaniaFromTrigger(trigger) {
        var galeria = [];
        try { galeria = JSON.parse(trigger.getAttribute('data-galeria') || '[]'); }
        catch (err) { galeria = []; }

        var infografia = [];
        try { infografia = JSON.parse(trigger.getAttribute('data-infografia') || '[]'); }
        catch (err) { infografia = []; }

        if (infografia.length === 0 && trigger.getAttribute('data-thumbnail')) {
            infografia = [{
                url: trigger.getAttribute('data-thumbnail'),
                full: trigger.getAttribute('data-thumbnail-full') || trigger.getAttribute('data-thumbnail')
            }];
        }

        var modalBody = document.getElementById('dh-modal-body');
        if (!modalBody) return;

        modalBody.innerHTML = buildModalContent({
            titulo:     trigger.getAttribute('data-titulo')    || '',
            icono:      trigger.getAttribute('data-icono')     || 'snd-star',
            color:      trigger.getAttribute('data-color')     || '#9d2449',
            contenido:  trigger.getAttribute('data-contenido') || '',
            infografia: infografia,
            galeria:    galeria,
            video:      trigger.getAttribute('data-video')     || '',
            banner:     trigger.getAttribute('data-banner')    || ''
        });

        if (window.sndModal) {
            window.sndModal.show(document.getElementById('modal-campania'), trigger);
        }
    }

    /* ── Listener: abrir modal ──────────────────────────────────── */
    document.addEventListener('click', function (e) {
        var trigger = e.target.closest('.dh-campania-trigger');
        if (!trigger) return;
        openCampaniaFromTrigger(trigger);
    });

    // Accesibilidad por teclado (Enter / Space) para tarjetas de campañas y catálogo
    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Enter' && e.key !== ' ') return;

        var campTrigger = e.target.closest('.dh-campania-trigger');
        if (campTrigger) {
            e.preventDefault();
            openCampaniaFromTrigger(campTrigger);
            return;
        }

        var catTrigger = e.target.closest('[data-modal-target="#modal-catalogo"]');
        if (catTrigger && window.sndModal) {
            e.preventDefault();
            window.sndModal.show(document.getElementById('modal-catalogo'), catTrigger);
        }
    });

    /* ── Listener: limpiar al cerrar modal ──────────────────────── */
    document.addEventListener('hidden.bs.modal', function (e) {
        if (!e.target || e.target.id !== 'modal-campania') return;

        var video = document.getElementById('dh-modal-video');
        if (video) { video.pause(); video.currentTime = 0; }

        var iframe = document.getElementById('dh-modal-iframe');
        if (iframe) { var s = iframe.src; iframe.src = ''; iframe.src = s; }

        var modalBody = document.getElementById('dh-modal-body');
        if (modalBody) {
            modalBody.innerHTML =
                '<div class="dh-modal-loader">' +
                    '<i class="snd__icono snd-snd-loading2 icono__spin icono--32 color--neutro600" data-snd-procesado="true" aria-hidden="true"></i>' +
                '</div>';
        }
    });

})();

/* ═══════════════════════════════════════════════════════════════
   LIGHTBOX — Visor de imágenes de galería
   ═══════════════════════════════════════════════════════════════ */
(function () {
    'use strict';

    var lb        = document.getElementById('dh-lightbox');
    var lbOverlay = document.getElementById('dh-lightbox__overlay');
    var lbImg     = document.getElementById('dh-lightbox__img');
    var lbCounter = document.getElementById('dh-lightbox__counter');
    var lbClose   = document.getElementById('dh-lightbox__close');
    var lbPrev    = document.getElementById('dh-lightbox__prev');
    var lbNext    = document.getElementById('dh-lightbox__next');

    if (!lb) return;

    var images  = [];
    var current = 0;

    function show(idx) {
        if (!images.length) return;
        current = (idx + images.length) % images.length;
        lbImg.style.opacity = '0';
        lbImg.src = images[current];
        lbImg.onload = function () { lbImg.style.opacity = '1'; };
        lbCounter.textContent = (current + 1) + ' / ' + images.length;
        lbPrev.classList.toggle('muestra--ninguno', images.length <= 1);
        lbNext.classList.toggle('muestra--ninguno', images.length <= 1);
    }

    function open(imgs, startIdx) {
        images = imgs;
        lb.classList.remove('muestra--ninguno');
        document.body.style.overflow = 'hidden';
        show(startIdx || 0);
    }

    function close() {
        lb.classList.add('muestra--ninguno');
        document.body.style.overflow = '';
        lbImg.src = '';
        images = [];
    }

    document.addEventListener('click', function (e) {
        var imgEl = e.target.closest('.dh-lb-img');
        if (!imgEl) return;

        var container = document.getElementById('dh-modal-body');
        if (!container) return;
        var allImgs = Array.from(container.querySelectorAll('.dh-lb-img'));
        var srcs    = allImgs.map(function (i) { return i.getAttribute('data-lb-full') || i.src; });
        var idx     = allImgs.indexOf(imgEl);

        open(srcs, idx);
        e.stopPropagation();
    });

    lbClose.addEventListener('click', close);
    lbOverlay.addEventListener('click', close);
    lbPrev.addEventListener('click', function () { show(current - 1); });
    lbNext.addEventListener('click', function () { show(current + 1); });

    document.addEventListener('keydown', function (e) {
        if (lb.classList.contains('muestra--ninguno')) return;
        if (e.key === 'Escape')     close();
        if (e.key === 'ArrowLeft')  show(current - 1);
        if (e.key === 'ArrowRight') show(current + 1);
    });

    var touchStartX = 0;
    lb.addEventListener('touchstart', function (e) { touchStartX = e.touches[0].clientX; }, { passive: true });
    lb.addEventListener('touchend', function (e) {
        var dx = e.changedTouches[0].clientX - touchStartX;
        if (Math.abs(dx) > 50) dx < 0 ? show(current + 1) : show(current - 1);
    });

})();

/* ═══════════════════════════════════════════════════════════════
   FILTROS, BÚSQUEDA SIN ACENTOS Y CARGA PROGRESIVA POR SCROLL —
   Sesiones del Comité de Igualdad de Género
   ═══════════════════════════════════════════════════════════════ */
(function () {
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

    document.addEventListener('DOMContentLoaded', function () {
        var body = document.getElementById('sesiones-list-container');
        var filterAnio = document.getElementById('filter-anio');
        var filterTipo = document.getElementById('filter-tipo');
        var searchInput = document.getElementById('search-sesion');
        var searchForm = document.getElementById('form-search-sesion');
        var searchBox = searchInput ? searchInput.closest('.tx-comite-search-box') : null;
        var cards = Array.from(document.querySelectorAll('.tx-sesion-card'));
        var countStatus = document.getElementById('sesiones-count-status');
        var emptyState = document.getElementById('sesiones-empty-state');
        var resetBtn = document.getElementById('sesiones-btn-reset');
        var loaderSentinel = document.getElementById('sesiones-load-more-container');

        if (!filterAnio || !filterTipo || cards.length === 0) return;

        cards.forEach(function (card) {
            var rawSearch = card.getAttribute('data-titulo') || '';
            card.dataset.normalizedSearch = normalizeSearchText(rawSearch);
        });

        var visibleLimit = getViewportBatchConfig().initial;
        var isLoadingBatch = false;
        var loadTimer = null;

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
                countStatus.textContent = total === 0
                    ? '0 sesiones encontradas'
                    : 'Mostrando ' + shownCount + ' de ' + total + ' ' + (total === 1 ? 'sesión' : 'sesiones');
            }

            if (body) {
                body.classList.toggle('muestra--ninguno', matchingCards.length === 0);
            }

            if (emptyState) {
                emptyState.classList.toggle('muestra--ninguno', matchingCards.length > 0);
            }

            if (loaderSentinel) {
                var hasMore = !hasActiveFilters && (matchingCards.length > shownCount);
                loaderSentinel.classList.toggle('muestra--ninguno', !hasMore);
                loaderSentinel.setAttribute('aria-busy', hasMore && isLoadingBatch ? 'true' : 'false');
            }
        }

        function loadNextBatch() {
            if (isLoadingBatch) return;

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

        filterAnio.addEventListener('change', resetAndRender);
        filterTipo.addEventListener('change', resetAndRender);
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
                filterAnio.value = 'Todos';
                filterTipo.value = 'Todas';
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
    });
})();
