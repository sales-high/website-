<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'suryarekha', SURYA_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 96,
		'width'       => 400,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_image_size( 'surya-card', 800, 520, true );
	register_nav_menus( array(
		'primary' => __( 'Primary menu', 'suryarekha' ),
		'footer'  => __( 'Footer menu', 'suryarekha' ),
	) );
	add_editor_style( array( 'assets/css/tokens.css', 'assets/css/editor.css' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'surya-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Sora:wght@400;600;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'surya-tokens', SURYA_URI . '/assets/css/tokens.css', array(), SURYA_VERSION );
	wp_enqueue_style( 'surya-main', SURYA_URI . '/assets/css/main.css', array( 'surya-tokens', 'surya-fonts' ), SURYA_VERSION );
	wp_enqueue_script( 'surya-main', SURYA_URI . '/assets/js/main.js', array(), SURYA_VERSION, true );
	wp_localize_script( 'surya-main', 'SURYA', array(
		'tariff'   => (float) get_theme_mod( 'surya_tariff', 8 ),
		'yield'    => (float) get_theme_mod( 'surya_yield', 1450 ),
		'cost'     => (float) get_theme_mod( 'surya_cost_per_kw', 55000 ),
		'subsidy'  => (bool) get_theme_mod( 'surya_subsidy', true ),
	) );
} );

// Apply the saved theme (light/dark) before paint to avoid a flash.
add_action( 'wp_head', function () {
	echo "<script>try{var t=localStorage.getItem('surya-theme');if(t)document.documentElement.setAttribute('data-theme',t);}catch(e){}</script>\n";
}, 1 );

add_filter( 'excerpt_length', function () { return 24; } );
add_filter( 'excerpt_more', function () { return '…'; } );

/** Helper: Customizer value with default. */
function surya_opt( $key, $default = '' ) {
	return get_theme_mod( $key, $default );
}

/** Helper: logo markup (custom logo if set, else the brand lockup). */
function surya_logo() {
	if ( has_custom_logo() ) {
		return get_custom_logo();
	}
	$name = esc_attr( get_bloginfo( 'name' ) );
	return '<a class="brand" href="' . esc_url( home_url( '/' ) ) . '" aria-label="' . $name . '">'
		. '<img class="brand__mark" src="' . esc_url( SURYA_URI . '/assets/img/mark-fullcolor.svg' ) . '" width="40" height="40" alt="">'
		. '<span class="brand__text"><span class="brand__name">Suryarekha</span><span class="brand__sub">ENERGY</span></span></a>';
}

/** Helper: render an inline SVG icon. */
function surya_icon( $name ) {
	$icons = array(
		'home'     => '<path d="M3 11l9-8 9 8v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
		'building' => '<path d="M4 21V5l8-3v19M12 9l8 3v9M8 8h1M8 12h1M8 16h1M16 15h1M16 18h1"/>',
		'factory'  => '<path d="M3 21V11l6 4v-4l6 4V6h6v15zM7 21v-3M12 21v-3M17 21v-3"/>',
		'wrench'   => '<path d="M14.7 6.3a4 4 0 0 0 5 5L21 13l-8 8-4-4 8-8zM3 21l4-4"/>',
		'battery'  => '<path d="M3 8h16v8H3zM21 11v2M7 11v2M11 11v2"/>',
		'bolt'     => '<path d="M13 2L4 14h7l-1 8 9-12h-7z"/>',
		'shield'   => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/>',
		'clipboard'=> '<path d="M9 4h6v3H9zM7 5H5v16h14V5h-2M9 12h6M9 16h6"/>',
		'phone'    => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
		'mail'     => '<path d="M3 5h18v14H3zM3 7l9 7 9-7"/>',
		'pin'      => '<path d="M12 21s-7-6.5-7-12a7 7 0 0 1 14 0c0 5.5-7 12-7 12z"/><circle cx="12" cy="9" r="2.5"/>',
		'sun'      => '<circle cx="12" cy="12" r="4"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M19 5l-2 2M7 17l-2 2"/>',
		'moon'     => '<path d="M20 14.5A8 8 0 0 1 9.5 4 8 8 0 1 0 20 14.5z"/>',
		'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'check'    => '<path d="M5 12l5 5 9-10"/>',
		'menu'     => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'    => '<path d="M6 6l12 12M18 6L6 18"/>',
	);
	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}
	return '<svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $icons[ $name ] . '</svg>';
}

/** Fallback menu if none assigned. */
function surya_fallback_menu() {
	echo '<ul class="nav__list">';
	foreach ( array( 'Home' => '/', 'About' => '/about/', 'Services' => '/services/', 'Projects' => '/projects/', 'Solar Calculator' => '/solar-calculator/', 'Contact' => '/contact/' ) as $l => $u ) {
		echo '<li><a href="' . esc_url( home_url( $u ) ) . '">' . esc_html( $l ) . '</a></li>';
	}
	echo '</ul>';
}
