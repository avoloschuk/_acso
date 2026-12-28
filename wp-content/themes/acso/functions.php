<?php
/**
 * Theme ACSO.
 *
 * @package acso
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require __DIR__ . '/inc/template-tags.php';
require __DIR__ . '/inc/customizer.php';
require __DIR__ . '/inc/home.php';
require __DIR__ . '/inc/news.php';
require __DIR__ . '/inc/network.php';
require __DIR__ . '/inc/search.php';

function acso_setup(): void {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'assets/css/main.css', 'assets/css/editor.css' ) );
	register_nav_menus(
		array(
			'primary' => __( 'Головне меню', 'acso' ),
			'footer'  => __( 'Карта сайту (футер)', 'acso' ),
		)
	);
}
add_action( 'after_setup_theme', 'acso_setup' );

/** File version by mtime, so synced assets are never served stale. */
function acso_asset_version( string $rel ): ?string {
	$path = get_template_directory() . '/' . $rel;
	return file_exists( $path ) ? (string) filemtime( $path ) : null;
}

function acso_enqueue_assets(): void {
	$uri  = get_template_directory_uri();
	$prev = array();
	foreach ( array( 'main' => 'assets/css/main.css', 'wp' => 'assets/css/wp.css' ) as $name => $rel ) {
		wp_enqueue_style( "acso-$name", "$uri/$rel", $prev, acso_asset_version( $rel ) );
		$prev = array( "acso-$name" );
	}
	$prev = array();
	// Same order as prototype/js/main.js; home modules only on the front page.
	$scripts = is_front_page() || is_page( 'napriamy' ) || is_category( 'news' )
		? array( 'util', 'news-mosaic', 'home-hero', 'dir-slider', 'ui-chrome', 'main' )
		: array( 'util', 'ui-chrome', 'main' );
	if ( is_page( 'mereja' ) ) {
		array_splice( $scripts, (int) array_search( 'ui-chrome', $scripts, true ), 0, 'network-map' );
	}
	if ( is_category( array( 'news', 'analytics', 'blogs' ) ) || is_page( 'mereja' ) || acso_is_library() ) {
		$scripts[] = 'news-archive';
	}
	foreach ( $scripts as $name ) {
		$rel = "assets/js/$name.js";
		wp_enqueue_script( "acso-$name", "$uri/$rel", $prev, acso_asset_version( $rel ), array( 'in_footer' => true ) );
		$prev = array( "acso-$name" );
	}
	// Mosaic pool: featured picks on the home page, latest news on the news archive.
	$mosaic_pool = is_front_page() ? acso_featured_pool() : ( is_category( 'news' ) ? acso_news_pool() : null );
	if ( null !== $mosaic_pool ) {
		$pool = wp_json_encode( $mosaic_pool, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE );
		wp_add_inline_script( 'acso-news-mosaic', "window.AcsoData=window.AcsoData||{};window.AcsoData.newsMosaicPool=$pool;", 'before' );
	}
}
add_action( 'wp_enqueue_scripts', 'acso_enqueue_assets' );

/**
 * Library archive lives at /library/ without a WP page: the URL is routed to page-library.php.
 */
function acso_is_library(): bool {
	$path = wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH );
	return is_string( $path ) && '/library/' === trailingslashit( $path );
}

function acso_library_route(): void {
	if ( ! acso_is_library() ) {
		return;
	}
	global $wp_query;
	$wp_query->is_404 = false;
	status_header( 200 );
}
add_action( 'template_redirect', 'acso_library_route' );

function acso_library_template( string $template ): string {
	return acso_is_library() ? get_template_directory() . '/page-library.php' : $template;
}
add_filter( 'template_include', 'acso_library_template' );

/** Mirror prototype body.page--* classes. */
function acso_body_class( array $classes ): array {
	$classes[] = 'page';
	if ( is_front_page() ) {
		$classes[] = 'page--home';
	} elseif ( is_search() ) {
		$classes[] = 'page--search';
	} elseif ( is_singular( 'post' ) ) {
		$classes[] = 'page--news-single';
	} elseif ( is_home() || is_archive() ) {
		$classes[] = 'page--news';
	}
	return $classes;
}
add_filter( 'body_class', 'acso_body_class' );

/* Menu markup as in the prototype: li.has-dropdown > a + span.nav-caret, ul.dropdown. */
function acso_menu_item_class( array $classes, $item ): array {
	if ( in_array( 'menu-item-has-children', $classes, true ) ) {
		$classes[] = 'has-dropdown';
	}
	return $classes;
}
add_filter( 'nav_menu_css_class', 'acso_menu_item_class', 10, 2 );

function acso_submenu_class(): array {
	return array( 'dropdown' );
}
add_filter( 'nav_menu_submenu_css_class', 'acso_submenu_class' );

function acso_menu_item_caret( string $title, $item, $args, int $depth ): string {
	if ( 0 === $depth && 'primary' === ( $args->theme_location ?? '' ) && in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
		$title .= ' <span class="nav-caret" aria-hidden="true">▾</span>';
	}
	return $title;
}
add_filter( 'nav_menu_item_title', 'acso_menu_item_caret', 10, 4 );

/** Card grids are 3 columns. */
function acso_posts_per_page( WP_Query $query ): void {
	if ( ! is_admin() && $query->is_main_query() && ( $query->is_home() || $query->is_archive() || $query->is_search() ) ) {
		$query->set( 'posts_per_page', 12 );
	}
}
add_action( 'pre_get_posts', 'acso_posts_per_page' );
