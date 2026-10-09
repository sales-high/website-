<?php
defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'surya_project', array(
		'labels'       => array(
			'name'          => __( 'Projects', 'suryarekha' ),
			'singular_name' => __( 'Project', 'suryarekha' ),
			'add_new_item'  => __( 'Add new project', 'suryarekha' ),
			'edit_item'     => __( 'Edit project', 'suryarekha' ),
		),
		'public'       => true,
		'has_archive'  => 'projects',
		'rewrite'      => array( 'slug' => 'projects' ),
		'menu_icon'    => 'dashicons-lightbulb',
		'show_in_rest' => true,
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
	) );
	register_taxonomy( 'surya_segment', 'surya_project', array(
		'labels'       => array( 'name' => __( 'Segments', 'suryarekha' ), 'singular_name' => __( 'Segment', 'suryarekha' ) ),
		'hierarchical' => true,
		'show_in_rest' => true,
		'rewrite'      => array( 'slug' => 'segment' ),
	) );
	register_post_type( 'surya_testimonial', array(
		'labels'       => array( 'name' => __( 'Testimonials', 'suryarekha' ), 'singular_name' => __( 'Testimonial', 'suryarekha' ) ),
		'public'       => false,
		'show_ui'      => true,
		'menu_icon'    => 'dashicons-format-quote',
		'show_in_rest' => true,
		'supports'     => array( 'title', 'editor', 'thumbnail' ),
	) );
	register_post_type( 'surya_enquiry', array(
		'labels'          => array( 'name' => __( 'Enquiries', 'suryarekha' ), 'singular_name' => __( 'Enquiry', 'suryarekha' ) ),
		'public'          => false,
		'show_ui'         => true,
		'menu_icon'       => 'dashicons-email-alt',
		'supports'        => array( 'title', 'editor' ),
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
	foreach ( array( 'surya_project' => array( 'kwp' => 'Capacity (kWp)', 'location' => 'Location', 'saving' => 'Annual saving (₹)' ) ) as $cpt => $metas ) {
		foreach ( $metas as $k => $label ) {
			register_post_meta( $cpt, 'surya_' . $k, array( 'type' => 'string', 'single' => true, 'show_in_rest' => true, 'sanitize_callback' => 'sanitize_text_field' ) );
		}
	}
	register_post_meta( 'surya_testimonial', 'surya_role', array( 'type' => 'string', 'single' => true, 'show_in_rest' => true, 'sanitize_callback' => 'sanitize_text_field' ) );
} );

/** Meta boxes for project facts and testimonial role. */
add_action( 'add_meta_boxes', function () {
	add_meta_box( 'surya_project_facts', __( 'Project facts', 'suryarekha' ), function ( $post ) {
		wp_nonce_field( 'surya_meta', 'surya_meta_nonce' );
		foreach ( array( 'kwp' => 'Capacity (kWp)', 'location' => 'Location', 'saving' => 'Annual saving (₹)' ) as $k => $label ) {
			printf( '<p><label>%s<br><input type="text" class="widefat" name="surya_%s" value="%s"></label></p>', esc_html( $label ), esc_attr( $k ), esc_attr( get_post_meta( $post->ID, 'surya_' . $k, true ) ) );
		}
	}, 'surya_project', 'side' );
	add_meta_box( 'surya_testimonial_role', __( 'Role / company', 'suryarekha' ), function ( $post ) {
		wp_nonce_field( 'surya_meta', 'surya_meta_nonce' );
		printf( '<input type="text" class="widefat" name="surya_role" value="%s">', esc_attr( get_post_meta( $post->ID, 'surya_role', true ) ) );
	}, 'surya_testimonial', 'side' );
	add_meta_box( 'surya_enquiry_details', __( 'Lead details', 'suryarekha' ), function ( $post ) {
		foreach ( array( 'name', 'phone', 'email', 'city', 'interest', 'bill' ) as $k ) {
			$v = get_post_meta( $post->ID, 'surya_lead_' . $k, true );
			printf( '<p><strong>%s:</strong> %s</p>', esc_html( ucfirst( $k ) ), esc_html( $v ) );
		}
	}, 'surya_enquiry', 'side' );
} );

add_action( 'save_post', function ( $post_id ) {
	if ( ! isset( $_POST['surya_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['surya_meta_nonce'] ) ), 'surya_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array( 'kwp', 'location', 'saving', 'role' ) as $k ) {
		if ( isset( $_POST[ 'surya_' . $k ] ) ) {
			update_post_meta( $post_id, 'surya_' . $k, sanitize_text_field( wp_unslash( $_POST[ 'surya_' . $k ] ) ) );
		}
	}
} );
