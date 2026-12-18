<?php
/**
 * Módulo Endurecido: Cursor Personalizado GSAP + Video Scroll Scrubbing + Anti-CORS
 * Optimizado para Hello Elementor + Elementor Pro / Free
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Rebond_Pulse_Cinema_Scroll {
    private static $assets_needed = false;

    // Lista blanca de dominios CDN externos permitidos (editar según infraestructura)
    private static $allowed_cdn_hosts = array(
        'cdn.rebondpulse.com',
        'res.cloudinary.com',
    );

    public static function init() {
        add_action( 'wp_enqueue_scripts', array( __CLASS__, 'register_assets' ) );
        add_shortcode( 'cinema_video', array( __CLASS__, 'render_shortcode' ) );
        add_action( 'wp_footer', array( __CLASS__, 'render_cursor_markup' ) );
    }

    public static function register_assets() {
        $theme_uri = get_stylesheet_directory_uri();
        $theme_dir = get_stylesheet_directory();

        // Prioriza vendor local (Zero-CORS / Zero-CSP issues) con fallback a CDN
        $gsap_local = '/assets/vendor/gsap/gsap.min.js';
        $st_local   = '/assets/vendor/gsap/ScrollTrigger.min.js';

        $gsap_src = file_exists( $theme_dir . $gsap_local )
            ? $theme_uri . $gsap_local
            : 'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js';

        $st_src = file_exists( $theme_dir . $st_local )
            ? $theme_uri . $st_local
            : 'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js';

        wp_register_script( 'rp-gsap-core', $gsap_src, array(), '3.12.5', true );
        wp_register_script( 'rp-gsap-scrolltrigger', $st_src, array( 'rp-gsap-core' ), '3.12.5', true );

        wp_register_style( 'rp-cinema-cursor-css', $theme_uri . '/assets/css/cinema-cursor.css', array( 'hello-elementor-child-style' ), '1.0.0' );
        wp_register_script( 'rp-cinema-cursor-js', $theme_uri . '/assets/js/cinema-cursor.js', array( 'rp-gsap-core', 'rp-gsap-scrolltrigger' ), '1.0.0', true );

        // Si se está editando en Elementor o el post contiene la clase cinema-video, encolar preventivamente
        if ( did_action( 'elementor/loaded' ) ) {
            global $post;
            if ( is_singular() && $post instanceof WP_Post && strpos( $post->post_content, 'cinema-video' ) !== false ) {
                self::enqueue_now();
            }
        }
    }

    public static function enqueue() {
        self::enqueue_now();
    }

    private static function enqueue_now() {
        self::$assets_needed = true;
        wp_enqueue_style( 'rp-cinema-cursor-css' );
        wp_enqueue_script( 'rp-cinema-cursor-js' );
    }

    private static function normalize_and_validate_media( $raw_url, $is_video = true ) {
        $clean = esc_url_raw( trim( (string) $raw_url ), array( 'https', 'http' ) );
        if ( empty( $clean ) ) {
            return array( 'url' => '', 'crossorigin' => false, 'mime' => '' );
        }

        $site_parts = wp_parse_url( home_url() );
        $url_parts  = wp_parse_url( $clean );
        $site_host  = isset( $site_parts['host'] ) ? strtolower( $site_parts['host'] ) : '';
        $media_host = isset( $url_parts['host'] ) ? strtolower( $url_parts['host'] ) : '';

        $strip_www    = function( $host ) { return preg_replace( '/^www\./i', '', $host ); };
        $is_same_root = ( $strip_www( $site_host ) === $strip_www( $media_host ) );

        if ( $is_same_root && ! empty( $url_parts['path'] ) ) {
            $query = isset( $url_parts['query'] ) ? '?' . $url_parts['query'] : '';
            $clean = home_url( $url_parts['path'] . $query );
            $is_cross_origin = false;
        } else {
            $is_cross_origin = true;
            if ( ! in_array( $media_host, self::$allowed_cdn_hosts, true ) ) {
                return array( 'url' => '', 'crossorigin' => false, 'mime' => '' );
            }
        }

        if ( $is_video ) {
            $allowed_mimes = array(
                'mp4'  => 'video/mp4',
                'webm' => 'video/webm',
            );
            $path  = isset( $url_parts['path'] ) ? $url_parts['path'] : '';
            $check = wp_check_filetype( $path, $allowed_mimes );
            if ( empty( $check['ext'] ) ) {
                return array( 'url' => '', 'crossorigin' => false, 'mime' => '' );
            }
            return array(
                'url'         => $clean,
                'crossorigin' => $is_cross_origin,
                'mime'        => $check['type'],
            );
        }

        return array( 'url' => $clean, 'crossorigin' => $is_cross_origin, 'mime' => '' );
    }

    public static function render_shortcode( $atts ) {
        $atts = shortcode_atts( array(
            'src'      => '',
            'poster'   => '',
            'label'    => 'Scroll',
            'scrub'    => 'true',
            'pin'      => 'true',
            'chapters' => 'true',
        ), $atts, 'cinema_video' );

        // Fallback automático a campo ACF si no se pasa src explícito
        $raw_src = $atts['src'];
        if ( empty( $raw_src ) && function_exists( 'get_field' ) ) {
            $acf_video = get_field( 'video_hero' );
            if ( is_array( $acf_video ) && ! empty( $acf_video['url'] ) ) {
                $raw_src = $acf_video['url'];
            } elseif ( is_string( $acf_video ) ) {
                $raw_src = $acf_video;
            }
        }

        $video_data = self::normalize_and_validate_media( $raw_src, true );
        if ( empty( $video_data['url'] ) ) {
            return '';
        }

        $poster_data   = self::normalize_and_validate_media( $atts['poster'], false );
        $safe_label    = mb_substr( sanitize_text_field( $atts['label'] ), 0, 24 );
        $is_scrub      = wp_validate_boolean( $atts['scrub'] );
        $is_pin        = wp_validate_boolean( $atts['pin'] );
        $show_chapters = wp_validate_boolean( $atts['chapters'] );

        self::enqueue_now();

        ob_start(); ?>
        <section class="cinema-video <?php echo $is_scrub ? 'is-scrub-mode' : ''; ?>"
                 data-cursor="<?php echo esc_attr( $safe_label ); ?>"
                 data-scrub="<?php echo $is_scrub ? 'true' : 'false'; ?>"
                 data-pin="<?php echo $is_pin ? 'true' : 'false'; ?>">
            <video <?php echo $is_scrub ? '' : 'autoplay loop'; ?>
                   <?php echo $video_data['crossorigin'] ? 'crossorigin="anonymous"' : ''; ?>
                   muted playsinline preload="auto" disablePictureInPicture
                   <?php if ( ! empty( $poster_data['url'] ) ) : ?>poster="<?php echo esc_url( $poster_data['url'] ); ?>"<?php endif; ?>>
                <source src="<?php echo esc_url( $video_data['url'] ); ?>" type="<?php echo esc_attr( $video_data['mime'] ); ?>">
            </video>

            <?php if ( $is_scrub && $show_chapters ) : ?>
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
            <?php endif; ?>

            <div class="cinema-video__vignette" aria-hidden="true"></div>
        </section>
        <?php return ob_get_clean();
    }

    public static function render_cursor_markup() {
        if ( self::$assets_needed ) {
            echo '<div id="wp-gsap-cursor" class="gsap-cursor" aria-hidden="true"></div>';
        }
    }
}
Rebond_Pulse_Cinema_Scroll::init();
