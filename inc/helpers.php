<?php
/**
 * Helpers: settings access, formatting, icons, links.
 *
 * @package goonjtheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default contact settings (from client brief).
 */
function goonj_defaults() {
	return array(
		'phone_1'       => '9971504973',
		'phone_2'       => '8789543035',
		'whatsapp_1'    => '9971504973',
		'whatsapp_2'    => '8789543035',
		'email'         => 'tarunkudia123@gmail.com',
		'address'       => "Gali No. 5, Kh. No. 650, RZ-60, near Deep Medicos, opp. Sethi Saree Centre, Indra Park, Block R, Kailash Puri, Palam, New Delhi 110045",
		'hours'         => '',
		'map_embed'     => 'https://maps.google.com/maps?q=Goonj%20The%20Guitar%20Gurukul%2C%20Palam%2C%20Delhi&z=16&output=embed',
		'maps_url'      => 'https://www.google.com/maps/search/?api=1&query=Goonj+-The+Guitar+Gurukul+Palam+Delhi',
		'rating'        => '5.0',
		'reviews'       => '49',
		'lat'           => '28.594938',
		'lng'           => '77.097813',
		'areas'         => 'Palam, Kailash Puri, Indra Park, Mangal Bazar, Sadh Nagar, Raj Nagar, Mahavir Enclave, Sagarpur, Dabri, Dwarka',
		'instagram'     => '',
		'youtube'       => '',
		'facebook'      => '',
		'popup_enabled' => 1,
		'popup_delay'   => 35,
		'country_code'  => '91',
		'city'          => 'Palam, Delhi',
	);
}

/**
 * Get a theme setting (Customizer theme_mod with default).
 */
function goonj_opt( $key ) {
	$defaults = goonj_defaults();
	return get_theme_mod( 'goonj_' . $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

/**
 * WhatsApp link with optional prefilled text.
 */
function goonj_wa_link( $text = '', $which = 1 ) {
	$num = preg_replace( '/\D+/', '', goonj_opt( 'whatsapp_' . $which ) );
	if ( strlen( $num ) === 10 ) {
		$num = goonj_opt( 'country_code' ) . $num;
	}
	$url = 'https://wa.me/' . $num;
	if ( $text ) {
		$url .= '?text=' . rawurlencode( $text );
	}
	return $url;
}

function goonj_tel_link( $which = 1 ) {
	$num = preg_replace( '/\D+/', '', goonj_opt( 'phone_' . $which ) );
	return 'tel:+' . ( strlen( $num ) === 10 ? goonj_opt( 'country_code' ) . $num : $num );
}

/**
 * Format phone as 99715 04973.
 */
function goonj_fmt_phone( $num ) {
	$num = preg_replace( '/\D+/', '', $num );
	return strlen( $num ) === 10 ? '+91 ' . substr( $num, 0, 5 ) . ' ' . substr( $num, 5 ) : $num;
}

/**
 * Indian rupee formatting: 25000 -> ₹25,000.
 */
function goonj_inr( $amount ) {
	$amount = (string) (int) preg_replace( '/[^\d]/', '', (string) $amount );
	if ( '' === $amount || '0' === $amount ) {
		return '';
	}
	$last3 = substr( $amount, -3 );
	$rest  = substr( $amount, 0, -3 );
	if ( '' !== $rest ) {
		$rest  = preg_replace( '/\B(?=(\d{2})+(?!\d))/', ',', $rest );
		$last3 = ',' . $last3;
	}
	return '₹' . $rest . $last3;
}

/**
 * Course meta with defaults.
 */
function goonj_course( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$m       = function ( $k, $d = '' ) use ( $post_id ) {
		$v = get_post_meta( $post_id, '_goonj_' . $k, true );
		return ( '' === $v || null === $v ) ? $d : $v;
	};

	$levels = array();
	foreach ( preg_split( '/\r\n|\n/', (string) $m( 'levels' ) ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line ) );
		if ( count( $parts ) >= 3 && '' !== $parts[0] ) {
			$levels[] = array( 'name' => $parts[0], 'duration' => $parts[1], 'price' => $parts[2] );
		}
	}

	$instructors = $m( 'instructors', array() );
	$instructors = is_array( $instructors ) ? array_filter( array_map( 'absint', $instructors ) ) : array();

	return array(
		'tagline'          => $m( 'tagline' ),
		'icon'             => $m( 'icon', 'note' ),
		'pricing_type'     => $m( 'pricing_type', 'class' ),
		'group_price'      => $m( 'group_price' ),
		'group_size'       => $m( 'group_size', 4 ),
		'group_unit'       => $m( 'group_unit', 'per month' ),
		'individual_price' => $m( 'individual_price' ),
		'individual_unit'  => $m( 'individual_unit', 'per class' ),
		'levels'           => $levels,
		'online'           => (bool) $m( 'online', 1 ),
		'offline'          => (bool) $m( 'offline', 1 ),
		'instrument'       => (bool) $m( 'instrument', 1 ),
		'highlights'       => array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\n/', (string) $m( 'highlights' ) ) ) ) ),
		'instructors'      => $instructors,
		'keyword'          => $m( 'keyword', get_the_title( $post_id ) ),
		'faqs'             => goonj_parse_faqs( $m( 'faqs' ) ),
	);
}

/**
 * Lowest visible price string for cards: "From ₹650 / class".
 */
function goonj_price_from( $c ) {
	if ( 'levels' === $c['pricing_type'] && $c['levels'] ) {
		$min = min( array_map( function ( $l ) { return (int) preg_replace( '/\D/', '', $l['price'] ); }, $c['levels'] ) );
		return array( 'label' => __( 'From', 'goonjtheme' ), 'value' => goonj_inr( $min ), 'unit' => '' );
	}
	if ( 'class' === $c['pricing_type'] && $c['individual_price'] ) {
		return array( 'label' => __( '1-on-1', 'goonjtheme' ), 'value' => goonj_inr( $c['individual_price'] ), 'unit' => '/ ' . str_replace( 'per ', '', $c['individual_unit'] ) );
	}
	return array( 'label' => '', 'value' => __( 'Enquire', 'goonjtheme' ), 'unit' => __( 'for pricing', 'goonjtheme' ) );
}

/**
 * Instructor meta.
 */
function goonj_instructor( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	return array(
		'role'        => get_post_meta( $post_id, '_goonj_role', true ),
		'experience'  => get_post_meta( $post_id, '_goonj_experience', true ),
		'credentials' => array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\n/', (string) get_post_meta( $post_id, '_goonj_credentials', true ) ) ) ) ),
	);
}

/**
 * Courses an instructor teaches.
 */
function goonj_instructor_courses( $instructor_id ) {
	$out = array();
	$q   = get_posts( array( 'post_type' => 'course', 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
	foreach ( $q as $p ) {
		$c = goonj_course( $p->ID );
		if ( in_array( (int) $instructor_id, $c['instructors'], true ) ) {
			$out[] = $p;
		}
	}
	return $out;
}

/**
 * Initials avatar for instructors without a photo.
 */
function goonj_avatar( $post_id, $size = 'goonj-portrait' ) {
	if ( has_post_thumbnail( $post_id ) ) {
		return get_the_post_thumbnail( $post_id, $size, array( 'loading' => 'lazy', 'decoding' => 'async' ) );
	}
	$name     = get_the_title( $post_id );
	$clean    = trim( preg_replace( '/^DJ\s+/i', '', $name ) );
	$words    = preg_split( '/\s+/', $clean );
	$initials = strtoupper( substr( $words[0], 0, 1 ) . ( isset( $words[1] ) ? substr( $words[1], 0, 1 ) : '' ) );
	return '<span class="avatar-fallback" aria-hidden="true"><span>' . esc_html( $initials ) . '</span></span>';
}

/**
 * Inline SVG icons (stroke-based, inherit currentColor).
 */
function goonj_icon( $name, $class = 'icon' ) {
	$p = array(
		'guitar'          => '<path d="M14.5 9.5 20 4"/><path d="m18 2 4 4"/><path d="M11.7 8.3a4 4 0 0 0-5.6.6 3 3 0 0 1-2.2 1.1A3 3 0 0 0 2 15.6l6.4 6.4a3 3 0 0 0 5.6-1.9 3 3 0 0 1 1.1-2.2 4 4 0 0 0 .6-5.6"/><circle cx="10" cy="14" r="1.6"/><path d="m6.5 13.5 4 4"/>',
		'electric-guitar' => '<path d="M14.5 9.5 20 4"/><path d="m18 2 4 4"/><path d="M12.5 7.5 9 9l-1-3-3 3 1.5 2.5L3 13l3 3 2-1 1 2 2 4 3-3-1-3 3-1.5 1.5-1.5-2-3"/><circle cx="10.5" cy="13.5" r="1.3"/>',
		'ukulele'         => '<path d="M15 9 21 3"/><path d="m19 1 4 4"/><path d="M12.6 8.4a3.4 3.4 0 0 0-4.8 0 2 2 0 0 1-1.6.6 3 3 0 0 0-2.6 5l3.4 3.4a3 3 0 0 0 5-2.6 2 2 0 0 1 .6-1.6 3.4 3.4 0 0 0 0-4.8z"/><circle cx="9.5" cy="12.5" r="1.3"/>',
		'keyboard'        => '<rect x="2" y="6" width="20" height="12" rx="2"/><path d="M6 6v7M10 6v7M14 6v7M18 6v7"/><path d="M2 13h20"/>',
		'piano'           => '<path d="M4 20V9a6 6 0 0 1 6-6h4a6 6 0 0 1 6 6v11z"/><path d="M4 14h16"/><path d="M8 14v6M12 14v6M16 14v6"/>',
		'production'      => '<path d="M3 14v-2a9 9 0 0 1 18 0v2"/><rect x="2" y="14" width="5" height="7" rx="1.5"/><rect x="17" y="14" width="5" height="7" rx="1.5"/>',
		'dj'              => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3"/><path d="M12 3a9 9 0 0 1 9 9"/><path d="m17 17 3 3"/>',
		'vocal'           => '<rect x="9" y="2" width="6" height="12" rx="3"/><path d="M5 11a7 7 0 0 0 14 0"/><path d="M12 18v4M8 22h8"/>',
		'theory'          => '<path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/>',
		'note'            => '<path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/>',
		'whatsapp'        => '<path d="M3 21l1.6-4.8A8.5 8.5 0 1 1 8 19.4z"/><path d="M9 9.5c0 3 2.5 5.5 5.5 5.5l1.5-1.5-2-1-1 1a4 4 0 0 1-2.5-2.5l1-1-1-2z"/>',
		'phone'           => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/>',
		'mail'            => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>',
		'pin'             => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
		'clock'           => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
		'arrow'           => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'check'           => '<path d="M20 6 9 17l-5-5"/>',
		'close'           => '<path d="M18 6 6 18M6 6l12 12"/>',
		'menu'            => '<path d="M3 7h18M3 12h18M3 17h18"/>',
		'users'           => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/>',
		'user'            => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
		'globe'           => '<circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20 15 15 0 0 1 0-20z"/>',
		'studio'          => '<path d="M3 21h18M5 21V8l7-5 7 5v13"/><path d="M10 21v-6h4v6"/>',
		'link'            => '<path d="M10 13a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7"/><path d="M14 11a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"/>',
		'star'            => '<path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>',
		'directions'      => '<path d="M21.7 11.3 12.7 2.3a1 1 0 0 0-1.4 0l-9 9a1 1 0 0 0 0 1.4l9 9a1 1 0 0 0 1.4 0l9-9a1 1 0 0 0 0-1.4z"/><path d="M8 12h6M12 9l3 3-3 3"/>',
		'award'           => '<circle cx="12" cy="8" r="6"/><path d="M15.5 13 17 22l-5-3-5 3 1.5-9"/>',
		'instagram'       => '<rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".8"/>',
		'youtube'         => '<path d="M22.5 6.4a2.8 2.8 0 0 0-2-2C18.8 4 12 4 12 4s-6.8 0-8.5.4a2.8 2.8 0 0 0-2 2A29 29 0 0 0 1 12a29 29 0 0 0 .5 5.6 2.8 2.8 0 0 0 2 2C5.2 20 12 20 12 20s6.8 0 8.5-.4a2.8 2.8 0 0 0 2-2A29 29 0 0 0 23 12a29 29 0 0 0-.5-5.6z"/><path d="m10 15 5-3-5-3z"/>',
		'facebook'        => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
	);
	$inner = isset( $p[ $name ] ) ? $p[ $name ] : $p['note'];
	return '<svg class="' . esc_attr( $class ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $inner . '</svg>';
}

/**
 * Allowed tags for echoing our own SVG icons.
 */
function goonj_svg_kses() {
	$common = array( 'd' => true, 'cx' => true, 'cy' => true, 'r' => true, 'x' => true, 'y' => true, 'width' => true, 'height' => true, 'rx' => true );
	return array(
		'svg'    => array( 'class' => true, 'viewbox' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-linecap' => true, 'stroke-linejoin' => true, 'aria-hidden' => true, 'focusable' => true ),
		'path'   => $common,
		'circle' => $common,
		'rect'   => $common,
	);
}

function goonj_e_icon( $name, $class = 'icon' ) {
	echo wp_kses( goonj_icon( $name, $class ), goonj_svg_kses() );
}

/**
 * Page URL by slug, with fallback.
 */
function goonj_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/**
 * All courses (cached per request).
 */
function goonj_all_courses() {
	static $cache = null;
	if ( null === $cache ) {
		$cache = get_posts( array( 'post_type' => 'course', 'numberposts' => -1, 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ) ) );
	}
	return $cache;
}

/**
 * Instruments list for the popup (course titles flagged instrument-provided).
 */
function goonj_instrument_options() {
	$out = array();
	foreach ( goonj_all_courses() as $p ) {
		$c = goonj_course( $p->ID );
		if ( $c['instrument'] ) {
			$out[] = get_the_title( $p );
		}
	}
	return $out;
}

/**
 * " in {City}" when a city is set in Customizer, else "".
 */
function goonj_loc( $format = ' in %s' ) {
	$city = trim( (string) goonj_opt( 'city' ) );
	return $city ? sprintf( $format, $city ) : '';
}

/**
 * Parse FAQ textarea: blocks separated by blank lines; first line = question, rest = answer.
 */
function goonj_parse_faqs( $raw ) {
	$out = array();
	foreach ( preg_split( '/\R\s*\R/', trim( (string) $raw ) ) as $block ) {
		$lines = preg_split( '/\R/', trim( $block ), 2 );
		if ( count( $lines ) === 2 && trim( $lines[0] ) && trim( $lines[1] ) ) {
			$out[] = array( 'q' => trim( $lines[0] ), 'a' => trim( $lines[1] ) );
		}
	}
	return $out;
}

/**
 * Build FAQ textarea string from array( array( q, a ) ).
 */
function goonj_faqs_to_text( $faqs ) {
	return implode( "\n\n", array_map( function ( $f ) { return $f[0] . "\n" . $f[1]; }, $faqs ) );
}

/**
 * Render FAQ list (details/summary).
 */
function goonj_render_faqs( $faqs ) {
	if ( ! $faqs ) {
		return;
	}
	echo '<div class="faq">';
	foreach ( $faqs as $f ) {
		printf( '<details><summary>%s</summary><p>%s</p></details>', esc_html( $f['q'] ), wp_kses_post( $f['a'] ) );
	}
	echo '</div>';
}

/**
 * Home page FAQs (also output as FAQPage schema).
 */
function goonj_home_faqs() {
	return array(
		array( 'q' => 'Are your music classes online or offline?', 'a' => 'Both. Every course — guitar, electric guitar, ukulele, keyboard, piano, vocals, music production, DJ and music theory — is available at our studio and as live online classes.' ),
		array( 'q' => 'I don’t have an instrument. Can I still join?', 'a' => 'Yes. Tell us what you want to learn and your budget, and we’ll help you find the best instrument for you.' ),
		array( 'q' => 'What are the fees for guitar classes?', 'a' => 'Group guitar classes are ₹3,000 per month in a batch of 4 students. Individual (1-on-1) guitar classes are ₹750 per class.' ),
		array( 'q' => 'What is the difference between group and individual classes?', 'a' => 'Group classes have a maximum of 4 students and are the most affordable way to learn. Individual classes give you the mentor’s full attention and a fully personalised plan.' ),
		array( 'q' => 'How long is the DJ course and what does it cost?', 'a' => 'The DJ course has three levels: Beginner (1 month, ₹25,000), Intermediate (2 months, ₹35,000) and Advanced (2.5 months, ₹45,000).' ),
		array( 'q' => 'I’m a complete beginner. Is that okay?', 'a' => 'Absolutely. Most of our students start from zero. Your mentor begins at your level and builds up step by step.' ),
		array( 'q' => 'Do you teach classical singing?', 'a' => 'Yes. We offer classical vocals as well as Western vocals, taught by experienced vocal mentors.' ),
		array( 'q' => 'Who are the instructors?', 'a' => 'Our mentors include Tarun Kudia (Rockschool London certified guitarist), Mayank Shanker (Gandharva Mahavidyalaya graduate, 300+ students), Malay Biswas (8 years, students across India) and DJ RudeFlex (Rishabh), who has managed celebrity events.' ),
	);
}

/**
 * Google rating badge.
 */
function goonj_rating_badge( $variant = '' ) {
	$rating  = goonj_opt( 'rating' );
	$reviews = (int) goonj_opt( 'reviews' );
	if ( ! $rating || ! $reviews ) {
		return;
	}
	printf(
		'<a class="rating-badge%1$s" href="%2$s" target="_blank" rel="noopener"><span class="rating-badge__g" aria-hidden="true">G</span><span class="rating-badge__stars" aria-hidden="true">★★★★★</span><strong>%3$s</strong><span>%4$s</span></a>',
		$variant ? ' rating-badge--' . esc_attr( $variant ) : '',
		esc_url( goonj_opt( 'maps_url' ) ),
		esc_html( $rating ),
		/* translators: %d: number of reviews */
		esc_html( sprintf( _n( '%d Google review', '%d Google reviews', $reviews, 'goonjtheme' ), $reviews ) )
	);
}

/**
 * Nearby areas list.
 */
function goonj_areas() {
	return array_values( array_filter( array_map( 'trim', explode( ',', (string) goonj_opt( 'areas' ) ) ) ) );
}

/**
 * Photo slots (set in Customize → Goonj Settings → Photos).
 */
function goonj_photo_slots() {
	return array(
		'hero_1'   => array( __( 'Hero — main photo (portrait)', 'goonjtheme' ), 'guitar', __( 'A class in progress', 'goonjtheme' ) ),
		'hero_2'   => array( __( 'Hero — small photo (square)', 'goonjtheme' ), 'keyboard', __( 'Keys at the studio', 'goonjtheme' ) ),
		'studio_1' => array( __( 'Studio gallery 1 (large)', 'goonjtheme' ), 'guitar', __( 'The practice room', 'goonjtheme' ) ),
		'studio_2' => array( __( 'Studio gallery 2', 'goonjtheme' ), 'vocal', __( 'Where every class happens', 'goonjtheme' ) ),
		'studio_3' => array( __( 'Studio gallery 3 (replaces the logo tile)', 'goonjtheme' ), 'dj', __( 'In class', 'goonjtheme' ) ),
		'about'    => array( __( 'About — background behind गूंज', 'goonjtheme' ), 'note', '' ),
	);
}

/**
 * Output a photo slot, or a designed placeholder tile when no photo is set.
 */
/**
 * Photos bundled with the theme (from the client), used until a slot gets its own upload.
 */
function goonj_default_photos() {
	return array(
		'hero_1'   => array( 'class-guitar', 'Guitar class at Goonj The Guitar Gurukul' ),
		'hero_2'   => array( 'studio-corner', 'Guitar and amp in the Goonj studio' ),
		'studio_1' => array( 'studio-wide', 'The Goonj practice room in Palam, Delhi' ),
		'studio_2' => array( 'studio-front', 'Guitar, amp and rock legends on the studio wall' ),
	);
}

function goonj_photo( $slot, $size = 'large', $class = '', $eager = false ) {
	$slots = goonj_photo_slots();
	$cfg   = isset( $slots[ $slot ] ) ? $slots[ $slot ] : array( '', 'note', '' );
	$id    = (int) get_theme_mod( 'goonj_img_' . $slot );
	$load  = $eager ? 'eager' : 'lazy';
	if ( $id && wp_attachment_is_image( $id ) ) {
		$alt = get_post_meta( $id, '_wp_attachment_image_alt', true );
		echo wp_get_attachment_image( $id, $size, false, array( 'class' => trim( 'photo ' . $class ), 'loading' => $load, 'decoding' => 'async', 'alt' => $alt ? $alt : $cfg[2] ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		return;
	}
	$defaults = goonj_default_photos();
	if ( isset( $defaults[ $slot ] ) ) {
		$base = GOONJ_URI . '/assets/img/' . $defaults[ $slot ][0];
		$dim = goonj_photo_dims( $defaults[ $slot ][0] );
		printf(
			'<img class="%1$s" src="%2$s-720.webp" srcset="%2$s-400.webp 400w, %2$s-560.webp 560w, %2$s-720.webp 720w" sizes="(max-width: 720px) 90vw, 45vw" width="%5$d" height="%6$d" alt="%3$s" loading="%4$s" decoding="async"%7$s>',
			esc_attr( trim( 'photo ' . $class ) ),
			esc_url( $base ),
			esc_attr( $defaults[ $slot ][1] ),
			esc_attr( $load ),
			(int) $dim[0],
			(int) $dim[1],
			$eager ? ' fetchpriority="high"' : ''
		);
		return;
	}
	echo '<span class="' . esc_attr( trim( 'photo photo--ph ' . $class ) ) . '" aria-hidden="true">';
	echo '<span class="photo__strings"></span>';
	goonj_e_icon( $cfg[1], 'icon photo__icon' );
	if ( current_user_can( 'customize' ) ) {
		echo '<span class="photo__admin">' . esc_html__( 'Add photo: Customize → Goonj Settings → Photos', 'goonjtheme' ) . '</span>';
	}
	echo '</span>';
}

function goonj_has_photo( $slot, $include_default = true ) {
	$id = (int) get_theme_mod( 'goonj_img_' . $slot );
	if ( $id && wp_attachment_is_image( $id ) ) {
		return true;
	}
	return $include_default && isset( goonj_default_photos()[ $slot ] );
}

/**
 * Brand logo image (light version for dark backgrounds).
 */
function goonj_logo_img( $variant = 'light', $type = 'header', $class = '' ) {
	$file = 'logo' . ( 'light' === $variant ? '-light' : '' ) . ( 'header' === $type ? '-header' : '' ) . '.png';
	$dims = 'header' === $type ? array( 220, 140 ) : array( 400, 315 );
	printf(
		'<img class="%s" src="%s" width="%d" height="%d" alt="%s" decoding="async"%s>',
		esc_attr( $class ),
		esc_url( GOONJ_URI . '/assets/img/' . $file ),
		(int) $dims[0],
		(int) $dims[1],
		esc_attr__( 'Goonj The Guitar Gurukul', 'goonjtheme' ),
		'header' === $type ? ' fetchpriority="high"' : ' loading="lazy"'
	);
}

/**
 * Where "Book a class" buttons point on the current page.
 */
function goonj_book_url() {
	if ( is_front_page() ) {
		return '#book';
	}
	if ( is_singular( 'course' ) ) {
		return '#enquiry';
	}
	return goonj_page_url( 'contact' ) . '#enquiry';
}

/**
 * Real student reviews entered in Customize → Goonj Settings → Reviews.
 */
function goonj_reviews() {
	$out = array();
	for ( $i = 1; $i <= 6; $i++ ) {
		$text = trim( (string) get_theme_mod( 'goonj_review_' . $i . '_text' ) );
		$name = trim( (string) get_theme_mod( 'goonj_review_' . $i . '_name' ) );
		if ( $text && $name ) {
			$out[] = array( 'text' => $text, 'name' => $name, 'course' => trim( (string) get_theme_mod( 'goonj_review_' . $i . '_course' ) ) );
		}
	}
	return $out;
}

/**
 * Google Map behind a click-to-load facade (saves ~600 KB of map scripts on page load).
 */
function goonj_map( $class = '' ) {
	$src = goonj_opt( 'map_embed' );
	if ( ! $src ) {
		return;
	}
	?>
	<div class="map-facade <?php echo esc_attr( $class ); ?>" data-map="<?php echo esc_url( $src ); ?>">
		<span class="map-facade__grid" aria-hidden="true"></span>
		<span class="map-facade__pin" aria-hidden="true"><?php goonj_e_icon( 'pin' ); ?></span>
		<span class="map-facade__label"><?php echo esc_html( 'Goonj The Guitar Gurukul' . goonj_loc( ', %s' ) ); ?></span>
		<span class="map-facade__actions">
			<button type="button" class="btn btn--dark btn--sm" data-map-load><?php esc_html_e( 'Show map', 'goonjtheme' ); ?></button>
			<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( goonj_opt( 'maps_url' ) ); ?>" target="_blank" rel="noopener"><?php goonj_e_icon( 'directions' ); ?> <?php esc_html_e( 'Directions', 'goonjtheme' ); ?></a>
		</span>
	</div>
	<?php
}

/**
 * Default photo for a course (until it has its own featured image).
 */
function goonj_course_photo( $icon ) {
	$map = array(
		'guitar'          => 'class-guitar',
		'electric-guitar' => 'studio-corner',
		'ukulele'         => 'class-guitar',
		'theory'          => 'studio-front',
		'keyboard'        => 'studio-wide',
		'piano'           => 'studio-wide',
		'vocal'           => 'studio-front',
		'production'      => 'studio-corner',
		'dj'              => 'studio-front',
	);
	return isset( $map[ $icon ] ) ? $map[ $icon ] : 'studio-wide';
}

/**
 * Default photo for a blog post without a featured image.
 */
function goonj_post_photo( $post_id ) {
	$pool = array( 'class-guitar', 'studio-wide', 'studio-corner', 'studio-front' );
	return $pool[ $post_id % count( $pool ) ];
}

/**
 * Pixel size of bundled photos (720px variant), for width/height attributes.
 */
function goonj_photo_dims( $base ) {
	$dims = array(
		'class-guitar'  => array( 720, 960 ),
		'studio-wide'   => array( 720, 960 ),
		'studio-front'  => array( 720, 960 ),
		'studio-corner' => array( 450, 450 ),
	);
	return isset( $dims[ $base ] ) ? $dims[ $base ] : array( 720, 960 );
}

/**
 * Bundled photo by name (page heroes, blog fallbacks, about page).
 */
function goonj_stock( $base, $alt = '', $class = '', $eager = false, $sizes = '(max-width: 720px) 90vw, 40vw' ) {
	$url = GOONJ_URI . '/assets/img/' . $base;
	$dim = goonj_photo_dims( $base );
	printf(
		'<img class="%1$s" src="%2$s-720.webp" srcset="%2$s-400.webp 400w, %2$s-560.webp 560w, %2$s-720.webp 720w" sizes="%3$s" width="%4$d" height="%5$d" alt="%6$s" decoding="async" loading="%7$s"%8$s>',
		esc_attr( trim( 'photo ' . $class ) ),
		esc_url( $url ),
		esc_attr( $sizes ),
		(int) $dim[0],
		(int) $dim[1],
		esc_attr( $alt ),
		$eager ? 'eager' : 'lazy',
		$eager ? ' fetchpriority="high"' : ''
	);
}

/**
 * YouTube ID (and whether it is a Short) from any YouTube URL.
 */
function goonj_youtube_id( $url ) {
	if ( preg_match( '~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/|v/))([A-Za-z0-9_-]{11})~', (string) $url, $m ) ) {
		return array( 'id' => $m[1], 'short' => false !== strpos( $url, '/shorts/' ) );
	}
	return null;
}

/**
 * Videos from Customizer. Optional filter by teacher ID.
 */
function goonj_videos( $teacher_id = 0 ) {
	$out = array();
	for ( $i = 1; $i <= 8; $i++ ) {
		$yt = goonj_youtube_id( get_theme_mod( 'goonj_video_' . $i . '_url' ) );
		if ( ! $yt ) {
			continue;
		}
		$t = (int) get_theme_mod( 'goonj_video_' . $i . '_teacher' );
		if ( $teacher_id && $t !== (int) $teacher_id ) {
			continue;
		}
		$out[] = array(
			'id'      => $yt['id'],
			'short'   => $yt['short'],
			'title'   => get_theme_mod( 'goonj_video_' . $i . '_title' ) ? get_theme_mod( 'goonj_video_' . $i . '_title' ) : __( 'Goonj class video', 'goonjtheme' ),
			'type'    => 'tutor' === get_theme_mod( 'goonj_video_' . $i . '_type' ) ? 'tutor' : 'student',
			'teacher' => $t ? get_the_title( $t ) : '',
		);
	}
	return $out;
}

/**
 * Click-to-play YouTube tile (no YouTube scripts until play is pressed).
 */
function goonj_video_tile( $v, $class = '' ) {
	$thumb = 'https://i.ytimg.com/vi/' . $v['id'] . '/' . ( $v['short'] ? 'oar2.jpg' : 'hqdefault.jpg' );
	?>
	<figure class="vid <?php echo $v['short'] ? 'vid--short' : ''; ?> <?php echo esc_attr( $class ); ?>" data-video="<?php echo esc_attr( $v['id'] ); ?>" data-type="<?php echo esc_attr( $v['type'] ); ?>">
		<button type="button" class="vid__play" data-video-play aria-label="<?php echo esc_attr( sprintf( /* translators: %s: title */ __( 'Play video: %s', 'goonjtheme' ), $v['title'] ) ); ?>">
			<img class="vid__thumb" src="<?php echo esc_url( $thumb ); ?>" alt="" loading="lazy" decoding="async" onerror="if(this.dataset.f){this.style.display='none'}else{this.dataset.f=1;this.src='https://i.ytimg.com/vi/<?php echo esc_attr( $v['id'] ); ?>/hqdefault.jpg'}">
			<span class="vid__pick" aria-hidden="true"><svg viewBox="0 0 24 26"><path d="M12 1C18.6 1 23 3.6 23 8.2 23 14.4 16.6 22.6 12 25 7.4 22.6 1 14.4 1 8.2 1 3.6 5.4 1 12 1z"/><path class="vid__tri" d="M9.5 7.5v9l7-4.5z"/></svg></span>
			<span class="vid__tag"><?php echo esc_html( 'tutor' === $v['type'] ? __( 'Teacher', 'goonjtheme' ) : __( 'Student session', 'goonjtheme' ) ); ?></span>
		</button>
		<figcaption>
			<strong><?php echo esc_html( $v['title'] ); ?></strong>
			<?php if ( $v['teacher'] ) : ?><span><?php echo esc_html( 'with ' . $v['teacher'] ); ?></span><?php endif; ?>
		</figcaption>
	</figure>
	<?php
}
