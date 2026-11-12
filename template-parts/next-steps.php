<?php
/**
 * What happens after someone enquires.
 *
 * @package goonjtheme
 */
?>
<ol class="next-steps">
	<li>
		<span class="next-steps__n">1</span>
		<div><strong><?php esc_html_e( 'Tell us what you want to learn', 'goonjtheme' ); ?></strong><p><?php esc_html_e( 'Fill the form or WhatsApp us. Beginners are welcome.', 'goonjtheme' ); ?></p></div>
	</li>
	<li>
		<span class="next-steps__n">2</span>
		<div><strong><?php esc_html_e( 'We call you back', 'goonjtheme' ); ?></strong><p><?php esc_html_e( 'We suggest the right course, teacher, batch and time.', 'goonjtheme' ); ?></p></div>
	</li>
	<li>
		<span class="next-steps__n">3</span>
		<div><strong><?php esc_html_e( 'Come for your first class', 'goonjtheme' ); ?></strong><p><?php echo esc_html( 'At our studio' . goonj_loc( ' in %s' ) . ', or live online.' ); ?></p></div>
	</li>
</ol>
<?php if ( ! isset( $args['links'] ) || $args['links'] ) : ?>
<ul class="contact-quick">
	<li><a href="<?php echo esc_url( goonj_tel_link( 1 ) ); ?>"><?php goonj_e_icon( 'phone' ); ?><?php echo esc_html( goonj_fmt_phone( goonj_opt( 'phone_1' ) ) ); ?></a></li>
	<li><a href="<?php echo esc_url( goonj_wa_link( 'Hi Goonj! I want to book my first class.' ) ); ?>" target="_blank" rel="noopener"><?php goonj_e_icon( 'whatsapp' ); ?><?php esc_html_e( 'WhatsApp us', 'goonjtheme' ); ?></a></li>
</ul>
<?php endif; ?>
