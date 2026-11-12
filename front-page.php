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
			<h1 class="hero__title"><?php echo wp_kses( sprintf( 'Guitar &amp; music classes%s that <em>resonate</em>.', esc_html( goonj_loc() ) ), array( 'em' => array() ) ); ?></h1>
			<p class="hero__lead"><?php esc_html_e( 'Guitar, keys, vocals, production and DJing — taught by certified, working musicians. Join a small group or go 1-on-1, at our studio or from home.', 'goonjtheme' ); ?></p>
			<div class="hero__actions">
				<a class="btn btn--primary btn--lg" href="<?php echo esc_url( get_post_type_archive_link( 'course' ) ); ?>"><?php esc_html_e( 'Explore courses', 'goonjtheme' ); ?> <?php goonj_e_icon( 'arrow' ); ?></a>
				<a class="btn btn--light btn--lg" href="<?php echo esc_url( goonj_wa_link( 'Hi Goonj! I want to know more about your music classes.' ) ); ?>" target="_blank" rel="noopener"><?php goonj_e_icon( 'whatsapp' ); ?> <?php esc_html_e( 'Chat on WhatsApp', 'goonjtheme' ); ?></a>
			</div>
			<div class="hero__rating"><?php goonj_rating_badge( 'dark' ); ?></div>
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

<!-- SEO intro -->
<section class="section">
	<div class="container seo-intro">
		<div class="seo-intro__head">
			<p class="eyebrow"><?php esc_html_e( 'Goonj The Guitar Gurukul', 'goonjtheme' ); ?></p>
			<h2 class="section__title"><?php echo esc_html( sprintf( 'A music school%s for every kind of learner', goonj_loc( ' in %s' ) ) ); ?></h2>
		</div>
		<div class="seo-intro__body prose">
			<p><?php echo wp_kses_post( sprintf( 'Goonj The Guitar Gurukul offers <strong>guitar classes%1$s</strong> along with <a href="%2$s">electric guitar</a>, <a href="%3$s">ukulele</a>, <a href="%4$s">keyboard</a>, <a href="%5$s">piano</a>, <a href="%6$s">singing</a>, <a href="%7$s">music production</a>, <a href="%8$s">DJ training</a> and <a href="%9$s">music theory</a>. Every course is available as <strong>offline classes at our studio</strong> and as <strong>live online music classes</strong>, so you can learn from anywhere.', esc_html( goonj_loc() ), esc_url( home_url( '/courses/electric-guitar/' ) ), esc_url( home_url( '/courses/ukulele/' ) ), esc_url( home_url( '/courses/keyboard/' ) ), esc_url( home_url( '/courses/piano/' ) ), esc_url( home_url( '/courses/vocals/' ) ), esc_url( home_url( '/courses/music-production/' ) ), esc_url( home_url( '/courses/dj-course/' ) ), esc_url( home_url( '/courses/western-music-theory/' ) ) ) ); ?></p>
			<p><?php echo wp_kses_post( '<strong>Guitar lessons for beginners</strong> start with posture, tuning and your first chords, and progress to strumming, fingerpicking, barre chords and lead guitar. Our <strong>electric guitar classes</strong> are led by a Rockschool London certified guitarist, and our <strong>keyboard, piano and Western vocal classes</strong> by a Gandharva Mahavidyalaya graduate who has taught 300+ students.' ); ?></p>
			<p><?php echo wp_kses_post( 'Prefer singing? Choose <strong>classical or Western vocal classes</strong> to build pitch, breath control and range. Want to create music? Our <strong>music production course</strong> teaches DAW, recording, arrangement and mixing, and our <strong>DJ course</strong> runs in Beginner, Intermediate and Advanced levels with a DJ who has managed celebrity events.' ); ?></p>
			<p><?php echo wp_kses_post( 'Learn in a <strong>small group of up to 4 students</strong> from ₹2,500 per month, or take <strong>1-on-1 music classes</strong> from ₹650 per class. And if you don’t own an instrument yet, <strong>we provide one</strong>.' ); ?></p>
		</div>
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

<!-- Reviews + location -->
<section class="section">
	<div class="container visit">
		<div class="visit__rating reveal">
			<p class="eyebrow"><?php esc_html_e( 'Loved by students', 'goonjtheme' ); ?></p>
			<div class="visit__score">
				<strong><?php echo esc_html( goonj_opt( 'rating' ) ); ?></strong>
				<div>
					<span class="visit__stars" aria-hidden="true">★★★★★</span>
					<span><?php /* translators: %d: reviews */ printf( esc_html__( 'from %d reviews on Google', 'goonjtheme' ), (int) goonj_opt( 'reviews' ) ); ?></span>
				</div>
			</div>
			<p><?php esc_html_e( 'Rated 5 stars by students and parents on Google. Read their reviews — or share your own experience.', 'goonjtheme' ); ?></p>
			<div class="form__actions">
				<a class="btn btn--primary" href="<?php echo esc_url( goonj_opt( 'maps_url' ) ); ?>" target="_blank" rel="noopener"><?php goonj_e_icon( 'star' ); ?> <?php esc_html_e( 'Read Google reviews', 'goonjtheme' ); ?></a>
			</div>
		</div>
		<div class="visit__place reveal">
			<?php if ( goonj_opt( 'map_embed' ) ) : ?>
				<div class="visit__map"><iframe src="<?php echo esc_url( goonj_opt( 'map_embed' ) ); ?>" title="<?php esc_attr_e( 'Goonj studio location', 'goonjtheme' ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
			<?php endif; ?>
			<div class="visit__info">
				<h2 class="h3"><?php echo esc_html( 'Visit our studio' . goonj_loc( ' in %s' ) ); ?></h2>
				<?php if ( goonj_opt( 'address' ) ) : ?>
					<p class="visit__addr"><?php goonj_e_icon( 'pin' ); ?><span><?php echo esc_html( goonj_opt( 'address' ) ); ?></span></p>
				<?php endif; ?>
				<?php if ( goonj_opt( 'hours' ) ) : ?>
					<p class="visit__addr"><?php goonj_e_icon( 'clock' ); ?><span><?php echo esc_html( goonj_opt( 'hours' ) ); ?></span></p>
				<?php endif; ?>
				<?php if ( goonj_areas() ) : ?>
					<p class="visit__areas-label"><?php esc_html_e( 'Easy to reach from', 'goonjtheme' ); ?></p>
					<ul class="chips chips--sm"><?php foreach ( goonj_areas() as $a ) : ?><li><?php echo esc_html( $a ); ?></li><?php endforeach; ?></ul>
				<?php endif; ?>
				<a class="btn btn--ghost" href="<?php echo esc_url( goonj_opt( 'maps_url' ) ); ?>" target="_blank" rel="noopener"><?php goonj_e_icon( 'directions' ); ?> <?php esc_html_e( 'Get directions', 'goonjtheme' ); ?></a>
			</div>
		</div>
	</div>
</section>

<!-- FAQ -->
<section class="section">
	<div class="container container--narrow">
		<div class="section__head section__head--center">
			<p class="eyebrow"><?php esc_html_e( 'FAQ', 'goonjtheme' ); ?></p>
			<h2 class="section__title"><?php esc_html_e( 'Music classes — frequently asked questions', 'goonjtheme' ); ?></h2>
		</div>
		<?php goonj_render_faqs( goonj_home_faqs() ); ?>
	</div>
</section>

<?php
$latest = get_posts( array( 'numberposts' => 3 ) );
if ( $latest ) :
	?>
	<section class="section section--tint">
		<div class="container">
			<div class="section__head">
				<div>
					<p class="eyebrow"><?php esc_html_e( 'From the blog', 'goonjtheme' ); ?></p>
					<h2 class="section__title"><?php esc_html_e( 'Tips for learning music', 'goonjtheme' ); ?></h2>
				</div>
				<?php if ( get_option( 'page_for_posts' ) ) : ?>
					<a class="btn btn--ghost" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'All articles', 'goonjtheme' ); ?> <?php goonj_e_icon( 'arrow' ); ?></a>
				<?php endif; ?>
			</div>
			<div class="post-grid">
				<?php
				foreach ( $latest as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride
					setup_postdata( $post );
					get_template_part( 'template-parts/post-card' );
				endforeach;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php get_template_part( 'template-parts/cta-band' ); ?>

<?php
get_footer();
