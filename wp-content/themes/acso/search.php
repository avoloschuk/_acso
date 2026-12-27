<?php
/**
 * Search results, prototype search.html.
 *
 * @package acso
 */

get_header();

global $wp_query;
$acso_query = get_search_query();
?>
<section class="page-head">
	<div class="container">
		<h1><?php esc_html_e( 'Пошук по сайту', 'acso' ); ?></h1>
		<form class="search-field search-field--lg" role="search" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">
			<svg class="search-field__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><line x1="20" y1="20" x2="16.5" y2="16.5"></line></svg>
			<label class="visually-hidden" for="site-q"><?php esc_html_e( 'Пошуковий запит', 'acso' ); ?></label>
			<input type="search" id="site-q" name="s" value="<?php echo esc_attr( $acso_query ); ?>" placeholder="<?php esc_attr_e( 'Що ви шукаєте?', 'acso' ); ?>">
			<button type="submit" class="btn btn-primary"><?php esc_html_e( 'Знайти', 'acso' ); ?></button>
		</form>
	</div>
</section>
<section class="section section--tight">
	<div class="container">
		<?php if ( '' === trim( $acso_query ) ) : ?>
			<p class="search-summary"><?php esc_html_e( 'Введіть запит, щоб побачити результати', 'acso' ); ?></p>
		<?php elseif ( have_posts() ) : ?>
			<p class="search-summary">За запитом <strong>«<?php echo esc_html( $acso_query ); ?>»</strong> знайдено: <strong><?php echo (int) $wp_query->found_posts; ?></strong></p>
			<ul class="results">
				<?php
				while ( have_posts() ) :
					the_post();
					$acso_topic = acso_topic( get_the_ID() );
					?>
					<li class="result">
						<div class="result__meta"><span class="result__type"><?php echo esc_html( $acso_topic->name ?? __( 'Сторінка', 'acso' ) ); ?></span><span><?php echo esc_html( acso_date() ); ?></span></div>
						<h3 class="result__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<p class="result__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 30, '…' ) ); ?></p>
					</li>
				<?php endwhile; ?>
			</ul>
			<?php acso_pagination(); ?>
		<?php else : ?>
			<div class="empty-state"><h3><?php esc_html_e( 'Нічого не знайдено', 'acso' ); ?></h3><p><?php esc_html_e( 'Перевірте написання або спробуйте коротший запит.', 'acso' ); ?></p></div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
