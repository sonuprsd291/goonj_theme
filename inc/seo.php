<?php
/**
 * Lightweight SEO: meta description, Open Graph, JSON-LD.
 * Automatically steps aside when Yoast / Rank Math / SEOPress / AIOSEO is active.
 *
 * @package goonjtheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function goonj_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

function goonj_meta_description() {
	if ( is_front_page() ) {
		return __( 'Goonj The Guitar Gurukul — learn guitar, electric guitar, ukulele, keyboard, piano, vocals, music production, DJing and music theory. Online and offline classes, group or 1-on-1, with experienced mentors. Instruments provided.', 'goonjtheme' );
	}
	if ( is_singular( 'course' ) ) {
		$c    = goonj_course();
		$desc = get_the_excerpt() ? get_the_excerpt() : $c['tagline'];
		return sprintf( '%s at Goonj The Guitar Gurukul. %s', get_the_title(), $desc );
	}
	if ( is_singular() ) {
		$ex = get_the_excerpt();
		return $ex ? $ex : wp_trim_words( wp_strip_all_tags( get_post_field( 'post_content', get_the_ID() ) ), 28, '' );
	}
	if ( is_post_type_archive( 'course' ) ) {
		return __( 'Explore music courses at Goonj — guitar, keyboard, piano, ukulele, vocals, music production, DJ and theory. Group and individual classes, online and offline.', 'goonjtheme' );
	}
	if ( is_post_type_archive( 'instructor' ) ) {
		return __( 'Meet the Goonj mentors — certified, experienced musicians teaching guitar, vocals, keys, production and DJing.', 'goonjtheme' );
	}
	return get_bloginfo( 'description' );
}

function goonj_head_meta() {
	if ( goonj_seo_plugin_active() ) {
		return;
	}
	$desc  = wp_strip_all_tags( goonj_meta_description() );
	$title = wp_get_document_title();
	$url   = is_singular() ? get_permalink() : home_url( add_query_arg( array() ) );
	$img   = is_singular() && has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'large' ) : '';

	echo "\n";
	if ( $desc ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta property="og:type" content="%s">' . "\n", is_singular() && ! is_front_page() ? 'article' : 'website' );
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	if ( $img ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $img ) );
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}
add_action( 'wp_head', 'goonj_head_meta', 2 );

function goonj_theme_color() {
	echo '<meta name="theme-color" content="#16120f">' . "\n";
}
add_action( 'wp_head', 'goonj_theme_color', 1 );

function goonj_schema() {
	$data = null;

	if ( is_front_page() ) {
		$data = array(
			'@context'  => 'https://schema.org',
			'@type'     => 'MusicSchool',
			'name'      => get_bloginfo( 'name' ),
			'url'       => home_url( '/' ),
			'telephone' => array_values( array_filter( array( goonj_fmt_phone( goonj_opt( 'phone_1' ) ), goonj_fmt_phone( goonj_opt( 'phone_2' ) ) ) ) ),
			'email'     => goonj_opt( 'email' ),
		);
		if ( goonj_opt( 'address' ) ) {
			$data['address'] = goonj_opt( 'address' );
		}
		$same = array_values( array_filter( array( goonj_opt( 'instagram' ), goonj_opt( 'youtube' ), goonj_opt( 'facebook' ) ) ) );
		if ( $same ) {
			$data['sameAs'] = $same;
		}
	} elseif ( is_singular( 'course' ) ) {
		$c    = goonj_course();
		$data = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Course',
			'name'        => get_the_title(),
			'description' => wp_strip_all_tags( goonj_meta_description() ),
			'url'         => get_permalink(),
			'provider'    => array( '@type' => 'Organization', 'name' => get_bloginfo( 'name' ), 'sameAs' => home_url( '/' ) ),
		);
		$modes = array_filter( array( $c['online'] ? 'online' : '', $c['offline'] ? 'onsite' : '' ) );
		if ( $modes ) {
			$data['hasCourseInstance'] = array_map(
				function ( $m ) {
					return array( '@type' => 'CourseInstance', 'courseMode' => $m );
				},
				array_values( $modes )
			);
		}
		$price = 'levels' === $c['pricing_type'] && $c['levels'] ? $c['levels'][0]['price'] : $c['individual_price'];
		if ( $price ) {
			$data['offers'] = array( '@type' => 'Offer', 'category' => 'Paid', 'price' => (string) (int) $price, 'priceCurrency' => 'INR' );
		}
	}

	if ( $data ) {
		echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	}
}
add_action( 'wp_head', 'goonj_schema', 20 );
