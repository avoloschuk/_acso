<?php
/**
 * Dev-only content matching the prototype: directions, menus, footer texts.
 * Run through scripts/seed-dev-content.sh. Re-runnable.
 */

$data   = json_decode( file_get_contents( '/tmp/acso-seed/directions.json' ), true );
$slugs  = array( 'democracy', 'civil-society', 'self-government', 'legislation', 'recovery', 'security', 'transparency', 'education', 'gender', 'digital' );
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

foreach ( $data as $i => $d ) {
	$term = get_term_by( 'slug', $slugs[ $i ], 'direction' );
	$id   = $term ? $term->term_id : wp_insert_term( $d['title'], 'direction', array( 'slug' => $slugs[ $i ], 'description' => $d['excerpt'] ) )['term_id'];
	update_term_meta( $id, 'acso_order', $i + 1 );
	$file = '/tmp/acso-seed/' . basename( $d['image'] );
	if ( ! get_term_meta( $id, 'acso_image_id', true ) && file_exists( $file ) ) {
		$tmp = wp_tempnam( basename( $file ) );
		copy( $file, $tmp );
		$att = media_handle_sideload( array( 'name' => 'napriam-' . basename( $file ), 'tmp_name' => $tmp ), 0 );
		if ( ! is_wp_error( $att ) ) {
			update_term_meta( $id, 'acso_image_id', $att );
		}
	}
}

/* Menus: header as in the prototype; footer is the full site map. */
$header = array(
	array( 'Про нас', '/acsa/' ),
	array( 'Новини Асоціації', '/category/news/' ),
	array( 'Місцева демократія', '/misczeva-demokratiya/' ),
	array( 'Аналітика', '/category/analytics/', 'Бібліотека', '/pomoshh-aktivistam/' ),
	array( 'Мережа РЦ', '/mereja/' ),
	array( 'Блог партнерів', '/category/blogs/' ),
);
$footer = array(
	array( 'Головна', '/' ),
	array( 'Про нас', '/acsa/' ),
	array( 'Новини Асоціації', '/category/news/' ),
	array( 'Місцева демократія', '/misczeva-demokratiya/' ),
	array( 'Аналітика', '/category/analytics/' ),
	array( 'Бібліотека', '/pomoshh-aktivistam/' ),
	array( 'Мережа ресурсних центрів', '/mereja/' ),
	array( 'Блог партнерів', '/category/blogs/' ),
	array( 'Пошук', '/?s=' ),
);
$locations = array();
foreach ( array( 'primary' => array( 'Головне меню', $header ), 'footer' => array( 'Карта сайту', $footer ) ) as $loc => $def ) {
	$menu = wp_get_nav_menu_object( $def[0] );
	if ( $menu ) {
		wp_delete_nav_menu( $menu->term_id );
	}
	$mid = wp_create_nav_menu( $def[0] );
	$add = static function ( $label, $url, $parent = 0 ) use ( $mid ) {
		return wp_update_nav_menu_item( $mid, 0, array( 'menu-item-title' => $label, 'menu-item-url' => home_url( $url ), 'menu-item-status' => 'publish', 'menu-item-type' => 'custom', 'menu-item-parent-id' => $parent ) );
	};
	foreach ( $def[1] as $it ) {
		$pid = $add( $it[0], $it[1] );
		if ( isset( $it[2] ) ) {
			$add( $it[2], $it[3], $pid );
		}
	}
	$locations[ $loc ] = $mid;
}
set_theme_mod( 'nav_menu_locations', $locations );

/* Directions page. Pages have no excerpt box by default, the text is stored as the excerpt. */
if ( ! get_page_by_path( 'napriamy' ) ) {
	wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => 'napriamy', 'post_title' => 'Напрями діяльності', 'post_excerpt' => 'Тематичні напрями, за якими Асоціація досліджує, навчає і підтримує громади.' ) );
}

/* Placeholder footer texts from the prototype, to be replaced by the customer's real ones. */
set_theme_mod( 'acso_address', "м. Київ, Україна\nвул. Прикладна, 10" );
set_theme_mod( 'acso_phone', '+38 (044) 000-00-00' );
set_theme_mod( 'acso_disclaimer', 'Цей сайт створено в межах проєкту, що підтримується Міжнародним фондом «Відродження» та Фондом Східна Європа. Зміст матеріалів є виключною відповідальністю ВГО АСН.' );
flush_rewrite_rules();
echo "seeded\n";
