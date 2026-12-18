<?php
/**
 * Hello Elementor Child - Rebond Pulse Functions
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// 1. Encolar estilos del tema hijo heredando Hello Elementor
function rp_hello_child_enqueue_styles() {
    wp_enqueue_style(
        'hello-elementor-child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array( 'hello-elementor-theme-style' ),
        '1.0.3'
    );
}
add_action( 'wp_enqueue_scripts', 'rp_hello_child_enqueue_styles', 20 );

// 2. ACF Free: JSON local de destino y paquetes (sin campos Pro).
add_filter( 'acf/settings/save_json', function( $path ) {
    return get_stylesheet_directory() . '/acf-json';
} );

add_filter( 'acf/settings/load_json', function( $paths ) {
    unset( $paths[0] );
    $paths[] = get_stylesheet_directory() . '/acf-json';
    return $paths;
} );

// 3. CPT destino / paquetes y taxonomías, compatibles con Polylang.
require_once get_stylesheet_directory() . '/inc/content-types.php';
require_once get_stylesheet_directory() . '/inc/destino-landing.php';

// 4. GSAP Cursor + Video Scroll Scrubbing + Anti-CORS.
require_once get_stylesheet_directory() . '/inc/cinema-video-secure-cors.php';
require_once get_stylesheet_directory() . '/inc/inicio-hero.php';
