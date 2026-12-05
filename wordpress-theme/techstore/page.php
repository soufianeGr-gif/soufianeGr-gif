<?php
/**
 * Pages (dont Panier, Commande, Mon compte, Favoris).
 *
 * @package TechStore
 */

defined( 'ABSPATH' ) || exit;

get_header();
$wide = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );
?>
<div class="wrap<?php echo $wide ? '' : ' narrow'; ?>">
	<?php while ( have_posts() ) : the_post(); ?>
		<div class="page-h">
			<?php if ( function_exists( 'woocommerce_breadcrumb' ) ) { woocommerce_breadcrumb(); } ?>
			<h1><?php the_title(); ?></h1>
		</div>
		<article <?php post_class( 'entry' ); ?>>
			<?php the_content(); ?>
		</article>
	<?php endwhile; ?>
</div>
<?php
get_footer();
