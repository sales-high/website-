<?php
defined( 'ABSPATH' ) || exit;
get_header();
$title = surya_opt( 'surya_hero_title', 'Engineered sunlight for your roof.' );
$text  = surya_opt( 'surya_hero_text', 'Design, supply, installation and maintenance of rooftop solar for homes, businesses and factories.' );
?>
<section class="hero">
	<div class="wrap hero__grid">
		<div>
			<p class="label label--amber"><?php esc_html_e( 'Solar EPC · Rooftop · Maintenance', 'suryarekha' ); ?></p>
			<h1 class="display-xl"><?php echo esc_html( $title ); ?></h1>
			<p class="hero__lead"><?php echo esc_html( $text ); ?></p>
			<div class="btn-row">
				<a class="btn btn--accent" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Free site survey', 'suryarekha' ); ?> <?php echo surya_icon( 'arrow' ); // phpcs:ignore ?></a>
				<a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/solar-calculator/' ) ); ?>"><?php esc_html_e( 'Estimate my savings', 'suryarekha' ); ?></a>
			</div>
		</div>
		<div class="hero__art" aria-hidden="true">
			<img src="<?php echo esc_url( SURYA_URI . '/assets/img/mark-reversed.svg' ); ?>" alt="" width="360" height="360">
		</div>
	</div>
</section>

<section class="section section--alt">
	<div class="wrap">
		<p class="label label--teal"><?php esc_html_e( 'What we do', 'suryarekha' ); ?></p>
		<h2 class="display-lg"><?php esc_html_e( 'Solar for every kind of roof', 'suryarekha' ); ?></h2>
		<div class="grid grid--4">
			<?php
			$svc = array(
				array( 'home', 'Homes', 'On-grid rooftop systems with net metering and subsidy paperwork.' ),
				array( 'building', 'Businesses', 'Offices, shops, schools and hospitals: cut daytime power cost.' ),
				array( 'factory', 'Industry and EPC', 'Large rooftop and ground-mount plants, design to commissioning.' ),
				array( 'wrench', 'Maintenance', 'Cleaning, monitoring and repairs for any plant.' ),
			);
			foreach ( $svc as $s ) : ?>
				<div class="card feature">
					<span class="feature__icon"><?php echo surya_icon( $s[0] ); // phpcs:ignore ?></span>
					<h3 class="h3"><?php echo esc_html( $s[1] ); ?></h3>
					<p><?php echo esc_html( $s[2] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
		<p><a class="link-arrow" href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'All services', 'suryarekha' ); ?> <?php echo surya_icon( 'arrow' ); // phpcs:ignore ?></a></p>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<p class="label label--teal"><?php esc_html_e( 'How it works', 'suryarekha' ); ?></p>
		<h2 class="display-lg"><?php esc_html_e( 'From survey to switch-on', 'suryarekha' ); ?></h2>
		<ol class="steps">
			<?php foreach ( array(
				array( 'Survey', 'We visit, measure the roof, check shadow and your load.' ),
				array( 'Design and quote', 'A clear proposal with system size, components, saving and payback.' ),
				array( 'Install', 'Structure, panels, inverter and wiring, done by our trained crew.' ),
				array( 'Approvals', 'Net metering and discom paperwork handled for you.' ),
				array( 'Monitor and maintain', 'Track generation and keep the plant clean and healthy.' ),
			) as $i => $st ) : ?>
				<li class="step"><span class="step__n"><?php echo esc_html( $i + 1 ); ?></span><div><h3 class="h3"><?php echo esc_html( $st[0] ); ?></h3><p><?php echo esc_html( $st[1] ); ?></p></div></li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<section class="section section--navy">
	<div class="wrap split">
		<div>
			<p class="label label--amber"><?php esc_html_e( 'Solar calculator', 'suryarekha' ); ?></p>
			<h2 class="display-lg"><?php esc_html_e( 'How much could you save?', 'suryarekha' ); ?></h2>
			<p><?php esc_html_e( 'Slide to your monthly bill and see the system size, yearly saving and payback in seconds.', 'suryarekha' ); ?></p>
		</div>
		<div><?php echo do_shortcode( '[surya_calculator]' ); // phpcs:ignore ?></div>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<p class="label label--teal"><?php esc_html_e( 'Projects', 'suryarekha' ); ?></p>
		<h2 class="display-lg"><?php esc_html_e( 'Recent installations', 'suryarekha' ); ?></h2>
		<?php echo do_shortcode( '[surya_projects count="3"]' ); // phpcs:ignore ?>
		<p><a class="link-arrow" href="<?php echo esc_url( get_post_type_archive_link( 'surya_project' ) ); ?>"><?php esc_html_e( 'All projects', 'suryarekha' ); ?> <?php echo surya_icon( 'arrow' ); // phpcs:ignore ?></a></p>
	</div>
</section>

<?php $t = do_shortcode( '[surya_testimonials]' ); if ( trim( $t ) ) : ?>
<section class="section section--alt"><div class="wrap">
	<p class="label label--teal"><?php esc_html_e( 'Customers', 'suryarekha' ); ?></p>
	<h2 class="display-lg"><?php esc_html_e( 'In their words', 'suryarekha' ); ?></h2>
	<?php echo $t; // phpcs:ignore ?>
</div></section>
<?php endif; ?>

<section class="section cta">
	<div class="wrap cta__box">
		<h2 class="display-lg"><?php esc_html_e( 'Ready to put your roof to work?', 'suryarekha' ); ?></h2>
		<a class="btn btn--accent" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Book a free site survey', 'suryarekha' ); ?> <?php echo surya_icon( 'arrow' ); // phpcs:ignore ?></a>
	</div>
</section>
<?php get_footer();
