<?php
/**
 * Blog post card.
 *
 * @package goonjtheme
 */

$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', get_the_ID() ) ) );
?>
<article class="post-card reveal">
	<a class="post-card__link" href="<?php the_permalink(); ?>">
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="post-card__img"><?php the_post_thumbnail( 'goonj-card', array( 'loading' => 'lazy' ) ); ?></div>
		<?php endif; ?>
		<div class="post-card__body">
			<p class="post-card__meta"><?php echo esc_html( get_the_date() ); ?> · <?php /* translators: %d: minutes */ printf( esc_html__( '%d min read', 'goonjtheme' ), max( 1, (int) ceil( $words / 200 ) ) ); ?></p>
			<h3 class="post-card__title"><?php the_title(); ?></h3>
			<p class="post-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
			<span class="post-card__more"><?php esc_html_e( 'Read article', 'goonjtheme' ); ?> <?php goonj_e_icon( 'arrow' ); ?></span>
		</div>
	</a>
</article>
