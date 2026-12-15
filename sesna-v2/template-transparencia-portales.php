<?php

/**
* Template Name: Transparencia - Portales
*/

get_header();
?>

<?php get_template_part( 'template-parts/transparencia/header' ); ?>

<div class="transparenciaContainer" id="normatividadContainer">
    <div class="contenedor">
        <h1 class="normatividadTitulo h1b patria"><?php the_title(); ?></h1>
    </div>
</div>

<?php get_template_part( 'template-parts/transparencia/denuncia' ); ?>

<?php
get_footer();
