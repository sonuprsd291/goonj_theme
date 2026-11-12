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
		return sprintf( 'Guitar, keyboard, piano, ukulele, singing, DJ and music production classes%s at Goonj The Guitar Gurukul. Online & offline, group (₹3,000/month) or 1-on-1. Certified mentors. Help choosing your instrument.', goonj_loc() );
	}
	if ( is_singular( 'course' ) ) {
		$c    = goonj_course();
		$price = goonj_price_from( $c );
		$fee   = 'class' === $c['pricing_type'] ? sprintf( ' Group %s/month or 1-on-1 %s/class.', goonj_inr( $c['group_price'] ), goonj_inr( $c['individual_price'] ) ) : ( 'levels' === $c['pricing_type'] ? sprintf( ' Fees from %s.', $price['value'] ) : '' );
		return sprintf( '%s%s at Goonj The Guitar Gurukul — online & offline.%s %s', $c['keyword'], goonj_loc(), $fee, $c['tagline'] );
	}
	if ( is_page( 'contact' ) ) {
		return sprintf( 'Contact Goonj The Guitar Gurukul%s — call or WhatsApp %s, visit the studio, or book your first guitar, keyboard, vocal or DJ class online.', goonj_loc( ', %s' ), goonj_fmt_phone( goonj_opt( 'phone_1' ) ) );
	}
	if ( is_page( 'about' ) ) {
		return sprintf( 'About Goonj The Guitar Gurukul%s: a small music school with certified mentors, batches of four and online or studio classes in guitar, keys, vocals, production and DJing.', goonj_loc( ' in %s' ) );
	}
	if ( is_home() ) {
		return 'Guides on learning guitar, keyboard, singing, DJing and music production from the teachers at Goonj The Guitar Gurukul.';
	}
	if ( is_singular() ) {
		$ex = get_the_excerpt();
		return $ex ? $ex : wp_trim_words( wp_strip_all_tags( get_post_field( 'post_content', get_the_ID() ) ), 28, '' );
	}
	if ( is_post_type_archive( 'course' ) ) {
		return sprintf( 'All music courses and fees%s — guitar, electric guitar, ukulele, keyboard, piano, vocals, music production, DJ and music theory. Group and 1-on-1, online and offline.', goonj_loc() );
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
			'description' => wp_strip_all_tags( goonj_meta_description() ),
		);
		if ( goonj_opt( 'city' ) ) {
			$data['areaServed'] = goonj_opt( 'city' );
		}
		$data['alternateName'] = 'गूंज - द गिटार गुरुकुल';
		if ( goonj_opt( 'address' ) ) {
			$data['address'] = array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => 'Gali No. 5, Kh. No. 650, RZ-60, Indra Park, Block R, Kailash Puri, Palam',
				'addressLocality' => 'New Delhi',
				'addressRegion'   => 'Delhi',
				'postalCode'      => '110045',
				'addressCountry'  => 'IN',
			);
			if ( false === strpos( goonj_opt( 'address' ), '110045' ) ) {
				$data['address'] = goonj_opt( 'address' );
			}
		}
		if ( goonj_opt( 'lat' ) && goonj_opt( 'lng' ) ) {
			$data['geo'] = array( '@type' => 'GeoCoordinates', 'latitude' => (float) goonj_opt( 'lat' ), 'longitude' => (float) goonj_opt( 'lng' ) );
		}
		if ( goonj_opt( 'maps_url' ) ) {
			$data['hasMap'] = goonj_opt( 'maps_url' );
		}
		$data['priceRange'] = '₹₹';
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

/**
 * Keyword-focused <title> tags (skipped when an SEO plugin is active).
 */
function goonj_document_title( $parts ) {
	if ( goonj_seo_plugin_active() ) {
		return $parts;
	}
	$brand = 'Goonj The Guitar Gurukul';
	if ( is_front_page() ) {
		return array( 'title' => sprintf( 'Guitar & Music Classes%s — Online & Offline', goonj_loc() ), 'site' => $brand );
	}
	if ( is_singular( 'course' ) ) {
		$c = goonj_course();
		return array( 'title' => sprintf( '%s%s — Fees, Online & Offline', $c['keyword'], goonj_loc() ), 'site' => $brand );
	}
	if ( is_post_type_archive( 'course' ) ) {
		return array( 'title' => sprintf( 'Music Courses & Fees%s', goonj_loc() ), 'site' => $brand );
	}
	if ( is_post_type_archive( 'instructor' ) ) {
		return array( 'title' => 'Music Teachers & Mentors', 'site' => $brand );
	}
	if ( is_singular( 'instructor' ) ) {
		$i = goonj_instructor();
		return array( 'title' => get_the_title() . ( $i['role'] ? ' — ' . $i['role'] . ' Teacher' : '' ), 'site' => $brand );
	}
	if ( is_page( 'contact' ) ) {
		return array( 'title' => sprintf( 'Contact & Admissions%s', goonj_loc() ), 'site' => $brand );
	}
	if ( is_page( 'about' ) ) {
		return array( 'title' => 'About Us — Music School & Guitar Gurukul', 'site' => $brand );
	}
	if ( is_home() ) {
		return array( 'title' => 'Music Learning Blog — Guitar, Singing, DJ Tips', 'site' => $brand );
	}
	return $parts;
}
add_filter( 'document_title_parts', 'goonj_document_title' );

/**
 * FAQPage + BreadcrumbList schema.
 */
function goonj_schema_extra() {
	$graphs = array();
	$faqs   = array();
	if ( is_front_page() ) {
		$faqs = goonj_home_faqs();
	} elseif ( is_singular( 'course' ) ) {
		$faqs = goonj_course()['faqs'];
	}
	if ( $faqs ) {
		$graphs[] = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => array_map(
				function ( $f ) {
					return array( '@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_strip_all_tags( $f['a'] ) ) );
				},
				$faqs
			),
		);
	}
	$crumbs = array();
	if ( is_singular( 'course' ) ) {
		$crumbs = array( array( 'Home', home_url( '/' ) ), array( 'Courses', get_post_type_archive_link( 'course' ) ), array( get_the_title(), get_permalink() ) );
	} elseif ( is_singular( 'instructor' ) ) {
		$crumbs = array( array( 'Home', home_url( '/' ) ), array( 'Instructors', get_post_type_archive_link( 'instructor' ) ), array( get_the_title(), get_permalink() ) );
	} elseif ( is_singular( 'post' ) && get_option( 'page_for_posts' ) ) {
		$crumbs = array( array( 'Home', home_url( '/' ) ), array( 'Blog', get_permalink( get_option( 'page_for_posts' ) ) ), array( get_the_title(), get_permalink() ) );
	}
	if ( $crumbs ) {
		$graphs[] = array(
			'@context'        => 'https://schema.org',
			'@type'           => 'BreadcrumbList',
			'itemListElement' => array_map(
				function ( $c, $i ) {
					return array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1] );
				},
				$crumbs,
				array_keys( $crumbs )
			),
		);
	}
	if ( is_singular( 'post' ) ) {
		$graphs[] = array(
			'@context'      => 'https://schema.org',
			'@type'         => 'Article',
			'headline'      => get_the_title(),
			'datePublished' => get_the_date( 'c' ),
			'dateModified'  => get_the_modified_date( 'c' ),
			'author'        => array( '@type' => 'Organization', 'name' => 'Goonj The Guitar Gurukul' ),
			'publisher'     => array( '@type' => 'Organization', 'name' => 'Goonj The Guitar Gurukul' ),
			'mainEntityOfPage' => get_permalink(),
		);
	}
	foreach ( $graphs as $g ) {
		echo '<script type="application/ld+json">' . wp_json_encode( $g, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	}
}
add_action( 'wp_head', 'goonj_schema_extra', 21 );

/**
 * GA4 (optional, set in Customizer → Tracking).
 */
function goonj_ga4() {
	$id = get_theme_mod( 'goonj_ga4' );
	if ( ! $id || is_user_logged_in() ) {
		return;
	}
	printf( '<script async src="https://www.googletagmanager.com/gtag/js?id=%s"></script>' . "\n", esc_attr( $id ) );
	printf( "<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','%s');</script>\n", esc_js( $id ) );
}
add_action( 'wp_head', 'goonj_ga4', 5 );
