<?php
/**
 * Template Name: Derechos Humanos y Perspectiva de Género
 * Template Post Type: page
 *
 * @package sesna
 */
get_header();
?>

<div class="page-derechos-humanos front-page-bg">

    <!-- ── Breadcrumb ─────────────────────────────────────────── -->
    <?php get_template_part( 'template-parts/ui/breadcrumb', null, array(
        'items' => array(
            array( 'label' => 'Acciones y Programas', 'url' => home_url('/acciones-y-programas/') ),
            array( 'label' => 'Derechos Humanos y Perspectiva de Género' ),
        ),
    ) ); ?>

    <!-- ── Hero ──────────────────────────────────────────────── -->
    <section class="sesna-page-hero">
        <div class="contenedor">
            <div class="reticulaGrid__12 align-items-center">
                <div class="columna__12 columna__8--md columna__6--lg posicion--relativa z--1 mb--24 mb--0--lg">
                    <h1 class="h1b patria color--pguinda600">Derechos Humanos <br>y Perspectiva de Género</h1>
                    <p class="sh1r texto--justify">
                        Promovemos el respeto a los Derechos Humanos, la igualdad de género y la no discriminación, contribuyendo a fortalecer la cultura de integridad y prevenir la violencia en la Secretaría Ejecutiva del Sistema Nacional Anticorrupción.
                    </p>
                </div>
                <div class="columna__12 columna__4--md columna__6--lg muestra--ninguno muestra--flex--md align-items-center justify-content-flex-end posicion--relativa">
                    <img src="<?php echo esc_url( get_template_directory_uri() . '/img/heroes_section/' . rawurlencode('Derechos humanos Encabezado.png') ); ?>"
                         alt="Derechos Humanos y Perspectiva de Género"
                         class="sesna-hero__img"
                         loading="eager">
                </div>
            </div>
        </div>
    </section>

    <!-- ── Pronunciamientos ──────────────────────────────────── -->
    <?php
    $dh_upload_dir  = wp_upload_dir();
    $dh_upload_url  = trailingslashit( $dh_upload_dir['baseurl'] );
    $dh_pdf_nondiscriminacion = $dh_upload_url . '2026/06/pronunciamiento_no_discriminacion2026.pdf';
    $dh_pdf_acoso             = $dh_upload_url . '2026/06/pronunciamiento_has2026.pdf';
    ?>
    <section class="dh-pronunciamientos pt--16 pb--48">
        <div class="contenedor">
            <h2 class="h2b patria color--pguinda600 mb--8">Pronunciamientos</h2>
            <p class="sh1r color--neutro600 mb--0">Conoce nuestros pronunciamientos institucionales.</p>

            <div class="cp-docs-lista mt--24">
                <!-- Pronunciamiento 1 -->
                <div class="cp-doc-item">
                    <div class="cp-doc-thumb cp-doc-thumb--burgundi">
                        <div class="cp-doc-thumb__logo">
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/img/home_v2/icon_logo_sesna.png' ); ?>" alt="SESNA" class="cp-doc-thumb__logo-img">
                        </div>
                        <p class="cp-doc-thumb__nombre">Pronunciamiento de No Discriminación</p>
                    </div>

                    <div class="cp-doc-info">
                        <span class="insignia-borde insignia-guinda mb--4">Documento</span>
                        <h3 class="cp-doc-titulo sh1b">Pronunciamiento de No Discriminación</h3>
                        <div class="cp-doc-meta">
                            <span class="muestra--flex-linea align-items-center gap--8">
                                <?= sesna_render_snd_svg_icon('snd-document--pdf', 'icono--20 color--pguinda600') ?>
                                <span class="sh1b color--pguinda600 mb--0">PDF</span>
                            </span>
                        </div>
                    </div>

                    <div class="cp-doc-acciones">
                        <button type="button"
                                class="boton__secundario"
                                data-modal-target="#pdfViewerModal"
                                data-pdf-url="<?php echo esc_url( $dh_pdf_nondiscriminacion ); ?>"
                                data-pdf-title="Pronunciamiento de No Discriminación 2026"
                                aria-label="Ver documento: Pronunciamiento de No Discriminación">
                            <?= sesna_render_snd_svg_icon('snd-screen', 'icono--16') ?> Ver documento
                        </button>
                    </div>
                </div>

                <!-- Pronunciamiento 2 -->
                <div class="cp-doc-item">
                    <div class="cp-doc-thumb cp-doc-thumb--burgundi">
                        <div class="cp-doc-thumb__logo">
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/img/home_v2/icon_logo_sesna.png' ); ?>" alt="SESNA" class="cp-doc-thumb__logo-img">
                        </div>
                        <p class="cp-doc-thumb__nombre">Pronunciamiento de Cero Tolerancia al Acoso y Hostigamiento Sexual</p>
                    </div>

                    <div class="cp-doc-info">
                        <span class="insignia-borde insignia-guinda mb--4">Documento</span>
                        <h3 class="cp-doc-titulo sh1b">Pronunciamiento de Cero Tolerancia al Acoso y Hostigamiento Sexual</h3>
                        <div class="cp-doc-meta">
                            <span class="muestra--flex-linea align-items-center gap--8">
                                <?= sesna_render_snd_svg_icon('snd-document--pdf', 'icono--20 color--pguinda600') ?>
                                <span class="sh1b color--pguinda600 mb--0">PDF</span>
                            </span>
                        </div>
                    </div>

                    <div class="cp-doc-acciones">
                        <button type="button"
                                class="boton__secundario"
                                data-modal-target="#pdfViewerModal"
                                data-pdf-url="<?php echo esc_url( $dh_pdf_acoso ); ?>"
                                data-pdf-title="Pronunciamiento de Cero Tolerancia al Acoso y Hostigamiento Sexual 2026"
                                aria-label="Ver documento: Pronunciamiento de Cero Tolerancia al Acoso y Hostigamiento Sexual">
                            <?= sesna_render_snd_svg_icon('snd-screen', 'icono--16') ?> Ver documento
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── Campañas de Sensibilización ───────────────────────── -->
    <section class="dh-campanias pb--48">
        <div class="contenedor">
            <h2 class="h2b patria color--pguinda600 mb--8">Campañas de sensibilización</h2>
            <p class="sh1r color--neutro600 mb--0">Conoce nuestras campañas permanentes para construir espacios libres de violencia y discriminación.</p>

            <div class="reticulaGrid__12 mt--16">
                <?php
                $dh_campanias_query = new WP_Query(array(
                    'post_type'      => 'dh_campania',
                    'post_status'    => 'publish',
                    'posts_per_page' => -1,
                    'meta_key'       => '_dh_orden',
                    'orderby'        => 'meta_value_num',
                    'order'          => 'ASC',
                    'no_found_rows'  => true,
                    'update_post_term_cache' => false,
                ));

                if ($dh_campanias_query->have_posts()) :
                    while ($dh_campanias_query->have_posts()) : $dh_campanias_query->the_post();
                        $dh_c_id          = get_the_ID();
                        $dh_c_titulo      = get_the_title();
                        $dh_c_icono_raw   = get_post_meta($dh_c_id, '_dh_icono',        true);
                        // Campañas antiguas guardan iconos de Bootstrap Icons (ej. "bi-star"),
                        // retirados junto con Bootstrap; no existen en snd-guinda.css y el ícono
                        // se renderiza roto ("?"). Se normaliza al equivalente SND.
                        $dh_c_icono       = ( $dh_c_icono_raw && 0 === strpos( $dh_c_icono_raw, 'snd-' ) ) ? $dh_c_icono_raw : 'snd-star';
                        $dh_c_icono_img_raw = get_post_meta($dh_c_id, '_dh_icono_img', true);
                        $dh_c_icono_img   = $dh_c_icono_img_raw ? sesna_resolve_archivo_url($dh_c_icono_img_raw) : '';
                        $dh_c_infografia_ids = get_post_meta($dh_c_id, '_dh_infografia_ids', true) ?: '';
                        $dh_c_color       = get_post_meta($dh_c_id, '_dh_color',        true) ?: '#9B2247';
                        $dh_c_galeria_ids = get_post_meta($dh_c_id, '_dh_galeria_ids',  true) ?: '';
                        $dh_c_video_raw   = get_post_meta($dh_c_id, '_dh_video_url', true);
                        $dh_c_video       = $dh_c_video_raw ? sesna_resolve_archivo_url($dh_c_video_raw) : '';
                        $dh_c_banner      = get_post_meta($dh_c_id, '_dh_banner_texto', true) ?: '';
                        $dh_c_resumen     = get_post_meta($dh_c_id, '_dh_resumen',      true) ?: '';

                        // Reemplazar dinámicamente la imagen con SVG específico según el título
                        $titulo_lower = mb_strtolower($dh_c_titulo, 'UTF-8');
                        $svg_especifico = '';
                        if (strpos($titulo_lower, 'menstruación') !== false) {
                            $svg_especifico = 'Menstruacion_Digna.svg';
                        } elseif (strpos($titulo_lower, 'salud mental') !== false) {
                            $svg_especifico = 'Salud_mental.svg';
                        } elseif (strpos($titulo_lower, 'juicios') !== false) {
                            $svg_especifico = 'Cuidarnos_sin_juicios.svg';
                        } elseif (strpos($titulo_lower, 'cuidado') !== false) {
                            $svg_especifico = 'Taller_del_Derecho_al_cuidado.svg';
                        }
                        
                        if (!empty($svg_especifico)) {
                            $dh_c_icono_img = get_theme_file_uri('/img/genero/' . rawurlencode($svg_especifico));
                        }

                        // Imagen destacada → fondo de la tarjeta + columna derecha de la modal
                        $dh_c_thumbnail      = '';
                        $dh_c_thumbnail_full = '';
                        if (has_post_thumbnail()) {
                            $dh_c_thumbnail      = get_the_post_thumbnail_url($dh_c_id, 'large');
                            $dh_c_thumbnail_full = get_the_post_thumbnail_url($dh_c_id, 'full');
                        }

                        // Galería adicional → "Evidencias de la campaña"
                        $dh_c_galeria = [];
                        if (!empty($dh_c_galeria_ids)) {
                            foreach (array_filter(explode(',', $dh_c_galeria_ids)) as $img_id) {
                                $url_medium = wp_get_attachment_image_url(intval($img_id), 'large');
                                $url_full   = wp_get_attachment_image_url(intval($img_id), 'full');
                                if ($url_medium && $url_full) {
                                    $dh_c_galeria[] = array(
                                        'url'  => $url_medium,
                                        'full' => $url_full
                                    );
                                }
                            }
                        }

                        // Infografías (Múltiples)
                        $dh_c_infografia = [];
                        if (!empty($dh_c_infografia_ids)) {
                            foreach (array_filter(explode(',', $dh_c_infografia_ids)) as $img_id) {
                                $url_medium = wp_get_attachment_image_url(intval($img_id), 'large');
                                $url_full   = wp_get_attachment_image_url(intval($img_id), 'full');
                                if ($url_medium && $url_full) {
                                    $dh_c_infografia[] = array(
                                        'url'  => $url_medium,
                                        'full' => $url_full
                                    );
                                }
                            }
                        }
                ?>
                <div class="columna__12 columna__6--md columna__3--lg">
                    <div class="dh-campania-card dh-campania-trigger"
                         role="button"
                         tabindex="0"
                         data-modal-target="#modal-campania"
                         data-titulo="<?php echo esc_attr($dh_c_titulo); ?>"
                         data-icono="<?php echo esc_attr($dh_c_icono); ?>"
                         data-color="<?php echo esc_attr($dh_c_color); ?>"
                         data-contenido="<?php echo esc_attr(apply_filters('the_content', get_the_content())); ?>"
                         data-thumbnail="<?php echo esc_attr($dh_c_thumbnail); ?>"
                         data-thumbnail-full="<?php echo esc_attr($dh_c_thumbnail_full); ?>"
                         data-infografia="<?php echo esc_attr(json_encode($dh_c_infografia)); ?>"
                         data-galeria="<?php echo esc_attr(json_encode($dh_c_galeria)); ?>"
                         data-video="<?php echo esc_attr($dh_c_video); ?>"
                         data-banner="<?php echo esc_attr($dh_c_banner); ?>">
                        <!-- Parte superior de la tarjeta: imagen cubre el área o color de fondo con ícono -->
                        <div class="dh-campania-card__img"
                             style="background-color: <?php echo esc_attr($dh_c_color); ?>18; <?php if ($dh_c_icono_img): ?>background-image: url('<?php echo esc_url($dh_c_icono_img); ?>');<?php endif; ?>">
                            <?php if (!$dh_c_icono_img): ?>
                                <?= sesna_render_snd_svg_icon($dh_c_icono, 'icono--32', 'color: ' . $dh_c_color . ';') ?>
                            <?php endif; ?>
                        </div>
                        <h3 class="dh-campania-card__title sh1b"><?php echo esc_html($dh_c_titulo); ?></h3>
                        <p class="dh-campania-card__desc b1r flex-grow mb--16 texto--justify"><?php echo esc_html($dh_c_resumen); ?></p>
                        <div class="dh-campania-card__cta mt--auto texto--derecha--md">
                            <span class="sh1b muestra--flex-linea align-items-center color--pguinda600">Leer más</span>
                        </div>
                    </div>
                </div>
                <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                ?>
                <div class="columna__12">
                    <p class="b1r color--neutro600">No hay campañas publicadas aún.</p>
                </div>
                <?php endif; ?>

            </div>
        </div>
    </section>

    <!-- ── Acciones X la Integridad ──────────────────────────── -->
    <section class="dh-acciones pb--48">
        <div class="contenedor">
            <h2 class="h2b patria color--pguinda600 mb--8">Acciones x la integridad</h2>
            <p class="sh1r color--neutro600 mb--0">Acciones X la integridad es nuestra publicación permanente sobre integridad, Derechos Humanos y perspectiva de género.</p>

            <?php
            $dh_catalogo_titulo  = '';
            $dh_catalogo_paginas = array();

            $dh_catalogo_query = new WP_Query(array(
                'post_type'      => 'dh_catalogo',
                'post_status'    => 'publish',
                'posts_per_page' => 1,
                'orderby'        => 'date',
                'order'          => 'DESC',
                'no_found_rows'  => true,
                'update_post_term_cache' => false,
            ));

            if ($dh_catalogo_query->have_posts()) {
                $dh_catalogo_query->the_post();
                $dh_catalogo_titulo      = get_the_title();
                $dh_catalogo_paginas_ids = get_post_meta(get_the_ID(), '_dh_cat_paginas_ids', true) ?: '';

                if (!empty($dh_catalogo_paginas_ids)) {
                    foreach (array_filter(explode(',', $dh_catalogo_paginas_ids)) as $dh_cat_img_id) {
                        $dh_cat_img_url = wp_get_attachment_image_url(intval($dh_cat_img_id), 'full') ?: wp_get_attachment_image_url(intval($dh_cat_img_id), 'large');
                        if ($dh_cat_img_url) {
                            $dh_catalogo_paginas[] = $dh_cat_img_url;
                        }
                    }
                }

                // La portada (campo "Portada" del catálogo en wp-admin) se
                // antepone como página 0: con showCover:true el flipbook abre
                // "cerrado" mostrando esta imagen sola, y al hojear pasa a las
                // páginas reales del catálogo.
                if (!empty($dh_catalogo_paginas)) {
                    $dh_catalogo_portada_id  = get_post_meta(get_the_ID(), '_dh_cat_portada_id', true) ?: '';
                    $dh_catalogo_portada_url = $dh_catalogo_portada_id ? (wp_get_attachment_image_url(intval($dh_catalogo_portada_id), 'full') ?: wp_get_attachment_image_url(intval($dh_catalogo_portada_id), 'large')) : '';
                    if ($dh_catalogo_portada_url) {
                        array_unshift($dh_catalogo_paginas, $dh_catalogo_portada_url);
                    }
                }

                wp_reset_postdata();
            }
            ?>

            <?php if (!empty($dh_catalogo_paginas)) : ?>
                <div class="dh-acciones-card cd-clickable mt--24"
                     role="button"
                     tabindex="0"
                     data-modal-target="#modal-catalogo"
                     data-titulo="<?php echo esc_attr($dh_catalogo_titulo); ?>"
                     data-paginas="<?php echo esc_attr( json_encode($dh_catalogo_paginas) ); ?>">
            <?php else : ?>
                <div class="dh-acciones-card mt--24">
            <?php endif; ?>
                <div class="reticulaGrid__12 gap--0 align-items-center">
                    <div class="columna__12 columna__4--md">
                        <div class="dh-acciones-card__img fondo--neutro200 muestra--flex align-items-center justify-content-center p--16">
                            <img src="<?php echo esc_url( get_theme_file_uri('/img/genero/acciones_x_integridad.png') ); ?>"
                                 alt="Acciones X la Integridad"
                                 class="ancho--100 dh-acciones-img--portrait"
                                 onerror="this.parentElement.innerHTML='<div class=\'muestra--flex align-items-center justify-content-center alto--100 fondo--neutro200\' style=\'min-height:180px;\'><i class=\'snd__icono snd-image icono--32 color--neutro600\'></i></div>';">
                        </div>
                    </div>
                    <div class="columna__12 columna__8--md">
                        <div class="dh-acciones-card__body">
                            <h3 class="sh1b color--neutro800 mb--8">Acciones X la Integridad</h3>
                            <p class="b1r color--neutro700 mb--16 texto--justify">Infografía, datos relevantes y efemérides para fortalecer nuestra cultura de integridad, igualdad y derechos humanos.</p>
                            <div class="texto--derecha--md">
                                <?php if (!empty($dh_catalogo_paginas)) : ?>
                                    <span class="sh1b muestra--flex-linea align-items-center color--pguinda600 mb--0">Leer más</span>
                                <?php else : ?>
                                    <span class="sh1b muestra--flex-linea align-items-center color--neutro500 mb--0" aria-disabled="true">Leer más</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── Comité de Igualdad de Género ──────────────────────── -->
    <section class="dh-comite pb--48 mb--24">
        <div class="contenedor">
            <h2 class="h2b patria color--pguinda600 mb--8">Comité de igualdad de género</h2>
            <p class="sh1r color--neutro600 mb--0">Consulta las sesiones y actas del Comité de Igualdad de Género (CIG-SESNA).</p>

            <?php
            $sesiones = [];
            $anios_unicos = [];
            $args_actas = array(
                'post_type'      => 'dh_comite_acta',
                'posts_per_page' => -1,
                'post_status'    => 'publish',
                'meta_key'       => '_dh_cg_anio',
                'orderby'        => 'meta_value_num',
                'order'          => 'DESC',
                'no_found_rows'  => true,
                'update_post_term_cache' => false,
            );
            $actas_query = new WP_Query($args_actas);
            if ($actas_query->have_posts()) {
                while ($actas_query->have_posts()) {
                    $actas_query->the_post();
                    $pid = get_the_ID();
                    $anio = get_post_meta($pid, '_dh_cg_anio', true);
                    if (!empty($anio) && !in_array($anio, $anios_unicos)) {
                        $anios_unicos[] = $anio;
                    }
                    $sesiones[] = [
                        'anio'      => $anio,
                        'titulo'    => get_the_title(),
                        'tipo'      => get_post_meta($pid, '_dh_cg_tipo', true),
                        'modal'     => get_post_meta($pid, '_dh_cg_modalidad', true),
                        'url'       => sesna_resolve_archivo_url(get_post_meta($pid, '_dh_cg_url', true)),
                    ];
                }
                wp_reset_postdata();
            }
            rsort($anios_unicos);
            ?>

            <div class="dh-comite-panel mt--32">
                <!-- Encabezado y Contador (Atomo/Count & actions — 22373:36067) -->
                <div class="tx-comite-panel__header mb--24">
                    <div>
                        <h3 class="sh0b color--neutro800 mb--4">Sesiones del Comité</h3>
                        <p class="b1r color--neutro600 mb--0" id="sesiones-count-status" aria-live="polite">
                            Mostrando <?= min(5, count($sesiones)) ?> de <?= count($sesiones) ?> sesiones
                        </p>
                    </div>
                    <button type="button" id="sesiones-btn-reset" class="boton__fantasma tx-comite-reset-btn muestra--ninguno">
                        <?= sesna_render_snd_svg_icon('snd-close', 'icono--20') ?>
                        Limpiar filtros
                    </button>
                </div>

                <!-- Filtros Sesiones -->
                <div class="reticulaGrid__12 mb--32 align-items-end">
                    <div class="columna__12 columna__6--md columna__3--lg">
                        <label for="filter-anio" class="b1sb dblock color--neutro800 mb--8">Año</label>
                        <div class="tx-select-wrap">
                            <select id="filter-anio" class="tx-comite-select tx-comite-filter-control">
                                <option value="Todos">Todos</option>
                                <?php foreach ($anios_unicos as $a): ?>
                                <option value="<?php echo esc_attr($a); ?>"><?php echo esc_html($a); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?= sesna_render_snd_svg_icon('snd-chevron--down', 'icono--20 tx-select-chevron') ?>
                        </div>
                    </div>
                    <div class="columna__12 columna__6--md columna__3--lg">
                        <label for="filter-tipo" class="b1sb dblock color--neutro800 mb--8">Tipo de sesión</label>
                        <div class="tx-select-wrap">
                            <select id="filter-tipo" class="tx-comite-select tx-comite-filter-control">
                                <option value="Todas">Todas</option>
                                <option value="Ordinaria">Ordinaria</option>
                                <option value="Extraordinaria">Extraordinaria</option>
                            </select>
                            <?= sesna_render_snd_svg_icon('snd-chevron--down', 'icono--20 tx-select-chevron') ?>
                        </div>
                    </div>
                    <div class="columna__12 columna__12--md columna__6--lg">
                        <label for="search-sesion" class="b1sb dblock color--neutro800 mb--8">Buscar sesión</label>
                        <form class="search-container" role="search" id="form-search-sesion" action="javascript:void(0);">
                            <div class="form__inset general-search tx-comite-search-box tx-comite-filter-control">
                                <?= sesna_render_snd_svg_icon('snd-search', 'search-icon icono--24') ?>
                                <input type="search" id="search-sesion" name="q" placeholder="Buscar por nombre o modalidad de sesión..." class="sh0r js-input tx-comite-search-input" autocomplete="off" />
                            </div>
                        </form>
                    </div>
                </div>
                <div class="tx-comite-card-list" id="sesiones-list-container">
                    <?php foreach ( $sesiones as $dh_idx => $sesion ) :
                        $busqueda_dh = trim($sesion['titulo'] . ' ' . $sesion['tipo'] . ' ' . $sesion['modal'] . ' ' . $sesion['anio']);
                    ?>
                    <!-- Card — SND UI Kit (Cards *: 12022:57247 / 37597:51336) -->
                    <div class="tx-comite-card tx-sesion-card<?= $dh_idx >= 5 ? ' muestra--ninguno' : '' ?>" data-anio="<?php echo esc_attr($sesion['anio']); ?>" data-tipo="<?php echo esc_attr($sesion['tipo']); ?>" data-titulo="<?php echo esc_attr( function_exists('mb_strtolower') ? mb_strtolower($busqueda_dh, 'UTF-8') : strtolower($busqueda_dh) ); ?>">

                        <!-- Date Column -->
                        <div class="tx-comite-card-date">
                            <div class="sh0b color--neutro600 mb--0 tx-comite-card-year"><?php echo esc_html($sesion['anio']); ?></div>
                        </div>

                        <!-- Info Column -->
                        <div class="tx-comite-card-info">
                            <h3 class="sh1b color--neutro800 mb--8 tx-comite-card-title"><?php echo esc_html($sesion['titulo']); ?></h3>
                            <p class="b1r color--neutro700 mb--0 tx-comite-card-subtitle"><span class="b1sb color--neutro800">Tipo:</span> <?php echo esc_html($sesion['tipo']); ?> &nbsp;|&nbsp; <span class="b1sb color--neutro800">Modalidad:</span> <?php echo esc_html($sesion['modal']); ?></p>
                        </div>

                        <!-- Action Column — Botón Fantasma Horizontal (4.2 Botones) -->
                        <div class="tx-comite-card-action">
                            <button type="button" class="boton__fantasma" data-modal-target="#pdfViewerModal" data-pdf-url="<?php echo esc_url($sesion['url']); ?>" data-pdf-title="<?php echo esc_attr($sesion['titulo']); ?>" aria-label="<?php echo esc_attr('Consultar acta: ' . $sesion['titulo']); ?>">
                                <?= sesna_render_snd_svg_icon('snd-document--pdf', 'icono--20') ?>
                                Consultar
                            </button>
                        </div>

                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Estado vacío Sesiones — Mensajes informativos SND v1.0.0 (Informativo) -->
                <div role="status">
                    <div id="sesiones-empty-state" class="mensajeInformativo mensajeInformativo--informativo mt--16 muestra--ninguno" tabindex="0" role="note" aria-roledescription="alerta" aria-labelledby="sesiones-empty-state">
                        No se encontraron sesiones que coincidan con los filtros seleccionados.
                    </div>
                </div>

                <!-- Indicador de carga progresiva por scroll (SND v1.0.0 Loading MD 48x48px) -->
                <div id="sesiones-load-more-container" class="sesna-inline-loader mt--16" role="status" aria-live="polite">
                    <div class="spin sesna-snd-spin sesna-snd-spin--md">Cargando...</div>
                </div>
            </div>
        </div>
    </section>

</div>

<!-- ── Modal Unificada: Campañas de Sensibilización (SND v1.0.0) ──────── -->
<div class="modal tx-pdf-modal snd-modal" id="modal-campania" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content dh-modal-content">
            <!-- Botón de Cerrar -->
            <button type="button" class="boton__fantasma tx-pdf-modal__close-btn dh-modal-close" data-modal-dismiss aria-label="Cerrar modal">
                <?= sesna_render_snd_svg_icon('snd-close', 'icono--20') ?>
            </button>

            <div class="modal-body dh-modal-body" id="dh-modal-body">
                <!-- Contenido inyectado dinámicamente por derechos-humanos.js -->
                <div class="dh-modal-loader">
                    <i class="snd__icono snd-snd-loading2 icono__spin icono--32 color--neutro600" data-snd-procesado="true" aria-hidden="true"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── Modal: Catálogo Digital (flipbook) (SND v1.0.0) ────────────────── -->
<div class="modal tx-pdf-modal snd-modal" id="modal-catalogo" tabindex="-1" role="dialog" aria-labelledby="cd-flipbook-title" aria-hidden="true">
    <div class="tx-pdf-modal__dialog cd-flipbook-dialog">
        <div class="tx-pdf-modal__content cd-flipbook-content">
            <!-- Header SND -->
            <div class="tx-pdf-modal__header cd-flipbook-header">
                <h2 class="sh1b patria color--principal tx-pdf-modal__title" id="cd-flipbook-title">Acciones x la integridad</h2>
                <button type="button" class="boton__fantasma tx-pdf-modal__close-btn" data-modal-dismiss aria-label="Cerrar modal">
                    <?= sesna_render_snd_svg_icon('snd-close', 'icono--20') ?>
                </button>
            </div>

            <!-- Body / Escenario del Flipbook -->
            <div class="cd-flipbook-body" id="cd-flipbook-container">
                <div class="cd-flipbook-loader" id="cd-flipbook-loader">
                    <i class="snd__icono snd-snd-loading2 icono__spin icono--32 color--principal mb--8" data-snd-procesado="true" aria-hidden="true"></i>
                    <p class="b1r color--neutro700 mb--0">Cargando publicación...</p>
                </div>
                <div class="cd-flipbook-stage" id="cd-flipbook-stage">
                    <div id="cd-flipbook-book" class="cd-flipbook-book"></div>
                </div>
            </div>

            <!-- Footer con controles de navegación SND -->
            <div class="tx-pdf-modal__footer cd-flipbook-footer">
                <div class="cd-flipbook-controls" id="cd-flipbook-controls">
                    <button type="button" class="boton__fantasma cd-flipbook-btn cd-flipbook-btn--home" id="cd-btn-home" aria-label="Volver a la portada">
                        <?= sesna_render_snd_svg_icon('snd-renew', 'icono--20') ?>
                        <span class="cd-flipbook-btn__label">Portada</span>
                    </button>
                    <button type="button" class="boton__secundario cd-flipbook-btn cd-flipbook-btn--prev" id="cd-btn-prev" aria-label="Página anterior">
                        <?= sesna_render_snd_svg_icon('snd-chevron--left', 'icono--20') ?>
                        <span class="cd-flipbook-btn__label">Anterior</span>
                    </button>
                    <span class="b1sb color--neutro800 mb--0 cd-flipbook-counter" id="cd-flipbook-counter">1 / 1</span>
                    <button type="button" class="boton__primario cd-flipbook-btn cd-flipbook-btn--next" id="cd-btn-next" aria-label="Página siguiente">
                        <span class="cd-flipbook-btn__label">Siguiente</span>
                        <?= sesna_render_snd_svg_icon('snd-chevron--right', 'icono--20') ?>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── Lightbox: Visor de imágenes de galería ────────────── -->
<div id="dh-lightbox" class="muestra--ninguno" role="dialog" aria-modal="true" aria-label="Visor de imagen">
    <div id="dh-lightbox__overlay"></div>
    <div id="dh-lightbox__box">
        <!-- Cerrar -->
        <button type="button" id="dh-lightbox__close" class="dh-lightbox__btn" aria-label="Cerrar">&times;</button>
        <!-- Prev -->
        <button type="button" id="dh-lightbox__prev" class="dh-lightbox__btn" aria-label="Anterior">&#8249;</button>
        <!-- Imagen -->
        <img id="dh-lightbox__img" src="" alt="">
        <!-- Next -->
        <button type="button" id="dh-lightbox__next" class="dh-lightbox__btn" aria-label="Siguiente">&#8250;</button>
        <!-- Contador -->
        <div id="dh-lightbox__counter"></div>
    </div>
</div>

<?php get_template_part( 'template-parts/visor-pdf' ); ?>


<?php get_footer(); ?>
