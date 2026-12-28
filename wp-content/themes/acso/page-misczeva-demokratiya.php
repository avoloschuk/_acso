<?php
/**
 * Page "Місцева демократія" (slug misczeva-demokratiya): markup of prototype/democracy.html.
 *
 * Topic tiles link to the legacy explainer pages where they exist, to the success
 * category for "Успішні практики", and to a site search otherwise.
 * Success cards come from category `success` (Історії успіху) through home-cards.
 * FAQ answers are the opening text of the matching legacy explainer pages.
 *
 * @package acso
 */

/** Page for a slug, or false. */
function acso_democracy_page( string $slug ) {
	return get_page_by_path( $slug, OBJECT, 'page' );
}

/** First paragraph-sized excerpt of a legacy page, for a FAQ answer. */
function acso_democracy_answer( string $slug, int $words = 45 ): string {
	$page = acso_democracy_page( $slug );
	if ( ! $page ) {
		return '';
	}
	// Legacy content is sometimes double-escaped (&amp;quot;), so decode twice.
	$text = html_entity_decode( html_entity_decode( (string) $page->post_content, ENT_QUOTES, 'UTF-8' ), ENT_QUOTES, 'UTF-8' );
	// Tags first, then bare links and attribute fragments left as text.
	$text = wp_strip_all_tags( strip_shortcodes( $text ) );
	$text = preg_replace( '#https?://\S+#u', ' ', (string) $text );
	$text = preg_replace( '/[\w-]+=("[^"]*"|\S+)/u', ' ', (string) $text );
	$text = preg_replace( '/\S*(&quot;|&gt;|&lt;|&amp;|wp-att-\d+)\S*/u', ' ', (string) $text );
	$text = preg_replace( '/\s+/u', ' ', (string) $text );
	// The legacy editor glues sentences together: "...значення.Це" -> "...значення. Це".
	$text = preg_replace( '/([.!?])(\p{Lu})/u', '$1 $2', (string) $text );
	return wp_trim_words( trim( (string) $text ), $words, '…' );
}

/** Where a topic tile goes. */
function acso_democracy_tile_href( string $target, string $title ): string {
	if ( 0 === strpos( $target, 'category:' ) ) {
		$cat = get_category_by_slug( substr( $target, 9 ) );
		return $cat ? get_category_link( $cat ) : home_url( '/' );
	}
	$page = '' !== $target ? acso_democracy_page( $target ) : false;
	return $page ? get_permalink( $page ) : home_url( '/?s=' . rawurlencode( $title ) );
}

$acso_topics = array(
	array( 'Інструменти громадської участі', 'Петиції, консультації, загальні збори, громадські експертизи — як ними користуватися.', 'zagalni-zbory-2' ),
	array( 'Законодавство', 'Ключові закони та підзаконні акти про місцеву демократію з поясненнями.', 'zakonodatelstvo' ),
	array( 'Органи самоорганізації населення', 'Як створити ОСН, які повноваження вони мають і як співпрацюють з радою.', 'organyi-samoorganizatsii' ),
	array( 'Статути територіальних громад', 'Що має містити статут і як закріпити в ньому інструменти участі.', '' ),
	array( 'Громадські слухання', 'Порядок ініціювання, проведення та врахування результатів слухань.', 'gromadski-sluhannya-2' ),
	array( 'Місцеві ініціативи', 'Як мешканці можуть внести питання на розгляд ради.', 'misczevi-inicziatyvy-2' ),
	array( 'Бюджет участі', 'Етапи, правила та приклади успішних бюджетів участі.', '' ),
	array( 'Електронна демократія', 'Е-петиції, е-консультації та відкриті дані для громад.', 'elektronni-petycziyi-2' ),
	array( 'Успішні практики громад', 'Кейси громад, які системно залучають мешканців.', 'category:success' ),
	array( 'Тематичні матеріали та пояснення', 'Добірки аналітики, посібників і відповідей на часті запитання.', 'vse-dlya-osn' ),
);

$acso_faq = array(
	array( 'Що таке орган самоорганізації населення (ОСН)?', 'organyi-samoorganizatsii' ),
	array( 'Як ініціювати громадські слухання?', 'gromadski-sluhannya-2' ),
	array( 'Чим місцева ініціатива відрізняється від петиції?', 'misczevi-inicziatyvy-2' ),
);

get_header();
acso_page_head(
	__( 'Місцева демократія', 'acso' ),
	__( 'Інструменти участі, законодавство, ОСН і практики громад — усе, що допомагає мешканцям впливати на рішення у своїй громаді.', 'acso' ),
	get_template_directory_uri() . '/assets/img/head-democracy.jpg'
);
?>

<section class="section">
	<div class="container">
		<div class="section-header"><h2><?php esc_html_e( 'Теми', 'acso' ); ?></h2></div>
		<div class="topic-tiles">
			<?php foreach ( $acso_topics as $i => $topic ) : ?>
				<a class="topic-tile" href="<?php echo esc_url( acso_democracy_tile_href( $topic[2], $topic[0] ) ); ?>">
					<span class="topic-tile__num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
					<h3><?php echo esc_html( $topic[0] ); ?></h3>
					<p><?php echo esc_html( $topic[1] ); ?></p>
					<span class="topic-tile__more"><?php esc_html_e( 'Більше інформації', 'acso' ); ?> &rarr;</span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_template_part(
	'template-parts/home-cards',
	null,
	array(
		'category' => 'success',
		'title'    => __( 'Успішні практики громад', 'acso' ),
		'link'     => __( 'Всі практики', 'acso' ),
		'class'    => 'section bg-light',
		'tile'     => false,
	)
);
?>

<section class="section">
	<div class="container">
		<div class="section-header"><h2><?php esc_html_e( 'Відповіді на поширені питання', 'acso' ); ?></h2></div>
		<div class="accordion">
			<?php foreach ( $acso_faq as $item ) : ?>
				<?php
				$page   = acso_democracy_page( $item[1] );
				$answer = acso_democracy_answer( $item[1] );
				if ( '' === $answer ) {
					continue;
				}
				?>
				<details>
					<summary><?php echo esc_html( $item[0] ); ?></summary>
					<div class="accordion__body">
						<p><?php echo esc_html( $answer ); ?></p>
						<?php if ( $page ) : ?>
							<p><a href="<?php echo esc_url( get_permalink( $page ) ); ?>" class="link-arrow"><?php esc_html_e( 'Читати далі', 'acso' ); ?> &rarr;</a></p>
						<?php endif; ?>
					</div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_footer();
