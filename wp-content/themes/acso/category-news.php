<?php
/**
 * Archive "Новини Асоціації" (category news): mosaic, tag chips, search, cards.
 *
 * @package acso
 */

get_header();

$acso_base = get_category_link( get_category_by_slug( 'news' ) );
$acso_tag  = isset( $_GET['tag'] ) ? sanitize_title( wp_unslash( $_GET['tag'] ) ) : '';
$acso_q    = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
$acso_news = acso_news_query();
$acso_tags = acso_news_tags();

acso_page_head(
	__( 'Новини Асоціації', 'acso' ),
	__( 'Новини організації, проєктів, заходів, навчань і конференцій, анонси подій.', 'acso' ),
	get_template_directory_uri() . '/assets/img/head-news.jpg'
);
?>

<section class="section section--tight news-mosaic-section" aria-label="<?php esc_attr_e( 'Останні новини', 'acso' ); ?>">
	<div class="container">
		<div class="news-mosaic" data-news-mosaic>
			<div class="news-mosaic__grid" data-news-mosaic-grid>
				<div class="news-mosaic__cell" data-mosaic-slot="tl"></div>
				<div class="news-mosaic__cell news-mosaic__cell--feat" data-mosaic-slot="feat"></div>
				<div class="news-mosaic__cell" data-mosaic-slot="tr"></div>
				<div class="news-mosaic__cell" data-mosaic-slot="bl"></div>
				<div class="news-mosaic__cell" data-mosaic-slot="br"></div>
			</div>
			<div class="news-mosaic__foot">
				<a href="#news-search" class="link-arrow"><?php esc_html_e( 'Усі новини', 'acso' ); ?> &rarr;</a>
				<div class="news-mosaic__controls">
					<button type="button" class="hero-slider__arrow hero-slider__arrow--prev" data-mosaic-prev aria-label="<?php esc_attr_e( 'Новіші матеріали', 'acso' ); ?>">
						<span aria-hidden="true">&#8592;</span>
					</button>
					<p class="news-mosaic__hint" data-mosaic-hint aria-live="polite"></p>
					<button type="button" class="hero-slider__arrow hero-slider__arrow--next" data-mosaic-next aria-label="<?php esc_attr_e( 'Наступні матеріали', 'acso' ); ?>">
						<span aria-hidden="true">&#8594;</span>
					</button>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section section--tight">
	<div class="container">
		<div class="archive-toolbar">
			<form class="search-field" id="news-search" role="search" method="get" action="<?php echo esc_url( $acso_base ); ?>" data-news-search>
				<svg class="search-field__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><line x1="20" y1="20" x2="16.5" y2="16.5"></line></svg>
				<label class="visually-hidden" for="archive-q"><?php esc_html_e( 'Пошук', 'acso' ); ?></label>
				<input type="search" id="archive-q" name="q" value="<?php echo esc_attr( $acso_q ); ?>" placeholder="<?php esc_attr_e( 'Пошук у новинах…', 'acso' ); ?>" autocomplete="off">
				<?php if ( $acso_tag ) : ?><input type="hidden" name="tag" value="<?php echo esc_attr( $acso_tag ); ?>"><?php endif; ?>
			</form>
			<?php if ( $acso_tags ) : ?>
				<div class="chips chips--scroll" role="group" aria-label="<?php esc_attr_e( 'Теги', 'acso' ); ?>" data-news-chips>
					<span class="chips__label"><?php esc_html_e( 'Теги:', 'acso' ); ?></span>
					<?php
					$acso_all_args = array_filter( array( 'q' => $acso_q ) );
					?>
					<a class="chip" href="<?php echo esc_url( add_query_arg( $acso_all_args, $acso_base ) ); ?>" aria-pressed="<?php echo '' === $acso_tag ? 'true' : 'false'; ?>"><?php esc_html_e( 'Усі', 'acso' ); ?></a>
					<?php foreach ( $acso_tags as $acso_chip ) : ?>
						<a class="chip" href="<?php echo esc_url( add_query_arg( array_filter( array( 'tag' => $acso_chip->slug, 'q' => $acso_q ) ), $acso_base ) ); ?>" aria-pressed="<?php echo $acso_tag === $acso_chip->slug ? 'true' : 'false'; ?>"><?php echo esc_html( $acso_chip->name ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<div data-news-results>
		<div class="archive-meta"><span><?php esc_html_e( 'Знайдено матеріалів:', 'acso' ); ?> <strong><?php echo esc_html( number_format_i18n( $acso_news->found_posts ) ); ?></strong></span></div>

		<?php if ( $acso_news->have_posts() ) : ?>
			<div class="cards-grid" data-filter-list>
				<?php
				while ( $acso_news->have_posts() ) :
					$acso_news->the_post();
					get_template_part( 'template-parts/card', null, array( 'topic' => acso_news_topic( get_post() ) ) );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<div class="empty-state">
				<h3><?php esc_html_e( 'Нічого не знайдено', 'acso' ); ?></h3>
				<p><?php esc_html_e( 'Спробуйте інший запит або оберіть «Усі».', 'acso' ); ?></p>
			</div>
		<?php endif; ?>

		<?php acso_news_pagination( $acso_news ); ?>
		</div>
	</div>
</section>

<?php
get_footer();
