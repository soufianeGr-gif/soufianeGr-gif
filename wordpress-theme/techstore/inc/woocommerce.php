<?php
/**
 * Intégration WooCommerce.
 *
 * @package TechStore
 */

defined( 'ABSPATH' ) || exit;

/* ---------------------------------------------------------------------------
 * Boucle produits & pages boutique
 * ------------------------------------------------------------------------- */

// Le thème fournit son propre conteneur (woocommerce.php) et sa barre latérale.
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );

// Le titre est affiché par le thème (woocommerce.php).
add_filter( 'woocommerce_show_page_title', '__return_false' );

// Dirham : « DH » au lieu de « د.م. ».
add_filter( 'woocommerce_currency_symbol', function ( $symbol, $currency ) {
	return 'MAD' === $currency ? 'DH' : $symbol;
}, 10, 2 );

add_filter( 'loop_shop_per_page', function () {
	return 12;
} );

add_filter( 'woocommerce_breadcrumb_defaults', function ( $args ) {
	$args['delimiter']   = ' <span class="sep">›</span> ';
	$args['wrap_before'] = '<nav class="crumb" aria-label="' . esc_attr__( "Fil d'Ariane", 'techstore' ) . '">';
	$args['wrap_after']  = '</nav>';
	$args['home']        = __( 'Accueil', 'techstore' );
	return $args;
} );

/**
 * Filtres « promo=1 » et « stock=1 » dans l'URL de la boutique.
 */
add_action( 'woocommerce_product_query', function ( $q ) {
	if ( ! empty( $_GET['promo'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$ids = wc_get_product_ids_on_sale();
		$q->set( 'post__in', $ids ? $ids : array( 0 ) );
	}
	if ( ! empty( $_GET['stock'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$meta   = (array) $q->get( 'meta_query' );
		$meta[] = array( 'key' => '_stock_status', 'value' => 'instock' );
		$q->set( 'meta_query', $meta );
	}
} );

add_filter( 'woocommerce_page_title', function ( $title ) {
	if ( is_shop() && ! empty( $_GET['promo'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return __( 'Promotions', 'techstore' );
	}
	return $title;
} );

/**
 * Badge promo en pourcentage.
 */
add_filter( 'woocommerce_sale_flash', function ( $html, $post, $product ) {
	$pct = techstore_discount( $product );
	return $pct ? '<span class="onsale badge">-' . $pct . '%</span>' : '<span class="onsale badge">' . esc_html__( 'Promo', 'techstore' ) . '</span>';
}, 10, 3 );

/**
 * Pourcentage de remise d'un produit (simple ou variable).
 */
function techstore_discount( $product ) {
	if ( ! $product || ! $product->is_on_sale() ) {
		return 0;
	}
	if ( $product->is_type( 'variable' ) ) {
		$max = 0;
		foreach ( $product->get_children() as $child_id ) {
			$v = wc_get_product( $child_id );
			if ( $v && $v->is_on_sale() && (float) $v->get_regular_price() > 0 ) {
				$max = max( $max, round( ( 1 - (float) $v->get_sale_price() / (float) $v->get_regular_price() ) * 100 ) );
			}
		}
		return (int) $max;
	}
	$reg = (float) $product->get_regular_price();
	return $reg > 0 ? (int) round( ( 1 - (float) $product->get_sale_price() / $reg ) * 100 ) : 0;
}

/**
 * Nom de la catégorie principale d'un produit.
 */
function techstore_product_cat( $product ) {
	$terms = get_the_terms( $product->get_id(), 'product_cat' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}
	// La sous-catégorie la plus précise.
	usort( $terms, function ( $a, $b ) {
		return $b->parent <=> $a->parent;
	} );
	return $terms[0]->name;
}

/**
 * Affiche une grille de produits.
 */
function techstore_products_grid( $products ) {
	if ( ! $products ) {
		return;
	}
	global $product;
	$saved = $product;
	echo '<ul class="products">';
	foreach ( $products as $p ) {
		$product = $p; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		$GLOBALS['post'] = get_post( $p->get_id() ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		setup_postdata( $GLOBALS['post'] );
		wc_get_template_part( 'content', 'product' );
	}
	echo '</ul>';
	$product = $saved; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
	wp_reset_postdata();
}

/**
 * Petite ligne produit (listes de l'accueil et barre latérale).
 */
function techstore_mini( $p ) {
	printf(
		'<a class="mini" href="%1$s"><span class="th">%2$s</span><span><span class="t">%3$s</span><span class="c">%4$s</span><span class="pr">%5$s</span></span></a>',
		esc_url( $p->get_permalink() ),
		$p->get_image( 'woocommerce_gallery_thumbnail' ), // phpcs:ignore WordPress.Security.EscapeOutput
		esc_html( $p->get_name() ),
		esc_html( techstore_product_cat( $p ) ),
		$p->get_price_html() // phpcs:ignore WordPress.Security.EscapeOutput
	);
}

/**
 * Produit de « l'offre du jour ».
 */
function techstore_deal_product() {
	$id = (int) techstore_opt( 'ts_deal_product' );
	if ( $id ) {
		$p = wc_get_product( $id );
		if ( $p && 'publish' === $p->get_status() ) {
			return $p;
		}
	}
	$ids = wc_get_product_ids_on_sale();
	if ( ! $ids ) {
		return null;
	}
	$best = null;
	$pct  = -1;
	foreach ( wc_get_products( array( 'include' => array_slice( $ids, 0, 60 ), 'limit' => 60, 'stock_status' => 'instock', 'status' => 'publish' ) ) as $p ) {
		$d = techstore_discount( $p );
		if ( $d > $pct ) {
			$pct  = $d;
			$best = $p;
		}
	}
	return $best;
}

/**
 * Liste des marques : taxonomie « Marques » de WooCommerce si utilisée, sinon l'option du thème.
 *
 * @return array Liste de array( name, url ).
 */
function techstore_brands() {
	$out   = array();
	$logos = techstore_logo_map();
	if ( taxonomy_exists( 'product_brand' ) ) {
		$terms = get_terms( array( 'taxonomy' => 'product_brand', 'hide_empty' => true, 'number' => 20 ) );
		if ( $terms && ! is_wp_error( $terms ) ) {
			foreach ( $terms as $t ) {
				$thumb = (int) get_term_meta( $t->term_id, 'thumbnail_id', true );
				$logo  = $thumb ? wp_get_attachment_image_url( $thumb, 'medium' ) : ( isset( $logos[ strtolower( $t->name ) ] ) ? $logos[ strtolower( $t->name ) ][1] : '' );
				$out[] = array( $t->name, get_term_link( $t ), $t->count, $t->slug, $logo );
			}
			return $out;
		}
	}
	$search = function ( $name ) {
		return add_query_arg( array( 's' => $name, 'post_type' => 'product' ), home_url( '/' ) );
	};
	if ( $logos ) {
		foreach ( $logos as $l ) {
			$out[] = array( $l[0], $search( $l[0] ), 0, '', $l[1] );
		}
		return $out;
	}
	foreach ( array_filter( array_map( 'trim', explode( ',', (string) techstore_opt( 'ts_brands' ) ) ) ) as $b ) {
		$out[] = array( $b, $search( $b ), 0, '', '' );
	}
	return $out;
}

/* ---------------------------------------------------------------------------
 * Header : compteur du panier (mis à jour en AJAX)
 * ------------------------------------------------------------------------- */
function techstore_cart_count_html() {
	$n = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	return '<span class="count cart-count">' . ( $n ? (int) $n : '' ) . '</span>';
}
add_filter( 'woocommerce_add_to_cart_fragments', function ( $f ) {
	$f['span.cart-count'] = techstore_cart_count_html();
	return $f;
} );

/* ---------------------------------------------------------------------------
 * Page produit
 * ------------------------------------------------------------------------- */
add_action( 'woocommerce_single_product_summary', 'techstore_single_extras', 35 );
function techstore_single_extras() {
	global $product;
	if ( ! $product ) {
		return;
	}
	if ( ! techstore_whatsapp_number() || ! techstore_opt( 'ts_show_wa_btn' ) ) {
		echo '<button type="button" class="btn ghost ts-wish-btn" data-wish="' . (int) $product->get_id() . '">' . techstore_icon( 'heart' ) . '<span>' . esc_html__( 'Ajouter aux favoris', 'techstore' ) . '</span></button>'; // phpcs:ignore WordPress.Security.EscapeOutput
		techstore_perks();
		return;
	}
	/* translators: 1: product name, 2: price, 3: URL */
	$msg = sprintf( __( 'Salam, je suis intéressé par : %1$s (%2$s) — %3$s', 'techstore' ), $product->get_name(), wp_strip_all_tags( wc_price( wc_get_price_to_display( $product ) ) ), $product->get_permalink() );
	echo '<a class="btn wa block ts-wa-order" href="' . esc_url( techstore_wa_link( html_entity_decode( $msg ) ) ) . '" target="_blank" rel="noopener">' . techstore_icon( 'whatsapp' ) . esc_html__( 'Commander via WhatsApp', 'techstore' ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo '<button type="button" class="btn ghost ts-wish-btn" data-wish="' . (int) $product->get_id() . '">' . techstore_icon( 'heart' ) . '<span>' . esc_html__( 'Ajouter aux favoris', 'techstore' ) . '</span></button>'; // phpcs:ignore WordPress.Security.EscapeOutput
	techstore_perks();
}

/**
 * Bloc « services » (page produit).
 */
function techstore_perks() {
	echo '<div class="perks">';
	echo '<div>' . techstore_icon( 'cash' ) . esc_html__( 'Paiement à la livraison', 'techstore' ) . '</div>'; // phpcs:ignore
	echo '<div>' . techstore_icon( 'truck' ) . esc_html__( 'Livraison partout au Maroc', 'techstore' ) . '</div>'; // phpcs:ignore
	echo '<div>' . techstore_icon( 'shield' ) . esc_html__( 'Produit vérifié', 'techstore' ) . '</div>'; // phpcs:ignore
	echo '<div>' . techstore_icon( 'chat' ) . esc_html__( 'Support WhatsApp', 'techstore' ) . '</div>'; // phpcs:ignore
	echo '</div>';
}

add_filter( 'woocommerce_output_related_products_args', function ( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
} );

/* ---------------------------------------------------------------------------
 * Panier : bouton « Commander via WhatsApp »
 * ------------------------------------------------------------------------- */
function techstore_cart_whatsapp_button() {
	if ( ! WC()->cart || WC()->cart->is_empty() || ! techstore_whatsapp_number() ) {
		return '';
	}
	$lines = array( __( 'Salam, je veux commander :', 'techstore' ) );
	foreach ( WC()->cart->get_cart() as $item ) {
		$p       = $item['data'];
		$lines[] = '- ' . $p->get_name() . ' x' . $item['quantity'] . ' = ' . wp_strip_all_tags( WC()->cart->get_product_subtotal( $p, $item['quantity'] ) );
	}
	$lines[] = __( 'Total :', 'techstore' ) . ' ' . wp_strip_all_tags( WC()->cart->get_total() );
	$text    = html_entity_decode( implode( "\n", $lines ) );
	return '<a class="btn wa block ts-wa-order" href="' . esc_url( techstore_wa_link( $text ) ) . '" target="_blank" rel="noopener">' . techstore_icon( 'whatsapp' ) . esc_html__( 'Commander via WhatsApp', 'techstore' ) . '</a>';
}
// Panier classique (shortcode [woocommerce_cart]).
add_action( 'woocommerce_proceed_to_checkout', function () {
	echo techstore_cart_whatsapp_button(); // phpcs:ignore WordPress.Security.EscapeOutput
}, 30 );
// Panier en blocs (par défaut sur les nouvelles installations).
add_filter( 'render_block_woocommerce/proceed-to-checkout-block', function ( $html ) {
	return $html . techstore_cart_whatsapp_button();
} );

/* ---------------------------------------------------------------------------
 * Favoris (enregistrés dans le navigateur du client)
 * ------------------------------------------------------------------------- */
add_shortcode( 'techstore_favoris', function () {
	return '<div class="ts-wishlist" data-wishlist><p class="note">' . esc_html__( 'Chargement…', 'techstore' ) . '</p></div>';
} );

function techstore_ajax_wishlist() {
	$ids = isset( $_GET['ids'] ) ? array_filter( array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_GET['ids'] ) ) ) ) ) : array(); // phpcs:ignore WordPress.Security.NonceVerification
	$ids = array_slice( $ids, 0, 60 );
	ob_start();
	$products = $ids ? wc_get_products( array( 'include' => $ids, 'limit' => 60, 'status' => 'publish', 'orderby' => 'post__in' ) ) : array();
	if ( $products ) {
		techstore_products_grid( $products );
	} else {
		echo '<div class="empty"><p>' . esc_html__( 'Aucun favori pour le moment. Cliquez sur ♡ pour en ajouter.', 'techstore' ) . '</p><a class="btn" href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'Découvrir la boutique', 'techstore' ) . '</a></div>';
	}
	wp_send_json_success( array( 'html' => ob_get_clean() ) );
}
add_action( 'wp_ajax_ts_wishlist', 'techstore_ajax_wishlist' );
add_action( 'wp_ajax_nopriv_ts_wishlist', 'techstore_ajax_wishlist' );

/* ---------------------------------------------------------------------------
 * Champs de commande adaptés au Maroc (checkout classique et blocs)
 * ------------------------------------------------------------------------- */
add_filter( 'woocommerce_default_address_fields', function ( $fields ) {
	foreach ( array( 'company', 'postcode', 'address_2' ) as $k ) {
		if ( isset( $fields[ $k ] ) ) {
			$fields[ $k ]['required'] = false;
		}
	}
	return $fields;
} );

/**
 * Boutique, catégories, marques et recherche : produits en stock d'abord,
 * puis ceux en rupture (le tri choisi par le client s'applique dans chaque groupe).
 */
function techstore_stock_first_flag( $q ) {
	$q->set( 'ts_stock_first', 1 );
}
add_action( 'woocommerce_product_query', 'techstore_stock_first_flag' );

/**
 * Ajoute l'ordre « en stock d'abord » à la requête SQL.
 */
function techstore_stock_first_clauses( $clauses, $query ) {
	global $wpdb;
	if ( is_admin() || ! $query->get( 'ts_stock_first' ) ) {
		return $clauses;
	}
	$clauses['join']   .= " LEFT JOIN {$wpdb->wc_product_meta_lookup} ts_stock ON {$wpdb->posts}.ID = ts_stock.product_id ";
	$order              = "CASE WHEN ts_stock.stock_status = 'outofstock' THEN 1 ELSE 0 END ASC";
	$clauses['orderby'] = $clauses['orderby'] ? $order . ', ' . $clauses['orderby'] : $order;
	return $clauses;
}
add_filter( 'posts_clauses', 'techstore_stock_first_clauses', 20, 2 );
