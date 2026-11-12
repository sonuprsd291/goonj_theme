<?php
/**
 * One-time content import on theme activation: instructors, courses, pages, menu.
 * Safe to re-run: existing items (matched by slug) are never overwritten.
 *
 * @package goonjtheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function goonj_seed_data() {
	$instructors = array(
		'tarun-kudia'    => array(
			'title'   => 'Tarun Kudia',
			'role'    => 'Founder · Electric Guitar & Music Theory',
			'exp'     => 7,
			'creds'   => "Certified guitarist — Rockschool London\nHas taught students from overseas\nLive show performer",
			'content' => 'Tarun is a Rockschool London certified guitarist who brings rock, blues and contemporary styles into every lesson. He pairs hands-on technique with solid music theory so students understand what they play, not just how to play it.',
		),
		'mayank-shanker' => array(
			'title'   => 'Mayank Shanker',
			'role'    => 'Western Vocals, Keyboard, Piano & Music Production',
			'exp'     => 12,
			'creds'   => "Graduate — Gandharva Mahavidyalaya\n300+ students taught",
			'content' => 'With over a decade of teaching, Mayank has guided 300+ students across vocals, keys and production. A Gandharva Mahavidyalaya graduate, he blends classical discipline with modern Western and studio techniques.',
		),
		'malay-biswas'   => array(
			'title'   => 'Malay Biswas',
			'role'    => 'Acoustic Guitar, Ukulele & Classical Vocals',
			'exp'     => 8,
			'creds'   => 'Has taught students from all over India',
			'content' => 'Malay has taught learners from all over India, online and in person. His patient, step-by-step approach makes acoustic guitar, ukulele and classical vocals approachable for complete beginners.',
		),
		'dj-rudeflex'    => array(
			'title'   => 'DJ RudeFlex',
			'role'    => 'DJ Course (aka Rishabh)',
			'exp'     => 5,
			'creds'   => 'Has managed celebrity events',
			'content' => 'DJ RudeFlex (Rishabh) is a working DJ who has managed celebrity events. He teaches the real-world craft — beatmatching, mixing, reading a crowd and building sets that keep the floor moving.',
		),
	);

	$class = function ( $group, $individual ) {
		return array( 'pricing_type' => 'class', 'group_price' => $group, 'group_size' => 4, 'group_unit' => 'per month', 'individual_price' => $individual, 'individual_unit' => 'per class' );
	};

	$courses = array(
		'guitar'               => array( 'Guitar', 'guitar', 'Instruments', array( 'malay-biswas' ), true, $class( 3000, 750 ), 'Chords, strumming and your first full songs.', "Holding the guitar, posture and tuning\nOpen chords and smooth chord changes\nStrumming and fingerpicking patterns\nReading tabs and chord charts\nPlaying complete songs end to end" ),
		'electric-guitar'      => array( 'Electric Guitar', 'electric-guitar', 'Instruments', array( 'tarun-kudia' ), true, $class( 3000, 750 ), 'Riffs, solos and tone — rock, blues and beyond.', "Power chords, riffs and palm muting\nScales and lead playing for solos\nBends, slides, vibrato and hammer-ons\nAmp, effects and tone basics\nRockschool-style grade preparation" ),
		'ukulele'              => array( 'Ukulele', 'ukulele', 'Instruments', array( 'malay-biswas' ), true, $class( 2500, 650 ), 'The fastest way to start making music.', "Tuning and basic chord shapes\nIsland strum and rhythm patterns\nSinging while you play\nPopular songs from week one" ),
		'keyboard'             => array( 'Keyboard', 'keyboard', 'Instruments', array( 'mayank-shanker' ), true, $class( 3000, 750 ), 'Play melodies and chords on day one.', "Finger technique and hand independence\nMajor and minor chords, inversions\nPlaying with rhythms and styles\nBollywood and Western songs\nReading basic notation" ),
		'piano'                => array( 'Piano', 'piano', 'Instruments', array( 'mayank-shanker' ), true, $class( 3000, 750 ), 'Classical foundations with modern repertoire.', "Posture, touch and dynamics\nScales, arpeggios and sight-reading\nClassical and contemporary pieces\nGraded exam preparation" ),
		'vocals'               => array( 'Vocals — Classical & Western', 'vocal', 'Vocals', array( 'mayank-shanker', 'malay-biswas' ), false, $class( 3000, 750 ), 'Train your voice — Hindustani classical or Western.', "Breathing, posture and voice care\nPitch, sur and riyaaz routines\nRange, control and expression\nClassical ragas or Western pop/rock styles\nPerformance and mic technique" ),
		'music-production'     => array( 'Music Production', 'production', 'Production & DJ', array( 'mayank-shanker' ), false, array( 'pricing_type' => 'enquire' ), 'Make, mix and release your own tracks.', "DAW workflow and session setup\nBeat making and arrangement\nRecording vocals and instruments\nMixing basics and finishing a track" ),
		'dj-course'            => array( 'DJ Course', 'dj', 'Production & DJ', array( 'dj-rudeflex' ), true, array( 'pricing_type' => 'levels', 'levels' => "Beginner | 1 Month | 25000\nIntermediate | 2 Months | 35000\nAdvanced | 2.5 Months | 45000" ), 'Beatmatch, mix and play real sets.', "DJ controller and mixer fundamentals\nBeatmatching, phrasing and transitions\nEQ, effects and loops\nBuilding and reading the crowd\nPlaying live sets and events" ),
		'western-music-theory' => array( 'Western Music Theory', 'theory', 'Theory', array( 'tarun-kudia' ), false, $class( 3000, 750 ), 'Understand the music you play.', "Notes, intervals and scales\nChords, keys and progressions\nRhythm and time signatures\nEar training\nTheory exam preparation" ),
	);

	return array( $instructors, $courses );
}

function goonj_seed() {
	if ( get_option( 'goonj_seeded' ) ) {
		return;
	}

	goonj_register_post_types();
	list( $instructors, $courses ) = goonj_seed_data();

	$ids   = array();
	$order = 0;
	foreach ( $instructors as $slug => $i ) {
		$existing = get_page_by_path( $slug, OBJECT, 'instructor' );
		if ( $existing ) {
			$ids[ $slug ] = $existing->ID;
			continue;
		}
		$id = wp_insert_post( array( 'post_type' => 'instructor', 'post_status' => 'publish', 'post_title' => $i['title'], 'post_name' => $slug, 'post_content' => $i['content'], 'menu_order' => $order++ ) );
		if ( $id && ! is_wp_error( $id ) ) {
			$ids[ $slug ] = $id;
			update_post_meta( $id, '_goonj_role', $i['role'] );
			update_post_meta( $id, '_goonj_experience', $i['exp'] );
			update_post_meta( $id, '_goonj_credentials', $i['creds'] );
		}
	}

	$order = 0;
	foreach ( $courses as $slug => $c ) {
		list( $title, $icon, $cat, $teachers, $instrument, $pricing, $tagline, $highlights ) = $c;
		if ( get_page_by_path( $slug, OBJECT, 'course' ) ) {
			continue;
		}
		$id = wp_insert_post( array( 'post_type' => 'course', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug, 'post_excerpt' => $tagline, 'menu_order' => $order++ ) );
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		$meta = array_merge(
			array( 'tagline' => $tagline, 'icon' => $icon, 'online' => 1, 'offline' => 1, 'instrument' => $instrument ? 1 : 0, 'highlights' => $highlights ),
			$pricing
		);
		foreach ( $meta as $k => $v ) {
			update_post_meta( $id, '_goonj_' . $k, $v );
		}
		update_post_meta( $id, '_goonj_instructors', array_values( array_filter( array_map( function ( $s ) use ( $ids ) { return isset( $ids[ $s ] ) ? $ids[ $s ] : 0; }, $teachers ) ) ) );
		wp_set_object_terms( $id, $cat, 'course_category' );
	}

	// Pages.
	$pages = array(
		'home'    => array( 'Home', '' ),
		'about'   => array( 'About', "<!-- wp:paragraph -->\n<p>Goonj (गूंज) means <em>echo</em> — the sound that stays with you long after the note is played. That is what we want music to be for every student who walks through our doors or joins us online.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>We are a team of working musicians and certified teachers covering guitar, ukulele, keyboard, piano, vocals, music production and DJing. Whether you want to strum your first chord, sing with confidence, produce your own track or play your first DJ set, we build a plan around your goals and your pace.</p>\n<!-- /wp:paragraph -->" ),
		'contact' => array( 'Contact', '' ),
	);
	$page_ids = array();
	foreach ( $pages as $slug => $p ) {
		$existing = get_page_by_path( $slug );
		$page_ids[ $slug ] = $existing ? $existing->ID : wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $p[0], 'post_name' => $slug, 'post_content' => $p[1] ) );
	}

	if ( ! empty( $page_ids['home'] ) && 'page' !== get_option( 'show_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_ids['home'] );
	}

	if ( '/%postname%/' !== get_option( 'permalink_structure' ) && '' === get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}

	// Primary menu.
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( empty( $locations['primary'] ) ) {
		$menu_id = wp_create_nav_menu( 'Goonj Primary' );
		if ( ! is_wp_error( $menu_id ) ) {
			wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => 'Home', 'menu-item-url' => home_url( '/' ), 'menu-item-status' => 'publish', 'menu-item-type' => 'custom' ) );
			wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => 'Courses', 'menu-item-type' => 'post_type_archive', 'menu-item-object' => 'course', 'menu-item-status' => 'publish' ) );
			wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => 'Instructors', 'menu-item-type' => 'post_type_archive', 'menu-item-object' => 'instructor', 'menu-item-status' => 'publish' ) );
			foreach ( array( 'about', 'contact' ) as $slug ) {
				if ( ! empty( $page_ids[ $slug ] ) ) {
					wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-object-id' => $page_ids[ $slug ], 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
				}
			}
			$locations['primary'] = $menu_id;
			$locations['footer']  = $menu_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
	}

	if ( 'Just another WordPress site' === get_option( 'blogdescription' ) || '' === get_option( 'blogdescription' ) ) {
		update_option( 'blogdescription', 'Music Classes — Online & Offline' );
	}

	update_option( 'blogname', 'Goonj The Guitar Gurukul' );
	update_option( 'goonj_seeded', GOONJ_VERSION );
	goonj_apply_content();
	update_option( 'goonj_db_version', '1.2.0' );
	flush_rewrite_rules();
}

/**
 * Fill long-form content, FAQs, keywords, bios, About text and blog articles.
 * Only fills empty fields or untouched default text — never overwrites the client's edits.
 */
function goonj_apply_content() {
	list( $instructors ) = goonj_seed_data();

	foreach ( goonj_course_content() as $slug => $c ) {
		$p = get_page_by_path( $slug, OBJECT, 'course' );
		if ( ! $p ) {
			continue;
		}
		if ( '' === trim( $p->post_content ) ) {
			wp_update_post( array( 'ID' => $p->ID, 'post_content' => goonj_blocks( $c['body'] ) ) );
		}
		if ( '' === (string) get_post_meta( $p->ID, '_goonj_keyword', true ) ) {
			update_post_meta( $p->ID, '_goonj_keyword', $c['keyword'] );
		}
		if ( '' === (string) get_post_meta( $p->ID, '_goonj_faqs', true ) ) {
			update_post_meta( $p->ID, '_goonj_faqs', goonj_faqs_to_text( $c['faqs'] ) );
		}
	}

	foreach ( goonj_instructor_bios() as $slug => $bio ) {
		$p = get_page_by_path( $slug, OBJECT, 'instructor' );
		if ( $p && ( '' === trim( $p->post_content ) || ( isset( $instructors[ $slug ] ) && trim( $p->post_content ) === $instructors[ $slug ]['content'] ) ) ) {
			wp_update_post( array( 'ID' => $p->ID, 'post_content' => $bio ) );
		}
	}

	$about = get_page_by_path( 'about' );
	if ( $about && ( '' === trim( $about->post_content ) || false !== strpos( $about->post_content, 'We are a team of working musicians and certified teachers covering guitar' ) ) ) {
		wp_update_post( array( 'ID' => $about->ID, 'post_content' => goonj_about_content() ) );
	}

	// Blog articles.
	$author = get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID' ) );
	foreach ( goonj_blog_posts() as $slug => $post ) {
		if ( get_page_by_path( $slug, OBJECT, 'post' ) ) {
			continue;
		}
		wp_insert_post(
			array(
				'post_type'    => 'post',
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => $post['title'],
				'post_excerpt' => $post['excerpt'],
				'post_content' => goonj_blocks( $post['body'] ),
				'post_author'  => $author ? (int) $author[0] : 1,
			)
		);
	}
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello && false !== strpos( $hello->post_content, 'Welcome to WordPress' ) ) {
		wp_trash_post( $hello->ID );
	}

	// Blog page as posts page, added to the primary menu.
	if ( ! (int) get_option( 'page_for_posts' ) ) {
		$blog = get_page_by_path( 'blog' );
		$blog_id = $blog ? $blog->ID : wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Blog', 'post_name' => 'blog' ) );
		if ( $blog_id && ! is_wp_error( $blog_id ) ) {
			update_option( 'page_for_posts', $blog_id );
			$locations = get_theme_mod( 'nav_menu_locations', array() );
			if ( ! empty( $locations['primary'] ) ) {
				$has = false;
				foreach ( (array) wp_get_nav_menu_items( $locations['primary'] ) as $item ) {
					if ( (int) $item->object_id === (int) $blog_id ) {
						$has = true;
					}
				}
				if ( ! $has ) {
					wp_update_nav_menu_item( $locations['primary'], 0, array( 'menu-item-object-id' => $blog_id, 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
				}
			}
		}
	}
}
add_action( 'after_switch_theme', 'goonj_seed' );
// Also seed on first admin visit — covers sites where the theme was already active when this code was deployed.
add_action( 'admin_init', 'goonj_seed' );

/**
 * Data migrations between versions.
 */
function goonj_migrate() {
	if ( version_compare( (string) get_option( 'goonj_db_version', '1.0.0' ), '1.0.1', '<' ) ) {
		foreach ( get_posts( array( 'post_type' => 'course', 'numberposts' => -1, 'post_status' => 'any' ) ) as $p ) {
			if ( 'class' === get_post_meta( $p->ID, '_goonj_pricing_type', true ) && '' === get_post_meta( $p->ID, '_goonj_group_unit', true ) ) {
				update_post_meta( $p->ID, '_goonj_group_unit', 'per month' );
			}
		}
		update_option( 'goonj_db_version', '1.0.1' );
	}
	if ( version_compare( (string) get_option( 'goonj_db_version' ), '1.0.2', '<' ) ) {
		update_option( 'blogname', 'Goonj The Guitar Gurukul' );
		$desc = get_option( 'blogdescription' );
		if ( '' === $desc || 'Just another WordPress site' === $desc || false !== strpos( $desc, 'Music Academy — Online' ) ) {
			update_option( 'blogdescription', 'Music Classes — Online & Offline' );
		}
		update_option( 'goonj_db_version', '1.0.2' );
	}
	if ( get_option( 'goonj_seeded' ) && version_compare( (string) get_option( 'goonj_db_version' ), '1.0.3', '<' ) ) {
		goonj_apply_content();
		update_option( 'goonj_db_version', '1.0.3' );
	}
	if ( get_option( 'goonj_seeded' ) && version_compare( (string) get_option( 'goonj_db_version' ), '1.0.4', '<' ) ) {
		$t = get_page_by_path( 'tarun-kudia', OBJECT, 'instructor' );
		if ( $t ) {
			if ( 'Electric Guitar & Music Theory' === get_post_meta( $t->ID, '_goonj_role', true ) ) {
				update_post_meta( $t->ID, '_goonj_role', 'Founder · Electric Guitar & Music Theory' );
			}
			if ( "Certified guitarist — Rockschool London\nHas taught students from overseas" === get_post_meta( $t->ID, '_goonj_credentials', true ) ) {
				update_post_meta( $t->ID, '_goonj_credentials', "Certified guitarist — Rockschool London\nHas taught students from overseas\nLive show performer" );
			}
			if ( false !== strpos( $t->post_content, 'Tarun Kudia is a <strong>Rockschool London certified guitarist</strong> with 7 years of teaching experience. He has taught students in India and overseas' ) ) {
				$bios = goonj_instructor_bios();
				wp_update_post( array( 'ID' => $t->ID, 'post_content' => $bios['tarun-kudia'] ) );
			}
		}
		update_option( 'goonj_db_version', '1.0.4' );
	}
	if ( get_option( 'goonj_seeded' ) && version_compare( (string) get_option( 'goonj_db_version' ), '1.1.0', '<' ) ) {
		// Restore intended course order (instruments first).
		list( , $courses ) = goonj_seed_data();
		$i = 0;
		foreach ( array_keys( $courses ) as $slug ) {
			$p = get_page_by_path( $slug, OBJECT, 'course' );
			if ( $p && (int) $p->menu_order !== $i ) {
				wp_update_post( array( 'ID' => $p->ID, 'menu_order' => $i ) );
			}
			$i++;
		}
		update_option( 'goonj_db_version', '1.1.0' );
	}
	if ( get_option( 'goonj_seeded' ) && version_compare( (string) get_option( 'goonj_db_version' ), '1.2.0', '<' ) ) {
		// Instruments are not lent out: rewrite old "we provide instruments" copy to "we help you choose".
		$map   = goonj_instrument_copy_map();
		$items = get_posts( array( 'post_type' => array( 'course', 'page', 'post', 'instructor' ), 'numberposts' => -1, 'post_status' => 'any' ) );
		foreach ( $items as $p ) {
			$new = strtr( $p->post_content, $map );
			if ( $new !== $p->post_content ) {
				wp_update_post( array( 'ID' => $p->ID, 'post_content' => $new ) );
			}
			if ( 'course' === $p->post_type ) {
				$faqs = (string) get_post_meta( $p->ID, '_goonj_faqs', true );
				$nf   = strtr( $faqs, $map );
				if ( $nf !== $faqs ) {
					update_post_meta( $p->ID, '_goonj_faqs', $nf );
				}
			}
		}
		update_option( 'goonj_db_version', '1.2.0' );
	}
}

/**
 * Old → new instrument copy.
 */
function goonj_instrument_copy_map() {
	return array(
		'No guitar? We provide one' => 'Need a guitar? We’ll help you choose',
		'You do not need to buy a guitar before you start. We provide instruments to our students, so you can learn first and buy the right guitar later — with your mentor’s advice on what to pick.' => 'Not sure which guitar to buy? We help you find the right one for your level, hands and budget, so you don’t waste money on an instrument that’s hard to play.',
		'No. We provide instruments to our students, so you can start immediately and buy your own guitar later.' => 'You’ll need a guitar to practise at home. If you don’t have one yet, we’ll help you pick the right guitar for your level and budget before you buy.',
		'Instrument provided' => 'Help choosing your gear',
		'Don’t own an electric guitar or amp yet? We provide instruments to our students so you can start learning straight away.' => 'Don’t own an electric guitar or amp yet? We’ll help you choose the right guitar, amp and pedals for your style and budget.',
		'No. We provide instruments to our students, so you can start right away.' => 'You’ll need one to practise. Ukuleles are affordable, and we’ll help you pick a good one for your budget.',
		'Do you provide a keyboard?' => 'Which keyboard should I buy?',
		'Yes. We provide instruments to our students so you can start before buying your own.' => 'It depends on your goals and budget. We’ll help you choose a keyboard with the right number of keys and features for your course.',
		'and we provide instruments to students who don’t have one yet.' => 'and we can help you choose one that suits your budget.',
		'Equipment provided' => 'Help choosing your DJ gear',
		'You don’t need your own DJ setup to start — we provide equipment for training.' => 'Need a DJ controller? We’ll help you choose the right setup for your level and budget.',
		'No. Equipment is provided for training. Your mentor can also advise you on what to buy when you are ready.' => 'You’ll need one to practise at home. Your mentor will help you choose the right controller for your level and budget.',
		'and we provide instruments so you can start right away.' => 'and we help you find the right guitar for your budget.',
		'If you are still unsure, try both: at Goonj we provide instruments to students, so you can learn first and buy later.' => 'If you are still unsure, talk to us — we’ll help you find the guitar that suits you best.',
		'At Goonj, we provide instruments to our students, so you can learn for a while, discover what you like and then buy with your mentor’s advice.' => 'At Goonj, we help every student find the right instrument for their level and budget, so you buy once and buy right.',
		'Not to start. A good DJ school provides equipment for training, and your mentor can advise you on what to buy when you are ready.' => 'You’ll want a controller to practise at home. A good mentor will help you choose one that fits your level and budget.',
		'Start without an instrument' => 'Help choosing the right instrument',
		'Many people put off learning music because they don’t own an instrument. We remove that barrier by providing instruments to our students, so you can start learning now and buy the right instrument later with your mentor’s advice.' => 'Buying a first instrument is confusing. We help every student find the right guitar, keyboard or DJ controller for their level, style and budget, so you buy once and buy right.',
		'Access to studio instruments and DJ equipment' => 'Hands-on time on studio gear during class',
		'Yes. We provide instruments to our students, so you can start learning right away and buy your own instrument later.' => 'Yes. Tell us what you want to learn and your budget, and we’ll help you find the best instrument for you.',
	);
}
add_action( 'admin_init', 'goonj_migrate', 20 );

/**
 * Flush rewrites once after theme updates that change CPT slugs.
 */
function goonj_maybe_flush() {
	if ( get_option( 'goonj_rewrite_version' ) !== GOONJ_VERSION ) {
		flush_rewrite_rules();
		update_option( 'goonj_rewrite_version', GOONJ_VERSION );
	}
}
add_action( 'init', 'goonj_maybe_flush', 99 );
