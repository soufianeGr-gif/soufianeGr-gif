<?php
/**
 * Page d'accueil de la boutique.
 *
 * @package TechStore
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	get_template_part( 'index' );
	return;
}

get_header();

$top_cats = get_terms( array(
	'taxonomy'   => 'product_cat',
	'parent'     => 0,
	'hide_empty' => true,
	'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
) );
$top_cats = is_wp_error( $top_cats ) ? array() : $top_cats;

// Slides du Customizer.
$arts   = array( 1 => array( 'laptop', '#3f6bff' ), 2 => array( 'desktop', '#7c9bff' ), 3 => array( 'headset', '#ff3b4a' ) );
$slides = array();
for ( $n = 1; $n <= 3; $n++ ) {
	if ( '' === trim( (string) techstore_opt( "ts_slide{$n}_title" ) ) ) {
		continue;
	}
	$link = techstore_opt( "ts_slide{$n}_link" );
	if ( ! $link ) {
		$link = 3 === $n ? techstore_promo_url() : ( isset( $top_cats[ $n - 1 ] ) ? get_term_link( $top_cats[ $n - 1 ] ) : wc_get_page_permalink( 'shop' ) );
	}
	$slides[] = array( 'n' => $n, 'link' => $link );
}
?>
<div class="wrap">

	<?php if ( $slides ) : ?>
	<section class="hero" aria-label="<?php esc_attr_e( 'Offres', 'techstore' ); ?>" data-hero>
		<div class="slides" tabindex="0">
			<?php foreach ( $slides as $i => $s ) : $n = $s['n']; ?>
				<?php $bg = techstore_slide_image( $n, 0 === $i ); ?>
				<div class="slide s<?php echo (int) $n; ?><?php echo $bg ? ' has-img' : ''; ?>">
					<?php echo $bg; // phpcs:ignore ?>
					<div class="slide-txt">
						<?php if ( techstore_opt( "ts_slide{$n}_tag" ) ) : ?><span class="tag"><?php echo esc_html( techstore_opt( "ts_slide{$n}_tag" ) ); ?></span><?php endif; ?>
						<?php echo 0 === $i ? '<h1>' : '<h2>'; ?><?php echo esc_html( techstore_opt( "ts_slide{$n}_title" ) ); ?><?php echo 0 === $i ? '</h1>' : '</h2>'; ?>
						<?php if ( techstore_opt( "ts_slide{$n}_text" ) ) : ?><p><?php echo esc_html( techstore_opt( "ts_slide{$n}_text" ) ); ?></p><?php endif; ?>
						<?php if ( techstore_opt( "ts_slide{$n}_from" ) ) : ?><div class="from"><?php esc_html_e( 'À partir de', 'techstore' ); ?> <b><?php echo esc_html( techstore_opt( "ts_slide{$n}_from" ) ); ?></b></div><?php endif; ?>
						<?php if ( techstore_opt( "ts_slide{$n}_btn" ) ) : ?><a class="btn <?php echo 3 === $n ? 'dark' : ''; ?>" href="<?php echo esc_url( $s['link'] ); ?>"><?php echo esc_html( techstore_opt( "ts_slide{$n}_btn" ) ); ?></a><?php endif; ?>
					</div>
					<?php if ( ! $bg ) : ?>
						<div class="slide-art"><?php echo techstore_art( $arts[ $n ][0], $arts[ $n ][1] ); // phpcs:ignore ?></div>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
		<?php if ( count( $slides ) > 1 ) : ?>
			<div class="dots"><?php foreach ( $slides as $i => $s ) : ?><button type="button" aria-label="<?php echo esc_attr( sprintf( __( 'Diapositive %d', 'techstore' ), $i + 1 ) ); ?>" data-slide="<?php echo (int) $i; ?>" class="<?php echo 0 === $i ? 'on' : ''; ?>"></button><?php endforeach; ?></div>
			<div class="hero-nav"><button type="button" data-step="-1" aria-label="<?php esc_attr_e( 'Précédent', 'techstore' ); ?>"><?php echo techstore_icon( 'left' ); // phpcs:ignore ?></button><button type="button" data-step="1" aria-label="<?php esc_attr_e( 'Suivant', 'techstore' ); ?>"><?php echo techstore_icon( 'right' ); // phpcs:ignore ?></button></div>
		<?php endif; ?>
	</section>
	<?php endif; ?>

	<?php if ( $top_cats ) : ?>
		<div class="chips">
			<?php foreach ( array_slice( $top_cats, 0, 10 ) as $c ) : ?>
				<a class="chip" href="<?php echo esc_url( get_term_link( $c ) ); ?>">
					<span class="ic"><?php echo techstore_cat_icon( $c ); // phpcs:ignore ?></span>
					<span><b><?php echo esc_html( $c->name ); ?></b><small><?php echo esc_html( sprintf( _n( '%d produit', '%d produits', $c->count, 'techstore' ), $c->count ) ); ?></small></span>
				</a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<div class="layout">
		<aside class="side home-side">
			<?php get_template_part( 'template-parts/cat-tree' ); ?>
			<?php
			$best = wc_get_products( array( 'limit' => 4, 'status' => 'publish', 'orderby' => 'popularity', 'stock_status' => 'instock' ) );
			if ( $best ) :
				?>
				<div class="box"><h3><?php esc_html_e( 'Meilleures ventes', 'techstore' ); ?></h3><?php array_map( 'techstore_mini', $best ); ?></div>
			<?php endif; ?>
			<?php if ( techstore_opt( 'ts_show_services' ) ) : ?>
				<?php get_template_part( 'template-parts/services' ); ?>
			<?php endif; ?>
		</aside>

		<div>
			<?php
			$new      = wc_get_products( array( 'limit' => 4, 'status' => 'publish', 'orderby' => 'date', 'order' => 'DESC' ) );
			$sale_ids = wc_get_product_ids_on_sale();
			$promo    = $sale_ids ? wc_get_products( array( 'limit' => 4, 'status' => 'publish', 'include' => array_slice( $sale_ids, 0, 40 ), 'orderby' => 'rand', 'exclude' => array_map( function ( $p ) { return $p->get_id(); }, $new ) ) ) : array();
			$cheap    = wc_get_products( array( 'limit' => 4, 'status' => 'publish', 'stock_status' => 'instock', 'orderby' => 'meta_value_num', 'meta_key' => '_price', 'order' => 'ASC' ) );
			$lists    = array_filter( array(
				__( 'Nouveautés', 'techstore' )  => $new,
				__( 'En promo', 'techstore' )    => $promo,
				__( 'Petits prix', 'techstore' ) => $cheap,
			) );
			if ( $lists ) :
				?>
				<div class="lists">
					<?php foreach ( $lists as $title => $items ) : ?>
						<div><h3 class="sec-h"><?php echo esc_html( $title ); ?></h3><?php array_map( 'techstore_mini', $items ); ?></div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php
			$deal = techstore_deal_product();
			if ( $deal ) :
				$end = $deal->get_date_on_sale_to();
				?>
				<h3 class="sec-h"><?php esc_html_e( 'Offre du jour', 'techstore' ); ?></h3>
				<section class="deal">
					<a class="art" href="<?php echo esc_url( $deal->get_permalink() ); ?>"><?php echo $deal->get_image( 'woocommerce_single' ); // phpcs:ignore ?></a>
					<div>
						<span class="lbl"><?php echo esc_html( techstore_product_cat( $deal ) ); ?></span>
						<h3><a href="<?php echo esc_url( $deal->get_permalink() ); ?>"><?php echo esc_html( $deal->get_name() ); ?></a></h3>
						<?php if ( $deal->get_short_description() ) : ?><div class="desc"><?php echo wp_kses_post( wp_trim_words( $deal->get_short_description(), 30 ) ); ?></div><?php endif; ?>
						<div class="pr big"><?php echo $deal->get_price_html(); // phpcs:ignore ?></div>
						<?php if ( $deal->is_on_sale() && $deal->is_type( 'simple' ) ) : ?>
							<p class="desc"><?php esc_html_e( 'Vous économisez', 'techstore' ); ?> <b><?php echo wp_kses_post( wc_price( (float) $deal->get_regular_price() - (float) $deal->get_sale_price() ) ); ?></b></p>
						<?php endif; ?>
						<span class="lbl"><?php esc_html_e( "L'offre se termine dans", 'techstore' ); ?></span>
						<div class="timer" data-end="<?php echo $end ? (int) $end->getTimestamp() * 1000 : ''; ?>"></div>
						<div class="buy">
							<?php if ( $deal->is_purchasable() && $deal->is_in_stock() && $deal->is_type( 'simple' ) ) : ?>
								<a href="<?php echo esc_url( $deal->add_to_cart_url() ); ?>" data-quantity="1" data-product_id="<?php echo (int) $deal->get_id(); ?>" class="btn add_to_cart_button ajax_add_to_cart" rel="nofollow"><?php esc_html_e( 'Ajouter au panier', 'techstore' ); ?></a>
							<?php endif; ?>
							<a class="btn ghost" href="<?php echo esc_url( $deal->get_permalink() ); ?>"><?php esc_html_e( 'Détails', 'techstore' ); ?></a>
						</div>
					</div>
				</section>
			<?php endif; ?>

			<?php
			$panels = array( 'all' => array( __( 'Tous', 'techstore' ), wc_get_products( array( 'limit' => 8, 'status' => 'publish', 'orderby' => 'date', 'order' => 'DESC' ) ) ) );
			foreach ( array_slice( $top_cats, 0, 6 ) as $c ) {
				$items = wc_get_products( array( 'limit' => 8, 'status' => 'publish', 'category' => array( $c->slug ) ) );
				if ( $items ) {
					$panels[ $c->slug ] = array( $c->name, $items );
				}
			}
			if ( $panels['all'][1] ) :
				?>
				<section class="tabbed" data-tabs>
					<div class="grid-head">
						<h3 class="sec-h"><?php esc_html_e( 'Nos produits', 'techstore' ); ?></h3>
						<div class="tabs" role="tablist">
							<?php $first = true; foreach ( $panels as $key => $panel ) : ?>
								<button type="button" role="tab" data-tab="<?php echo esc_attr( $key ); ?>" class="<?php echo $first ? 'on' : ''; ?>" aria-selected="<?php echo $first ? 'true' : 'false'; ?>"><?php echo esc_html( $panel[0] ); ?></button>
							<?php $first = false; endforeach; ?>
						</div>
					</div>
					<?php $first = true; foreach ( $panels as $key => $panel ) : ?>
						<div class="panel" data-panel="<?php echo esc_attr( $key ); ?>" <?php echo $first ? '' : 'hidden'; ?>>
							<?php techstore_products_grid( $panel[1] ); ?>
						</div>
					<?php $first = false; endforeach; ?>
					<div class="center"><a class="btn ghost" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Voir tous les produits', 'techstore' ); ?></a></div>
				</section>
			<?php endif; ?>

			<?php
			$logos = array_filter( techstore_brands(), function ( $b ) {
				return '' !== $b[4];
			} );
			if ( $logos ) :
				?>
				<h3 class="sec-h"><?php esc_html_e( 'Nos marques', 'techstore' ); ?></h3>
				<div class="brand-logos">
					<?php foreach ( $logos as $b ) : ?>
						<a href="<?php echo esc_url( $b[1] ); ?>" title="<?php echo esc_attr( $b[0] ); ?>"><img src="<?php echo esc_url( $b[4] ); ?>" alt="<?php echo esc_attr( $b[0] ); ?>" loading="lazy" decoding="async" width="160" height="60"></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php if ( count( $top_cats ) >= 2 ) : ?>
				<div class="strip">
					<?php foreach ( array( array( 2, 'p1', 'gpu', '#7c9bff' ), array( 3, 'p2', 'monitor', '#9fb4ff' ) ) as $b ) : ?>
						<?php $c = isset( $top_cats[ $b[0] ] ) ? $top_cats[ $b[0] ] : $top_cats[ $b[0] - 2 ]; ?>
						<a class="promo <?php echo esc_attr( $b[1] ); ?>" href="<?php echo esc_url( get_term_link( $c ) ); ?>">
							<div><span><?php echo esc_html( $c->name ); ?></span><h3><?php echo $c->description ? esc_html( wp_trim_words( $c->description, 8 ) ) : esc_html( sprintf( __( 'Découvrez nos %s', 'techstore' ), mb_strtolower( $c->name ) ) ); ?></h3><span class="btn"><?php esc_html_e( 'Explorer', 'techstore' ); ?></span></div>
							<?php echo techstore_art( $b[2], $b[3] ); // phpcs:ignore ?>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<?php
	// Contenu de l'ancienne page d'accueil (Elementor…) : seulement si activé dans le Customizer.
	if ( 'page' === get_option( 'show_on_front' ) && techstore_opt( 'ts_page_content' ) ) {
		while ( have_posts() ) {
			the_post();
			if ( trim( get_the_content() ) ) {
				echo '<div class="entry home-content">';
				the_content();
				echo '</div>';
			}
		}
	}
	?>
</div>
<?php
get_footer();
