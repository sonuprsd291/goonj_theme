<?php
/**
 * Single course.
 *
 * @package goonjtheme
 */

get_header();

while ( have_posts() ) :
	the_post();
	$c     = goonj_course();
	$title = get_the_title();
	$wa    = goonj_wa_link( sprintf( 'Hi Goonj! I want to enquire about the %s course.', $title ) );
	?>

	<section class="page-hero page-hero--course">
		<div class="container page-hero__grid">
			<div>
				<nav class="crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'goonjtheme' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'goonjtheme' ); ?></a>
					<span aria-hidden="true">/</span>
					<a href="<?php echo esc_url( get_post_type_archive_link( 'course' ) ); ?>"><?php esc_html_e( 'Courses', 'goonjtheme' ); ?></a>
				</nav>
				<h1 class="page-hero__title"><?php echo esc_html( $c['keyword'] . goonj_loc() ); ?></h1>
				<?php if ( $c['tagline'] ) : ?>
					<p class="page-hero__lead"><?php echo esc_html( $c['tagline'] ); ?></p>
				<?php endif; ?>
				<ul class="pills">
					<?php if ( $c['online'] ) : ?><li><?php goonj_e_icon( 'globe' ); ?><?php esc_html_e( 'Online', 'goonjtheme' ); ?></li><?php endif; ?>
					<?php if ( $c['offline'] ) : ?><li><?php goonj_e_icon( 'studio' ); ?><?php esc_html_e( 'Offline studio', 'goonjtheme' ); ?></li><?php endif; ?>
					<?php if ( 'class' === $c['pricing_type'] ) : ?><li><?php goonj_e_icon( 'users' ); ?><?php esc_html_e( 'Group or 1-on-1', 'goonjtheme' ); ?></li><?php endif; ?>
					<?php if ( $c['instrument'] ) : ?><li><button type="button" class="link-btn" data-open-instrument><?php goonj_e_icon( 'check' ); ?><?php esc_html_e( 'Instrument provided', 'goonjtheme' ); ?></button></li><?php endif; ?>
				</ul>
				<div class="hero__actions">
					<a class="btn btn--primary btn--lg" href="#enquiry"><?php esc_html_e( 'Enquire about this course', 'goonjtheme' ); ?></a>
					<a class="btn btn--light btn--lg" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php goonj_e_icon( 'whatsapp' ); ?> WhatsApp</a>
				</div>
			</div>
			<div class="page-hero__icon" aria-hidden="true">
				<div class="rings rings--sm"><span></span><span></span><span></span></div>
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'goonj-card', array( 'class' => 'page-hero__img' ) ); ?>
				<?php else : ?>
					<?php goonj_e_icon( $c['icon'], 'icon icon--xl' ); ?>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="section">
		<div class="container course-layout">
			<div class="course-layout__main">

				<h2 class="h3"><?php esc_html_e( 'Fees', 'goonjtheme' ); ?></h2>
				<?php if ( 'class' === $c['pricing_type'] ) : ?>
					<div class="price-cards">
						<div class="price-card">
							<span class="price-card__icon"><?php goonj_e_icon( 'users' ); ?></span>
							<h3><?php esc_html_e( 'Group', 'goonjtheme' ); ?></h3>
							<p class="price-card__meta"><?php /* translators: %d: students per group */ printf( esc_html__( 'Batch of %d students', 'goonjtheme' ), (int) $c['group_size'] ); ?></p>
							<p class="price-card__price"><strong><?php echo esc_html( goonj_inr( $c['group_price'] ) ); ?></strong><?php if ( $c['group_unit'] ) : ?> <small><?php echo esc_html( $c['group_unit'] ); ?></small><?php endif; ?></p>
						</div>
						<div class="price-card price-card--featured">
							<span class="price-card__icon"><?php goonj_e_icon( 'user' ); ?></span>
							<h3><?php esc_html_e( 'Individual', 'goonjtheme' ); ?></h3>
							<p class="price-card__meta"><?php esc_html_e( '1-on-1 with your mentor', 'goonjtheme' ); ?></p>
							<p class="price-card__price"><strong><?php echo esc_html( goonj_inr( $c['individual_price'] ) ); ?></strong> <small><?php echo esc_html( $c['individual_unit'] ); ?></small></p>
						</div>
					</div>
				<?php elseif ( 'levels' === $c['pricing_type'] ) : ?>
					<div class="price-cards price-cards--3">
						<?php foreach ( $c['levels'] as $n => $l ) : ?>
							<div class="price-card<?php echo 1 === $n ? ' price-card--featured' : ''; ?>">
								<span class="price-card__step"><?php echo esc_html( sprintf( '%02d', $n + 1 ) ); ?></span>
								<h3><?php echo esc_html( $l['name'] ); ?></h3>
								<p class="price-card__meta"><?php goonj_e_icon( 'clock' ); ?><?php echo esc_html( $l['duration'] ); ?></p>
								<p class="price-card__price"><strong><?php echo esc_html( goonj_inr( $l['price'] ) ); ?></strong></p>
							</div>
						<?php endforeach; ?>
					</div>
				<?php else : ?>
					<div class="note-box">
						<p><?php esc_html_e( 'Fees for this course depend on your goals and the format you choose. Send us an enquiry and we’ll share the details.', 'goonjtheme' ); ?></p>
						<a class="btn btn--primary" href="#enquiry"><?php esc_html_e( 'Ask for fees', 'goonjtheme' ); ?></a>
					</div>
				<?php endif; ?>

				<?php if ( get_the_content() ) : ?>
					<div class="prose prose--course">
						<?php the_content(); ?>
					</div>
				<?php endif; ?>

				<?php if ( $c['highlights'] && ! get_the_content() ) : ?>
					<h2 class="h3"><?php esc_html_e( 'What you’ll learn', 'goonjtheme' ); ?></h2>
					<ul class="learn-list">
						<?php foreach ( $c['highlights'] as $h ) : ?>
							<li><?php goonj_e_icon( 'check' ); ?><span><?php echo esc_html( $h ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<?php if ( $c['instrument'] ) : ?>
					<div class="instrument-note">
						<span class="instrument-note__icon"><?php goonj_e_icon( $c['icon'] ); ?></span>
						<div>
							<h3><?php esc_html_e( 'Don’t have an instrument?', 'goonjtheme' ); ?></h3>
							<p><?php esc_html_e( 'We provide instruments for this course. Start learning now and buy your own later.', 'goonjtheme' ); ?></p>
						</div>
						<button class="btn btn--primary" type="button" data-open-instrument data-instrument="<?php echo esc_attr( $title ); ?>"><?php esc_html_e( 'Request one', 'goonjtheme' ); ?></button>
					</div>
				<?php endif; ?>
			</div>

			<aside class="course-layout__side">
				<?php if ( $c['instructors'] ) : ?>
					<h2 class="h3"><?php echo esc_html( _n( 'Your instructor', 'Your instructors', count( $c['instructors'] ), 'goonjtheme' ) ); ?></h2>
					<?php foreach ( $c['instructors'] as $iid ) : ?>
						<?php
						$ins = get_post( $iid );
						if ( ! $ins || 'publish' !== $ins->post_status ) {
							continue;
						}
						$im = goonj_instructor( $iid );
						?>
						<a class="mini-mentor" href="<?php echo esc_url( get_permalink( $iid ) ); ?>">
							<span class="mini-mentor__photo"><?php echo wp_kses_post( goonj_avatar( $iid, 'thumbnail' ) ); ?></span>
							<span>
								<strong><?php echo esc_html( get_the_title( $iid ) ); ?></strong>
								<?php if ( $im['experience'] ) : ?>
									<small><?php /* translators: %d: years */ printf( esc_html__( '%d+ years experience', 'goonjtheme' ), (int) $im['experience'] ); ?></small>
								<?php endif; ?>
								<?php if ( $im['credentials'] ) : ?>
									<small><?php echo esc_html( $im['credentials'][0] ); ?></small>
								<?php endif; ?>
							</span>
						</a>
					<?php endforeach; ?>
				<?php endif; ?>
			</aside>
		</div>
	</section>

	<?php if ( $c['faqs'] ) : ?>
		<section class="section section--tint">
			<div class="container container--narrow">
				<div class="section__head section__head--center">
					<p class="eyebrow"><?php esc_html_e( 'FAQ', 'goonjtheme' ); ?></p>
					<h2 class="section__title"><?php /* translators: %s: course keyword */ printf( esc_html__( '%s — common questions', 'goonjtheme' ), esc_html( $c['keyword'] ) ); ?></h2>
				</div>
				<?php goonj_render_faqs( $c['faqs'] ); ?>
			</div>
		</section>
	<?php endif; ?>

	<section class="section<?php echo $c['faqs'] ? '' : ' section--tint'; ?>" id="enquiry">
		<div class="container enquiry-layout">
			<div>
				<p class="eyebrow"><?php esc_html_e( 'Enquire', 'goonjtheme' ); ?></p>
				<h2 class="section__title"><?php /* translators: %s: course */ printf( esc_html__( 'Start %s at Goonj', 'goonjtheme' ), esc_html( $title ) ); ?></h2>
				<p><?php esc_html_e( 'Share a few details and we’ll call you back to fix your batch and timing.', 'goonjtheme' ); ?></p>
				<ul class="contact-quick">
					<li><a href="<?php echo esc_url( goonj_tel_link( 1 ) ); ?>"><?php goonj_e_icon( 'phone' ); ?><?php echo esc_html( goonj_fmt_phone( goonj_opt( 'phone_1' ) ) ); ?></a></li>
					<li><a href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php goonj_e_icon( 'whatsapp' ); ?><?php esc_html_e( 'WhatsApp us', 'goonjtheme' ); ?></a></li>
				</ul>
			</div>
			<div class="card">
				<?php get_template_part( 'template-parts/enquiry-form', null, array( 'course' => $title ) ); ?>
			</div>
		</div>
	</section>

	<?php
	$related = get_posts( array( 'post_type' => 'course', 'numberposts' => 3, 'post__not_in' => array( get_the_ID() ), 'orderby' => 'rand' ) );
	if ( $related ) :
		?>
		<section class="section">
			<div class="container">
				<div class="section__head">
					<h2 class="section__title"><?php esc_html_e( 'You might also like', 'goonjtheme' ); ?></h2>
				</div>
				<div class="course-grid course-grid--3">
					<?php
					global $post;
					foreach ( $related as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride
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

<?php
get_footer();
