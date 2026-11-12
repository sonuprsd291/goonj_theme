<?php
/**
 * "We help you choose an instrument" popup.
 *
 * @package goonjtheme
 */

$instruments = goonj_instrument_options();
?>
<div class="modal" id="instrument-modal" role="dialog" aria-modal="true" aria-labelledby="instrument-modal-title" hidden
	data-modal
	data-auto="<?php echo ( goonj_opt( 'popup_enabled' ) && ! is_page( 'contact' ) ) ? 'true' : 'false'; ?>"
	data-delay="<?php echo esc_attr( (int) goonj_opt( 'popup_delay' ) ); ?>">
	<div class="modal__backdrop" data-close-modal></div>
	<div class="modal__panel">
		<button class="modal__close" type="button" data-close-modal aria-label="<?php esc_attr_e( 'Close', 'goonjtheme' ); ?>"><?php goonj_e_icon( 'close' ); ?></button>

		<div class="modal__aside" aria-hidden="true">
			<div class="rings rings--sm"><span></span><span></span><span></span></div>
			<div class="modal__icons">
				<?php foreach ( array( 'guitar', 'keyboard', 'ukulele', 'dj' ) as $i ) : ?>
					<span><?php goonj_e_icon( $i ); ?></span>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="modal__body">
			<h2 id="instrument-modal-title" class="modal__title"><?php esc_html_e( 'Need an instrument? We’ll help you find the best one.', 'goonjtheme' ); ?></h2>
			<p class="modal__lead"><?php esc_html_e( 'Tell us what you want to learn and your budget. We’ll suggest the right instrument for your level and help you buy it.', 'goonjtheme' ); ?></p>

			<form class="form form--compact" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-wa-form>
				<input type="hidden" name="action" value="goonj_enquiry">
				<input type="hidden" name="type" value="instrument">
				<?php wp_nonce_field( 'goonj_enquiry', 'goonj_enquiry_nonce' ); ?>
				<div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

				<div class="form__row">
					<label class="field">
						<span><?php esc_html_e( 'Your name', 'goonjtheme' ); ?></span>
						<input type="text" name="name" required autocomplete="name">
					</label>
					<label class="field">
						<span><?php esc_html_e( 'Phone', 'goonjtheme' ); ?></span>
						<input type="tel" name="phone" required inputmode="tel" pattern="[0-9+\s\-]{10,15}" autocomplete="tel">
					</label>
				</div>
				<div class="form__row">
					<label class="field">
						<span><?php esc_html_e( 'Instrument', 'goonjtheme' ); ?></span>
						<select name="course" required>
							<?php foreach ( $instruments as $name ) : ?>
								<option><?php echo esc_html( 'DJ Course' === $name ? 'DJ controller' : $name ); ?></option>
							<?php endforeach; ?>
						</select>
					</label>
					<label class="field">
						<span><?php esc_html_e( 'Budget', 'goonjtheme' ); ?></span>
						<select name="budget">
							<option><?php esc_html_e( 'Not sure yet', 'goonjtheme' ); ?></option>
							<option>Under ₹5,000</option>
							<option>₹5,000 – ₹10,000</option>
							<option>₹10,000 – ₹20,000</option>
							<option>Above ₹20,000</option>
						</select>
					</label>
				</div>
				<div class="form__actions">
					<button class="btn btn--primary" type="submit"><?php esc_html_e( 'Get instrument advice', 'goonjtheme' ); ?></button>
					<button class="btn btn--ghost" type="button" data-wa-submit data-wa-number="<?php echo esc_attr( wp_parse_url( goonj_wa_link(), PHP_URL_PATH ) ); ?>" data-wa-intro="<?php esc_attr_e( 'Hi Goonj! Please help me choose an instrument.', 'goonjtheme' ); ?>"><?php goonj_e_icon( 'whatsapp' ); ?> <?php esc_html_e( 'Send on WhatsApp', 'goonjtheme' ); ?></button>
				</div>
			</form>
		</div>
	</div>
</div>
