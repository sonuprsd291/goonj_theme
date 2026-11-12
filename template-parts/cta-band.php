<?php
/**
 * Closing call-to-action band.
 *
 * @package goonjtheme
 */
?>
<section class="cta-band">
	<div class="container cta-band__inner reveal">
		<div class="rings rings--cta" aria-hidden="true"><span></span><span></span><span></span></div>
		<div>
			<h2 class="cta-band__title"><?php esc_html_e( 'Your first note is one message away.', 'goonjtheme' ); ?></h2>
			<p><?php esc_html_e( 'Tell us what you want to learn — we’ll suggest the right course, batch and instructor.', 'goonjtheme' ); ?></p>
		</div>
		<div class="cta-band__actions">
			<a class="btn btn--primary btn--lg" href="<?php echo esc_url( goonj_page_url( 'contact' ) ); ?>#enquiry"><?php esc_html_e( 'Enquire now', 'goonjtheme' ); ?></a>
			<a class="btn btn--light btn--lg" href="<?php echo esc_url( goonj_wa_link( 'Hi Goonj! I want to know more about your music classes.' ) ); ?>" target="_blank" rel="noopener"><?php goonj_e_icon( 'whatsapp' ); ?> WhatsApp</a>
		</div>
	</div>
</section>
