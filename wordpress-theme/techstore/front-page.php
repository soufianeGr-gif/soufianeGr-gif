<?php
/**
 * Page d'accueil de la boutique.
 *
 * Sections : slider, catégories, bandeau promo, vitrines (nouveautés, meilleures ventes, promos),
 * sections par catégorie (fond sombre), marques, services.
 *
 * @package TechStore
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	get_template_part( 'index' );
	return;
}

get_header();

$top_cats = techstore_top_cats();
$shop_url = wc_get_page_permalink( 'shop' );

/**
 * Vitrine : panneau à gauche + produits défilants à droite.
 */
$showcase = function ( $args ) {
	if ( empty( $args['products'] ) ) {
		return;
	}
	$bg = $args['image'] ? ' style="--bg:url(' . esc_url( $args['image'] ) . ')"' : '';
	?>
	<section class="showcase<?php echo $args['dark'] ? ' on-dark' : ''; ?>">
		<div class="sc-panel<?php echo $args['image'] ? ' has-bg' : ''; ?>"<?php echo $bg; // phpcs:ignore ?>>
			<?php if ( $args['tag'] ) : ?><span class="kicker"><?php echo esc_html( $args['tag'] ); ?></span><?php endif; ?>
			<h2><?php echo esc_html( $args['title'] ); ?></h2>
			<?php if ( $args['text'] ) : ?><p><?php echo esc_html( $args['text'] ); ?></p><?php endif; ?>
			<?php if ( ! empty( $args['points'] ) ) : ?>
				<ul class="ticks"><?php foreach ( $args['points'] as $pt ) : ?><li><?php echo techstore_icon( 'check' ); // phpcs:ignore ?><?php echo esc_html( $pt ); ?></li><?php endforeach; ?></ul>
			<?php endif; ?>
			<a class="btn" href="<?php echo esc_url( $args['link'] ); ?>"><?php echo esc_html( $args['btn'] ); ?><?php echo techstore_icon( 'arrow' ); // phpcs:ignore ?></a>
		</div>
		<div class="rail" data-rail>
			<button type="button" class="rail-btn prev" data-dir="-1" aria-label="<?php esc_attr_e( 'Précédent', 'techstore' ); ?>"><?php echo techstore_icon( 'left' ); // phpcs:ignore ?></button>
			<?php techstore_products_grid( $args['products'], 'rail-track' ); ?>
			<button type="button" class="rail-btn next" data-dir="1" aria-label="<?php esc_attr_e( 'Suivant', 'techstore' ); ?>"><?php echo techstore_icon( 'right' ); // phpcs:ignore ?></button>
		</div>
	</section>
	<?php
};

// Slides du Customizer.
$arts   = array( 1 => array( 'laptop', '#3f6bff' ), 2 => array( 'desktop', '#7c9bff' ), 3 => array( 'headset', '#19c3ff' ) );
$slides = array();
for ( $n = 1; $n <= 3; $n++ ) {
	if ( '' === trim( (string) techstore_opt( "ts_slide{$n}_title" ) ) ) {
		continue;
	}
	$link = techstore_opt( "ts_slide{$n}_link" );
	if ( ! $link ) {
		$link = 3 === $n ? techstore_promo_url() : ( isset( $top_cats[ $n - 1 ] ) ? get_term_link( $top_cats[ $n - 1 ] ) : $shop_url );
	}
	$slides[] = array( 'n' => $n, 'link' => $link );
}
?>
<div class="wrap home-wrap">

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
						<?php if ( techstore_opt( "ts_slide{$n}_btn" ) ) : ?><a class="btn" href="<?php echo esc_url( $s['link'] ); ?>"><?php echo esc_html( techstore_opt( "ts_slide{$n}_btn" ) ); ?><?php echo techstore_icon( 'arrow' ); // phpcs:ignore ?></a><?php endif; ?>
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
		<section class="cat-tiles rail" data-rail aria-label="<?php esc_attr_e( 'Catégories', 'techstore' ); ?>">
			<button type="button" class="rail-btn prev" data-dir="-1" aria-label="<?php esc_attr_e( 'Précédent', 'techstore' ); ?>"><?php echo techstore_icon( 'left' ); // phpcs:ignore ?></button>
			<div class="rail-track">
				<?php foreach ( $top_cats as $c ) : ?>
					<a class="cat-tile" href="<?php echo esc_url( get_term_link( $c ) ); ?>">
						<span class="ct-img"><?php echo techstore_cat_image( $c ); // phpcs:ignore ?></span>
						<b><?php echo esc_html( $c->name ); ?></b>
						<small><?php echo esc_html( sprintf( _n( '%d produit', '%d produits', $c->count, 'techstore' ), $c->count ) ); ?></small>
					</a>
				<?php endforeach; ?>
			</div>
			<button type="button" class="rail-btn next" data-dir="1" aria-label="<?php esc_attr_e( 'Suivant', 'techstore' ); ?>"><?php echo techstore_icon( 'right' ); // phpcs:ignore ?></button>
		</section>
	<?php endif; ?>

	<?php
	if ( techstore_opt( 'ts_sale_show' ) ) :
		$end  = 0;
		$date = trim( (string) techstore_opt( 'ts_sale_end' ) );
		if ( $date && strtotime( $date . ' 23:59:59' ) ) {
			$end = strtotime( $date . ' 23:59:59 ' . wp_timezone_string() );
		}
		if ( ! $end ) {
			$deal = techstore_deal_product();
			$to   = $deal ? $deal->get_date_on_sale_to() : null;
			$end  = $to ? $to->getTimestamp() : strtotime( 'last day of this month 23:59:59 ' . wp_timezone_string() );
		}
		$sale_link = techstore_opt( 'ts_sale_link' ) ? techstore_opt( 'ts_sale_link' ) : techstore_promo_url();
		$sale_cats = array_slice( $top_cats, 0, 4 );
		?>
		<section class="sale-band">
			<div class="sb-tag"><?php echo techstore_icon( 'bolt' ); // phpcs:ignore ?><span><?php echo esc_html( techstore_opt( 'ts_sale_tag' ) ); ?></span></div>
			<div class="sb-txt">
				<h2><?php echo esc_html( techstore_opt( 'ts_sale_title' ) ); ?></h2>
				<p><?php echo esc_html( techstore_opt( 'ts_sale_text' ) ); ?></p>
				<?php if ( $sale_cats ) : ?>
					<ul><?php foreach ( $sale_cats as $c ) : ?><li><?php echo esc_html( $c->name ); ?></li><?php endforeach; ?></ul>
				<?php endif; ?>
			</div>
			<div class="timer" data-end="<?php echo (int) $end * 1000; ?>"></div>
			<a class="btn" href="<?php echo esc_url( $sale_link ); ?>"><?php esc_html_e( 'Voir les offres', 'techstore' ); ?><?php echo techstore_icon( 'right' ); // phpcs:ignore ?></a>
		</section>
	<?php endif; ?>

	<?php
	// Vitrines : chaque section montre des produits différents.
	$new_items = techstore_home_products( array( 'order' => 'date' ) );
	$shown     = array_map( function ( $p ) { return $p->get_id(); }, $new_items );
	$second    = null;

	$best = techstore_home_products( array( 'order' => 'sales', 'min_sales' => 1, 'exclude' => $shown ) );
	if ( count( $best ) >= 4 ) {
		$second = array(
			'tag'   => __( 'Top ventes', 'techstore' ),
			'title' => __( 'Meilleures ventes', 'techstore' ),
			'text'  => __( 'Les produits préférés de nos clients.', 'techstore' ),
			'link'  => add_query_arg( 'orderby', 'popularity', $shop_url ),
			'items' => $best,
		);
	}
	if ( ! $second ) {
		$feat = techstore_home_products( array( 'featured' => true, 'exclude' => $shown ) );
		if ( count( $feat ) >= 4 ) {
			$second = array(
				'tag'   => __( 'Sélection', 'techstore' ),
				'title' => __( 'Coups de cœur', 'techstore' ),
				'text'  => __( 'Nos produits recommandés du moment.', 'techstore' ),
				'link'  => $shop_url,
				'items' => $feat,
			);
		}
	}
	if ( ! $second ) {
		// Catégorie principale la moins présente dans les nouveautés.
		$best_cat = null;
		$best_n   = PHP_INT_MAX;
		foreach ( $top_cats as $c ) {
			$items = techstore_home_products( array( 'cat' => $c->term_id, 'exclude' => $shown ) );
			if ( count( $items ) < 4 ) {
				continue;
			}
			$in_new = 0;
			foreach ( $new_items as $np ) {
				$in_new += has_term( $c->term_id, 'product_cat', $np->get_id() ) || array_intersect( $np->get_category_ids(), (array) get_term_children( $c->term_id, 'product_cat' ) ) ? 1 : 0;
			}
			if ( $in_new < $best_n ) {
				$best_n   = $in_new;
				$best_cat = array( $c, $items );
			}
		}
		if ( $best_cat ) {
			$second = array(
				'tag'   => __( 'Sélection', 'techstore' ),
				'title' => $best_cat[0]->name,
				'text'  => $best_cat[0]->description ? wp_trim_words( $best_cat[0]->description, 14 ) : sprintf( __( 'Notre sélection %s, disponible en stock.', 'techstore' ), mb_strtolower( $best_cat[0]->name ) ),
				'link'  => get_term_link( $best_cat[0] ),
				'items' => $best_cat[1],
			);
		}
	}
	if ( $second ) {
		$shown = array_merge( $shown, array_map( function ( $p ) { return $p->get_id(); }, $second['items'] ) );
	}

	$sale_ids   = wc_get_product_ids_on_sale();
	$sale_items = $sale_ids ? techstore_home_products( array( 'ids' => $sale_ids, 'exclude' => $shown ) ) : array();
	if ( count( $sale_items ) < 4 && $sale_ids ) {
		$sale_items = techstore_home_products( array( 'ids' => $sale_ids, 'exclude' => array_slice( $shown, 0, count( $new_items ) ) ) );
	}

	$showcase( array(
		'tag'      => __( 'Nouveau', 'techstore' ),
		'title'    => __( 'Nouveautés', 'techstore' ),
		'text'     => __( 'Les dernières sorties gaming et high-tech à ne pas manquer.', 'techstore' ),
		'image'    => techstore_slide_url( 2 ),
		'link'     => add_query_arg( 'orderby', 'date', $shop_url ),
		'btn'      => __( 'Voir tout', 'techstore' ),
		'products' => $new_items,
		'dark'     => false,
	) );
	if ( $second ) {
		$showcase( array(
			'tag'      => $second['tag'],
			'title'    => $second['title'],
			'text'     => $second['text'],
			'image'    => techstore_slide_url( 1 ),
			'link'     => $second['link'],
			'btn'      => __( 'Voir tout', 'techstore' ),
			'products' => $second['items'],
			'dark'     => false,
		) );
	}

	// Sections sombres par catégorie (onglets = sous-catégories).
	$dark = array();
	$want = array_filter( array_map( 'trim', explode( ',', (string) techstore_opt( 'ts_dark_cats' ) ) ) );
	foreach ( $top_cats as $c ) {
		if ( $want ? in_array( $c->slug, $want, true ) : true ) {
			$kids = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $c->term_id, 'hide_empty' => true ) );
			if ( $kids && ! is_wp_error( $kids ) ) {
				$dark[] = array( $c, array_slice( $kids, 0, 5 ) );
			}
		}
	}
	$dark = array_slice( $dark, 0, $want ? 4 : 2 );
	foreach ( $dark as $d_i => $d ) :
		list( $cat, $kids ) = $d;
		$panels = array();
		foreach ( $kids as $k ) {
			$items = techstore_home_products( array( 'cat' => $k->term_id, 'instock' => false ) );
			if ( $items ) {
				$panels[] = array( $k, $items );
			}
		}
		if ( ! $panels ) {
			continue;
		}
		?>
		<section class="dark-sec" data-tabs>
			<div class="ds-head">
				<h2><span class="slash"></span><?php echo esc_html( $cat->name ); ?></h2>
				<p><?php echo $cat->description ? esc_html( wp_trim_words( $cat->description, 18 ) ) : esc_html( sprintf( __( 'Notre sélection %s, testée et livrée partout au Maroc.', 'techstore' ), mb_strtolower( $cat->name ) ) ); ?></p>
			</div>
			<div class="ds-tabs" role="tablist">
				<?php foreach ( $panels as $i => $pn ) : ?>
					<button type="button" role="tab" data-tab="<?php echo esc_attr( $pn[0]->slug ); ?>" class="<?php echo 0 === $i ? 'on' : ''; ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"><span class="ic"><?php echo techstore_cat_icon( $pn[0] ); // phpcs:ignore ?></span><?php echo esc_html( $pn[0]->name ); ?></button>
				<?php endforeach; ?>
				<a class="ds-all" href="<?php echo esc_url( get_term_link( $cat ) ); ?>"><?php esc_html_e( 'Voir tout', 'techstore' ); ?><?php echo techstore_icon( 'right' ); // phpcs:ignore ?></a>
			</div>
			<?php foreach ( $panels as $i => $pn ) : ?>
				<div class="ds-panel" data-panel="<?php echo esc_attr( $pn[0]->slug ); ?>" <?php echo 0 === $i ? '' : 'hidden'; ?>>
					<?php
					$showcase( array(
						'tag'      => $cat->name,
						'title'    => $pn[0]->name,
						'text'     => $pn[0]->description ? wp_trim_words( $pn[0]->description, 14 ) : sprintf( _n( '%d produit disponible', '%d produits disponibles', $pn[0]->count, 'techstore' ), $pn[0]->count ),
						'points'   => array( __( 'Produits vérifiés', 'techstore' ), __( 'Paiement à la livraison', 'techstore' ), __( 'Livraison partout au Maroc', 'techstore' ) ),
						'image'    => techstore_slide_url( 0 === $d_i ? 2 : 1 ),
						'link'     => get_term_link( $pn[0] ),
						'btn'      => __( 'Découvrir la sélection', 'techstore' ),
						'products' => $pn[1],
						'dark'     => true,
					) );
					?>
				</div>
			<?php endforeach; ?>
		</section>
	<?php endforeach; ?>

	<?php
	$showcase( array(
		'tag'      => __( 'Promos', 'techstore' ),
		'title'    => __( 'Bons plans', 'techstore' ),
		'text'     => __( 'Les meilleures remises du moment, dans la limite des stocks.', 'techstore' ),
		'image'    => techstore_slide_url( 3 ),
		'link'     => techstore_promo_url(),
		'btn'      => __( 'Voir les promos', 'techstore' ),
		'products' => $sale_items,
		'dark'     => false,
	) );
	?>

	<?php
	$logos = array_filter( techstore_brands(), function ( $b ) {
		return '' !== $b[4];
	} );
	if ( $logos ) :
		?>
		<section class="brands-sec">
			<div class="bs-head">
				<span class="kicker"><?php esc_html_e( 'Nos marques', 'techstore' ); ?></span>
				<h2><?php esc_html_e( 'Les marques qui comptent', 'techstore' ); ?></h2>
				<p><?php esc_html_e( 'Laptops, composants et périphériques des plus grandes marques.', 'techstore' ); ?></p>
			</div>
			<div class="rail" data-rail>
				<button type="button" class="rail-btn prev" data-dir="-1" aria-label="<?php esc_attr_e( 'Précédent', 'techstore' ); ?>"><?php echo techstore_icon( 'left' ); // phpcs:ignore ?></button>
				<div class="rail-track brand-logos">
					<?php foreach ( $logos as $b ) : ?>
						<a class="brand-card" href="<?php echo esc_url( $b[1] ); ?>">
							<span class="bl"><img src="<?php echo esc_url( $b[4] ); ?>" alt="<?php echo esc_attr( $b[0] ); ?>" loading="lazy" decoding="async" width="160" height="60"></span>
							<span class="bx"><?php esc_html_e( 'Explorer', 'techstore' ); ?><?php echo techstore_icon( 'arrow' ); // phpcs:ignore ?></span>
						</a>
					<?php endforeach; ?>
				</div>
				<button type="button" class="rail-btn next" data-dir="1" aria-label="<?php esc_attr_e( 'Suivant', 'techstore' ); ?>"><?php echo techstore_icon( 'right' ); // phpcs:ignore ?></button>
			</div>
		</section>
	<?php endif; ?>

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
