<?php
/**
 * Plantilla de destino con el diseño de Cádiz2, datos ACF Free y vídeo hero.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function rp_destino_field( $post_id, $name, $fallback ) {
    $value = function_exists( 'get_field' ) ? get_field( $name, $post_id ) : '';
    if ( empty( $value ) ) {
        $value = get_post_meta( $post_id, $name, true );
    }
    if ( is_array( $value ) && ! empty( $value['url'] ) ) {
        $value = $value['url'];
    }
    $value = is_string( $value ) ? trim( $value ) : '';
    return $value !== '' ? $value : $fallback;
}

function rp_render_destino_landing( $post_id ) {
    $file = get_stylesheet_directory() . '/destino-landing.html';
    if ( ! is_readable( $file ) ) {
        return '';
    }

    $ciudad    = rp_destino_field( $post_id, 'ciudad', get_the_title( $post_id ) );
    $titulo    = rp_destino_field( $post_id, 'titulo', $ciudad . ', pádel y una estancia a tu medida.' );
    $hotel     = rp_destino_field( $post_id, 'alojamiento', 'Alojamiento por confirmar' );
    $subtitulo = rp_destino_field( $post_id, 'subtitulo', rp_destino_field( $post_id, 'claim', '' ) );
    $video     = rp_destino_field( $post_id, 'video_hero', '' );

    $html = file_get_contents( $file );
    $html = str_replace(
        array( '{{CIUDAD}}', '{{TITULO}}', '{{HOTEL}}', '{{SUBTITULO}}', '{{HOME}}' ),
        array(
            esc_html( $ciudad ),
            esc_html( $titulo ),
            esc_html( $hotel ),
            esc_html( $subtitulo ),
            esc_url( home_url() ),
        ),
        $html
    );

    $start = strpos( $html, '<!-- RP_HERO_MEDIA_START -->' );
    $end   = strpos( $html, '<!-- RP_HERO_MEDIA_END -->' );
    if ( false !== $start && false !== $end && $end > $start ) {
        $media = $video !== '' ? rp_destino_hero_video( $video ) : substr( $html, $start + strlen( '<!-- RP_HERO_MEDIA_START -->' ), $end - $start - strlen( '<!-- RP_HERO_MEDIA_START -->' ) );
        $html  = substr( $html, 0, $start ) . $media . substr( $html, $end + strlen( '<!-- RP_HERO_MEDIA_END -->' ) );
    }

    if ( $video !== '' ) {
        Rebond_Pulse_Cinema_Scroll::enqueue();
        $html = str_replace( '{{HERO_CLASS}}', 'cinema-video is-scrub-mode overflow-visible', $html );
        $html = str_replace(
            '{{HERO_ATTRS}}',
            'data-cursor="Scroll" data-scrub="true" data-pin="true"',
            $html
        );
    } else {
        $html = str_replace( '{{HERO_CLASS}}', 'overflow-hidden', $html );
        $html = str_replace( '{{HERO_ATTRS}}', '', $html );
    }

    return $html;
}

function rp_destino_hero_video( $url ) {
    $mime = 'video/mp4';
    if ( substr( strtolower( $url ), -5 ) === '.webm' ) {
        $mime = 'video/webm';
    }

    ob_start();
    ?>
    <div class="relative w-full min-h-[92vh]">
        <video class="absolute inset-0 h-full w-full object-cover" muted playsinline preload="auto" disablePictureInPicture>
            <source src="<?php echo esc_url( $url ); ?>" type="<?php echo esc_attr( $mime ); ?>">
        </video>
        <div class="cinema-video__chapters" aria-hidden="true">
            <div class="cinema-chapter is-active" data-start="0.00" data-end="0.35">
                <span class="cinema-chapter__tag">01 / Llegada</span>
                <h2 class="cinema-chapter__title">Tu destino comienza aquí</h2>
            </div>
            <div class="cinema-chapter" data-start="0.36" data-end="0.72">
                <span class="cinema-chapter__tag">02 / Acción</span>
                <h2 class="cinema-chapter__title">Pádel de alto nivel frente al mar</h2>
            </div>
            <div class="cinema-chapter" data-start="0.73" data-end="1.00">
                <span class="cinema-chapter__tag">03 / Comunidad</span>
                <h2 class="cinema-chapter__title">Experiencias que conectan</h2>
            </div>
        </div>
        <div class="cinema-video__vignette" aria-hidden="true"></div>
    </div>
    <?php
    return ob_get_clean();
}

add_action( 'template_redirect', function() {
    if ( ! is_page() ) {
        return;
    }
    $slug = get_post_field( 'post_name', get_queried_object_id() );
    $map  = array(
        'padel-cadiz' => 'cadiz',
        'cadiz2'      => 'cadiz',
    );
    if ( ! isset( $map[ $slug ] ) ) {
        return;
    }
    $destino = get_page_by_path( $map[ $slug ], OBJECT, 'destino' );
    if ( $destino instanceof WP_Post ) {
        wp_safe_redirect( get_permalink( $destino ), 302 );
        exit;
    }
} );

add_filter( 'hello_elementor_page_title', function( $show ) {
    if ( is_singular( 'destino' ) ) {
        return false;
    }
    return $show;
} );
