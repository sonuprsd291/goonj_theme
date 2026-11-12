<?php
/**
 * Single blog post.
 *
 * @package goonjtheme
 */

get_header();

while ( have_posts() ) :
	the_post();
	$words = str_word_count( wp_strip_all_tags( get_the_content() ) );
	?>
	<section class="page-hero page-hero--compact">
		<div class="container container--narrow">
			<nav class="crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'goonjtheme' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'goonjtheme' ); ?></a>
				<?php if ( get_option( 'page_for_posts' ) ) : ?>
					<span aria-hidden="true">/</span>
					<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'Blog', 'goonjtheme' ); ?></a>
				<?php endif; ?>
			</nav>
			<h1 class="page-hero__title page-hero__title--post"><?php the_title(); ?></h1>
			<p class="post-meta"><?php echo esc_html( get_the_date() ); ?> · <?php /* translators: %d: minutes */ printf( esc_html__( '%d min read', 'goonjtheme' ), max( 1, (int) ceil( $words / 200 ) ) ); ?></p>
		</div>
	</section>
	<section class="section">
		<div class="container container--narrow">
			<div class="prose prose--lg">
				<figure class="post-cover">
					<?php
					if ( has_post_thumbnail() ) {
						the_post_thumbnail( 'large', array( 'class' => 'photo', 'fetchpriority' => 'high' ) );
					} else {
						goonj_stock( goonj_post_photo( get_the_ID() ), '', '', true, '(max-width: 720px) 92vw, 760px' );
					}
					?>
				</figure>
				<?php the_content(); ?>
			</div>
			<aside class="post-cta">
				<h2 class="h3"><?php esc_html_e( 'Ready to start learning?', 'goonjtheme' ); ?></h2>
				<p><?php esc_html_e( 'Join a small group or 1-on-1 class — online or at our studio.', 'goonjtheme' ); ?></p>
				<div class="form__actions">
					<a class="btn btn--primary" href="<?php echo esc_url( get_post_type_archive_link( 'course' ) ); ?>"><?php esc_html_e( 'See courses & fees', 'goonjtheme' ); ?></a>
					<a class="btn btn--ghost" href="<?php echo esc_url( goonj_wa_link( 'Hi Goonj! I read your blog and want to know more about classes.' ) ); ?>" target="_blank" rel="noopener"><?php goonj_e_icon( 'whatsapp' ); ?> WhatsApp</a>
				</div>
			</aside>
		</div>
	</section>
	<?php
	$more = get_posts( array( 'numberposts' => 3, 'post__not_in' => array( get_the_ID() ) ) );
	if ( $more ) :
		?>
		<section class="section section--tint">
			<div class="container">
				<div class="section__head"><h2 class="section__title"><?php esc_html_e( 'Keep reading', 'goonjtheme' ); ?></h2></div>
				<div class="post-grid">
					<?php
					global $post;
					foreach ( $more as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride
						setup_postdata( $post );
						get_template_part( 'template-parts/post-card' );
					endforeach;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>
	<?php
endwhile;

get_footer();
