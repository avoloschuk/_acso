<?php
/**
 * Front page, markup of prototype/index.html.
 *
 * @package acso
 */

get_header();

$acso_img = get_template_directory_uri() . '/assets/img';
$acso_map = get_template_directory() . '/assets/html/ua-map.html';
?>
<section class="page-head page-head--image page-head--home home-hero" data-home-hero style="--head-image: url('<?php echo esc_url( "$acso_img/hero-home.jpg" ); ?>')" aria-label="<?php esc_attr_e( 'Головний блок і новини', 'acso' ); ?>">
	<div class="home-hero__body">
		<div class="container home-hero__zero" data-home-hero-zero>
			<p class="page-head__org"><?php echo esc_html( acso_option( 'hero_org' ) ); ?></p>
			<h1 class="page-head__title"><?php echo nl2br( esc_html( acso_option( 'hero_title' ) ) ); ?></h1>
			<?php $acso_lead = explode( "\n", acso_option( 'hero_lead' ), 2 ); ?>
			<p class="page-head__lead"><span class="page-head__lead-keep"><?php echo esc_html( $acso_lead[0] ); ?></span><br><?php echo nl2br( esc_html( $acso_lead[1] ?? '' ) ); ?></p>
		</div>
		<div class="home-hero__mosaic" data-home-hero-mosaic hidden>
			<div class="news-mosaic news-mosaic--hero" data-news-mosaic data-news-mosaic-hero>
				<div class="news-mosaic__grid" data-news-mosaic-grid>
					<div class="news-mosaic__cell" data-mosaic-slot="tl"></div>
					<div class="news-mosaic__cell news-mosaic__cell--feat" data-mosaic-slot="feat"></div>
					<div class="news-mosaic__cell" data-mosaic-slot="tr"></div>
					<div class="news-mosaic__cell" data-mosaic-slot="bl"></div>
					<div class="news-mosaic__cell" data-mosaic-slot="br"></div>
				</div>
			</div>
		</div>
		<div class="home-hero__controls" data-home-hero-controls>
			<button type="button" class="hero-slider__arrow hero-slider__arrow--prev" data-mosaic-prev aria-label="<?php esc_attr_e( 'Попередні матеріали', 'acso' ); ?>" disabled><span aria-hidden="true">&#8592;</span></button>
			<p class="home-hero__hint" data-mosaic-hint aria-live="polite"><?php esc_html_e( 'Новини Асоціації', 'acso' ); ?></p>
			<button type="button" class="hero-slider__arrow hero-slider__arrow--next" data-mosaic-next aria-label="<?php esc_attr_e( 'Відкрити новини', 'acso' ); ?>"><span aria-hidden="true">&#8594;</span></button>
		</div>
	</div>
</section>

<?php $acso_directions = acso_directions(); ?>
<?php if ( $acso_directions ) : ?>
	<section class="directions section" aria-labelledby="home-directions-title">
		<div class="container">
			<div class="section-header">
				<h2 id="home-directions-title"><?php esc_html_e( 'Напрями діяльності', 'acso' ); ?></h2>
				<a href="<?php echo esc_url( home_url( '/directions/' ) ); ?>" class="link-arrow"><?php esc_html_e( 'Усі напрями', 'acso' ); ?> &rarr;</a>
			</div>
			<?php get_template_part( 'template-parts/directions' ); ?>
		</div>
	</section>
<?php endif; ?>

<?php
get_template_part(
	'template-parts/home-cards',
	null,
	array(
		'category' => 'analytics',
		'title'    => __( 'Аналітика та дослідження', 'acso' ),
		'link'     => __( 'Вся аналітика', 'acso' ),
		'class'    => 'analytics section bg-light',
		'tile'     => false,
	)
);
?>

<section class="network section">
	<div class="container">
		<div class="network-inner">
			<div class="network-text">
				<h2><?php echo esc_html( acso_option( 'network_title' ) ); ?></h2>
				<p><?php echo esc_html( acso_option( 'network_text' ) ); ?></p>
				<a href="<?php echo esc_url( home_url( '/mereja/' ) ); ?>" class="btn btn-primary mt-4"><?php esc_html_e( 'Знайти свій центр', 'acso' ); ?></a>
			</div>
			<?php
			// Static map generated from the prototype; markers will come from resource centre entries.
			if ( is_readable( $acso_map ) ) {
				readfile( $acso_map ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			}
			?>
		</div>
	</div>
</section>

<?php
get_template_part(
	'template-parts/home-cards',
	null,
	array(
		'category' => 'blogs',
		'title'    => __( 'Новини партнерів', 'acso' ),
		'link'     => __( 'Блог партнерів', 'acso' ),
		'class'    => 'section',
		'tile'     => true,
	)
);

get_footer();
