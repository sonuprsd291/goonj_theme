<?php
/**
 * Fallback template (blog, search, archives).
 *
 * @package goonjtheme
 */

get_header();
?>
<section class="page-hero page-hero--compact">
	<div class="container">
		<h1 class="page-hero__title">
			<?php
			if ( is_search() ) {
				/* translators: %s: search query */
				printf( esc_html__( 'Results for “%s”', 'goonjtheme' ), esc_html( get_search_query() ) );
			} elseif ( is_archive() ) {
				echo esc_html( wp_strip_all_tags( get_the_archive_title() ) );
			} else {
				esc_html_e( 'Latest', 'goonjtheme' );
			}
			?>
		</h1>
	</div>
</section>

<section class="section">
	<div class="container container--narrow">
		<?php if ( have_posts() ) : ?>
			<div class="post-list">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article <?php post_class( 'post-item' ); ?>>
						<h2 class="h3"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 30 ) ); ?></p>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Nothing found.', 'goonjtheme' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
