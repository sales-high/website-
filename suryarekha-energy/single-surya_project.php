<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) : the_post();
	$kwp = get_post_meta( get_the_ID(), 'surya_kwp', true );
	$loc = get_post_meta( get_the_ID(), 'surya_location', true );
	$sav = get_post_meta( get_the_ID(), 'surya_saving', true ); ?>
<section class="page-hero"><div class="wrap"><p class="label label--amber"><?php esc_html_e( 'Project', 'suryarekha' ); ?></p><h1 class="display-lg"><?php the_title(); ?></h1></div></section>
<section class="section"><div class="wrap wrap--narrow">
	<?php if ( $kwp || $loc || $sav ) : ?>
	<div class="calc__results">
		<?php if ( $kwp ) : ?><div class="stat-tile"><span class="stat"><?php echo esc_html( $kwp ); ?></span><span class="label">kWp</span></div><?php endif; ?>
		<?php if ( $sav ) : ?><div class="stat-tile"><span class="stat stat--teal">₹<?php echo esc_html( $sav ); ?></span><span class="label"><?php esc_html_e( 'Saved per year', 'suryarekha' ); ?></span></div><?php endif; ?>
		<?php if ( $loc ) : ?><div class="stat-tile"><span class="h3"><?php echo esc_html( $loc ); ?></span><span class="label"><?php esc_html_e( 'Location', 'suryarekha' ); ?></span></div><?php endif; ?>
	</div>
	<?php endif; ?>
	<div class="prose">
		<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large', array( 'class' => 'prose__img' ) ); } the_content(); ?>
	</div>
	<p><a class="link-arrow" href="<?php echo esc_url( get_post_type_archive_link( 'surya_project' ) ); ?>"><?php esc_html_e( 'Back to all projects', 'suryarekha' ); ?></a></p>
</div></section>
<?php endwhile;
get_footer();
