<?php
/**
 * Library archive "Бібліотека": PDF publications with direction chips, search and download.
 * Served at /biblioteka/ (see acso_is_library() in functions.php). Markup follows prototype/library.html.
 *
 * @package acso
 */

get_header();

/** Same six directions the prototype library shows as chips. */
$acso_chip_slugs = array( 'democracy', 'civil-society', 'self-government', 'legislation', 'recovery', 'security' );

$acso_base       = home_url( '/biblioteka/' );
$acso_direction  = acso_news_direction_param();
$acso_q          = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
$acso_directions = array_values( array_filter( acso_directions(), static fn( $t ) => in_array( $t->slug, $acso_chip_slugs, true ) ) );

$acso_args = array(
	'post_type'      => 'attachment',
	'post_status'    => 'inherit',
	'post_mime_type' => 'application/pdf',
	'posts_per_page' => 12,
	'paged'          => max( 1, (int) get_query_var( 'paged' ) ),
	'orderby'        => 'date',
	'order'          => 'DESC',
);
if ( $acso_direction ) {
	$acso_args['tax_query'] = array( array( 'taxonomy' => 'direction', 'field' => 'slug', 'terms' => $acso_direction ) );
}
if ( '' !== $acso_q ) {
	$acso_args['s'] = $acso_q;
}
$acso_library = new WP_Query( $acso_args );

acso_page_head(
	__( 'Бібліотека', 'acso' ),
	__( 'Попередні видання Асоціації: посібники, збірники практик, методичні рекомендації та дослідження минулих років.', 'acso' ),
	get_template_directory_uri() . '/assets/img/head-library.jpg'
);
?>

<section class="section section--tight">
	<div class="container">
		<div class="archive-toolbar">
			<form class="search-field" id="library-search" role="search" method="get" action="<?php echo esc_url( $acso_base ); ?>" data-news-search>
				<svg class="search-field__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><line x1="20" y1="20" x2="16.5" y2="16.5"></line></svg>
				<label class="visually-hidden" for="archive-q"><?php esc_html_e( 'Пошук', 'acso' ); ?></label>
				<input type="search" id="archive-q" name="q" value="<?php echo esc_attr( $acso_q ); ?>" placeholder="<?php esc_attr_e( 'Пошук видань…', 'acso' ); ?>" autocomplete="off">
				<?php if ( $acso_direction ) : ?><input type="hidden" name="direction" value="<?php echo esc_attr( $acso_direction ); ?>"><?php endif; ?>
			</form>
			<?php if ( $acso_directions ) : ?>
				<div class="chips chips--scroll" role="group" aria-label="<?php esc_attr_e( 'Тематичний напрям', 'acso' ); ?>" data-news-chips>
					<span class="chips__label"><?php esc_html_e( 'Тематичний напрям:', 'acso' ); ?></span>
					<a class="chip" href="<?php echo esc_url( add_query_arg( array_filter( array( 'q' => $acso_q ) ), $acso_base ) ); ?>" aria-pressed="<?php echo '' === $acso_direction ? 'true' : 'false'; ?>"><?php esc_html_e( 'Усі напрями', 'acso' ); ?></a>
					<?php foreach ( $acso_directions as $acso_dir ) : ?>
						<a class="chip" href="<?php echo esc_url( add_query_arg( array_filter( array( 'direction' => $acso_dir->slug, 'q' => $acso_q ) ), $acso_base ) ); ?>" aria-pressed="<?php echo $acso_direction === $acso_dir->slug ? 'true' : 'false'; ?>"><?php echo esc_html( $acso_dir->name ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<div data-news-results>
			<div class="archive-meta"><span><?php esc_html_e( 'Показано видань:', 'acso' ); ?> <strong><?php echo esc_html( number_format_i18n( $acso_library->found_posts ) ); ?></strong></span></div>

			<?php if ( $acso_library->have_posts() ) : ?>
				<div class="cards-grid cards-grid--4">
					<?php
					$acso_covers = array( '', 'cover--light', 'cover--accent', 'cover--gray' );
					$acso_i      = 0;
					while ( $acso_library->have_posts() ) :
						$acso_library->the_post();
						$acso_file   = wp_get_attachment_url( get_the_ID() );
						$acso_title  = trim( str_replace( '_', ' ', get_the_title() ) );
						$acso_dirs   = get_the_terms( get_the_ID(), 'direction' );
						$acso_topic  = ( $acso_dirs && ! is_wp_error( $acso_dirs ) ) ? $acso_dirs[0]->name : __( 'Бібліотека', 'acso' );
						$acso_year   = get_the_date( 'Y' );
						$acso_cover  = $acso_covers[ $acso_i % 4 ];
						++$acso_i;
						?>
						<article class="post-card pub-card">
							<div class="post-card__media">
								<div class="cover <?php echo esc_attr( $acso_cover ); ?>" aria-hidden="true">
									<span class="cover__label"><?php esc_html_e( 'АСН · Бібліотека', 'acso' ); ?></span>
									<span class="cover__title"><?php echo esc_html( $acso_title ); ?></span>
									<span class="cover__year"><?php echo esc_html( $acso_year ); ?></span>
								</div>
							</div>
							<div class="post-card__body">
								<div class="post-card__meta">
									<span class="topic"><?php echo esc_html( $acso_topic ); ?></span>
									<span class="post-card__date"><?php echo esc_html( $acso_year ); ?></span>
								</div>
								<h3 class="post-card__title"><a href="<?php echo esc_url( $acso_file ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $acso_title ); ?></a></h3>
								<div class="post-card__actions">
									<a class="btn btn-outline btn-sm" href="<?php echo esc_url( $acso_file ); ?>" download><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11"/><path d="m7 10 5 5 5-5"/><path d="M5 20h14"/></svg> PDF</a>
								</div>
							</div>
						</article>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
			<?php else : ?>
				<div class="empty-state">
					<h3><?php esc_html_e( 'Нічого не знайдено', 'acso' ); ?></h3>
					<p><?php esc_html_e( 'Спробуйте інший запит або оберіть «Усі напрями».', 'acso' ); ?></p>
				</div>
			<?php endif; ?>

			<?php acso_news_pagination( $acso_library ); ?>
		</div>
	</div>
</section>

<?php
get_footer();
