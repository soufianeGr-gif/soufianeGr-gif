<?php
/**
 * Options du thème (Apparence → Personnaliser → Tech Store).
 *
 * @package TechStore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Valeurs par défaut.
 */
function techstore_defaults() {
	return array(
		'ts_whatsapp'      => '212600000000',
		'ts_phone'         => '+212 600 000 000',
		'ts_email'         => 'contact@exemple.ma',
		'ts_address'       => 'Votre adresse, Ville, Maroc',
		'ts_topbar'        => 'Livraison partout au Maroc · Paiement à la livraison',
		'ts_footer_about'  => 'Laptops, PC Gamer, composants et accessoires. Matériel vérifié, livré partout au Maroc.',
		'ts_deal_product'  => '',
		'ts_brands'        => 'Lenovo, ASUS, Dell, MSI, Acer, HP, Samsung, AMD, Intel, NVIDIA',
		'ts_show_services' => true,

		'ts_slide1_tag'    => 'Laptops pro & études',
		'ts_slide1_title'  => 'PC portables pour travail & performance',
		'ts_slide1_text'   => "Sélectionnés pour les études, le business et l'usage professionnel.",
		'ts_slide1_from'   => '3 990 DH',
		'ts_slide1_btn'    => 'Voir les laptops',
		'ts_slide1_link'   => '',
		'ts_slide1_image'  => '',

		'ts_slide2_tag'    => 'Gaming setups',
		'ts_slide2_title'  => 'PC Gamer haute performance',
		'ts_slide2_text'   => 'Configurations puissantes pour gaming, streaming et création.',
		'ts_slide2_from'   => '6 490 DH',
		'ts_slide2_btn'    => 'Voir les desktops',
		'ts_slide2_link'   => '',
		'ts_slide2_image'  => '',

		'ts_slide3_tag'    => 'Promotions',
		'ts_slide3_title'  => "Jusqu'à -30% sur les accessoires",
		'ts_slide3_text'   => 'Claviers, souris, casques et sacs pour compléter votre setup.',
		'ts_slide3_from'   => '',
		'ts_slide3_btn'    => 'Voir les promos',
		'ts_slide3_link'   => '',
		'ts_slide3_image'  => '',
	);
}

/**
 * Enregistre les réglages.
 */
function techstore_customize( $wp_customize ) {
	$d = techstore_defaults();

	$wp_customize->add_panel( 'techstore', array( 'title' => __( 'Tech Store', 'techstore' ), 'priority' => 30 ) );

	// Contact.
	$wp_customize->add_section( 'ts_contact', array( 'title' => __( 'Contact & WhatsApp', 'techstore' ), 'panel' => 'techstore' ) );
	$fields = array(
		'ts_whatsapp'     => array( __( 'Numéro WhatsApp (ex : 212600000000)', 'techstore' ), 'text' ),
		'ts_phone'        => array( __( 'Téléphone affiché', 'techstore' ), 'text' ),
		'ts_email'        => array( __( 'Email', 'techstore' ), 'email' ),
		'ts_address'      => array( __( 'Adresse', 'techstore' ), 'textarea' ),
		'ts_topbar'       => array( __( 'Texte de la barre du haut', 'techstore' ), 'text' ),
		'ts_footer_about' => array( __( 'Texte « à propos » du pied de page', 'techstore' ), 'textarea' ),
	);
	foreach ( $fields as $id => $f ) {
		$wp_customize->add_setting( $id, array( 'default' => $d[ $id ], 'sanitize_callback' => 'email' === $f[1] ? 'sanitize_email' : ( 'textarea' === $f[1] ? 'sanitize_textarea_field' : 'sanitize_text_field' ) ) );
		$wp_customize->add_control( $id, array( 'label' => $f[0], 'section' => 'ts_contact', 'type' => $f[1] ) );
	}

	// Slider.
	$wp_customize->add_section( 'ts_hero', array(
		'title'       => __( "Slider de l'accueil", 'techstore' ),
		'panel'       => 'techstore',
		'description' => __( 'Laissez le titre vide pour masquer une diapositive. Sans image, une illustration est affichée.', 'techstore' ),
	) );
	for ( $n = 1; $n <= 3; $n++ ) {
		$sub = array(
			'tag'   => __( 'Étiquette', 'techstore' ),
			'title' => __( 'Titre', 'techstore' ),
			'text'  => __( 'Texte', 'techstore' ),
			'from'  => __( 'Prix « à partir de » (optionnel)', 'techstore' ),
			'btn'   => __( 'Texte du bouton', 'techstore' ),
			'link'  => __( 'Lien du bouton (vide = catégorie automatique)', 'techstore' ),
		);
		foreach ( $sub as $k => $label ) {
			$id = "ts_slide{$n}_{$k}";
			$wp_customize->add_setting( $id, array( 'default' => $d[ $id ], 'sanitize_callback' => 'link' === $k ? 'esc_url_raw' : 'sanitize_text_field' ) );
			$wp_customize->add_control( $id, array( 'label' => sprintf( __( 'Slide %1$d — %2$s', 'techstore' ), $n, $label ), 'section' => 'ts_hero', 'type' => 'link' === $k ? 'url' : 'text' ) );
		}
		$id = "ts_slide{$n}_image";
		$wp_customize->add_setting( $id, array( 'default' => '', 'sanitize_callback' => 'absint' ) );
		$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, $id, array(
			'label'     => sprintf( __( 'Slide %d — Image', 'techstore' ), $n ),
			'section'   => 'ts_hero',
			'mime_type' => 'image',
		) ) );
	}

	// Accueil.
	$wp_customize->add_section( 'ts_home', array( 'title' => __( 'Accueil', 'techstore' ), 'panel' => 'techstore' ) );
	$wp_customize->add_setting( 'ts_deal_product', array( 'default' => '', 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( 'ts_deal_product', array(
		'label'       => __( '« Offre du jour » : ID du produit', 'techstore' ),
		'description' => __( "Vide = le produit en promo avec la plus grosse remise. Si la promo a une date de fin, le compte à rebours l'utilise.", 'techstore' ),
		'section'     => 'ts_home',
		'type'        => 'number',
	) );
	$wp_customize->add_setting( 'ts_brands', array( 'default' => $d['ts_brands'], 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'ts_brands', array(
		'label'       => __( 'Marques (si vous n\'utilisez pas Produits → Marques)', 'techstore' ),
		'description' => __( 'Séparées par des virgules.', 'techstore' ),
		'section'     => 'ts_home',
		'type'        => 'text',
	) );
	$wp_customize->add_setting( 'ts_show_services', array( 'default' => true, 'sanitize_callback' => 'wp_validate_boolean' ) );
	$wp_customize->add_control( 'ts_show_services', array( 'label' => __( 'Afficher le bloc « Nos services »', 'techstore' ), 'section' => 'ts_home', 'type' => 'checkbox' ) );
}
add_action( 'customize_register', 'techstore_customize' );
