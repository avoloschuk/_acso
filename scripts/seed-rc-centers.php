<?php
/**
 * Dev seed: create the 16 rc_center terms and tag partner posts (category blogs) by city/region keywords.
 * Tagging is provisional (keyword match on title and text), not approved by the client.
 *
 * Run inside the dev container:
 *   docker cp scripts/seed-rc-centers.php acso-local-wp-dev-1:/tmp/seed-rc-centers.php
 *   docker exec acso-local-wp-dev-1 php /tmp/seed-rc-centers.php
 *
 * @package acso
 */

if ( PHP_SAPI !== 'cli' ) {
	exit( 1 );
}

require '/var/www/html/wp-load.php';

$centers = acso_rc_centers();

/** Full city/region forms per centre slug (word start only, so "Рівн" does not match "рівноправ"). */
$keywords = array(
	'kyiv'          => array( 'Київ' ),
	'dnipro'        => array( 'Дніпр' ),
	'donetsk'       => array( 'Донеч', 'Бахмут' ),
	'luhansk'       => array( 'Луганськ', 'Луганщин' ),
	'lutsk'         => array( 'Луцьк', 'Волинськ', 'Волинський' ),
	'lviv'          => array( 'Львів', 'Львівськ' ),
	'mykolaiv'      => array( 'Миколаїв', 'Миколаєв', 'Миколаївщин', 'Миколаївськ' ),
	'rivne'         => array( 'Рівне', 'Рівненськ', 'Рівненщин' ),
	'kherson'       => array( 'Херсон' ),
	'vinnytsia'     => array( 'Вінниц' ),
	'chernivtsi'    => array( 'Чернівц' ),
	'chernihiv'     => array( 'Чернігів', 'Чернігівщин', 'Чернігівськ' ),
	'zakarpattia'   => array( 'Закарпат', 'Ужгород' ),
	'kropyvnytskyi' => array( 'Кропивниц', 'Кіровоградськ', 'Кіровоград' ),
	'sumy'          => array( 'Суми', 'Сумськ', 'Сумщин' ),
	'zaporizhzhia'  => array( 'Запоріжж' ),
);

foreach ( $centers as $slug => $center ) {
	if ( ! term_exists( $slug, 'rc_center' ) ) {
		wp_insert_term( $center['name'], 'rc_center', array( 'slug' => $slug ) );
	}
}

$ids = get_posts(
	array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'category_name'  => 'blogs',
		'posts_per_page' => -1,
		'fields'         => 'ids',
	)
);

$tagged = 0;
$hits   = array_fill_keys( array_keys( $centers ), 0 );
foreach ( $ids as $id ) {
	$post = get_post( $id );
	$text = $post->post_title . ' ' . wp_strip_all_tags( $post->post_excerpt . ' ' . $post->post_content );
	$slugs = array();
	foreach ( $keywords as $slug => $stems ) {
		$pattern = '/(?<!\p{L})(' . implode( '|', array_map( 'preg_quote', $stems ) ) . ')/iu';
		if ( preg_match( $pattern, $text ) ) {
			$slugs[] = $slug;
		}
	}
	if ( $slugs ) {
		wp_set_post_terms( $id, $slugs, 'rc_center', false );
		++$tagged;
		foreach ( $slugs as $slug ) {
			++$hits[ $slug ];
		}
	}
}

echo "posts=" . count( $ids ) . " tagged=$tagged\n";
foreach ( $hits as $slug => $n ) {
	echo str_pad( $slug, 16 ) . $n . "\n";
}
