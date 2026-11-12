<?php
/**
 * Courses archive with category filter and fee table.
 *
 * @package goonjtheme
 */

get_header();
$terms = get_terms( array( 'taxonomy' => 'course_category', 'hide_empty' => true ) );
?>

<section class="page-hero">
	<div class="container">
		<p class="eyebrow eyebrow--light"><?php esc_html_e( 'Courses', 'goonjtheme' ); ?></p>
		<h1 class="page-hero__title"><?php esc_html_e( 'Find the course that fits you', 'goonjtheme' ); ?></h1>
		<p class="page-hero__lead"><?php esc_html_e( 'Every course runs online and offline. Learn in a small group or 1-on-1 — and if you don’t own an instrument, we’ll provide one.', 'goonjtheme' ); ?></p>
	</div>
	<div class="rings rings--hero" aria-hidden="true"><span></span><span></span><span></span></div>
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

<section class="section section--tint">
	<div class="container">
		<div class="section__head">
			<div>
				<p class="eyebrow"><?php esc_html_e( 'Fee structure', 'goonjtheme' ); ?></p>
				<h2 class="section__title"><?php esc_html_e( 'All fees at a glance', 'goonjtheme' ); ?></h2>
			</div>
		</div>
		<div class="table-wrap">
			<table class="fee-table">
				<thead>
					<tr>
						<th scope="col"><?php esc_html_e( 'Course', 'goonjtheme' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Group (4 students)', 'goonjtheme' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Individual', 'goonjtheme' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php
					rewind_posts();
					while ( have_posts() ) :
						the_post();
						$c = goonj_course();
						?>
						<tr>
							<th scope="row"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></th>
							<?php if ( 'class' === $c['pricing_type'] ) : ?>
								<td data-label="<?php esc_attr_e( 'Group', 'goonjtheme' ); ?>"><?php echo esc_html( goonj_inr( $c['group_price'] ) ); ?><?php echo $c['group_unit'] ? ' <small>' . esc_html( $c['group_unit'] ) . '</small>' : ''; ?></td>
								<td data-label="<?php esc_attr_e( 'Individual', 'goonjtheme' ); ?>"><?php echo esc_html( goonj_inr( $c['individual_price'] ) ); ?> <small><?php echo esc_html( $c['individual_unit'] ); ?></small></td>
							<?php elseif ( 'levels' === $c['pricing_type'] ) : ?>
								<td colspan="2" data-label="<?php esc_attr_e( 'Packages', 'goonjtheme' ); ?>">
									<?php
									echo esc_html(
										implode(
											'  ·  ',
											array_map(
												function ( $l ) {
													return $l['name'] . ' (' . $l['duration'] . '): ' . goonj_inr( $l['price'] );
												},
												$c['levels']
											)
										)
									);
									?>
								</td>
							<?php else : ?>
								<td colspan="2" data-label="<?php esc_attr_e( 'Fees', 'goonjtheme' ); ?>"><a href="<?php echo esc_url( goonj_page_url( 'contact' ) ); ?>#enquiry"><?php esc_html_e( 'On enquiry', 'goonjtheme' ); ?></a></td>
							<?php endif; ?>
						</tr>
					<?php endwhile; ?>
				</tbody>
			</table>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/cta-band' ); ?>

<?php
get_footer();
