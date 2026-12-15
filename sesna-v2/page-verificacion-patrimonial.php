<?php
/**
 * Template Name: Verificación Patrimonial
 * Template Post Type: page
 *
 * @package sesna
 */
get_header();
?>

<div class="page-verificacion front-page-bg">

    <!-- ── Breadcrumb ─────────────────────────────────────────── -->
    <?php get_template_part( 'template-parts/ui/breadcrumb', null, array(
        'items' => array(
            array( 'label' => 'Acciones y Programas', 'url' => home_url('/acciones-y-programas/') ),
            array( 'label' => 'Riesgos e Inteligencia Anticorrupción', 'url' => home_url('/acciones-y-programas/riesgos-e-inteligencia-anticorrupcion/') ),
            array( 'label' => 'Verificación Patrimonial' ),
        ),
    ) ); ?>

    <!-- ── Hero ──────────────────────────────────────────────── -->
    <section class="sesna-page-hero">
        <div class="contenedor">
            <div class="reticulaGrid__12 align-items-start gap--24">

                <!-- Izquierda: texto -->
                <div class="columna__12 columna__8--md columna__6--lg position-relative z-1">
                    <span class="vp-hero__badge mb--8 sh0b">Herramienta Especializada</span>
                    <h1 class="h1b patria color--pguinda900">Generador de muestras aleatorio</h1>
                    <p class="vp-hero__subtitle sh1b mb--16">Verificación patrimonial</p>
                    <div class="hero-separator"></div>
                    <p class="sh1r">Herramienta para apoyar ejercicios de verificación patrimonial mediante la generación automatizada de muestras, con base en criterios técnicos y parámetros normativos.</p>
                </div>

                <!-- Derecha: imagen laptop -->
                <div class="columna__12 columna__6--lg text-center">
                    <div class="vp-hero__img-wrapper">
                        <img src="<?php echo esc_url( get_theme_file_uri('/img/verificacion/laptop-gm.png') ); ?>"
                             alt="Generador de Muestras Aleatorio"
                             class="vp-hero__img img-fluid"
                             onerror="this.parentElement.classList.add('vp-hero__img-placeholder')">
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ── Funcionalidades principales ───────────────────────── -->
    <section class="vp-funcionalidades py--24">
        <div class="contenedor">
            <div class="vp-func-box">

            <h2 class="text-center h2b patria vp-func-box__title mb--24">
                Funcionalidades principales
            </h2>

            <div class="vp-func-row">

                <div class="vp-func-item">
                    <div class="vp-func-item__icon">
                        <?= sesna_render_snd_svg_icon('snd-tag', 'icono--24') ?>
                    </div>
                    <div class="vp-func-item__text">
                        <h3 class="vp-func-item__title b1b">Generación automatizada</h3>
                        <p class="vp-func-item__desc">Realiza muestreos aleatorios simples con base en parámetros definidos y criterios normativos.</p>
                    </div>
                </div>

                <div class="vp-func-sep">|</div>

                <div class="vp-func-item">
                    <div class="vp-func-item__icon">
                        <?= sesna_render_snd_svg_icon('snd-security', 'icono--24') ?>
                    </div>
                    <div class="vp-func-item__text">
                        <h3 class="vp-func-item__title b1b">Apoyo a la verificación</h3>
                        <p class="vp-func-item__desc">Facilita la identificación de casos para la verificación patrimonial y de intereses.</p>
                    </div>
                </div>

                <div class="vp-func-sep">|</div>

                <div class="vp-func-item">
                    <div class="vp-func-item__icon">
                        <?= sesna_render_snd_svg_icon('snd-document', 'icono--24') ?>
                    </div>
                    <div class="vp-func-item__text">
                        <h3 class="vp-func-item__title b1b">Criterios técnicos</h3>
                        <p class="vp-func-item__desc">Basado en lineamientos normativos y metodologías estandarizadas.</p>
                    </div>
                </div>

            </div>

            <!-- CTA -->
            <div class="text-center mt--48 pt--8">
                <a href="#" class="boton__primario boton--grande" target="_blank" title="El enlace abre en ventana nueva" rel="noopener">
                    <?= sesna_render_snd_svg_icon('snd-screen', 'icono--20') ?>
                    Acceder a la herramienta
                    <?= sesna_render_snd_svg_icon('snd-launch', 'icono--16') ?>
                </a>
            </div>

            </div><!-- /.vp-func-box -->
        </div>
    </section>

    <!-- ── Recursos metodológicos ─────────────────────────────── -->
    <section class="cp-recursos py--24 pb--48">
        <div class="contenedor">

            <div class="cp-recursos__header mb--24">
                <div class="reticulaFlex align-items-center gap--16">
                    <div class="cp-recursos__icono-box">
                        <?= sesna_render_snd_svg_icon('snd-folder', 'icono--24') ?>
                    </div>
                    <div>
                        <h2 class="cp-recursos__titulo h2b patria mb--0">Recursos metodológicos</h2>
                        <div class="cp-recursos__linea"></div>
                    </div>
                </div>
            </div>

            <div class="cp-docs-lista">

                <?php
                $documentos = [
                    [
                        'badge'       => 'Documento técnico',
                        'titulo'      => 'Nota técnica normativa del procedimiento de verificación evolución patrimonial',
                        'descripcion' => 'Documento que establece el marco normativo y procedimental para la verificación de la evolución patrimonial y de intereses en el servicio público.',
                        'anio'        => '2025',
                        'formato'     => 'PDF',
                        'paginas'     => '28 págs.',
                        'color'       => 'teal',
                        'url_ver'     => '#',
                        'url_pdf'     => '#',
                    ],
                    [
                        'badge'       => 'Documento técnico',
                        'titulo'      => 'Nota Elementos Técnicos del GM',
                        'descripcion' => 'Describe los elementos técnicos y parámetros utilizados en el Generador de Muestras (GM) para la selección aleatoria y la integridad del proceso.',
                        'anio'        => '2025',
                        'formato'     => 'PDF',
                        'paginas'     => '18 págs.',
                        'color'       => 'negro',
                        'url_ver'     => '#',
                        'url_pdf'     => '#',
                    ],
                    [
                        'badge'       => 'Documento técnico',
                        'titulo'      => 'Guía de funcionamiento',
                        'descripcion' => 'Guía práctica para el uso del Generador de Muestras Aleatorio, incluye instrucciones, roles y buenas prácticas.',
                        'anio'        => '2025',
                        'formato'     => 'PDF',
                        'paginas'     => '34 págs.',
                        'color'       => 'negro',
                        'url_ver'     => '#',
                        'url_pdf'     => '#',
                    ],
                ];
                foreach ( $documentos as $doc ) : ?>

                <div class="cp-doc-item">
                    <div class="cp-doc-thumb cp-doc-thumb--<?php echo esc_attr($doc['color']); ?>">
                        <div class="cp-doc-thumb__logo"><?= sesna_render_snd_svg_icon('snd-security', 'icono--24') ?> SESNA</div>
                        <p class="cp-doc-thumb__nombre"><?php echo esc_html($doc['titulo']); ?></p>
                        <div class="cp-doc-thumb__footer">
                            <span>DOCUMENTO<br>TÉCNICO</span>
                            <span><?php echo esc_html($doc['anio']); ?></span>
                        </div>
                    </div>
                    <div class="cp-doc-info">
                        <span class="insignia-borde insignia-guinda mb--4"><?php echo esc_html($doc['badge']); ?></span>
                        <h3 class="cp-doc-titulo"><?php echo esc_html($doc['titulo']); ?></h3>
                        <p class="cp-doc-desc"><?php echo esc_html($doc['descripcion']); ?></p>
                        <div class="cp-doc-meta">
                            <span><?= sesna_render_snd_svg_icon('snd-calendar', 'icono--16') ?> <?php echo esc_html($doc['anio']); ?></span>
                            <span class="cp-doc-meta__sep">·</span>
                            <span><?= sesna_render_snd_svg_icon('snd-document', 'icono--24') ?> <?php echo esc_html($doc['formato']); ?></span>
                            <span class="cp-doc-meta__sep">·</span>
                            <span><?php echo esc_html($doc['paginas']); ?></span>
                        </div>
                    </div>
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

            </div>

        </div>
    </section>

    <!-- ── Nota informativa ──────────────────────────────────── -->
    <div class="cp-nota pb--48">
        <div class="contenedor">
            <div class="cp-nota__inner fondo--azul100">
                <?= sesna_render_snd_svg_icon('snd-information', 'icono--20 cp-nota__icono color--azul500') ?>
                <p class="cp-nota__texto b1r color--azul500 mb--0">Esta herramienta y los documentos asociados forman parte del trabajo técnico de la SESNA para fortalecer la integridad en el servicio público y prevenir riesgos de corrupción.</p>
            </div>
        </div>
    </div>

</div><!-- /.page-verificacion -->

<?php get_footer(); ?>
