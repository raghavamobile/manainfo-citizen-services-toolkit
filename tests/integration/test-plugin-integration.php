<?php
/**
 * WordPress integration tests for MANAINFO Citizen Services Toolkit.
 */

class MANAINFO_Citizen_Services_Integration_Tests extends WP_UnitTestCase {
	private $created_posts = array();

	public function set_up() {
		parent::set_up();
		$_GET = array();
	}

	public function tear_down() {
		$_GET = array();
		parent::tear_down();
	}

	private function create_service( $title, $meta = array(), $category_slug = '' ) {
		$post_id = self::factory()->post->create(
			array(
				'post_type'    => 'mana_service',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_content' => 'Legacy service content for ' . $title,
			)
		);

		$this->created_posts[] = $post_id;

		foreach ( $meta as $key => $value ) {
			update_post_meta( $post_id, $key, $value );
		}

		if ( '' !== $category_slug ) {
			$term = get_term_by( 'slug', $category_slug, 'mana_service_category' );
			$this->assertNotFalse( $term, 'The requested service category must exist.' );
			wp_set_object_terms( $post_id, array( (int) $term->term_id ), 'mana_service_category' );
		}

		return $post_id;
	}

	private function create_category( $name, $slug ) {
		$existing = get_term_by( 'slug', $slug, 'mana_service_category' );
		if ( $existing ) {
			return $existing;
		}

		$created = wp_insert_term( $name, 'mana_service_category', array( 'slug' => $slug ) );
		$this->assertNotWPError( $created );

		return get_term( $created['term_id'], 'mana_service_category' );
	}

	public function test_service_post_type_and_category_taxonomy_are_registered() {
		$post_type = get_post_type_object( 'mana_service' );
		$this->assertNotFalse( $post_type );
		$this->assertTrue( $post_type->show_in_rest );
		$this->assertContains( 'custom-fields', $post_type->supports );

		$taxonomy = get_taxonomy( 'mana_service_category' );
		$this->assertNotFalse( $taxonomy );
		$this->assertTrue( $taxonomy->hierarchical );
		$this->assertTrue( $taxonomy->show_in_rest );
		$this->assertContains( 'mana_service', $taxonomy->object_type );
		$this->assertSame( 'mana_service_category', $taxonomy->rest_base );
	}

	public function test_localized_metadata_is_registered_for_rest_editing() {
		$registered = get_registered_meta_keys( 'post', 'mana_service' );

		foreach ( array(
			'_mana_title_te',
			'_mana_title_en',
			'_mana_description_te',
			'_mana_description_en',
		) as $key ) {
			$this->assertArrayHasKey( $key, $registered );
			$this->assertTrue( $registered[ $key ]['show_in_rest'] );
		}
	}

	public function test_telugu_english_and_bilingual_shortcode_output() {
		$this->create_service(
			'Legacy Bhu Bharati',
			array(
				'_mana_title_te'       => 'భూ భారతి సేవ',
				'_mana_title_en'       => 'Bhu Bharati Service',
				'_mana_description_te' => 'తెలుగు వివరణ — భూమి రికార్డులు.',
				'_mana_description_en' => 'English description — land records.',
			)
		);

		$_GET = array();
		$telugu = do_shortcode( '[manainfo_services language="te"]' );
		$this->assertStringContainsString( 'భూ భారతి సేవ', $telugu );
		$this->assertStringContainsString( 'తెలుగు వివరణ', $telugu );
		$this->assertStringNotContainsString( 'Bhu Bharati Service', $telugu );

		$english = do_shortcode( '[manainfo_services language="en"]' );
		$this->assertStringContainsString( 'Bhu Bharati Service', $english );
		$this->assertStringContainsString( 'English description', $english );
		$this->assertStringNotContainsString( 'భూ భారతి సేవ', $english );

		$both = do_shortcode( '[manainfo_services language="both"]' );
		$this->assertStringContainsString( 'భూ భారతి సేవ', $both );
		$this->assertStringContainsString( 'Bhu Bharati Service', $both );
		$this->assertStringContainsString( 'lang="te"', $both );
		$this->assertStringContainsString( 'lang="en"', $both );
	}

	public function test_legacy_records_fall_back_to_shared_title_and_content() {
		$this->create_service( 'Legacy service title' );

		$output = do_shortcode( '[manainfo_services language="te"]' );

		$this->assertStringContainsString( 'Legacy service title', $output );
		$this->assertStringContainsString( 'Legacy service content', $output );
	}

	public function test_search_matches_telugu_and_english_metadata() {
		$this->create_service(
			'Legacy service',
			array(
				'_mana_title_te'       => 'భూ రికార్డు దరఖాస్తు',
				'_mana_title_en'       => 'Land record application',
				'_mana_description_te' => 'పట్టాదారు వివరాల పరిశీలన',
				'_mana_description_en' => 'Pattadar details lookup',
			)
		);

		$_GET = array( 'mana_service_search' => 'పట్టాదారు' );
		$telugu_search = do_shortcode( '[manainfo_services language="both"]' );
		$this->assertStringContainsString( 'భూ రికార్డు దరఖాస్తు', $telugu_search );

		$_GET = array( 'mana_service_search' => 'Pattadar' );
		$english_search = do_shortcode( '[manainfo_services language="both"]' );
		$this->assertStringContainsString( 'Land record application', $english_search );
	}

	public function test_category_filter_limits_results_and_is_preserved_in_pagination() {
		$this->create_category( 'Land & Property / భూమి & ఆస్తి', 'land-property' );
		$this->create_category( 'Taxation / పన్నులు', 'taxation' );

		$this->create_service( 'Bhu Bharati filter test', array(), 'land-property' );
		$this->create_service( 'Income Tax filter test', array(), 'taxation' );

		$_GET = array( 'mana_service_category' => 'land-property' );
		$filtered = do_shortcode( '[manainfo_services per_page="1"]' );

		$this->assertStringContainsString( 'Bhu Bharati filter test', $filtered );
		$this->assertStringNotContainsString( 'Income Tax filter test', $filtered );
		$this->assertStringContainsString( 'name="mana_service_category"', $filtered );
		$this->assertStringContainsString( 'value="land-property"', $filtered );

		$this->create_service( 'Bhu Bharati second record', array(), 'land-property' );
		$_GET['mana_service_page'] = '2';
		$page_two = do_shortcode( '[manainfo_services per_page="1"]' );

		$this->assertStringContainsString( 'Bhu Bharati second record', $page_two );
		$this->assertStringContainsString( 'rel="prev"', $page_two );
		$this->assertStringContainsString( 'mana_service_category=land-property', $page_two );
	}

	public function test_clear_filter_removes_search_and_category_parameters() {
		$this->create_category( 'Land & Property / భూమి & ఆస్తి', 'land-property' );
		$this->create_service( 'Clear filter test', array(), 'land-property' );

		$_GET = array(
			'mana_service_category' => 'land-property',
			'mana_service_search'   => 'clear',
		);
		$output = do_shortcode( '[manainfo_services]' );

		$this->assertStringContainsString( 'Clear filters', $output );
		$this->assertStringContainsString( 'mana_service_category', $output );
	}
}
