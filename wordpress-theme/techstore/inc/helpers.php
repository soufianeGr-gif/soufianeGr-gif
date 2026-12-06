<?php
/**
 * Fonctions utilitaires.
 *
 * @package TechStore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Lit une option du Customizer avec sa valeur par défaut.
 */
function techstore_opt( $key ) {
	$defaults = techstore_defaults();
	return get_theme_mod( $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

/**
 * Numéro WhatsApp (chiffres seulement).
 */
function techstore_whatsapp_number() {
	return preg_replace( '/\D+/', '', (string) techstore_opt( 'ts_whatsapp' ) );
}

/**
 * Lien wa.me avec message.
 */
function techstore_wa_link( $text = '' ) {
	$url = 'https://wa.me/' . techstore_whatsapp_number();
	return $text ? $url . '?text=' . rawurlencode( $text ) : $url;
}

/**
 * URL de la page Favoris.
 */
function techstore_wishlist_url() {
	$id = (int) get_option( 'techstore_wishlist_page' );
	if ( $id && get_post_status( $id ) === 'publish' ) {
		return get_permalink( $id );
	}
	$page = get_page_by_path( 'favoris' );
	return $page ? get_permalink( $page ) : home_url( '/' );
}

/**
 * Icônes SVG (trait).
 */
function techstore_icon( $name ) {
	$i = array(
		'laptop'    => '<rect x="4" y="5" width="16" height="11" rx="1.5"/><path d="M2 19h20"/>',
		'desktop'   => '<rect x="7" y="2" width="10" height="20" rx="2"/><circle cx="12" cy="8" r="2"/><circle cx="12" cy="15" r="2"/>',
		'chip'      => '<rect x="6" y="6" width="12" height="12" rx="1.5"/><path d="M9 2v4M15 2v4M9 18v4M15 18v4M2 9h4M2 15h4M18 9h4M18 15h4"/>',
		'headset'   => '<path d="M4 15v-3a8 8 0 0 1 16 0v3"/><rect x="3" y="14" width="4" height="7" rx="1.5"/><rect x="17" y="14" width="4" height="7" rx="1.5"/>',
		'monitor'   => '<rect x="2" y="4" width="20" height="13" rx="1.5"/><path d="M8 21h8M12 17v4"/>',
		'keyboard'  => '<rect x="2" y="6" width="20" height="12" rx="2"/><path d="M6 10h.01M10 10h.01M14 10h.01M18 10h.01M7 14h10"/>',
		'mouse'     => '<rect x="6" y="3" width="12" height="18" rx="6"/><path d="M12 7v4"/>',
		'box'       => '<path d="M3 7l9-4 9 4-9 4zM3 7v10l9 4 9-4V7M12 11v10"/>',
		'search'    => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
		'heart'     => '<path d="M12 20s-7-4.4-9-8.6C1.6 8.3 3.4 5 6.6 5c2 0 3.4 1.1 5.4 3 2-1.9 3.4-3 5.4-3 3.2 0 5 3.3 3.6 6.4C19 15.6 12 20 12 20z"/>',
		'cart'      => '<path d="M3 4h2l2.4 11h11l2-8H6.3"/><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/>',
		'user'      => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1-4 4-6 8-6s7 2 8 6"/>',
		'menu'      => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'eye'       => '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
		'truck'     => '<path d="M2 6h12v10H2zM14 10h4l3 3v3h-7"/><circle cx="6" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
		'cash'      => '<rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="3"/>',
		'shield'    => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="m9 12 2 2 4-4"/>',
		'chat'      => '<path d="M4 20l1.3-4A8 8 0 1 1 8 18.7z"/>',
		'whatsapp'  => '<path d="M4 20l1.3-4A8 8 0 1 1 8 18.7z"/><path d="M9 9.5c.5 2 2 3.5 4 4l1.2-1.1 2 .9c-.3 1.2-1.2 1.7-2.2 1.7-3 0-6-3-6-6 0-1 .5-1.9 1.7-2.2l.9 2z"/>',
		'left'      => '<path d="m15 6-6 6 6 6"/>',
		'right'     => '<path d="m9 6 6 6-6 6"/>',
		'arrow'     => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'check'     => '<circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>',
		'gift'      => '<rect x="3" y="8" width="18" height="13" rx="1.5"/><path d="M12 8v13M3 12h18M12 8S10 3 7.5 4.5 9 8 12 8zm0 0s2-5 4.5-3.5S15 8 12 8z"/>',
		'wallet'    => '<rect x="3" y="6" width="18" height="14" rx="2"/><path d="M3 10h18M16 15h2"/>',
		'share'     => '<circle cx="18" cy="5" r="2.5"/><circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="19" r="2.5"/><path d="m8.2 10.8 7.6-4.4M8.2 13.2l7.6 4.4"/>',
		'phone'     => '<path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2z"/>',
		'bolt'      => '<path d="M13 2 4 14h7l-1 8 9-12h-7z"/>',
		'grid'      => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
		'list'      => '<rect x="3" y="4" width="6" height="6" rx="1.5"/><rect x="3" y="14" width="6" height="6" rx="1.5"/><path d="M13 6h8M13 9h5M13 16h8M13 19h5"/>',
		'spec'      => '<rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h5"/>',
		'reset'     => '<path d="M4 12a8 8 0 1 0 2.3-5.6L4 8.7M4 4v4.7h4.7"/>',
		'cart-plus' => '<path d="M3 4h2l2.4 11h11l2-8H6.3"/><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M13 8v4M11 10h4"/>',
	);
	$d = isset( $i[ $name ] ) ? $i[ $name ] : $i['box'];
	return '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true">' . $d . '</svg>';
}

/**
 * Icône d'une catégorie selon son nom (si pas d'image de catégorie).
 */
function techstore_cat_icon( $term ) {
	$thumb = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
	if ( $thumb ) {
		return wp_get_attachment_image( $thumb, 'thumbnail', false, array( 'alt' => '' ) );
	}
	$s = remove_accents( strtolower( $term->slug . ' ' . $term->name ) );
	$map = array(
		'laptop'   => 'laptop', 'portable' => 'laptop', 'desktop' => 'desktop', 'pc-gamer' => 'desktop', 'bureau' => 'desktop',
		'compos'   => 'chip', 'processeur' => 'chip', 'carte' => 'chip', 'ram' => 'chip', 'ssd' => 'chip',
		'access'   => 'headset', 'casque' => 'headset', 'clavier' => 'keyboard', 'souris' => 'mouse',
		'ecran'    => 'monitor', 'moniteur' => 'monitor', 'screen' => 'monitor',
	);
	foreach ( $map as $k => $icon ) {
		if ( false !== strpos( $s, $k ) ) {
			return techstore_icon( $icon );
		}
	}
	return techstore_icon( 'box' );
}

/**
 * Illustrations SVG pour le slider et les bannières (quand aucune image n'est choisie).
 */
function techstore_art( $kind, $c = '#3f6bff' ) {
	$c = esc_attr( $c );
	switch ( $kind ) {
		case 'desktop':
			$in = '<ellipse cx="100" cy="146" rx="62" ry="6" fill="#000" opacity=".08"/><rect x="58" y="12" width="84" height="132" rx="8" fill="#16181f"/><rect x="66" y="22" width="54" height="112" rx="4" fill="#232836"/><circle cx="93" cy="48" r="15" fill="none" stroke="' . $c . '" stroke-width="4"/><circle cx="93" cy="48" r="5" fill="' . $c . '"/><circle cx="93" cy="92" r="15" fill="none" stroke="' . $c . '" stroke-width="4"/><circle cx="93" cy="92" r="5" fill="' . $c . '"/><rect x="126" y="22" width="8" height="112" rx="3" fill="' . $c . '" opacity=".7"/><rect x="72" y="118" width="42" height="8" rx="2" fill="#3b4150"/>';
			break;
		case 'headset':
			$in = '<ellipse cx="100" cy="148" rx="60" ry="6" fill="#000" opacity=".08"/><path d="M44 96V78a56 56 0 0 1 112 0v18" fill="none" stroke="#1b1d24" stroke-width="12"/><rect x="30" y="84" width="34" height="56" rx="14" fill="#1b1d24"/><rect x="136" y="84" width="34" height="56" rx="14" fill="#1b1d24"/><rect x="38" y="94" width="18" height="36" rx="8" fill="' . $c . '"/><rect x="144" y="94" width="18" height="36" rx="8" fill="' . $c . '"/>';
			break;
		case 'gpu':
			$fans = '';
			foreach ( array( 52, 100, 148 ) as $x ) {
				$fans .= '<circle cx="' . $x . '" cy="80" r="24" fill="#2b2e38"/><circle cx="' . $x . '" cy="80" r="21" fill="none" stroke="#454a58" stroke-width="2"/><circle cx="' . $x . '" cy="80" r="6" fill="' . $c . '"/>';
			}
			$in = '<ellipse cx="100" cy="132" rx="88" ry="6" fill="#000" opacity=".08"/><rect x="14" y="40" width="172" height="74" rx="10" fill="#1a1c22"/><rect x="14" y="40" width="172" height="10" rx="5" fill="' . $c . '"/>' . $fans . '<path d="M30 114h60v10H30z" fill="#c9a44a"/>';
			break;
		case 'monitor':
			$in = '<ellipse cx="100" cy="148" rx="50" ry="5" fill="#000" opacity=".08"/><rect x="18" y="14" width="164" height="100" rx="7" fill="#15171d"/><rect x="24" y="20" width="152" height="86" rx="3" fill="' . $c . '"/><path d="M24 106l50-46 32 30 22-18 48 34z" fill="#000" opacity=".25"/><circle cx="140" cy="44" r="10" fill="#fff" opacity=".5"/><path d="M92 114h16l6 26H86z" fill="#2a2d36"/><rect x="66" y="138" width="68" height="8" rx="4" fill="#2a2d36"/>';
			break;
		default:
			$in = '<ellipse cx="100" cy="140" rx="86" ry="7" fill="#000" opacity=".08"/><rect x="38" y="22" width="124" height="82" rx="7" fill="#1b1e26"/><rect x="45" y="29" width="110" height="68" rx="3" fill="' . $c . '"/><path d="M45 29h110v30C120 70 80 52 45 80z" fill="#fff" opacity=".18"/><path d="M22 108h156l-10 22H32z" fill="#cfd4de"/><path d="M22 108h156v5H22z" fill="#e6e9ef"/><rect x="84" y="111" width="32" height="3" rx="1.5" fill="#a9b0bd"/>';
	}
	return '<svg class="art" viewBox="0 0 200 160" aria-hidden="true">' . $in . '</svg>';
}

/**
 * Image d'une diapositive (ID de pièce jointe ou URL).
 *
 * @param int  $n     Numéro de la diapositive.
 * @param bool $first Première diapositive (chargée en priorité).
 */
function techstore_slide_image( $n, $first ) {
	$v     = techstore_opt( "ts_slide{$n}_image" );
	$attrs = $first ? array( 'loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'async' ) : array( 'loading' => 'lazy', 'decoding' => 'async' );
	if ( is_numeric( $v ) && (int) $v ) {
		$attrs['class'] = 'slide-bg';
		$attrs['alt']   = '';
		return wp_get_attachment_image( (int) $v, 'full', false, $attrs );
	}
	if ( ! $v ) {
		return '';
	}
	$id = attachment_url_to_postid( $v );
	if ( $id ) {
		$attrs['class'] = 'slide-bg';
		$attrs['alt']   = '';
		return wp_get_attachment_image( $id, 'full', false, $attrs );
	}
	$html = '<img class="slide-bg" src="' . esc_url( $v ) . '" alt=""';
	foreach ( $attrs as $k => $a ) {
		$html .= ' ' . $k . '="' . esc_attr( $a ) . '"';
	}
	return $html . '>';
}

/**
 * Logos des marques depuis le Customizer : nom en minuscules => URL du logo.
 */
function techstore_logo_map() {
	$map = array();
	foreach ( preg_split( '/\r?\n/', (string) techstore_opt( 'ts_brand_logos' ) ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line ) );
		if ( count( $parts ) >= 2 && $parts[0] && $parts[1] ) {
			$map[ strtolower( $parts[0] ) ] = array( $parts[0], $parts[1] );
		}
	}
	return $map;
}

/**
 * Image d'une catégorie : sa vignette, sinon la photo d'un de ses produits, sinon une icône.
 */
function techstore_cat_image( $term, $size = 'woocommerce_thumbnail' ) {
	$thumb = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
	if ( $thumb ) {
		return wp_get_attachment_image( $thumb, $size, false, array( 'alt' => '', 'loading' => 'lazy' ) );
	}
	if ( function_exists( 'wc_get_products' ) ) {
		$p = wc_get_products( array( 'limit' => 1, 'status' => 'publish', 'category' => array( $term->slug ), 'orderby' => 'date', 'order' => 'DESC' ) );
		if ( $p && $p[0]->get_image_id() ) {
			return wp_get_attachment_image( $p[0]->get_image_id(), $size, false, array( 'alt' => '', 'loading' => 'lazy' ) );
		}
	}
	return techstore_cat_icon( $term );
}

/**
 * URL d'une image de diapositive (pour les fonds des sections).
 */
function techstore_slide_url( $n ) {
	$v = techstore_opt( "ts_slide{$n}_image" );
	if ( is_numeric( $v ) && (int) $v ) {
		return (string) wp_get_attachment_image_url( (int) $v, 'large' );
	}
	return (string) $v;
}
