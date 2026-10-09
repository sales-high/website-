<?php defined( 'ABSPATH' ) || exit; ?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#0B2545">
<link rel="icon" href="<?php echo esc_url( SURYA_URI . '/assets/img/mark-fullcolor.svg' ); ?>" type="image/svg+xml">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'suryarekha' ); ?></a>
<header class="site-header">
	<div class="wrap site-header__bar">
		<?php echo surya_logo(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<button class="nav-toggle" aria-expanded="false" aria-controls="primary-nav" data-nav-toggle>
			<span class="sr-only"><?php esc_html_e( 'Menu', 'suryarekha' ); ?></span>
			<?php echo surya_icon( 'menu' ); // phpcs:ignore ?>
		</button>
		<nav class="nav" id="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'suryarekha' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'nav__list',
				'fallback_cb'    => 'surya_fallback_menu',
				'depth'          => 1,
			) );
			?>
			<button class="theme-toggle" type="button" data-theme-toggle aria-label="<?php esc_attr_e( 'Switch light or dark theme', 'suryarekha' ); ?>">
				<span class="theme-toggle__moon"><?php echo surya_icon( 'moon' ); // phpcs:ignore ?></span>
				<span class="theme-toggle__sun"><?php echo surya_icon( 'sun' ); // phpcs:ignore ?></span>
			</button>
			<a class="btn btn--accent nav__cta" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Free site survey', 'suryarekha' ); ?></a>
		</nav>
	</div>
</header>
<main id="main">
