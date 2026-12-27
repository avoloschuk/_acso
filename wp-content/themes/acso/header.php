<?php
/**
 * Site header, markup of prototype .site-header.
 *
 * @package acso
 */

$acso_img = get_template_directory_uri() . '/assets/img';
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
	<div class="container header-inner">
		<div class="logo">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo-link" aria-label="<?php esc_attr_e( 'На головну', 'acso' ); ?>">
				<img src="<?php echo esc_url( "$acso_img/logo_mark.png" ); ?>" alt="" class="logo-full logo-full--header" width="42" height="42" aria-hidden="true">
			</a>
		</div>
		<nav class="main-nav" id="main-nav" aria-label="<?php esc_attr_e( 'Головне меню', 'acso' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'main-nav__list',
					'fallback_cb'    => false,
					'depth'          => 2,
				)
			);
			?>
		</nav>
		<div class="header-utils">
			<?php if ( acso_option( 'facebook' ) ) : ?>
				<a href="<?php echo esc_url( acso_option( 'facebook' ) ); ?>" class="social-icon" aria-label="Facebook" target="_blank" rel="noopener noreferrer">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
				</a>
			<?php endif; ?>
			<?php if ( function_exists( 'pll_the_languages' ) ) : // Language switch appears with Polylang. ?>
				<ul class="lang-switch lang-switch--text"><?php pll_the_languages( array( 'hide_if_no_translation' => 1 ) ); ?></ul>
			<?php endif; ?>
			<a href="<?php echo esc_url( home_url( '/?s=' ) ); ?>" class="search-icon" aria-label="<?php esc_attr_e( 'Пошук', 'acso' ); ?>">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
			</a>
		</div>
		<button type="button" class="mobile-menu-toggle" aria-label="<?php esc_attr_e( 'Відкрити меню', 'acso' ); ?>" aria-expanded="false" aria-controls="main-nav">
			<span></span><span></span><span></span>
		</button>
	</div>
</header>
<main>
