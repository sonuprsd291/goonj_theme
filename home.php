<?php
/**
 * Blog index.
 *
 * @package goonjtheme
 */

get_header();
?>
<section class="page-hero page-hero--media">
	<div class="container page-hero__split">
		<div class="page-hero__text">
			<p class="eyebrow eyebrow--light"><?php esc_html_e( 'Blog', 'goonjtheme' ); ?></p>
			<h1 class="page-hero__title"><?php esc_html_e( 'Learn music, smarter', 'goonjtheme' ); ?></h1>
			<p class="page-hero__lead"><?php esc_html_e( 'Practical guides on learning guitar, keyboard, singing, DJing and music production — from the Goonj mentors.', 'goonjtheme' ); ?></p>
		</div>
		<figure class="page-hero__media">
			<?php goonj_stock( 'studio-wide', 'The Goonj practice room', '', true, '(max-width: 720px) 92vw, 380px' ); ?>
		</figure>
	</div>
</section>

<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/post-card' );
				endwhile;
				?>
			</div>
			<div class="pagination"><?php the_posts_pagination(); ?></div>
		<?php else : ?>
			<p><?php esc_html_e( 'No articles yet.', 'goonjtheme' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php get_template_part( 'template-parts/cta-band' ); ?>
<?php
get_footer();
