<?php
defined( 'ABSPATH' ) || exit;

/**
 * On theme activation: create the core pages, menus, front page and sample content.
 * Runs once (flag stored in options). Re-run via Appearance > Suryarekha setup.
 */
add_action( 'after_switch_theme', 'surya_install_starter_content' );

function surya_page_content( $slug ) {
	$cta = '<!-- wp:html --><p><a class="btn btn--primary" href="' . esc_url( home_url( '/contact/' ) ) . '">Request a free site survey</a></p><!-- /wp:html -->';
	switch ( $slug ) {
		case 'about':
			return '<!-- wp:heading --><h2>Engineered sunlight</h2><!-- /wp:heading -->'
				. '<!-- wp:paragraph --><p>Suryarekha Energy designs, supplies, installs and maintains rooftop solar systems for homes, businesses and factories. Our name joins <em>surya</em> (the sun) and <em>rekha</em> (a line): the sun-band and solar panel in our mark.</p><!-- /wp:paragraph -->'
				. '<!-- wp:heading {"level":3} --><h3>How we work</h3><!-- /wp:heading -->'
				. '<!-- wp:list --><ul><li>We size the system to your actual consumption, not to a sales target.</li><li>We use tested components and a documented installation process.</li><li>We stay with you after commissioning with monitoring and maintenance.</li></ul><!-- /wp:list -->'
				. '<!-- wp:paragraph --><p><em>Edit this page to add your founders, certifications, number of installations and team photos.</em></p><!-- /wp:paragraph -->' . $cta;
		case 'services':
			return '<!-- wp:heading --><h2>Solar for every roof</h2><!-- /wp:heading -->'
				. '<!-- wp:heading {"level":3} --><h3>Residential rooftop solar</h3><!-- /wp:heading --><!-- wp:paragraph --><p>On-grid systems for homes and apartments with net metering support and subsidy paperwork where eligible.</p><!-- /wp:paragraph -->'
				. '<!-- wp:heading {"level":3} --><h3>Commercial solar</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Shops, offices, schools, hospitals and hotels: cut daytime power cost with a system sized to your load.</p><!-- /wp:paragraph -->'
				. '<!-- wp:heading {"level":3} --><h3>Industrial and EPC</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Large rooftop and ground-mount plants, from design and structural checks to commissioning and grid approvals.</p><!-- /wp:paragraph -->'
				. '<!-- wp:heading {"level":3} --><h3>Operations and maintenance</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Cleaning, inspection, performance monitoring and repairs for plants we built and plants we did not.</p><!-- /wp:paragraph -->'
				. '<!-- wp:heading {"level":3} --><h3>Battery storage</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Hybrid systems for backup and for shifting solar energy into the evening.</p><!-- /wp:paragraph -->' . $cta;
		case 'solar-calculator':
			return '<!-- wp:paragraph --><p>Move the slider to your average monthly bill and see a suggested system size, yearly saving and payback.</p><!-- /wp:paragraph --><!-- wp:shortcode -->[surya_calculator]<!-- /wp:shortcode -->';
		case 'contact':
			return '<!-- wp:paragraph --><p>Tell us a little about your property and we will call you within one working day to book a free site survey.</p><!-- /wp:paragraph --><!-- wp:shortcode -->[surya_enquiry_form]<!-- /wp:shortcode -->';
		case 'privacy-policy':
			return '<!-- wp:paragraph --><p>Replace this with your privacy policy. The enquiry form stores name, phone, email, city, bill amount and message so we can respond. Have a lawyer review this text.</p><!-- /wp:paragraph -->';
	}
	return '';
}

function surya_install_starter_content( $force = false ) {
	if ( get_option( 'surya_starter_done' ) && true !== $force ) {
		return;
	}
	$defs = array(
		'home'             => 'Home',
		'about'            => 'About',
		'services'         => 'Services',
		'solar-calculator' => 'Solar Calculator',
		'contact'          => 'Contact',
		'privacy-policy'   => 'Privacy Policy',
	);
	$ids = array();
	foreach ( $defs as $slug => $title ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$ids[ $slug ] = $existing->ID;
			continue;
		}
		$ids[ $slug ] = wp_insert_post( array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_content' => surya_page_content( $slug ),
		) );
	}
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $ids['home'] );
	if ( ! empty( $ids['privacy-policy'] ) ) {
		update_option( 'wp_page_for_privacy_policy', $ids['privacy-policy'] );
	}

	// Menus.
	$menu_name = 'Primary';
	$menu      = wp_get_nav_menu_object( $menu_name );
	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( $menu_name );
		$order   = array( 'about', 'services' );
		foreach ( $order as $slug ) {
			wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => $defs[ $slug ], 'menu-item-object' => 'page', 'menu-item-object-id' => $ids[ $slug ], 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
		}
		wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => 'Projects', 'menu-item-url' => home_url( '/projects/' ), 'menu-item-status' => 'publish' ) );
		foreach ( array( 'solar-calculator', 'contact' ) as $slug ) {
			wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => $defs[ $slug ], 'menu-item-object' => 'page', 'menu-item-object-id' => $ids[ $slug ], 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
		}
		$locations            = get_theme_mod( 'nav_menu_locations', array() );
		$locations['primary'] = $menu_id;
		$locations['footer']  = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	// Segments + one sample project and testimonial (clearly marked as samples).
	foreach ( array( 'Residential', 'Commercial', 'Industrial' ) as $term ) {
		if ( ! term_exists( $term, 'surya_segment' ) ) {
			wp_insert_term( $term, 'surya_segment' );
		}
	}
	if ( ! get_posts( array( 'post_type' => 'surya_project', 'numberposts' => 1 ) ) ) {
		foreach ( array(
			array( 'Sample: 5 kWp home rooftop', 'Residential', '5', 'Your city', 'Replace with a real project: describe the roof, panels, inverter and result.' ),
			array( 'Sample: 50 kWp school rooftop', 'Commercial', '50', 'Your city', 'Replace with a real project: describe the site and the outcome.' ),
			array( 'Sample: 250 kWp factory rooftop', 'Industrial', '250', 'Your city', 'Replace with a real project: describe the plant and the outcome.' ),
		) as $p ) {
			$pid = wp_insert_post( array( 'post_type' => 'surya_project', 'post_status' => 'publish', 'post_title' => $p[0], 'post_content' => $p[4], 'post_excerpt' => $p[4] ) );
			if ( $pid && ! is_wp_error( $pid ) ) {
				wp_set_object_terms( $pid, $p[1], 'surya_segment' );
				update_post_meta( $pid, 'surya_kwp', $p[2] );
				update_post_meta( $pid, 'surya_location', $p[3] );
			}
		}
	}
	if ( ! get_posts( array( 'post_type' => 'surya_testimonial', 'numberposts' => 1 ) ) ) {
		$tid = wp_insert_post( array( 'post_type' => 'surya_testimonial', 'post_status' => 'publish', 'post_title' => 'Sample customer', 'post_content' => 'Replace this with a real customer testimonial, with their permission.' ) );
		if ( $tid && ! is_wp_error( $tid ) ) {
			update_post_meta( $tid, 'surya_role', 'Homeowner, City' );
		}
	}

	flush_rewrite_rules();
	update_option( 'surya_starter_done', 1 );
}

/** Admin menu entry to re-run the installer. */
add_action( 'admin_menu', function () {
	add_theme_page( 'Suryarekha setup', 'Suryarekha setup', 'manage_options', 'surya-setup', function () {
		if ( isset( $_POST['surya_reinstall'] ) && check_admin_referer( 'surya_reinstall' ) ) {
			surya_install_starter_content( true );
			echo '<div class="notice notice-success"><p>Starter pages, menu and samples checked. Existing pages were left untouched.</p></div>';
		}
		echo '<div class="wrap"><h1>Suryarekha setup</h1><p>Creates any missing core pages (Home, About, Services, Solar Calculator, Contact, Privacy), the primary menu and sample projects. Existing content is not overwritten.</p><form method="post">';
		wp_nonce_field( 'surya_reinstall' );
		echo '<p><button class="button button-primary" name="surya_reinstall" value="1">Run setup</button></p></form>';
		echo '<p>Next: Appearance &gt; Customize &gt; Suryarekha settings to add phone, email, address and social links.</p></div>';
	} );
} );
