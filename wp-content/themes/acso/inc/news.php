<?php
/**
 * News archive ("Новини Асоціації"): news posts, filtered by direction and search.
 *
 * @package acso
 */

/** Category slugs that say nothing about a single post (shown as "Новини" instead). */
const ACSO_NEWS_SKIP_CATEGORIES = array( 'news', 'featured', 'blogs' );

/**
 * News = category «НОВИНИ» plus curated «featured» posts. The newest association
 * items (2026) sit in featured + blogs, not in «НОВИНИ», so both are needed.
 *
 * @return array{ids: int[], tt_ids: int[]}
 */
function acso_news_categories(): array {
	$ids   = array();
	$tt    = array();
	foreach ( array( 'news', 'featured' ) as $slug ) {
		$term = get_term_by( 'slug', $slug, 'category' );
		if ( $term ) {
			$ids[] = (int) $term->term_id;
			$tt[]  = (int) $term->term_taxonomy_id;
		}
	}
	return array( 'ids' => $ids, 'tt_ids' => $tt );
}

/** Topic label for a news card: the most specific category, else "Новини". */
function acso_news_topic( WP_Post $post ): object {
	foreach ( get_the_category( $post->ID ) as $term ) {
		if ( ! in_array( $term->slug, ACSO_NEWS_SKIP_CATEGORIES, true ) ) {
			return $term;
		}
	}
	return (object) array( 'name' => __( 'Новини', 'acso' ) );
}

/** Query for the news archive, honouring ?direction= and ?q=. */
function acso_news_query(): WP_Query {
	$args = array(
		'post_status'         => 'publish',
		'category__in'        => acso_news_categories()['ids'],
		'ignore_sticky_posts' => true,
		'posts_per_page'      => 12,
		'paged'               => max( 1, (int) get_query_var( 'paged' ) ),
	);
	$direction = acso_news_direction_param();
	$q   = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
	if ( $direction ) {
		$args['tax_query'] = array( array( 'taxonomy' => 'direction', 'field' => 'slug', 'terms' => $direction ) );
	}
	if ( '' !== $q ) {
		$args['s'] = $q;
	}
	return new WP_Query( $args );
}

/**
 * Thematic directions for the filter chips (taxonomy "direction", ordered by acso_order).
 *
 * @return WP_Term[]
 */
function acso_news_directions(): array {
	return acso_directions();
}

/** Mosaic pool: the five latest news posts that have an image. */
function acso_news_pool(): array {
	$posts = get_posts( array(
		'post_status'         => 'publish',
		'category__in'        => acso_news_categories()['ids'],
		'ignore_sticky_posts' => true,
		'numberposts'         => 20,
	) );
	$pool = array();
	foreach ( $posts as $post ) {
		$img = acso_image_url( $post->ID, 'large' );
		if ( '' === $img ) {
			continue;
		}
		$pool[] = array(
			'title'    => html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' ),
			'date'     => acso_lower( (string) get_the_date( 'j F, Y', $post ) ),
			'href'     => get_permalink( $post ),
			'img'      => $img,
			'tags'     => acso_news_topic( $post )->name,
			'featured' => true,
		);
		if ( count( $pool ) >= 5 ) {
			break;
		}
	}
	return $pool;
}

/** Pagination for the news archive, keeping the active direction and search. */
function acso_news_pagination( WP_Query $query ): void {
	if ( $query->max_num_pages < 2 ) {
		return;
	}
	$args = array_filter( array(
		'direction' => acso_news_direction_param(),
		'q'   => isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '',
		'center'    => acso_rc_center_param(),
	) );
	$links = paginate_links( array(
		'base'      => acso_is_library() ? home_url( '/library/?paged=%#%' ) : str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
		'format'    => '',
		'current'   => max( 1, (int) get_query_var( 'paged' ) ),
		'total'     => $query->max_num_pages,
		'type'      => 'array',
		'prev_text' => '&larr;',
		'next_text' => '&rarr;',
		'add_args'  => $args,
	) );
	if ( ! $links ) {
		return;
	}
	echo '<nav aria-label="' . esc_attr__( 'Сторінки', 'acso' ) . '"><ul class="pagination">';
	foreach ( $links as $link ) {
		echo '<li>' . wp_kses_post( str_replace( 'page-numbers dots', 'page-numbers is-gap', $link ) ) . '</li>';
	}
	echo '</ul></nav>';
}

/** Active direction slug from ?direction=, sanitised. */
function acso_news_direction_param(): string {
	return isset( $_GET['direction'] ) ? sanitize_title( wp_unslash( $_GET['direction'] ) ) : '';
}
