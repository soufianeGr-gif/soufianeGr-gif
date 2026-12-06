<?php
/**
 * Menu principal : menu WordPress si défini, sinon généré depuis les catégories WooCommerce.
 *
 * @package TechStore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Catégories principales (hors « Non classé »).
 */
function techstore_top_cats() {
	static $cats = null;
	if ( null === $cats ) {
		$cats = taxonomy_exists( 'product_cat' ) ? get_terms( array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => true,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		) ) : array();
		$cats = is_wp_error( $cats ) ? array() : $cats;
	}
	return $cats;
}

/**
 * Bouton « Nos catégories » + méga-menu.
 */
function techstore_mega_menu() {
	$cached = get_transient( 'techstore_mega' );
	if ( false !== $cached && ! is_customize_preview() ) {
		echo $cached; // phpcs:ignore WordPress.Security.EscapeOutput
		return;
	}
	ob_start();
	techstore_mega_menu_html();
	$html = ob_get_clean();
	set_transient( 'techstore_mega', $html, 6 * HOUR_IN_SECONDS );
	echo $html; // phpcs:ignore WordPress.Security.EscapeOutput
}

/**
 * Vide le cache du méga-menu quand produits ou catégories changent.
 */
function techstore_flush_mega() {
	delete_transient( 'techstore_mega' );
}
foreach ( array( 'save_post_product', 'created_product_cat', 'edited_product_cat', 'delete_product_cat', 'woocommerce_product_set_stock_status', 'switch_theme' ) as $techstore_hook ) {
	add_action( $techstore_hook, 'techstore_flush_mega' );
}

/**
 * HTML du méga-menu.
 */
function techstore_mega_menu_html() {
	$cats = techstore_top_cats();
	if ( ! $cats ) {
		return;
	}
	echo '<div class="mega-wrap">';
	echo '<button type="button" class="cat-btn" aria-expanded="false" aria-controls="mega">' . esc_html__( 'Nos catégories', 'techstore' ) . techstore_icon( 'menu' ) . '</button>'; // phpcs:ignore
	echo '<div class="mega" id="mega"><ul class="mega-l">';
	foreach ( $cats as $i => $c ) {
		$kids = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $c->term_id, 'hide_empty' => true ) );
		$kids = is_wp_error( $kids ) ? array() : $kids;
		echo '<li class="' . ( 0 === $i ? 'on' : '' ) . '">';
		echo '<a class="mega-top" href="' . esc_url( get_term_link( $c ) ) . '"><span class="ic">' . techstore_cat_icon( $c ) . '</span>' . esc_html( $c->name ) . techstore_icon( 'right' ) . '</a>'; // phpcs:ignore
		echo '<div class="mega-r"><div class="mega-h"><div><small>' . esc_html__( 'Catégorie', 'techstore' ) . '</small><b>' . esc_html( $c->name ) . '</b></div><a class="btn line" href="' . esc_url( get_term_link( $c ) ) . '">' . esc_html__( 'Voir tout', 'techstore' ) . techstore_icon( 'right' ) . '</a></div>'; // phpcs:ignore
		if ( $kids ) {
			echo '<div class="mega-grid">';
			foreach ( $kids as $k ) {
				echo '<a href="' . esc_url( get_term_link( $k ) ) . '"><span class="ic">' . techstore_cat_icon( $k ) . '</span><span>' . esc_html( $k->name ) . '<small>' . esc_html( sprintf( _n( '%d produit', '%d produits', $k->count, 'techstore' ), $k->count ) ) . '</small></span>' . techstore_icon( 'right' ) . '</a>'; // phpcs:ignore
			}
			echo '</div>';
		}
		$picks = wc_get_products( array( 'limit' => 2, 'status' => 'publish', 'category' => array( $c->slug ), 'stock_status' => 'instock', 'orderby' => 'date', 'order' => 'DESC' ) );
		if ( $picks ) {
			echo '<div class="mega-picks">';
			foreach ( $picks as $p ) {
				echo '<a href="' . esc_url( $p->get_permalink() ) . '"><span class="th">' . $p->get_image( 'woocommerce_gallery_thumbnail' ) . '</span><span><small>' . esc_html__( 'Sélection', 'techstore' ) . '</small><b>' . esc_html( $p->get_name() ) . '</b><span class="pr">' . $p->get_price_html() . '</span></span></a>'; // phpcs:ignore
			}
			echo '</div>';
		}
		echo '</div></li>';
	}
	echo '</ul></div></div>';
}

/**
 * Liens de navigation : menu WordPress « Menu principal » si défini, sinon liens utiles.
 */
function techstore_primary_nav() {
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu( array(
			'theme_location' => 'primary',
			'container'      => false,
			'menu_class'     => 'nav-in',
			'depth'          => 2,
		) );
		return;
	}
	$shop = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
	echo '<ul class="nav-in">';
	echo '<li class="menu-item btn-item"><a class="nav-btn outline" href="' . esc_url( $shop ) . '">' . esc_html__( 'Boutique', 'techstore' ) . '</a></li>';
	echo '<li class="menu-item btn-item hot"><a class="nav-btn dark" href="' . esc_url( techstore_promo_url() ) . '">' . techstore_icon( 'bolt' ) . esc_html__( 'Promos', 'techstore' ) . '</a></li>'; // phpcs:ignore
	echo '<li class="menu-item' . ( is_front_page() ? ' current-menu-item' : '' ) . '"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Accueil', 'techstore' ) . '</a></li>';
	echo '<li class="menu-item"><a href="' . esc_url( add_query_arg( 'orderby', 'date', $shop ) ) . '">' . esc_html__( 'Nouveautés', 'techstore' ) . ' <span class="new-tag">' . esc_html__( 'New', 'techstore' ) . '</span></a></li>';
	foreach ( array_slice( techstore_info_pages(), 0, 3 ) as $p ) {
		echo '<li class="menu-item"><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Lien vers la boutique filtrée sur les produits en promotion.
 */
function techstore_promo_url() {
	$shop = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
	return add_query_arg( 'promo', '1', $shop );
}

/**
 * Liens « Informations » du pied de page si aucun menu n'est défini.
 */
function techstore_footer_nav() {
	if ( has_nav_menu( 'footer' ) ) {
		wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'foot-links', 'depth' => 1 ) );
		return;
	}
	echo '<ul class="foot-links">';
	foreach ( techstore_info_pages() as $p ) {
		echo '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Pages d'information (hors pages WooCommerce, accueil, favoris).
 */
function techstore_info_pages() {
	static $pages = null;
	if ( null === $pages ) {
		$pages = get_pages( array( 'sort_column' => 'menu_order,post_title', 'number' => 6, 'exclude' => array_filter( array(
			function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'shop' ) : 0,
			function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'cart' ) : 0,
			function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'checkout' ) : 0,
			function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'myaccount' ) : 0,
			(int) get_option( 'wp_page_for_privacy_policy' ),
			(int) get_option( 'page_on_front' ),
			(int) get_option( 'techstore_wishlist_page' ),
		) ) ) );
	}
	return $pages;
}

/**
 * Menus créés en anglais : affiche les libellés courants en français
 * (le menu enregistré n'est pas modifié).
 */
function techstore_menu_titles_fr( $title ) {
	$map = array(
		'home'          => 'Accueil',
		'shop'          => 'Boutique',
		'store'         => 'Boutique',
		'cart'          => 'Panier',
		'checkout'      => 'Commande',
		'my account'    => 'Mon compte',
		'contact'       => 'Contact',
		'contact us'    => 'Contact',
		'about'         => 'À propos',
		'about us'      => 'À propos',
		'blog'          => 'Blog',
		'wishlist'      => 'Favoris',
		'screen'        => 'Écran',
		'screens'       => 'Écrans',
		'ecran'         => 'Écran',
		'ecrans'        => 'Écrans',
		'accessories'   => 'Accessoires',
		'components'    => 'Composants',
	);
	$k = strtolower( trim( wp_strip_all_tags( $title ) ) );
	return isset( $map[ $k ] ) ? $map[ $k ] : $title;
}
add_filter( 'nav_menu_item_title', 'techstore_menu_titles_fr', 5 );
