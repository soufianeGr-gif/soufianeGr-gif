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
		<button type="button" class="wish" data-wish="<?php echo (int) $product->get_id(); ?>" aria-label="<?php esc_attr_e( 'Ajouter aux favoris', 'techstore' ); ?>"><?php echo techstore_icon( 'heart' ); // phpcs:ignore ?></button>
	</div>
	<div class="body">
		<span class="cat"><?php echo esc_html( techstore_product_cat( $product ) ); ?></span>
		<h2 class="woocommerce-loop-product__title"><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h2>
		<?php if ( $product->get_sku() ) : ?>
			<span class="ref"><?php esc_html_e( 'Réf.', 'techstore' ); ?> <?php echo esc_html( $product->get_sku() ); ?></span>
		<?php endif; ?>
		<?php $specs = techstore_specs( $product, 5 ); ?>
		<?php if ( $specs ) : ?>
			<ul class="specs">
				<?php foreach ( $specs as $sp ) : ?>
					<li title="<?php echo esc_attr( $sp[0] . ' : ' . $sp[1] ); ?>"><b><?php echo esc_html( $sp[0] ); ?> :</b> <span><?php echo esc_html( $sp[1] ); ?></span></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
	<div class="buy">
		<span class="avail <?php echo $product->is_in_stock() ? 'in' : 'out'; ?>"><?php echo $product->is_in_stock() ? esc_html__( 'En stock', 'techstore' ) : esc_html__( 'Rupture de stock', 'techstore' ); ?></span>
		<?php woocommerce_template_loop_price(); ?>
		<div class="list-perks">
			<span><?php echo techstore_icon( 'wallet' ); // phpcs:ignore ?><?php esc_html_e( 'Paiement à la livraison', 'techstore' ); ?></span>
			<span><?php echo techstore_icon( 'truck' ); // phpcs:ignore ?><?php esc_html_e( 'Livraison partout au Maroc', 'techstore' ); ?></span>
		</div>
		<div class="acts">
			<?php
			$can = $product->is_purchasable() && $product->is_in_stock();
			woocommerce_template_loop_add_to_cart( array(
				'class' => implode( ' ', array_filter( array(
					'btn',
					$can ? 'cta' : 'ghost',
					'product_type_' . $product->get_type(),
					$can ? 'add_to_cart_button' : '',
					$product->supports( 'ajax_add_to_cart' ) && $can ? 'ajax_add_to_cart' : '',
				) ) ),
			) );
			?>
			<a class="btn line view" href="<?php echo esc_url( $link ); ?>"><?php echo techstore_icon( 'eye' ); // phpcs:ignore ?><?php esc_html_e( 'Voir', 'techstore' ); ?></a>
		</div>
	</div>
</li>
