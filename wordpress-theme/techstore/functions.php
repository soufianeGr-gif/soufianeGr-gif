<?php
/**
 * Tech Store — thème WooCommerce pour boutique informatique.
 *
 * @package TechStore
 */

defined( 'ABSPATH' ) || exit;

define( 'TECHSTORE_VERSION', '2.0.3' );
define( 'TECHSTORE_DIR', get_template_directory() );
define( 'TECHSTORE_URI', get_template_directory_uri() );

require TECHSTORE_DIR . '/inc/helpers.php';
require TECHSTORE_DIR . '/inc/customizer.php';
require TECHSTORE_DIR . '/inc/nav.php';
if ( class_exists( 'WooCommerce' ) ) {
	require TECHSTORE_DIR . '/inc/woocommerce.php';
	require TECHSTORE_DIR . '/inc/i18n-fr.php';
}

/**
 * Réglages du thème.
 */
function techstore_setup() {
	load_theme_textdomain( 'techstore', TECHSTORE_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 260, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'woocommerce', array(
		'thumbnail_image_width' => 500,
		'single_image_width'    => 900,
		'product_grid'          => array( 'default_columns' => 4, 'min_columns' => 2, 'max_columns' => 5 ),
	) );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus( array(
		'primary' => __( 'Menu principal', 'techstore' ),
		'footer'  => __( 'Pied de page — Informations', 'techstore' ),
	) );
}
add_action( 'after_setup_theme', 'techstore_setup' );

/**
 * Zones de widgets.
 */
function techstore_widgets() {
	register_sidebar( array(
		'name'          => __( 'Barre latérale boutique', 'techstore' ),
		'id'            => 'shop-sidebar',
		'description'   => __( 'Widgets affichés sous les filtres du thème (prix, catégories, marques).', 'techstore' ),
		'before_widget' => '<div id="%1$s" class="box widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3>',
		'after_title'   => '</h3>',
	) );
}
add_action( 'widgets_init', 'techstore_widgets' );

/**
 * CSS et JS.
 */
function techstore_assets() {
	// Une seule police (titres) ; le texte utilise la police du système : plus rapide.
	wp_enqueue_style( 'techstore-fonts', 'https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@700&display=swap', array(), null );
	wp_enqueue_style( 'techstore', get_stylesheet_uri(), array(), TECHSTORE_VERSION );
	wp_enqueue_script( 'techstore', TECHSTORE_URI . '/assets/js/theme.js', array(), TECHSTORE_VERSION, true );
	wp_localize_script( 'techstore', 'TechStore', array(
		'ajax'     => admin_url( 'admin-ajax.php' ),
		'wishUrl'  => techstore_wishlist_url(),
		'i18n'     => array(
			'added'      => __( '✓ Ajouté au panier', 'techstore' ),
			'wishAdd'    => __( '♥ Ajouté aux favoris', 'techstore' ),
			'wishRemove' => __( 'Retiré des favoris', 'techstore' ),
			'days'       => __( 'Jours', 'techstore' ),
			'hours'      => __( 'Heures', 'techstore' ),
			'copied'     => __( 'Lien copié', 'techstore' ),
			'min'        => __( 'Minutes', 'techstore' ),
			'sec'        => __( 'Secondes', 'techstore' ),
		),
	) );
	// Accueil : le contenu de la page (blocs) n'est pas affiché, ses CSS ne servent à rien.
	if ( is_front_page() && ! techstore_opt( 'ts_page_content' ) ) {
		foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'global-styles', 'classic-theme-styles', 'wc-blocks-style' ) as $h ) {
			wp_dequeue_style( $h );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'techstore_assets', 20 );

/**
 * Préconnexion aux polices Google.
 */
function techstore_resource_hints( $urls, $type ) {
	if ( 'preconnect' === $type ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'techstore_resource_hints', 10, 2 );

// Allègement : pas de scripts emoji ni de liens inutiles dans <head>.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );
remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );

/**
 * Crée la page « Favoris » à l'activation du thème.
 */
function techstore_activate() {
	if ( ! get_page_by_path( 'favoris' ) ) {
		$id = wp_insert_post( array(
			'post_title'   => __( 'Favoris', 'techstore' ),
			'post_name'    => 'favoris',
			'post_content' => '<!-- wp:shortcode -->[techstore_favoris]<!-- /wp:shortcode -->',
			'post_status'  => 'publish',
			'post_type'    => 'page',
		) );
		if ( $id && ! is_wp_error( $id ) ) {
			update_option( 'techstore_wishlist_page', $id );
		}
	}
}
add_action( 'after_switch_theme', 'techstore_activate' );
