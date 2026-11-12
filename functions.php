<?php
/**
 * Goonj Theme functions.
 *
 * @package goonjtheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GOONJ_VERSION', '1.3.0' );
define( 'GOONJ_DIR', get_template_directory() );
define( 'GOONJ_URI', get_template_directory_uri() );

require GOONJ_DIR . '/inc/helpers.php';
require GOONJ_DIR . '/inc/post-types.php';
require GOONJ_DIR . '/inc/meta-boxes.php';
require GOONJ_DIR . '/inc/settings.php';
require GOONJ_DIR . '/inc/enquiry.php';
require GOONJ_DIR . '/inc/seo.php';
require GOONJ_DIR . '/inc/content.php';
require GOONJ_DIR . '/inc/seed.php';

/**
 * Theme setup.
 */
function goonj_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 240, 'flex-width' => true, 'flex-height' => true ) );

	add_image_size( 'goonj-card', 640, 480, true );
	add_image_size( 'goonj-portrait', 600, 720, true );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'goonjtheme' ),
			'footer'  => __( 'Footer Menu', 'goonjtheme' ),
		)
	);
}
add_action( 'after_setup_theme', 'goonj_setup' );

/**
 * Use the minified build (tools/build.js) when present, unless SCRIPT_DEBUG is on.
 */
function goonj_asset( $rel ) {
	$min = preg_replace( '/\.(css|js)$/', '.min.$1', $rel );
	if ( ! ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) && file_exists( GOONJ_DIR . '/assets/' . $min ) ) {
		return GOONJ_URI . '/assets/' . $min;
	}
	return GOONJ_URI . '/assets/' . $rel;
}

function goonj_asset_ver( $rel ) {
	$min = preg_replace( '/\.(css|js)$/', '.min.$1', $rel );
	$file = file_exists( GOONJ_DIR . '/assets/' . $min ) ? $min : $rel;
	return (string) filemtime( GOONJ_DIR . '/assets/' . $file );
}

/**
 * Assets: one CSS + one deferred JS, fonts preconnected.
 */
function goonj_assets() {
	wp_enqueue_style( 'goonj-main', goonj_asset( 'css/main.css' ), array(), goonj_asset_ver( 'css/main.css' ) );
	$preset = goonj_style();
	wp_enqueue_style( 'goonj-preset', goonj_asset( 'css/preset-' . $preset . '.css' ), array( 'goonj-main' ), goonj_asset_ver( 'css/preset-' . $preset . '.css' ) );
	wp_enqueue_script( 'goonj-main', goonj_asset( 'js/main.js' ), array(), goonj_asset_ver( 'js/main.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );

	if ( is_front_page() ) {
		wp_enqueue_style( 'goonj-home', goonj_asset( 'css/home.css' ), array( 'goonj-preset' ), goonj_asset_ver( 'css/home.css' ) );
		wp_enqueue_script( 'goonj-home', goonj_asset( 'js/home.js' ), array(), goonj_asset_ver( 'js/home.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	}

	if ( ! is_user_logged_in() ) {
		wp_dequeue_style( 'dashicons' );
	}
	wp_dequeue_script( 'wp-embed' );

	// Block styles are only needed on regular pages/posts that use the editor.
	if ( is_front_page() || is_post_type_archive( array( 'course', 'instructor' ) ) || is_singular( array( 'course', 'instructor' ) ) ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'wp-block-library-theme' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
	}
}
add_action( 'wp_enqueue_scripts', 'goonj_assets', 20 );

/**
 * Active style preset (colours + fonts), chosen in Customize → Goonj Settings → Style.
 */
function goonj_style() {
	$style = get_theme_mod( 'goonj_style', 'gurukul' );
	return in_array( $style, array( 'gurukul', 'peacock', 'midnight', 'coral' ), true ) ? $style : 'gurukul';
}

function goonj_preload_font() {
	$files = array(
		'gurukul'  => 'plus-jakarta-sans-latin-wght-normal.woff2',
		'peacock'  => 'plus-jakarta-sans-latin-wght-normal.woff2',
		'midnight' => 'archivo-latin-wdth-normal.woff2',
		'coral'    => 'inter-latin-wght-normal.woff2',
	);
	printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( GOONJ_URI . '/assets/fonts/' . $files[ goonj_style() ] ) );
}
add_action( 'wp_head', 'goonj_preload_font', 1 );

/**
 * Remove front-end bloat.
 */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );

/**
 * Fallback menu when no menu is assigned.
 */
function goonj_fallback_menu() {
	$items = array(
		home_url( '/' )              => __( 'Home', 'goonjtheme' ),
		get_post_type_archive_link( 'course' )     => __( 'Courses', 'goonjtheme' ),
		get_post_type_archive_link( 'instructor' ) => __( 'Instructors', 'goonjtheme' ),
		home_url( '/about/' )        => __( 'About', 'goonjtheme' ),
		home_url( '/contact/' )      => __( 'Contact', 'goonjtheme' ),
	);
	echo '<ul class="nav__list">';
	foreach ( $items as $url => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}

/**
 * Show all courses on the archive, ordered by menu order.
 */
function goonj_archive_queries( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_post_type_archive( array( 'course', 'instructor' ) ) || $query->is_tax( 'course_category' ) ) {
		$query->set( 'posts_per_page', -1 );
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
	}
}
add_action( 'pre_get_posts', 'goonj_archive_queries' );
