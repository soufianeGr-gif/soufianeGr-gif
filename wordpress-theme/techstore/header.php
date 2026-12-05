<?php
/**
 * En-tête du site.
 *
 * @package TechStore
 */

defined( 'ABSPATH' ) || exit;
$has_wc = class_exists( 'WooCommerce' );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Aller au contenu', 'techstore' ); ?></a>

<div class="topbar">
	<div class="wrap topbar-in">
		<span><?php echo techstore_icon( 'truck' ); // phpcs:ignore ?> <?php echo esc_html( techstore_opt( 'ts_topbar' ) ); ?></span>
		<?php if ( techstore_opt( 'ts_phone' ) ) : ?>
			<span class="tb-right"><?php esc_html_e( 'WhatsApp :', 'techstore' ); ?> <a href="<?php echo esc_url( techstore_wa_link() ); ?>" target="_blank" rel="noopener"><b><?php echo esc_html( techstore_opt( 'ts_phone' ) ); ?></b></a></span>
		<?php endif; ?>
	</div>
</div>

<header class="header">
	<div class="wrap header-in">
		<?php if ( has_custom_logo() ) : ?>
			<div class="logo-img"><?php the_custom_logo(); ?></div>
		<?php else : ?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo" rel="home"><span class="logo-mark"><?php echo techstore_icon( 'laptop' ); // phpcs:ignore ?></span><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a>
		<?php endif; ?>

		<form class="ts-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php if ( $has_wc ) : ?>
				<?php
				$cats = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => true ) );
				$sel  = isset( $_GET['product_cat'] ) ? sanitize_title( wp_unslash( $_GET['product_cat'] ) ) : ''; // phpcs:ignore
				?>
				<select name="product_cat" aria-label="<?php esc_attr_e( 'Catégorie', 'techstore' ); ?>">
					<option value=""><?php esc_html_e( 'Toutes catégories', 'techstore' ); ?></option>
					<?php foreach ( (array) $cats as $c ) : ?>
						<?php if ( ! is_wp_error( $c ) ) : ?>
							<option value="<?php echo esc_attr( $c->slug ); ?>" <?php selected( $sel, $c->slug ); ?>><?php echo esc_html( $c->name ); ?></option>
						<?php endif; ?>
					<?php endforeach; ?>
				</select>
				<input type="hidden" name="post_type" value="product">
			<?php endif; ?>
			<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Rechercher un laptop, une carte graphique…', 'techstore' ); ?>" aria-label="<?php esc_attr_e( 'Rechercher', 'techstore' ); ?>">
			<button type="submit" aria-label="<?php esc_attr_e( 'Rechercher', 'techstore' ); ?>"><?php echo techstore_icon( 'search' ); // phpcs:ignore ?></button>
		</form>

		<div class="h-actions">
			<?php if ( $has_wc ) : ?>
				<a class="icon-btn account" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" aria-label="<?php esc_attr_e( 'Mon compte', 'techstore' ); ?>"><?php echo techstore_icon( 'user' ); // phpcs:ignore ?></a>
				<a class="icon-btn" href="<?php echo esc_url( techstore_wishlist_url() ); ?>" aria-label="<?php esc_attr_e( 'Favoris', 'techstore' ); ?>"><?php echo techstore_icon( 'heart' ); // phpcs:ignore ?><span class="count wish-count"></span></a>
				<a class="icon-btn" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="<?php esc_attr_e( 'Panier', 'techstore' ); ?>"><?php echo techstore_icon( 'cart' ); // phpcs:ignore ?><?php echo techstore_cart_count_html(); // phpcs:ignore ?></a>
			<?php endif; ?>
			<button class="icon-btn burger" type="button" aria-label="<?php esc_attr_e( 'Menu', 'techstore' ); ?>" aria-expanded="false" aria-controls="site-nav"><?php echo techstore_icon( 'menu' ); // phpcs:ignore ?></button>
		</div>
	</div>
	<nav class="nav" id="site-nav" aria-label="<?php esc_attr_e( 'Menu principal', 'techstore' ); ?>">
		<?php techstore_primary_nav(); ?>
	</nav>
</header>

<main id="main" class="site-main">
