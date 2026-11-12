<?php
/**
 * Closing call-to-action (inner pages).
 *
 * @package goonjtheme
 */
?>
<section class="cta-band">
	<div class="container">
		<div class="cta-band__inner">
			<div class="cta-band__copy">
				<h2 class="cta-band__title"><?php esc_html_e( 'Your first note is one message away', 'goonjtheme' ); ?></h2>
				<p><?php esc_html_e( 'Tell us what you want to learn. We’ll suggest the right course, teacher and batch, and help you pick an instrument if you need one.', 'goonjtheme' ); ?></p>
				<ul class="cta-band__trust">
					<li><span aria-hidden="true">★★★★★</span><?php /* translators: 1: rating 2: count */ printf( esc_html__( '%1$s from %2$d Google reviews', 'goonjtheme' ), esc_html( goonj_opt( 'rating' ) ), (int) goonj_opt( 'reviews' ) ); ?></li>
					<li><?php goonj_e_icon( 'users' ); ?><?php esc_html_e( 'Max 4 per batch', 'goonjtheme' ); ?></li>
					<li><?php goonj_e_icon( 'check' ); ?><?php esc_html_e( 'Enquiring is free', 'goonjtheme' ); ?></li>
				</ul>
			</div>
			<div class="cta-band__side">
				<a class="btn btn--primary btn--lg" href="<?php echo esc_url( goonj_book_url() ); ?>"><?php esc_html_e( 'Book your first class', 'goonjtheme' ); ?></a>
				<a class="btn btn--glass btn--lg" href="<?php echo esc_url( goonj_wa_link( 'Hi Goonj! I want to know more about your music classes.' ) ); ?>" target="_blank" rel="noopener"><?php goonj_e_icon( 'whatsapp' ); ?> <?php esc_html_e( 'WhatsApp us', 'goonjtheme' ); ?></a>
				<a class="cta-band__call" href="<?php echo esc_url( goonj_tel_link( 1 ) ); ?>"><?php goonj_e_icon( 'phone' ); ?><?php echo esc_html( 'or call ' . goonj_fmt_phone( goonj_opt( 'phone_1' ) ) ); ?></a>
			</div>
		</div>
	</div>
</section>
