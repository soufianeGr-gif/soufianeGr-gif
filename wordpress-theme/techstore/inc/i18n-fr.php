<?php
/**
 * Textes WooCommerce en français quand la langue du site est l'anglais.
 * (Le mieux reste Réglages → Général → Langue du site → Français.)
 *
 * @package TechStore
 */

defined( 'ABSPATH' ) || exit;

if ( 0 !== strpos( get_locale(), 'en' ) ) {
	return;
}

/**
 * Traductions des textes visibles par les clients.
 */
function techstore_fr_strings() {
	static $t = null;
	if ( null === $t ) {
		$t = array(
			'Add to cart'                       => 'Ajouter au panier',
			'Select options'                    => 'Choisir les options',
			'Read more'                         => 'Voir le produit',
			'View products'                     => 'Voir les produits',
			'View cart'                         => 'Voir le panier',
			'Related products'                  => 'Produits similaires',
			'You may also like&hellip;'         => 'Vous aimerez aussi…',
			'Description'                       => 'Description',
			'Reviews (%d)'                      => 'Avis (%d)',
			'Reviews'                           => 'Avis',
			'Category:'                         => 'Catégorie :',
			'Categories:'                       => 'Catégories :',
			'Tag:'                              => 'Étiquette :',
			'Tags:'                             => 'Étiquettes :',
			'Brand:'                            => 'Marque :',
			'Brands:'                           => 'Marques :',
			'SKU:'                              => 'Réf. :',
			'SKU'                               => 'Réf.',
			'N/A'                               => '—',
			'In stock'                          => 'En stock',
			'Out of stock'                      => 'Rupture de stock',
			'%s in stock'                       => '%s en stock',
			'Available on backorder'            => 'Disponible sur commande',
			'Sale!'                             => 'Promo !',
			'Home'                              => 'Accueil',
			'Shop'                              => 'Boutique',
			'Default sorting'                   => 'Tri par défaut',
			'Sort by popularity'                => 'Les plus populaires',
			'Sort by average rating'            => 'Les mieux notés',
			'Sort by latest'                    => 'Les plus récents',
			'Sort by price: low to high'        => 'Prix croissant',
			'Sort by price: high to low'        => 'Prix décroissant',
			'Shop order'                        => 'Trier',
			'Showing the single result'         => '1 produit',
			'No products were found matching your selection.' => 'Aucun produit ne correspond à votre sélection.',
			'Search results: &ldquo;%s&rdquo;'  => 'Résultats pour « %s »',
			'Search results for &ldquo;%s&rdquo;' => 'Recherche « %s »',
			'Relevance'                         => 'Pertinence',
			'Page %s'                           => 'Page %s',
			'Quantity'                          => 'Quantité',
			'Product quantity'                  => 'Quantité',
			'Clear'                             => 'Effacer',
			'Choose an option'                  => 'Choisir une option',
			'Product'                           => 'Produit',
			'Price'                             => 'Prix',
			'Subtotal'                          => 'Sous-total',
			'Subtotal:'                         => 'Sous-total :',
			'Total'                             => 'Total',
			'Shipping'                          => 'Livraison',
			'Free shipping'                     => 'Livraison gratuite',
			'Cart totals'                       => 'Total du panier',
			'Update cart'                       => 'Mettre à jour le panier',
			'Proceed to checkout'               => 'Valider la commande',
			'Coupon:'                           => 'Code promo :',
			'Coupon code'                       => 'Code promo',
			'Apply coupon'                      => 'Appliquer',
			'Remove this item'                  => 'Retirer cet article',
			'Your cart is currently empty.'     => 'Votre panier est vide.',
			'Return to shop'                    => 'Retour à la boutique',
			'Billing details'                   => 'Vos informations',
			'Shipping details'                  => 'Livraison',
			'Additional information'            => 'Informations complémentaires',
			'Your order'                        => 'Votre commande',
			'Place order'                       => 'Confirmer la commande',
			'First name'                        => 'Prénom',
			'Last name'                         => 'Nom',
			'Company name'                      => 'Société',
			'Country / Region'                  => 'Pays',
			'Street address'                    => 'Adresse',
			'House number and street name'      => 'Quartier, rue, numéro',
			'Town / City'                       => 'Ville',
			'State / County'                    => 'Région',
			'Postcode / ZIP'                    => 'Code postal',
			'Phone'                             => 'Téléphone',
			'Email address'                     => 'Adresse e-mail',
			'Order notes'                       => 'Note pour la commande',
			'Notes about your order, e.g. special notes for delivery.' => 'Une précision pour la livraison ? (facultatif)',
			'optional'                          => 'facultatif',
			'Cash on delivery'                  => 'Paiement à la livraison',
			'Pay with cash upon delivery.'      => 'Vous payez en espèces à la réception.',
			'Thank you. Your order has been received.' => 'Merci ! Votre commande a bien été reçue. Nous vous contactons rapidement.',
			'Order number:'                     => 'Commande n° :',
			'Date:'                             => 'Date :',
			'Total:'                            => 'Total :',
			'Payment method:'                   => 'Paiement :',
			'Order details'                     => 'Détails de la commande',
			'My account'                        => 'Mon compte',
			'Login'                             => 'Connexion',
			'Log in'                            => 'Se connecter',
			'Register'                          => 'Créer un compte',
			'Username or email address'         => 'Identifiant ou e-mail',
			'Password'                          => 'Mot de passe',
			'Remember me'                       => 'Se souvenir de moi',
			'Lost your password?'               => 'Mot de passe oublié ?',
			'Be the first to review &ldquo;%s&rdquo;' => 'Soyez le premier à donner votre avis sur « %s »',
			'There are no reviews yet.'         => "Pas encore d'avis.",
			'Your rating'                       => 'Votre note',
			'Your review'                       => 'Votre avis',
			'Submit'                            => 'Envoyer',
			'Name'                              => 'Nom',
			'Email'                             => 'E-mail',
		);
	}
	return $t;
}

/**
 * Filtre gettext limité au domaine WooCommerce (rapide).
 */
function techstore_fr_gettext( $translation, $text ) {
	$t = techstore_fr_strings();
	return isset( $t[ $text ] ) && $translation === $text ? $t[ $text ] : $translation;
}
add_filter( 'gettext_woocommerce', 'techstore_fr_gettext', 10, 2 );

/**
 * Pluriels (« Showing all %d results »…).
 */
function techstore_fr_ngettext( $translation, $single, $plural, $number ) {
	$map = array(
		'Showing all %d result'           => array( '%d produit', '%d produits' ),
		'Showing all %1$d result'         => array( '%1$d produit', '%1$d produits' ),
		'Showing %1$d&ndash;%2$d of %3$d result' => array( '%1$d–%2$d sur %3$d produit', '%1$d–%2$d sur %3$d produits' ),
		'Category:'                       => array( 'Catégorie :', 'Catégories :' ),
		'Tag:'                            => array( 'Étiquette :', 'Étiquettes :' ),
		'Brand:'                          => array( 'Marque :', 'Marques :' ),
		'%s customer review'              => array( '%s avis client', '%s avis clients' ),
		'Rated %s out of 5'               => array( 'Noté %s sur 5', 'Noté %s sur 5' ),
	);
	if ( isset( $map[ $single ] ) ) {
		return 1 === (int) $number ? $map[ $single ][0] : $map[ $single ][1];
	}
	return $translation;
}
add_filter( 'ngettext_woocommerce', 'techstore_fr_ngettext', 10, 4 );

/**
 * Contexte (« Showing all %d results » utilise _nx dans certaines versions).
 */
function techstore_fr_ngettext_ctx( $translation, $single, $plural, $number ) {
	return techstore_fr_ngettext( $translation, $single, $plural, $number );
}
add_filter( 'ngettext_with_context_woocommerce', 'techstore_fr_ngettext_ctx', 10, 4 );

/**
 * Textes avec contexte (_x) : « Default sorting », « Add to cart »…
 */
function techstore_fr_gettext_ctx( $translation, $text ) {
	return techstore_fr_gettext( $translation, $text );
}
add_filter( 'gettext_with_context_woocommerce', 'techstore_fr_gettext_ctx', 10, 2 );
