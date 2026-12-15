<?php

/**
* Template Name: Transparencia - Archivos
*/

get_header();
?>


<?php get_template_part( 'template-parts/transparencia/header' ); ?>

<div class="transparenciaContainer" id="normatividadContainer">
      <div class="contenedor">
        <h1 class="normatividadTitulo h1b patria"><?php the_title(); ?></h1>
      </div>
      <div class="contenedor">
		<p class="normatividadTitulo">Consulta <b>información relevante</b> en materia de <b><i>archivos de la SESNA.</i></b></p>
      </div>


        <div class="contenedor" >
          <div class="reticulaGrid__12" id="filaTitulos">
            <div class="columna__9 muestra--ninguno muestra--bloque--md">
              <p>DESCRIPCIÓN </p>
            </div>
            <div class="columna__3 muestra--ninguno muestra--bloque--md">
              <p>DESCARGAS </p>
            </div>
          </div>
        </div>

        <div class="contenedor scrollbar scrollbar-primary" id="tableContainer">

        <?php 
          global $post;
          $archivos = get_posts([
            'post_type'=>'archivos',
            'posts_per_page' => -1,
            'no_found_rows' => true,
            'update_post_term_cache' => false,
          ]);
          ?>

          <?php foreach( $archivos as $archivo ): $post = $archivo; setup_postdata($post);?>
            <div class="reticulaGrid__12">
              <div class="columna__12 columna__8--md columna__9--lg" id="year">
                <p class="nombreActa"><?php the_title(); ?></p>
              </div>
              <div class="columna__12 columna__4--md columna__3--lg">
                <a href="javascript:void(0)" data-modal-target="#pdfViewerModal" data-pdf-url="<?php the_file('archivo'); ?>" data-pdf-title="<?php echo esc_attr(get_the_title()); ?>" class="boton__secundario boton--100sm boton--wrap">Consultar <?= sesna_render_snd_svg_icon('snd-document--pdf', 'icono--20', 'color: var(--color-burgundi);') ?></a>
              </div>
            </div>

          <?php endforeach; ?>
          <?php wp_reset_postdata(); ?>
              
        </div>
    </div>

    <?php get_template_part( 'template-parts/transparencia/denuncia' ); ?>

<?php get_template_part( 'template-parts/visor-pdf' ); ?>

<?php
get_footer();
?>