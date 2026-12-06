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
			<?php
			$parent = is_product_category() ? get_queried_object_id() : 0;
			$subs   = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $parent, 'hide_empty' => true, 'exclude' => array( (int) get_option( 'default_product_cat' ) ) ) );
			if ( ( is_shop() || is_product_category() ) && ! is_search() && $subs && ! is_wp_error( $subs ) ) :
				?>
				<div class="subcats">
					<?php foreach ( $subs as $sc ) : ?>
						<a href="<?php echo esc_url( get_term_link( $sc ) ); ?>"><span class="ic"><?php echo techstore_cat_image( $sc, 'woocommerce_gallery_thumbnail' ); // phpcs:ignore ?></span><span><b><?php echo esc_html( $sc->name ); ?></b><small><?php echo esc_html( sprintf( _n( '%d produit', '%d produits', $sc->count, 'techstore' ), $sc->count ) ); ?></small></span></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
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
