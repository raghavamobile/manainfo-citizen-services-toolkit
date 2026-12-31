<?php
/**
 * Lightweight contract tests for the MANAINFO Citizen Services Toolkit.
 *
 * This harness tests plugin registration, metadata authorization,
 * sanitizers and bilingual fallback rendering without requiring a full
 * WordPress installation.
 *
 * Run with: php tests/contract-tests.php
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

function add_filter( $hook, $callback, $priority = 10, $accepted_args = 1 ) {
	return true;
}

function remove_filter( $hook, $callback, $priority = 10 ) {
	return true;
}

function __( $text, $domain = '' ) {
	return $text;
}

function sanitize_text_field( $value ) {
	return trim( strip_tags( (string) $value ) );
}

function sanitize_textarea_field( $value ) {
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

class Mana_Test_Query {
	private $query_vars;

	public function __construct( $query_vars ) {
		$this->query_vars = $query_vars;
	}

	public function get( $key ) {
		return isset( $this->query_vars[ $key ] ) ? $this->query_vars[ $key ] : '';
	}
}

class Mana_Test_WPDB {
	public $posts    = 'wp_posts';
	public $postmeta = 'wp_postmeta';

	public function esc_like( $value ) {
		return addcslashes( $value, '_%\\' );
	}

	public function prepare( $query, ...$args ) {
		foreach ( $args as $arg ) {
			$query = preg_replace( '/%s/', "'" . addslashes( $arg ) . "'", $query, 1 );
		}
		return $query;
	}
}

$GLOBALS['wpdb'] = new Mana_Test_WPDB();

/*
 * Stubs for rendering the [manainfo_services] shortcode against fixture
 * posts, so bilingual fallback behavior is tested end to end.
 */
$GLOBALS['mana_test_posts']   = array();
$GLOBALS['mana_test_current'] = null;

class WP_Query {
	public $max_num_pages = 1;
	private $index = 0;

	public function have_posts() {
		return $this->index < count( $GLOBALS['mana_test_posts'] );
	}

	public function the_post() {
		$GLOBALS['mana_test_current'] = $GLOBALS['mana_test_posts'][ $this->index ];
		$this->index++;
	}
}

function shortcode_atts( $defaults, $atts, $shortcode = '' ) {
	return array_merge( $defaults, is_array( $atts ) ? $atts : array() );
}

function sanitize_key( $key ) {
	return strtolower( preg_replace( '/[^a-zA-Z0-9_\-]/', '', (string) $key ) );
}

function absint( $value ) {
	return abs( (int) $value );
}

function wp_unslash( $value ) {
	return $value;
}

function get_the_ID() {
	return $GLOBALS['mana_test_current']['ID'];
}

function get_the_title() {
	return $GLOBALS['mana_test_current']['title'];
}

function get_the_content() {
	return $GLOBALS['mana_test_current']['content'];
}

function has_excerpt() {
	return '' !== $GLOBALS['mana_test_current']['excerpt'];
}

function get_the_excerpt() {
	return $GLOBALS['mana_test_current']['excerpt'];
}

function get_post_meta( $post_id, $meta_key, $single = false ) {
	foreach ( $GLOBALS['mana_test_posts'] as $post ) {
		if ( $post['ID'] === $post_id && isset( $post['meta'][ $meta_key ] ) ) {
			return $post['meta'][ $meta_key ];
		}
	}
	return '';
}

function esc_html( $text ) {
	return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
}

function esc_attr( $text ) {
	return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
}

function esc_url( $url ) {
	return esc_url_raw( $url );
}

function wp_unique_id( $prefix = '' ) {
	static $counter = 0;
	return $prefix . ( ++$counter );
}

function get_permalink() {
	return 'https://example.test/services/';
}

function remove_query_arg( $keys ) {
	return get_permalink();
}

function add_query_arg( $key, $value, $url ) {
	return $url . '?' . $key . '=' . $value;
}

function wp_kses_post( $text ) {
	return $text;
}

function apply_filters( $hook, $value ) {
	return $value;
}

function wp_reset_postdata() {
	$GLOBALS['mana_test_current'] = null;
	return true;
}

function wp_style_is( $handle, $list = 'enqueued' ) {
	return false;
}

function wp_register_style( $handle, $src, $deps = array(), $ver = false ) {
	return true;
}

function wp_enqueue_style( $handle ) {
	return true;
}

function wp_add_inline_style( $handle, $css ) {
	return true;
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
	9 === count( $GLOBALS['mana_test_registered_meta'] ),
	'All nine service metadata fields are registered'
);

foreach ( array( '_mana_title_te', '_mana_title_en', '_mana_description_te', '_mana_description_en' ) as $localized_key ) {
	mana_test_assert(
		isset( $GLOBALS['mana_test_registered_meta'][ $localized_key ] ),
		'Localized field is registered: ' . $localized_key
	);
}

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

$search_sql = $plugin->filter_search_all_languages(
	'',
	new Mana_Test_Query( array( 'mana_search_all_languages' => 'Telangana' ) )
);

mana_test_assert(
	false !== strpos( $search_sql, 'wp_posts.post_title LIKE' )
		&& false !== strpos( $search_sql, 'wp_posts.post_content LIKE' ),
	'Multilingual search also checks the legacy WordPress title and content'
);

mana_test_assert(
	false !== strpos( $search_sql, '_mana_title_te' )
		&& false !== strpos( $search_sql, '_mana_title_en' )
		&& false !== strpos( $search_sql, '_mana_description_te' )
		&& false !== strpos( $search_sql, '_mana_description_en' ),
	'Multilingual search checks both localized titles and descriptions'
);

mana_test_assert(
	false !== strpos( $search_sql, "'%Telangana%'" ),
	'Search term is passed through the prepared SQL statement'
);

$unchanged_search = $plugin->filter_search_all_languages(
	' AND existing_search',
	new Mana_Test_Query( array() )
);

mana_test_assert(
	' AND existing_search' === $unchanged_search,
	'Search SQL remains unchanged when multilingual search is not enabled'
);

$source = file_get_contents( dirname( __DIR__ ) . '/manainfo-citizen-services-toolkit.php' );

mana_test_assert(
	false !== strpos( $source, "get_post_meta( " . '$post_id' . ", '_mana_title_te', true )" )
		&& false !== strpos( $source, 'lang="te"' )
		&& false !== strpos( $source, 'lang="en"' ),
	'Public directory renders language-tagged titles and descriptions'
);

$source = file_get_contents( dirname( __DIR__ ) . '/manainfo-citizen-services-toolkit.php' );

mana_test_assert(
	false !== strpos( $source, "'paged'               => " . '$current_page' )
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

/*
 * Bilingual fallback: localized Telugu/English fields win when present,
 * and the legacy WordPress title/content is used when they are empty.
 */
function mana_test_render( $plugin, $post, $language ) {
	$GLOBALS['mana_test_posts'] = array( $post );
	return $plugin->render_services_shortcode(
		array(
			'language'    => $language,
			'show_search' => 'no',
		)
	);
}

$bilingual_post = array(
	'ID'      => 301,
	'title'   => 'LEGACY-TITLE',
	'content' => 'LEGACY-CONTENT',
	'excerpt' => 'LEGACY-EXCERPT',
	'meta'    => array(
		'_mana_title_te'       => 'TE-TITLE',
		'_mana_title_en'       => 'EN-TITLE',
		'_mana_description_te' => 'TE-DESCRIPTION',
		'_mana_description_en' => 'EN-DESCRIPTION',
	),
);

$html = mana_test_render( $plugin, $bilingual_post, 'both' );
mana_test_assert(
	false !== strpos( $html, '<span lang="te">TE-TITLE</span>' )
		&& false !== strpos( $html, '<span lang="en">EN-TITLE</span>' )
		&& false !== strpos( $html, 'lang="te">TE-DESCRIPTION</div>' )
		&& false !== strpos( $html, 'lang="en">EN-DESCRIPTION</div>' ),
	'Both languages render their localized title and description'
);
mana_test_assert(
	false === strpos( $html, 'LEGACY-TITLE' ) && false === strpos( $html, 'LEGACY-CONTENT' ),
	'Legacy title and content stay hidden when localized fields are present'
);

$html = mana_test_render( $plugin, $bilingual_post, 'te' );
mana_test_assert(
	false !== strpos( $html, 'TE-TITLE' ) && false !== strpos( $html, 'TE-DESCRIPTION' )
		&& false === strpos( $html, 'EN-TITLE' ) && false === strpos( $html, 'EN-DESCRIPTION' ),
	'Telugu view shows only the Telugu title and description'
);

$html = mana_test_render( $plugin, $bilingual_post, 'en' );
mana_test_assert(
	false !== strpos( $html, 'EN-TITLE' ) && false !== strpos( $html, 'EN-DESCRIPTION' )
		&& false === strpos( $html, 'TE-TITLE' ) && false === strpos( $html, 'TE-DESCRIPTION' ),
	'English view shows only the English title and description'
);

$telugu_only_post = $bilingual_post;
$telugu_only_post['meta']['_mana_title_en']       = '';
$telugu_only_post['meta']['_mana_description_en'] = '';

$html = mana_test_render( $plugin, $telugu_only_post, 'both' );
mana_test_assert(
	false !== strpos( $html, 'TE-TITLE' ) && false !== strpos( $html, 'TE-DESCRIPTION' )
		&& false === strpos( $html, 'lang="en"' ),
	'Empty English fields render no English title or description in both view'
);

$html = mana_test_render( $plugin, $telugu_only_post, 'en' );
mana_test_assert(
	false !== strpos( $html, 'LEGACY-TITLE' ) && false !== strpos( $html, 'LEGACY-CONTENT' )
		&& false === strpos( $html, 'TE-TITLE' ),
	'English view falls back to legacy title and content when English fields are empty'
);

$english_only_post = $bilingual_post;
$english_only_post['meta']['_mana_title_te']       = '';
$english_only_post['meta']['_mana_description_te'] = '';

$html = mana_test_render( $plugin, $english_only_post, 'te' );
mana_test_assert(
	false !== strpos( $html, 'LEGACY-TITLE' ) && false !== strpos( $html, 'LEGACY-CONTENT' )
		&& false === strpos( $html, 'EN-TITLE' ),
	'Telugu view falls back to legacy title and content when Telugu fields are empty'
);

$legacy_only_post = array(
	'ID'      => 302,
	'title'   => 'LEGACY-TITLE',
	'content' => 'LEGACY-CONTENT',
	'excerpt' => 'LEGACY-EXCERPT',
	'meta'    => array(
		'_mana_title_te'       => '',
		'_mana_title_en'       => '',
		'_mana_description_te' => '',
		'_mana_description_en' => '',
	),
);

foreach ( array( 'both', 'te', 'en' ) as $language ) {
	$html = mana_test_render( $plugin, $legacy_only_post, $language );
	mana_test_assert(
		false !== strpos( $html, 'LEGACY-TITLE' ) && false !== strpos( $html, 'LEGACY-CONTENT' ),
		'Empty localized fields fall back to legacy title and content (' . $language . ')'
	);
}

$excerpt_only_post            = $legacy_only_post;
$excerpt_only_post['content'] = '';

$html = mana_test_render( $plugin, $excerpt_only_post, 'both' );
mana_test_assert(
	false !== strpos( $html, 'LEGACY-EXCERPT' ),
	'Legacy excerpt is used when localized descriptions and content are empty'
);

echo PHP_EOL . "All MANAINFO plugin contract tests passed." . PHP_EOL;
