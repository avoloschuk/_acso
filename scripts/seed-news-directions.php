<?php
/**
 * DEV ONLY. Provisional direction tagging of news posts by keywords in title and excerpt.
 * Not client-approved (see _docs/client-questions.md, Q5). Run inside the dev container:
 *   docker cp scripts/seed-news-directions.php acso-local-wp-dev-1:/tmp/ && \
 *   docker exec acso-local-wp-dev-1 php /tmp/seed-news-directions.php
 */
require '/var/www/html/wp-load.php';

$rules = array(
	'democracy'       => array( 'демократ', 'громадськ слухан', 'бюджет участі', 'участі', 'участь' ),
	'civil-society'   => array( 'громадянськ', 'громадські організац', 'громадські ініціатив' ),
	'self-government' => array( 'самоврядуван', 'органи самоорганізац', 'статут' ),
	'legislation'     => array( 'закон', 'законодав', 'постанов', 'законопроєкт', 'правов' ),
	'recovery'        => array( 'відновл', 'відбудов', 'реінтеграц', 'деокупов', 'прифронтов' ),
	'security'        => array( 'безпек', 'укриття', 'війн', 'оповіщ', 'воєнн', 'стійкост' ),
	'transparency'    => array( 'прозор', 'відкритост', 'бюджет', 'звіт' ),
	'education'       => array( 'навчан', 'школ', 'тренінг', 'освіт', 'стажуван' ),
	'gender'          => array( 'гендер', 'жінок', 'жіноч' ),
	'digital'         => array( 'цифров', 'онлайн', 'електронн', 'петиц', 'дистанційн' ),
);

$news  = get_category_by_slug( 'news' );
$feat  = get_category_by_slug( 'featured' );
$posts = get_posts( array(
	'post_status'  => 'publish',
	'category__in' => array( $news->term_id, $feat->term_id, get_category_by_slug( 'analytics' )->term_id ),
	'numberposts'  => -1,
) );

$tagged = 0;
$none   = 0;
foreach ( $posts as $post ) {
	// Title and excerpt only; one direction per post (first match in the order above).
	$text = mb_strtolower( $post->post_title . ' ' . $post->post_excerpt );
	$slug = '';
	foreach ( $rules as $candidate => $words ) {
		foreach ( $words as $word ) {
			if ( false !== mb_strpos( $text, mb_strtolower( $word ) ) ) {
				$slug = $candidate;
				break 2;
			}
		}
	}
	if ( '' !== $slug ) {
		wp_set_object_terms( $post->ID, array( $slug ), 'direction', false );
		$tagged++;
	} else {
		wp_set_object_terms( $post->ID, array(), 'direction', false );
		$none++;
	}
}
echo "tagged={$tagged} untagged={$none}\n";
foreach ( array_keys( $rules ) as $slug ) {
	$term = get_term_by( 'slug', $slug, 'direction' );
	echo str_pad( $slug, 16 ) . ( $term ? $term->count : 'missing' ) . "\n";
}
