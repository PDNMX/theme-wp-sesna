<?php
/**
 * Template Name: SISE - Indicadores Nacionales
 *
 * @package sesna
 */

get_header();

require get_theme_file_path( 'template-parts/indicadores-nacionales/datos-indicadores.php' );

$indicadores_nacionales = array();
foreach ( $sesna_indicadores_detalle as $item ) {
    $indicadores_nacionales[] = array(
        'num'      => $item['num'],
        'oe'       => $item['oe'],
        'titulo'   => $item['corto'],
        'icono'    => $item['icono'],
        'color'    => $item['color'],
        'bg'       => $item['bg'],
        'url'      => '#detalle-indicador-' . $item['num'],
    );
}
?>

<div class="page-pna page-pna-seguimiento page-indicadores-nacionales front-page-bg">

    <!-- ── Breadcrumb (SND v1.1.0) ─────────────────────────────── -->
    <?php get_template_part( 'template-parts/ui/breadcrumb', null, array(
        'items' => array(
            array( 'label' => 'Acciones y Programas', 'url' => home_url('/acciones-y-programas/') ),
            array( 'label' => 'Política Nacional Anticorrupción', 'url' => home_url('/acciones-y-programas/politica-nacional-anticorrupcion/') ),
            array( 'label' => 'Seguimiento y evaluación', 'url' => home_url('/acciones-y-programas/politica-nacional-anticorrupcion/seguimiento-evaluacion/') ),
            array( 'label' => 'Indicadores Nacionales' ),
        ),
    ) ); ?>

    <!-- ============================================================
         BLOQUE 1: Hero (SND v1.1.0)
         ============================================================ -->
    <section class="sesna-page-hero">
        <div class="contenedor">
            <div class="reticulaGrid__12 align-items-center">
                <div class="columna__12 columna__7--lg posicion--relativa z--1">
                    <h1 class="h1b patria color--pguinda600 mb--16">Indicadores Nacionales</h1>
                    <p class="sh1r texto--justify mb--0">
                        Conoce los avances del Sistema Nacional Anticorrupción a través de los 10 indicadores asociados a los Objetivos Específicos de la Política Nacional Anticorrupción.
                    </p>
                </div>
                <div class="columna__12 columna__5--lg muestra--ninguno muestra--flex--lg align-items-center justify-content-flex-end">
                    <div class="in-hero-visual" aria-hidden="true">
                        <div class="in-hero-visual__ring">
                            <div class="in-hero-visual__circle">
                                <svg class="in-hero-visual__svg" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false" aria-hidden="true">
                                    <!-- Línea de tendencia ascendente -->
                                    <path d="M24 58L78 26" stroke="#9B2247" stroke-width="4" stroke-linecap="round"/>
                                    <path d="M68 24L80 25L75 36" stroke="#9B2247" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                                    <!-- 4 barras ascendentes -->
                                    <rect x="20" y="74" width="14" height="24" rx="3" fill="#9B2247"/>
                                    <rect x="42" y="62" width="14" height="36" rx="3" fill="#9B2247"/>
                                    <rect x="64" y="48" width="14" height="50" rx="3" fill="#9B2247"/>
                                    <rect x="86" y="32" width="14" height="66" rx="3" fill="#9B2247"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         BLOQUE 2: ¿Qué son los Indicadores Nacionales? + 2 Métricas
         ============================================================ -->
    <section class="pb--32" id="que-son-indicadores">
        <div class="contenedor">
            <div class="reticulaGrid__12">
                <div class="columna__12">
                    <div class="cf-panel-card sise-panel-card in-intro-card">
                        <div class="reticulaGrid__12 align-items-center">

                            <!-- Columna Izquierda: Explicación -->
                            <div class="columna__12 columna__7--xl">
                                <div class="muestra--flex align-items-start gap--16 in-card-intro-flex">
                                    <div class="sesna-card__icon flex-none" aria-hidden="true">
                                        <?= sesna_render_snd_svg_icon('snd-document', 'icono--32') ?>
                                    </div>
                                    <div class="muestra--flex flex-direction-column flex-grow">
                                        <h2 class="sh1b sesna-card__title color--neutro800 mb--8">¿Qué son los Indicadores Nacionales?</h2>
                                        <p class="b1r sesna-card__text texto--justify mb--0">
                                            Los Indicadores Nacionales permiten medir el avance sistémico en el combate a la corrupción y valorar el grado de consolidación del Sistema Nacional Anticorrupción. Cada indicador se encuentra asociado a uno de los Objetivos Específicos de la PNA.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Columna Derecha: 2 Métricas -->
                            <div class="columna__12 columna__5--xl">
                                <div class="in-stats-box" role="group" aria-label="Cifras clave de los Indicadores Nacionales">

                                    <!-- Métrica 1: 10 Indicadores Nacionales -->
                                    <div class="in-stat-item">
                                        <div class="in-stat-item__icon" aria-hidden="true">
                                            <?= sesna_render_snd_svg_icon('snd-chart--bar', 'icono--24 color--pguinda600') ?>
                                        </div>
                                        <div class="in-stat-item__body">
                                            <div class="sh0b color--neutro800 mb--4 in-stat-item__num">10</div>
                                            <div class="b1r in-stat-item__label">Indicadores<br>Nacionales</div>
                                        </div>
                                    </div>

                                    <div class="in-stat-divider" aria-hidden="true"></div>

                                    <!-- Métrica 2: 10 Objetivos Específicos de la PNA -->
                                    <div class="in-stat-item">
                                        <div class="in-stat-item__icon" aria-hidden="true">
                                            <svg class="in-target-svg" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false" aria-hidden="true">
                                                <circle cx="12" cy="12" r="9" stroke="#9B2247" stroke-width="2"/>
                                                <circle cx="12" cy="12" r="5" stroke="#9B2247" stroke-width="2"/>
                                                <circle cx="12" cy="12" r="2" fill="#9B2247"/>
                                                <path d="M16 8L21 3M21 3H17.5M21 3V6.5" stroke="#9B2247" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div class="in-stat-item__body">
                                            <div class="sh0b color--neutro800 mb--4 in-stat-item__num">10</div>
                                            <div class="b1r in-stat-item__label">Objetivos<br>Específicos de la PNA</div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         BLOQUE 3: Conoce los 10 Indicadores Nacionales (OE 1 a OE 10)
         ============================================================ -->
    <section class="pb--32" id="catalogo-indicadores-nacionales">
        <div class="contenedor">

            <!-- Encabezado de Sección con alternador de vista -->
            <div class="reticulaGrid__12 mb--16">
                <div class="columna__12">
                    <div class="in-catalogo-head">
                        <div class="in-catalogo-head__text">
                            <h2 class="h2b patria color--pguinda600 mb--8">Conoce los 10 Indicadores Nacionales</h2>
                            <p class="sh1r color--neutro600 mb--0">
                                Selecciona un indicador para conocer sus resultados, evolución y datos asociados.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Caja contenedora estándar SND (tx-comite-panel) con Tabs 01 y contenido integrado -->
            <div class="tx-comite-panel in-catalogo-panel">

                <!-- Tabs homologadas con el estándar del proyecto (Tabs 01 / Underline) -->
                <div class="tx-comite-tabs-container tx-comite-tabs-container--underline mb--24 in-view-toggle-container">
                    <ul class="ul--limpio tx-comite-tabs in-view-toggle-tabs" role="tablist" aria-label="Cambiar vista del catálogo de indicadores">
                        <li role="presentation">
                            <button type="button" class="tx-comite-tab in-view-toggle__btn is-active active" role="tab" aria-selected="true" data-catalog-view="cards" tabindex="0">
                                Tarjetas
                            </button>
                        </li>
                        <li role="presentation">
                            <button type="button" class="tx-comite-tab in-view-toggle__btn" role="tab" aria-selected="false" data-catalog-view="table" tabindex="-1">
                                Tabla comparativa
                            </button>
                        </li>
                    </ul>
                </div>

                <!-- Panel 1: Grilla de Tarjetas -->
                <div class="in-catalogo-view" data-catalog-panel="cards">
                    <div class="in-oe-grid" role="list">
                        <?php foreach ( $indicadores_nacionales as $ind ) : ?>
                            <a href="<?php echo esc_url( ! empty( $ind['url'] ) ? $ind['url'] : '#' ); ?>"
                               class="in-oe-card decoracion--ninguna"
                               role="listitem"
                               data-oe="<?php echo esc_attr( $ind['oe'] ); ?>"
                               style="--oe-color: <?php echo esc_attr( $ind['color'] ); ?>; --oe-bg: <?php echo esc_attr( $ind['bg'] ); ?>;"
                               aria-label="<?php echo esc_attr( 'Indicador ' . $ind['num'] . ': ' . $ind['titulo'] ); ?>">
                                <span class="in-oe-card__num" aria-hidden="true"><?php echo esc_html( $ind['num'] ); ?></span>
                                <span class="b1sb mb--0 in-oe-card__title"><?php echo esc_html( $ind['titulo'] ); ?></span>
                                <span class="in-oe-card__chevron" aria-hidden="true">
                                    <?= sesna_render_snd_svg_icon('snd-chevron--right', 'icono--16') ?>
                                </span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Panel 2: Tabla comparativa (oculta por defecto en la pestaña) -->
                <div class="in-catalogo-view" data-catalog-panel="table" hidden>
                    <div class="in-comparativa" role="region" aria-label="Tabla comparativa de los 10 Indicadores Nacionales" tabindex="0">
                        <table class="in-comparativa__table">
                            <caption class="in-sr-only">Resultados nacionales, federales y estatales de los 10 Indicadores Nacionales, año de consulta 2024</caption>
                            <thead>
                                <tr>
                                    <th scope="col" class="sdsb">#</th>
                                    <th scope="col" class="sdsb">Indicador</th>
                                    <th scope="col" class="sdsb in-comparativa__num">Nacional</th>
                                    <th scope="col" class="sdsb in-comparativa__num">Federal</th>
                                    <th scope="col" class="sdsb in-comparativa__num">Promedio estatal</th>
                                    <th scope="col" class="sdsb in-comparativa__actions">Descargas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ( $sesna_indicadores_detalle as $ind_t ) : ?>
                                    <tr style="--oe-color: <?php echo esc_attr( $ind_t['color'] ); ?>; --oe-bg: <?php echo esc_attr( $ind_t['bg'] ); ?>;">
                                        <td>
                                            <span class="in-comparativa__badge"><?php echo esc_html( $ind_t['num'] ); ?></span>
                                        </td>
                                        <td>
                                            <a href="#detalle-indicador-<?php echo esc_attr( $ind_t['num'] ); ?>" class="in-comparativa__link b1sb decoracion--ninguna js-open-indicador" data-target="#detalle-indicador-<?php echo esc_attr( $ind_t['num'] ); ?>">
                                                <?php echo esc_html( $ind_t['corto'] ); ?>
                                            </a>
                                            <span class="sdr color--neutro600 in-comparativa__sub"><?php echo esc_html( $ind_t['titulo'] ); ?></span>
                                        </td>
                                        <?php foreach ( array( 'nacional', 'federal', 'estatal' ) as $k ) : ?>
                                            <td class="in-comparativa__num">
                                                <?php if ( isset( $ind_t['resultados'][ $k ] ) ) : ?>
                                                    <span class="b1sb color--pguinda600"><?php echo esc_html( $ind_t['resultados'][ $k ]['valor'] ); ?>%</span>
                                                <?php else : ?>
                                                    <span class="sdr color--neutro600" aria-label="No aplica">N/A</span>
                                                <?php endif; ?>
                                            </td>
                                        <?php endforeach; ?>
                                        <td class="in-comparativa__actions">
                                            <a href="<?php echo esc_url( $ind_t['documentos']['pdf_url'] ); ?>" class="in-comparativa__dl sdsb" aria-label="Descargar Nota técnica del indicador <?php echo esc_attr( $ind_t['num'] ); ?> en PDF">
                                                <?= sesna_render_snd_svg_icon('snd-download', 'icono--16') ?> PDF
                                            </a>
                                            <a href="<?php echo esc_url( $ind_t['documentos']['excel_url'] ); ?>" class="in-comparativa__dl sdsb" aria-label="Descargar Ficha de cálculo del indicador <?php echo esc_attr( $ind_t['num'] ); ?> en Excel">
                                                <?= sesna_render_snd_svg_icon('snd-download', 'icono--16') ?> Excel
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- ============================================================
         BLOQUE 4: Consulta y descarga (SND v1.1.0)
         ============================================================ -->
    <section class="pb--48" id="consulta-descarga-indicadores">
        <div class="contenedor">
            <div class="reticulaGrid__12">
                <div class="columna__12">
                    <div class="cf-panel-card sise-panel-card in-consulta-panel">
                        <div class="reticulaGrid__12 align-items-center">

                            <!-- Columna Izquierda: Título y descripción -->
                            <div class="columna__12 columna__4--xl">
                                <div class="muestra--flex align-items-start gap--16 in-card-intro-flex">
                                    <div class="sesna-card__icon flex-none" aria-hidden="true">
                                        <?= sesna_render_snd_svg_icon('snd-document', 'icono--32') ?>
                                    </div>
                                    <div class="muestra--flex flex-direction-column flex-grow">
                                        <h2 class="sh1b sesna-card__title color--neutro800 mb--8">Consulta y descarga</h2>
                                        <p class="b1r sesna-card__text texto--justify mb--0">
                                            Accede al informe de avances, a las fichas de cálculo y a otros documentos relevantes sobre los Indicadores Nacionales.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Columna Derecha: 3 Tarjetas de Consulta / Descarga -->
                            <div class="columna__12 columna__8--xl">
                                <div class="reticulaGrid__12">

                                    <!-- 1. Informe de Avances de los Indicadores Nacionales 2025 -->
                                    <div class="columna__12 columna__4--lg">
                                        <a href="#"
                                           class="in-download-card decoracion--ninguna"
                                           aria-label="Consultar Informe de Avances de los Indicadores Nacionales 2025">
                                            <div class="in-download-card__icon flex-none" aria-hidden="true">
                                                <?= sesna_render_snd_svg_icon('snd-document--pdf', 'icono--24 color--pguinda600') ?>
                                            </div>
                                            <div class="in-download-card__body">
                                                <span class="sdr color--neutro600 in-download-card__title">
                                                    <strong class="b1sb color--neutro800 dblock">Informe de Avances</strong> de los Indicadores Nacionales <strong class="b1sb color--neutro800">2025</strong>
                                                </span>
                                            </div>
                                            <span class="in-download-card__action" aria-hidden="true">
                                                <?= sesna_render_snd_svg_icon('snd-arrow--right', 'icono--20 color--pguinda600') ?>
                                            </span>
                                        </a>
                                    </div>

                                    <!-- 2. Fichas de cálculo de los Indicadores Nacionales 2025 -->
                                    <div class="columna__12 columna__4--lg">
                                        <a href="#"
                                           class="in-download-card decoracion--ninguna"
                                           aria-label="Descargar Fichas de cálculo de los Indicadores Nacionales 2025">
                                            <div class="in-download-card__icon flex-none" aria-hidden="true">
                                                <?= sesna_render_snd_svg_icon('snd-calculator', 'icono--24 color--pguinda600') ?>
                                            </div>
                                            <div class="in-download-card__body">
                                                <span class="sdr color--neutro600 in-download-card__title">
                                                    <strong class="b1sb color--neutro800 dblock">Fichas de cálculo</strong> de los Indicadores Nacionales 2025
                                                </span>
                                            </div>
                                            <span class="in-download-card__action" aria-hidden="true">
                                                <?= sesna_render_snd_svg_icon('snd-download', 'icono--20 color--pguinda600') ?>
                                            </span>
                                        </a>
                                    </div>

                                    <!-- 3. Datos abiertos -->
                                    <div class="columna__12 columna__4--lg">
                                        <a href="#"
                                           class="in-download-card decoracion--ninguna"
                                           aria-label="Descargar Datos abiertos de los Indicadores Nacionales">
                                            <div class="in-download-card__icon flex-none" aria-hidden="true">
                                                <?= sesna_render_snd_svg_icon('snd-catalog', 'icono--24 color--pguinda600') ?>
                                            </div>
                                            <div class="in-download-card__body">
                                                <span class="b1sb color--neutro800 in-download-card__title">
                                                    Datos abiertos
                                                </span>
                                            </div>
                                            <span class="in-download-card__action" aria-hidden="true">
                                                <?= sesna_render_snd_svg_icon('snd-download', 'icono--20 color--pguinda600') ?>
                                            </span>
                                        </a>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php
    foreach ( $sesna_indicadores_detalle as $sesna_ind ) {
        get_template_part(
            'template-parts/indicadores-nacionales/indicador-detalle',
            null,
            array(
                'ind'       => $sesna_ind,
                'entidades' => $sesna_entidades_federativas,
                'catalogo'  => $indicadores_nacionales,
            )
        );
    }
    ?>

    <a href="#catalogo-indicadores-nacionales"
       class="boton__primario in-floating-return-btn js-return-indicadores"
       id="in-floating-return-btn"
       aria-label="Regresar a indicadores">
        <?= sesna_render_snd_svg_icon('snd-arrow--up', 'icono--20') ?>
        <span>Regresar a indicadores</span>
    </a>

</div>

<?php get_template_part( 'template-parts/visor-pdf' ); ?>

<?php
get_footer();
?>
