<?php
defined( 'ABSPATH' ) || exit;
$kwp = get_post_meta( get_the_ID(), 'surya_kwp', true );
$loc = get_post_meta( get_the_ID(), 'surya_location', true );
$seg = get_the_terms( get_the_ID(), 'surya_segment' );
?>
<article class="card card--link project-card">
	<a class="project-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'surya-card' ); else : ?>
			<span class="project-card__ph"><img src="<?php echo esc_url( SURYA_URI . '/assets/img/mark-mono-white.svg' ); ?>" width="64" height="64" alt=""></span>
		<?php endif; ?>
	</a>
	<div class="project-card__body">
		<?php if ( $seg && ! is_wp_error( $seg ) ) : ?><span class="label label--amber"><?php echo esc_html( $seg[0]->name ); ?></span><?php endif; ?>
		<h3 class="h3"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="muted"><?php echo esc_html( trim( ( $kwp ? $kwp . ' kWp' : '' ) . ( $kwp && $loc ? ' · ' : '' ) . $loc ) ); ?></p>
	</div>
</article>
