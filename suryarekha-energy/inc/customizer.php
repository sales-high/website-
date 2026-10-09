<?php
defined( 'ABSPATH' ) || exit;

/** Site settings editable under Appearance > Customize > Suryarekha. */
add_action( 'customize_register', function ( WP_Customize_Manager $wp ) {
	$wp->add_section( 'surya', array( 'title' => __( 'Suryarekha settings', 'suryarekha' ), 'priority' => 30 ) );

	$fields = array(
		'surya_phone'      => array( 'Phone', '+91 00000 00000', 'sanitize_text_field' ),
		'surya_whatsapp'   => array( 'WhatsApp number (digits only, with country code)', '910000000000', 'sanitize_text_field' ),
		'surya_email'      => array( 'Email', 'hello@suryarekha.example', 'sanitize_email' ),
		'surya_address'    => array( 'Address', 'Your office address, City, State, PIN', 'sanitize_text_field' ),
		'surya_hours'      => array( 'Opening hours', 'Mon to Sat, 9:30 am to 6:30 pm', 'sanitize_text_field' ),
		'surya_hero_title' => array( 'Hero headline', 'Engineered sunlight for your roof.', 'sanitize_text_field' ),
		'surya_hero_text'  => array( 'Hero text', 'Design, supply, installation and maintenance of rooftop solar for homes, businesses and factories.', 'sanitize_textarea_field' ),
		'surya_linkedin'   => array( 'LinkedIn URL', '', 'esc_url_raw' ),
		'surya_instagram'  => array( 'Instagram URL', '', 'esc_url_raw' ),
		'surya_facebook'   => array( 'Facebook URL', '', 'esc_url_raw' ),
		'surya_youtube'    => array( 'YouTube URL', '', 'esc_url_raw' ),
		'surya_tariff'     => array( 'Calculator: electricity tariff (₹ per unit)', 8, 'floatval' ),
		'surya_yield'      => array( 'Calculator: kWh generated per kW per year', 1450, 'floatval' ),
		'surya_cost_per_kw'=> array( 'Calculator: installed cost per kW (₹)', 55000, 'floatval' ),
	);
	foreach ( $fields as $id => $f ) {
		$wp->add_setting( $id, array( 'default' => $f[1], 'sanitize_callback' => $f[2] ) );
		$wp->add_control( $id, array( 'label' => $f[0], 'section' => 'surya', 'type' => ( 'surya_hero_text' === $id ) ? 'textarea' : 'text' ) );
	}
	$wp->add_setting( 'surya_subsidy', array( 'default' => true, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
	$wp->add_control( 'surya_subsidy', array( 'label' => __( 'Calculator: show indicative residential subsidy', 'suryarekha' ), 'section' => 'surya', 'type' => 'checkbox' ) );
} );
