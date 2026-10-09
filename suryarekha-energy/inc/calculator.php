<?php
defined( 'ABSPATH' ) || exit;

/**
 * [surya_calculator] shortcode. The maths runs in assets/js/main.js using
 * the tariff, yield and cost values set in the Customizer.
 * Results are indicative estimates, not a quotation.
 */
add_shortcode( 'surya_calculator', function () {
	ob_start();
	?>
	<div class="calc card" data-calc>
		<div class="calc__inputs">
			<label class="field">
				<span class="label"><?php esc_html_e( 'Average monthly electricity bill (₹)', 'suryarekha' ); ?></span>
				<input type="range" min="500" max="100000" step="500" value="3000" data-calc-bill aria-describedby="calc-bill-out">
				<output id="calc-bill-out" class="calc__bill" data-calc-bill-out>₹3,000</output>
			</label>
			<label class="field">
				<span class="label"><?php esc_html_e( 'Property type', 'suryarekha' ); ?></span>
				<select data-calc-type>
					<option value="home"><?php esc_html_e( 'Home', 'suryarekha' ); ?></option>
					<option value="business"><?php esc_html_e( 'Business or industry', 'suryarekha' ); ?></option>
				</select>
			</label>
		</div>
		<div class="calc__results" aria-live="polite">
			<div class="stat-tile"><span class="stat" data-out="kw">–</span><span class="label"><?php esc_html_e( 'Suggested system (kWp)', 'suryarekha' ); ?></span></div>
			<div class="stat-tile"><span class="stat stat--teal" data-out="saving">–</span><span class="label"><?php esc_html_e( 'Saving per year', 'suryarekha' ); ?></span></div>
			<div class="stat-tile"><span class="stat" data-out="payback">–</span><span class="label"><?php esc_html_e( 'Payback (years)', 'suryarekha' ); ?></span></div>
			<div class="stat-tile"><span class="stat" data-out="cost">–</span><span class="label"><?php esc_html_e( 'Approx. net cost', 'suryarekha' ); ?></span></div>
		</div>
		<p class="calc__note"><?php esc_html_e( 'Indicative estimate based on average tariff, sunshine and installed cost. Roof area, shadow, load profile and current government schemes change the final figure. Book a site survey for an exact quote.', 'suryarekha' ); ?></p>
		<a class="btn btn--accent" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Get an exact quote', 'suryarekha' ); ?> <?php echo surya_icon( 'arrow' ); // phpcs:ignore ?></a>
	</div>
	<?php
	return ob_get_clean();
} );

/** [surya_projects count="3"] latest projects grid. */
add_shortcode( 'surya_projects', function ( $atts ) {
	$atts = shortcode_atts( array( 'count' => 3 ), $atts );
	$q    = new WP_Query( array( 'post_type' => 'surya_project', 'posts_per_page' => (int) $atts['count'], 'no_found_rows' => true ) );
	ob_start();
	if ( $q->have_posts() ) {
		echo '<div class="grid grid--3">';
		while ( $q->have_posts() ) {
			$q->the_post();
			get_template_part( 'template-parts/card', 'project' );
		}
		echo '</div>';
	} else {
		echo '<p class="muted">' . esc_html__( 'Projects will appear here. Add them under Projects in the dashboard.', 'suryarekha' ) . '</p>';
	}
	wp_reset_postdata();
	return ob_get_clean();
} );

/** [surya_testimonials] */
add_shortcode( 'surya_testimonials', function () {
	$q = new WP_Query( array( 'post_type' => 'surya_testimonial', 'posts_per_page' => 3, 'no_found_rows' => true ) );
	ob_start();
	if ( $q->have_posts() ) {
		echo '<div class="grid grid--3">';
		while ( $q->have_posts() ) {
			$q->the_post();
			echo '<figure class="card quote"><blockquote>' . wp_kses_post( get_the_content() ) . '</blockquote><figcaption><strong>' . esc_html( get_the_title() ) . '</strong><span class="muted"> ' . esc_html( get_post_meta( get_the_ID(), 'surya_role', true ) ) . '</span></figcaption></figure>';
		}
		echo '</div>';
	}
	wp_reset_postdata();
	return ob_get_clean();
} );
