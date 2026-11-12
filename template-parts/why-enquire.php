<?php
/**
 * "Why talk to us before you join" — reasons to enquire even though fees are public, plus trust signals.
 * Args: 'variant' => 'full' (default) | 'compact' | 'dark'.
 *
 * @package goonjtheme
 */

$variant = isset( $args['variant'] ) ? $args['variant'] : 'full';
$reasons = array(
	array( 'users', __( 'Get the right batch', 'goonjtheme' ), __( 'Batches are capped at four. We check which one has a seat at a time that suits you.', 'goonjtheme' ) ),
	array( 'award', __( 'Get matched to a teacher', 'goonjtheme' ), __( 'Tell us your level and goal — hobby, exams or stage — and we pair you with the right mentor.', 'goonjtheme' ) ),
	array( 'guitar', __( 'Buy the right instrument', 'goonjtheme' ), __( 'We suggest what to buy for your level and budget, so you don’t waste money.', 'goonjtheme' ) ),
	array( 'studio', __( 'See the studio first', 'goonjtheme' ), __( 'Visit, meet your teacher and ask questions before you pay anything.', 'goonjtheme' ) ),
);
if ( 'compact' === $variant ) {
	$reasons = array_slice( $reasons, 0, 3 );
}
?>
<div class="why why--<?php echo esc_attr( $variant ); ?>">
	<?php if ( 'compact' !== $variant ) : ?>
		<p class="why__title"><?php esc_html_e( 'Fees are on the website. So why call us first?', 'goonjtheme' ); ?></p>
	<?php else : ?>
		<p class="why__title"><?php esc_html_e( 'Why enquire first', 'goonjtheme' ); ?></p>
	<?php endif; ?>
	<ul class="why__list">
		<?php foreach ( $reasons as $r ) : ?>
			<li>
				<span class="why__icon"><?php goonj_e_icon( $r[0] ); ?></span>
				<span><strong><?php echo esc_html( $r[1] ); ?></strong><?php if ( 'compact' !== $variant ) : ?><small><?php echo esc_html( $r[2] ); ?></small><?php endif; ?></span>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php if ( 'compact' !== $variant ) : ?>
		<ul class="trust">
			<li><a href="<?php echo esc_url( goonj_opt( 'maps_url' ) ); ?>" target="_blank" rel="noopener"><span class="trust__stars" aria-hidden="true">★★★★★</span><?php /* translators: 1: rating 2: count */ printf( esc_html__( '%1$s from %2$d Google reviews', 'goonjtheme' ), esc_html( goonj_opt( 'rating' ) ), (int) goonj_opt( 'reviews' ) ); ?></a></li>
			<li><?php goonj_e_icon( 'award' ); ?><?php esc_html_e( 'Rockschool London certified founder', 'goonjtheme' ); ?></li>
			<li><?php goonj_e_icon( 'users' ); ?><?php esc_html_e( '300+ students taught by our keys and vocal mentor', 'goonjtheme' ); ?></li>
			<li><?php goonj_e_icon( 'check' ); ?><?php esc_html_e( 'Enquiring is free, no commitment', 'goonjtheme' ); ?></li>
		</ul>
	<?php endif; ?>
</div>
