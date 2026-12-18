<?php
/**
 * Tipos de contenido Rebond Pulse para ACF Free.
 * Sin campos Repeater, Flexible Content, Gallery ni Options Page.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function rp_register_content_types() {
    register_post_type(
        'destino',
        array(
            'labels' => array(
                'name'          => 'Destinos',
                'singular_name' => 'Destino',
                'add_new_item'  => 'Añadir destino',
                'edit_item'     => 'Editar destino',
                'menu_name'     => 'Destinos',
            ),
            'public'       => true,
            'show_in_rest' => true,
            'has_archive'  => true,
            'menu_icon'    => 'dashicons-location-alt',
            'rewrite'      => array( 'slug' => 'destino' ),
            'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
        )
    );

    register_post_type(
        'paquetes',
        array(
            'labels' => array(
                'name'          => 'Paquetes',
                'singular_name' => 'Paquete',
                'add_new_item'  => 'Añadir paquete',
                'edit_item'     => 'Editar paquete',
                'menu_name'     => 'Paquetes',
            ),
            'public'       => true,
            'show_in_rest' => true,
            'has_archive'  => true,
            'menu_icon'    => 'dashicons-tickets-alt',
            'rewrite'      => array( 'slug' => 'paquetes' ),
            'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
        )
    );

    register_taxonomy(
        'zona',
        array( 'destino' ),
        array(
            'labels' => array(
                'name'          => 'Zonas',
                'singular_name' => 'Zona',
            ),
            'public'       => true,
            'hierarchical' => true,
            'show_in_rest' => true,
            'rewrite'      => array( 'slug' => 'zona' ),
        )
    );

    register_taxonomy(
        'tipo_paquete',
        array( 'paquetes' ),
        array(
            'labels' => array(
                'name'          => 'Tipos de paquete',
                'singular_name' => 'Tipo de paquete',
            ),
            'public'       => true,
            'hierarchical' => false,
            'show_in_rest' => true,
            'rewrite'      => array( 'slug' => 'tipo-paquete' ),
        )
    );
}
add_action( 'init', 'rp_register_content_types' );

function rp_polylang_post_types( $post_types, $is_settings ) {
    $post_types['destino']  = 'destino';
    $post_types['paquetes'] = 'paquetes';
    return $post_types;
}
add_filter( 'pll_get_post_types', 'rp_polylang_post_types', 10, 2 );

function rp_polylang_taxonomies( $taxonomies, $is_settings ) {
    $taxonomies['zona']         = 'zona';
    $taxonomies['tipo_paquete'] = 'tipo_paquete';
    return $taxonomies;
}
add_filter( 'pll_get_taxonomies', 'rp_polylang_taxonomies', 10, 2 );
