<?php
/**
 * Page introuvable.
 *
 * @package TechStore
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="wrap narrow">
	<div class="page-h"><h1><?php esc_html_e( 'Page introuvable', 'techstore' ); ?></h1></div>
	<div class="empty">
		<p><?php esc_html_e( "Cette page n'existe pas ou a été déplacée.", 'techstore' ); ?></p>
		<a class="btn" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'Voir la boutique', 'techstore' ); ?></a>
	</div>
</div>
<?php
get_footer();
