<?php
/**
 * Carte produit dans les grilles (boutique, catégories, accueil).
 *
 * Remplace le gabarit WooCommerce par la carte du thème Tech Store.
 *
 * @package TechStore
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}

$link    = $product->get_permalink();
$created = $product->get_date_created();
$is_new  = $created && ( time() - $created->getTimestamp() ) < 30 * DAY_IN_SECONDS;
?>
<li <?php wc_product_class( 'card', $product ); ?>>
	<div class="media">
		<a href="<?php echo esc_url( $link ); ?>" class="media-link" tabindex="-1" aria-hidden="true">
			<?php echo $product->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</a>
		<?php if ( ! $product->is_in_stock() ) : ?>
			<span class="badge out"><?php esc_html_e( 'Rupture', 'techstore' ); ?></span>
		<?php elseif ( $product->is_on_sale() ) : ?>
			<?php woocommerce_show_product_loop_sale_flash(); ?>
		<?php elseif ( $is_new ) : ?>
			<span class="badge new"><?php esc_html_e( 'Nouveau', 'techstore' ); ?></span>
		<?php endif; ?>
		<div class="tools">
			<button type="button" data-wish="<?php echo (int) $product->get_id(); ?>" aria-label="<?php esc_attr_e( 'Ajouter aux favoris', 'techstore' ); ?>"><?php echo techstore_icon( 'heart' ); // phpcs:ignore ?></button>
			<a href="<?php echo esc_url( $link ); ?>" aria-label="<?php esc_attr_e( 'Voir le produit', 'techstore' ); ?>"><?php echo techstore_icon( 'eye' ); // phpcs:ignore ?></a>
		</div>
	</div>
	<div class="body">
		<span class="cat"><?php echo esc_html( techstore_product_cat( $product ) ); ?></span>
		<h2 class="woocommerce-loop-product__title"><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h2>
		<?php woocommerce_template_loop_price(); ?>
		<?php
		woocommerce_template_loop_add_to_cart( array(
			'class' => implode( ' ', array_filter( array(
				'btn',
				$product->is_purchasable() && $product->is_in_stock() ? 'dark' : 'ghost',
				'block',
				'product_type_' . $product->get_type(),
				$product->is_purchasable() && $product->is_in_stock() ? 'add_to_cart_button' : '',
				$product->supports( 'ajax_add_to_cart' ) && $product->is_purchasable() && $product->is_in_stock() ? 'ajax_add_to_cart' : '',
			) ) ),
		) );
		?>
	</div>
</li>
