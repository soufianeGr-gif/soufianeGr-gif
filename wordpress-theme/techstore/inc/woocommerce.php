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
function techstore_products_grid( $products, $class = '' ) {
	if ( ! $products ) {
		return;
	}
	global $product;
	$saved = $product;
	echo '<ul class="products ' . esc_attr( $class ) . '">';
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
	$f['span.cart-count']    = techstore_cart_count_html();
	$f['span.ts-cart-total'] = techstore_cart_total_html();
	return $f;
} );

/**
 * Total du panier (header).
 */
function techstore_cart_total_html() {
	$t = WC()->cart ? WC()->cart->get_cart_contents_total() + WC()->cart->get_cart_contents_tax() : 0;
	return '<span class="ts-cart-total">' . wp_kses_post( wc_price( $t ) ) . '</span>';
}

/**
 * Caractéristiques d'un produit (attributs visibles) : [ [ libellé, valeur ], … ].
 */
function techstore_specs( $product, $limit = 0 ) {
	$out = array();
	foreach ( $product->get_attributes() as $attr ) {
		if ( ! $attr->get_visible() ) {
			continue;
		}
		if ( $attr->is_taxonomy() ) {
			$vals = wc_get_product_terms( $product->get_id(), $attr->get_name(), array( 'fields' => 'names' ) );
		} else {
			$vals = $attr->get_options();
		}
		$vals = array_filter( array_map( 'trim', (array) $vals ) );
		if ( ! $vals ) {
			continue;
		}
		$out[] = array( wc_attribute_label( $attr->get_name(), $product ), implode( ', ', $vals ) );
		if ( $limit && count( $out ) >= $limit ) {
			break;
		}
	}
	return $out;
}

/**
 * Boutique : boutons « grille / liste ».
 */
add_action( 'woocommerce_before_shop_loop', function () {
	echo '<div class="view-tg" role="group" aria-label="' . esc_attr__( 'Affichage', 'techstore' ) . '">';
	echo '<button type="button" data-view="grid" aria-label="' . esc_attr__( 'Grille', 'techstore' ) . '">' . techstore_icon( 'grid' ) . '</button>'; // phpcs:ignore
	echo '<button type="button" data-view="list" aria-label="' . esc_attr__( 'Liste', 'techstore' ) . '">' . techstore_icon( 'list' ) . '</button>'; // phpcs:ignore
	echo '</div>';
}, 25 );

/* ---------------------------------------------------------------------------
 * Page produit : galerie | caractéristiques | achat
 * ------------------------------------------------------------------------- */
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
add_action( 'woocommerce_single_product_summary', 'techstore_single_head', 5 );
add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 8 );
add_action( 'woocommerce_single_product_summary', 'techstore_single_ref', 9 );
add_action( 'woocommerce_single_product_summary', 'techstore_single_boxes', 20 );
add_action( 'woocommerce_single_product_summary', 'techstore_single_extras', 35 );
add_action( 'woocommerce_before_single_product_summary', 'techstore_single_specs', 25 );

/**
 * Disponibilité + prix + économie.
 */
function techstore_single_head() {
	global $product;
	$in = $product->is_in_stock();
	echo '<div class="buy-head"><span class="stock-pill ' . ( $in ? 'in' : 'out' ) . '">' . techstore_icon( $in ? 'check' : 'box' ) . ( $in ? esc_html__( 'En stock', 'techstore' ) : esc_html__( 'Rupture de stock', 'techstore' ) ) . '</span>'; // phpcs:ignore
	echo '<div class="buy-price">';
	woocommerce_template_single_price();
	if ( $product->is_on_sale() && $product->is_type( 'simple' ) ) {
		/* translators: %s: amount saved */
		echo '<span class="save">' . sprintf( esc_html__( 'Économie %s', 'techstore' ), wp_kses_post( wc_price( (float) $product->get_regular_price() - (float) $product->get_sale_price() ) ) ) . '</span>';
	}
	echo '</div></div>';
}

/**
 * Note, référence et catégorie sous le titre.
 */
function techstore_single_ref() {
	global $product;
	echo '<div class="ref-line">';
	if ( wc_review_ratings_enabled() && $product->get_rating_count() ) {
		echo wc_get_rating_html( $product->get_average_rating() ); // phpcs:ignore
	}
	$cat = techstore_product_cat( $product );
	if ( $cat ) {
		echo '<span>' . esc_html( $cat ) . '</span>';
	}
	if ( $product->get_sku() ) {
		echo '<span class="sku">' . esc_html__( 'Réf.', 'techstore' ) . ' ' . esc_html( $product->get_sku() ) . '</span>';
	}
	echo '</div>';
}

/**
 * Paiement / livraison.
 */
function techstore_single_boxes() {
	echo '<div class="buy-boxes">';
	echo '<div>' . techstore_icon( 'wallet' ) . '<span><b>' . esc_html__( 'Paiement à la livraison', 'techstore' ) . '</b><small>' . esc_html__( 'Payez à la réception', 'techstore' ) . '</small></span></div>'; // phpcs:ignore
	echo '<div>' . techstore_icon( 'truck' ) . '<span><b>' . esc_html__( 'Livraison rapide', 'techstore' ) . '</b><small>' . esc_html__( 'Partout au Maroc', 'techstore' ) . '</small></span></div>'; // phpcs:ignore
	echo '</div>';
}

/**
 * Colonne du milieu : caractéristiques principales.
 */
function techstore_single_specs() {
	global $product;
	$specs = techstore_specs( $product );
	$short = $product->get_short_description();
	if ( ! $specs && ! $short ) {
		return;
	}
	// Nettoie la description courte (paragraphes vides ajoutés par l'éditeur).
	$short = preg_replace( '#<p>(\s|&nbsp;|\xC2\xA0)*</p>#u', '', (string) $short );
	$own_h = (bool) preg_match( '#<h[1-6][^>]*>#i', $short );
	echo '<div class="ts-specs">';
	if ( $specs || ! $own_h ) {
		echo '<h2>' . esc_html__( 'Caractéristiques principales', 'techstore' ) . '</h2>';
	}
	$trust = '<ul class="trust"><li>' . techstore_icon( 'shield' ) . esc_html__( 'Produit vérifié par nos techniciens', 'techstore' ) . '</li><li>' . techstore_icon( 'chat' ) . esc_html__( 'Conseil et support WhatsApp', 'techstore' ) . '</li></ul>';
	if ( ! $own_h || $specs ) {
		echo $trust; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	if ( $specs ) {
		echo '<table class="spec-t">';
		foreach ( array_slice( $specs, 0, 8 ) as $sp ) {
			echo '<tr><th>' . techstore_icon( 'spec' ) . esc_html( $sp[0] ) . '</th><td>' . esc_html( $sp[1] ) . '</td></tr>'; // phpcs:ignore
		}
		echo '</table>';
		echo '<a class="btn line block" href="#tab-description" data-goto-tabs>' . esc_html__( 'Voir tous les détails', 'techstore' ) . '</a>';
	} else {
		echo '<div class="spec-short">' . wp_kses_post( false !== stripos( $short, '<table' ) ? $short : wpautop( $short ) ) . '</div>';
		if ( $own_h ) {
			echo $trust; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}
	echo '</div>';
}

/**
 * WhatsApp, favoris, partager.
 */
function techstore_single_extras() {
	global $product;
	if ( ! $product ) {
		return;
	}
	if ( techstore_whatsapp_number() && techstore_opt( 'ts_show_wa_btn' ) ) {
		/* translators: 1: product name, 2: price, 3: URL */
		$msg = sprintf( __( 'Salam, je suis intéressé par : %1$s (%2$s) — %3$s', 'techstore' ), $product->get_name(), wp_strip_all_tags( wc_price( wc_get_price_to_display( $product ) ) ), $product->get_permalink() );
		echo '<a class="btn wa block ts-wa-order" href="' . esc_url( techstore_wa_link( html_entity_decode( $msg ) ) ) . '" target="_blank" rel="noopener">' . techstore_icon( 'whatsapp' ) . esc_html__( 'Commander via WhatsApp', 'techstore' ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '<div class="buy-links">';
	echo '<button type="button" class="ts-wish-btn" data-wish="' . (int) $product->get_id() . '">' . techstore_icon( 'heart' ) . '<span>' . esc_html__( 'Ajouter aux favoris', 'techstore' ) . '</span></button>'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo '<button type="button" data-share="' . esc_url( $product->get_permalink() ) . '" data-title="' . esc_attr( $product->get_name() ) . '">' . techstore_icon( 'share' ) . esc_html__( 'Partager', 'techstore' ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo '</div>';
}

/**
 * Bloc « services » (bandeau).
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
 * Ajoute l'ordre « en stock d'abord » à la requête SQL et applique le tri
 * choisi par le client (prix, nouveautés...). Priorité très tardive : certains
 * plugins d'ordre personnalisé remplacent sinon tout le tri de la boutique.
 */
function techstore_stock_first_clauses( $clauses, $query ) {
	global $wpdb;
	if ( is_admin() || ! $query->get( 'ts_stock_first' ) ) {
		return $clauses;
	}
	$clauses['join'] .= " LEFT JOIN {$wpdb->wc_product_meta_lookup} ts_stock ON {$wpdb->posts}.ID = ts_stock.product_id ";
	$order            = "CASE WHEN ts_stock.stock_status = 'outofstock' THEN 1 ELSE 0 END ASC";

	$p   = $wpdb->posts;
	$map = array(
		'price'      => "ts_stock.min_price ASC, {$p}.ID ASC",
		'price-desc' => "ts_stock.max_price DESC, {$p}.ID DESC",
		'date'       => "{$p}.post_date DESC, {$p}.ID DESC",
		'popularity' => "ts_stock.total_sales DESC, {$p}.ID DESC",
		'rating'     => "ts_stock.average_rating DESC, ts_stock.rating_count DESC, {$p}.ID DESC",
		'title'      => "{$p}.post_title ASC",
	);
	$sel = isset( $_GET['orderby'] ) ? wc_clean( wp_unslash( $_GET['orderby'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	if ( '' === $sel && $query->is_main_query() ) {
		$sel = (string) apply_filters( 'woocommerce_default_catalog_orderby', get_option( 'woocommerce_default_catalog_orderby', 'menu_order' ) );
	}
	$sel = strtok( $sel, ' ' );
	if ( $query->is_main_query() && isset( $map[ $sel ] ) ) {
		$clauses['orderby'] = $order . ', ' . $map[ $sel ];
	} else {
		$clauses['orderby'] = $clauses['orderby'] ? $order . ', ' . $clauses['orderby'] : $order;
	}
	return $clauses;
}
add_filter( 'posts_clauses', 'techstore_stock_first_clauses', PHP_INT_MAX, 2 );

/**
 * Pages WooCommerce créées en anglais (Cart, Checkout, Shop...) :
 * titre affiché en français, sans modifier la page enregistrée.
 */
function techstore_wc_page_title_fr( $title, $id = 0 ) {
	static $pages = null;
	if ( null === $pages ) {
		$pages = array(
			(int) wc_get_page_id( 'cart' )      => array( 'cart', 'Panier' ),
			(int) wc_get_page_id( 'checkout' )  => array( 'checkout', 'Commande' ),
			(int) wc_get_page_id( 'shop' )      => array( 'shop', 'Boutique' ),
			(int) wc_get_page_id( 'myaccount' ) => array( 'my account', 'Mon compte' ),
		);
	}
	$id = (int) $id;
	if ( $id > 0 && isset( $pages[ $id ] ) && strtolower( trim( $title ) ) === $pages[ $id ][0] ) {
		return $pages[ $id ][1];
	}
	return $title;
}
add_filter( 'the_title', 'techstore_wc_page_title_fr', 10, 2 );
add_filter( 'woocommerce_page_title', function ( $t ) {
	return is_shop() ? techstore_wc_page_title_fr( $t, wc_get_page_id( 'shop' ) ) : $t;
} );
add_filter( 'document_title_parts', function ( $parts ) {
	if ( isset( $parts['title'] ) && ( is_page() || ( function_exists( 'is_shop' ) && is_shop() ) ) ) {
		$id             = is_shop() ? wc_get_page_id( 'shop' ) : get_queried_object_id();
		$parts['title'] = techstore_wc_page_title_fr( $parts['title'], $id );
	}
	return $parts;
} );

/**
 * Blocs WooCommerce (panier vide, commande...) enregistrés en anglais :
 * textes affichés en français.
 */
function techstore_blocks_fr( $html, $block ) {
	if ( empty( $block['blockName'] ) || 0 !== strpos( $block['blockName'], 'woocommerce/' ) ) {
		return $html;
	}
	static $map = array(
		'Your cart is currently empty!' => 'Votre panier est vide !',
		'Your cart is currently empty'  => 'Votre panier est vide',
		'New in store'                  => 'Nouveautés',
		'Browse store'                  => 'Voir la boutique',
		'Return to shop'                => 'Retour à la boutique',
		'You may be interested in…'     => 'Vous aimerez aussi…',
		'You may be interested in&hellip;' => 'Vous aimerez aussi…',
		'>Sale<'                        => '>Promo<',
		'Product on sale'               => 'Produit en promotion',
		'>Add to cart<'                 => '>Ajouter au panier<',
		'Proceed to Checkout'           => 'Passer la commande',
		'Proceed to checkout'           => 'Passer la commande',
		'Cart totals'                   => 'Total du panier',
	);
	return strtr( $html, $map );
}
add_filter( 'render_block', 'techstore_blocks_fr', 10, 2 );

/**
 * Produits de l'accueil, lus directement en base : le tri ne peut pas être
 * remplacé par un plugin d'ordre personnalisé (sinon toutes les vitrines
 * affichent les mêmes produits).
 *
 * @param array $o cat (term_id), ids (liste autorisée), exclude, order (date|sales), min_sales, featured, instock, limit.
 * @return WC_Product[]
 */
function techstore_home_products( $o ) {
	global $wpdb;
	$o     = wp_parse_args( $o, array( 'cat' => 0, 'ids' => null, 'exclude' => array(), 'order' => 'date', 'min_sales' => 0, 'featured' => false, 'instock' => true, 'limit' => 10 ) );
	$where = "p.post_type = 'product' AND p.post_status = 'publish'";
	if ( is_array( $o['ids'] ) ) {
		$ids = array_filter( array_map( 'absint', $o['ids'] ) );
		if ( ! $ids ) {
			return array();
		}
		$where .= ' AND p.ID IN (' . implode( ',', $ids ) . ')';
	}
	$ex = array_filter( array_map( 'absint', (array) $o['exclude'] ) );
	if ( $ex ) {
		$where .= ' AND p.ID NOT IN (' . implode( ',', $ex ) . ')';
	}
	if ( $o['cat'] ) {
		$terms = array_merge( array( (int) $o['cat'] ), array_map( 'intval', (array) get_term_children( (int) $o['cat'], 'product_cat' ) ) );
		$tt    = $wpdb->get_col( "SELECT term_taxonomy_id FROM {$wpdb->term_taxonomy} WHERE taxonomy = 'product_cat' AND term_id IN (" . implode( ',', $terms ) . ')' ); // phpcs:ignore
		if ( ! $tt ) {
			return array();
		}
		$where .= " AND EXISTS (SELECT 1 FROM {$wpdb->term_relationships} tr WHERE tr.object_id = p.ID AND tr.term_taxonomy_id IN (" . implode( ',', array_map( 'intval', $tt ) ) . '))';
	}
	$vis = array();
	foreach ( array( 'exclude-from-catalog', 'featured' ) as $slug ) {
		$t            = get_term_by( 'slug', $slug, 'product_visibility' );
		$vis[ $slug ] = $t ? (int) $t->term_taxonomy_id : 0;
	}
	if ( $vis['exclude-from-catalog'] ) {
		$where .= " AND p.ID NOT IN (SELECT object_id FROM {$wpdb->term_relationships} WHERE term_taxonomy_id = {$vis['exclude-from-catalog']})";
	}
	if ( $o['featured'] ) {
		if ( ! $vis['featured'] ) {
			return array();
		}
		$where .= " AND p.ID IN (SELECT object_id FROM {$wpdb->term_relationships} WHERE term_taxonomy_id = {$vis['featured']})";
	}
	if ( $o['instock'] ) {
		$where .= " AND l.stock_status <> 'outofstock'";
	}
	if ( $o['min_sales'] ) {
		$where .= ' AND l.total_sales >= ' . (int) $o['min_sales'];
	}
	$order = "CASE WHEN l.stock_status = 'outofstock' THEN 1 ELSE 0 END ASC, ";
	$order .= 'sales' === $o['order'] ? 'l.total_sales DESC, p.post_date DESC' : 'p.post_date DESC, p.ID DESC';
	$sql = "SELECT p.ID FROM {$wpdb->posts} p INNER JOIN {$wpdb->wc_product_meta_lookup} l ON l.product_id = p.ID WHERE {$where} ORDER BY {$order} LIMIT " . (int) $o['limit'];
	$ids = $wpdb->get_col( $sql ); // phpcs:ignore WordPress.DB
	return array_values( array_filter( array_map( 'wc_get_product', $ids ) ) );
}
