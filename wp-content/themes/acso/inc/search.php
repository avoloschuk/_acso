<?php
/**
 * Site search: title, excerpt and the visible text of the post body.
 *
 * Default WP search runs LIKE on raw post_content, so it also matches HTML
 * (link URLs such as blog.liga.net). Here the body is stored once as plain
 * visible text in post meta _acso_search_text and searched instead.
 */

const ACSO_SEARCH_META  = '_acso_search_text';
const ACSO_SEARCH_TYPES = array( 'post', 'attachment' ); // Library PDFs are attachments.

/** Elements whose content is never shown as text. */
const ACSO_SEARCH_SKIP_TAGS = array( 'script', 'style', 'noscript', 'template', 'iframe', 'object', 'svg', 'textarea', 'select' );
const ACSO_SEARCH_VOID_TAGS = array( 'area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input', 'link', 'meta', 'param', 'source', 'track', 'wbr' );

/**
 * Visible text of an HTML body. Plain tag scan (no DOM extension on the web side):
 * comments, script/style-like blocks and elements hidden with the hidden attribute,
 * display:none or visibility:hidden are dropped together with their content.
 * Link and other inline text is kept.
 */
function acso_plain_text( string $html ): string {
	$html   = strip_shortcodes( $html );
	$html   = preg_replace( '~<!--.*?-->~s', ' ', $html );
	$parts  = preg_split( '~(<[^>]+>)~', $html, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY );
	$out    = '';
	$skip   = null; // Tag name of the element being skipped.
	$depth  = 0;
	foreach ( $parts as $part ) {
		if ( '<' !== $part[0] || ! preg_match( '~^<(/?)([a-zA-Z][a-zA-Z0-9-]*)~', $part, $m ) ) {
			if ( null === $skip ) {
				$out .= $part;
			}
			continue;
		}
		$closing = '/' === $m[1];
		$name    = strtolower( $m[2] );
		if ( null !== $skip ) {
			if ( $name === $skip ) {
				$depth += $closing ? -1 : 1;
				if ( 0 === $depth ) {
					$skip = null;
				}
			}
			continue;
		}
		if ( ! $closing && ! in_array( $name, ACSO_SEARCH_VOID_TAGS, true ) ) {
			$hidden = in_array( $name, ACSO_SEARCH_SKIP_TAGS, true )
				|| preg_match( '~\shidden(\s|=|/|>)~i', $part )
				|| preg_match( '~style\s*=\s*["\'][^"\']*(display\s*:\s*none|visibility\s*:\s*hidden)~i', $part );
			if ( $hidden && '/>' !== substr( $part, -2 ) ) {
				$skip  = $name;
				$depth = 1;
				continue;
			}
		}
		$out .= ' ';
	}
	$text = html_entity_decode( $out, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	return trim( preg_replace( '~\s+~u', ' ', $text ) );
}

/** Keep the plain-text copy in sync when a post is saved. */
function acso_search_store_text( int $post_id, WP_Post $post ): void {
	if ( ! in_array( $post->post_type, ACSO_SEARCH_TYPES, true ) || wp_is_post_revision( $post_id ) ) {
		return;
	}
	update_post_meta( $post_id, ACSO_SEARCH_META, acso_plain_text( $post->post_content ) );
}
add_action( 'save_post', 'acso_search_store_text', 20, 2 );

/** Fill the plain-text copy for posts that do not have it yet (run with wp eval). */
function acso_search_backfill(): int {
	$ids = get_posts(
		array(
			'post_type'      => ACSO_SEARCH_TYPES,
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
 * Replace the default search clause: every word must appear in the title, the excerpt,
 * the visible body text or the name of an assigned term (category, tag, direction,
 * resource centre). Substring match, not whole words.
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
			"({$wpdb->posts}.post_title LIKE %s OR {$wpdb->posts}.post_excerpt LIKE %s OR {$wpdb->posts}.ID IN (SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = %s AND meta_value LIKE %s) OR {$wpdb->posts}.ID IN (SELECT tr.object_id FROM {$wpdb->term_relationships} tr INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id INNER JOIN {$wpdb->terms} t ON t.term_id = tt.term_id WHERE t.name LIKE %s))",
			$like,
			$like,
			ACSO_SEARCH_META,
			$like,
			$like
		);
	}
	return $parts ? ' AND (' . implode( ' AND ', $parts ) . ') ' : $search;
}
add_filter( 'posts_search', 'acso_search_clause', 10, 2 );
