<?php
/**
 * Short "book your first class" form: name, phone, course, mode.
 * Args: 'course' (preselected title), 'anchor' (section id to return to).
 *
 * @package goonjtheme
 */

$selected = isset( $args['course'] ) ? $args['course'] : '';
$anchor   = isset( $args['anchor'] ) ? $args['anchor'] : 'book';
?>
<form class="form quick-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-wa-form data-track="lead_form">
	<?php goonj_form_notice(); ?>
	<input type="hidden" name="action" value="goonj_enquiry">
	<input type="hidden" name="type" value="course">
	<input type="hidden" name="format" value="First class booking">
	<input type="hidden" name="anchor" value="<?php echo esc_attr( $anchor ); ?>">
	<?php wp_nonce_field( 'goonj_enquiry', 'goonj_enquiry_nonce' ); ?>
	<div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

	<label class="field">
		<span><?php esc_html_e( 'Your name', 'goonjtheme' ); ?></span>
		<input type="text" name="name" required autocomplete="name" placeholder="<?php esc_attr_e( 'e.g. Aarav Sharma', 'goonjtheme' ); ?>">
	</label>
	<label class="field">
		<span><?php esc_html_e( 'Phone / WhatsApp', 'goonjtheme' ); ?></span>
		<input type="tel" name="phone" required inputmode="tel" pattern="[0-9+\s\-]{10,15}" autocomplete="tel" placeholder="<?php esc_attr_e( '10-digit mobile number', 'goonjtheme' ); ?>">
	</label>
	<label class="field">
		<span><?php esc_html_e( 'What do you want to learn?', 'goonjtheme' ); ?></span>
		<select name="course">
			<?php foreach ( goonj_all_courses() as $p ) : ?>
				<?php $t = get_the_title( $p ); ?>
				<option <?php selected( $selected, $t ); ?>><?php echo esc_html( $t ); ?></option>
			<?php endforeach; ?>
			<option><?php esc_html_e( 'Not sure yet — help me choose', 'goonjtheme' ); ?></option>
		</select>
	</label>
	<fieldset class="field field--choices">
		<legend><?php esc_html_e( 'Where', 'goonjtheme' ); ?></legend>
		<label class="choice"><input type="radio" name="mode" value="Offline (studio)" checked><span><?php esc_html_e( 'At the studio', 'goonjtheme' ); ?></span></label>
		<label class="choice"><input type="radio" name="mode" value="Online"><span><?php esc_html_e( 'Online', 'goonjtheme' ); ?></span></label>
	</fieldset>
	<button class="btn btn--primary btn--lg btn--block" type="submit"><?php esc_html_e( 'Book my first class', 'goonjtheme' ); ?></button>
	<p class="quick-form__note"><?php goonj_e_icon( 'check' ); ?><?php esc_html_e( 'We call you back to fix a batch and time. No payment needed to enquire.', 'goonjtheme' ); ?></p>
</form>
