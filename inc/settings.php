<?php
/**
 * Customizer: Appearance → Customize → Goonj Settings.
 *
 * @package goonjtheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function goonj_customize_register( $wp_customize ) {
	$d = goonj_defaults();

	$wp_customize->add_panel( 'goonj_panel', array( 'title' => __( 'Goonj Settings', 'goonjtheme' ), 'priority' => 30 ) );

	$wp_customize->add_section( 'goonj_style_section', array( 'title' => __( 'Style (colours & fonts)', 'goonjtheme' ), 'panel' => 'goonj_panel', 'priority' => 1 ) );
	$wp_customize->add_setting( 'goonj_style', array( 'default' => 'gurukul', 'sanitize_callback' => function ( $v ) { return in_array( $v, array( 'gurukul', 'peacock', 'midnight', 'coral' ), true ) ? $v : 'gurukul'; } ) );
	$wp_customize->add_control(
		'goonj_style',
		array(
			'label'       => __( 'Style preset', 'goonjtheme' ),
			'description' => __( 'Switch to preview each one live, then Publish the one you like.', 'goonjtheme' ),
			'section'     => 'goonj_style_section',
			'type'        => 'radio',
			'choices'     => array(
				'gurukul'  => __( 'Gurukul — maroon & bronze from the logo, Marcellus + Plus Jakarta Sans', 'goonjtheme' ),
				'peacock'  => __( 'Peacock & Marigold — teal, marigold, Plus Jakarta Sans', 'goonjtheme' ),
				'midnight' => __( 'Midnight & Brass — indigo, brass, Archivo', 'goonjtheme' ),
				'coral'    => __( 'Charcoal & Coral — charcoal, coral, Instrument Serif + Inter', 'goonjtheme' ),
			),
		)
	);

	$wp_customize->add_section( 'goonj_contact', array( 'title' => __( 'Contact Details', 'goonjtheme' ), 'panel' => 'goonj_panel' ) );
	$contact = array(
		'city'       => array( __( 'City / area (for SEO, e.g. "Delhi" → "Guitar Classes in Delhi")', 'goonjtheme' ), 'text' ),
		'phone_1'    => array( __( 'Phone 1', 'goonjtheme' ), 'text' ),
		'phone_2'    => array( __( 'Phone 2', 'goonjtheme' ), 'text' ),
		'whatsapp_1' => array( __( 'WhatsApp 1 (10 digits)', 'goonjtheme' ), 'text' ),
		'whatsapp_2' => array( __( 'WhatsApp 2 (10 digits)', 'goonjtheme' ), 'text' ),
		'email'      => array( __( 'Email (enquiries are sent here)', 'goonjtheme' ), 'email' ),
		'address'    => array( __( 'Studio address', 'goonjtheme' ), 'textarea' ),
		'hours'      => array( __( 'Class timings', 'goonjtheme' ), 'text' ),
		'map_embed'  => array( __( 'Google Maps embed URL (src only)', 'goonjtheme' ), 'url' ),
		'maps_url'   => array( __( 'Google Maps / Business Profile link', 'goonjtheme' ), 'url' ),
		'rating'     => array( __( 'Google rating (e.g. 5.0)', 'goonjtheme' ), 'text' ),
		'reviews'    => array( __( 'Number of Google reviews', 'goonjtheme' ), 'text' ),
		'areas'      => array( __( 'Nearby areas served (comma separated)', 'goonjtheme' ), 'textarea' ),
		'lat'        => array( __( 'Latitude', 'goonjtheme' ), 'text' ),
		'lng'        => array( __( 'Longitude', 'goonjtheme' ), 'text' ),
	);
	foreach ( $contact as $key => $cfg ) {
		$sanitize = 'email' === $cfg[1] ? 'sanitize_email' : ( 'url' === $cfg[1] ? 'esc_url_raw' : ( 'textarea' === $cfg[1] ? 'sanitize_textarea_field' : 'sanitize_text_field' ) );
		$wp_customize->add_setting( 'goonj_' . $key, array( 'default' => $d[ $key ], 'sanitize_callback' => $sanitize ) );
		$wp_customize->add_control( 'goonj_' . $key, array( 'label' => $cfg[0], 'section' => 'goonj_contact', 'type' => $cfg[1] ) );
	}

	$wp_customize->add_section( 'goonj_photos', array( 'title' => __( 'Photos', 'goonjtheme' ), 'panel' => 'goonj_panel', 'priority' => 2, 'description' => __( 'Real photos of the studio, classes and teachers. Until a photo is added, a designed placeholder shows (visible to visitors as artwork).', 'goonjtheme' ) ) );
	foreach ( goonj_photo_slots() as $slot => $cfg ) {
		$wp_customize->add_setting( 'goonj_img_' . $slot, array( 'default' => '', 'sanitize_callback' => 'absint' ) );
		$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'goonj_img_' . $slot, array( 'label' => $cfg[0], 'section' => 'goonj_photos', 'mime_type' => 'image' ) ) );
	}

	$wp_customize->add_section( 'goonj_videos', array( 'title' => __( 'YouTube videos', 'goonjtheme' ), 'panel' => 'goonj_panel', 'priority' => 3, 'description' => __( 'Paste YouTube links (normal videos or Shorts). The video section appears on the home page once one link is added. Videos load only when someone presses play, so they don’t slow the site down.', 'goonjtheme' ) ) );
	$teachers = array( '' => __( '— None —', 'goonjtheme' ) );
	foreach ( get_posts( array( 'post_type' => 'instructor', 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) ) as $t ) {
		$teachers[ $t->ID ] = $t->post_title;
	}
	for ( $i = 1; $i <= 8; $i++ ) {
		$wp_customize->add_setting( 'goonj_video_' . $i . '_url', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control( 'goonj_video_' . $i . '_url', array( /* translators: %d: number */ 'label' => sprintf( __( 'Video %d — YouTube link', 'goonjtheme' ), $i ), 'section' => 'goonj_videos', 'type' => 'url' ) );
		$wp_customize->add_setting( 'goonj_video_' . $i . '_title', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( 'goonj_video_' . $i . '_title', array( /* translators: %d: number */ 'label' => sprintf( __( 'Video %d — title', 'goonjtheme' ), $i ), 'section' => 'goonj_videos', 'type' => 'text' ) );
		$wp_customize->add_setting( 'goonj_video_' . $i . '_type', array( 'default' => 'student', 'sanitize_callback' => function ( $v ) { return 'tutor' === $v ? 'tutor' : 'student'; } ) );
		$wp_customize->add_control( 'goonj_video_' . $i . '_type', array( /* translators: %d: number */ 'label' => sprintf( __( 'Video %d — type', 'goonjtheme' ), $i ), 'section' => 'goonj_videos', 'type' => 'select', 'choices' => array( 'student' => __( 'Student learning session', 'goonjtheme' ), 'tutor' => __( 'Teacher performance / lesson', 'goonjtheme' ) ) ) );
		$wp_customize->add_setting( 'goonj_video_' . $i . '_teacher', array( 'default' => '', 'sanitize_callback' => 'absint' ) );
		$wp_customize->add_control( 'goonj_video_' . $i . '_teacher', array( /* translators: %d: number */ 'label' => sprintf( __( 'Video %d — teacher (also shows on their profile)', 'goonjtheme' ), $i ), 'section' => 'goonj_videos', 'type' => 'select', 'choices' => $teachers ) );
	}

	$wp_customize->add_section( 'goonj_reviews', array( 'title' => __( 'Student reviews', 'goonjtheme' ), 'panel' => 'goonj_panel', 'priority' => 3, 'description' => __( 'Copy real reviews from your Google Business Profile (with the reviewer’s first name). The section appears on the home page once at least one review is filled in.', 'goonjtheme' ) ) );
	for ( $i = 1; $i <= 6; $i++ ) {
		$wp_customize->add_setting( 'goonj_review_' . $i . '_name', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( 'goonj_review_' . $i . '_name', array( /* translators: %d: number */ 'label' => sprintf( __( 'Review %d — name', 'goonjtheme' ), $i ), 'section' => 'goonj_reviews', 'type' => 'text' ) );
		$wp_customize->add_setting( 'goonj_review_' . $i . '_course', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( 'goonj_review_' . $i . '_course', array( /* translators: %d: number */ 'label' => sprintf( __( 'Review %d — course (optional)', 'goonjtheme' ), $i ), 'section' => 'goonj_reviews', 'type' => 'text' ) );
		$wp_customize->add_setting( 'goonj_review_' . $i . '_text', array( 'default' => '', 'sanitize_callback' => 'sanitize_textarea_field' ) );
		$wp_customize->add_control( 'goonj_review_' . $i . '_text', array( /* translators: %d: number */ 'label' => sprintf( __( 'Review %d — text', 'goonjtheme' ), $i ), 'section' => 'goonj_reviews', 'type' => 'textarea' ) );
	}

	$wp_customize->add_section( 'goonj_tracking', array( 'title' => __( 'Tracking', 'goonjtheme' ), 'panel' => 'goonj_panel', 'priority' => 90 ) );
	$wp_customize->add_setting( 'goonj_ga4', array( 'default' => '', 'sanitize_callback' => function ( $v ) { return preg_match( '/^G-[A-Z0-9]+$/', trim( $v ) ) ? trim( $v ) : ''; } ) );
	$wp_customize->add_control( 'goonj_ga4', array( 'label' => __( 'Google Analytics 4 Measurement ID (G-XXXXXXX)', 'goonjtheme' ), 'description' => __( 'Tracks form submits, WhatsApp and call clicks as events. Leave empty if you use a plugin for analytics.', 'goonjtheme' ), 'section' => 'goonj_tracking', 'type' => 'text' ) );

	$wp_customize->add_section( 'goonj_social', array( 'title' => __( 'Social Links', 'goonjtheme' ), 'panel' => 'goonj_panel' ) );
	foreach ( array( 'instagram' => 'Instagram', 'youtube' => 'YouTube', 'facebook' => 'Facebook' ) as $key => $label ) {
		$wp_customize->add_setting( 'goonj_' . $key, array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control( 'goonj_' . $key, array( 'label' => $label . ' URL', 'section' => 'goonj_social', 'type' => 'url' ) );
	}

	$wp_customize->add_section( 'goonj_popup', array( 'title' => __( 'Instrument Popup', 'goonjtheme' ), 'panel' => 'goonj_panel' ) );
	$wp_customize->add_setting( 'goonj_popup_enabled', array( 'default' => 1, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( 'goonj_popup_enabled', array( 'label' => __( 'Auto-open popup once per visit (on exit intent, or after the delay)', 'goonjtheme' ), 'section' => 'goonj_popup', 'type' => 'checkbox' ) );
	$wp_customize->add_setting( 'goonj_popup_delay', array( 'default' => 35, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( 'goonj_popup_delay', array( 'label' => __( 'Delay before auto-open (seconds)', 'goonjtheme' ), 'section' => 'goonj_popup', 'type' => 'number' ) );
}
add_action( 'customize_register', 'goonj_customize_register' );
