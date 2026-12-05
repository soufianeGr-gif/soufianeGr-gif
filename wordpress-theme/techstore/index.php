<?php
/**
 * Gabarit par défaut (articles, archives, recherche hors produits).
 *
 * @package TechStore
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="wrap narrow">
	<div class="page-h">
		<h1>
			<?php
			if ( is_singular() ) {
				single_post_title();
			} elseif ( is_search() ) {
				/* translators: %s: search terms */
				printf( esc_html__( 'Résultats pour « %s »', 'techstore' ), esc_html( get_search_query() ) );
			} elseif ( is_archive() ) {
				the_archive_title();
			} else {
				esc_html_e( 'Actualités', 'techstore' );
			}
			?>
		</h1>
	</div>

	<?php if ( have_posts() ) : ?>
		<?php if ( is_singular() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class( 'entry' ); ?>>
					<?php the_content(); ?>
					<?php wp_link_pages(); ?>
				</article>
				<?php if ( comments_open() || get_comments_number() ) { comments_template(); } ?>
			<?php endwhile; ?>
		<?php else : ?>
			<div class="post-list">
				<?php while ( have_posts() ) : the_post(); ?>
					<article <?php post_class( 'post-card box' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'medium_large' ); ?></a><?php endif; ?>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p class="note"><?php echo esc_html( get_the_date() ); ?></p>
						<?php the_excerpt(); ?>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php endif; ?>
	<?php else : ?>
		<div class="empty"><p><?php esc_html_e( 'Aucun contenu trouvé.', 'techstore' ); ?></p><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( "Retour à l'accueil", 'techstore' ); ?></a></div>
	<?php endif; ?>
</div>
<?php
get_footer();
