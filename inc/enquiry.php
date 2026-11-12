<?php
/**
 * Enquiry + instrument request handling: saves to "Enquiries" in admin and emails the academy.
 *
 * @package goonjtheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function goonj_handle_enquiry() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( array( 'enquiry' ), $back );

	if ( ! isset( $_POST['goonj_enquiry_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['goonj_enquiry_nonce'] ), 'goonj_enquiry' ) ) {
		wp_safe_redirect( add_query_arg( 'enquiry', 'error', $back ) );
		exit;
	}

	// Honeypot.
	if ( ! empty( $_POST['website'] ) ) {
		wp_safe_redirect( add_query_arg( 'enquiry', 'sent', $back ) );
		exit;
	}

	$f = array();
	foreach ( array( 'name', 'phone', 'email', 'course', 'mode', 'format', 'budget', 'type' ) as $k ) {
		$f[ $k ] = isset( $_POST[ $k ] ) ? sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) : '';
	}
	$f['message'] = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	$f['email']   = sanitize_email( $f['email'] );
	$f['type']    = 'instrument' === $f['type'] ? 'Instrument advice request' : 'Course enquiry';
	$f['page']    = esc_url_raw( $back );
	$digits       = preg_replace( '/\D/', '', $f['phone'] );

	if ( '' === $f['name'] || strlen( $digits ) < 10 ) {
		$anchor = isset( $_POST['anchor'] ) ? sanitize_key( wp_unslash( $_POST['anchor'] ) ) : 'enquiry';
		wp_safe_redirect( add_query_arg( 'enquiry', 'invalid', $back ) . '#' . ( $anchor ? $anchor : 'enquiry' ) );
		exit;
	}

	$id = wp_insert_post(
		array(
			'post_type'   => 'enquiry',
			'post_status' => 'private',
			'post_title'  => $f['name'],
		)
	);
	if ( $id && ! is_wp_error( $id ) ) {
		foreach ( $f as $k => $v ) {
			update_post_meta( $id, '_enq_' . $k, $v );
		}
	}

	$to      = goonj_opt( 'email' );
	$subject = sprintf( '[Goonj] %s — %s', $f['type'], $f['name'] );
	$lines   = array();
	foreach ( array( 'type' => 'Type', 'name' => 'Name', 'phone' => 'Phone', 'email' => 'Email', 'course' => 'Course / Instrument', 'mode' => 'Mode', 'format' => 'Format', 'budget' => 'Budget', 'message' => 'Message', 'page' => 'Page' ) as $k => $label ) {
		if ( '' !== $f[ $k ] ) {
			$lines[] = $label . ': ' . $f[ $k ];
		}
	}
	$headers = array();
	if ( is_email( $f['email'] ) ) {
		$headers[] = 'Reply-To: ' . $f['name'] . ' <' . $f['email'] . '>';
	}
	if ( is_email( $to ) ) {
		wp_mail( $to, $subject, implode( "\n", $lines ), $headers );
	}

	$anchor = isset( $_POST['anchor'] ) ? sanitize_key( wp_unslash( $_POST['anchor'] ) ) : 'enquiry';
	wp_safe_redirect( add_query_arg( 'enquiry', 'sent', $back ) . '#' . ( $anchor ? $anchor : 'enquiry' ) );
	exit;
}
add_action( 'admin_post_nopriv_goonj_enquiry', 'goonj_handle_enquiry' );
add_action( 'admin_post_goonj_enquiry', 'goonj_handle_enquiry' );

/**
 * Status notice shown above forms.
 */
function goonj_form_notice() {
	$s = isset( $_GET['enquiry'] ) ? sanitize_key( $_GET['enquiry'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$m = array(
		'sent'    => array( 'ok', __( 'Thank you! We have received your enquiry and will call you shortly.', 'goonjtheme' ) ),
		'invalid' => array( 'err', __( 'Please enter your name and a valid 10-digit phone number.', 'goonjtheme' ) ),
		'error'   => array( 'err', __( 'Something went wrong. Please try again or message us on WhatsApp.', 'goonjtheme' ) ),
	);
	if ( isset( $m[ $s ] ) ) {
		printf( '<p class="form-notice form-notice--%s" role="status" data-notice="%s">%s', esc_attr( $m[ $s ][0] ), esc_attr( $s ), esc_html( $m[ $s ][1] ) );
		if ( 'sent' === $s ) {
			printf( ' <a href="%s" target="_blank" rel="noopener">%s</a>', esc_url( goonj_wa_link( 'Hi Goonj! I just sent an enquiry on your website.' ) ), esc_html__( 'Want a faster reply? Message us on WhatsApp.', 'goonjtheme' ) );
		}
		echo '</p>';
	}
}
