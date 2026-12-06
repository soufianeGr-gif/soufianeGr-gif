<?php
/**
 * Barre latérale de la boutique : filtres du thème, puis widgets éventuels.
 *
 * @package TechStore
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.Security.NonceVerification
$min   = isset( $_GET['min_price'] ) ? absint( $_GET['min_price'] ) : '';
$max   = isset( $_GET['max_price'] ) ? absint( $_GET['max_price'] ) : '';
$stock = ! empty( $_GET['stock'] );
$keep  = array();
foreach ( array( 'orderby', 's', 'post_type', 'product_cat', 'promo' ) as $k ) {
	if ( isset( $_GET[ $k ] ) && '' !== $_GET[ $k ] ) {
		$keep[ $k ] = sanitize_text_field( wp_unslash( $_GET[ $k ] ) );
	}
}
// phpcs:enable

$action = is_tax() ? get_term_link( get_queried_object() ) : wc_get_page_permalink( 'shop' );
if ( is_search() ) {
	$action = home_url( '/' );
}
?>
<div class="box side-box">
	<?php if ( $min || $max || $stock ) : ?>
		<a class="btn line block reset" href="<?php echo esc_url( remove_query_arg( array( 'min_price', 'max_price', 'stock' ) ) ); ?>"><?php echo techstore_icon( 'reset' ); // phpcs:ignore ?><?php esc_html_e( 'Réinitialiser', 'techstore' ); ?></a>
	<?php endif; ?>
	<form class="filters" method="get" action="<?php echo esc_url( $action ); ?>">
		<details class="fsec" open>
			<summary><?php esc_html_e( 'Prix', 'techstore' ); ?> (<?php echo esc_html( get_woocommerce_currency_symbol() ); ?>)</summary>
			<div class="range">
				<input type="number" id="ts-min" name="min_price" min="0" inputmode="numeric" placeholder="<?php esc_attr_e( 'Min', 'techstore' ); ?>" value="<?php echo esc_attr( $min ); ?>" aria-label="<?php esc_attr_e( 'Prix min', 'techstore' ); ?>">
				<input type="number" name="max_price" min="0" inputmode="numeric" placeholder="<?php esc_attr_e( 'Max', 'techstore' ); ?>" value="<?php echo esc_attr( $max ); ?>" aria-label="<?php esc_attr_e( 'Prix max', 'techstore' ); ?>">
			</div>
		</details>
		<details class="fsec" open>
			<summary><?php esc_html_e( 'Disponibilité', 'techstore' ); ?></summary>
			<label class="check"><input type="checkbox" name="stock" value="1" <?php checked( $stock ); ?>> <?php esc_html_e( 'En stock uniquement', 'techstore' ); ?></label>
		</details>
		<?php foreach ( $keep as $k => $v ) : ?>
			<input type="hidden" name="<?php echo esc_attr( $k ); ?>" value="<?php echo esc_attr( $v ); ?>">
		<?php endforeach; ?>
		<button type="submit" class="btn block"><?php esc_html_e( 'Appliquer', 'techstore' ); ?></button>
	</form>

	<?php get_template_part( 'template-parts/cat-tree' ); ?>

	<?php
	$brands = array_filter( techstore_brands(), function ( $b ) {
		return $b[2] > 0;
	} );
	if ( $brands ) :
		$cur = is_tax( 'product_brand' ) ? get_queried_object()->slug : '';
		?>
		<details class="fsec" <?php echo $cur ? 'open' : ''; ?>>
			<summary><?php esc_html_e( 'Marques', 'techstore' ); ?></summary>
			<div class="brand-list">
				<?php foreach ( $brands as $b ) : ?>
					<a href="<?php echo esc_url( $b[1] ); ?>" class="<?php echo $cur === $b[3] ? 'on' : ''; ?>"><?php echo esc_html( $b[0] ); ?><span><?php echo (int) $b[2]; ?></span></a>
				<?php endforeach; ?>
			</div>
		</details>
	<?php endif; ?>
</div>

<?php
// Widgets ajoutés dans Apparence → Widgets → « Barre latérale boutique » (affichés sous les filtres).
if ( is_active_sidebar( 'shop-sidebar' ) ) {
	dynamic_sidebar( 'shop-sidebar' );
}
