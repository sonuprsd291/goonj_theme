<?php
/**
 * Native meta boxes for Course and Instructor (no plugin dependency).
 *
 * @package goonjtheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function goonj_icon_choices() {
	return array(
		'guitar'          => 'Acoustic Guitar',
		'electric-guitar' => 'Electric Guitar',
		'ukulele'         => 'Ukulele',
		'keyboard'        => 'Keyboard',
		'piano'           => 'Piano',
		'vocal'           => 'Vocals / Mic',
		'production'      => 'Music Production',
		'dj'              => 'DJ',
		'theory'          => 'Music Theory',
	);
}

function goonj_add_meta_boxes() {
	add_meta_box( 'goonj_course_details', __( 'Course Details', 'goonjtheme' ), 'goonj_course_box', 'course', 'normal', 'high' );
	add_meta_box( 'goonj_instructor_details', __( 'Instructor Details', 'goonjtheme' ), 'goonj_instructor_box', 'instructor', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'goonj_add_meta_boxes' );

function goonj_course_box( $post ) {
	wp_nonce_field( 'goonj_save_meta', 'goonj_meta_nonce' );
	$c           = goonj_course( $post->ID );
	$levels_raw  = get_post_meta( $post->ID, '_goonj_levels', true );
	$highlights  = get_post_meta( $post->ID, '_goonj_highlights', true );
	$instructors = get_posts( array( 'post_type' => 'instructor', 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC' ) );
	?>
	<style>
		.goonj-mb{display:grid;grid-template-columns:1fr 1fr;gap:16px 24px}
		.goonj-mb .full{grid-column:1/-1}
		.goonj-mb label{display:block;font-weight:600;margin-bottom:4px}
		.goonj-mb input[type=text],.goonj-mb input[type=number],.goonj-mb select,.goonj-mb textarea{width:100%}
		.goonj-mb .hint{color:#646970;font-size:12px;margin-top:4px}
		.goonj-mb fieldset{border:1px solid #dcdcde;padding:12px;border-radius:6px}
		.goonj-mb legend{font-weight:600;padding:0 6px}
		.goonj-pricing[hidden]{display:none}
	</style>
	<div class="goonj-mb">
		<p class="full">
			<label for="goonj_keyword"><?php esc_html_e( 'SEO keyword / page heading', 'goonjtheme' ); ?></label>
			<input type="text" id="goonj_keyword" name="goonj[keyword]" value="<?php echo esc_attr( get_post_meta( $post->ID, '_goonj_keyword', true ) ); ?>" placeholder="e.g. Guitar Classes">
			<span class="hint"><?php esc_html_e( 'Used as the H1 and page title. The city from Customizer is added automatically (e.g. "Guitar Classes in Delhi").', 'goonjtheme' ); ?></span>
		</p>
		<p class="full">
			<label for="goonj_tagline"><?php esc_html_e( 'Tagline (shown on cards)', 'goonjtheme' ); ?></label>
			<input type="text" id="goonj_tagline" name="goonj[tagline]" value="<?php echo esc_attr( $c['tagline'] ); ?>" placeholder="e.g. Chords, strumming and your first songs">
		</p>
		<p>
			<label for="goonj_icon"><?php esc_html_e( 'Icon', 'goonjtheme' ); ?></label>
			<select id="goonj_icon" name="goonj[icon]">
				<?php foreach ( goonj_icon_choices() as $k => $label ) : ?>
					<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $c['icon'], $k ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>
		<p>
			<label><?php esc_html_e( 'Class mode', 'goonjtheme' ); ?></label>
			<label style="font-weight:400;display:inline-block;margin-right:12px"><input type="checkbox" name="goonj[online]" value="1" <?php checked( $c['online'] ); ?>> Online</label>
			<label style="font-weight:400;display:inline-block;margin-right:12px"><input type="checkbox" name="goonj[offline]" value="1" <?php checked( $c['offline'] ); ?>> Offline (studio)</label>
			<label style="font-weight:400;display:inline-block"><input type="checkbox" name="goonj[instrument]" value="1" <?php checked( $c['instrument'] ); ?>> Show instrument-buying help</label>
		</p>

		<fieldset class="full">
			<legend><?php esc_html_e( 'Pricing', 'goonjtheme' ); ?></legend>
			<p>
				<select name="goonj[pricing_type]" id="goonj_pricing_type">
					<option value="class" <?php selected( $c['pricing_type'], 'class' ); ?>><?php esc_html_e( 'Group + Individual (per class)', 'goonjtheme' ); ?></option>
					<option value="levels" <?php selected( $c['pricing_type'], 'levels' ); ?>><?php esc_html_e( 'Levels / packages (e.g. DJ)', 'goonjtheme' ); ?></option>
					<option value="enquire" <?php selected( $c['pricing_type'], 'enquire' ); ?>><?php esc_html_e( 'Price on enquiry', 'goonjtheme' ); ?></option>
				</select>
			</p>
			<div class="goonj-pricing goonj-mb" data-type="class">
				<p><label><?php esc_html_e( 'Group price (₹)', 'goonjtheme' ); ?></label><input type="number" min="0" name="goonj[group_price]" value="<?php echo esc_attr( $c['group_price'] ); ?>"></p>
				<p><label><?php esc_html_e( 'Students per group', 'goonjtheme' ); ?></label><input type="number" min="1" name="goonj[group_size]" value="<?php echo esc_attr( $c['group_size'] ); ?>"></p>
				<p><label><?php esc_html_e( 'Group price unit', 'goonjtheme' ); ?></label><input type="text" name="goonj[group_unit]" value="<?php echo esc_attr( $c['group_unit'] ); ?>" placeholder="per month"><span class="hint"><?php esc_html_e( 'Leave blank to show only "group of 4".', 'goonjtheme' ); ?></span></p>
				<p><label><?php esc_html_e( 'Individual price (₹)', 'goonjtheme' ); ?></label><input type="number" min="0" name="goonj[individual_price]" value="<?php echo esc_attr( $c['individual_price'] ); ?>"></p>
				<p><label><?php esc_html_e( 'Individual price unit', 'goonjtheme' ); ?></label><input type="text" name="goonj[individual_unit]" value="<?php echo esc_attr( $c['individual_unit'] ); ?>" placeholder="per class"></p>
			</div>
			<div class="goonj-pricing" data-type="levels">
				<p>
					<label><?php esc_html_e( 'Levels — one per line: Name | Duration | Price', 'goonjtheme' ); ?></label>
					<textarea name="goonj[levels]" rows="4" placeholder="Beginner | 1 Month | 25000"><?php echo esc_textarea( $levels_raw ); ?></textarea>
				</p>
			</div>
		</fieldset>

		<p class="full">
			<label><?php esc_html_e( 'Instructor(s)', 'goonjtheme' ); ?></label>
			<?php if ( $instructors ) : ?>
				<?php foreach ( $instructors as $i ) : ?>
					<label style="font-weight:400;display:inline-block;margin-right:16px"><input type="checkbox" name="goonj[instructors][]" value="<?php echo esc_attr( $i->ID ); ?>" <?php checked( in_array( $i->ID, $c['instructors'], true ) ); ?>> <?php echo esc_html( $i->post_title ); ?></label>
				<?php endforeach; ?>
			<?php else : ?>
				<span class="hint"><?php esc_html_e( 'Add instructors first.', 'goonjtheme' ); ?></span>
			<?php endif; ?>
		</p>
		<p class="full">
			<label for="goonj_highlights"><?php esc_html_e( 'What you will learn — one point per line', 'goonjtheme' ); ?></label>
			<textarea id="goonj_highlights" name="goonj[highlights]" rows="5"><?php echo esc_textarea( $highlights ); ?></textarea>
		</p>
		<p class="full">
			<label for="goonj_faqs"><?php esc_html_e( 'FAQs — question on one line, answer on the next, blank line between FAQs', 'goonjtheme' ); ?></label>
			<textarea id="goonj_faqs" name="goonj[faqs]" rows="8"><?php echo esc_textarea( get_post_meta( $post->ID, '_goonj_faqs', true ) ); ?></textarea>
			<span class="hint"><?php esc_html_e( 'Shown on the course page and added to Google FAQ structured data.', 'goonjtheme' ); ?></span>
		</p>
	</div>
	<script>
		(function(){var s=document.getElementById('goonj_pricing_type');function u(){document.querySelectorAll('.goonj-pricing').forEach(function(el){el.hidden=el.dataset.type!==s.value;});}s.addEventListener('change',u);u();})();
	</script>
	<?php
}

function goonj_instructor_box( $post ) {
	wp_nonce_field( 'goonj_save_meta', 'goonj_meta_nonce' );
	$i = goonj_instructor( $post->ID );
	?>
	<style>.goonj-mb p{margin:0 0 14px}.goonj-mb label{display:block;font-weight:600;margin-bottom:4px}.goonj-mb input,.goonj-mb textarea{width:100%}</style>
	<div class="goonj-mb">
		<p><label><?php esc_html_e( 'Teaches (shown under name)', 'goonjtheme' ); ?></label><input type="text" name="goonj[role]" value="<?php echo esc_attr( $i['role'] ); ?>" placeholder="Electric Guitar & Music Theory"></p>
		<p><label><?php esc_html_e( 'Years of experience', 'goonjtheme' ); ?></label><input type="number" min="0" name="goonj[experience]" value="<?php echo esc_attr( $i['experience'] ); ?>" style="max-width:120px"></p>
		<p><label><?php esc_html_e( 'Credentials & highlights — one per line', 'goonjtheme' ); ?></label><textarea name="goonj[credentials]" rows="4"><?php echo esc_textarea( implode( "\n", $i['credentials'] ) ); ?></textarea></p>
		<p class="description"><?php esc_html_e( 'Set the photo using "Instructor Photo" in the sidebar. Use the editor above for a short bio.', 'goonjtheme' ); ?></p>
	</div>
	<?php
}

function goonj_save_meta( $post_id, $post ) {
	if ( ! isset( $_POST['goonj_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['goonj_meta_nonce'] ), 'goonj_save_meta' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$in = isset( $_POST['goonj'] ) ? wp_unslash( $_POST['goonj'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput

	if ( 'course' === $post->post_type ) {
		$text = array( 'keyword', 'tagline', 'icon', 'pricing_type', 'group_unit', 'individual_unit' );
		foreach ( $text as $k ) {
			update_post_meta( $post_id, '_goonj_' . $k, isset( $in[ $k ] ) ? sanitize_text_field( $in[ $k ] ) : '' );
		}
		foreach ( array( 'group_price', 'group_size', 'individual_price' ) as $k ) {
			update_post_meta( $post_id, '_goonj_' . $k, isset( $in[ $k ] ) && '' !== $in[ $k ] ? absint( $in[ $k ] ) : '' );
		}
		foreach ( array( 'online', 'offline', 'instrument' ) as $k ) {
			update_post_meta( $post_id, '_goonj_' . $k, empty( $in[ $k ] ) ? 0 : 1 );
		}
		update_post_meta( $post_id, '_goonj_levels', isset( $in['levels'] ) ? sanitize_textarea_field( $in['levels'] ) : '' );
		update_post_meta( $post_id, '_goonj_faqs', isset( $in['faqs'] ) ? sanitize_textarea_field( $in['faqs'] ) : '' );
		update_post_meta( $post_id, '_goonj_highlights', isset( $in['highlights'] ) ? sanitize_textarea_field( $in['highlights'] ) : '' );
		update_post_meta( $post_id, '_goonj_instructors', isset( $in['instructors'] ) ? array_map( 'absint', (array) $in['instructors'] ) : array() );
	}

	if ( 'instructor' === $post->post_type ) {
		update_post_meta( $post_id, '_goonj_role', isset( $in['role'] ) ? sanitize_text_field( $in['role'] ) : '' );
		update_post_meta( $post_id, '_goonj_experience', isset( $in['experience'] ) && '' !== $in['experience'] ? absint( $in['experience'] ) : '' );
		update_post_meta( $post_id, '_goonj_credentials', isset( $in['credentials'] ) ? sanitize_textarea_field( $in['credentials'] ) : '' );
	}
}
add_action( 'save_post', 'goonj_save_meta', 10, 2 );
