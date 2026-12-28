<?php
/**
 * Site search: title, excerpt and the visible text of the post body.
 *
 * Default WP search runs LIKE on raw post_content, so it also matches HTML
 * (link URLs such as blog.liga.net). Here the body is stored once as plain
 * visible text in post meta _acso_search_text and searched instead.
 */

const ACSO_SEARCH_META = '_acso_search_text';

/** Visible text of an HTML body: tags, scripts, shortcodes and attributes removed. */
function acso_plain_text( string $html ): string {
	$html = strip_shortcodes( $html );
	$html = preg_replace( '~<(script|style)\b[^>]*>.*?</\1>~is', ' ', $html );
	$html = preg_replace( '~<[^>]+>~', ' ', $html );
	$text = html_entity_decode( (string) $html, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	return trim( preg_replace( '~\s+~u', ' ', $text ) );
}

/** Keep the plain-text copy in sync when a post is saved. */
function acso_search_store_text( int $post_id, WP_Post $post ): void {
	if ( 'post' !== $post->post_type || wp_is_post_revision( $post_id ) ) {
		return;
	}
	update_post_meta( $post_id, ACSO_SEARCH_META, acso_plain_text( $post->post_content ) );
}
add_action( 'save_post', 'acso_search_store_text', 20, 2 );

/** Fill the plain-text copy for posts that do not have it yet (run with wp eval). */
function acso_search_backfill(): int {
	$ids = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array( 'key' => ACSO_SEARCH_META, 'compare' => 'NOT EXISTS' ),
			),
		)
	);
	foreach ( $ids as $id ) {
		$post = get_post( $id );
		update_post_meta( $id, ACSO_SEARCH_META, acso_plain_text( $post->post_content ) );
	}
	return count( $ids );
}

/**
 * Replace the default search clause: every word must appear in the title,
 * the excerpt or the visible body text. Substring match, not whole words.
 */
function acso_search_clause( string $search, WP_Query $query ): string {
	$s = trim( (string) $query->get( 's' ) );
	if ( '' === $s ) {
		return $search;
	}
	global $wpdb;
	$words  = array_slice( preg_split( '~\s+~u', $s, -1, PREG_SPLIT_NO_EMPTY ), 0, 5 );
	$parts  = array();
	foreach ( $words as $word ) {
		$like  = '%' . $wpdb->esc_like( $word ) . '%';
		$parts[] = $wpdb->prepare(
			"({$wpdb->posts}.post_title LIKE %s OR {$wpdb->posts}.post_excerpt LIKE %s OR {$wpdb->posts}.ID IN (SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = %s AND meta_value LIKE %s))",
			$like,
			$like,
			ACSO_SEARCH_META,
			$like
		);
	}
	return $parts ? ' AND (' . implode( ' AND ', $parts ) . ') ' : $search;
}
add_filter( 'posts_search', 'acso_search_clause', 10, 2 );
