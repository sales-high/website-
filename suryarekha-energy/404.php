<?php
defined( 'ABSPATH' ) || exit;
get_header(); ?>
<section class="page-hero"><div class="wrap"><h1 class="display-lg"><?php esc_html_e( 'This page has gone dark.', 'suryarekha' ); ?></h1></div></section>
<section class="section"><div class="wrap wrap--narrow"><p><?php esc_html_e( 'The page you wanted is not here. Try the home page or tell us what you need.', 'suryarekha' ); ?></p>
<p class="btn-row"><a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'suryarekha' ); ?></a> <a class="btn btn--ghost-dark" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact us', 'suryarekha' ); ?></a></p></div></section>
<?php get_footer();
