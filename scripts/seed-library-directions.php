<?php
/**
 * DEV ONLY. Provisional direction tagging of library PDFs (attachments) by keywords in the title.
 * Same rules as seed-news-directions.php; not client-approved (see _docs/client-questions.md).
 *   docker cp scripts/seed-library-directions.php acso-local-wp-dev-1:/tmp/ && \
 *   docker exec acso-local-wp-dev-1 php /tmp/seed-library-directions.php
 */
require '/var/www/html/wp-load.php';

$rules = array(
	'democracy'       => array( 'демократ', 'громадськ слухан', 'бюджет участі', 'участі', 'участь' ),
	'civil-society'   => array( 'громадянськ', 'громадські організац', 'громадські ініціатив' ),
	'self-government' => array( 'самоврядуван', 'органи самоорганізац', 'статут' ),
	'legislation'     => array( 'закон', 'законодав', 'постанов', 'законопроєкт', 'правов' ),
	'recovery'        => array( 'відновл', 'відбудов', 'реінтеграц', 'деокупов', 'прифронтов' ),
	'security'        => array( 'безпек', 'укриття', 'війн', 'оповіщ', 'воєнн', 'стійкост' ),
	'transparency'    => array( 'прозор', 'відкритост', 'бюджет', 'звіт' ),
	'education'       => array( 'навчан', 'школ', 'тренінг', 'освіт', 'стажуван' ),
	'gender'          => array( 'гендер', 'жінок', 'жіноч' ),
	'digital'         => array( 'цифров', 'онлайн', 'електронн', 'петиц', 'дистанційн' ),
);

$files = get_posts( array(
	'post_type'      => 'attachment',
	'post_status'    => 'inherit',
	'post_mime_type' => 'application/pdf',
	'numberposts'    => -1,
) );

$tagged = 0;
$none   = 0;
foreach ( $files as $file ) {
	$text = mb_strtolower( $file->post_title );
	$slug = '';
	foreach ( $rules as $candidate => $words ) {
		foreach ( $words as $word ) {
			if ( false !== mb_strpos( $text, mb_strtolower( $word ) ) ) {
				$slug = $candidate;
				break 2;
			}
		}
	}
	if ( '' !== $slug ) {
		wp_set_object_terms( $file->ID, array( $slug ), 'direction', false );
		$tagged++;
	} else {
		wp_set_object_terms( $file->ID, array(), 'direction', false );
		$none++;
	}
}
echo "pdf tagged={$tagged} untagged={$none}\n";
