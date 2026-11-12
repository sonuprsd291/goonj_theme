<?php
/**
 * Course card.
 *
 * @package goonjtheme
 */

$c     = goonj_course();
$price = goonj_price_from( $c );
$terms = get_the_terms( get_the_ID(), 'course_category' );
$cats  = $terms && ! is_wp_error( $terms ) ? implode( ' ', wp_list_pluck( $terms, 'slug' ) ) : '';
?>
<article class="course-card reveal" data-cats="<?php echo esc_attr( $cats ); ?>">
	<a class="course-card__link" href="<?php the_permalink(); ?>">
		<div class="course-card__top">
			<span class="course-card__icon"><?php goonj_e_icon( $c['icon'] ); ?></span>
			<span class="course-card__modes">
				<?php if ( $c['online'] ) : ?><span class="tag"><?php esc_html_e( 'Online', 'goonjtheme' ); ?></span><?php endif; ?>
				<?php if ( $c['offline'] ) : ?><span class="tag"><?php esc_html_e( 'Offline', 'goonjtheme' ); ?></span><?php endif; ?>
			</span>
		</div>
		<h3 class="course-card__title"><?php the_title(); ?></h3>
		<?php if ( $c['tagline'] ) : ?>
			<p class="course-card__tagline"><?php echo esc_html( $c['tagline'] ); ?></p>
		<?php endif; ?>
		<div class="course-card__foot">
			<span class="course-card__price">
				<?php if ( $price['label'] ) : ?><small><?php echo esc_html( $price['label'] ); ?></small><?php endif; ?>
				<strong><?php echo esc_html( $price['value'] ); ?></strong>
				<?php if ( $price['unit'] ) : ?><small><?php echo esc_html( $price['unit'] ); ?></small><?php endif; ?>
			</span>
			<span class="course-card__go" aria-hidden="true"><?php goonj_e_icon( 'arrow' ); ?></span>
		</div>
		<?php if ( $c['instrument'] ) : ?>
			<span class="course-card__badge"><?php goonj_e_icon( 'check' ); ?><?php esc_html_e( 'Instrument buying help', 'goonjtheme' ); ?></span>
		<?php endif; ?>
	</a>
</article>
