<?php
/**
 * About page (slug: about). Intro text is editable in the page editor.
 *
 * @package goonjtheme
 */

get_header();
$instructors = get_posts( array( 'post_type' => 'instructor', 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
?>

<section class="page-hero page-hero--media">
	<div class="container page-hero__split">
		<div class="page-hero__text">
			<p class="eyebrow eyebrow--light"><?php esc_html_e( 'About Goonj', 'goonjtheme' ); ?></p>
			<h1 class="page-hero__title"><?php echo wp_kses( __( 'Music that <em>echoes</em> long after class ends.', 'goonjtheme' ), array( 'em' => array() ) ); ?></h1>
		</div>
		<figure class="page-hero__media">
			<?php goonj_stock( 'studio-wide', 'The Goonj studio in Palam, Delhi', '', true, '(max-width: 720px) 92vw, 380px' ); ?>
		</figure>
	</div>
</section>

<section class="section">
	<div class="container about-intro">
		<div class="about-intro__word reveal" aria-hidden="true">
			<span lang="hi">गूंज</span>
			<small><?php esc_html_e( 'goonj · n. echo, resonance', 'goonjtheme' ); ?></small>
		</div>
		<div class="prose prose--lg">
			<?php
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
			?>
		</div>
	</div>
</section>

<section class="section section--photos">
	<div class="container">
		<div class="photo-row">
			<figure><?php goonj_stock( 'studio-wide', 'The Goonj practice room', '', false, '(max-width: 720px) 80vw, 33vw' ); ?><figcaption><?php esc_html_e( 'The practice room', 'goonjtheme' ); ?></figcaption></figure>
			<figure><?php goonj_stock( 'class-guitar', 'A guitar class at Goonj', '', false, '(max-width: 720px) 80vw, 33vw' ); ?><figcaption><?php esc_html_e( 'In class', 'goonjtheme' ); ?></figcaption></figure>
			<figure><?php goonj_stock( 'studio-front', 'Posters of guitar legends on the studio wall', '', false, '(max-width: 720px) 80vw, 33vw' ); ?><figcaption><?php esc_html_e( 'Our wall of legends', 'goonjtheme' ); ?></figcaption></figure>
		</div>
	</div>
</section>

<section class="section section--tint">
	<div class="container">
		<div class="section__head section__head--center">
			<p class="eyebrow"><?php esc_html_e( 'Why Goonj', 'goonjtheme' ); ?></p>
			<h2 class="section__title"><?php esc_html_e( 'What makes learning here different', 'goonjtheme' ); ?></h2>
		</div>
		<div class="values">
			<div class="value reveal">
				<span class="value__icon"><?php goonj_e_icon( 'award' ); ?></span>
				<h3><?php esc_html_e( 'Qualified mentors', 'goonjtheme' ); ?></h3>
				<p><?php esc_html_e( 'Rockschool London certification, Gandharva Mahavidyalaya training and real stage experience.', 'goonjtheme' ); ?></p>
			</div>
			<div class="value reveal">
				<span class="value__icon"><?php goonj_e_icon( 'users' ); ?></span>
				<h3><?php esc_html_e( 'Small batches', 'goonjtheme' ); ?></h3>
				<p><?php esc_html_e( 'A maximum of 4 students per group, so every learner gets noticed and corrected.', 'goonjtheme' ); ?></p>
			</div>
			<div class="value reveal">
				<span class="value__icon"><?php goonj_e_icon( 'globe' ); ?></span>
				<h3><?php esc_html_e( 'Online or offline', 'goonjtheme' ); ?></h3>
				<p><?php esc_html_e( 'Join us at the studio or learn live from home — same mentors, same quality.', 'goonjtheme' ); ?></p>
			</div>
			<div class="value reveal">
				<span class="value__icon"><?php goonj_e_icon( 'guitar' ); ?></span>
				<h3><?php esc_html_e( 'Help choosing an instrument', 'goonjtheme' ); ?></h3>
				<p><?php esc_html_e( 'We help you pick the right instrument for your level, style and budget.', 'goonjtheme' ); ?></p>
			</div>
		</div>
	</div>
</section>

<section class="section section--dark">
	<div class="container">
		<div class="section__head">
			<div>
				<p class="eyebrow eyebrow--light"><?php esc_html_e( 'The team', 'goonjtheme' ); ?></p>
				<h2 class="section__title"><?php esc_html_e( 'The people behind the music', 'goonjtheme' ); ?></h2>
			</div>
		</div>
		<div class="mentor-grid">
			<?php
			global $post;
			foreach ( $instructors as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride
				setup_postdata( $post );
				get_template_part( 'template-parts/instructor-card' );
			endforeach;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/cta-band' ); ?>

<?php
get_footer();
