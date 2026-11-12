<?php
/**
 * Instructors archive.
 *
 * @package goonjtheme
 */

get_header();
?>

<section class="page-hero page-hero--media">
	<div class="container page-hero__split">
		<div class="page-hero__text">
			<p class="eyebrow eyebrow--light"><?php esc_html_e( 'Instructors', 'goonjtheme' ); ?></p>
			<h1 class="page-hero__title"><?php esc_html_e( 'Meet your mentors', 'goonjtheme' ); ?></h1>
			<p class="page-hero__lead"><?php esc_html_e( 'Certified, experienced musicians who teach the way they play — with patience, purpose and a lot of heart.', 'goonjtheme' ); ?></p>
		</div>
		<figure class="page-hero__media">
			<?php goonj_stock( 'studio-front', 'The Goonj teaching room', '', true, '(max-width: 720px) 92vw, 380px' ); ?>
		</figure>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="mentor-grid mentor-grid--light">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/instructor-card' );
			endwhile;
			?>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/cta-band' ); ?>

<?php
get_footer();
