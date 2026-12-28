<?php
/**
 * RC network page "/mereja/": stats, Ukraine map with centre list, partner news by centre.
 * Markup follows prototype/network.html.
 *
 * @package acso
 */

get_header();

$acso_centers = acso_rc_centers();
$acso_active  = isset( $acso_centers[ ACSO_RC_DEFAULT ] ) ? ACSO_RC_DEFAULT : array_key_first( $acso_centers );
$acso_current = $acso_centers[ $acso_active ];
$acso_blog    = home_url( '/category/blogs/' );

/* Partner news block: its own centre filter (?news_center=), so it does not move the map. */
$acso_news_center = isset( $_GET['news_center'] ) ? sanitize_title( wp_unslash( $_GET['news_center'] ) ) : '';
if ( ! isset( $acso_centers[ $acso_news_center ] ) ) {
	$acso_news_center = '';
}
$acso_news_args = array(
	'post_status'         => 'publish',
	'category_name'       => 'blogs',
	'ignore_sticky_posts' => true,
	'posts_per_page'      => 6,
);
if ( $acso_news_center ) {
	$acso_news_args['tax_query'] = array( array( 'taxonomy' => 'rc_center', 'field' => 'slug', 'terms' => $acso_news_center ) );
}
$acso_news = new WP_Query( $acso_news_args );

acso_page_head(
	__( 'Мережа ресурсних центрів', 'acso' ),
	__( 'Регіональні ресурсні центри надають експертну, методичну й юридичну підтримку громадян, ОСББ й організацій.', 'acso' ),
	get_template_directory_uri() . '/assets/img/head-network.jpg'
);
?>

<section class="section section--tight">
	<div class="container">
		<div class="stats">
			<?php foreach ( acso_rc_stats() as $acso_stat ) : ?>
				<div class="stat"><span class="stat__value"><?php echo esc_html( $acso_stat['value'] ); ?></span><span class="stat__label"><?php echo esc_html( $acso_stat['label'] ); ?></span></div>
			<?php endforeach; ?>
		</div>

		<div class="section-header">
			<h2><?php esc_html_e( 'Карта мережі', 'acso' ); ?></h2>
		</div>
		<div class="network-layout" data-network>
			<?php
			// Map + markers as in prototype/network.html (synced to assets/html by scripts/sync-theme-assets.sh).
			$acso_map = get_template_directory() . '/assets/html/ua-map-network.html';
			if ( file_exists( $acso_map ) ) {
				readfile( $acso_map ); // phpcs:ignore WordPress.Security.EscapeOutput -- local theme file.
			}
			?>
			<div class="center-panel" aria-live="polite">
				<span class="topic"><?php esc_html_e( 'Ресурсний центр', 'acso' ); ?></span>
				<h3 data-center-name><?php echo esc_html( $acso_current['name'] ); ?></h3>
				<p class="center-panel__region" data-center-region><?php echo esc_html( $acso_current['region'] ); ?></p>
				<p><?php esc_html_e( 'Консультації для ОСН та громадських організацій, супровід бюджету участі, навчання для депутатів місцевих рад.', 'acso' ); ?></p>
				<a href="<?php echo esc_url( add_query_arg( 'center', $acso_active, $acso_blog ) ); ?>" class="btn btn-primary btn-sm" data-center-link data-base="<?php echo esc_url( $acso_blog ); ?>"><?php esc_html_e( 'Новини центру →', 'acso' ); ?></a>
				<ul class="center-list" aria-label="<?php esc_attr_e( 'Перелік ресурсних центрів', 'acso' ); ?>">
					<?php foreach ( $acso_centers as $acso_slug => $acso_c ) : ?>
						<li><button type="button" data-center-item="<?php echo esc_attr( $acso_slug ); ?>" data-name="<?php echo esc_attr( $acso_c['name'] ); ?>" data-region="<?php echo esc_attr( $acso_c['region'] ); ?>"<?php echo $acso_slug === $acso_active ? ' class="is-active"' : ''; ?>><?php echo esc_html( $acso_c['name'] ); ?><small><?php echo esc_html( $acso_c['region'] ); ?></small></button></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</div>
</section>

<section class="section bg-light" id="partners-news">
	<div class="container">
		<div class="section-header">
			<h2><?php esc_html_e( 'Новини партнерів', 'acso' ); ?></h2>
			<a href="<?php echo esc_url( $acso_blog ); ?>" class="link-arrow"><?php esc_html_e( 'Всі новини партнерів →', 'acso' ); ?></a>
		</div>
		<form class="toolbar-row" method="get" action="<?php echo esc_url( home_url( '/mereja/' ) ); ?>#partners-news" data-news-search>
			<div class="form-field">
				<label class="form-label" for="news-center"><?php esc_html_e( 'Ресурсний центр', 'acso' ); ?></label>
				<select class="select" id="news-center" name="news_center" data-news-center>
					<option value=""><?php esc_html_e( 'Усі ресурсні центри', 'acso' ); ?></option>
					<?php foreach ( $acso_centers as $acso_slug => $acso_c ) : ?>
						<option value="<?php echo esc_attr( $acso_slug ); ?>"<?php selected( $acso_news_center, $acso_slug ); ?>><?php echo esc_html( $acso_c['name'] ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<noscript><button type="submit" class="btn btn-outline btn-sm"><?php esc_html_e( 'Показати', 'acso' ); ?></button></noscript>
		</form>
		<div data-news-results>
			<?php if ( $acso_news->have_posts() ) : ?>
				<div class="cards-grid">
					<?php
					while ( $acso_news->have_posts() ) :
						$acso_news->the_post();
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
					<p><?php esc_html_e( 'Оберіть інший ресурсний центр.', 'acso' ); ?></p>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php
// Legacy page text (about the network, centre contacts, results), laid out to the width of the cards above.
while ( have_posts() ) :
	the_post();
	if ( '' !== trim( get_the_content() ) ) :
		ob_start();
		the_content();
		$acso_html = (string) ob_get_clean();
		// Display-only clean-up of the legacy markup; the stored content is not changed.
		$acso_html = (string) preg_replace( '/\s(?:style|align)="[^"]*"/u', '', $acso_html );
		$acso_html = (string) preg_replace( '#<p>(?:\s|&nbsp;|\x{00A0})*</p>#u', '', $acso_html );
		$acso_html = (string) preg_replace( '/mailto:(?:%20|%|\s)+/u', 'mailto:', $acso_html );
		$acso_html = (string) preg_replace( '#<p[^>]*>\s*(?:<span>)?\s*<strong>(?:<span>)?([^<]*?):?\s*(?:</span>)?</strong>\s*(?:</span>)?\s*</p>#u', '<h2>$1</h2>', $acso_html );
		// Contact cards: the city in <strong> becomes the card title, so drop its trailing punctuation.
		$acso_html = (string) preg_replace( '#[,:]\s*((?:</span>)?\s*</strong>)#u', '$1', $acso_html );
		$acso_html = (string) preg_replace( '#(</strong>(?:</span>)?)\s*,#u', '$1', $acso_html );
		$acso_html = (string) preg_replace( '#(РЕЗУЛЬТАТИ[^<]*</h2>\s*)<ul>#u', '$1<ul class="network-info__results">', $acso_html );
		?>
		<section class="section">
			<div class="container network-info">
				<?php echo $acso_html; // phpcs:ignore WordPress.Security.EscapeOutput -- post content already filtered by the_content. ?>
			</div>
		</section>
		<?php
	endif;
endwhile;

get_footer();
