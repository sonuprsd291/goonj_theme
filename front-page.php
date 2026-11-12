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

// Group courses by category, keeping course order.
$groups = array();
if ( $terms && ! is_wp_error( $terms ) ) {
	foreach ( $courses as $p ) {
		$t   = get_the_terms( $p->ID, 'course_category' );
		$key = $t && ! is_wp_error( $t ) ? $t[0]->name : __( 'Courses', 'goonjtheme' );
		$groups[ $key ][] = $p;
	}
	// Instruments first, DJ/production last; any new categories keep their place in between.
	$rank = array( 'instruments' => 0, 'vocals' => 1, 'theory' => 2, 'production & dj' => 9 );
	uksort(
		$groups,
		function ( $a, $b ) use ( $rank ) {
			$ra = isset( $rank[ strtolower( html_entity_decode( $a ) ) ] ) ? $rank[ strtolower( html_entity_decode( $a ) ) ] : 5;
			$rb = isset( $rank[ strtolower( html_entity_decode( $b ) ) ] ) ? $rank[ strtolower( html_entity_decode( $b ) ) ] : 5;
			return $ra - $rb;
		}
	);
} else {
	$groups[ __( 'Courses', 'goonjtheme' ) ] = $courses;
}

/**
 * First names of a course's teachers.
 */
$teachers_of = function ( $c ) {
	$names = array();
	foreach ( $c['instructors'] as $iid ) {
		$n       = get_the_title( $iid );
		$names[] = 0 === stripos( $n, 'DJ ' ) ? $n : strtok( $n, ' ' );
	}
	return implode( ' & ', $names );
};

// Fret positions (real 12-fret spacing), as % of board width after the nut.
$frets = array();
for ( $n = 1; $n <= 12; $n++ ) {
	$frets[ $n ] = round( ( 1 - pow( 2, -$n / 12 ) ) / 0.5 * 100, 2 );
}
?>

<section class="h-hero">
	<div class="container h-hero__top">
		<h1 class="h-hero__title"><?php echo esc_html( 'Guitar and music classes' . goonj_loc( ' in %s' ) ); ?></h1>
		<div class="h-hero__side">
			<p class="h-hero__lead"><?php esc_html_e( 'Learn guitar, keys, singing, production or DJing from working musicians. Small groups of four or one-on-one, at our studio or online. No instrument yet? Use ours.', 'goonjtheme' ); ?></p>
			<div class="h-hero__actions">
				<a class="btn btn--brass btn--lg" href="#courses"><?php esc_html_e( 'See courses and fees', 'goonjtheme' ); ?></a>
				<a class="btn btn--light btn--lg" href="<?php echo esc_url( goonj_wa_link( $wa_text ) ); ?>" target="_blank" rel="noopener"><?php goonj_e_icon( 'whatsapp' ); ?> <?php echo esc_html( goonj_fmt_phone( goonj_opt( 'whatsapp_1' ) ) ); ?></a>
			</div>
			<?php goonj_rating_badge( 'dark' ); ?>
		</div>
	</div>

	<div class="fretboard" data-fretboard aria-label="<?php esc_attr_e( 'Guitar strings — hover or tap to play', 'goonjtheme' ); ?>" role="img">
		<div class="fretboard__nut" aria-hidden="true"></div>
		<div class="fretboard__neck" aria-hidden="true">
			<?php foreach ( $frets as $n => $x ) : ?>
				<span class="fret" style="left:<?php echo esc_attr( $x ); ?>%"></span>
			<?php endforeach; ?>
			<?php
			foreach ( array( 3, 5, 7, 9, 12 ) as $n ) :
				$mid = ( $frets[ $n ] + ( $n > 1 ? $frets[ $n - 1 ] : 0 ) ) / 2;
				?>
				<?php if ( 12 === $n ) : ?>
					<span class="inlay inlay--a" style="left:<?php echo esc_attr( $mid ); ?>%"></span>
					<span class="inlay inlay--b" style="left:<?php echo esc_attr( $mid ); ?>%"></span>
				<?php else : ?>
					<span class="inlay" style="left:<?php echo esc_attr( $mid ); ?>%"></span>
				<?php endif; ?>
			<?php endforeach; ?>
			<svg class="strings" viewBox="0 0 1000 300" preserveAspectRatio="none" data-strings>
				<?php
				$notes = array( 'E', 'B', 'G', 'D', 'A', 'E' );
				foreach ( $notes as $i => $note ) :
					$y = 25 + $i * 50;
					?>
					<path d="M0 <?php echo (int) $y; ?> Q500 <?php echo (int) $y; ?> 1000 <?php echo (int) $y; ?>" data-y="<?php echo (int) $y; ?>" data-i="<?php echo (int) $i; ?>" style="stroke-width:<?php echo esc_attr( 1 + $i * 0.45 ); ?>"></path>
				<?php endforeach; ?>
			</svg>
		</div>
		<ol class="fretboard__notes" aria-hidden="true">
			<?php foreach ( $notes as $note ) : ?><li><?php echo esc_html( $note ); ?></li><?php endforeach; ?>
		</ol>
		<button class="fretboard__sound" type="button" data-sound aria-pressed="false">
			<?php goonj_e_icon( 'production' ); ?><span data-sound-label><?php esc_html_e( 'Turn on sound, then strum', 'goonjtheme' ); ?></span>
		</button>
	</div>
</section>

<section class="h-courses" id="courses">
	<div class="container">
		<header class="h-head">
			<h2 class="h-head__title"><?php esc_html_e( 'Courses and fees', 'goonjtheme' ); ?></h2>
			<p class="h-head__note"><?php esc_html_e( 'Every course runs at the studio and online. Group batches are capped at four students.', 'goonjtheme' ); ?></p>
		</header>

		<div class="price-list" role="table" aria-label="<?php esc_attr_e( 'Courses and fees', 'goonjtheme' ); ?>">
			<div class="price-list__head" role="row">
				<span role="columnheader"><?php esc_html_e( 'Course', 'goonjtheme' ); ?></span>
				<span role="columnheader"><?php esc_html_e( 'Taught by', 'goonjtheme' ); ?></span>
				<span role="columnheader"><?php esc_html_e( 'Group of 4', 'goonjtheme' ); ?></span>
				<span role="columnheader"><?php esc_html_e( 'One-on-one', 'goonjtheme' ); ?></span>
			</div>
			<?php foreach ( $groups as $group => $items ) : ?>
				<div class="price-list__group" role="rowgroup">
					<h3 class="price-list__cat"><?php echo esc_html( $group ); ?></h3>
					<?php foreach ( $items as $p ) : ?>
						<?php $c = goonj_course( $p->ID ); ?>
						<a class="price-list__row" role="row" href="<?php echo esc_url( get_permalink( $p ) ); ?>">
							<span class="price-list__course" role="cell">
								<span class="price-list__icon"><?php goonj_e_icon( $c['icon'] ); ?></span>
								<span>
									<strong><?php echo esc_html( get_the_title( $p ) ); ?></strong>
									<small><?php echo esc_html( $c['tagline'] ); ?></small>
								</span>
							</span>
							<span class="price-list__who" role="cell"><?php echo esc_html( $teachers_of( $c ) ); ?></span>
							<?php if ( 'class' === $c['pricing_type'] ) : ?>
								<span class="price-list__fee" role="cell" data-label="<?php esc_attr_e( 'Group', 'goonjtheme' ); ?>"><?php echo esc_html( goonj_inr( $c['group_price'] ) ); ?><small><?php echo esc_html( $c['group_unit'] ? ' a ' . str_replace( 'per ', '', $c['group_unit'] ) : '' ); ?></small></span>
								<span class="price-list__fee" role="cell" data-label="<?php esc_attr_e( 'One-on-one', 'goonjtheme' ); ?>"><?php echo esc_html( goonj_inr( $c['individual_price'] ) ); ?><small><?php echo esc_html( ' a ' . str_replace( 'per ', '', $c['individual_unit'] ) ); ?></small></span>
							<?php elseif ( 'levels' === $c['pricing_type'] && $c['levels'] ) : ?>
								<span class="price-list__fee price-list__fee--wide" role="cell"><?php /* translators: 1: price, 2: number of levels */ printf( esc_html__( 'From %1$s, %2$d levels', 'goonjtheme' ), esc_html( goonj_inr( $c['levels'][0]['price'] ) ), count( $c['levels'] ) ); ?></span>
							<?php else : ?>
								<span class="price-list__fee price-list__fee--wide" role="cell"><?php esc_html_e( 'Ask us for fees', 'goonjtheme' ); ?></span>
							<?php endif; ?>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="h-lend">
	<div class="container h-lend__inner">
		<div class="h-lend__copy">
			<h2><?php esc_html_e( 'Don’t own an instrument? Borrow ours.', 'goonjtheme' ); ?></h2>
			<p><?php esc_html_e( 'Most people put off learning because they haven’t bought a guitar or keyboard yet. Start with one of ours. Once you know what you like, your teacher will help you pick your own.', 'goonjtheme' ); ?></p>
			<button class="btn btn--ink btn--lg" type="button" data-open-instrument><?php esc_html_e( 'Ask for an instrument', 'goonjtheme' ); ?></button>
		</div>
		<ul class="h-lend__list">
			<?php foreach ( goonj_instrument_options() as $name ) : ?>
				<li><?php echo esc_html( 'DJ Course' === $name ? 'DJ controller' : $name ); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="h-teachers">
	<div class="container">
		<header class="h-head">
			<h2 class="h-head__title"><?php esc_html_e( 'Your teachers', 'goonjtheme' ); ?></h2>
			<a class="h-head__link" href="<?php echo esc_url( get_post_type_archive_link( 'instructor' ) ); ?>"><?php esc_html_e( 'Read their full profiles', 'goonjtheme' ); ?></a>
		</header>
		<div class="teachers">
			<?php foreach ( $instructors as $ins ) : ?>
				<?php $im = goonj_instructor( $ins->ID ); ?>
				<a class="teacher" href="<?php echo esc_url( get_permalink( $ins ) ); ?>">
					<span class="teacher__photo"><?php echo wp_kses_post( goonj_avatar( $ins->ID ) ); ?></span>
					<span class="teacher__name"><?php echo esc_html( get_the_title( $ins ) ); ?></span>
					<span class="teacher__role"><?php echo esc_html( $im['role'] ); ?></span>
					<?php if ( $im['experience'] ) : ?>
						<span class="teacher__years"><?php /* translators: %d: years */ printf( esc_html__( '%d years teaching', 'goonjtheme' ), (int) $im['experience'] ); ?></span>
					<?php endif; ?>
					<?php if ( $im['credentials'] ) : ?>
						<span class="teacher__cred"><?php echo esc_html( $im['credentials'][0] ); ?></span>
					<?php endif; ?>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="h-about">
	<div class="container h-about__inner">
		<div class="h-about__word" aria-hidden="true">
			<span lang="hi">गूंज</span>
			<small><?php esc_html_e( 'goonj: an echo, a sound that stays', 'goonjtheme' ); ?></small>
		</div>
		<div class="h-about__text">
			<h2><?php echo esc_html( 'A small music school' . goonj_loc( ' in %s' ) ); ?></h2>
			<p><?php echo wp_kses_post( sprintf( 'Goonj The Guitar Gurukul teaches <strong>guitar%1$s</strong>, along with <a href="%2$s">electric guitar</a>, <a href="%3$s">ukulele</a>, <a href="%4$s">keyboard</a>, <a href="%5$s">piano</a>, <a href="%6$s">classical and Western singing</a>, <a href="%7$s">music production</a>, <a href="%8$s">DJing</a> and <a href="%9$s">Western music theory</a>. Every course is available at our studio and as live online classes.', esc_html( goonj_loc() ), esc_url( home_url( '/courses/electric-guitar/' ) ), esc_url( home_url( '/courses/ukulele/' ) ), esc_url( home_url( '/courses/keyboard/' ) ), esc_url( home_url( '/courses/piano/' ) ), esc_url( home_url( '/courses/vocals/' ) ), esc_url( home_url( '/courses/music-production/' ) ), esc_url( home_url( '/courses/dj-course/' ) ), esc_url( home_url( '/courses/western-music-theory/' ) ) ) ); ?></p>
			<p><?php echo wp_kses_post( '<strong>Guitar lessons for beginners</strong> start with posture, tuning and your first chords, then move on to strumming, fingerpicking, barre chords and lead playing. Electric guitar is taught by our founder, a Rockschool London certified guitarist. Keyboard, piano and Western vocals are taught by a Gandharva Mahavidyalaya graduate who has taught more than 300 students.' ); ?></p>
			<p><?php echo wp_kses_post( 'Batches are small on purpose — never more than four students — so your teacher can watch your hands and correct you in every class. If you prefer full attention, book <strong>one-on-one music classes</strong> instead.' ); ?></p>
		</div>
	</div>
</section>

<section class="h-visit">
	<div class="container h-visit__inner">
		<div class="h-visit__info">
			<h2><?php esc_html_e( 'Visit the studio', 'goonjtheme' ); ?></h2>
			<?php if ( goonj_opt( 'address' ) ) : ?>
				<address><?php echo esc_html( goonj_opt( 'address' ) ); ?></address>
			<?php endif; ?>
			<?php if ( goonj_opt( 'hours' ) ) : ?>
				<p class="h-visit__hours"><?php echo esc_html( goonj_opt( 'hours' ) ); ?></p>
			<?php endif; ?>
			<div class="h-visit__actions">
				<a class="btn btn--ink" href="<?php echo esc_url( goonj_opt( 'maps_url' ) ); ?>" target="_blank" rel="noopener"><?php goonj_e_icon( 'directions' ); ?> <?php esc_html_e( 'Get directions', 'goonjtheme' ); ?></a>
				<a class="btn btn--ghost" href="<?php echo esc_url( goonj_tel_link( 1 ) ); ?>"><?php goonj_e_icon( 'phone' ); ?> <?php echo esc_html( goonj_fmt_phone( goonj_opt( 'phone_1' ) ) ); ?></a>
			</div>
			<?php if ( goonj_areas() ) : ?>
				<p class="h-visit__areas"><?php echo esc_html( 'Close to ' . implode( ', ', array_slice( goonj_areas(), 0, -1 ) ) . ' and ' . implode( '', array_slice( goonj_areas(), -1 ) ) . '.' ); ?></p>
			<?php endif; ?>
			<a class="h-visit__rating" href="<?php echo esc_url( goonj_opt( 'maps_url' ) ); ?>" target="_blank" rel="noopener">
				<strong><?php echo esc_html( goonj_opt( 'rating' ) ); ?></strong>
				<span><span class="stars" aria-hidden="true">★★★★★</span><?php /* translators: %d: reviews */ printf( esc_html__( '%d reviews on Google', 'goonjtheme' ), (int) goonj_opt( 'reviews' ) ); ?></span>
			</a>
		</div>
		<?php if ( goonj_opt( 'map_embed' ) ) : ?>
			<div class="h-visit__map"><iframe src="<?php echo esc_url( goonj_opt( 'map_embed' ) ); ?>" title="<?php esc_attr_e( 'Map to the Goonj studio', 'goonjtheme' ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
		<?php endif; ?>
	</div>
</section>

<section class="h-faq">
	<div class="container h-faq__inner">
		<h2 class="h-head__title"><?php esc_html_e( 'Questions people ask before joining', 'goonjtheme' ); ?></h2>
		<?php goonj_render_faqs( goonj_home_faqs() ); ?>
	</div>
</section>

<?php
$latest = get_posts( array( 'numberposts' => 3 ) );
if ( $latest ) :
	?>
	<section class="h-blog">
		<div class="container">
			<header class="h-head">
				<h2 class="h-head__title"><?php esc_html_e( 'From the blog', 'goonjtheme' ); ?></h2>
				<?php if ( get_option( 'page_for_posts' ) ) : ?>
					<a class="h-head__link" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'All articles', 'goonjtheme' ); ?></a>
				<?php endif; ?>
			</header>
			<ul class="post-rows">
				<?php foreach ( $latest as $lp ) : ?>
					<li>
						<a href="<?php echo esc_url( get_permalink( $lp ) ); ?>">
							<span class="post-rows__title"><?php echo esc_html( get_the_title( $lp ) ); ?></span>
							<span class="post-rows__excerpt"><?php echo esc_html( get_the_excerpt( $lp ) ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
<?php endif; ?>

<section class="h-cta">
	<div class="container h-cta__inner">
		<h2><?php esc_html_e( 'Come for a class', 'goonjtheme' ); ?></h2>
		<p><?php esc_html_e( 'Call or WhatsApp and tell us what you want to learn. We’ll suggest a batch and a time that works for you.', 'goonjtheme' ); ?></p>
		<div class="h-cta__phones">
			<?php foreach ( array( 1, 2 ) as $n ) : ?>
				<?php if ( goonj_opt( 'phone_' . $n ) ) : ?>
					<a href="<?php echo esc_url( goonj_tel_link( $n ) ); ?>"><?php echo esc_html( goonj_fmt_phone( goonj_opt( 'phone_' . $n ) ) ); ?></a>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
		<div class="h-hero__actions">
			<a class="btn btn--brass btn--lg" href="<?php echo esc_url( goonj_wa_link( $wa_text ) ); ?>" target="_blank" rel="noopener"><?php goonj_e_icon( 'whatsapp' ); ?> <?php esc_html_e( 'Message on WhatsApp', 'goonjtheme' ); ?></a>
			<a class="btn btn--light btn--lg" href="<?php echo esc_url( goonj_page_url( 'contact' ) ); ?>#enquiry"><?php esc_html_e( 'Send an enquiry', 'goonjtheme' ); ?></a>
		</div>
	</div>
</section>

<?php
get_footer();
