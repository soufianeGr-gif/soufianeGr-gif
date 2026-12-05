<?php
/**
 * Pied de page.
 *
 * @package TechStore
 */

defined( 'ABSPATH' ) || exit;
?>
</main>

<footer class="footer">
	<div class="wrap">
		<?php
		$brands = function_exists( 'techstore_brands' ) ? techstore_brands() : array();
		if ( $brands ) :
			?>
			<div class="foot-brands">
				<?php foreach ( $brands as $b ) : ?>
					<a href="<?php echo esc_url( $b[1] ); ?>" title="<?php echo esc_attr( $b[0] ); ?>">
						<?php if ( $b[4] ) : ?>
							<img src="<?php echo esc_url( $b[4] ); ?>" alt="<?php echo esc_attr( $b[0] ); ?>" loading="lazy" decoding="async" width="110" height="34">
						<?php else : ?>
							<?php echo esc_html( $b[0] ); ?>
						<?php endif; ?>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="foot-grid">
			<div>
				<?php if ( has_custom_logo() ) : ?>
					<div class="logo-img foot-logo"><?php the_custom_logo(); ?></div>
				<?php else : ?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo light"><span class="logo-mark"><?php echo techstore_icon( 'laptop' ); // phpcs:ignore ?></span><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a>
				<?php endif; ?>
				<p><?php echo esc_html( techstore_opt( 'ts_footer_about' ) ); ?></p>
			</div>
			<?php if ( taxonomy_exists( 'product_cat' ) ) : ?>
				<div>
					<h4><?php esc_html_e( 'Boutique', 'techstore' ); ?></h4>
					<ul class="foot-links">
						<li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Tous les produits', 'techstore' ); ?></a></li>
						<?php
						$cats = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => true, 'exclude' => array( (int) get_option( 'default_product_cat' ) ) ) );
						foreach ( (array) $cats as $c ) {
							if ( ! is_wp_error( $c ) ) {
								echo '<li><a href="' . esc_url( get_term_link( $c ) ) . '">' . esc_html( $c->name ) . '</a></li>';
							}
						}
						?>
					</ul>
				</div>
			<?php endif; ?>
			<div>
				<h4><?php esc_html_e( 'Informations', 'techstore' ); ?></h4>
				<?php techstore_footer_nav(); ?>
			</div>
			<div>
				<h4><?php esc_html_e( 'Contact', 'techstore' ); ?></h4>
				<?php if ( techstore_opt( 'ts_phone' ) ) : ?>
					<p><?php esc_html_e( 'WhatsApp :', 'techstore' ); ?> <b><?php echo esc_html( techstore_opt( 'ts_phone' ) ); ?></b></p>
				<?php endif; ?>
				<?php if ( techstore_opt( 'ts_email' ) ) : ?>
					<p><?php esc_html_e( 'Email :', 'techstore' ); ?> <b><?php echo esc_html( techstore_opt( 'ts_email' ) ); ?></b></p>
				<?php endif; ?>
				<?php if ( techstore_opt( 'ts_address' ) ) : ?>
					<p><?php echo nl2br( esc_html( techstore_opt( 'ts_address' ) ) ); ?></p>
				<?php endif; ?>
			</div>
		</div>
		<div class="copy">© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?> — <?php esc_html_e( 'Tous droits réservés', 'techstore' ); ?></div>
	</div>
</footer>

<?php if ( techstore_whatsapp_number() ) : ?>
	<a class="wa-float" href="<?php echo esc_url( techstore_wa_link() ); ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?php echo techstore_icon( 'whatsapp' ); // phpcs:ignore ?></a>
<?php endif; ?>
<div class="toast" role="status" aria-live="polite"></div>
<?php wp_footer(); ?>
</body>
</html>
