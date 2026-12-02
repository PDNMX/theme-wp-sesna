/**
 * Indicadores Nacionales (page-indicadores-nacionales.php):
 * - Selección de tarjetas de indicadores (OE 1–10) y panel de detalle
 * - Alternador de vista Tarjetas / Tabla comparativa
 * - Tabs de variables, selector de entidad federativa, mapa SVG con zoom/tooltip y ranking
 * - Botón flotante de retorno al catálogo
 */
document.addEventListener('DOMContentLoaded', function () {
    var allCards = document.querySelectorAll('.page-indicadores-nacionales .in-oe-card[href^="#detalle-indicador-"]');
    var allPanels = document.querySelectorAll('.page-indicadores-nacionales .in-detalle-panel');
    var catalogSection = document.getElementById('catalogo-indicadores-nacionales');
    var floatingBtn = document.getElementById('in-floating-return-btn');
    var siteFooter = document.querySelector('footer.sesna-footer, footer.footer, footer');

    var resetAllIndicators = function () {
        allCards.forEach(function (card) {
            card.classList.remove('is-active');
            card.removeAttribute('aria-current');
        });
        allPanels.forEach(function (panel) {
            panel.classList.remove('is-active');
            panel.setAttribute('hidden', '');
        });
    };

    resetAllIndicators();

    if (window.location.hash && window.location.hash.indexOf('#detalle-indicador-') === 0) {
        if (window.history && window.history.replaceState) {
            window.history.replaceState(null, '', window.location.pathname + window.location.search);
        }
    }

    var updateFloatingBtn = function () {
        if (!catalogSection || !floatingBtn) {
            return;
        }
        var activePanel = document.querySelector('.page-indicadores-nacionales .in-detalle-panel.is-active');
        var catalogRect = catalogSection.getBoundingClientRect();
        var shouldShow = Boolean(activePanel) && catalogRect.bottom < 120;
        floatingBtn.classList.toggle('is-visible', shouldShow);

        var baseBottom = window.innerWidth < 640 ? 16 : 28;
        if (siteFooter) {
            var footerRect = siteFooter.getBoundingClientRect();
            var viewportHeight = window.innerHeight;
            var footerGap = 24;
            if (footerRect.top < viewportHeight) {
                var clampedBottom = Math.max(baseBottom, (viewportHeight - footerRect.top) + footerGap);
                floatingBtn.style.bottom = clampedBottom + 'px';
            } else {
                floatingBtn.style.bottom = baseBottom + 'px';
            }
        }
    };

    document.querySelectorAll('.page-indicadores-nacionales a[href="#"]').forEach(function (link) {
        link.addEventListener('click', function (e) {
            e.preventDefault();
        });
    });

    allCards.forEach(function (card) {
        card.addEventListener('click', function (e) {
            var targetId = card.getAttribute('href');
            var targetEl = targetId ? document.querySelector(targetId) : null;
            if (targetEl) {
                e.preventDefault();
                resetAllIndicators();
                card.classList.add('is-active');
                card.setAttribute('aria-current', 'true');
                targetEl.removeAttribute('hidden');
                targetEl.classList.add('is-active');
                updateFloatingBtn();
                targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    document.querySelectorAll('.js-return-indicadores').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            if (catalogSection) {
                e.preventDefault();
                allCards.forEach(function (c) {
                    c.classList.remove('is-active');
                    c.removeAttribute('aria-current');
                });
                catalogSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    var setCatalogView = function (view) {
        document.querySelectorAll('.in-view-toggle__btn').forEach(function (b) {
            var on = b.getAttribute('data-catalog-view') === view;
            b.classList.toggle('is-active', on);
            b.classList.toggle('active', on);
            b.setAttribute('aria-selected', on ? 'true' : 'false');
            b.setAttribute('tabindex', on ? '0' : '-1');
        });
        document.querySelectorAll('.in-catalogo-view').forEach(function (panel) {
            if (panel.getAttribute('data-catalog-panel') === view) {
                panel.removeAttribute('hidden');
            } else {
                panel.setAttribute('hidden', '');
            }
        });
        if (view === 'table') {
            resetAllIndicators();
        }
        updateFloatingBtn();
    };

    document.querySelectorAll('.in-view-toggle__btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            setCatalogView(btn.getAttribute('data-catalog-view'));
        });
    });

    document.querySelectorAll('.js-open-indicador').forEach(function (link) {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            var target = link.getAttribute('data-target');
            var card = target ? document.querySelector('.page-indicadores-nacionales .in-oe-card[href="' + target + '"]') : null;
            if (card) {
                setCatalogView('cards');
                card.click();
            }
        });
    });

    allPanels.forEach(function (panel) {
        var varTabs = Array.prototype.slice.call(panel.querySelectorAll('.in-formula-card[data-var-target]'));
        var varPanes = panel.querySelectorAll('.in-variable-pane');

        var activateVarTab = function (selectedTab, focusTab) {
            var targetSelector = selectedTab.getAttribute('data-var-target');
            var targetPane = targetSelector ? panel.querySelector(targetSelector) : null;
            if (!targetPane) {
                return;
            }
            varTabs.forEach(function (tab) {
                var isSelected = tab === selectedTab;
                tab.classList.toggle('is-active', isSelected);
                tab.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                tab.setAttribute('tabindex', isSelected ? '0' : '-1');
            });
            varPanes.forEach(function (pane) {
                var isTarget = pane === targetPane;
                pane.classList.toggle('is-active', isTarget);
                if (isTarget) {
                    pane.removeAttribute('hidden');
                } else {
                    pane.setAttribute('hidden', '');
                }
            });
            if (focusTab) {
                selectedTab.focus();
            }
        };

        varTabs.forEach(function (tab, index) {
            tab.addEventListener('click', function () {
                activateVarTab(tab, false);
            });
            tab.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    activateVarTab(tab, false);
                } else if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
                    e.preventDefault();
                    activateVarTab(varTabs[(index + 1) % varTabs.length], true);
                } else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
                    e.preventDefault();
                    activateVarTab(varTabs[(index - 1 + varTabs.length) % varTabs.length], true);
                }
            });
        });
    });

    var levelClass = function (v) {
        if (v >= 70) { return 'in-map-level--5'; }
        if (v >= 50) { return 'in-map-level--4'; }
        if (v >= 30) { return 'in-map-level--3'; }
        if (v >= 10) { return 'in-map-level--2'; }
        return 'in-map-level--1';
    };

    allPanels.forEach(function (panel) {
        var data = {};
        try { data = JSON.parse(panel.getAttribute('data-entidades') || '{}'); } catch (err) { data = {}; }
        var select = panel.querySelector('.js-in-entidad-select');
        var nameEl = panel.querySelector('.js-in-entidad-nombre');
        var valEl = panel.querySelector('.js-in-entidad-valor');
        var fills = panel.querySelectorAll('.js-in-bar-fill');
        var vals = panel.querySelectorAll('.js-in-bar-val');
        var states = panel.querySelectorAll('.in-map-state');

        states.forEach(function (st) {
            var d = data[st.getAttribute('data-entidad')];
            if (d) {
                st.classList.remove('in-map-level--1', 'in-map-level--2', 'in-map-level--3', 'in-map-level--4', 'in-map-level--5');
                st.classList.add(levelClass(d.total));
            }
        });

        var selectEntidad = function (slug) {
            var d = data[slug];
            if (!d) { return; }
            if (select) { select.value = slug; }
            if (nameEl) { nameEl.textContent = d.nombre; }
            if (valEl) { valEl.textContent = d.total + '%'; }
            fills.forEach(function (f, i) { f.style.width = d.vars[i] + '%'; });
            vals.forEach(function (v, i) { v.textContent = d.vars[i] + '%'; });
            states.forEach(function (st) {
                st.classList.toggle('is-selected', st.getAttribute('data-entidad') === slug);
            });
        };

        if (select) {
            select.addEventListener('change', function () { selectEntidad(select.value); });
            selectEntidad(select.value);
        }

        var mapCanvas = panel.querySelector('.in-map-canvas');
        var mapSvgWrap = panel.querySelector('.in-map-svg-wrap');
        var mapTooltip = panel.querySelector('.in-map-tooltip');
        var zoomInBtn = panel.querySelector('.js-map-zoom-in');
        var zoomOutBtn = panel.querySelector('.js-map-zoom-out');
        var mapZoom = 1;

        var applyMapZoom = function (nextZoom) {
            mapZoom = Math.min(2.2, Math.max(1, nextZoom));
            if (mapSvgWrap) {
                mapSvgWrap.style.transform = 'scale(' + mapZoom.toFixed(2) + ')';
            }
            if (zoomInBtn) { zoomInBtn.disabled = mapZoom >= 2.2; }
            if (zoomOutBtn) { zoomOutBtn.disabled = mapZoom <= 1; }
        };

        if (zoomInBtn) {
            zoomInBtn.addEventListener('click', function () { applyMapZoom(mapZoom + 0.25); });
        }
        if (zoomOutBtn) {
            zoomOutBtn.addEventListener('click', function () { applyMapZoom(mapZoom - 0.25); });
        }
        applyMapZoom(1);

        states.forEach(function (st) {
            st.addEventListener('click', function () { selectEntidad(st.getAttribute('data-entidad')); });
            if (mapTooltip && mapCanvas) {
                st.addEventListener('mouseenter', function () {
                    var d = data[st.getAttribute('data-entidad')];
                    if (!d) { return; }
                    mapTooltip.textContent = d.nombre + ': ' + d.total + '%';
                    mapTooltip.removeAttribute('hidden');
                });
                st.addEventListener('mousemove', function (e) {
                    var rect = mapCanvas.getBoundingClientRect();
                    mapTooltip.style.left = (e.clientX - rect.left + 12) + 'px';
                    mapTooltip.style.top = (e.clientY - rect.top - 12) + 'px';
                });
                st.addEventListener('mouseleave', function () {
                    mapTooltip.setAttribute('hidden', '');
                });
            }
        });

        var setView = function (view) {
            panel.querySelectorAll('.in-entidad-tab').forEach(function (t) {
                var on = t.getAttribute('data-entidad-view') === view;
                t.classList.toggle('is-active', on);
                t.classList.toggle('active', on);
                t.setAttribute('aria-selected', on ? 'true' : 'false');
                t.setAttribute('tabindex', on ? '0' : '-1');
            });
            panel.querySelectorAll('.in-entidad-view').forEach(function (v) {
                if (v.getAttribute('data-view') === view) { v.removeAttribute('hidden'); } else { v.setAttribute('hidden', ''); }
            });
        };

        panel.querySelectorAll('.in-entidad-tab').forEach(function (t) {
            t.addEventListener('click', function () { setView(t.getAttribute('data-entidad-view')); });
        });

        panel.querySelectorAll('.in-ranking__row').forEach(function (row) {
            var go = function () {
                selectEntidad(row.getAttribute('data-entidad'));
                setView('detalle');
            };
            row.addEventListener('click', go);
            row.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); go(); }
            });
        });
    });

    window.addEventListener('scroll', updateFloatingBtn, { passive: true });
    window.addEventListener('resize', updateFloatingBtn, { passive: true });
    updateFloatingBtn();
});
