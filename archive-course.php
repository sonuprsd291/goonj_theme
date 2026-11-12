<?php
/**
 * Courses archive with category filter and fee table.
 *
 * @package goonjtheme
 */

get_header();
$terms = get_terms( array( 'taxonomy' => 'course_category', 'hide_empty' => true ) );
?>

<section class="page-hero page-hero--media">
	<div class="container page-hero__split">
		<div class="page-hero__text">
			<p class="eyebrow eyebrow--light"><?php esc_html_e( 'Courses', 'goonjtheme' ); ?></p>
			<h1 class="page-hero__title"><?php echo esc_html( sprintf( 'Music courses & fees%s', goonj_loc() ) ); ?></h1>
			<p class="page-hero__lead"><?php esc_html_e( 'Every course runs online and offline. Learn in a small group or one-on-one, and we’ll help you choose the right instrument.', 'goonjtheme' ); ?></p>
		</div>
		<figure class="page-hero__media">
			<?php goonj_stock( 'class-guitar', 'Guitar class at Goonj', '', true, '(max-width: 720px) 92vw, 380px' ); ?>
		</figure>
	</div>
</section>

<section class="section">
	<div class="container">
		<?php if ( $terms && ! is_wp_error( $terms ) ) : ?>
			<div class="filters" role="toolbar" aria-label="<?php esc_attr_e( 'Filter courses', 'goonjtheme' ); ?>" data-filters>
				<button type="button" class="chip is-active" data-filter="all" aria-pressed="true"><?php esc_html_e( 'All', 'goonjtheme' ); ?></button>
				<?php foreach ( $terms as $t ) : ?>
					<button type="button" class="chip" data-filter="<?php echo esc_attr( $t->slug ); ?>" aria-pressed="false"><?php echo esc_html( $t->name ); ?></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="course-grid" data-filter-grid>
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/course-card' );
			endwhile;
			?>
		</div>
	</div>
</section>

<section class="section section--tint" id="fees">
	<div class="container">
		<div class="section__head">
			<div>
				<h2 class="section__title"><?php esc_html_e( 'All fees at a glance', 'goonjtheme' ); ?></h2>
			</div>
			<p class="fees__note"><?php esc_html_e( 'Same fee for studio and online classes. Group batches have at most four students.', 'goonjtheme' ); ?></p>
		</div>

		<div class="fees">
			<?php
			$fee_terms = get_terms( array( 'taxonomy' => 'course_category', 'hide_empty' => true ) );
			$rank      = array( 'instruments' => 0, 'vocals' => 1, 'theory' => 2, 'production-dj' => 9 );
			if ( $fee_terms && ! is_wp_error( $fee_terms ) ) {
				usort(
					$fee_terms,
					function ( $x, $y ) use ( $rank ) {
						return ( isset( $rank[ $x->slug ] ) ? $rank[ $x->slug ] : 5 ) - ( isset( $rank[ $y->slug ] ) ? $rank[ $y->slug ] : 5 );
					}
				);
			} else {
				$fee_terms = array( (object) array( 'slug' => '', 'name' => '' ) );
			}
			foreach ( $fee_terms as $ft ) :
				$items = array_filter(
					goonj_all_courses(),
					function ( $p ) use ( $ft ) {
						return '' === $ft->slug || has_term( $ft->slug, 'course_category', $p );
					}
				);
				if ( ! $items ) {
					continue;
				}
				?>
				<div class="fees__group">
					<?php if ( $ft->name ) : ?>
						<h3 class="fees__cat"><?php echo esc_html( html_entity_decode( $ft->name ) ); ?></h3>
					<?php endif; ?>
					<?php foreach ( $items as $p ) : ?>
						<?php
						$c     = goonj_course( $p->ID );
						$names = array();
						foreach ( $c['instructors'] as $iid ) {
							$n       = get_the_title( $iid );
							$names[] = 0 === stripos( $n, 'DJ ' ) ? $n : strtok( $n, ' ' );
						}
						?>
						<div class="fee-row">
							<a class="fee-row__course" href="<?php echo esc_url( get_permalink( $p ) ); ?>">
								<span class="fee-row__icon"><?php goonj_e_icon( $c['icon'] ); ?></span>
								<span>
									<strong><?php echo esc_html( get_the_title( $p ) ); ?></strong>
									<?php if ( $names ) : ?><small><?php echo esc_html( 'with ' . implode( ' & ', $names ) ); ?></small><?php endif; ?>
								</span>
							</a>
							<div class="fee-row__prices">
								<?php if ( 'class' === $c['pricing_type'] ) : ?>
									<span class="fee">
										<small><?php /* translators: %d: size */ printf( esc_html__( 'Group of %d', 'goonjtheme' ), (int) $c['group_size'] ); ?></small>
										<strong><?php echo esc_html( goonj_inr( $c['group_price'] ) ); ?></strong>
										<em><?php echo esc_html( $c['group_unit'] ? $c['group_unit'] : '' ); ?></em>
									</span>
									<span class="fee">
										<small><?php esc_html_e( 'One-on-one', 'goonjtheme' ); ?></small>
										<strong><?php echo esc_html( goonj_inr( $c['individual_price'] ) ); ?></strong>
										<em><?php echo esc_html( $c['individual_unit'] ); ?></em>
									</span>
								<?php elseif ( 'levels' === $c['pricing_type'] ) : ?>
									<?php foreach ( $c['levels'] as $l ) : ?>
										<span class="fee">
											<small><?php echo esc_html( $l['name'] ); ?></small>
											<strong><?php echo esc_html( goonj_inr( $l['price'] ) ); ?></strong>
											<em><?php echo esc_html( $l['duration'] ); ?></em>
										</span>
									<?php endforeach; ?>
								<?php else : ?>
									<span class="fee fee--ask">
										<small><?php esc_html_e( 'Depends on your goals', 'goonjtheme' ); ?></small>
										<strong><?php esc_html_e( 'Ask us', 'goonjtheme' ); ?></strong>
										<em><?php esc_html_e( 'reply on WhatsApp', 'goonjtheme' ); ?></em>
									</span>
								<?php endif; ?>
							</div>
							<a class="fee-row__go" href="<?php echo esc_url( get_permalink( $p ) ); ?>#enquiry"><?php esc_html_e( 'Book', 'goonjtheme' ); ?></a>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="fees__why">
			<?php get_template_part( 'template-parts/why-enquire' ); ?>
			<div class="fees__why-cta">
				<a class="btn btn--primary btn--lg" href="<?php echo esc_url( goonj_page_url( 'contact' ) ); ?>#enquiry"><?php esc_html_e( 'Book your first class', 'goonjtheme' ); ?></a>
				<a class="btn btn--ghost btn--lg" href="<?php echo esc_url( goonj_wa_link( 'Hi Goonj! I saw your fees and want to know about batch timings.' ) ); ?>" target="_blank" rel="noopener"><?php goonj_e_icon( 'whatsapp' ); ?> <?php esc_html_e( 'Ask about batch timings', 'goonjtheme' ); ?></a>
			</div>
		</div>
	</div>
</section>

<section class="section">
	<div class="container container--narrow prose prose--lg">
		<h2><?php esc_html_e( 'How to choose the right music course', 'goonjtheme' ); ?></h2>
		<p><?php echo wp_kses_post( 'If you want to sing along to your favourite songs, start with <strong>acoustic guitar</strong> or <strong>ukulele</strong> — ukulele is the quickest to pick up, guitar the most versatile. Love rock, blues and solos? Go straight to <strong>electric guitar</strong>. For melodies and chords on keys, choose <strong>keyboard</strong>; for a classical foundation and graded exams, choose <strong>piano</strong>.' ); ?></p>
		<p><?php echo wp_kses_post( 'Want to improve your voice? Our <strong>vocal classes</strong> cover both classical and Western singing. If you want to create your own tracks, the <strong>music production course</strong> teaches recording, arrangement and mixing, while the <strong>DJ course</strong> trains you to mix and perform live. <strong>Western music theory</strong> pairs well with any instrument and helps you progress faster.' ); ?></p>
		<h2><?php esc_html_e( 'Group or 1-on-1?', 'goonjtheme' ); ?></h2>
		<p><?php echo wp_kses_post( '<strong>Group classes</strong> (maximum 4 students) are the most affordable way to learn — from ₹2,500 per month — and you get to play alongside others. <strong>Individual classes</strong> give you your mentor’s full attention, flexible pacing and a fully personalised plan, from ₹650 per class.' ); ?></p>
		<p><?php echo wp_kses_post( 'Still not sure? <a href="' . esc_url( goonj_page_url( 'contact' ) ) . '#enquiry">Send us an enquiry</a> or WhatsApp us and we will recommend the right course, batch and instructor.' ); ?></p>
	</div>
</section>

<?php get_template_part( 'template-parts/cta-band' ); ?>

<?php
get_footer();
