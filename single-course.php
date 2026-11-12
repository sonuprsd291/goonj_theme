<?php
/**
 * Single course — profile-style layout with sticky booking card.
 *
 * @package goonjtheme
 */

get_header();

while ( have_posts() ) :
	the_post();
	$c     = goonj_course();
	$title = get_the_title();
	$wa    = goonj_wa_link( sprintf( 'Hi Goonj! I want to enquire about the %s course.', $title ) );
	$url   = get_permalink();
	?>

	<section class="page-hero page-hero--course">
		<div class="container page-hero__grid">
			<div>
				<nav class="crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'goonjtheme' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'goonjtheme' ); ?></a>
					<span aria-hidden="true">/</span>
					<a href="<?php echo esc_url( get_post_type_archive_link( 'course' ) ); ?>"><?php esc_html_e( 'Courses', 'goonjtheme' ); ?></a>
					<span aria-hidden="true">/</span>
					<span><?php the_title(); ?></span>
				</nav>
				<h1 class="page-hero__title"><?php echo esc_html( $c['keyword'] . goonj_loc() ); ?></h1>
				<?php if ( $c['tagline'] ) : ?>
					<p class="page-hero__lead"><?php echo esc_html( $c['tagline'] ); ?></p>
				<?php endif; ?>
				<div class="page-hero__trust">
					<?php goonj_rating_badge( 'dark' ); ?>
				</div>
				<ul class="pills">
					<?php if ( $c['online'] ) : ?><li><?php goonj_e_icon( 'globe' ); ?><?php esc_html_e( 'Online', 'goonjtheme' ); ?></li><?php endif; ?>
					<?php if ( $c['offline'] ) : ?><li><?php goonj_e_icon( 'studio' ); ?><?php echo esc_html( 'Studio' . goonj_loc( ' in %s' ) ); ?></li><?php endif; ?>
					<?php if ( 'class' === $c['pricing_type'] ) : ?><li><?php goonj_e_icon( 'users' ); ?><?php esc_html_e( 'Group or 1-on-1', 'goonjtheme' ); ?></li><?php endif; ?>
					<?php if ( $c['instrument'] ) : ?><li><button type="button" class="link-btn" data-open-instrument data-instrument="<?php echo esc_attr( $title ); ?>"><?php goonj_e_icon( 'check' ); ?><?php esc_html_e( 'Help choosing an instrument', 'goonjtheme' ); ?></button></li><?php endif; ?>
				</ul>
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

	<section class="section section--course">
		<div class="container course-layout">

			<!-- Sticky booking card -->
			<aside class="course-layout__side">
				<div class="book-card">
					<p class="book-card__label"><?php esc_html_e( 'Fees', 'goonjtheme' ); ?></p>
					<?php if ( 'class' === $c['pricing_type'] ) : ?>
						<div class="book-card__rows">
							<div class="book-card__row">
								<span class="book-card__what"><?php goonj_e_icon( 'users' ); ?><span><strong><?php esc_html_e( 'Group', 'goonjtheme' ); ?></strong><small><?php /* translators: %d: students */ printf( esc_html__( 'Batch of %d', 'goonjtheme' ), (int) $c['group_size'] ); ?></small></span></span>
								<span class="book-card__price"><?php echo esc_html( goonj_inr( $c['group_price'] ) ); ?><small><?php echo esc_html( $c['group_unit'] ? '/ ' . str_replace( 'per ', '', $c['group_unit'] ) : '' ); ?></small></span>
							</div>
							<div class="book-card__row">
								<span class="book-card__what"><?php goonj_e_icon( 'user' ); ?><span><strong><?php esc_html_e( '1-on-1', 'goonjtheme' ); ?></strong><small><?php esc_html_e( 'Personal mentor', 'goonjtheme' ); ?></small></span></span>
								<span class="book-card__price"><?php echo esc_html( goonj_inr( $c['individual_price'] ) ); ?><small><?php echo esc_html( '/ ' . str_replace( 'per ', '', $c['individual_unit'] ) ); ?></small></span>
							</div>
						</div>
					<?php elseif ( 'levels' === $c['pricing_type'] ) : ?>
						<div class="book-card__rows">
							<?php foreach ( $c['levels'] as $l ) : ?>
								<div class="book-card__row">
									<span class="book-card__what"><?php goonj_e_icon( 'clock' ); ?><span><strong><?php echo esc_html( $l['name'] ); ?></strong><small><?php echo esc_html( $l['duration'] ); ?></small></span></span>
									<span class="book-card__price"><?php echo esc_html( goonj_inr( $l['price'] ) ); ?></span>
								</div>
							<?php endforeach; ?>
						</div>
					<?php else : ?>
						<p class="book-card__enquire"><?php esc_html_e( 'Fees shared on enquiry, based on your goals and format.', 'goonjtheme' ); ?></p>
					<?php endif; ?>

					<div class="book-card__actions">
						<a class="btn btn--primary btn--block" href="#enquiry"><?php esc_html_e( 'Enquire now', 'goonjtheme' ); ?></a>
						<a class="btn btn--wa btn--block" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php goonj_e_icon( 'whatsapp' ); ?> <?php esc_html_e( 'WhatsApp us', 'goonjtheme' ); ?></a>
					</div>

					<ul class="book-card__trust">
						<?php if ( $c['online'] && $c['offline'] ) : ?><li><?php goonj_e_icon( 'check' ); ?><?php esc_html_e( 'Online & studio classes', 'goonjtheme' ); ?></li><?php endif; ?>
						<?php if ( 'class' === $c['pricing_type'] ) : ?><li><?php goonj_e_icon( 'check' ); ?><?php esc_html_e( 'Max 4 students per batch', 'goonjtheme' ); ?></li><?php endif; ?>
						<?php if ( $c['instrument'] ) : ?><li><?php goonj_e_icon( 'check' ); ?><?php esc_html_e( 'Help choosing your instrument', 'goonjtheme' ); ?></li><?php endif; ?>
						<li><?php goonj_e_icon( 'check' ); ?><?php esc_html_e( 'Beginners welcome', 'goonjtheme' ); ?></li>
					</ul>

					<div class="book-card__rating"><?php goonj_rating_badge(); ?></div>

					<div class="share">
						<span><?php esc_html_e( 'Share', 'goonjtheme' ); ?></span>
						<a href="<?php echo esc_url( 'https://wa.me/?text=' . rawurlencode( $c['keyword'] . goonj_loc() . ' — ' . $url ) ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Share on WhatsApp', 'goonjtheme' ); ?>"><?php goonj_e_icon( 'whatsapp' ); ?></a>
						<a href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( $url ) ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Share on Facebook', 'goonjtheme' ); ?>"><?php goonj_e_icon( 'facebook' ); ?></a>
						<button type="button" data-copy="<?php echo esc_url( $url ); ?>" aria-label="<?php esc_attr_e( 'Copy link', 'goonjtheme' ); ?>"><?php goonj_e_icon( 'link' ); ?></button>
					</div>
				</div>
			</aside>

			<div class="course-layout__main">

				<div class="glance">
					<div class="glance__item">
						<h2 class="glance__label"><?php esc_html_e( 'Levels', 'goonjtheme' ); ?></h2>
						<ul class="chips">
							<?php if ( 'levels' === $c['pricing_type'] ) : ?>
								<?php foreach ( $c['levels'] as $l ) : ?><li><?php echo esc_html( $l['name'] ); ?></li><?php endforeach; ?>
							<?php else : ?>
								<li><?php esc_html_e( 'Beginner', 'goonjtheme' ); ?></li><li><?php esc_html_e( 'Intermediate', 'goonjtheme' ); ?></li><li><?php esc_html_e( 'Advanced', 'goonjtheme' ); ?></li>
							<?php endif; ?>
						</ul>
					</div>
					<div class="glance__item">
						<h2 class="glance__label"><?php esc_html_e( 'Where', 'goonjtheme' ); ?></h2>
						<ul class="chips">
							<?php if ( $c['offline'] ) : ?><li><?php echo esc_html( 'Studio' . goonj_loc( ' — %s' ) ); ?></li><?php endif; ?>
							<?php if ( $c['online'] ) : ?><li><?php esc_html_e( 'Live online', 'goonjtheme' ); ?></li><?php endif; ?>
						</ul>
					</div>
					<div class="glance__item">
						<h2 class="glance__label"><?php esc_html_e( 'Languages', 'goonjtheme' ); ?></h2>
						<ul class="chips"><li>Hindi</li><li>English</li></ul>
					</div>
				</div>

				<?php if ( get_the_content() ) : ?>
					<div class="prose prose--course">
						<?php the_content(); ?>
					</div>
				<?php elseif ( $c['highlights'] ) : ?>
					<h2 class="h3 course-layout__h"><?php esc_html_e( 'What you’ll learn', 'goonjtheme' ); ?></h2>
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
							<h3><?php esc_html_e( 'Need an instrument?', 'goonjtheme' ); ?></h3>
							<p><?php esc_html_e( 'We’ll help you choose the right one for this course, your level and your budget.', 'goonjtheme' ); ?></p>
						</div>
						<button class="btn btn--primary" type="button" data-open-instrument data-instrument="<?php echo esc_attr( $title ); ?>"><?php esc_html_e( 'Get advice', 'goonjtheme' ); ?></button>
					</div>
				<?php endif; ?>

				<?php if ( $c['instructors'] ) : ?>
					<h2 class="h3 course-layout__h"><?php echo esc_html( _n( 'Meet your instructor', 'Meet your instructors', count( $c['instructors'] ), 'goonjtheme' ) ); ?></h2>
					<div class="tutor-list">
						<?php foreach ( $c['instructors'] as $iid ) : ?>
							<?php
							$ins = get_post( $iid );
							if ( ! $ins || 'publish' !== $ins->post_status ) {
								continue;
							}
							$im = goonj_instructor( $iid );
							?>
							<article class="tutor">
								<div class="tutor__photo"><?php echo wp_kses_post( goonj_avatar( $iid, 'thumbnail' ) ); ?></div>
								<div class="tutor__body">
									<h3 class="tutor__name"><a href="<?php echo esc_url( get_permalink( $iid ) ); ?>"><?php echo esc_html( get_the_title( $iid ) ); ?></a></h3>
									<?php if ( $im['role'] ) : ?><p class="tutor__role"><?php echo esc_html( $im['role'] ); ?></p><?php endif; ?>
									<ul class="chips chips--sm">
										<?php if ( $im['experience'] ) : ?><li><?php /* translators: %d: years */ printf( esc_html__( '%d+ years', 'goonjtheme' ), (int) $im['experience'] ); ?></li><?php endif; ?>
										<?php foreach ( $im['credentials'] as $cred ) : ?><li><?php echo esc_html( $cred ); ?></li><?php endforeach; ?>
									</ul>
									<a class="tutor__more" href="<?php echo esc_url( get_permalink( $iid ) ); ?>"><?php esc_html_e( 'Full profile', 'goonjtheme' ); ?> <?php goonj_e_icon( 'arrow' ); ?></a>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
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
		<section class="section section--tint">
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
