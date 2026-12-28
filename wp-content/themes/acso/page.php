<?php
/**
 * Static page.
 *
 * @package acso
 */

get_header();

while ( have_posts() ) :
	the_post();
	acso_page_head( get_the_title(), has_excerpt() ? get_the_excerpt() : '', (string) get_the_post_thumbnail_url( null, 'full' ) );
	?>
	<section class="section section--tight">
		<div class="container"><div class="prose"><?php the_content(); ?></div></div>
	</section>
	<?php
endwhile;

get_footer();
