<?php
/**
 * Archive "Аналітика" (category analytics): page head, direction chips, search, cards.
 * Markup follows prototype/analytics.html; search and chips reuse the news archive logic.
 *
 * @package acso
 */

get_header();

/** Chips shown in the prototype analytics page (slugs of the direction taxonomy). */
$acso_chip_slugs = array( 'democracy', 'civil-society', 'self-government', 'legislation', 'recovery', 'security' );

$acso_base       = get_category_link( get_category_by_slug( 'analytics' ) );
$acso_direction  = acso_news_direction_param();
$acso_q          = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
$acso_directions = array_values( array_filter( acso_directions(), static fn( $t ) => in_array( $t->slug, $acso_chip_slugs, true ) ) );

$acso_args = array(
	'post_status'         => 'publish',
	'category_name'       => 'analytics',
	'ignore_sticky_posts' => true,
	'posts_per_page'      => 12,
	'paged'               => max( 1, (int) get_query_var( 'paged' ) ),
);
if ( $acso_direction ) {
	$acso_args['tax_query'] = array( array( 'taxonomy' => 'direction', 'field' => 'slug', 'terms' => $acso_direction ) );
}
if ( '' !== $acso_q ) {
	$acso_args['s'] = $acso_q;
}
$acso_analytics = new WP_Query( $acso_args );

acso_page_head(
	__( 'Аналітика', 'acso' ),
	__( 'Дослідження, аналітичні записки, моніторинги, огляди законодавства та експертні статті Асоціації.', 'acso' ),
	get_template_directory_uri() . '/assets/img/head-analytics.jpg'
);
?>

<section class="section section--tight">
	<div class="container">
		<div class="archive-toolbar">
			<form class="search-field" id="analytics-search" role="search" method="get" action="<?php echo esc_url( $acso_base ); ?>" data-news-search>
				<svg class="search-field__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><line x1="20" y1="20" x2="16.5" y2="16.5"></line></svg>
				<label class="visually-hidden" for="archive-q"><?php esc_html_e( 'Пошук', 'acso' ); ?></label>
				<input type="search" id="archive-q" name="q" value="<?php echo esc_attr( $acso_q ); ?>" placeholder="<?php esc_attr_e( 'Пошук в аналітиці…', 'acso' ); ?>" autocomplete="off">
				<?php if ( $acso_direction ) : ?><input type="hidden" name="direction" value="<?php echo esc_attr( $acso_direction ); ?>"><?php endif; ?>
			</form>
			<?php if ( $acso_directions ) : ?>
				<div class="chips chips--scroll" role="group" aria-label="<?php esc_attr_e( 'Тематичні напрями', 'acso' ); ?>" data-news-chips>
					<span class="chips__label"><?php esc_html_e( 'Напрями:', 'acso' ); ?></span>
					<a class="chip" href="<?php echo esc_url( add_query_arg( array_filter( array( 'q' => $acso_q ) ), $acso_base ) ); ?>" aria-pressed="<?php echo '' === $acso_direction ? 'true' : 'false'; ?>"><?php esc_html_e( 'Усі напрями', 'acso' ); ?></a>
					<?php foreach ( $acso_directions as $acso_dir ) : ?>
						<a class="chip" href="<?php echo esc_url( add_query_arg( array_filter( array( 'direction' => $acso_dir->slug, 'q' => $acso_q ) ), $acso_base ) ); ?>" aria-pressed="<?php echo $acso_direction === $acso_dir->slug ? 'true' : 'false'; ?>"><?php echo esc_html( $acso_dir->name ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<div data-news-results>
			<div class="archive-meta"><span><?php esc_html_e( 'Знайдено матеріалів:', 'acso' ); ?> <strong><?php echo esc_html( number_format_i18n( $acso_analytics->found_posts ) ); ?></strong></span></div>

			<?php if ( $acso_analytics->have_posts() ) : ?>
				<div class="cards-grid" data-filter-list>
					<?php
					while ( $acso_analytics->have_posts() ) :
						$acso_analytics->the_post();
						$acso_post_dirs = get_the_terms( get_the_ID(), 'direction' );
						$acso_topic     = ( $acso_post_dirs && ! is_wp_error( $acso_post_dirs ) ) ? $acso_post_dirs[0] : (object) array( 'name' => __( 'Аналітика', 'acso' ) );
						get_template_part( 'template-parts/card', null, array( 'topic' => $acso_topic ) );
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

			<?php acso_news_pagination( $acso_analytics ); ?>
		</div>
	</div>
</section>

<?php
get_footer();
