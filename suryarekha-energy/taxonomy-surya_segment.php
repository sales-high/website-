<?php
defined( 'ABSPATH' ) || exit;
get_header(); ?>
<section class="page-hero"><div class="wrap"><h1 class="display-lg"><?php esc_html_e( 'Projects', 'suryarekha' ); ?></h1>
	<ul class="chips">
		<li><a class="chip<?php echo is_post_type_archive() ? ' is-active' : ''; ?>" href="<?php echo esc_url( get_post_type_archive_link( 'surya_project' ) ); ?>"><?php esc_html_e( 'All', 'suryarekha' ); ?></a></li>
		<?php foreach ( get_terms( array( 'taxonomy' => 'surya_segment' ) ) as $t ) : ?>
			<li><a class="chip<?php echo is_tax( 'surya_segment', $t->term_id ) ? ' is-active' : ''; ?>" href="<?php echo esc_url( get_term_link( $t ) ); ?>"><?php echo esc_html( $t->name ); ?></a></li>
		<?php endforeach; ?>
	</ul>
</div></section>
<section class="section"><div class="wrap">
	<?php if ( have_posts() ) : ?>
		<div class="grid grid--3"><?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/card', 'project' ); endwhile; ?></div>
		<?php the_posts_pagination(); ?>
	<?php else : ?><p><?php esc_html_e( 'No projects yet.', 'suryarekha' ); ?></p><?php endif; ?>
</div></section>
<?php get_footer();
