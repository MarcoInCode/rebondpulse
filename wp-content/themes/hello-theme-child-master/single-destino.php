<?php
/**
 * Destino con el diseño de Cádiz2.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>
<main id="content" class="site-main">
    <?php echo rp_render_destino_landing( get_queried_object_id() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</main>
<?php
get_footer();
