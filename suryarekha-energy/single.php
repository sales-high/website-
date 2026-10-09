<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) : the_post(); ?>
<section class="page-hero"><div class="wrap"><p class="label label--amber"><?php echo esc_html( get_the_date() ); ?></p><h1 class="display-lg"><?php the_title(); ?></h1></div></section>
<section class="section"><div class="wrap wrap--narrow prose">
	<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large', array( 'class' => 'prose__img' ) ); } the_content(); ?>
</div></section>
<?php endwhile;
get_footer();
