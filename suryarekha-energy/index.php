<?php
defined( 'ABSPATH' ) || exit;
get_header(); ?>
<section class="page-hero"><div class="wrap"><h1 class="display-lg"><?php
	if ( is_search() ) { printf( esc_html__( 'Search: %s', 'suryarekha' ), esc_html( get_search_query() ) ); } elseif ( is_archive() ) { the_archive_title(); } else { esc_html_e( 'News', 'suryarekha' ); }
?></h1></div></section>
<section class="section"><div class="wrap">
	<?php if ( have_posts() ) : ?>
		<div class="grid grid--3">
		<?php while ( have_posts() ) : the_post(); ?>
			<article class="card card--link">
				<div class="project-card__body">
					<span class="label label--amber"><?php echo esc_html( get_the_date() ); ?></span>
					<h2 class="h3"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<p><?php echo esc_html( get_the_excerpt() ); ?></p>
				</div>
			</article>
		<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?><p><?php esc_html_e( 'Nothing found.', 'suryarekha' ); ?></p><?php endif; ?>
</div></section>
<?php get_footer();
