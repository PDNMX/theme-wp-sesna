<?php
/**
 * Template Name: Contrataciones Públicas
 * Template Post Type: page
 *
 * @package sesna
 */
get_header();
?>

<div class="page-contrataciones front-page-bg">

    <!-- ── Breadcrumb ─────────────────────────────────────────── -->
    <?php get_template_part( 'template-parts/ui/breadcrumb', null, array(
        'items' => array(
            array( 'label' => 'Acciones y Programas', 'url' => home_url('/acciones-y-programas/') ),
            array( 'label' => 'Riesgos e Inteligencia Anticorrupción', 'url' => home_url('/acciones-y-programas/riesgos-e-inteligencia-anticorrupcion/') ),
            array( 'label' => 'Contrataciones públicas' ),
        ),
    ) ); ?>

    <!-- ── Hero ──────────────────────────────────────────────── -->
    <section class="sesna-page-hero">
        <div class="contenedor">
            <div class="reticulaGrid__12 align-items-center gap--32">

                <!-- Card ilustración -->
                <div class="columna__12 columna__5--md columna__4--lg">
                    <div class="cp-hero-card">
                        <div class="cp-hero-card__img">
                            <?= sesna_render_snd_svg_icon('snd-list', 'cp-hero-card__icon-main') ?>
                            <?= sesna_render_snd_svg_icon('snd-building', 'cp-hero-card__icon-sub') ?>
                        </div>
                        <div class="cp-hero-card__body">
                            <h2 class="cp-hero-card__title">Contrataciones Públicas</h2>
                            <p class="cp-hero-card__subtitle">Análisis y prevención de riesgos de corrupción</p>
                        </div>
                    </div>
                </div>

                <!-- Texto descriptivo -->
                <div class="columna__12 columna__7--md columna__8--lg posicion--relativa z--1">
                    <h1 class="h1b patria color--pguinda900">Contrataciones públicas</h1>
                    <div class="hero-separator"></div>
                    <p class="sh1r mb--16" style="max-width: 600px;">El macroproceso de contrataciones públicas no es sencillo, ya que en él intervienen múltiples subprocesos y actividades específicas. En ese sentido, la implementación de actividades de mejora y control deben estar presentes en múltiples aristas del procedimiento, para asegurar un cambio integral, que permita fortalecerlos, con el fin de mejorar la calidad del gasto, promover la competencia y estimular la transparencia.</p>
                    <p class="sh1r mb--0" style="max-width: 600px;">Para contribuir con lo anterior se han elaborado los siguientes recursos:</p>
                </div>

            </div>
        </div>
    </section>

    <!-- ── Recursos disponibles ──────────────────────────────── -->
    <section class="cp-recursos py--24 pb--48">
        <div class="contenedor">

            <!-- Encabezado de sección -->
            <div class="cp-recursos__header mb--24">
                <div class="reticulaFlex align-items-center gap--16">
                    <div class="cp-recursos__icono-box">
                        <?= sesna_render_snd_svg_icon('snd-folder') ?>
                    </div>
                    <div>
                        <h2 class="cp-recursos__titulo mb--0">Recursos disponibles</h2>
                        <div class="cp-recursos__linea"></div>
                    </div>
                </div>
            </div>

            <!-- Lista de documentos -->
            <div class="cp-docs-lista">

                <?php
                $documentos = [
                    [
                        'badge'       => 'Documento técnico',
                        'titulo'      => 'Análisis normativo nacional contrataciones públicas SESNA',
                        'descripcion' => 'Análisis del marco normativo aplicable a las contrataciones públicas en México, con enfoque en riesgos de corrupción y áreas de oportunidad.',
                        'anio'        => '2025',
                        'formato'     => 'PDF',
                        'paginas'     => '45 págs.',
                        'color'       => 'burgundi',
                        'url_ver'     => '#',
                        'url_pdf'     => '#',
                    ],
                    [
                        'badge'       => 'Documento técnico',
                        'titulo'      => 'Análisis normativo nacional obra pública',
                        'descripcion' => 'Revisión y análisis del marco normativo en materia de obra pública, identificando riesgos de corrupción y buenas prácticas para su mitigación.',
                        'anio'        => '2025',
                        'formato'     => 'PDF',
                        'paginas'     => '38 págs.',
                        'color'       => 'teal',
                        'url_ver'     => '#',
                        'url_pdf'     => '#',
                    ],
                    [
                        'badge'       => 'Documento técnico',
                        'titulo'      => 'Propuesta de variables estratégicas para el seguimiento de las contrataciones públicas en México',
                        'descripcion' => 'Propuesta de variables e indicadores clave para el seguimiento y monitoreo de contrataciones públicas, orientadas a la detección temprana de riesgos.',
                        'anio'        => '2025',
                        'formato'     => 'PDF',
                        'paginas'     => '52 págs.',
                        'color'       => 'negro',
                        'url_ver'     => '#',
                        'url_pdf'     => '#',
                    ],
                ];
                foreach ( $documentos as $doc ) : ?>

                <div class="cp-doc-item">

                    <!-- Thumbnail del documento -->
                    <div class="cp-doc-thumb cp-doc-thumb--<?php echo esc_attr($doc['color']); ?>">
                        <div class="cp-doc-thumb__logo">
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/img/home_v2/icon_logo_sesna.png' ); ?>" alt="SESNA" style="max-width: 38px; max-height: 22px; object-fit: contain; filter: brightness(0) invert(1);">
                        </div>
                        <p class="cp-doc-thumb__nombre"><?php echo esc_html($doc['titulo']); ?></p>
                    </div>

                    <!-- Info del documento -->
                    <div class="cp-doc-info">
                        <span class="insignia-borde insignia-guinda mb--4"><?php echo esc_html($doc['badge']); ?></span>
                        <h3 class="cp-doc-titulo"><?php echo esc_html($doc['titulo']); ?></h3>
                        <p class="cp-doc-desc"><?php echo esc_html($doc['descripcion']); ?></p>
                        <div class="cp-doc-meta">
                            <span><?= sesna_render_snd_svg_icon('snd-calendar', 'icono--16') ?> <?php echo esc_html($doc['anio']); ?></span>
                            <span class="cp-doc-meta__sep">·</span>
                            <span><?= sesna_render_snd_svg_icon('snd-document', 'icono--16') ?> <?php echo esc_html($doc['formato']); ?></span>
                            <span class="cp-doc-meta__sep">·</span>
                            <span><?php echo esc_html($doc['paginas']); ?></span>
                        </div>
                    </div>

                    <!-- Acciones -->
                    <div class="cp-doc-acciones">
                        <a href="<?php echo esc_url($doc['url_ver']); ?>" class="boton__secundario" target="_blank" rel="noopener">
                            <?= sesna_render_snd_svg_icon('snd-screen', 'icono--16') ?> Ver documento
                        </a>
                        <a href="<?php echo esc_url($doc['url_pdf']); ?>" class="boton__primario" target="_blank" rel="noopener" download>
                            <?= sesna_render_snd_svg_icon('snd-download', 'icono--16') ?> Descargar PDF
                        </a>
                    </div>

                </div>

                <?php endforeach; ?>

            </div><!-- /.cp-docs-lista -->

        </div>
    </section>

    <!-- ── Nota informativa ──────────────────────────────────── -->
    <div class="cp-nota pb--48">
        <div class="contenedor">
            <div class="cp-nota__inner fondo--azul100">
                <?= sesna_render_snd_svg_icon('snd-information', 'icono--20 cp-nota__icono color--azul500') ?>
                <p class="cp-nota__texto b1r color--azul500 mb--0">Estos recursos forman parte del trabajo técnico de la SESNA para fortalecer la integridad en los procesos de contratación pública y prevenir riesgos de corrupción.</p>
            </div>
        </div>
    </div>

</div><!-- /.page-contrataciones -->

<?php get_footer(); ?>
