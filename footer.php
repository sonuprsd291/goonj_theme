<?php
/**
 * Footer, floating actions and instrument popup.
 *
 * @package goonjtheme
 */
?>
</main>

<footer class="site-footer">
	<div class="container site-footer__grid">
		<div class="site-footer__brand">
			<a class="brand brand--light" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<span class="brand__mark" aria-hidden="true"><span></span><span></span><span></span></span>
				<span class="brand__name">Goonj<small><?php esc_html_e( 'The Guitar Gurukul', 'goonjtheme' ); ?></small></span>
			</a>
			<p lang="hi" class="site-footer__hindi">गूंज - द गिटार गुरुकुल</p>
			<p><?php echo esc_html( 'Guitar, keys, vocals, production and DJing — taught by working musicians. Online and at our studio' . goonj_loc( ' in %s' ) . '.' ); ?></p>
			<?php goonj_rating_badge( 'dark' ); ?>
			<div class="socials">
				<?php foreach ( array( 'instagram', 'youtube', 'facebook' ) as $s ) : ?>
					<?php if ( goonj_opt( $s ) ) : ?>
						<a href="<?php echo esc_url( goonj_opt( $s ) ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( ucfirst( $s ) ); ?>"><?php goonj_e_icon( $s ); ?></a>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		</div>

		<div>
			<h2 class="site-footer__title"><?php esc_html_e( 'Courses', 'goonjtheme' ); ?></h2>
			<ul class="site-footer__links">
				<?php foreach ( goonj_all_courses() as $p ) : ?>
					<li><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div>
			<h2 class="site-footer__title"><?php esc_html_e( 'Explore', 'goonjtheme' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'site-footer__links',
					'depth'          => 1,
					'fallback_cb'    => 'goonj_fallback_menu',
				)
			);
			?>
		</div>

		<div>
			<h2 class="site-footer__title"><?php esc_html_e( 'Get in touch', 'goonjtheme' ); ?></h2>
			<ul class="site-footer__contact">
				<?php foreach ( array( 1, 2 ) as $n ) : ?>
					<?php if ( goonj_opt( 'phone_' . $n ) ) : ?>
						<li><?php goonj_e_icon( 'phone' ); ?><a href="<?php echo esc_url( goonj_tel_link( $n ) ); ?>"><?php echo esc_html( goonj_fmt_phone( goonj_opt( 'phone_' . $n ) ) ); ?></a></li>
					<?php endif; ?>
				<?php endforeach; ?>
				<li><?php goonj_e_icon( 'whatsapp' ); ?><a href="<?php echo esc_url( goonj_wa_link( 'Hi Goonj! I want to know more about your music classes.' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Chat on WhatsApp', 'goonjtheme' ); ?></a></li>
				<?php if ( goonj_opt( 'email' ) ) : ?>
					<li><?php goonj_e_icon( 'mail' ); ?><a href="mailto:<?php echo esc_attr( antispambot( goonj_opt( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( goonj_opt( 'email' ) ) ); ?></a></li>
				<?php endif; ?>
				<?php if ( goonj_opt( 'address' ) ) : ?>
					<li><?php goonj_e_icon( 'pin' ); ?><span><?php echo esc_html( goonj_opt( 'address' ) ); ?></span></li>
				<?php endif; ?>
			</ul>
		</div>
	</div>
	<div class="container site-footer__bottom">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'goonjtheme' ); ?></p>
	</div>
</footer>

<!-- Floating actions -->
<button class="instrument-pill" type="button" data-open-instrument>
	<?php goonj_e_icon( 'guitar' ); ?>
	<span><?php esc_html_e( 'Need an instrument? We’ll help you choose', 'goonjtheme' ); ?></span>
</button>
<a class="wa-fab" href="<?php echo esc_url( goonj_wa_link( 'Hi Goonj! I want to know more about your music classes.' ) ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Chat on WhatsApp', 'goonjtheme' ); ?>">
	<?php goonj_e_icon( 'whatsapp' ); ?>
</a>

<!-- Mobile action bar -->
<nav class="action-bar" aria-label="<?php esc_attr_e( 'Quick actions', 'goonjtheme' ); ?>">
	<a href="<?php echo esc_url( goonj_tel_link( 1 ) ); ?>"><?php goonj_e_icon( 'phone' ); ?><span><?php esc_html_e( 'Call', 'goonjtheme' ); ?></span></a>
	<a class="action-bar__wa" href="<?php echo esc_url( goonj_wa_link( 'Hi Goonj! I want to know more about your music classes.' ) ); ?>" target="_blank" rel="noopener"><?php goonj_e_icon( 'whatsapp' ); ?><span>WhatsApp</span></a>
	<button type="button" data-open-instrument><?php goonj_e_icon( 'guitar' ); ?><span><?php esc_html_e( 'Instrument', 'goonjtheme' ); ?></span></button>
	<a class="action-bar__cta" href="<?php echo esc_url( goonj_page_url( 'contact' ) ); ?>#enquiry"><?php goonj_e_icon( 'mail' ); ?><span><?php esc_html_e( 'Enquire', 'goonjtheme' ); ?></span></a>
</nav>

<?php get_template_part( 'template-parts/instrument-modal' ); ?>

<?php wp_footer(); ?>
</body>
</html>
