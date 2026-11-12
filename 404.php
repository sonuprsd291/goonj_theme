<?php
/**
 * 404.
 *
 * @package goonjtheme
 */

get_header();
?>
<section class="page-hero page-hero--media page-hero--404">
	<div class="container page-hero__split">
		<div class="page-hero__text">
			<p class="eyebrow eyebrow--light">404</p>
			<h1 class="page-hero__title"><?php esc_html_e( 'That note doesn’t exist.', 'goonjtheme' ); ?></h1>
			<p class="page-hero__lead"><?php esc_html_e( 'The page you’re looking for has moved or never played.', 'goonjtheme' ); ?></p>
			<div class="hero__actions">
				<a class="btn btn--primary btn--lg" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'goonjtheme' ); ?></a>
				<a class="btn btn--light btn--lg" href="<?php echo esc_url( get_post_type_archive_link( 'course' ) ); ?>"><?php esc_html_e( 'Browse courses', 'goonjtheme' ); ?></a>
			</div>
		</div>
		<figure class="page-hero__media">
			<?php goonj_stock( 'studio-corner', 'Guitar in the Goonj studio', '', true, '(max-width: 720px) 92vw, 380px' ); ?>
		</figure>
	</div>
</section>
<?php
get_footer();
