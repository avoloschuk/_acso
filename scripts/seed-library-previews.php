<?php
/**
 * Dev seed: render page 1 of each library PDF to a JPEG preview.
 *
 * Writes uploads/library-previews/{attachment_id}.jpg and stores the URL in
 * post meta `_acso_preview_url`. The library template uses it as the card image
 * and falls back to a text-only card when the meta is missing.
 *
 * Run inside the dev container (needs Imagick + Ghostscript):
 *   docker cp scripts/seed-library-previews.php acso-local-wp-dev-1:/tmp/seed-library-previews.php
 *   docker exec acso-local-wp-dev-1 php /tmp/seed-library-previews.php [--force]
 *
 * @package acso
 */

if ( PHP_SAPI !== 'cli' ) {
	exit( 1 );
}

require '/var/www/html/wp-load.php';

$force = in_array( '--force', $argv ?? array(), true );

if ( ! class_exists( 'Imagick' ) ) {
	fwrite( STDERR, "Imagick is not available.\n" );
	exit( 1 );
}

$upload = wp_upload_dir();
$dir    = trailingslashit( $upload['basedir'] ) . 'library-previews';
$base   = trailingslashit( $upload['baseurl'] ) . 'library-previews';
if ( ! wp_mkdir_p( $dir ) ) {
	fwrite( STDERR, "Cannot create $dir\n" );
	exit( 1 );
}

$ids = get_posts(
	array(
		'post_type'      => 'attachment',
		'post_status'    => 'inherit',
		'post_mime_type' => 'application/pdf',
		'posts_per_page' => -1,
		'fields'         => 'ids',
	)
);

$done = 0;
$skip = 0;
$fail = 0;

foreach ( $ids as $id ) {
	// Legacy rows store an absolute prod path (/home/.../wp-content/uploads/...); map it onto this uploads dir.
	$file = get_attached_file( $id );
	if ( ! $file || ! file_exists( $file ) ) {
		$raw  = (string) get_post_meta( $id, '_wp_attached_file', true );
		$pos  = strpos( $raw, 'uploads/' );
		$file = false !== $pos ? trailingslashit( $upload['basedir'] ) . substr( $raw, $pos + strlen( 'uploads/' ) ) : '';
	}
	$name = $id . '.jpg';
	$path = $dir . '/' . $name;

	if ( ! $force && file_exists( $path ) && get_post_meta( $id, '_acso_preview_url', true ) ) {
		++$skip;
		continue;
	}
	if ( ! $file || ! file_exists( $file ) ) {
		++$fail;
		echo "missing file: $id\n";
		continue;
	}

	try {
		$im = new Imagick();
		$im->setResolution( 110, 110 );
		$im->readImage( $file . '[0]' );
		$im->setImageBackgroundColor( '#ffffff' );
		$im = $im->mergeImageLayers( Imagick::LAYERMETHOD_FLATTEN );
		$im->setImageFormat( 'jpeg' );
		$im->setImageCompressionQuality( 82 );
		$im->thumbnailImage( 640, 0 );
		$im->writeImage( $path );
		$im->clear();
		update_post_meta( $id, '_acso_preview_url', $base . '/' . $name );
		++$done;
	} catch ( Exception $e ) {
		++$fail;
		echo "failed $id: " . $e->getMessage() . "\n";
	}
}

echo "rendered=$done skipped=$skip failed=$fail total=" . count( $ids ) . "\n";
