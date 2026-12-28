<?php
/**
 * Not found.
 *
 * @package acso
 */

get_header();
acso_page_head( __( 'Сторінку не знайдено', 'acso' ) );
?>
<section class="section section--tight">
	<div class="container"><p><a class="link-arrow" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'На головну', 'acso' ); ?> &rarr;</a></p></div>
</section>
<?php
get_footer();
