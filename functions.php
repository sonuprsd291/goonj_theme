<?php
/**
 * Goonj Theme functions.
 *
 * @package goonjtheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GOONJ_VERSION', '1.0.3' );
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
 * Assets: one CSS + one deferred JS, fonts preconnected.
 */
function goonj_assets() {
	wp_enqueue_style( 'goonj-fonts', 'https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Manrope:wght@400;500;600;700&display=swap', array(), null );
	wp_enqueue_style( 'goonj-main', GOONJ_URI . '/assets/css/main.css', array(), filemtime( GOONJ_DIR . '/assets/css/main.css' ) );
	wp_enqueue_script( 'goonj-main', GOONJ_URI . '/assets/js/main.js', array(), filemtime( GOONJ_DIR . '/assets/js/main.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );

	// Block styles are only needed on regular pages/posts that use the editor.
	if ( is_front_page() || is_post_type_archive( array( 'course', 'instructor' ) ) || is_singular( array( 'course', 'instructor' ) ) ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'wp-block-library-theme' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
	}
}
add_action( 'wp_enqueue_scripts', 'goonj_assets', 20 );

function goonj_resource_hints( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'goonj_resource_hints', 10, 2 );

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
