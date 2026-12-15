<?php
/**
 * Template Name: Riesgos e Inteligencia
 * Homologada al Sistema Nacional de Diseño (SND v1.0.0 — Tema Guinda)
 *
 * @package sesna
 */

get_header();

$ri_cards = array(
    'contrataciones' => array(
        'id'     => 'contrataciones',
        'target' => '#sec-contrataciones',
        'hash'   => 'contrataciones',
        'title'  => 'Contrataciones públicas',
        'img'    => 'contrataciones.png',
        'desc'   => 'Estudios y propuestas metodológicas orientadas a identificar riesgos de corrupción y fortalecer la integridad en los procesos de contratación pública.',
    ),
    'conflicto' => array(
        'id'     => 'conflicto',
        'target' => '#sec-conflicto',
        'hash'   => 'conflicto',
        'title'  => 'Conflicto de interés',
        'img'    => 'conflicto_de_interes.png',
        'desc'   => 'Documentos técnicos para la prevención, detección y atención de conflictos de interés.',
    ),
    'verificacion' => array(
        'id'     => 'verificacion',
        'target' => '#sec-verificacion',
        'hash'   => 'verificacion',
        'title'  => 'Verificación patrimonial',
        'img'    => 'verificacion_patrimonial.png',
        'desc'   => 'Documentos técnicos y herramientas que facilitan el proceso de verificación patrimonial.',
    ),
    'deporte' => array(
        'id'     => 'deporte',
        'target' => '#sec-deporte',
        'hash'   => 'deporte',
        'title'  => 'Deporte',
        'img'    => 'deporte.png',
        'desc'   => 'Herramientas y guías para fortalecer la integridad en el sector deportivo.',
    ),
);
?>

<div class="page-riesgos-inteligencia front-page-bg">

    <!-- Breadcrumb -->
    <?php get_template_part( 'template-parts/ui/breadcrumb', null, array(
        'items' => array(
            array( 'label' => 'Acciones y Programas', 'url' => home_url('/acciones-y-programas/') ),
            array( 'label' => 'Riesgos e Inteligencia Anticorrupción' ),
        ),
    ) ); ?>

    <!-- Hero Banner -->
    <section class="sesna-page-hero">
        <div class="contenedor">
            <div class="reticulaGrid__12 align-items-center">
                <div class="columna__12 columna__8--md columna__6--lg posicion--relativa z--1">
                    <h1 class="h1b patria color--pguinda600">Riesgos e <br>Inteligencia Anticorrupción</h1>
                    <p class="sh1r texto--justify">
                        Elaboramos propuestas de metodologías, herramientas y estudios especializados en materia de análisis, gestión y mitigación de riesgos de corrupción.
                    </p>
                </div>
                <div class="columna__12 columna__4--md columna__6--lg muestra--ninguno muestra--flex--md align-items-center justify-content-flex-end posicion--relativa">
                    <img src="<?php echo esc_url( get_template_directory_uri() . '/img/heroes_section/' . rawurlencode('Riegos e Inteligencia Encabezado.png') ); ?>"
                         alt="Riesgos e Inteligencia Anticorrupción"
                         class="sesna-hero__img"
                         loading="eager">
                </div>
            </div>
        </div>
    </section>

    <!-- Documentos Section -->
    <section class="contenedor mb--48">
        <h2 class="h2b patria color--pguinda600 mb--8">Documentos</h2>

        <!-- Texto descriptivo -->
        <p class="sh1r color--neutro600 mb--0">
            Consulta los estudios, análisis y herramientas desarrolladas.
        </p>

        <div class="reticulaGrid__12 pt--24" id="ri-cards-grid" role="tablist" aria-label="Categorías de documentos de Riesgos e Inteligencia Anticorrupción">
            <?php foreach ( $ri_cards as $key => $card ) : ?>
                <div class="columna__12 columna__6--md columna__3--lg" role="presentation">
                    <?php get_template_part( 'template-parts/ui/card', null, array(
                        'href'     => '#' . $card['hash'],
                        'title'    => $card['title'],
                        'text'     => $card['desc'],
                        'icon_img' => get_template_directory_uri() . '/img/dgria/' . rawurlencode( $card['img'] ),
                        'icon_alt' => '',
                        'action'   => array( 'type' => 'link', 'label' => 'Consultar' ),
                        'class'    => 'sna-tab-trigger',
                        'attrs'    => array(
                            'id'            => 'ri-card-' . $key,
                            'data-target'   => $card['target'],
                            'data-hash'     => $card['hash'],
                            'role'          => 'tab',
                            'aria-controls' => ltrim( $card['target'], '#' ),
                            'aria-selected' => 'false',
                        ),
                    ) ); ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- CONTENEDORES DINÁMICOS -->
    <div id="dinamic-content-wrapper" class="contenedor mt--48 mb--48 pt--24 borde--superior muestra--ninguno">

        <div id="sec-contrataciones" class="dinamic-section muestra--ninguno" role="tabpanel" aria-labelledby="ri-card-contrataciones">
            <!-- Texto descriptivo -->
            <div class="fila">
                <div class="columna__12 posicion--relativa z--1">
                    <h2 class="h2b patria color--pguinda600">Contrataciones públicas</h2>
                    <p class="sh1r mb--16 texto--justify">Las contrataciones públicas involucran distintas etapas, actividades y actores, por lo que es necesario contar con mecanismos para dar seguimiento e identificar posibles riesgos de corrupción. Para contribuir a estos objetivos, se han elaborado los siguientes análisis y propuestas metodológicas:</p>
                </div>
            </div>

            <!-- ── Recursos disponibles ──────────────────────────────── -->
            <section class="py--24 pb--48">

                <!-- Encabezado de sección -->
                <div class="mb--24">
                    <h2 class="h2b patria color--pguinda600 mb--0">Recursos disponibles</h2>
                </div>

                <!-- Lista de documentos -->
                <div class="cp-docs-lista">

                    <?php
                    $recursos_contrataciones = sesna_get_recursos_por_seccion('contrataciones');
                    foreach ( $recursos_contrataciones as $recurso ) :
                        sesna_render_recurso_card( $recurso );
                    endforeach;
                    ?>

                </div><!-- /.cp-docs-lista -->

            </section>

            <!-- ── Mensaje informativo SND v1.0.0 ──────────────────── -->
            <div id="ri-contrataciones-nota-msg" class="mensajeInformativo mensajeInformativo--informativo mb--48" tabindex="0" role="note" aria-roledescription="alerta" aria-labelledby="ri-contrataciones-nota-msg">
                Estos recursos forman parte del trabajo técnico de la SESNA para fortalecer la integridad en los procesos de contratación pública y prevenir riesgos de corrupción.
            </div>
        </div>

        <div id="sec-verificacion" class="dinamic-section muestra--ninguno" role="tabpanel" aria-labelledby="ri-card-verificacion">
            <!-- Texto descriptivo -->
            <div class="fila">
                <div class="columna__12 posicion--relativa z--1">
                    <h2 class="h2b patria color--pguinda600">Verificación patrimonial</h2>
                    <p class="sh1r mb--16 texto--justify">Es una actividad central para identificar posibles inconsistencias en las declaraciones patrimoniales de las personas servidoras públicas y prevenir riesgos de corrupción. Para llevar a cabo la verificación se necesita contar con información confiable y herramientas que permitan analizar las declaraciones.</p>
                    <p class="sh1r mb--16 texto--justify">Con el propósito de apoyar a algunas de estas tareas, se han desarrollado los siguientes estudios, análisis y herramientas:</p>
                </div>
            </div>

            <!-- ── Recursos metodológicos ─────────────────────────────── -->
            <section class="py--24 pb--48">

                <div class="mb--24">
                    <h2 class="h2b patria color--pguinda600 mb--0">Recursos metodológicos</h2>
                </div>

                <?php
                $recursos_verificacion     = sesna_get_recursos_por_seccion('verificacion');
                $subsecciones_verificacion = array();
                foreach ( $recursos_verificacion as $recurso ) {
                    $nombre_subseccion = get_post_meta( $recurso->ID, '_sesna_recurso_subseccion', true );
                    if ( ! empty( $nombre_subseccion ) && ! in_array( $nombre_subseccion, $subsecciones_verificacion, true ) ) {
                        $subsecciones_verificacion[] = $nombre_subseccion;
                    }
                }
                ?>

                <!-- Filtro por subsección (Píldoras SND v1.0.0) -->
                <?php if ( ! empty( $subsecciones_verificacion ) ) : ?>
                <div class="pildora__grupo cp-subsec-filtros" id="vp-metodologicos-filtros" role="group" aria-label="Filtrar por subsección">
                    <?php foreach ( $subsecciones_verificacion as $indice => $nombre_subseccion ) : ?>
                    <button type="button" class="pildora cp-subsec-chip<?php echo $indice === 0 ? ' is-active' : ''; ?>" aria-pressed="<?php echo $indice === 0 ? 'true' : 'false'; ?>" data-filter="<?php echo esc_attr( $nombre_subseccion ); ?>"><?php echo esc_html( $nombre_subseccion ); ?></button>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <div class="cp-docs-lista" id="vp-metodologicos-lista">

                    <?php foreach ( $recursos_verificacion as $recurso ) :
                        sesna_render_recurso_card( $recurso );
                        if ( $recurso->ID === 12299 ) : ?>
                    <!-- Enlace externo (no es un documento): herramienta ALEA -->
                    <div class="cp-subsec-enlace" data-subseccion="ALEA, Muestreo Aleatorio Simple">
                        <div class="cp-subsec-enlace__icono">
                            <?= sesna_render_snd_svg_icon('snd-launch', 'icono--24') ?>
                        </div>
                        <div class="cp-subsec-enlace__texto">
                            <span class="insignia-borde insignia-guinda mb--4">Herramienta</span>
                            <p class="cp-subsec-enlace__titulo b1sb color--neutro800">ALEA, Muestreo Aleatorio Simple</p>
                        </div>
                        <a href="https://alea.sesna.gob.mx" class="boton__primario" target="_blank" rel="noopener" aria-label="Visitar sitio ALEA, Muestreo Aleatorio Simple (se abre en pestaña nueva)">
                            <?= sesna_render_snd_svg_icon('snd-launch', 'icono--16') ?> Visitar sitio
                        </a>
                    </div>
                        <?php endif;
                    endforeach; ?>
                </div>

            </section>

            <!-- ── Mensaje informativo SND v1.0.0 ──────────────────── -->
            <div id="ri-verificacion-nota-msg" class="mensajeInformativo mensajeInformativo--informativo mb--48" tabindex="0" role="note" aria-roledescription="alerta" aria-labelledby="ri-verificacion-nota-msg">
                Esta herramienta y los documentos asociados forman parte del trabajo técnico de la SESNA para fortalecer la integridad en el servicio público y prevenir riesgos de corrupción.
            </div>
        </div>

        <?php
        $recursos_conflicto = sesna_get_recursos_por_seccion('conflicto');
        ?>
        <div id="sec-conflicto" class="dinamic-section muestra--ninguno" role="tabpanel" aria-labelledby="ri-card-conflicto">
            <!-- Texto descriptivo -->
            <div class="fila">
                <div class="columna__12 posicion--relativa z--1">
                    <h2 class="h2b patria color--pguinda600">Conflicto de interés</h2>
                    <p class="sh1r mb--16 texto--justify">El conflicto de interés consiste en aquellas situaciones en las que el criterio de las personas servidoras públicas está influenciado por intereses particulares y, por lo tanto, hay una posibilidad de que su desempeño sea imparcial.</p>
                </div>
            </div>

            <?php if ( ! empty( $recursos_conflicto ) ) : ?>
            <section class="py--24 pb--48">

                <div class="mb--24">
                    <h2 class="h2b patria color--pguinda600 mb--0">Recursos disponibles</h2>
                </div>

                <div class="cp-docs-lista">
                    <?php foreach ( $recursos_conflicto as $recurso ) : sesna_render_recurso_card( $recurso ); endforeach; ?>
                </div>

            </section>
            <?php else : ?>
            <div class="texto--centro py--48">
                <?= sesna_render_snd_svg_icon('snd-settings', 'icono--48 color--neutro600 mb--24') ?>
                <h3 class="sh0b color--neutro800">Contenido en construcción</h3>
                <p class="b1r color--neutro600">Los recursos para Conflicto de interés estarán disponibles próximamente.</p>
            </div>
            <?php endif; ?>
        </div>

        <?php
        $recursos_deporte = sesna_get_recursos_por_seccion('deporte');
        ?>
        <div id="sec-deporte" class="dinamic-section muestra--ninguno" role="tabpanel" aria-labelledby="ri-card-deporte">
            <!-- Texto descriptivo -->
            <div class="fila">
                <div class="columna__12 posicion--relativa z--1">
                    <h2 class="h2b patria color--pguinda600">Deporte</h2>
                    <p class="sh1r mb--16 texto--justify">Herramientas y guías para que las instituciones deportivas construyan y fortalezcan la integridad en el marco de sus competencias.</p>
                </div>
            </div>

            <?php if ( ! empty( $recursos_deporte ) ) : ?>
            <section class="py--24 pb--48">

                <div class="mb--24">
                    <h2 class="h2b patria color--pguinda600 mb--0">Recursos disponibles</h2>
                </div>

                <div class="cp-docs-lista">
                    <?php foreach ( $recursos_deporte as $recurso ) : sesna_render_recurso_card( $recurso ); endforeach; ?>
                </div>

            </section>
            <?php else : ?>
            <div class="texto--centro py--48">
                <?= sesna_render_snd_svg_icon('snd-settings', 'icono--48 color--neutro600 mb--24') ?>
                <h3 class="sh0b color--neutro800">Contenido en construcción</h3>
                <p class="b1r color--neutro600">Los recursos para Deporte estarán disponibles próximamente.</p>
            </div>
            <?php endif; ?>
        </div>

    </div>

</div>

<?php get_template_part('template-parts/visor-pdf'); ?>

<!-- Modal Visor de Video (Ver video) SND v1.0.0 -->
<div class="modal tx-pdf-modal snd-modal" id="ri-video-modal" tabindex="-1" role="dialog" aria-labelledby="ri-video-modal-label" aria-hidden="true">
    <div class="tx-pdf-modal__dialog">
        <div class="tx-pdf-modal__content">
            <div class="tx-pdf-modal__header">
                <h2 class="tx-pdf-modal__title sh1b color--pguinda800 mb--0" id="ri-video-modal-label">Ver video</h2>
                <button type="button" class="boton__fantasma tx-pdf-modal__close-btn" data-modal-dismiss aria-label="Cerrar modal">
                    <?= sesna_render_snd_svg_icon('snd-close', 'icono--24') ?>
                </button>
            </div>
            <div class="tx-pdf-modal__body">
                <iframe id="ri-video-iframe" class="tx-pdf-modal__iframe" src="" title="Video del recurso" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>
