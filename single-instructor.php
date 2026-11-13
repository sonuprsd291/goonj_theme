<?php
/**
 * Single instructor.
 *
 * @package goonjtheme
 */

get_header();

while ( have_posts() ) :
	the_post();
	$i       = goonj_instructor();
	$courses = goonj_instructor_courses( get_the_ID() );
	?>

	<section class="page-hero">
		<div class="container profile">
			<div class="profile__photo"><?php echo wp_kses_post( goonj_avatar( get_the_ID() ) ); ?></div>
			<div>
				<nav class="crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'goonjtheme' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'goonjtheme' ); ?></a>
					<span aria-hidden="true">/</span>
					<a href="<?php echo esc_url( get_post_type_archive_link( 'instructor' ) ); ?>"><?php esc_html_e( 'Instructors', 'goonjtheme' ); ?></a>
				</nav>
				<h1 class="page-hero__title"><?php the_title(); ?></h1>
				<?php if ( $i['role'] ) : ?>
					<p class="page-hero__lead"><?php echo esc_html( $i['role'] ); ?></p>
				<?php endif; ?>
				<ul class="pills">
					<?php if ( $i['experience'] ) : ?>
						<li><?php goonj_e_icon( 'clock' ); ?><?php /* translators: %d: years */ printf( esc_html__( '%d+ years experience', 'goonjtheme' ), (int) $i['experience'] ); ?></li>
					<?php endif; ?>
					<?php foreach ( $i['credentials'] as $cred ) : ?>
						<li><?php goonj_e_icon( 'award' ); ?><?php echo esc_html( $cred ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</section>

	<section class="section">
		<div class="container container--narrow">
			<?php if ( get_the_content() ) : ?>
				<div class="prose prose--lg"><?php the_content(); ?></div>
			<?php endif; ?>
		</div>
	</section>

	<?php $ivids = goonj_videos( get_the_ID() ); ?>
	<?php if ( $ivids ) : ?>
		<section class="section">
			<div class="container">
				<div class="section__head">
					<h2 class="section__title"><?php /* translators: %s: name */ printf( esc_html__( 'Watch %s', 'goonjtheme' ), esc_html( get_the_title() ) ); ?></h2>
				</div>
				<div class="vids vids--mixed">
					<?php foreach ( $ivids as $v ) : ?>
						<?php goonj_video_tile( $v ); ?>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $courses ) : ?>
		<section class="section section--tint">
			<div class="container">
				<div class="section__head">
					<div>
						<p class="eyebrow"><?php esc_html_e( 'Courses', 'goonjtheme' ); ?></p>
						<h2 class="section__title"><?php /* translators: %s: first name */ printf( esc_html__( 'Learn with %s', 'goonjtheme' ), esc_html( get_the_title() ) ); ?></h2>
					</div>
				</div>
				<div class="course-grid course-grid--3">
					<?php
					global $post;
					foreach ( $courses as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride
						setup_postdata( $post );
						get_template_part( 'template-parts/course-card' );
					endforeach;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

<?php endwhile; ?>

<?php get_template_part( 'template-parts/cta-band' ); ?>

<?php
get_footer();
