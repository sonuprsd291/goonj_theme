<?php
/**
 * Home page.
 *
 * @package goonjtheme
 */

get_header();

$courses     = goonj_all_courses();
$instructors = get_posts( array( 'post_type' => 'instructor', 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
$years       = 0;
foreach ( $instructors as $ins ) {
	$years += (int) get_post_meta( $ins->ID, '_goonj_experience', true );
}
?>

<!-- Hero -->
<section class="hero">
	<div class="container hero__grid">
		<div class="hero__copy">
			<p class="eyebrow eyebrow--light"><?php esc_html_e( 'The Guitar Gurukul · Online & Offline', 'goonjtheme' ); ?></p>
			<h1 class="hero__title"><?php echo wp_kses( __( 'Learn music that <em>resonates</em>.', 'goonjtheme' ), array( 'em' => array() ) ); ?></h1>
			<p class="hero__lead"><?php esc_html_e( 'Guitar, keys, vocals, production and DJing — taught by certified, working musicians. Join a small group or go 1-on-1, at our studio or from home.', 'goonjtheme' ); ?></p>
			<div class="hero__actions">
				<a class="btn btn--primary btn--lg" href="<?php echo esc_url( get_post_type_archive_link( 'course' ) ); ?>"><?php esc_html_e( 'Explore courses', 'goonjtheme' ); ?> <?php goonj_e_icon( 'arrow' ); ?></a>
				<a class="btn btn--light btn--lg" href="<?php echo esc_url( goonj_wa_link( 'Hi Goonj! I want to know more about your music classes.' ) ); ?>" target="_blank" rel="noopener"><?php goonj_e_icon( 'whatsapp' ); ?> <?php esc_html_e( 'Chat on WhatsApp', 'goonjtheme' ); ?></a>
			</div>
			<ul class="hero__points">
				<li><?php goonj_e_icon( 'check' ); ?><?php esc_html_e( 'Online & offline classes', 'goonjtheme' ); ?></li>
				<li><?php goonj_e_icon( 'check' ); ?><?php esc_html_e( 'Group or 1-on-1', 'goonjtheme' ); ?></li>
				<li><button type="button" class="link-btn" data-open-instrument><?php goonj_e_icon( 'check' ); ?><?php esc_html_e( 'Instruments provided', 'goonjtheme' ); ?></button></li>
			</ul>
		</div>

		<div class="hero__visual" aria-hidden="true">
			<div class="rings"><span></span><span></span><span></span><span></span></div>
			<div class="hero__core"><?php goonj_e_icon( 'note' ); ?></div>
			<?php
			$orbit = array( 'guitar', 'keyboard', 'vocal', 'dj', 'electric-guitar', 'production' );
			foreach ( $orbit as $n => $icon ) :
				?>
				<span class="orbit orbit--<?php echo esc_attr( $n + 1 ); ?>"><?php goonj_e_icon( $icon ); ?></span>
			<?php endforeach; ?>
		</div>
	</div>

	<div class="container">
		<dl class="stats">
			<div><dt><?php esc_html_e( 'Courses', 'goonjtheme' ); ?></dt><dd><?php echo esc_html( count( $courses ) ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Expert mentors', 'goonjtheme' ); ?></dt><dd><?php echo esc_html( count( $instructors ) ); ?></dd></div>
			<?php if ( $years ) : ?>
				<div><dt><?php esc_html_e( 'Years of combined experience', 'goonjtheme' ); ?></dt><dd><?php echo esc_html( $years ); ?>+</dd></div>
			<?php endif; ?>
			<div><dt><?php esc_html_e( 'Students per group, max', 'goonjtheme' ); ?></dt><dd>4</dd></div>
		</dl>
	</div>
</section>

<!-- Courses -->
<section class="section" id="courses">
	<div class="container">
		<div class="section__head">
			<div>
				<p class="eyebrow"><?php esc_html_e( 'Courses', 'goonjtheme' ); ?></p>
				<h2 class="section__title"><?php esc_html_e( 'Pick your instrument. We’ll handle the rest.', 'goonjtheme' ); ?></h2>
			</div>
			<a class="btn btn--ghost" href="<?php echo esc_url( get_post_type_archive_link( 'course' ) ); ?>"><?php esc_html_e( 'All courses & fees', 'goonjtheme' ); ?> <?php goonj_e_icon( 'arrow' ); ?></a>
		</div>
		<div class="course-grid">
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

<!-- Instrument band -->
<section class="instrument-band">
	<div class="container instrument-band__inner reveal">
		<div class="instrument-band__icons" aria-hidden="true">
			<?php foreach ( array( 'guitar', 'electric-guitar', 'ukulele', 'keyboard', 'piano', 'dj' ) as $i ) : ?>
				<span><?php goonj_e_icon( $i ); ?></span>
			<?php endforeach; ?>
		</div>
		<div class="instrument-band__copy">
			<p class="eyebrow eyebrow--light"><?php esc_html_e( 'Instruments provided', 'goonjtheme' ); ?></p>
			<h2><?php esc_html_e( 'No instrument at home? Don’t wait to start.', 'goonjtheme' ); ?></h2>
			<p><?php esc_html_e( 'We provide instruments to our students — so you can learn first and buy later, once you know what suits you.', 'goonjtheme' ); ?></p>
		</div>
		<button class="btn btn--primary btn--lg" type="button" data-open-instrument><?php esc_html_e( 'Request an instrument', 'goonjtheme' ); ?></button>
	</div>
</section>

<!-- How it works -->
<section class="section section--tint">
	<div class="container">
		<div class="section__head section__head--center">
			<p class="eyebrow"><?php esc_html_e( 'How it works', 'goonjtheme' ); ?></p>
			<h2 class="section__title"><?php esc_html_e( 'From first enquiry to first song', 'goonjtheme' ); ?></h2>
		</div>
		<ol class="steps">
			<li class="reveal">
				<span class="steps__num">01</span>
				<h3><?php esc_html_e( 'Choose a course', 'goonjtheme' ); ?></h3>
				<p><?php esc_html_e( 'Pick an instrument, vocals, production or DJing. Not sure? We’ll help you decide.', 'goonjtheme' ); ?></p>
			</li>
			<li class="reveal">
				<span class="steps__num">02</span>
				<h3><?php esc_html_e( 'Pick your format', 'goonjtheme' ); ?></h3>
				<p><?php esc_html_e( 'Learn online or at our studio — in a small group of 4 or 1-on-1 with your mentor.', 'goonjtheme' ); ?></p>
			</li>
			<li class="reveal">
				<span class="steps__num">03</span>
				<h3><?php esc_html_e( 'Start playing', 'goonjtheme' ); ?></h3>
				<p><?php esc_html_e( 'We provide the instrument if you need one. You bring the curiosity.', 'goonjtheme' ); ?></p>
			</li>
		</ol>
	</div>
</section>

<!-- Formats -->
<section class="section">
	<div class="container">
		<div class="section__head section__head--center">
			<p class="eyebrow"><?php esc_html_e( 'Simple pricing', 'goonjtheme' ); ?></p>
			<h2 class="section__title"><?php esc_html_e( 'Two ways to learn', 'goonjtheme' ); ?></h2>
		</div>
		<div class="formats">
			<div class="format reveal">
				<span class="format__icon"><?php goonj_e_icon( 'users' ); ?></span>
				<h3><?php esc_html_e( 'Group classes', 'goonjtheme' ); ?></h3>
				<p class="format__price"><small><?php esc_html_e( 'From', 'goonjtheme' ); ?></small> <strong>₹2,500</strong> <small><?php esc_html_e( '/ month', 'goonjtheme' ); ?></small></p>
				<p><?php esc_html_e( 'Learn alongside up to 3 others. Great energy, great value, and you’ll jam together.', 'goonjtheme' ); ?></p>
				<ul class="checklist">
					<li><?php goonj_e_icon( 'check' ); ?><?php esc_html_e( 'Max 4 students per batch', 'goonjtheme' ); ?></li>
					<li><?php goonj_e_icon( 'check' ); ?><?php esc_html_e( 'Online or offline', 'goonjtheme' ); ?></li>
				</ul>
			</div>
			<div class="format format--featured reveal">
				<span class="format__icon"><?php goonj_e_icon( 'user' ); ?></span>
				<h3><?php esc_html_e( '1-on-1 classes', 'goonjtheme' ); ?></h3>
				<p class="format__price"><small><?php esc_html_e( 'From', 'goonjtheme' ); ?></small> <strong>₹650</strong> <small><?php esc_html_e( '/ class', 'goonjtheme' ); ?></small></p>
				<p><?php esc_html_e( 'Your mentor’s full attention. A plan built around your goals, pace and schedule.', 'goonjtheme' ); ?></p>
				<ul class="checklist">
					<li><?php goonj_e_icon( 'check' ); ?><?php esc_html_e( 'Personalised lesson plan', 'goonjtheme' ); ?></li>
					<li><?php goonj_e_icon( 'check' ); ?><?php esc_html_e( 'Flexible timings', 'goonjtheme' ); ?></li>
				</ul>
			</div>
		</div>
		<p class="formats__note"><?php esc_html_e( 'DJ Course runs as level-based packages from ₹25,000. Music Production fees on enquiry.', 'goonjtheme' ); ?> <a href="<?php echo esc_url( get_post_type_archive_link( 'course' ) ); ?>"><?php esc_html_e( 'See all fees', 'goonjtheme' ); ?></a></p>
	</div>
</section>

<!-- Instructors -->
<section class="section section--dark">
	<div class="container">
		<div class="section__head">
			<div>
				<p class="eyebrow eyebrow--light"><?php esc_html_e( 'Your mentors', 'goonjtheme' ); ?></p>
				<h2 class="section__title"><?php esc_html_e( 'Learn from musicians who’ve done it', 'goonjtheme' ); ?></h2>
			</div>
			<a class="btn btn--light" href="<?php echo esc_url( get_post_type_archive_link( 'instructor' ) ); ?>"><?php esc_html_e( 'Meet the team', 'goonjtheme' ); ?> <?php goonj_e_icon( 'arrow' ); ?></a>
		</div>
		<div class="mentor-grid">
			<?php
			foreach ( $instructors as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride
				setup_postdata( $post );
				get_template_part( 'template-parts/instructor-card' );
			endforeach;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>

<!-- FAQ -->
<section class="section">
	<div class="container container--narrow">
		<div class="section__head section__head--center">
			<p class="eyebrow"><?php esc_html_e( 'FAQ', 'goonjtheme' ); ?></p>
			<h2 class="section__title"><?php esc_html_e( 'Good questions', 'goonjtheme' ); ?></h2>
		</div>
		<div class="faq">
			<details>
				<summary><?php esc_html_e( 'Are classes online or offline?', 'goonjtheme' ); ?></summary>
				<p><?php esc_html_e( 'Both. Every course is available online and at our studio — choose whatever fits your routine.', 'goonjtheme' ); ?></p>
			</details>
			<details>
				<summary><?php esc_html_e( 'I don’t have an instrument. Can I still join?', 'goonjtheme' ); ?></summary>
				<p><?php esc_html_e( 'Yes. We provide instruments to our students, so you can start learning right away and buy one later.', 'goonjtheme' ); ?> <button type="button" class="link-btn link-btn--accent" data-open-instrument><?php esc_html_e( 'Request an instrument', 'goonjtheme' ); ?></button></p>
			</details>
			<details>
				<summary><?php esc_html_e( 'What is the difference between group and individual classes?', 'goonjtheme' ); ?></summary>
				<p><?php esc_html_e( 'Group classes have a maximum of 4 students and are the most affordable way to learn. Individual (1-on-1) classes give you the mentor’s full attention and a fully personalised plan.', 'goonjtheme' ); ?></p>
			</details>
			<details>
				<summary><?php esc_html_e( 'How long is the DJ course?', 'goonjtheme' ); ?></summary>
				<p><?php esc_html_e( 'It runs in three levels: Beginner (1 month), Intermediate (2 months) and Advanced (2.5 months).', 'goonjtheme' ); ?></p>
			</details>
			<details>
				<summary><?php esc_html_e( 'I’m a complete beginner. Is that okay?', 'goonjtheme' ); ?></summary>
				<p><?php esc_html_e( 'Absolutely. Most of our students start from zero. Your mentor will begin at your level and build up step by step.', 'goonjtheme' ); ?></p>
			</details>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/cta-band' ); ?>

<?php
get_footer();
