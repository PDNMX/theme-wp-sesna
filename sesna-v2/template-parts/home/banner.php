<?php
/**
 * Template part for displaying the home page banner.
 *
 * @package sesna
 */
?>

<!-- ============================================================
     SECCIÓN 1 — Banner / Hero
     Dimensión de referencia GOB.mx v3: 2880 × 624 px desktop
     ============================================================ -->
<section class="sesna-banner" aria-label="Banner institucional SESNA">
     <h1 class="sesna-sr-only">Secretaría Ejecutiva del Sistema Nacional Anticorrupción</h1>
     <picture>
          <source media="(max-width: 767px)"
               srcset="<?php echo esc_url( get_theme_file_uri( '/img/home_v2/chico_sesna.jpg' ) ); ?>">
          <source media="(max-width: 1199px)"
               srcset="<?php echo esc_url( get_theme_file_uri( '/img/home_v2/medio_sesna.jpg' ) ); ?>">
          <img src="<?php echo esc_url( get_theme_file_uri( '/img/home_v2/BannerSESNA.jpg' ) ); ?>"
               alt="Secretaría Ejecutiva del Sistema Nacional Anticorrupción"
               class="sesna-banner__img"
               width="2880" height="624">
     </picture>
     <div class="sesna-banner__cta">
          <a href="<?php echo esc_url( home_url( '/que-hacemos/' ) ); ?>" class="boton__primario boton--grande boton--redondeado boton--100sm">
               Conoce a la SESNA
          </a>
     </div>
</section>
