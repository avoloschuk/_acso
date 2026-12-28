<?php
/**
 * Directions carousel, markup of the prototype.
 *
 * @package acso
 */

?>
<div class="dir-focus" data-dir-focus aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Напрями діяльності', 'acso' ); ?>">
	<div class="dir-focus__viewport">
		<div class="dir-focus__track" data-dir-track>
			<?php foreach ( acso_directions() as $acso_term ) : ?>
				<article class="dir-focus__slide" data-dir-slide>
					<a class="dir-focus__card" href="<?php echo esc_url( get_term_link( $acso_term ) ); ?>">
						<div class="dir-focus__body">
							<h3 class="dir-focus__title"><?php echo esc_html( $acso_term->name ); ?></h3>
							<p class="dir-focus__text"><?php echo esc_html( $acso_term->description ); ?></p>
						</div>
						<div class="dir-focus__media">
							<?php echo wp_get_attachment_image( (int) get_term_meta( $acso_term->term_id, 'acso_image_id', true ), 'large', false, array( 'alt' => '', 'loading' => 'lazy' ) ); ?>
						</div>
					</a>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
	<div class="dir-focus__controls">
		<button type="button" class="dir-focus__arrow" data-dir-prev aria-label="<?php esc_attr_e( 'Попередній напрям', 'acso' ); ?>"><span aria-hidden="true">&#8592;</span></button>
		<button type="button" class="dir-focus__arrow" data-dir-next aria-label="<?php esc_attr_e( 'Наступний напрям', 'acso' ); ?>"><span aria-hidden="true">&#8594;</span></button>
		<div class="dir-focus__rail" aria-hidden="true"><span data-dir-progress></span></div>
	</div>
</div>
