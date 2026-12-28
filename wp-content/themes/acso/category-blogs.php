<?php
/**
 * Archive "Блог партнерів" (category blogs): page head, search, direction chips, resource centre filter, cards.
 * Markup follows prototype/partners.html; filtering reuses the news archive logic.
 *
 * @package acso
 */

get_header();

/** Chips shown in the prototype partners page (slugs of the direction taxonomy). */
$acso_chip_slugs = array( 'democracy', 'civil-society', 'self-government', 'legislation', 'recovery', 'security' );

$acso_base       = home_url( '/category/blogs/' );
$acso_direction  = acso_news_direction_param();
$acso_center     = acso_rc_center_param();
$acso_centers    = acso_rc_centers();
$acso_q          = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
$acso_directions = array_values( array_filter( acso_directions(), static fn( $t ) => in_array( $t->slug, $acso_chip_slugs, true ) ) );

$acso_args = array(
	'post_status'         => 'publish',
	'category_name'       => 'blogs',
	'ignore_sticky_posts' => true,
	'posts_per_page'      => 12,
	'paged'               => max( 1, (int) get_query_var( 'paged' ) ),
);
if ( $acso_direction ) {
	$acso_args['tax_query'][] = array( 'taxonomy' => 'direction', 'field' => 'slug', 'terms' => $acso_direction );
}
if ( $acso_center ) {
	$acso_args['tax_query'][] = array( 'taxonomy' => 'rc_center', 'field' => 'slug', 'terms' => $acso_center );
}
if ( '' !== $acso_q ) {
	$acso_args['s'] = $acso_q;
}
$acso_blog_query = new WP_Query( $acso_args );

acso_page_head(
	__( 'Блог партнерів', 'acso' ),
	__( 'Новини та матеріали ресурсних центрів і партнерських організацій мережі в одному місці.', 'acso' ),
	get_template_directory_uri() . '/assets/img/head-partners.jpg'
);
?>

<section class="section section--tight">
	<div class="container">
		<div class="archive-toolbar">
			<form class="search-field" id="blogs-search" role="search" method="get" action="<?php echo esc_url( $acso_base ); ?>" data-news-search>
				<svg class="search-field__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><line x1="20" y1="20" x2="16.5" y2="16.5"></line></svg>
				<label class="visually-hidden" for="archive-q"><?php esc_html_e( 'Пошук', 'acso' ); ?></label>
				<input type="search" id="archive-q" name="q" value="<?php echo esc_attr( $acso_q ); ?>" placeholder="<?php esc_attr_e( 'Пошук у блозі…', 'acso' ); ?>" autocomplete="off">
				<?php if ( $acso_direction ) : ?><input type="hidden" name="direction" value="<?php echo esc_attr( $acso_direction ); ?>"><?php endif; ?>
			</form>
			<?php if ( $acso_directions ) : ?>
				<div class="chips chips--scroll" role="group" aria-label="<?php esc_attr_e( 'Тематичний напрям', 'acso' ); ?>" data-news-chips>
					<span class="chips__label"><?php esc_html_e( 'Тематичний напрям:', 'acso' ); ?></span>
					<a class="chip" href="<?php echo esc_url( add_query_arg( array_filter( array( 'q' => $acso_q, 'center' => $acso_center ) ), $acso_base ) ); ?>" aria-pressed="<?php echo '' === $acso_direction ? 'true' : 'false'; ?>"><?php esc_html_e( 'Усі напрями', 'acso' ); ?></a>
					<?php foreach ( $acso_directions as $acso_dir ) : ?>
						<a class="chip" href="<?php echo esc_url( add_query_arg( array_filter( array( 'direction' => $acso_dir->slug, 'q' => $acso_q, 'center' => $acso_center ) ), $acso_base ) ); ?>" aria-pressed="<?php echo $acso_direction === $acso_dir->slug ? 'true' : 'false'; ?>"><?php echo esc_html( $acso_dir->name ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
		<?php // Outside the search form as in the prototype; the form attribute keeps it in the no-JS GET. ?>
		<div class="toolbar-row">
			<div class="form-field">
				<label class="form-label" for="center-filter"><?php esc_html_e( 'Ресурсний центр', 'acso' ); ?></label>
				<select class="select" id="center-filter" name="center" form="blogs-search" data-news-center>
					<option value=""><?php esc_html_e( 'Усі ресурсні центри', 'acso' ); ?></option>
					<?php foreach ( $acso_centers as $acso_slug => $acso_c ) : ?>
						<option value="<?php echo esc_attr( $acso_slug ); ?>"<?php selected( $acso_center, $acso_slug ); ?>><?php echo esc_html( $acso_c['name'] ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<noscript><button type="submit" class="btn btn-outline btn-sm" form="blogs-search"><?php esc_html_e( 'Показати', 'acso' ); ?></button></noscript>
		</div>

		<div data-news-results>
			<div class="archive-meta"><span><?php esc_html_e( 'Показано матеріалів:', 'acso' ); ?> <strong><?php echo esc_html( number_format_i18n( $acso_blog_query->found_posts ) ); ?></strong></span></div>

			<?php if ( $acso_blog_query->have_posts() ) : ?>
				<div class="cards-grid" data-filter-list>
					<?php
					while ( $acso_blog_query->have_posts() ) :
						$acso_blog_query->the_post();
						$acso_post_dirs = get_the_terms( get_the_ID(), 'direction' );
						$acso_topic     = ( $acso_post_dirs && ! is_wp_error( $acso_post_dirs ) ) ? $acso_post_dirs[0] : (object) array( 'name' => __( 'Блоги', 'acso' ) );
						get_template_part( 'template-parts/card', null, array( 'topic' => $acso_topic, 'center' => acso_rc_center_name( get_the_ID() ) ) );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			<?php else : ?>
				<div class="empty-state">
					<h3><?php esc_html_e( 'Нічого не знайдено', 'acso' ); ?></h3>
					<p><?php esc_html_e( 'Спробуйте інший запит або оберіть «Усі напрями».', 'acso' ); ?></p>
				</div>
			<?php endif; ?>

			<?php acso_news_pagination( $acso_blog_query ); ?>
		</div>
	</div>
</section>

<?php
get_footer();
