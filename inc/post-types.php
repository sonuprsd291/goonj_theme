<?php
/**
 * Custom post types: Course, Instructor, Enquiry. Taxonomy: Course Category.
 *
 * @package goonjtheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function goonj_register_post_types() {
	register_post_type(
		'course',
		array(
			'labels'        => array(
				'name'               => __( 'Courses', 'goonjtheme' ),
				'singular_name'      => __( 'Course', 'goonjtheme' ),
				'add_new_item'       => __( 'Add New Course', 'goonjtheme' ),
				'edit_item'          => __( 'Edit Course', 'goonjtheme' ),
				'all_items'          => __( 'All Courses', 'goonjtheme' ),
				'search_items'       => __( 'Search Courses', 'goonjtheme' ),
				'not_found'          => __( 'No courses found', 'goonjtheme' ),
			),
			'public'        => true,
			'has_archive'   => 'courses',
			'rewrite'       => array( 'slug' => 'courses', 'with_front' => false ),
			'menu_icon'     => 'dashicons-format-audio',
			'menu_position' => 5,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			'show_in_rest'  => true,
		)
	);

	register_post_type(
		'instructor',
		array(
			'labels'        => array(
				'name'          => __( 'Instructors', 'goonjtheme' ),
				'singular_name' => __( 'Instructor', 'goonjtheme' ),
				'add_new_item'  => __( 'Add New Instructor', 'goonjtheme' ),
				'edit_item'     => __( 'Edit Instructor', 'goonjtheme' ),
				'all_items'     => __( 'All Instructors', 'goonjtheme' ),
				'featured_image'     => __( 'Instructor Photo', 'goonjtheme' ),
				'set_featured_image' => __( 'Set instructor photo', 'goonjtheme' ),
			),
			'public'        => true,
			'has_archive'   => 'instructors',
			'rewrite'       => array( 'slug' => 'instructors', 'with_front' => false ),
			'menu_icon'     => 'dashicons-groups',
			'menu_position' => 6,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'show_in_rest'  => true,
		)
	);

	register_post_type(
		'enquiry',
		array(
			'labels'              => array(
				'name'          => __( 'Enquiries', 'goonjtheme' ),
				'singular_name' => __( 'Enquiry', 'goonjtheme' ),
				'all_items'     => __( 'All Enquiries', 'goonjtheme' ),
				'edit_item'     => __( 'View Enquiry', 'goonjtheme' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'exclude_from_search' => true,
			'menu_icon'           => 'dashicons-email-alt',
			'menu_position'       => 7,
			'supports'            => array( 'title' ),
			'capability_type'     => 'post',
			'capabilities'        => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'        => true,
		)
	);

	register_taxonomy(
		'course_category',
		'course',
		array(
			'labels'            => array(
				'name'          => __( 'Course Categories', 'goonjtheme' ),
				'singular_name' => __( 'Course Category', 'goonjtheme' ),
			),
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'course-category', 'with_front' => false ),
		)
	);
}
add_action( 'init', 'goonj_register_post_types' );

/**
 * Admin columns for courses & enquiries.
 */
function goonj_course_columns( $cols ) {
	$new = array();
	foreach ( $cols as $k => $v ) {
		$new[ $k ] = $v;
		if ( 'title' === $k ) {
			$new['goonj_price'] = __( 'Pricing', 'goonjtheme' );
			$new['goonj_mode']  = __( 'Mode', 'goonjtheme' );
		}
	}
	return $new;
}
add_filter( 'manage_course_posts_columns', 'goonj_course_columns' );

function goonj_course_column_content( $col, $post_id ) {
	$c = goonj_course( $post_id );
	if ( 'goonj_price' === $col ) {
		if ( 'levels' === $c['pricing_type'] ) {
			echo esc_html( implode( ' · ', array_map( function ( $l ) { return $l['name'] . ' ' . goonj_inr( $l['price'] ); }, $c['levels'] ) ) );
		} elseif ( 'class' === $c['pricing_type'] ) {
			echo esc_html( sprintf( 'Group %s · 1-on-1 %s', goonj_inr( $c['group_price'] ), goonj_inr( $c['individual_price'] ) ) );
		} else {
			esc_html_e( 'On enquiry', 'goonjtheme' );
		}
	}
	if ( 'goonj_mode' === $col ) {
		echo esc_html( implode( ' + ', array_filter( array( $c['online'] ? 'Online' : '', $c['offline'] ? 'Offline' : '' ) ) ) );
	}
}
add_action( 'manage_course_posts_custom_column', 'goonj_course_column_content', 10, 2 );

function goonj_enquiry_columns( $cols ) {
	return array(
		'cb'           => $cols['cb'],
		'title'        => __( 'Name', 'goonjtheme' ),
		'goonj_phone'  => __( 'Phone', 'goonjtheme' ),
		'goonj_type'   => __( 'Type', 'goonjtheme' ),
		'goonj_course' => __( 'Course / Instrument', 'goonjtheme' ),
		'date'         => __( 'Received', 'goonjtheme' ),
	);
}
add_filter( 'manage_enquiry_posts_columns', 'goonj_enquiry_columns' );

function goonj_enquiry_column_content( $col, $post_id ) {
	$map = array( 'goonj_phone' => 'phone', 'goonj_type' => 'type', 'goonj_course' => 'course' );
	if ( isset( $map[ $col ] ) ) {
		echo esc_html( get_post_meta( $post_id, '_enq_' . $map[ $col ], true ) );
	}
}
add_action( 'manage_enquiry_posts_custom_column', 'goonj_enquiry_column_content', 10, 2 );

/**
 * Enquiry detail box (read-only).
 */
function goonj_enquiry_metabox() {
	add_meta_box(
		'goonj_enquiry_details',
		__( 'Enquiry Details', 'goonjtheme' ),
		function ( $post ) {
			$fields = array( 'type' => 'Type', 'phone' => 'Phone', 'email' => 'Email', 'course' => 'Course / Instrument', 'mode' => 'Mode', 'format' => 'Format', 'budget' => 'Budget', 'message' => 'Message', 'page' => 'Submitted from' );
			echo '<table class="widefat striped"><tbody>';
			foreach ( $fields as $k => $label ) {
				$v = get_post_meta( $post->ID, '_enq_' . $k, true );
				if ( '' === $v ) {
					continue;
				}
				if ( 'phone' === $k ) {
					$v = '<a href="' . esc_url( 'tel:' . $v ) . '">' . esc_html( $v ) . '</a> &nbsp; <a target="_blank" rel="noopener" href="' . esc_url( 'https://wa.me/91' . substr( preg_replace( '/\D/', '', $v ), -10 ) ) . '">WhatsApp</a>';
				} else {
					$v = nl2br( esc_html( $v ) );
				}
				echo '<tr><th style="width:180px">' . esc_html( $label ) . '</th><td>' . wp_kses_post( $v ) . '</td></tr>';
			}
			echo '</tbody></table>';
		},
		'enquiry',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'goonj_enquiry_metabox' );
