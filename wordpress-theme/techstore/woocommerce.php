<?php
/**
 * Conteneur des pages WooCommerce (boutique, catégories, produit).
 *
 * @package TechStore
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="wrap">
	<?php if ( is_product() ) : ?>
		<div class="page-h"><?php woocommerce_breadcrumb(); ?></div>
		<div class="single-wrap"><?php woocommerce_content(); ?></div>
	<?php else : ?>
		<div class="page-h">
			<?php woocommerce_breadcrumb(); ?>
			<h1><?php woocommerce_page_title(); ?></h1>
		</div>
		<div class="layout">
			<aside class="side shop-side" id="shop-side">
				<?php get_sidebar( 'shop' ); ?>
			</aside>
			<div class="shop-main">
				<button type="button" class="btn ghost filter-toggle" aria-controls="shop-side" aria-expanded="false"><?php esc_html_e( 'Filtres', 'techstore' ); ?></button>
				<?php woocommerce_content(); ?>
			</div>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
