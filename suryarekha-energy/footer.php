</main>
<?php
$phone = surya_opt( 'surya_phone', '+91 00000 00000' );
$wa    = preg_replace( '/\D/', '', surya_opt( 'surya_whatsapp', '910000000000' ) );
$email = surya_opt( 'surya_email', 'hello@suryarekha.example' );
$social = array(
	'LinkedIn'  => surya_opt( 'surya_linkedin' ),
	'Instagram' => surya_opt( 'surya_instagram' ),
	'Facebook'  => surya_opt( 'surya_facebook' ),
	'YouTube'   => surya_opt( 'surya_youtube' ),
);
?>
<footer class="site-footer">
	<div class="wrap site-footer__grid">
		<div>
			<img src="<?php echo esc_url( SURYA_URI . '/assets/img/mark-reversed.svg' ); ?>" width="48" height="48" alt="">
			<p class="site-footer__brand">Suryarekha <span>ENERGY</span></p>
			<p class="site-footer__tag"><?php echo esc_html( get_bloginfo( 'description' ) ?: 'Engineered sunlight.' ); ?></p>
		</div>
		<div>
			<h2 class="label"><?php esc_html_e( 'Explore', 'suryarekha' ); ?></h2>
			<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'footer-list', 'fallback_cb' => false, 'depth' => 1 ) ); ?>
		</div>
		<div>
			<h2 class="label"><?php esc_html_e( 'Contact', 'suryarekha' ); ?></h2>
			<ul class="footer-list">
				<li><a href="tel:<?php echo esc_attr( preg_replace( '/[^\d+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></li>
				<li><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></li>
				<li><?php echo esc_html( surya_opt( 'surya_address', '' ) ); ?></li>
				<li><?php echo esc_html( surya_opt( 'surya_hours', '' ) ); ?></li>
			</ul>
		</div>
		<div>
			<h2 class="label"><?php esc_html_e( 'Follow', 'suryarekha' ); ?></h2>
			<ul class="footer-list">
				<?php foreach ( $social as $name => $url ) : if ( $url ) : ?>
					<li><a href="<?php echo esc_url( $url ); ?>" rel="noopener" target="_blank"><?php echo esc_html( $name ); ?></a></li>
				<?php endif; endforeach; ?>
			</ul>
		</div>
	</div>
	<div class="wrap site-footer__legal">
		<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Suryarekha Energy. <?php esc_html_e( 'All rights reserved.', 'suryarekha' ); ?></span>
		<a href="<?php echo esc_url( get_privacy_policy_url() ); ?>"><?php esc_html_e( 'Privacy policy', 'suryarekha' ); ?></a>
	</div>
</footer>
<?php if ( $wa && '910000000000' !== $wa ) : ?>
<a class="whatsapp" href="https://wa.me/<?php echo esc_attr( $wa ); ?>?text=<?php echo rawurlencode( 'Hi Suryarekha, I would like a solar quote.' ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Chat on WhatsApp', 'suryarekha' ); ?>">
	<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20l1.2-4.1A8 8 0 1 1 8.2 19z"/><path d="M9 9.5c0 3 2.500 5.500 5.500 5.500l1-1.500-2-1-.8.8c-.8-.4-1.600-1.200-2-2l.8-.8-1-2z"/></svg>
</a>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
