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
		<span class="tb-left"><?php echo techstore_icon( 'truck' ); // phpcs:ignore ?> <?php echo esc_html( techstore_opt( 'ts_topbar' ) ); ?></span>
		<div class="tb-right">
			<?php if ( techstore_opt( 'ts_phone' ) ) : ?>
				<a href="<?php echo esc_url( techstore_wa_link() ); ?>" target="_blank" rel="noopener"><?php echo techstore_icon( 'phone' ); // phpcs:ignore ?><b><?php echo esc_html( techstore_opt( 'ts_phone' ) ); ?></b></a>
			<?php endif; ?>
			<?php if ( $has_wc ) : ?>
				<a href="<?php echo esc_url( techstore_wishlist_url() ); ?>"><?php echo techstore_icon( 'heart' ); // phpcs:ignore ?><?php esc_html_e( 'Favoris', 'techstore' ); ?></a>
				<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php echo techstore_icon( 'user' ); // phpcs:ignore ?><?php esc_html_e( 'Mon compte', 'techstore' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</div>

<header class="header">
	<div class="wrap header-in">
		<button class="icon-btn burger" type="button" aria-label="<?php esc_attr_e( 'Menu', 'techstore' ); ?>" aria-expanded="false" aria-controls="site-nav"><?php echo techstore_icon( 'menu' ); // phpcs:ignore ?></button>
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
					<option value=""><?php esc_html_e( 'Toutes les catégories', 'techstore' ); ?></option>
					<?php foreach ( (array) $cats as $c ) : ?>
						<?php if ( ! is_wp_error( $c ) ) : ?>
							<option value="<?php echo esc_attr( $c->slug ); ?>" <?php selected( $sel, $c->slug ); ?>><?php echo esc_html( $c->name ); ?></option>
						<?php endif; ?>
					<?php endforeach; ?>
				</select>
				<input type="hidden" name="post_type" value="product">
			<?php endif; ?>
			<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Rechercher un produit, une marque…', 'techstore' ); ?>" aria-label="<?php esc_attr_e( 'Rechercher', 'techstore' ); ?>">
			<button type="submit" aria-label="<?php esc_attr_e( 'Rechercher', 'techstore' ); ?>"><?php echo techstore_icon( 'search' ); // phpcs:ignore ?></button>
		</form>

		<?php if ( $has_wc ) : ?>
			<div class="h-actions">
				<a class="icon-btn m-only" href="<?php echo esc_url( techstore_wishlist_url() ); ?>" aria-label="<?php esc_attr_e( 'Favoris', 'techstore' ); ?>"><?php echo techstore_icon( 'heart' ); // phpcs:ignore ?><span class="count wish-count"></span></a>
				<a class="cart-box" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="<?php esc_attr_e( 'Panier', 'techstore' ); ?>">
					<span class="cb-ic"><?php echo techstore_icon( 'cart' ); // phpcs:ignore ?><?php echo techstore_cart_count_html(); // phpcs:ignore ?></span>
					<span class="cb-t"><?php esc_html_e( 'Panier :', 'techstore' ); ?> <?php echo techstore_cart_total_html(); // phpcs:ignore ?></span>
				</a>
			</div>
		<?php endif; ?>
	</div>
	<nav class="nav" id="site-nav" aria-label="<?php esc_attr_e( 'Menu principal', 'techstore' ); ?>">
		<div class="wrap nav-row">
			<?php techstore_mega_menu(); ?>
			<?php techstore_primary_nav(); ?>
		</div>
	</nav>
</header>

<main id="main" class="site-main">
