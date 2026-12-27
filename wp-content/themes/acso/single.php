<?php
/**
 * Article page, prototype news-single.html.
 *
 * @package acso
 */

get_header();

while ( have_posts() ) :
	the_post();
	$acso_topic = acso_topic( get_the_ID() );
	$acso_url   = rawurlencode( get_permalink() );
	?>
	<section class="page-head page-head--image" style="--head-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/img/head-news.jpg' ); ?>')">
		<div class="container">
			<h1><?php the_title(); ?></h1>
			<div class="article-head__meta">
				<?php if ( $acso_topic ) : ?><a class="topic" href="<?php echo esc_url( get_category_link( $acso_topic ) ); ?>"><?php echo esc_html( $acso_topic->name ); ?></a><?php endif; ?>
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( acso_date() ); ?></time>
			</div>
		</div>
	</section>
	<section class="section section--tight">
		<div class="container">
			<div class="article-layout">
				<article>
					<?php if ( has_post_thumbnail() && ! str_contains( (string) get_the_content(), '<img' ) ) : ?>
						<figure class="article-cover"><?php the_post_thumbnail( 'large' ); ?></figure>
					<?php endif; ?>
					<div class="prose"><?php the_content(); ?></div>
				</article>
				<aside class="article-aside">
					<div class="article-aside__sticky">
						<div class="aside-box">
							<h3><?php esc_html_e( 'Поширити', 'acso' ); ?></h3>
							<div class="share">
								<?php // ui-chrome.js appends the page URL to links ending in "=", so hrefs stay bare here. ?>
								<a class="share__btn" href="https://www.facebook.com/sharer/sharer.php?u=" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M13.5 21v-7.5h2.6l.4-3h-3V8.6c0-.9.3-1.5 1.5-1.5h1.6V4.4c-.3 0-1.2-.1-2.3-.1-2.3 0-3.8 1.4-3.8 3.9v2.3H8v3h2.5V21h3z"/></svg></a>
								<a class="share__btn" href="https://t.me/share/url?url=" target="_blank" rel="noopener noreferrer" aria-label="Telegram"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M21.5 4.3 18.4 19c-.2 1-.8 1.3-1.7.8l-4.6-3.4-2.2 2.1c-.3.3-.5.5-1 .5l.3-4.7 8.6-7.8c.4-.3-.1-.5-.6-.2L6.6 13 2 11.6c-1-.3-1-1 .2-1.5l17.9-6.9c.8-.3 1.6.2 1.4 1.1z"/></svg></a>
								<button type="button" class="share__btn" data-copy-link><span>Копіювати</span></button>
							</div>
						</div>
					</div>
				</aside>
			</div>
		</div>
	</section>
	<?php
	if ( $acso_topic ) :
		$acso_related = new WP_Query(
			array(
				'cat'                 => $acso_topic->term_id,
				'post__not_in'        => array( get_the_ID() ),
				'posts_per_page'      => 3,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);
		if ( $acso_related->have_posts() ) :
			?>
			<section class="section related">
				<div class="container">
					<div class="section-header">
						<h2><?php esc_html_e( 'Інші матеріали', 'acso' ); ?></h2>
						<a href="<?php echo esc_url( get_category_link( $acso_topic ) ); ?>" class="link-arrow"><?php esc_html_e( 'Всі матеріали', 'acso' ); ?> &rarr;</a>
					</div>
					<div class="cards-grid">
						<?php
						while ( $acso_related->have_posts() ) {
							$acso_related->the_post();
							get_template_part( 'template-parts/card' );
						}
						wp_reset_postdata();
						?>
					</div>
				</div>
			</section>
			<?php
		endif;
	endif;
endwhile;

get_footer();
