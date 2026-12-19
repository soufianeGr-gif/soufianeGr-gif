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
		'ts_whatsapp'      => '212643333039',
		'ts_phone'         => '+212 643 333 039',
		'ts_email'         => 'sltechspace@gmail.com',
		'ts_address'       => "Kissariat Kolali, Boutique N°27\nOujda, Maroc",
		'ts_topbar'        => 'Livraison partout au Maroc · Paiement à la livraison',
		'ts_footer_about'  => 'Laptops, PC Gamer, composants et accessoires. Matériel vérifié, livré partout au Maroc.',
		'ts_deal_product'  => '',
		'ts_brands'        => 'Lenovo, ASUS, Dell, MSI, Acer, HP, Samsung, AMD, Intel, NVIDIA',
		'ts_brand_logos'   => "Lenovo|https://sltechspace.ma/wp-content/uploads/2026/07/Lenovo_Global_Corporate_Logo-scaled.png\nDell|https://sltechspace.ma/wp-content/uploads/2026/07/Dell_Logo.png\nHP|https://sltechspace.ma/wp-content/uploads/2026/07/HP-Logo-1999-scaled.png\nMSI|https://sltechspace.ma/wp-content/uploads/2026/07/MSI_logo_for_share2017.png\nASUS|https://sltechspace.ma/wp-content/uploads/2026/07/AsusTek-black-logo.png\nAcer|https://sltechspace.ma/wp-content/uploads/2026/07/Acer-logo-digital-green-scaled.png\nIntel|https://sltechspace.ma/wp-content/uploads/2026/07/Intel_logo_2023.svg_.png\nAMD|https://sltechspace.ma/wp-content/uploads/2026/07/AMD_Logo.svg_.png\nNVIDIA|https://sltechspace.ma/wp-content/uploads/2026/07/Nvidia_logo.svg_-scaled.png\nRazer|https://sltechspace.ma/wp-content/uploads/2026/07/Razer-logo-scaled.png",
		'ts_show_services' => true,
		'ts_sale_show'     => true,
		'ts_sale_tag'      => 'Offres spéciales',
		'ts_sale_title'    => 'Promotions du moment',
		'ts_sale_text'     => 'Des prix exceptionnels sur PC, laptops, composants & accessoires',
		'ts_sale_end'      => '',
		'ts_sale_link'     => '',
		'ts_dark_cats'     => '',
		'ts_sc1_cat'       => 'laptop-gaming',
		'ts_sc2_cat'       => 'laptop-pro',
		'ts_show_wa_btn'   => true,
		'ts_page_content'  => false,

		'ts_slide1_tag'    => 'Laptops Pro',
		'ts_slide1_title'  => 'PC portables pour travail & performance',
		'ts_slide1_text'   => 'Performance mobile pour les études, le business et la création.',
		'ts_slide1_from'   => '',
		'ts_slide1_btn'    => 'Voir les laptops',
		'ts_slide1_link'   => '',
		'ts_slide1_image'  => 'https://sltechspace.ma/wp-content/uploads/2026/07/WhatsApp-Image-2026-07-01-at-20.32.06.jpeg',

		'ts_slide2_tag'    => 'Gaming Setups',
		'ts_slide2_title'  => 'PC Gamer prêts à jouer',
		'ts_slide2_text'   => 'Configurations puissantes pour gaming, streaming et création.',
		'ts_slide2_from'   => '',
		'ts_slide2_btn'    => 'Voir les PC Gamer',
		'ts_slide2_link'   => '',
		'ts_slide2_image'  => 'https://sltechspace.ma/wp-content/uploads/2026/07/WhatsApp-Image-2026-07-01-at-20.32.06-2.jpeg',

		'ts_slide3_tag'    => 'Offres spéciales',
		'ts_slide3_title'  => 'Promotions sur PC, Laptops & Accessoires',
		'ts_slide3_text'   => 'Gaming setups, laptops & composants à prix réduits. Livraison partout au Maroc.',
		'ts_slide3_from'   => '',
		'ts_slide3_btn'    => 'Voir les promos',
		'ts_slide3_link'   => '',
		'ts_slide3_image'  => 'https://sltechspace.ma/wp-content/uploads/2026/06/WhatsApp-Image-2026-06-30-at-20.25.06.jpeg',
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
		$wp_customize->add_setting( $id, array( 'default' => $d[ $id ], 'sanitize_callback' => 'techstore_sanitize_image' ) );
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $id, array(
			'label'       => sprintf( __( 'Slide %d — Image de fond', 'techstore' ), $n ),
			'description' => __( 'Image large (environ 1600×600). Le texte s\'affiche en blanc par-dessus.', 'techstore' ),
			'section'     => 'ts_hero',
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
	// Bandeau promo avec compte à rebours.
	$sale = array(
		'ts_sale_tag'   => array( __( 'Bandeau promo — étiquette', 'techstore' ), 'text' ),
		'ts_sale_title' => array( __( 'Bandeau promo — titre', 'techstore' ), 'text' ),
		'ts_sale_text'  => array( __( 'Bandeau promo — texte', 'techstore' ), 'text' ),
		'ts_sale_end'   => array( __( 'Bandeau promo — date de fin (AAAA-MM-JJ, vide = fin du mois)', 'techstore' ), 'text' ),
		'ts_sale_link'  => array( __( 'Bandeau promo — lien (vide = produits en promo)', 'techstore' ), 'url' ),
	);
	$wp_customize->add_setting( 'ts_sale_show', array( 'default' => true, 'sanitize_callback' => 'wp_validate_boolean' ) );
	$wp_customize->add_control( 'ts_sale_show', array( 'label' => __( 'Afficher le bandeau promo', 'techstore' ), 'section' => 'ts_home', 'type' => 'checkbox' ) );
	foreach ( $sale as $id => $f ) {
		$wp_customize->add_setting( $id, array( 'default' => $d[ $id ], 'sanitize_callback' => 'url' === $f[1] ? 'esc_url_raw' : 'sanitize_text_field' ) );
		$wp_customize->add_control( $id, array( 'label' => $f[0], 'section' => 'ts_home', 'type' => $f[1] ) );
	}
	$cat_choices = array( '' => __( '— Automatique —', 'techstore' ) );
	$all_cats    = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) );
	if ( ! is_wp_error( $all_cats ) ) {
		foreach ( $all_cats as $ct ) {
			$cat_choices[ $ct->slug ] = $ct->name;
		}
	}
	foreach ( array( 'ts_sc1_cat' => __( 'Vitrine 1 : catégorie', 'techstore' ), 'ts_sc2_cat' => __( 'Vitrine 2 : catégorie', 'techstore' ) ) as $id => $lbl ) {
		$wp_customize->add_setting( $id, array( 'default' => $d[ $id ], 'sanitize_callback' => 'sanitize_title' ) );
		$wp_customize->add_control( $id, array( 'label' => $lbl, 'section' => 'ts_home', 'type' => 'select', 'choices' => $cat_choices ) );
	}
	$wp_customize->add_setting( 'ts_dark_cats', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'ts_dark_cats', array(
		'label'       => __( 'Sections par catégorie (fond sombre)', 'techstore' ),
		'description' => __( 'Slugs des catégories séparés par des virgules (ex : composants, laptops). Vide = automatique.', 'techstore' ),
		'section'     => 'ts_home',
		'type'        => 'text',
	) );

	$wp_customize->add_setting( 'ts_brand_logos', array( 'default' => $d['ts_brand_logos'], 'sanitize_callback' => 'sanitize_textarea_field' ) );
	$wp_customize->add_control( 'ts_brand_logos', array(
		'label'       => __( 'Logos des marques', 'techstore' ),
		'description' => __( 'Une marque par ligne : Nom|URL du logo (copiez l\'URL depuis Médias). Vide = pas de logos.', 'techstore' ),
		'section'     => 'ts_home',
		'type'        => 'textarea',
	) );
	$wp_customize->add_setting( 'ts_page_content', array( 'default' => false, 'sanitize_callback' => 'wp_validate_boolean' ) );
	$wp_customize->add_control( 'ts_page_content', array(
		'label'       => __( 'Afficher aussi le contenu de la page d\'accueil (Elementor…)', 'techstore' ),
		'description' => __( 'Désactivé conseillé : l\'accueil du thème remplace l\'ancienne page.', 'techstore' ),
		'section'     => 'ts_home',
		'type'        => 'checkbox',
	) );
	$wp_customize->add_setting( 'ts_show_wa_btn', array( 'default' => true, 'sanitize_callback' => 'wp_validate_boolean' ) );
	$wp_customize->add_control( 'ts_show_wa_btn', array(
		'label'       => __( 'Bouton « Commander via WhatsApp » sur la page produit', 'techstore' ),
		'description' => __( 'Décochez si vous avez déjà un autre bouton WhatsApp (snippet, plugin).', 'techstore' ),
		'section'     => 'ts_contact',
		'type'        => 'checkbox',
	) );
	$wp_customize->add_setting( 'ts_show_services', array( 'default' => true, 'sanitize_callback' => 'wp_validate_boolean' ) );
	$wp_customize->add_control( 'ts_show_services', array( 'label' => __( 'Afficher le bloc « Nos services »', 'techstore' ), 'section' => 'ts_home', 'type' => 'checkbox' ) );
}
add_action( 'customize_register', 'techstore_customize' );

/**
 * Image : URL ou ID de pièce jointe.
 */
function techstore_sanitize_image( $v ) {
	return is_numeric( $v ) ? absint( $v ) : esc_url_raw( $v );
}
