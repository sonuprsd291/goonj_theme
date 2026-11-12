<?php
/**
 * Single blog post.
 *
 * @package goonjtheme
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<section class="page-hero page-hero--compact">
		<div class="container container--narrow">
			<p class="eyebrow eyebrow--light"><?php echo esc_html( get_the_date() ); ?></p>
			<h1 class="page-hero__title"><?php the_title(); ?></h1>
		</div>
	</section>
	<section class="section">
		<div class="container container--narrow prose prose--lg">
			<?php
			if ( has_post_thumbnail() ) {
				the_post_thumbnail( 'large' );
			}
			the_content();
			?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
