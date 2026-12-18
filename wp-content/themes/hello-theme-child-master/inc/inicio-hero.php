<?php
/**
 * Hero de inicio1: el fondo estático pasa a ser el vídeo con scroll de GSAP.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function rp_is_inicio_home() {
    return is_page( 'inicio1' );
}

add_action( 'wp_enqueue_scripts', function() {
    if ( rp_is_inicio_home() ) {
        Rebond_Pulse_Cinema_Scroll::enqueue();
    }
}, 30 );

add_action( 'elementor/frontend/container/before_render', function( $element ) {
    if ( ! rp_is_inicio_home() || '88657b6' !== $element->get_id() ) {
        return;
    }
    $element->add_render_attribute( '_wrapper', 'class', 'cinema-video is-scrub-mode rp-home-hero' );
    $element->add_render_attribute( '_wrapper', 'data-scrub', 'true' );
    $element->add_render_attribute( '_wrapper', 'data-pin', 'true' );
    $element->add_render_attribute( '_wrapper', 'data-cursor', 'Scroll' );
    ob_start();
}, 20 );

add_action( 'elementor/frontend/container/after_render', function( $element ) {
    if ( ! rp_is_inicio_home() || '88657b6' !== $element->get_id() ) {
        return;
    }
    $html = ob_get_clean();
    if ( ! is_string( $html ) || '' === $html ) {
        return;
    }
    $video = get_stylesheet_directory_uri() . '/assets/video/hero-scroll-scrub.mp4';
    $media = '<div class="rp-home-hero__media">'
        . '<video muted playsinline preload="auto" disablePictureInPicture>'
        . '<source src="' . esc_url( $video ) . '" type="video/mp4">'
        . '</video>'
        . '<div class="cinema-video__chapters" aria-hidden="true">'
        . '<div class="cinema-chapter is-active" data-start="0.00" data-end="0.35"><span class="cinema-chapter__tag">01 / Llegada</span><h2 class="cinema-chapter__title">Tu destino comienza aquí</h2></div>'
        . '<div class="cinema-chapter" data-start="0.36" data-end="0.72"><span class="cinema-chapter__tag">02 / Acción</span><h2 class="cinema-chapter__title">Pádel de alto nivel frente al mar</h2></div>'
        . '<div class="cinema-chapter" data-start="0.73" data-end="1.00"><span class="cinema-chapter__tag">03 / Comunidad</span><h2 class="cinema-chapter__title">Experiencias que conectan</h2></div>'
        . '</div>'
        . '<div class="cinema-video__vignette" aria-hidden="true"></div>'
        . '</div>';
    $html = preg_replace( '/>/', '>' . $media, $html, 1 );
    echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}, 5 );
