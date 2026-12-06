<?php
/**
 * Pied de page.
 *
 * @package TechStore
 */

defined( 'ABSPATH' ) || exit;
?>
</main>

<?php if ( techstore_opt( 'ts_show_services' ) ) : ?>
	<div class="wrap"><?php get_template_part( 'template-parts/services' ); ?></div>
<?php endif; ?>

<footer class="footer">
	<div class="wrap">
		<div class="foot-grid">
			<div class="foot-about">
				<?php if ( has_custom_logo() ) : ?>
					<div class="logo-img foot-logo"><?php the_custom_logo(); ?></div>
				<?php else : ?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo"><span class="logo-mark"><?php echo techstore_icon( 'laptop' ); // phpcs:ignore ?></span><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a>
				<?php endif; ?>
				<p><?php echo esc_html( techstore_opt( 'ts_footer_about' ) ); ?></p>
				<?php if ( techstore_whatsapp_number() ) : ?>
					<a class="btn wa" href="<?php echo esc_url( techstore_wa_link() ); ?>" target="_blank" rel="noopener"><?php echo techstore_icon( 'whatsapp' ); // phpcs:ignore ?><?php esc_html_e( 'Écrire sur WhatsApp', 'techstore' ); ?></a>
				<?php endif; ?>
			</div>
			<?php if ( taxonomy_exists( 'product_cat' ) ) : ?>
				<div>
					<h4><?php esc_html_e( 'Boutique', 'techstore' ); ?></h4>
					<ul class="foot-links">
						<li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Tous les produits', 'techstore' ); ?></a></li>
						<?php foreach ( techstore_top_cats() as $c ) : ?>
							<li><a href="<?php echo esc_url( get_term_link( $c ) ); ?>"><?php echo esc_html( $c->name ); ?></a></li>
						<?php endforeach; ?>
						<li><a class="hot" href="<?php echo esc_url( techstore_promo_url() ); ?>"><?php esc_html_e( 'Promotions', 'techstore' ); ?></a></li>
					</ul>
				</div>
			<?php endif; ?>
			<div>
				<h4><?php esc_html_e( 'Informations', 'techstore' ); ?></h4>
				<?php techstore_footer_nav(); ?>
			</div>
			<div>
				<h4><?php esc_html_e( 'Contact', 'techstore' ); ?></h4>
				<ul class="foot-contact">
					<?php if ( techstore_opt( 'ts_phone' ) ) : ?>
						<li><?php echo techstore_icon( 'phone' ); // phpcs:ignore ?><a href="<?php echo esc_url( techstore_wa_link() ); ?>" target="_blank" rel="noopener"><?php echo esc_html( techstore_opt( 'ts_phone' ) ); ?></a></li>
					<?php endif; ?>
					<?php if ( techstore_opt( 'ts_email' ) ) : ?>
						<li><?php echo techstore_icon( 'chat' ); // phpcs:ignore ?><a href="mailto:<?php echo esc_attr( techstore_opt( 'ts_email' ) ); ?>"><?php echo esc_html( techstore_opt( 'ts_email' ) ); ?></a></li>
					<?php endif; ?>
					<?php if ( techstore_opt( 'ts_address' ) ) : ?>
						<li><?php echo techstore_icon( 'box' ); // phpcs:ignore ?><span><?php echo nl2br( esc_html( techstore_opt( 'ts_address' ) ) ); ?></span></li>
					<?php endif; ?>
				</ul>
			</div>
		</div>
		<div class="foot-bar">
			<span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
			<span class="pay"><?php echo techstore_icon( 'wallet' ); // phpcs:ignore ?><?php esc_html_e( 'Paiement à la livraison', 'techstore' ); ?></span>
			<span class="pay"><?php echo techstore_icon( 'truck' ); // phpcs:ignore ?><?php esc_html_e( 'Livraison partout au Maroc', 'techstore' ); ?></span>
		</div>
	</div>
</footer>

<?php if ( techstore_whatsapp_number() ) : ?>
	<a class="wa-float" href="<?php echo esc_url( techstore_wa_link() ); ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?php echo techstore_icon( 'whatsapp' ); // phpcs:ignore ?></a>
<?php endif; ?>
<div class="toast" role="status" aria-live="polite"></div>
<?php wp_footer(); ?>
</body>
</html>
