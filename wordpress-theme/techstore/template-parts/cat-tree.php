<?php
/**
 * Arbre des catégories produits (accordéon).
 *
 * @package TechStore
 */

defined( 'ABSPATH' ) || exit;

if ( ! taxonomy_exists( 'product_cat' ) ) {
	return;
}
$cats = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => true, 'exclude' => array( (int) get_option( 'default_product_cat' ) ) ) );
if ( ! $cats || is_wp_error( $cats ) ) {
	return;
}
$current = is_tax( 'product_cat' ) ? get_queried_object() : null;
?>
<details class="fsec" open>
	<summary><?php esc_html_e( 'Catégories', 'techstore' ); ?></summary>
	<?php foreach ( $cats as $c ) : ?>
		<?php
		$kids = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $c->term_id, 'hide_empty' => true ) );
		$kids = is_wp_error( $kids ) ? array() : $kids;
		$open = $current && ( $current->term_id === $c->term_id || $current->parent === $c->term_id );
		?>
		<div class="acc<?php echo $open ? ' open' : ''; ?>">
			<div class="acc-h">
				<span class="ic"><?php echo techstore_cat_icon( $c ); // phpcs:ignore ?></span>
				<a href="<?php echo esc_url( get_term_link( $c ) ); ?>"><?php echo esc_html( $c->name ); ?></a>
				<span class="n"><?php echo (int) $c->count; ?></span>
				<?php if ( $kids ) : ?>
					<button type="button" class="pm" data-acc aria-expanded="<?php echo $open ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Sous-catégories de %s', 'techstore' ), $c->name ) ); ?>"><?php echo $open ? '−' : '+'; ?></button>
				<?php endif; ?>
			</div>
			<?php if ( $kids ) : ?>
				<div class="acc-b">
					<?php foreach ( $kids as $k ) : ?>
						<a href="<?php echo esc_url( get_term_link( $k ) ); ?>" class="<?php echo $current && $current->term_id === $k->term_id ? 'on' : ''; ?>"><?php echo esc_html( $k->name ); ?><span><?php echo (int) $k->count; ?></span></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	<?php endforeach; ?>
</details>
