<?php
/**
 * Lightweight contract tests for the MANAINFO Citizen Services Toolkit.
 *
 * This harness tests plugin registration, metadata authorization and
 * sanitizers without requiring a full WordPress installation.
 */

error_reporting( E_ALL );

define( 'ABSPATH', dirname( __DIR__ ) . '/' );

$GLOBALS['mana_test_registered_types'] = array();
$GLOBALS['mana_test_registered_meta']  = array();
$GLOBALS['mana_test_editable_posts']   = array( 101 );

function add_action( $hook, $callback ) {
	return true;
}

function add_shortcode( $tag, $callback ) {
	return true;
}

function __( $text, $domain = '' ) {
	return $text;
}

function sanitize_text_field( $value ) {
	return trim( strip_tags( (string) $value ) );
}

function esc_url_raw( $url, $protocols = array( 'http', 'https' ) ) {
	if ( ! is_string( $url ) ) {
		return '';
	}

	$scheme = parse_url( $url, PHP_URL_SCHEME );
	if ( ! $scheme || ! in_array( strtolower( $scheme ), $protocols, true ) ) {
		return '';
	}

	$sanitized = filter_var( $url, FILTER_SANITIZE_URL );
	return false === $sanitized ? '' : $sanitized;
}

function register_post_type( $post_type, $args ) {
	$GLOBALS['mana_test_registered_types'][ $post_type ] = $args;
	return (object) array( 'name' => $post_type );
}

function register_post_meta( $post_type, $meta_key, $args ) {
	$GLOBALS['mana_test_registered_meta'][ $meta_key ] = $args;
	return true;
}

function current_user_can( $capability, $object_id = 0 ) {
	return 'edit_post' === $capability
		&& in_array( (int) $object_id, $GLOBALS['mana_test_editable_posts'], true );
}

function mana_test_assert( $condition, $message ) {
	if ( ! $condition ) {
		fwrite( STDERR, "FAIL: " . $message . PHP_EOL );
		exit( 1 );
	}
	echo "PASS: " . $message . PHP_EOL;
}

require dirname( __DIR__ ) . '/manainfo-citizen-services-toolkit.php';

$plugin = new MANAINFO_Citizen_Services_Toolkit();
$plugin->register_service_post_type();

$type_args = $GLOBALS['mana_test_registered_types']['mana_service'];

mana_test_assert(
	isset( $type_args['show_in_rest'] ) && true === $type_args['show_in_rest'],
	'Citizen Services content type is available to authenticated REST tooling'
);

mana_test_assert(
	in_array( 'custom-fields', $type_args['supports'], true ),
	'Custom fields support is enabled for registered REST metadata'
);

mana_test_assert(
	5 === count( $GLOBALS['mana_test_registered_meta'] ),
	'All five service metadata fields are registered'
);

$eligibility_meta = $GLOBALS['mana_test_registered_meta']['_mana_eligibility'];
mana_test_assert(
	call_user_func( $eligibility_meta['auth_callback'], false, '_mana_eligibility', 101, 1, 'edit_post_meta', array() ),
	'Metadata authorization allows a user who can edit the specific service'
);

mana_test_assert(
	! call_user_func( $eligibility_meta['auth_callback'], false, '_mana_eligibility', 202, 1, 'edit_post_meta', array() ),
	'Metadata authorization rejects a user who cannot edit the specific service'
);

mana_test_assert(
	'2026-12-20' === MANAINFO_Citizen_Services_Toolkit::sanitize_reviewed_date( '2026-12-20' ),
	'Valid review date is retained in YYYY-MM-DD format'
);

mana_test_assert(
	'' === MANAINFO_Citizen_Services_Toolkit::sanitize_reviewed_date( '2026-02-30' ),
	'Impossible calendar date is rejected'
);

mana_test_assert(
	'' === MANAINFO_Citizen_Services_Toolkit::sanitize_reviewed_date( '20/12/2026' ),
	'Non-ISO review date is rejected'
);

mana_test_assert(
	'' === MANAINFO_Citizen_Services_Toolkit::sanitize_reviewed_date( array( '2026-12-20' ) ),
	'Non-string review date input is rejected'
);

mana_test_assert(
	'https://example.gov.in/service' === MANAINFO_Citizen_Services_Toolkit::sanitize_official_url( 'https://example.gov.in/service' ),
	'HTTPS official source URL is retained'
);

mana_test_assert(
	'' === MANAINFO_Citizen_Services_Toolkit::sanitize_official_url( 'javascript:alert(1)' ),
	'Non-HTTP URL scheme is rejected'
);

mana_test_assert(
	'' === MANAINFO_Citizen_Services_Toolkit::sanitize_official_url( array( 'https://example.gov.in' ) ),
	'Non-string official URL input is rejected'
);

$source = file_get_contents( dirname( __DIR__ ) . '/manainfo-citizen-services-toolkit.php' );

mana_test_assert(
	false !== strpos( $source, "'paged'               => $current_page" )
		&& false !== strpos( $source, "'no_found_rows'       => false" ),
	'Shortcode query enables accurate pagination'
);

mana_test_assert(
	false !== strpos( $source, '$services->max_num_pages > 1' )
		&& false !== strpos( $source, 'aria-label=' ),
	'Pagination includes an accessible navigation landmark'
);

mana_test_assert(
	false !== strpos( $source, 'wp_unique_id( ' )
		&& false !== strpos( $source, 'maxlength="100"' ),
	'Search form uses unique IDs and a bounded search field'
);

mana_test_assert(
	false !== strpos( $source, "array( '0', 'false', 'no', 'off' )" ),
	'Search visibility accepts common false values consistently'
);

echo PHP_EOL . "All MANAINFO plugin contract tests passed." . PHP_EOL;
