<?php
/**
 * Front page data: editable texts, featured news pool, directions taxonomy.
 *
 * @package acso
 */

declare(strict_types=1);

/** Thematic directions: one taxonomy for all material types. */
function acso_register_directions(): void {
	register_taxonomy(
		'direction',
		array( 'post', 'attachment' ),
		array(
			'labels'            => array(
				'name'          => __( 'Напрями', 'acso' ),
				'singular_name' => __( 'Напрям', 'acso' ),
				'add_new_item'  => __( 'Додати напрям', 'acso' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'direction' ),
		)
	);
}
add_action( 'init', 'acso_register_directions' );
add_action( 'init', static fn() => add_post_type_support( 'page', 'excerpt' ) );

/* Direction cover image and order, edited on the term screen. */
function acso_direction_fields( WP_Term $term ): void {
	$image = (int) get_term_meta( $term->term_id, 'acso_image_id', true );
	$order = (int) get_term_meta( $term->term_id, 'acso_order', true );
	?>
	<tr class="form-field">
		<th><label for="acso_image_id"><?php esc_html_e( 'Зображення', 'acso' ); ?></label></th>
		<td>
			<input type="hidden" name="acso_image_id" id="acso_image_id" value="<?php echo (int) $image; ?>">
			<div id="acso_image_preview"><?php echo $image ? wp_get_attachment_image( $image, 'thumbnail' ) : ''; ?></div>
			<button type="button" class="button" id="acso_image_pick"><?php esc_html_e( 'Обрати зображення', 'acso' ); ?></button>
		</td>
	</tr>
	<tr class="form-field">
		<th><label for="acso_order"><?php esc_html_e( 'Порядок', 'acso' ); ?></label></th>
		<td><input type="number" name="acso_order" id="acso_order" value="<?php echo (int) $order; ?>"></td>
	</tr>
	<?php
}
add_action( 'direction_edit_form_fields', 'acso_direction_fields' );

function acso_save_direction_fields( int $term_id ): void {
	// Runs inside the core term screen, which has already verified its nonce and capability.
	foreach ( array( 'acso_image_id', 'acso_order' ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			update_term_meta( $term_id, $key, absint( $_POST[ $key ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		}
	}
}
add_action( 'edited_direction', 'acso_save_direction_fields' );

function acso_direction_media_picker( string $hook ): void {
	if ( 'term.php' !== $hook || 'direction' !== ( get_current_screen()->taxonomy ?? '' ) ) {
		return;
	}
	wp_enqueue_media();
	wp_add_inline_script(
		'media-editor',
		"document.addEventListener('click',function(e){if(e.target.id!=='acso_image_pick')return;var f=wp.media({multiple:false,library:{type:'image'}});f.on('select',function(){var a=f.state().get('selection').first().toJSON();document.getElementById('acso_image_id').value=a.id;document.getElementById('acso_image_preview').innerHTML='<img src=\"'+a.url+'\" style=\"max-width:150px\">';});f.open();});"
	);
}
add_action( 'admin_enqueue_scripts', 'acso_direction_media_picker' );

/** @return WP_Term[] Directions in the editor-defined order. */
function acso_directions(): array {
	$terms = get_terms( array( 'taxonomy' => 'direction', 'hide_empty' => false ) );
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	usort(
		$terms,
		static fn( $a, $b ) => (int) get_term_meta( $a->term_id, 'acso_order', true ) <=> (int) get_term_meta( $b->term_id, 'acso_order', true )
	);
	return $terms;
}

/** Five latest posts of category "featured", in the shape prototype/js/news-mosaic.js expects. */
function acso_featured_pool(): array {
	$posts = get_posts( array( 'category_name' => 'featured', 'numberposts' => 5 ) );
	$pool  = array();
	foreach ( $posts as $post ) {
		$names = array();
		foreach ( get_the_category( $post->ID ) as $term ) {
			// "news" is the parent of every legacy category, so it says nothing on a tile.
			if ( ! in_array( $term->slug, array( 'news', 'featured' ), true ) ) {
				$names[] = $term->name;
			}
		}
		$pool[] = array(
			'title'    => html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' ),
			'date'     => acso_lower( (string) get_the_date( 'j F, Y', $post ) ),
			'href'     => get_permalink( $post ),
			'img'      => acso_image_url( $post->ID, 'large' ),
			'tags'     => implode( ' · ', array_merge( array( 'featured' ), $names ) ),
			'featured' => true,
		);
	}
	return $pool;
}

/** Latest posts of a category for a home section. */
function acso_latest( string $category, int $count = 3 ): WP_Query {
	return new WP_Query(
		array(
			'category_name'       => $category,
			'posts_per_page'      => $count,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
}
