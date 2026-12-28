<?php
/**
 * Small output helpers shared by templates.
 *
 * @package acso
 */

declare(strict_types=1);

/** Topic label: the category being viewed if the post has it, else its first one ("featured" is a flag, not a topic). */
function acso_topic( int $post_id ): ?WP_Term {
	$terms   = get_the_category( $post_id );
	$current = is_category() ? get_queried_object_id() : 0;
	foreach ( $terms as $term ) {
		if ( $term->term_id === $current ) {
			return $term;
		}
	}
	foreach ( $terms as $term ) {
		if ( 'featured' !== $term->slug ) {
			return $term;
		}
	}
	return null;
}

/** Lowercase Ukrainian dates; some hosts run PHP without mbstring. */
function acso_lower( string $s ): string {
	if ( function_exists( 'mb_strtolower' ) ) {
		return mb_strtolower( $s );
	}
	$up  = preg_split( '//u', 'АБВГҐДЕЄЖЗИІЇЙКЛМНОПРСТУФХЦЧШЩЬЮЯ', -1, PREG_SPLIT_NO_EMPTY );
	$low = preg_split( '//u', 'абвгґдеєжзиіїйклмнопрстуфхцчшщьюя', -1, PREG_SPLIT_NO_EMPTY );
	return str_replace( $up, $low, $s );
}

/** "7 листопада 2026": the uk locale capitalises month names. */
function acso_date(): string {
	return acso_lower( (string) get_the_date( 'j F Y' ) );
}

/** URL of the featured image, else of the first image in the article, else empty. */
function acso_image_url( int $post_id, string $size = 'medium_large' ): string {
	$url = (string) get_the_post_thumbnail_url( $post_id, $size );
	if ( $url ) {
		return $url;
	}
	return preg_match( '/<img[^>]+src=["\']([^"\']+)["\']/i', (string) get_post_field( 'post_content', $post_id ), $m ) ? $m[1] : '';
}

/** Featured image, else the first image in the article, else empty. */
function acso_card_image( int $post_id ): string {
	if ( has_post_thumbnail( $post_id ) ) {
		return get_the_post_thumbnail( $post_id, 'medium_large', array( 'alt' => '', 'loading' => 'lazy' ) );
	}
	if ( preg_match( '/<img[^>]+src=["\']([^"\']+)["\']/i', (string) get_post_field( 'post_content', $post_id ), $m ) ) {
		return sprintf( '<img src="%s" alt="" loading="lazy">', esc_url( $m[1] ) );
	}
	return '';
}

/** Archive pagination in the prototype's ul.pagination markup. */
function acso_pagination(): void {
	$links = paginate_links(
		array(
			'type'      => 'array',
			'mid_size'  => 1,
			'prev_text' => '&larr;',
			'next_text' => '&rarr;',
		)
	);
	if ( ! $links ) {
		return;
	}
	echo '<nav aria-label="' . esc_attr__( 'Сторінки', 'acso' ) . '"><ul class="pagination">';
	foreach ( $links as $link ) {
		echo '<li>' . wp_kses_post( str_replace( 'page-numbers dots', 'page-numbers is-gap', $link ) ) . '</li>';
	}
	echo '</ul></nav>';
}

/** Section header block at the top of a page. */
function acso_page_head( string $title, string $lead = '', string $image = '' ): void {
	$style = '';
	if ( $image ) {
		$style = sprintf( ' style="--head-image: url(\'%s\')"', esc_url( $image ) );
	}
	printf( '<section class="page-head%s"%s><div class="container"><h1>%s</h1>', $image ? ' page-head--image' : '', $style, esc_html( $title ) ); // phpcs:ignore
	if ( $lead ) {
		echo '<p class="page-head__lead">' . esc_html( $lead ) . '</p>';
	}
	echo '</div></section>';
}
