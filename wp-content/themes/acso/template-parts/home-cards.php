<?php
/**
 * Home section with three cards of one category.
 *
 * @package acso
 * @var array $args category, title, link, class, tile.
 */

$acso_category = get_category_by_slug( $args['category'] );
$acso_query    = acso_latest( $args['category'] );
if ( ! $acso_category || ! $acso_query->have_posts() ) {
	return;
}
?>
<section class="<?php echo esc_attr( $args['class'] ); ?>">
	<div class="container">
		<div class="section-header">
			<h2><?php echo esc_html( $args['title'] ); ?></h2>
			<a href="<?php echo esc_url( get_category_link( $acso_category ) ); ?>" class="link-arrow"><?php echo esc_html( $args['link'] ); ?> &rarr;</a>
		</div>
		<div class="cards-grid">
			<?php
			while ( $acso_query->have_posts() ) {
				$acso_query->the_post();
				get_template_part( 'template-parts/card', null, array( 'tile' => $args['tile'], 'topic' => $acso_category ) );
			}
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
