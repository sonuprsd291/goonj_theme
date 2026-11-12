<?php
/**
 * Instructor card.
 *
 * @package goonjtheme
 */

$i = goonj_instructor();
?>
<article class="mentor reveal">
	<a class="mentor__link" href="<?php the_permalink(); ?>">
		<div class="mentor__photo">
			<?php echo wp_kses_post( goonj_avatar( get_the_ID() ) ); ?>
			<?php if ( $i['experience'] ) : ?>
				<span class="mentor__exp"><strong><?php echo esc_html( $i['experience'] ); ?>+</strong> <?php esc_html_e( 'yrs', 'goonjtheme' ); ?></span>
			<?php endif; ?>
		</div>
		<div class="mentor__body">
			<h3 class="mentor__name"><?php the_title(); ?></h3>
			<?php if ( $i['role'] ) : ?>
				<p class="mentor__role"><?php echo esc_html( $i['role'] ); ?></p>
			<?php endif; ?>
			<?php if ( $i['credentials'] ) : ?>
				<ul class="mentor__creds">
					<?php foreach ( $i['credentials'] as $cred ) : ?>
						<li><?php goonj_e_icon( 'award' ); ?><?php echo esc_html( $cred ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</a>
</article>
