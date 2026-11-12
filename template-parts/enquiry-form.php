<?php
/**
 * Course enquiry form. Pass args: 'course' => preselected course title.
 *
 * @package goonjtheme
 */

$selected = isset( $args['course'] ) ? $args['course'] : '';
?>
<form class="form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-wa-form>
	<?php goonj_form_notice(); ?>
	<input type="hidden" name="action" value="goonj_enquiry">
	<input type="hidden" name="type" value="course">
	<?php wp_nonce_field( 'goonj_enquiry', 'goonj_enquiry_nonce' ); ?>
	<div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

	<div class="form__row">
		<label class="field">
			<span><?php esc_html_e( 'Your name', 'goonjtheme' ); ?> *</span>
			<input type="text" name="name" required autocomplete="name">
		</label>
		<label class="field">
			<span><?php esc_html_e( 'Phone / WhatsApp', 'goonjtheme' ); ?> *</span>
			<input type="tel" name="phone" required inputmode="tel" pattern="[0-9+\s\-]{10,15}" autocomplete="tel">
		</label>
	</div>
	<div class="form__row">
		<label class="field">
			<span><?php esc_html_e( 'Course', 'goonjtheme' ); ?></span>
			<select name="course">
				<?php foreach ( goonj_all_courses() as $p ) : ?>
					<?php $t = get_the_title( $p ); ?>
					<option <?php selected( $selected, $t ); ?>><?php echo esc_html( $t ); ?></option>
				<?php endforeach; ?>
				<option><?php esc_html_e( 'Not sure yet — help me choose', 'goonjtheme' ); ?></option>
			</select>
		</label>
		<label class="field">
			<span><?php esc_html_e( 'Email', 'goonjtheme' ); ?></span>
			<input type="email" name="email" autocomplete="email">
		</label>
	</div>
	<div class="form__row">
		<fieldset class="field field--choices">
			<legend><?php esc_html_e( 'Mode', 'goonjtheme' ); ?></legend>
			<label class="choice"><input type="radio" name="mode" value="Offline (studio)" checked><span><?php esc_html_e( 'Offline', 'goonjtheme' ); ?></span></label>
			<label class="choice"><input type="radio" name="mode" value="Online"><span><?php esc_html_e( 'Online', 'goonjtheme' ); ?></span></label>
		</fieldset>
		<fieldset class="field field--choices">
			<legend><?php esc_html_e( 'Format', 'goonjtheme' ); ?></legend>
			<label class="choice"><input type="radio" name="format" value="Group" checked><span><?php esc_html_e( 'Group', 'goonjtheme' ); ?></span></label>
			<label class="choice"><input type="radio" name="format" value="1-on-1"><span><?php esc_html_e( '1-on-1', 'goonjtheme' ); ?></span></label>
		</fieldset>
	</div>
	<label class="field">
		<span><?php esc_html_e( 'Anything we should know?', 'goonjtheme' ); ?></span>
		<textarea name="message" rows="3" placeholder="<?php esc_attr_e( 'Your experience level, preferred timings, age of the learner…', 'goonjtheme' ); ?>"></textarea>
	</label>
	<div class="form__actions">
		<button class="btn btn--primary" type="submit"><?php esc_html_e( 'Send enquiry', 'goonjtheme' ); ?></button>
		<button class="btn btn--ghost" type="button" data-wa-submit data-wa-number="<?php echo esc_attr( wp_parse_url( goonj_wa_link(), PHP_URL_PATH ) ); ?>" data-wa-intro="<?php esc_attr_e( 'Hi Goonj! I would like to enquire about classes.', 'goonjtheme' ); ?>"><?php goonj_e_icon( 'whatsapp' ); ?> <?php esc_html_e( 'Send on WhatsApp instead', 'goonjtheme' ); ?></button>
	</div>
</form>
