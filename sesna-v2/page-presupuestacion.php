<?php
/**
 * Template Name: PNA - Presupuestación
 *
 * @package sesna
 */

get_header();
?>

<div class="page-pna page-pna-presupuestacion front-page-bg">

    <!-- ── Breadcrumb ─────────────────────────────────────────── -->
    <?php get_template_part( 'template-parts/ui/breadcrumb', null, array(
        'items' => array(
            array( 'label' => 'Acciones y Programas', 'url' => home_url('/acciones-y-programas/') ),
            array( 'label' => 'Política Nacional Anticorrupción', 'url' => home_url('/acciones-y-programas/politica-nacional-anticorrupcion/') ),
            array( 'label' => 'Presupuestación' ),
        ),
    ) ); ?>

    <!-- BLOQUE 1: Hero -->
    <section class="sesna-page-hero" aria-label="Encabezado de Presupuestación">
        <div class="contenedor">
            <div class="reticulaGrid__12 align-items-center">

                <!-- Columna Izquierda -->
                <div class="columna__12 columna__8--md columna__7--lg">
                    <h1 class="h1b patria color--pguinda600 mb--24">Presupuestación</h1>
                    <p class="sh1r mb--16 texto--justify">
                        Conoce más sobre el Anexo Transversal 30 del Presupuesto de Egresos de la Federación, el cual agrupa los recursos públicos destinados a la prevención, detección, investigación y sanción de hechos de corrupción.
                    </p>
                    <p class="sh1r mb--0 texto--justify">
                        Este Anexo Transversal identifica a las instituciones responsables y los montos de recursos públicos destinados a dichas tareas, permitiendo dar seguimiento al gasto anticorrupción a nivel federal.
                    </p>
                </div>

                <!-- Columna Derecha: Ícono representativo -->
                <div class="columna__12 columna__4--md columna__5--lg muestra--ninguno muestra--flex--md align-items-center justify-content-flex-end">
                    <img src="<?php echo esc_url( get_template_directory_uri() . '/img/ciclo_pna/presupuestacion.svg' ); ?>" alt="" class="sesna-hero__img" loading="eager">
                </div>

            </div>
        </div>
    </section>

    <!-- BLOQUE 2: Documentos del Anexo Transversal Anticorrupción -->
    <?php
    $ata_columnas = array(
        array(
            'icono'  => 'snd-education',
            'titulo' => 'Metodología',
            'docs'   => array(
                array( 'label' => 'Metodología para la integración del ATA',  'file' => 'Metodologia-para-la-Integracion-del-ATA.pdf',              'path' => '2024/08/Metodologia-para-la-Integracion-del-ATA.pdf' ),
                array( 'label' => 'Metodología 2023 y 2024',                  'file' => 'Metodologia-Integracion-ATA-2023-2024-28.06.2023-1.pdf',   'path' => '2023/04/Metodologia-Integracion-ATA-2023-2024-28.06.2023-1.pdf' ),
                array( 'label' => 'Metodología 2021 y 2022',                  'file' => 'Met_integraci%C3%B3n_ATA_VF-18ago20.pdf',                 'path' => '2020/08/Met_integraci%C3%B3n_ATA_VF-18ago20.pdf' ),
            ),
        ),
        array(
            'icono'  => 'snd-chart--bar',
            'titulo' => 'Informe de asignación',
            'docs'   => array(
                array( 'label' => '2025', 'file' => 'Informe-de-asignacion-ATA-2025.pdf',  'path' => '2025/03/Informe-de-asignacion-ATA-2025.pdf' ),
                array( 'label' => '2024', 'file' => 'Informe-de-asignacion-ATA-2024.pdf',  'path' => '2023/03/Informe-de-asignacion-ATA-2024.pdf' ),
                array( 'label' => '2023', 'file' => 'INF_ATA2023.pdf',                     'path' => '2023/03/INF_ATA2023.pdf' ),
                array( 'label' => '2022', 'file' => 'INF_ATA2022.pdf',                     'path' => '2022/01/INF_ATA2022.pdf' ),
                array( 'label' => '2021', 'file' => 'Informe-ATA.pdf',                     'path' => '2021/01/Informe-ATA.pdf' ),
            ),
        ),
        array(
            'icono'  => 'snd-catalog',
            'titulo' => 'Base de datos',
            'docs'   => array(
                array( 'label' => '2025', 'file' => 'ATA-2025-PEF.zip',                          'path' => '2025/03/ATA-2025-PEF.zip' ),
                array( 'label' => '2024', 'file' => 'ATA-2024-PPEF.xlsx',                        'path' => '2023/03/ATA-2024-PPEF.xlsx' ),
                array( 'label' => '2023', 'file' => 'BD_ATA-2023-AC01.xlsx',                     'path' => '2023/03/BD_ATA-2023-AC01.xlsx' ),
                array( 'label' => '2022', 'file' => 'BD_ATA-2022-AC01.xls',                      'path' => '2022/01/BD_ATA-2022-AC01.xls' ),
                array( 'label' => '2021', 'file' => 'Anexo-Transversal-Anticorrupcion-2021.xlsx', 'path' => '2021/01/Anexo-Transversal-Anticorrupcion-2021.xlsx' ),
            ),
        ),
        array(
            'icono'  => 'snd-recently-viewed',
            'titulo' => 'Informe de Ejecución y Seguimiento',
            'docs'   => array(
                array( 'label' => '2024', 'file' => 'Informe-de-Ejecucion-y-Seguimiento-ATA-2024.pdf',   'path' => '2025/08/Informe-de-Ejecucion-y-Seguimiento-ATA-2024.pdf' ),
                array( 'label' => '2023', 'file' => '001-Informe_ejecucion_seguimiento_ATA_2023.pdf',     'path' => '2024/07/001-Informe_ejecucion_seguimiento_ATA_2023.pdf' ),
                array( 'label' => '2022', 'file' => 'INF_ejec2022_ATA.pdf',                               'path' => '2023/05/INF_ejec2022_ATA.pdf' ),
                array( 'label' => '2021', 'file' => 'INF_ejec2021_ATA.pdf',                               'path' => '2022/07/INF_ejec2021_ATA.pdf' ),
            ),
        ),
    );
    ?>
    <section class="pt--24 pb--48">
        <div class="contenedor">
            <h2 class="h2b patria color--pguinda600 mb--16">Documentos del Anexo Transversal Anticorrupción</h2>
            <p class="sh1r color--neutro600 mb--24">Consulta y descarga los documentos metodológicos, informes y bases de datos disponibles.</p>

            <div class="pna-pres-panel">

                <!-- 4 columnas de documentos -->
                <div class="reticulaGrid__12">
                    <?php foreach ( $ata_columnas as $i => $col ) : ?>
                    <div class="columna__12 columna__6--md columna__3--lg">
                        <div class="pna-pres-subcard pna-pres-col-card">
                            <!-- Encabezado de columna -->
                            <div class="pna-pres-col-header">
                                <span class="pna-pres-col-icon" aria-hidden="true">
                                    <?= sesna_render_snd_svg_icon($col['icono'], 'icono--32 color--neutro100') ?>
                                </span>
                                <h3 class="pna-pres-col-title sh1b mb--0"><?php echo esc_html( $col['titulo'] ); ?></h3>
                            </div>
                            <!-- Lista de documentos -->
                            <div class="pna-pres-doc-list">
                                <?php foreach ( $col['docs'] as $doc ) :
                                    $ext = ! empty( $doc['file'] ) ? strtoupper( pathinfo( $doc['file'], PATHINFO_EXTENSION ) ) : '';
                                    $icono_tipo = ( $ext === 'PDF' ) ? 'snd-document--pdf' : 'snd-document';
                                    ?>
                                    <?php if ( ! empty( $doc['file'] ) ) : $doc_url = sesna_get_media_attachment_url( $doc['file'], $doc['path'] ); ?>
                                    <a href="#"
                                       data-modal-target="#pdfViewerModal"
                                       data-pdf-url="<?php echo esc_url( $doc_url ); ?>"
                                       data-pdf-title="<?php echo esc_attr( $col['titulo'] . ' — ' . $doc['label'] ); ?>"
                                       class="pna-pres-doc-link pna-doc-item pna-anexo-link">
                                        <span class="b1r color--neutro800 mb--0"><?php echo esc_html( $doc['label'] ); ?></span>
                                        <span class="muestra--flex align-items-center gap--4 flex-none">
                                            <?= sesna_render_snd_svg_icon($icono_tipo, 'icono--16 color--pguinda600') ?>
                                            <span class="sdsb color--pguinda600 mb--0"><?php echo esc_html( $ext ); ?></span>
                                        </span>
                                    </a>
                                    <?php else : ?>
                                    <span class="pna-pres-doc-disabled">
                                        <span class="b1r color--neutro500 mb--0"><?php echo esc_html( $doc['label'] ); ?> <span class="xsdr">(próximamente)</span></span>
                                        <?= sesna_render_snd_svg_icon('snd-download', 'icono--16 flex-shrink-0 color--neutro500') ?>
                                    </span>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                            <!-- Botón descargar todo -->
                            <?php
                            $urls = array();
                            foreach ( $col['docs'] as $doc ) {
                                if ( ! empty( $doc['file'] ) ) {
                                    $url = sesna_get_media_attachment_url( $doc['file'], $doc['path'] );
                                    if ( $url ) $urls[] = $url;
                                }
                            }
                            ?>
                            <div class="pna-pres-col-footer">
                                <button type="button"
                                        class="btn-descargar-todo boton__fantasma"
                                        data-files="<?php echo esc_attr( json_encode( $urls ) ); ?>"
                                        data-zip-name="<?php echo esc_attr( sanitize_title( $col['titulo'] ) ); ?>"
                                        aria-label="<?php echo esc_attr( 'Descargar todos los documentos de ' . $col['titulo'] . ' en archivo ZIP' ); ?>">
                                    <?= sesna_render_snd_svg_icon('snd-download', 'icono--16') ?> Descargar todo
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- BLOQUE 3: Panorama nacional del Anexo Transversal -->
    <section class="pb--48">
        <div class="contenedor">
            <h2 class="h2b patria color--pguinda600 mb--16">Panorama del Anexo Transversal 30</h2>
            <div class="reticulaGrid__12 align-items-center mb--24">
                <div class="columna__12 columna__8--md">
                    <p class="sh1r color--neutro600 mb--0">Consulta indicadores sobre la evolución y distribución de los recursos identificados en el Anexo Transversal 30 del Presupuesto de Egresos de la Federación.</p>
                </div>
                <div class="columna__12 columna__4--md texto--derecha--md">
                    <a href="<?php echo esc_url( sprintf( 'https://docs.google.com/spreadsheets/d/%s/export?format=xlsx', SESNA_ATA_SHEET_ID ) ); ?>"
                       class="boton__primario boton--100sm"
                       download="Datos-procesados-Anexo-Transversal-2021-2026.xlsx">
                        <?= sesna_render_snd_svg_icon('snd-download', 'icono--16') ?> Descargar base de datos
                    </a>
                </div>
            </div>

            <div class="pna-pres-panel">

            <!-- Fila 1: Evolución presupuestal + Instituciones -->
            <div class="reticulaGrid__12 mb--24">

                <!-- Gráfica 1: Evolución presupuestal -->
                <div class="columna__12 columna__6--lg">
                    <div class="pna-pres-subcard pna-chart-card">
                        <h3 class="sh1b color--neutro800 mb--4">Evolución presupuestal del Anexo Transversal en materia anticorrupción (2021–2026)</h3>
                        <p class="b1r mb--16">(millones de pesos)</p>
                        <div class="pna-chart-wrap">
                            <canvas id="chartMontos" height="220"></canvas>
                        </div>
                        <p class="b1r mt--8 mb--8">Fuente: Anexo Transversal en materia anticorrupción.</p>
                        <div id="ata-hint-montos" class="mensajeInformativo mensajeInformativo--informativo mt--8" tabindex="0" role="note" aria-roledescription="alerta" aria-labelledby="ata-hint-montos">
                            Pasa el cursor sobre cada barra para ver el monto exacto.
                        </div>
                    </div>
                </div>

                <!-- Gráfica 2: Instituciones participantes -->
                <div class="columna__12 columna__6--lg">
                    <div class="pna-pres-subcard pna-chart-card">
                        <h3 class="sh1b color--neutro800 mb--4">Instituciones participantes del Anexo Transversal en materia anticorrupción (2021–2026)</h3>
                        <p class="b1r mb--16">(número de instituciones)</p>
                        <div class="pna-chart-wrap">
                            <canvas id="chartInstituciones" height="160"></canvas>
                        </div>
                        <p class="b1r mt--8 mb--0">Fuente: Anexo Transversal en materia anticorrupción.</p>

                        <!-- Toggle de instituciones por año -->
                        <?php
                        $ata_instituciones    = sesna_obtener_datos_instituciones_ata();
                        $ata_instituciones_por_anio = $ata_instituciones['por_anio'];
                        $ata_totales          = $ata_instituciones['totales'];
                        $anios_inst = array_keys($ata_instituciones_por_anio);
                        $primer_anio = $anios_inst[0];
                        ?>
                        <div class="mt--16">
                            <button type="button"
                                    class="boton__secundario pna-inst-toggle"
                                    id="btnVerInstituciones"
                                    aria-expanded="false"
                                    aria-controls="listaInstituciones">
                                <span class="muestra--flex-linea align-items-center gap--8"><?= sesna_render_snd_svg_icon('snd-building', 'icono--16') ?> Ver instituciones participantes por año</span>
                                <span id="iconVerInstituciones" class="muestra--flex-linea align-items-center"><?= sesna_render_snd_svg_icon('snd-chevron--down', 'icono--16 fin-acc-chevron') ?></span>
                            </button>
                            <div id="listaInstituciones" class="pna-inst-box muestra--ninguno">
                                <!-- Selector de año -->
                                <div class="muestra--flex flex-wrap-wrap gap--8 mb--16" role="group" aria-label="Filtrar instituciones por año">
                                    <?php foreach ( $anios_inst as $anio ) : ?>
                                    <button type="button"
                                            class="inst-anio-btn b1sb <?php echo $anio === $primer_anio ? 'active' : ''; ?>"
                                            data-anio="<?php echo esc_attr($anio); ?>"
                                            aria-pressed="<?php echo $anio === $primer_anio ? 'true' : 'false'; ?>">
                                        <?php echo esc_html($anio); ?>
                                    </button>
                                    <?php endforeach; ?>
                                </div>
                                <!-- Lista del año seleccionado -->
                                <?php foreach ( $ata_instituciones_por_anio as $anio => $lista ) : ?>
                                <div class="inst-panel <?php echo $anio === $primer_anio ? '' : 'muestra--ninguno'; ?>" data-anio="<?php echo esc_attr($anio); ?>">
                                    <p class="sdsb color--pguinda600 mb--8">
                                        <?php echo intval($ata_totales[$anio]); ?> instituciones participantes
                                    </p>
                                    <div class="reticulaGrid__12 gap--4">
                                        <?php foreach ( $lista as $inst ) : ?>
                                        <div class="columna__12 columna__6--sm">
                                            <span class="muestra--flex align-items-center gap--4 sdr color--neutro700">
                                                <?= sesna_render_snd_svg_icon('snd-dot-mark', 'icono--16 color--pguinda600 flex-shrink-0') ?><?php echo esc_html( $inst ); ?>
                                            </span>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

            </div><!-- /fila 1 -->

            <!-- Fila 2: Capítulos + Eje-Objetivo -->
            <div class="reticulaGrid__12">

                <!-- Gráfica 3: Alineación por Capítulo -->
                <div class="columna__12 columna__6--lg">
                    <div class="pna-pres-subcard pna-chart-card">
                        <h3 class="sh1b color--neutro800 mb--4">Alineación porcentual por Capítulo de Clasificación del Gasto (2021–2026)</h3>
                        <p class="b1r mb--16">(%)</p>
                        <div class="pna-chart-wrap">
                            <canvas id="chartCapitulos" height="220"></canvas>
                        </div>
                        <p class="b1r mt--8 mb--8">Fuente: Anexo Transversal en materia anticorrupción.</p>
                        <div id="ata-hint-capitulos" class="mensajeInformativo mensajeInformativo--informativo mt--8" tabindex="0" role="note" aria-roledescription="alerta" aria-labelledby="ata-hint-capitulos">
                            Pasa el cursor sobre cada segmento para ver la descripción.
                        </div>
                        <!-- Tooltip de descripción -->
                        <div id="capTooltip" class="pna-cap-tooltip muestra--ninguno" role="status">
                            <strong id="capTooltipTitulo" class="dblock mb--4 b1sb color--pguinda600"></strong>
                            <span id="capTooltipDesc" class="b1r"></span>
                        </div>
                    </div>
                </div>

                <!-- Gráfica 4: Monto por Eje-Objetivo -->
                <div class="columna__12 columna__6--lg">
                    <div class="pna-pres-subcard pna-chart-card">
                        <h3 class="sh1b color--neutro800 mb--4">Monto de presupuesto asignado por Eje (2021–2025)</h3>
                        <p class="b1r mb--16">(millones de pesos)</p>
                        <div id="ejesToggles" class="muestra--flex flex-wrap-wrap justify-content-center gap--8 mb--16" role="group" aria-label="Activar o desactivar ejes en la gráfica"></div>
                        <div class="pna-chart-wrap">
                            <canvas id="chartEjes" height="220"></canvas>
                        </div>
                        <p class="b1r mt--8 mb--8">Fuente: Anexo Transversal en materia anticorrupción.</p>
                        <div id="ata-hint-ejes" class="mensajeInformativo mensajeInformativo--informativo mt--8" tabindex="0" role="note" aria-roledescription="alerta" aria-labelledby="ata-hint-ejes">
                            Pasa el cursor para ver el detalle. Activa o desactiva cada eje para comparar sus tendencias.
                        </div>
                        <p class="b1it color--neutro600 mt--12 mb--0">
                            La información correspondiente al ejercicio 2026 no se incluye en esta visualización debido a un cambio en la metodología de alineación presupuestaria.
                        </p>
                    </div>
                </div>

            </div><!-- /fila 2 -->

            </div><!-- /.pna-pres-panel -->
        </div>
    </section>

<?php
/*
 * Datos dinámicos para script/presupuestacion.js (gráficas Chart.js y descarga ZIP).
 * El script se registra en inc/enqueue.php; aquí solo se calculan y se le inyectan.
 */
$ata_presupuesto = sesna_obtener_datos_presupuesto_ata();

$inst_totales_anios = array_keys( $ata_totales );
$inst_totales_vals  = array();
foreach ( $inst_totales_anios as $anio_total ) {
    $inst_totales_vals[] = intval( $ata_totales[ $anio_total ] );
}

$ata_capitulos = sesna_obtener_datos_capitulos_ata();
$cap_label_map = array( '1000' => 'Cap. 1000', '2000' => 'Cap. 2000', '3000' => 'Cap. 3000', '4000' => 'Cap. 4000', '5000' => 'Cap. 5000', '6000' => 'Cap. 6000' );
$cap_labels    = array();
$cap_datos     = array();
foreach ( $ata_capitulos['datos'] as $cap_key => $cap_vals ) {
    $cap_labels[] = isset( $cap_label_map[ $cap_key ] ) ? $cap_label_map[ $cap_key ] : $cap_key;
    $cap_datos[]  = $cap_vals;
}

$ata_ejes = sesna_obtener_datos_ejes_ata();

wp_localize_script( 'sesna-presupuestacion', 'sesnaPresupuestacion', array(
    'aniosPresupuesto'     => $ata_presupuesto['anios'],
    'montosPresupuesto'    => $ata_presupuesto['montos'],
    'aniosInstituciones'   => $inst_totales_anios,
    'totalesInstituciones' => $inst_totales_vals,
    'aniosCapitulos'       => $ata_capitulos['anios'],
    'capLabels'            => $cap_labels,
    'capDatos'             => $cap_datos,
    'aniosEje'             => $ata_ejes['anios'],
    'ejeDatos'             => $ata_ejes['datos'],
    'ajaxUrl'              => esc_url( admin_url( 'admin-ajax.php' ) ),
    'iconoZip'             => sesna_render_snd_svg_icon( 'snd-recently-viewed', 'icono--16' ),
) );
?>

    <!-- BLOQUE 4: Consulta por entidad federativa -->
    <section class="pb--48">
        <div class="contenedor">
            <h2 class="h2b patria color--pguinda600 mb--16">Consulta por entidad federativa</h2>

            <div class="pna-pres-panel">

                <div class="reticulaGrid__12 align-items-center">
                    <!-- Col 1: Ícono representativo -->
                    <div class="columna__12 columna__2--md muestra--flex justify-content-center">
                        <div class="pna-entidad-icon" aria-hidden="true">
                            <?= sesna_render_snd_svg_icon('snd-map', 'icono--32 color--pguinda600') ?>
                        </div>
                    </div>

                    <!-- Col 2: Descripción -->
                    <div class="columna__12 columna__7--md">
                        <p class="b1r color--neutro700 mb--8 texto--justify">
                            La información del Anexo Transversal 30 en materia anticorrupción por entidad federativa puede consultarse en la <strong class="b1sb">Dimensión de Presupuesto del Sistema de Seguimiento de la Política Nacional Anticorrupción.</strong>
                        </p>
                        <p class="b1r color--neutro600 mb--0 texto--justify">
                            Selecciona la entidad de tu interés para conocer la información disponible.
                        </p>
                    </div>

                    <!-- Col 3: Botón -->
                    <div class="columna__12 columna__3--md pna-entidad-cta-wrap">
                        <a href="https://www.sna.org.mx/sistemas-estatales-anticorrupcion/"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="Consultar información por entidad federativa en el Sistema de Seguimiento de la Política Nacional Anticorrupción (abre en nueva ventana)"
                           class="boton__primario boton--wrap pna-entidad-cta">
                            <?= sesna_render_snd_svg_icon('snd-launch', 'icono--20 flex-shrink-0') ?>
                            Consultar información por entidad federativa
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

<?php get_template_part('template-parts/visor-pdf'); ?>

<?php get_footer(); ?>
