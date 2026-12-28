<?php
/**
 * Directions page (prototype/directions.html). Used by the page with slug "directions".
 *
 * @package acso
 */

get_header();

while ( have_posts() ) {
	the_post();
	acso_page_head( get_the_title(), get_the_excerpt(), get_template_directory_uri() . '/assets/img/head-directions.jpg' );
	?>
	<section class="directions section">
		<div class="container">
			<?php get_template_part( 'template-parts/directions' ); ?>
		</div>
	</section>
	<?php
}

get_footer();
