<?php
/**
 * Home page.
 *
 * @package goonjtheme
 */

get_header();

$courses     = goonj_all_courses();
$instructors = get_posts( array( 'post_type' => 'instructor', 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
$terms       = get_terms( array( 'taxonomy' => 'course_category', 'hide_empty' => true ) );
$wa_text     = 'Hi Goonj! I want to know more about your music classes.';

// Category order for the tabs: instruments first, DJ/production last.
$rank = array( 'instruments' => 0, 'vocals' => 1, 'theory' => 2, 'production-dj' => 9 );
if ( $terms && ! is_wp_error( $terms ) ) {
	usort(
		$terms,
		function ( $a, $b ) use ( $rank ) {
			$ra = isset( $rank[ $a->slug ] ) ? $rank[ $a->slug ] : 5;
			$rb = isset( $rank[ $b->slug ] ) ? $rank[ $b->slug ] : 5;
			return $ra - $rb;
		}
	);
} else {
	$terms = array();
}

// Real 12-fret spacing, as % of the neck after the nut.
$frets = array();
for ( $n = 1; $n <= 12; $n++ ) {
	$frets[ $n ] = round( ( 1 - pow( 2, -$n / 12 ) ) / 0.5 * 100, 2 );
}
$notes = array( 'E', 'B', 'G', 'D', 'A', 'E' );
?>

<section class="hm-hero">
	<div class="container">
		<div class="hm-hero__grid">
		<div class="hm-hero__copy">
			<a class="hm-pill" href="<?php echo esc_url( goonj_opt( 'maps_url' ) ); ?>" target="_blank" rel="noopener">
				<span class="hm-pill__stars" aria-hidden="true">★★★★★</span>
				<span><?php /* translators: 1: rating, 2: count */ printf( esc_html__( '%1$s on Google, %2$d reviews', 'goonjtheme' ), esc_html( goonj_opt( 'rating' ) ), (int) goonj_opt( 'reviews' ) ); ?></span>
			</a>
			<h1 class="hm-hero__title"><?php echo esc_html( 'Guitar and music classes' . goonj_loc( ' in %s' ) ); ?></h1>
			<p class="hm-hero__lead"><?php esc_html_e( 'Learn guitar, keys, singing, production or DJing from working musicians. Small groups of four or one-on-one, at our studio or online.', 'goonjtheme' ); ?></p>
			<div class="hm-hero__actions">
				<a class="btn btn--primary btn--lg" href="#book"><?php esc_html_e( 'Book your first class', 'goonjtheme' ); ?></a>
				<a class="btn btn--glass btn--lg" href="<?php echo esc_url( goonj_wa_link( $wa_text ) ); ?>" target="_blank" rel="noopener"><?php goonj_e_icon( 'whatsapp' ); ?> <?php esc_html_e( 'WhatsApp us', 'goonjtheme' ); ?></a>
			</div>
		</div>

		<div class="hm-shots">
			<div class="hm-shots__main"><?php goonj_photo( 'hero_1', 'large', '', true ); ?></div>
			<div class="hm-shots__small"><?php goonj_photo( 'hero_2', 'medium_large' ); ?></div>
			<span class="hm-shots__tag"><span class="hm-sound__dot is-live" aria-hidden="true"></span><?php echo esc_html( 'Studio' . goonj_loc( ' in %s' ) ); ?></span>
		</div>
		</div>

		<figure class="hm-guitar">
			<figcaption class="hm-guitar__bar">
				<span class="hm-guitar__hint"><?php esc_html_e( 'Go on, strum it. Hover or tap the strings.', 'goonjtheme' ); ?></span>
				<span class="hm-guitar__hint hm-guitar__hint--touch"><?php esc_html_e( 'Tap a string to play it.', 'goonjtheme' ); ?></span>
				<button class="hm-sound" type="button" data-sound aria-pressed="false">
					<span class="hm-eq" aria-hidden="true"><i></i><i></i><i></i></span><span data-sound-label><?php esc_html_e( 'Sound off', 'goonjtheme' ); ?></span>
				</button>
			</figcaption>
			<div class="fretboard" data-fretboard role="img" aria-label="<?php esc_attr_e( 'A playable guitar neck', 'goonjtheme' ); ?>">
				<ol class="fretboard__notes" aria-hidden="true">
					<?php foreach ( $notes as $note ) : ?><li><?php echo esc_html( $note ); ?></li><?php endforeach; ?>
				</ol>
				<div class="fretboard__nut" aria-hidden="true"></div>
				<div class="fretboard__neck" aria-hidden="true">
					<?php foreach ( $frets as $n => $x ) : ?>
						<span class="fret" style="left:<?php echo esc_attr( $x ); ?>%"></span>
					<?php endforeach; ?>
					<?php
					foreach ( array( 3, 5, 7, 9, 12 ) as $n ) :
						$mid = ( $frets[ $n ] + $frets[ $n - 1 ] ) / 2;
						if ( 12 === $n ) :
							?>
							<span class="inlay inlay--a" style="left:<?php echo esc_attr( $mid ); ?>%"></span>
							<span class="inlay inlay--b" style="left:<?php echo esc_attr( $mid ); ?>%"></span>
						<?php else : ?>
							<span class="inlay" style="left:<?php echo esc_attr( $mid ); ?>%"></span>
							<?php
						endif;
					endforeach;
					?>
					<svg class="strings" viewBox="0 0 1000 300" preserveAspectRatio="none" data-strings>
						<?php foreach ( $notes as $i => $note ) : ?>
							<?php $y = 25 + $i * 50; ?>
							<path class="<?php echo $i > 2 ? 'wound' : 'plain'; ?>" d="M0 <?php echo (int) $y; ?> Q500 <?php echo (int) $y; ?> 1000 <?php echo (int) $y; ?>" data-y="<?php echo (int) $y; ?>" style="stroke-width:<?php echo esc_attr( 1 + $i * 0.5 ); ?>"></path>
						<?php endforeach; ?>
					</svg>
				</div>
			</div>
		</figure>

		<ul class="hm-facts">
			<li><strong><?php echo esc_html( count( $courses ) ); ?></strong><span><?php esc_html_e( 'courses', 'goonjtheme' ); ?></span></li>
			<li><strong><?php echo esc_html( count( $instructors ) ); ?></strong><span><?php esc_html_e( 'teachers', 'goonjtheme' ); ?></span></li>
			<li><strong>4</strong><span><?php esc_html_e( 'students per batch, max', 'goonjtheme' ); ?></span></li>
			<li><strong><?php echo esc_html( goonj_opt( 'rating' ) ); ?></strong><span><?php esc_html_e( 'Google rating', 'goonjtheme' ); ?></span></li>
		</ul>
	</div>
</section>

<section class="hm-sec" id="courses">
	<div class="container">
		<div class="hm-head">
			<h2><?php esc_html_e( 'Courses and fees', 'goonjtheme' ); ?></h2>
			<p><?php esc_html_e( 'Every course runs at the studio and online.', 'goonjtheme' ); ?></p>
		</div>

		<?php if ( $terms ) : ?>
			<div class="hm-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Filter courses', 'goonjtheme' ); ?>" data-tabs>
				<button type="button" role="tab" aria-selected="true" data-tab="all"><?php esc_html_e( 'All', 'goonjtheme' ); ?></button>
				<?php foreach ( $terms as $t ) : ?>
					<button type="button" role="tab" aria-selected="false" data-tab="<?php echo esc_attr( $t->slug ); ?>"><?php echo esc_html( html_entity_decode( $t->name ) ); ?></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="hm-courses" data-tab-panel>
			<?php foreach ( $courses as $p ) : ?>
				<?php
				$c     = goonj_course( $p->ID );
				$cts   = get_the_terms( $p->ID, 'course_category' );
				$slugs = $cts && ! is_wp_error( $cts ) ? implode( ' ', wp_list_pluck( $cts, 'slug' ) ) : '';
				$names = array();
				foreach ( $c['instructors'] as $iid ) {
					$n       = get_the_title( $iid );
					$names[] = 0 === stripos( $n, 'DJ ' ) ? $n : strtok( $n, ' ' );
				}
				?>
				<a class="hm-course" href="<?php echo esc_url( get_permalink( $p ) ); ?>" data-cats="<?php echo esc_attr( $slugs ); ?>">
					<span class="hm-course__icon"><?php goonj_e_icon( $c['icon'] ); ?></span>
					<span class="hm-course__name"><?php echo esc_html( get_the_title( $p ) ); ?></span>
					<span class="hm-course__line"><?php echo esc_html( $c['tagline'] ); ?></span>
					<?php if ( $names ) : ?>
						<span class="hm-course__who"><?php echo esc_html( sprintf( 'with %s', implode( ' & ', $names ) ) ); ?></span>
					<?php endif; ?>
					<span class="hm-course__fees">
						<?php if ( 'class' === $c['pricing_type'] ) : ?>
							<span><strong><?php echo esc_html( goonj_inr( $c['group_price'] ) ); ?></strong> <?php echo esc_html( $c['group_unit'] ? '/ ' . str_replace( 'per ', '', $c['group_unit'] ) : '' ); ?> <em><?php esc_html_e( 'group', 'goonjtheme' ); ?></em></span>
							<span><strong><?php echo esc_html( goonj_inr( $c['individual_price'] ) ); ?></strong> <?php echo esc_html( '/ ' . str_replace( 'per ', '', $c['individual_unit'] ) ); ?> <em><?php esc_html_e( '1-on-1', 'goonjtheme' ); ?></em></span>
						<?php elseif ( 'levels' === $c['pricing_type'] && $c['levels'] ) : ?>
							<span><em><?php esc_html_e( 'from', 'goonjtheme' ); ?></em> <strong><?php echo esc_html( goonj_inr( $c['levels'][0]['price'] ) ); ?></strong> <em><?php /* translators: %d: levels */ printf( esc_html__( '%d levels', 'goonjtheme' ), count( $c['levels'] ) ); ?></em></span>
						<?php else : ?>
							<span><em><?php esc_html_e( 'Fees on request', 'goonjtheme' ); ?></em></span>
						<?php endif; ?>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
		<p class="hm-courses__help"><?php esc_html_e( 'Not sure which course is right for you?', 'goonjtheme' ); ?> <a href="#book"><?php esc_html_e( 'Tell us your goal and we’ll suggest one', 'goonjtheme' ); ?></a></p>
	</div>
</section>

<section class="hm-sec hm-book" id="book">
	<div class="container hm-book__inner">
		<div class="hm-book__copy">
			<h2><?php esc_html_e( 'Book your first class', 'goonjtheme' ); ?></h2>
			<p class="hm-book__lead"><?php esc_html_e( 'Takes 30 seconds. Leave your number and we’ll call you to fix a batch and time that suits you.', 'goonjtheme' ); ?></p>
		</div>
		<div class="hm-book__form">
			<?php get_template_part( 'template-parts/quick-form', null, array( 'anchor' => 'book' ) ); ?>
		</div>
		<div class="hm-book__why">
			<?php get_template_part( 'template-parts/why-enquire', null, array( 'variant' => 'dark' ) ); ?>
		</div>
	</div>
</section>

<section class="hm-sec hm-sec--soft">
	<div class="container">
		<div class="hm-head">
			<h2><?php esc_html_e( 'How classes work', 'goonjtheme' ); ?></h2>
		</div>
		<div class="hm-bento">
			<div class="hm-card hm-card--lend">
				<span class="hm-card__icon"><?php goonj_e_icon( 'guitar' ); ?></span>
				<h3><?php esc_html_e( 'Need an instrument? We’ll help you choose.', 'goonjtheme' ); ?></h3>
				<p><?php esc_html_e( 'Tell us your level, style and budget. We’ll suggest the right guitar, keyboard or DJ controller and help you buy it, so you buy once and buy right.', 'goonjtheme' ); ?></p>
				<ul class="hm-tags">
					<?php foreach ( goonj_instrument_options() as $name ) : ?>
						<li><?php echo esc_html( 'DJ Course' === $name ? 'DJ controller' : $name ); ?></li>
					<?php endforeach; ?>
				</ul>
				<button class="btn btn--primary" type="button" data-open-instrument><?php esc_html_e( 'Get instrument advice', 'goonjtheme' ); ?></button>
			</div>
			<div class="hm-card">
				<span class="hm-card__icon"><?php goonj_e_icon( 'users' ); ?></span>
				<h3><?php esc_html_e( 'Group or one-on-one', 'goonjtheme' ); ?></h3>
				<p><?php esc_html_e( 'Groups are capped at four, so your teacher still corrects your hands every class. Prefer full attention? Go one-on-one.', 'goonjtheme' ); ?></p>
				<div class="hm-compare">
					<div><small><?php esc_html_e( 'Group', 'goonjtheme' ); ?></small><strong>₹2,500–3,000</strong><span><?php esc_html_e( 'per month', 'goonjtheme' ); ?></span></div>
					<div><small><?php esc_html_e( 'One-on-one', 'goonjtheme' ); ?></small><strong>₹650–750</strong><span><?php esc_html_e( 'per class', 'goonjtheme' ); ?></span></div>
				</div>
			</div>
			<div class="hm-card">
				<span class="hm-card__icon"><?php goonj_e_icon( 'globe' ); ?></span>
				<h3><?php esc_html_e( 'Studio or online', 'goonjtheme' ); ?></h3>
				<p><?php echo esc_html( 'Come to the studio' . goonj_loc( ' in %s' ) . ', or join live from home. Same teachers, same plan, and you can switch any time.' ); ?></p>
			</div>
		</div>
	</div>
</section>

<section class="hm-sec hm-sec--gallery">
	<div class="container">
		<div class="hm-head">
			<h2><?php esc_html_e( 'Inside the studio', 'goonjtheme' ); ?></h2>
			<p><?php echo esc_html( 'Classes at our studio' . goonj_loc( ' in %s' ) . '.' ); ?></p>
		</div>
		<div class="hm-gallery">
			<?php $slots = goonj_photo_slots(); ?>
			<figure class="hm-gallery__item hm-gallery__item--1">
				<?php goonj_photo( 'studio_1', 'large' ); ?>
				<figcaption><?php echo esc_html( $slots['studio_1'][2] ); ?></figcaption>
			</figure>
			<figure class="hm-gallery__item hm-gallery__item--2">
				<?php goonj_photo( 'studio_2', 'medium_large' ); ?>
				<figcaption><?php echo esc_html( $slots['studio_2'][2] ); ?></figcaption>
			</figure>
			<?php if ( goonj_has_photo( 'studio_3', false ) ) : ?>
				<figure class="hm-gallery__item hm-gallery__item--3">
					<?php goonj_photo( 'studio_3', 'medium_large' ); ?>
					<figcaption><?php echo esc_html( $slots['studio_3'][2] ); ?></figcaption>
				</figure>
			<?php else : ?>
				<figure class="hm-gallery__item hm-gallery__item--3 hm-gallery__brand">
					<?php goonj_logo_img( 'light', 'full', 'hm-gallery__logo' ); ?>
				</figure>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php
$videos = goonj_videos();
if ( $videos ) :
	$types = array_unique( wp_list_pluck( $videos, 'type' ) );
	?>
	<section class="hm-sec hm-videos" id="videos">
		<div class="container">
			<div class="hm-head">
				<div>
					<h2><?php esc_html_e( 'Watch a class', 'goonjtheme' ); ?></h2>
					<p><?php esc_html_e( 'Real lessons with our students, and our teachers playing.', 'goonjtheme' ); ?></p>
				</div>
				<?php if ( goonj_opt( 'youtube' ) ) : ?>
					<a class="hm-link hm-link--yt" href="<?php echo esc_url( goonj_opt( 'youtube' ) ); ?>" target="_blank" rel="noopener"><?php goonj_e_icon( 'youtube' ); ?> <?php esc_html_e( 'Our YouTube channel', 'goonjtheme' ); ?></a>
				<?php endif; ?>
			</div>
			<?php if ( count( $types ) > 1 ) : ?>
				<div class="hm-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Filter videos', 'goonjtheme' ); ?>" data-vtabs>
					<button type="button" role="tab" aria-selected="true" data-vtab="all"><?php esc_html_e( 'All', 'goonjtheme' ); ?></button>
					<button type="button" role="tab" aria-selected="false" data-vtab="student"><?php esc_html_e( 'Student sessions', 'goonjtheme' ); ?></button>
					<button type="button" role="tab" aria-selected="false" data-vtab="tutor"><?php esc_html_e( 'Teachers', 'goonjtheme' ); ?></button>
				</div>
			<?php endif; ?>
			<div data-vpanel>
				<?php
				$wide   = array_values( array_filter( $videos, function ( $v ) { return ! $v['short']; } ) );
				$shorts = array_values( array_filter( $videos, function ( $v ) { return $v['short']; } ) );
				?>
				<?php if ( $wide ) : ?>
					<div class="vids<?php echo count( $wide ) >= 3 ? ' vids--feature' : ''; ?>">
						<?php foreach ( $wide as $n => $v ) : ?>
							<?php goonj_video_tile( $v, 0 === $n && count( $wide ) >= 3 ? 'vid--feature' : '' ); ?>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
				<?php if ( $shorts ) : ?>
					<div class="vids vids--shorts">
						<?php foreach ( $shorts as $v ) : ?>
							<?php goonj_video_tile( $v ); ?>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<section class="hm-sec">
	<div class="container">
		<div class="hm-head">
			<h2><?php esc_html_e( 'Your teachers', 'goonjtheme' ); ?></h2>
			<a class="hm-link" href="<?php echo esc_url( get_post_type_archive_link( 'instructor' ) ); ?>"><?php esc_html_e( 'Full profiles', 'goonjtheme' ); ?></a>
		</div>
		<div class="hm-teachers">
			<?php foreach ( $instructors as $ins ) : ?>
				<?php $im = goonj_instructor( $ins->ID ); ?>
				<a class="hm-teacher" href="<?php echo esc_url( get_permalink( $ins ) ); ?>">
					<span class="hm-teacher__photo"><?php echo wp_kses_post( goonj_avatar( $ins->ID ) ); ?></span>
					<span class="hm-teacher__body">
						<span class="hm-teacher__name"><?php echo esc_html( get_the_title( $ins ) ); ?></span>
						<span class="hm-teacher__role"><?php echo esc_html( $im['role'] ); ?></span>
						<span class="hm-teacher__meta">
							<?php if ( $im['experience'] ) : ?>
								<span><?php /* translators: %d: years */ printf( esc_html__( '%d yrs teaching', 'goonjtheme' ), (int) $im['experience'] ); ?></span>
							<?php endif; ?>
							<?php if ( $im['credentials'] ) : ?>
								<span><?php echo esc_html( $im['credentials'][0] ); ?></span>
							<?php endif; ?>
						</span>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php $reviews = goonj_reviews(); ?>
<?php if ( $reviews ) : ?>
	<section class="hm-sec hm-sec--soft">
		<div class="container">
			<div class="hm-head">
				<h2><?php esc_html_e( 'What students say', 'goonjtheme' ); ?></h2>
				<a class="hm-link" href="<?php echo esc_url( goonj_opt( 'maps_url' ) ); ?>" target="_blank" rel="noopener"><?php /* translators: %d: count */ printf( esc_html__( 'All %d Google reviews', 'goonjtheme' ), (int) goonj_opt( 'reviews' ) ); ?></a>
			</div>
			<div class="hm-reviews">
				<?php foreach ( $reviews as $r ) : ?>
					<figure class="hm-review">
						<span class="hm-pill__stars" aria-hidden="true">★★★★★</span>
						<blockquote><?php echo esc_html( $r['text'] ); ?></blockquote>
						<figcaption><strong><?php echo esc_html( $r['name'] ); ?></strong><?php echo $r['course'] ? '<span>' . esc_html( $r['course'] ) . '</span>' : ''; ?><em><?php esc_html_e( 'Google review', 'goonjtheme' ); ?></em></figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<section class="hm-sec hm-sec--soft">
	<div class="container hm-about">
		<div class="hm-about__word<?php echo goonj_has_photo( 'about' ) ? ' has-photo' : ''; ?>" aria-hidden="true">
			<?php if ( goonj_has_photo( 'about' ) ) : ?>
				<?php goonj_photo( 'about', 'large', 'hm-about__bg' ); ?>
			<?php endif; ?>
			<span lang="hi">गूंज</span>
			<small><?php esc_html_e( 'goonj: an echo, a sound that stays', 'goonjtheme' ); ?></small>
		</div>
		<div class="hm-about__text">
			<h2><?php echo esc_html( 'A small music school' . goonj_loc( ' in %s' ) ); ?></h2>
			<p><?php echo wp_kses_post( sprintf( 'Goonj The Guitar Gurukul teaches <strong>guitar%1$s</strong>, along with <a href="%2$s">electric guitar</a>, <a href="%3$s">ukulele</a>, <a href="%4$s">keyboard</a>, <a href="%5$s">piano</a>, <a href="%6$s">classical and Western singing</a>, <a href="%7$s">music production</a>, <a href="%8$s">DJing</a> and <a href="%9$s">Western music theory</a>. Every course is available at our studio and as live online classes.', esc_html( goonj_loc() ), esc_url( home_url( '/courses/electric-guitar/' ) ), esc_url( home_url( '/courses/ukulele/' ) ), esc_url( home_url( '/courses/keyboard/' ) ), esc_url( home_url( '/courses/piano/' ) ), esc_url( home_url( '/courses/vocals/' ) ), esc_url( home_url( '/courses/music-production/' ) ), esc_url( home_url( '/courses/dj-course/' ) ), esc_url( home_url( '/courses/western-music-theory/' ) ) ) ); ?></p>
			<p><?php echo wp_kses_post( '<strong>Guitar lessons for beginners</strong> start with posture, tuning and your first chords, then move on to strumming, fingerpicking, barre chords and lead playing. Electric guitar is taught by our founder, a Rockschool London certified guitarist. Keyboard, piano and Western vocals are taught by a Gandharva Mahavidyalaya graduate who has taught more than 300 students.' ); ?></p>
		</div>
	</div>
</section>

<section class="hm-sec">
	<div class="container hm-visit">
		<div class="hm-card hm-visit__info">
			<h2><?php esc_html_e( 'Visit the studio', 'goonjtheme' ); ?></h2>
			<?php if ( goonj_opt( 'address' ) ) : ?>
				<address><?php echo esc_html( goonj_opt( 'address' ) ); ?></address>
			<?php endif; ?>
			<?php if ( goonj_opt( 'hours' ) ) : ?>
				<p class="hm-visit__hours"><?php echo esc_html( goonj_opt( 'hours' ) ); ?></p>
			<?php endif; ?>
			<div class="hm-visit__actions">
				<a class="btn btn--dark" href="<?php echo esc_url( goonj_opt( 'maps_url' ) ); ?>" target="_blank" rel="noopener"><?php goonj_e_icon( 'directions' ); ?> <?php esc_html_e( 'Get directions', 'goonjtheme' ); ?></a>
				<a class="btn btn--ghost" href="<?php echo esc_url( goonj_tel_link( 1 ) ); ?>"><?php goonj_e_icon( 'phone' ); ?> <?php esc_html_e( 'Call', 'goonjtheme' ); ?></a>
			</div>
			<a class="hm-score" href="<?php echo esc_url( goonj_opt( 'maps_url' ) ); ?>" target="_blank" rel="noopener">
				<strong><?php echo esc_html( goonj_opt( 'rating' ) ); ?></strong>
				<span><span class="hm-pill__stars" aria-hidden="true">★★★★★</span><?php /* translators: %d: reviews */ printf( esc_html__( '%d reviews on Google', 'goonjtheme' ), (int) goonj_opt( 'reviews' ) ); ?></span>
			</a>
		</div>
		<?php if ( goonj_opt( 'map_embed' ) ) : ?>
			<div class="hm-visit__map"><?php goonj_map(); ?></div>
		<?php endif; ?>
	</div>
</section>

<section class="hm-sec hm-sec--soft">
	<div class="container hm-faq">
		<div class="hm-head hm-head--stack">
			<h2><?php esc_html_e( 'Questions before you join', 'goonjtheme' ); ?></h2>
			<p><?php esc_html_e( 'Anything else? Ask us on WhatsApp.', 'goonjtheme' ); ?></p>
		</div>
		<?php goonj_render_faqs( goonj_home_faqs() ); ?>
	</div>
</section>

<?php
$latest = get_posts( array( 'numberposts' => 3 ) );
if ( $latest ) :
	?>
	<section class="hm-sec">
		<div class="container">
			<div class="hm-head">
				<h2><?php esc_html_e( 'From the blog', 'goonjtheme' ); ?></h2>
				<?php if ( get_option( 'page_for_posts' ) ) : ?>
					<a class="hm-link" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'All articles', 'goonjtheme' ); ?></a>
				<?php endif; ?>
			</div>
			<div class="hm-posts">
				<?php foreach ( $latest as $lp ) : ?>
					<a class="hm-post" href="<?php echo esc_url( get_permalink( $lp ) ); ?>">
						<span class="hm-post__img">
							<?php if ( has_post_thumbnail( $lp ) ) : ?>
								<?php echo get_the_post_thumbnail( $lp, 'goonj-card', array( 'class' => 'photo', 'loading' => 'lazy' ) ); ?>
							<?php else : ?>
								<?php goonj_stock( goonj_post_photo( $lp->ID ), '', '', false, '(max-width: 720px) 92vw, 360px' ); ?>
							<?php endif; ?>
						</span>
						<span class="hm-post__title"><?php echo esc_html( get_the_title( $lp ) ); ?></span>
						<span class="hm-post__excerpt"><?php echo esc_html( get_the_excerpt( $lp ) ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<section class="hm-sec hm-sec--tight">
	<div class="container">
		<div class="hm-cta">
			<div>
				<h2><?php esc_html_e( 'Come for a class', 'goonjtheme' ); ?></h2>
				<p><?php esc_html_e( 'Tell us what you want to learn. We’ll suggest a batch and a time that works for you.', 'goonjtheme' ); ?></p>
			</div>
			<div class="hm-cta__side">
				<div class="hm-cta__phones">
					<?php foreach ( array( 1, 2 ) as $n ) : ?>
						<?php if ( goonj_opt( 'phone_' . $n ) ) : ?>
							<a href="<?php echo esc_url( goonj_tel_link( $n ) ); ?>"><?php echo esc_html( goonj_fmt_phone( goonj_opt( 'phone_' . $n ) ) ); ?></a>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
				<div class="hm-hero__actions">
					<a class="btn btn--primary btn--lg" href="#book"><?php esc_html_e( 'Book your first class', 'goonjtheme' ); ?></a>
					<a class="btn btn--glass btn--lg" href="<?php echo esc_url( goonj_wa_link( $wa_text ) ); ?>" target="_blank" rel="noopener"><?php goonj_e_icon( 'whatsapp' ); ?> <?php esc_html_e( 'WhatsApp us', 'goonjtheme' ); ?></a>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
