<?php
/**
 * RC network: centers for the map and list, stats, and the rc_center taxonomy for partner posts.
 * Data mirrors prototype/network.html; stats and centre texts are placeholders until the client confirms them.
 *
 * @package acso
 */

declare(strict_types=1);

/** Resource centres: slug => name, region, map position (% of the map canvas). */
function acso_rc_centers(): array {
	return array(
		'kyiv'          => array( 'name' => 'Київ', 'region' => 'м. Київ', 'left' => 46.58, 'top' => 25.74 ),
		'dnipro'        => array( 'name' => 'Дніпро', 'region' => 'Дніпропетровська область', 'left' => 69.94, 'top' => 48.92 ),
		'donetsk'       => array( 'name' => 'Донеччина', 'region' => 'Донецька область, підконтрольна територія', 'left' => 83.03, 'top' => 45.71 ),
		'luhansk'       => array( 'name' => 'Луганщина', 'region' => 'Луганська область, підконтрольна територія', 'left' => 87.01, 'top' => 39.40 ),
		'lutsk'         => array( 'name' => 'Луцьк', 'region' => 'Волинська область', 'left' => 19.82, 'top' => 22.27 ),
		'lviv'          => array( 'name' => 'Львів', 'region' => 'Львівська область', 'left' => 13.05, 'top' => 32.87 ),
		'mykolaiv'      => array( 'name' => 'Миколаїв', 'region' => 'Миколаївська область', 'left' => 54.18, 'top' => 66.32 ),
		'rivne'         => array( 'name' => 'Рівне', 'region' => 'Рівненська область', 'left' => 24.52, 'top' => 23.75 ),
		'kherson'       => array( 'name' => 'Херсон', 'region' => 'Херсонська область', 'left' => 57.40, 'top' => 70.29 ),
		'vinnytsia'     => array( 'name' => 'Вінниця', 'region' => 'Вінницька область', 'left' => 35.97, 'top' => 39.95 ),
		'chernivtsi'    => array( 'name' => 'Чернівці', 'region' => 'Чернівецька область', 'left' => 22.89, 'top' => 50.94 ),
		'chernihiv'     => array( 'name' => 'Чернігів', 'region' => 'Чернігівська область', 'left' => 50.54, 'top' => 13.50 ),
		'zakarpattia'   => array( 'name' => 'Закарпаття', 'region' => 'Закарпатська область', 'left' => 6.28, 'top' => 49.21 ),
		'kropyvnytskyi' => array( 'name' => 'Кропивницький', 'region' => 'Кіровоградська область', 'left' => 55.57, 'top' => 48.42 ),
		'sumy'          => array( 'name' => 'Суми', 'region' => 'Сумська область', 'left' => 68.66, 'top' => 20.39 ),
		'zaporizhzhia'  => array( 'name' => 'Запоріжжя', 'region' => 'Запорізька область', 'left' => 70.43, 'top' => 56.23 ),
	);
}

/** Default centre shown on the map. */
const ACSO_RC_DEFAULT = 'vinnytsia';

/**
 * Headline numbers of the network. PLACEHOLDER: copied from the prototype, not from a source.
 * Replace with confirmed figures (see client questions).
 */
function acso_rc_stats(): array {
	return array(
		array( 'value' => '16', 'label' => 'ресурсних центрів' ),
		array( 'value' => '16', 'label' => 'регіонів України' ),
		array( 'value' => '480+', 'label' => 'консультацій на рік' ),
		array( 'value' => '120', 'label' => 'громад-партнерів' ),
	);
}

/** Partner posts are tagged with the centre they come from (taxonomy filled by scripts/seed-rc-centers.php). */
function acso_register_rc_centers(): void {
	register_taxonomy(
		'rc_center',
		array( 'post' ),
		array(
			'labels'            => array(
				'name'          => __( 'Ресурсні центри', 'acso' ),
				'singular_name' => __( 'Ресурсний центр', 'acso' ),
			),
			'public'            => true,
			'hierarchical'      => false,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'rc-center' ),
		)
	);
}
add_action( 'init', 'acso_register_rc_centers' );

/** Valid centre slug from ?center=, or '' for all centres. */
function acso_rc_center_param(): string {
	$slug = isset( $_GET['center'] ) ? sanitize_title( wp_unslash( $_GET['center'] ) ) : '';
	return isset( acso_rc_centers()[ $slug ] ) ? $slug : '';
}

/** Name of the centre a post is tagged with, or '' when it has none. */
function acso_rc_center_name( int $post_id ): string {
	$terms = get_the_terms( $post_id, 'rc_center' );
	return ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
}
