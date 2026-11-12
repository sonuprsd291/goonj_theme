<?php
/**
 * Contact page (slug: contact).
 *
 * @package goonjtheme
 */

get_header();
?>

<section class="page-hero">
	<div class="container">
		<p class="eyebrow eyebrow--light"><?php esc_html_e( 'Contact', 'goonjtheme' ); ?></p>
		<h1 class="page-hero__title"><?php esc_html_e( 'Let’s find your sound', 'goonjtheme' ); ?></h1>
		<p class="page-hero__lead"><?php esc_html_e( 'Call, WhatsApp or send an enquiry. We usually reply the same day.', 'goonjtheme' ); ?></p>
	</div>
	<div class="rings rings--hero" aria-hidden="true"><span></span><span></span><span></span></div>
</section>

<section class="section" id="enquiry">
	<div class="container contact-layout">
		<div class="contact-col">
		<div class="contact-cards">
			<?php foreach ( array( 1, 2 ) as $n ) : ?>
				<?php if ( goonj_opt( 'phone_' . $n ) ) : ?>
					<a class="contact-card" href="<?php echo esc_url( goonj_tel_link( $n ) ); ?>">
						<span class="contact-card__icon"><?php goonj_e_icon( 'phone' ); ?></span>
						<span><small><?php esc_html_e( 'Call us', 'goonjtheme' ); ?></small><strong><?php echo esc_html( goonj_fmt_phone( goonj_opt( 'phone_' . $n ) ) ); ?></strong></span>
					</a>
				<?php endif; ?>
			<?php endforeach; ?>
			<?php foreach ( array( 1, 2 ) as $n ) : ?>
				<?php if ( goonj_opt( 'whatsapp_' . $n ) ) : ?>
					<a class="contact-card contact-card--wa" href="<?php echo esc_url( goonj_wa_link( 'Hi Goonj! I want to know more about your music classes.', $n ) ); ?>" target="_blank" rel="noopener">
						<span class="contact-card__icon"><?php goonj_e_icon( 'whatsapp' ); ?></span>
						<span><small><?php esc_html_e( 'WhatsApp', 'goonjtheme' ); ?></small><strong><?php echo esc_html( goonj_fmt_phone( goonj_opt( 'whatsapp_' . $n ) ) ); ?></strong></span>
					</a>
				<?php endif; ?>
			<?php endforeach; ?>
			<?php if ( goonj_opt( 'email' ) ) : ?>
				<a class="contact-card" href="mailto:<?php echo esc_attr( antispambot( goonj_opt( 'email' ) ) ); ?>">
					<span class="contact-card__icon"><?php goonj_e_icon( 'mail' ); ?></span>
					<span><small><?php esc_html_e( 'Email', 'goonjtheme' ); ?></small><strong><?php echo esc_html( antispambot( goonj_opt( 'email' ) ) ); ?></strong></span>
				</a>
			<?php endif; ?>
			<?php if ( goonj_opt( 'address' ) ) : ?>
				<div class="contact-card">
					<span class="contact-card__icon"><?php goonj_e_icon( 'pin' ); ?></span>
					<span><small><?php esc_html_e( 'Studio', 'goonjtheme' ); ?></small><strong><?php echo nl2br( esc_html( goonj_opt( 'address' ) ) ); ?></strong></span>
				</div>
			<?php endif; ?>
			<?php if ( goonj_opt( 'hours' ) ) : ?>
				<div class="contact-card">
					<span class="contact-card__icon"><?php goonj_e_icon( 'clock' ); ?></span>
					<span><small><?php esc_html_e( 'Class timings', 'goonjtheme' ); ?></small><strong><?php echo esc_html( goonj_opt( 'hours' ) ); ?></strong></span>
				</div>
			<?php endif; ?>
		</div>

		<?php get_template_part( 'template-parts/why-enquire' ); ?>

		<?php if ( goonj_areas() ) : ?>
			<div class="contact-areas">
				<p class="visit__areas-label"><?php esc_html_e( 'Offline classes — easy to reach from', 'goonjtheme' ); ?></p>
				<ul class="chips chips--sm"><?php foreach ( goonj_areas() as $a ) : ?><li><?php echo esc_html( $a ); ?></li><?php endforeach; ?></ul>
				<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( goonj_opt( 'maps_url' ) ); ?>" target="_blank" rel="noopener"><?php goonj_e_icon( 'directions' ); ?> <?php esc_html_e( 'Get directions', 'goonjtheme' ); ?></a>
				<?php goonj_rating_badge(); ?>
			</div>
		<?php endif; ?>
		</div>

		<div class="card">
			<h2 class="h3"><?php esc_html_e( 'Book your first class', 'goonjtheme' ); ?></h2>
			<?php get_template_part( 'template-parts/next-steps', null, array( 'links' => false ) ); ?>
			<?php get_template_part( 'template-parts/enquiry-form' ); ?>
		</div>
	</div>
</section>

<?php if ( goonj_opt( 'map_embed' ) ) : ?>
	<section class="map-wrap">
		<iframe src="<?php echo esc_url( goonj_opt( 'map_embed' ) ); ?>" title="<?php esc_attr_e( 'Studio location', 'goonjtheme' ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
	</section>
<?php endif; ?>

<?php
while ( have_posts() ) :
	the_post();
	if ( get_the_content() ) :
		?>
		<section class="section">
			<div class="container container--narrow prose"><?php the_content(); ?></div>
		</section>
		<?php
	endif;
endwhile;

get_footer();
