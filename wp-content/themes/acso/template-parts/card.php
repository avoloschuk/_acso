<?php
/**
 * Prototype article.post-card.
 * Optional args: topic (object with name), tile (bool), center (resource centre name, adds the author line).
 *
 * @package acso
 */

$acso_topic = $args['topic'] ?? acso_topic( get_the_ID() );
$acso_image = acso_card_image( get_the_ID() );
?>
<article class="post-card<?php echo empty( $args['tile'] ) ? '' : ' post-card--tile'; ?>">
	<div class="post-card__media">
		<?php if ( $acso_image ) : ?>
			<?php echo wp_kses_post( $acso_image ); ?>
		<?php else : ?>
			<div class="cover" aria-hidden="true"><span class="cover__label"><?php echo esc_html( $acso_topic->name ?? '' ); ?></span></div>
		<?php endif; ?>
	</div>
	<div class="post-card__body">
		<div class="post-card__meta">
			<?php if ( $acso_topic ) : ?><span class="topic"><?php echo esc_html( $acso_topic->name ); ?></span><?php endif; ?>
			<time class="post-card__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( acso_date() ); ?></time>
		</div>
		<h3 class="post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="post-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22, '…' ) ); ?></p>
		<?php if ( ! empty( $args['center'] ) ) : ?>
			<p class="post-card__author"><strong><?php echo esc_html( __( 'Ресурсний центр', 'acso' ) . ' · ' . $args['center'] ); ?></strong></p>
		<?php endif; ?>
	</div>
</article>
