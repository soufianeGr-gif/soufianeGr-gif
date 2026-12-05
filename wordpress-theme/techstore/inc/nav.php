<?php
/**
 * Menu principal : menu WordPress si défini, sinon généré depuis les catégories WooCommerce.
 *
 * @package TechStore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Affiche le menu principal.
 */
function techstore_primary_nav() {
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu( array(
			'theme_location' => 'primary',
			'container'      => false,
			'menu_class'     => 'nav-in wrap',
			'depth'          => 2,
		) );
		return;
	}
	echo '<ul class="nav-in wrap">';
	echo '<li class="menu-item' . ( is_front_page() ? ' current-menu-item' : '' ) . '"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Accueil', 'techstore' ) . '</a></li>';
	if ( taxonomy_exists( 'product_cat' ) ) {
		$current = is_product_category() ? get_queried_object_id() : 0;
		$cats    = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => false, 'exclude' => array( (int) get_option( 'default_product_cat' ) ) ) );
		foreach ( (array) $cats as $cat ) {
			if ( is_wp_error( $cat ) ) {
				continue;
			}
			$kids = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $cat->term_id, 'hide_empty' => false ) );
			$cls  = 'menu-item' . ( $kids ? ' menu-item-has-children' : '' ) . ( $current === $cat->term_id ? ' current-menu-item' : '' );
			echo '<li class="' . esc_attr( $cls ) . '"><a href="' . esc_url( get_term_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>';
			if ( $kids && ! is_wp_error( $kids ) ) {
				echo '<ul class="sub-menu">';
				foreach ( $kids as $k ) {
					echo '<li class="menu-item"><a href="' . esc_url( get_term_link( $k ) ) . '">' . esc_html( $k->name ) . '</a></li>';
				}
				echo '</ul>';
			}
			echo '</li>';
		}
		echo '<li class="menu-item hot"><a href="' . esc_url( techstore_promo_url() ) . '">' . esc_html__( 'Promos', 'techstore' ) . '</a></li>';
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
	$pages = get_pages( array( 'sort_column' => 'menu_order,post_title', 'number' => 6, 'exclude' => array_filter( array(
		function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'shop' ) : 0,
		function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'cart' ) : 0,
		function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'checkout' ) : 0,
		function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'myaccount' ) : 0,
		(int) get_option( 'wp_page_for_privacy_policy' ),
		(int) get_option( 'page_on_front' ),
		(int) get_option( 'techstore_wishlist_page' ),
	) ) ) );
	echo '<ul class="foot-links">';
	foreach ( $pages as $p ) {
		echo '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></li>';
	}
	echo '</ul>';
}
