<?php
/**
 * Post lists: blog home, categories, tags, dates.
 *
 * @package acso
 */

get_header();

$acso_title = is_archive() ? wp_strip_all_tags( get_the_archive_title() ) : __( 'Матеріали', 'acso' );
if ( is_category() || is_tag() ) {
	$acso_title = (string) single_term_title( '', false );
}
$acso_lead = is_archive() ? wp_strip_all_tags( get_the_archive_description() ) : '';
acso_page_head( $acso_title, $acso_lead, get_template_directory_uri() . '/assets/img/head-news.jpg' );
?>
<section class="section section--tight">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="cards-grid">
				<?php
				while ( have_posts() ) {
					the_post();
					get_template_part( 'template-parts/card' );
				}
				?>
			</div>
			<?php acso_pagination(); ?>
		<?php else : ?>
			<div class="empty-state"><h3><?php esc_html_e( 'Нічого не знайдено', 'acso' ); ?></h3></div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
