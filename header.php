<?php
/**
 * Header.
 *
 * @package goonjtheme
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'goonjtheme' ); ?></a>

<header class="site-header" data-header>
	<div class="container site-header__inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> — <?php esc_attr_e( 'Home', 'goonjtheme' ); ?>">
			<?php if ( has_custom_logo() ) : ?>
				<?php echo wp_kses_post( wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'full', false, array( 'class' => 'brand__logo', 'loading' => 'eager' ) ) ); ?>
			<?php else : ?>
				<span class="brand__mark" aria-hidden="true"><span></span><span></span><span></span></span>
				<span class="brand__name">Goonj<small><?php esc_html_e( 'The Guitar Gurukul', 'goonjtheme' ); ?></small></span>
			<?php endif; ?>
		</a>

		<nav class="nav" id="site-nav" aria-label="<?php esc_attr_e( 'Primary', 'goonjtheme' ); ?>" data-nav>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'nav__list',
					'depth'          => 1,
					'fallback_cb'    => 'goonj_fallback_menu',
				)
			);
			?>
			<div class="nav__mobile-cta">
				<a class="btn btn--primary btn--block" href="<?php echo esc_url( goonj_page_url( 'contact' ) ); ?>#enquiry"><?php esc_html_e( 'Enquire now', 'goonjtheme' ); ?></a>
				<a class="btn btn--ghost btn--block" href="<?php echo esc_url( goonj_wa_link( 'Hi Goonj! I want to know more about your music classes.' ) ); ?>" target="_blank" rel="noopener"><?php goonj_e_icon( 'whatsapp' ); ?> WhatsApp</a>
			</div>
		</nav>

		<div class="site-header__actions">
			<a class="header-phone" href="<?php echo esc_url( goonj_tel_link( 1 ) ); ?>"><?php goonj_e_icon( 'phone' ); ?><span><?php echo esc_html( goonj_fmt_phone( goonj_opt( 'phone_1' ) ) ); ?></span></a>
			<a class="btn btn--primary btn--sm header-cta" href="<?php echo esc_url( goonj_page_url( 'contact' ) ); ?>#enquiry"><?php esc_html_e( 'Enquire now', 'goonjtheme' ); ?></a>
			<button class="nav-toggle" type="button" aria-controls="site-nav" aria-expanded="false" data-nav-toggle>
				<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'goonjtheme' ); ?></span>
				<span class="nav-toggle__bars" aria-hidden="true"><span></span><span></span></span>
			</button>
		</div>
	</div>
</header>

<main id="main" class="site-main">
